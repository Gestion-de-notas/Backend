<?php

namespace App\Http\Controllers;

use App\Models\Asignatura;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AsignaturaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Asignatura::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'cantidad_creditos' => 'nullable|integer|min:0',
            'departamento' => 'nullable|string|max:255',
        ]);

        $validated['codigo'] = 'ASG-' . uniqid();

        $asignatura = Asignatura::create($validated);

        return response()->json($asignatura, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Asignatura $asignatura)
    {
        return $asignatura;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asignatura $asignatura)
    {
        $request->validate([
            'nombre' => 'sometimes|filled|string|max:255',
            'cantidad_creditos' => 'nullable|integer|min:0',
            'departamento' => 'nullable|string|max:255',
        ]);

        $asignatura->update($request->all());

        return response()->json($asignatura);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asignatura $asignatura)
    {
        try {
            // Verificar si la asignatura tiene ofertas asociadas
            $ofertasCount = $asignatura->ofertas()->count();
            if ($ofertasCount > 0) {
                return response()->json([
                    'message' => 'No se puede eliminar esta asignatura',
                    'error' => "La asignatura '{$asignatura->nombre}' está siendo ofertada en {$ofertasCount} período(s) académico(s). Debe eliminar estas ofertas antes de eliminar la asignatura.",
                    'type' => 'dependency_error',
                    'dependencies' => [
                        'type' => 'ofertas_asignaturas',
                        'count' => $ofertasCount
                    ]
                ], 422);
            }

            // Si no hay dependencias, proceder con la eliminación
            $asignatura->delete();

            return response()->json([
                'message' => 'Asignatura eliminada exitosamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar la asignatura',
                'error' => 'Ocurrió un error interno del servidor. Por favor, contacte al administrador.',
                'type' => 'server_error'
            ], 500);
        }
    }
}
