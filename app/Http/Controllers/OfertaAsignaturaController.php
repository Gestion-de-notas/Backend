<?php

namespace App\Http\Controllers;

use App\Models\OfertaAsignatura;
use Illuminate\Http\Request;
use App\Models\Asignatura;
use App\Models\Profesor;
use App\Models\PeriodoAcademico;
use App\Models\Corte;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class OfertaAsignaturaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return OfertaAsignatura::with(['asignatura', 'profesor.persona', 'periodo', 'cortes'])->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asignatura_id' => 'required|exists:asignaturas,id',
            'profesor_id' => 'required|exists:profesores,id',
            'periodo_id' => 'required|exists:periodos_academicos,id',
            'cupos' => 'required|integer|min:0',
            'grupo' => [
                'required',
                'string',
                'max:255',
                Rule::unique('oferta_asignaturas')->where(function ($query) use ($request) {
                    return $query->where('asignatura_id', $request->asignatura_id)
                                 ->where('periodo_id', $request->periodo_id);
                }),
            ],
            'cortes' => 'nullable|array',
            'cortes.*.nombre' => 'required|string|max:255',
            'cortes.*.peso' => 'required|numeric|min:0|max:100',
        ]);

        DB::beginTransaction();

        try {
            $oferta = OfertaAsignatura::create([
                'asignatura_id' => $validated['asignatura_id'],
                'profesor_id' => $validated['profesor_id'],
                'periodo_id' => $validated['periodo_id'],
                'cupos' => $validated['cupos'],
                'grupo' => $validated['grupo'],
            ]);

            // Crear los cortes si se proporcionaron
            if (isset($validated['cortes']) && is_array($validated['cortes'])) {
                foreach ($validated['cortes'] as $index => $corteData) {
                    Corte::create([
                        'oferta_id' => $oferta->id,
                        'nombre' => $corteData['nombre'],
                        'peso' => $corteData['peso'],
                        'orden' => $index + 1,
                        'descripcion' => $corteData['descripcion'] ?? null,
                    ]);
                }
            }

            DB::commit();

            $oferta->load(['asignatura', 'profesor.persona', 'periodo', 'cortes']);

            return response()->json($oferta, 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error al crear la oferta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(OfertaAsignatura $ofertaAsignatura)
    {
        return $ofertaAsignatura->load(['asignatura', 'profesor.persona', 'periodo', 'cortes']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OfertaAsignatura $ofertaAsignatura)
    {
        $validated = $request->validate([
            'asignatura_id' => 'required|exists:asignaturas,id',
            'profesor_id' => 'required|exists:profesores,id',
            'periodo_id' => 'required|exists:periodos_academicos,id',
            'cupos' => 'required|integer|min:0',
            'grupo' => [
                'required',
                'string',
                'max:255',
                Rule::unique('oferta_asignaturas')->where(function ($query) use ($request) {
                    return $query->where('asignatura_id', $request->asignatura_id)
                                 ->where('periodo_id', $request->periodo_id);
                })->ignore($ofertaAsignatura->id),
            ],
        ]);

        $ofertaAsignatura->update($validated);
        $ofertaAsignatura->load(['asignatura', 'profesor.persona', 'periodo', 'cortes']);


        return response()->json($ofertaAsignatura);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OfertaAsignatura $ofertaAsignatura)
    {
        $ofertaAsignatura->delete();

        return response()->json(null, 204);
    }

    public function getFormData()
    {
        $asignaturas = Asignatura::all(['id', 'nombre']);
        $profesores = Profesor::with('persona:id,nombre,apellido')->get()->map(function ($profesor) {
            return [
                'id' => $profesor->id,
                'nombre_completo' => $profesor->persona->nombre . ' ' . $profesor->persona->apellido,
            ];
        });
        $periodos = PeriodoAcademico::all(['id', 'nombre']);

        return response()->json([
            'asignaturas' => $asignaturas,
            'profesores' => $profesores,
            'periodos' => $periodos,
        ]);
    }

    /**
     * Get current assignments for the authenticated professor
     */
    public function misAsignaturas()
    {
        $user = auth()->user();
        
        if (!$user || !$user->is_profesor) {
            return response()->json(['message' => 'No autorizado'], 403);
        }

        $profesor = $user->profesor;
        
        if (!$profesor) {
            return response()->json(['message' => 'Profesor no encontrado'], 404);
        }

        // Obtener las ofertas de asignaturas del profesor con conteo de estudiantes
        $ofertas = OfertaAsignatura::with(['asignatura', 'periodo', 'cortes'])
            ->withCount('estudiantes')
            ->where('profesor_id', $profesor->id)
            ->get();

        return response()->json($ofertas);
    }

    /**
     * Get detailed academic information for directivos (admin panel)
     * Returns offers with students count and professor info for a specific period
     */
    public function ofertasParaSeguimiento(Request $request)
    {
        $periodoId = $request->query('periodo_id');
        
        if (!$periodoId) {
            return response()->json(['message' => 'periodo_id es requerido'], 400);
        }

        try {
            $ofertas = OfertaAsignatura::with(['asignatura', 'profesor.persona', 'periodo', 'cortes'])
                ->withCount('estudiantes')
                ->where('periodo_id', $periodoId)
                ->get();

            return response()->json($ofertas);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener ofertas: ' . $e->getMessage()
            ], 500);
        }
    }
}
