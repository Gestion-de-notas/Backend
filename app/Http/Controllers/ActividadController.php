<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use App\Models\OfertaAsignatura;
use App\Models\Corte;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActividadController extends Controller
{
    /**
     * Obtener actividades de una oferta específica
     */
    public function index(Request $request)
    {
        $ofertaId = $request->query('oferta_id');
        
        if (!$ofertaId) {
            return response()->json(['message' => 'oferta_id es requerido'], 400);
        }

        $actividades = Actividad::with(['corte'])
            ->where('oferta_asignatura_id', $ofertaId)
            ->orderBy('corte_id')
            ->orderBy('nombre')
            ->get();

        return response()->json($actividades);
    }

    /**
     * Crear una nueva actividad
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'oferta_asignatura_id' => 'required|exists:oferta_asignaturas,id',
            'corte_id' => 'nullable|exists:cortes,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha_entrega' => 'nullable|date',
            'peso' => 'nullable|numeric|min:0|max:100'
        ]);

        try {
            // Verificar que el corte pertenece a la oferta (solo si se especifica un corte)
            if ($validated['corte_id']) {
                $corte = Corte::where('id', $validated['corte_id'])
                              ->where('oferta_id', $validated['oferta_asignatura_id'])
                              ->first();
                
                if (!$corte) {
                    return response()->json([
                        'message' => 'El corte no pertenece a esta oferta de asignatura'
                    ], 422);
                }
            }

            $actividad = Actividad::create($validated);
            $actividad->load('corte');

            return response()->json($actividad, 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear la actividad: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mostrar una actividad específica
     */
    public function show(Actividad $actividad)
    {
        $actividad->load(['corte', 'notas.estudiante.persona']);
        return response()->json($actividad);
    }

    /**
     * Actualizar una actividad
     */
    public function update(Request $request, Actividad $actividad)
    {
        $validated = $request->validate([
            'oferta_asignatura_id' => 'sometimes|required|exists:oferta_asignaturas,id',
            'corte_id' => 'sometimes|nullable|exists:cortes,id',
            'nombre' => 'sometimes|required|string|max:255',
            'descripcion' => 'sometimes|nullable|string',
            'fecha_entrega' => 'sometimes|nullable|date',
            'peso' => 'sometimes|nullable|numeric|min:0|max:100'
        ]);

        try {
            DB::beginTransaction();
            
            // Log para debug
            \Log::info('Actualizando actividad', [
                'actividad_id' => $actividad->id,
                'datos_anteriores' => $actividad->toArray(),
                'datos_nuevos' => $validated
            ]);

            // Verificar que el corte pertenece a la oferta (solo si se especifica un corte)
            if (isset($validated['corte_id']) && $validated['corte_id']) {
                $ofertaId = $validated['oferta_asignatura_id'] ?? $actividad->oferta_asignatura_id;
                $corte = Corte::where('id', $validated['corte_id'])
                              ->where('oferta_id', $ofertaId)
                              ->first();
                
                if (!$corte) {
                    return response()->json([
                        'message' => 'El corte no pertenece a esta oferta de asignatura'
                    ], 422);
                }
            }

            $actividad->update($validated);
            $actividad->load('corte');
            
            DB::commit();
            
            \Log::info('Actividad actualizada correctamente', [
                'actividad_id' => $actividad->id,
                'datos_finales' => $actividad->toArray()
            ]);

            return response()->json($actividad);

        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('Error al actualizar actividad', [
                'actividad_id' => $actividad->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'message' => 'Error al actualizar la actividad: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar una actividad
     */
    public function destroy(Actividad $actividad)
    {
        try {
            DB::beginTransaction();
            
            // Log para debug
            \Log::info('Eliminando actividad', [
                'actividad_id' => $actividad->id,
                'nombre' => $actividad->nombre,
                'notas_count' => $actividad->notas()->count()
            ]);
            
            $actividad->delete();
            
            DB::commit();
            
            \Log::info('Actividad eliminada correctamente', ['actividad_id' => $actividad->id]);
            
            return response()->json([
                'message' => 'Actividad eliminada correctamente'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('Error al eliminar actividad', [
                'actividad_id' => $actividad->id ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'message' => 'Error al eliminar la actividad: ' . $e->getMessage()
            ], 500);
        }
    }
}
