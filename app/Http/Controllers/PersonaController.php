<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Profesor;
use App\Models\Directivo;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PersonaController extends Controller
{
    /**
     * Display a listing of the resource.
     * Solo devuelve personas que tienen cuenta de usuario (no estudiantes)
     */
    public function index()
    {
        return Persona::whereHas('cuenta')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'documento' => 'required|unique:personas|max:255',
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|unique:personas|max:255',
            'rol' => ['required', Rule::in(['profesor', 'directivo'])],
        ]);

        $persona = Persona::create($validated);

        User::create([
            'persona_id' => $persona->id,
            'email_login' => $persona->email,
            'password_hash' => Hash::make($validated['documento']),
            'debe_cambiar_password' => true,
        ]);

        if ($validated['rol'] === 'profesor') {
            Profesor::create([
                'persona_id' => $persona->id,
                'categoria' => 'A asignar' // Asignar un valor por defecto para la categoría
            ]);
        } elseif ($validated['rol'] === 'directivo') {
            Directivo::create([
                'persona_id' => $persona->id,
                'cargo' => 'Director' // Asignar un valor por defecto para el cargo
            ]);
        }

        return response()->json($persona->load('profesor', 'directivo'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Persona $persona)
    {
        return $persona;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Persona $persona)
    {
        $validated = $request->validate([
            'documento' => ['sometimes', 'filled', 'max:255', Rule::unique('personas')->ignore($persona->id)],
            'nombre' => 'sometimes|filled|string|max:255',
            'apellido' => 'sometimes|filled|string|max:255',
            'email' => ['sometimes', 'filled', 'email', 'max:255', Rule::unique('personas')->ignore($persona->id)],
            'rol' => ['sometimes', Rule::in(['profesor', 'directivo'])],
        ]);

        $persona->update($validated);

        // Manejar cambio de rol si se proporciona
        if (isset($validated['rol'])) {
            $nuevoRol = $validated['rol'];
            $esProfesor = $persona->profesor()->exists();
            $esDirectivo = $persona->directivo()->exists();

            // Determinar el rol actual
            $rolActual = null;
            if ($esProfesor) $rolActual = 'profesor';
            if ($esDirectivo) $rolActual = 'directivo';

            // Solo procesar si hay un cambio de rol
            if ($rolActual !== $nuevoRol) {
                // Si era profesor y tiene ofertas asignadas, no permitir el cambio
                if ($esProfesor) {
                    $ofertasCount = $persona->profesor->ofertas()->count();
                    if ($ofertasCount > 0) {
                        return response()->json([
                            'message' => 'No se puede cambiar el rol',
                            'error' => "El profesor {$persona->nombre} {$persona->apellido} tiene {$ofertasCount} asignatura(s) asignada(s). Debe reasignar o eliminar estas asignaturas antes de cambiar su rol.",
                            'type' => 'dependency_error',
                        ], 422);
                    }
                    // Eliminar el rol de profesor
                    $persona->profesor()->delete();
                }

                // Si era directivo, eliminar ese rol
                if ($esDirectivo) {
                    $persona->directivo()->delete();
                }

                // Asignar el nuevo rol
                if ($nuevoRol === 'profesor') {
                    Profesor::create([
                        'persona_id' => $persona->id,
                        'categoria' => 'A asignar'
                    ]);
                } elseif ($nuevoRol === 'directivo') {
                    Directivo::create([
                        'persona_id' => $persona->id,
                        'cargo' => 'Director'
                    ]);
                }
            }
        }

        return response()->json($persona->load('profesor', 'directivo'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Persona $persona)
    {
        try {
            // Verificar si es un profesor con ofertas de asignaturas
            if ($persona->profesor) {
                $ofertasCount = $persona->profesor->ofertas()->count();
                if ($ofertasCount > 0) {
                    return response()->json([
                        'message' => 'No se puede eliminar este profesor',
                        'error' => "El profesor {$persona->nombre} {$persona->apellido} tiene {$ofertasCount} asignatura(s) asignada(s). Debe reasignar o eliminar estas asignaturas antes de eliminar al profesor.",
                        'type' => 'dependency_error',
                        'dependencies' => [
                            'type' => 'ofertas_asignaturas',
                            'count' => $ofertasCount
                        ]
                    ], 422);
                }
            }

            // Verificar si es un directivo (opcional, por si hay restricciones futuras)
            if ($persona->directivo) {
                // Aquí se pueden agregar verificaciones específicas para directivos
                // Por ahora permitimos eliminar directivos
            }

            // Si no hay dependencias, proceder con la eliminación
            $persona->delete();

            return response()->json([
                'message' => 'Persona eliminada exitosamente'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar la persona',
                'error' => 'Ocurrió un error interno del servidor. Por favor, contacte al administrador.',
                'type' => 'server_error'
            ], 500);
        }
    }
}
