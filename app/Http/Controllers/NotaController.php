<?php

namespace App\Http\Controllers;

use App\Models\Nota;
use App\Models\Actividad;
use App\Models\Estudiante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotaController extends Controller
{
    /**
     * Obtener notas de una oferta específica
     */
    public function index(Request $request)
    {
        $ofertaId = $request->query('oferta_id');
        
        if (!$ofertaId) {
            return response()->json(['message' => 'oferta_id es requerido'], 400);
        }

        // Obtener notas con relaciones
        $notas = Nota::with(['estudiante.persona', 'actividad.corte'])
            ->whereHas('actividad', function($query) use ($ofertaId) {
                $query->where('oferta_asignatura_id', $ofertaId);
            })
            ->get();

        return response()->json($notas);
    }

    /**
     * Crear o actualizar una nota
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'estudiante_id' => 'required|exists:estudiantes,id',
            'actividad_id' => 'required|exists:actividades,id',
            'calificacion' => 'required|numeric|min:0|max:5',
            'observaciones' => 'nullable|string'
        ]);

        try {
            // Verificar que el estudiante esté inscrito en la oferta de la actividad
            $actividad = Actividad::with('ofertaAsignatura')->findOrFail($validated['actividad_id']);
            $estudiante = Estudiante::findOrFail($validated['estudiante_id']);
            
            $estaInscrito = $actividad->ofertaAsignatura->estudiantes()
                ->where('estudiante_id', $estudiante->id)
                ->exists();
            
            if (!$estaInscrito) {
                return response()->json([
                    'message' => 'El estudiante no está inscrito en esta asignatura'
                ], 422);
            }

            // Crear o actualizar la nota
            $nota = Nota::updateOrCreate(
                [
                    'estudiante_id' => $validated['estudiante_id'],
                    'actividad_id' => $validated['actividad_id']
                ],
                [
                    'calificacion' => $validated['calificacion'],
                    'observaciones' => $validated['observaciones'] ?? null,
                    'fecha_calificacion' => now()
                ]
            );

            $nota->load(['estudiante.persona', 'actividad.corte']);

            return response()->json($nota, 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al guardar la nota: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar una nota específica
     */
    public function show(Nota $nota)
    {
        $nota->load(['estudiante.persona', 'actividad.corte']);
        return response()->json($nota);
    }

    /**
     * Actualizar una nota
     */
    public function update(Request $request, Nota $nota)
    {
        $validated = $request->validate([
            'calificacion' => 'sometimes|required|numeric|min:0|max:5',
            'observaciones' => 'sometimes|nullable|string'
        ]);

        try {
            $validated['fecha_calificacion'] = now();
            $nota->update($validated);
            $nota->load(['estudiante.persona', 'actividad.corte']);

            return response()->json($nota);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar la nota: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar una nota
     */
    public function destroy(Nota $nota)
    {
        try {
            $nota->delete();
            
            return response()->json([
                'message' => 'Nota eliminada correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar la nota: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener resumen de notas por estudiante en una oferta
     */
    public function resumenPorOferta(Request $request)
    {
        $ofertaId = $request->query('oferta_id');
        
        if (!$ofertaId) {
            return response()->json(['message' => 'oferta_id es requerido'], 400);
        }

        try {
            // Obtener estudiantes de la oferta
            $estudiantes = DB::table('estudiante_oferta')
                ->join('estudiantes', 'estudiante_oferta.estudiante_id', '=', 'estudiantes.id')
                ->join('personas', 'estudiantes.persona_id', '=', 'personas.id')
                ->where('estudiante_oferta.oferta_id', $ofertaId)
                ->select('estudiantes.id', 'personas.nombre', 'personas.apellido')
                ->get();

            // Obtener actividades de la oferta
            $actividades = Actividad::with('corte')
                ->where('oferta_asignatura_id', $ofertaId)
                ->orderBy('corte_id')
                ->orderBy('nombre')
                ->get();

            // Obtener todas las notas
            $notas = Nota::whereHas('actividad', function($query) use ($ofertaId) {
                $query->where('oferta_asignatura_id', $ofertaId);
            })->get()->keyBy(function($nota) {
                return $nota->estudiante_id . '_' . $nota->actividad_id;
            });

            // Construir la estructura de datos
            $resumen = [
                'estudiantes' => $estudiantes,
                'actividades' => $actividades,
                'notas' => $notas
            ];

            return response()->json($resumen);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener el resumen: ' . $e->getMessage()
            ], 500);
        }
    }
}
