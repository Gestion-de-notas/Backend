<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OfertaAsignatura;
use App\Models\Estudiante;
use App\Models\Persona;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EstudianteOfertaController extends Controller
{
    /**
     * Obtener estudiantes de una oferta de asignatura
     */
    public function index(OfertaAsignatura $oferta)
    {
        try {
            $estudiantes = $oferta->estudiantes()
                ->with(['persona'])
                ->get();

            return response()->json($estudiantes);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al obtener estudiantes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear estudiante manualmente
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'oferta_id' => 'required|exists:oferta_asignaturas,id',
            'documento' => 'required|string|max:255',
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telefono' => 'nullable|string|max:20',
            'grupo' => 'nullable|string|max:255'
        ]);

        try {
            DB::beginTransaction();

            // Buscar si ya existe una persona con este documento o email
            $persona = Persona::where('documento', $validated['documento'])
                             ->orWhere('email', $validated['email'])
                             ->first();

            if (!$persona) {
                // Crear nueva persona
                $persona = Persona::create([
                    'documento' => $validated['documento'],
                    'nombre' => $validated['nombre'],
                    'apellido' => $validated['apellido'],
                    'email' => $validated['email'],
                    'telefono' => $validated['telefono']
                ]);
            }

            // Buscar si ya existe un estudiante para esta persona
            $estudiante = Estudiante::where('persona_id', $persona->id)->first();

            if (!$estudiante) {
                // Crear nuevo estudiante
                $estudiante = Estudiante::create([
                    'persona_id' => $persona->id,
                    'codigo_estudiantil' => 'EST-' . rand(100000, 999999),
                    'estado' => 'activo'
                ]);
            }

            // Obtener la oferta
            $oferta = OfertaAsignatura::findOrFail($validated['oferta_id']);

            // Verificar si el estudiante ya está asociado a esta oferta
            $yaAsociado = $oferta->estudiantes()->where('estudiante_id', $estudiante->id)->exists();

            if ($yaAsociado) {
                DB::rollBack();
                return response()->json([
                    'message' => 'El estudiante ya está registrado en esta oferta'
                ], 422);
            }

            // Determinar el grupo
            $grupoFinal = $validated['grupo'] ?? $oferta->grupo;

            // Asociar estudiante a la oferta con el grupo especificado
            $oferta->estudiantes()->attach($estudiante->id, [
                'grupo' => $grupoFinal,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Estudiante creado y asociado correctamente',
                'estudiante' => $estudiante->load('persona'),
                'grupo' => $grupoFinal
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear estudiante: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error al crear el estudiante: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Procesar archivo Excel para carga masiva
     */
    public function procesarExcel(Request $request)
    {
        $request->validate([
            'excel' => 'required|file|mimes:xlsx,xls|max:5120',
            'oferta_id' => 'required|exists:oferta_asignaturas,id'
        ]);

        try {
            $file = $request->file('excel');
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            if (empty($rows)) {
                return response()->json(['message' => 'El archivo está vacío'], 422);
            }

            // La primera fila debe contener los encabezados
            $headers = array_map('strtolower', array_map('trim', $rows[0]));
            $dataRows = array_slice($rows, 1);

            // Mapear columnas esperadas
            $columnMap = [
                'documento' => ['documento', 'cedula', 'id', 'identificacion'],
                'nombre' => ['nombre', 'nombres', 'first_name'],
                'apellido' => ['apellido', 'apellidos', 'last_name'],
                'email' => ['email', 'correo', 'mail'],
                'telefono' => ['telefono', 'phone', 'celular', 'movil'],
                'grupo' => ['grupo', 'group', 'seccion']
            ];

            // Encontrar índices de columnas
            $columnIndexes = [];
            foreach ($columnMap as $field => $possibleNames) {
                $columnIndexes[$field] = null;
                foreach ($possibleNames as $name) {
                    $index = array_search($name, $headers);
                    if ($index !== false) {
                        $columnIndexes[$field] = $index;
                        break;
                    }
                }
            }

            // Verificar columnas requeridas
            $requiredFields = ['documento', 'nombre', 'apellido', 'email'];
            foreach ($requiredFields as $field) {
                if ($columnIndexes[$field] === null) {
                    return response()->json([
                        'message' => "Columna requerida '$field' no encontrada en el archivo"
                    ], 422);
                }
            }

            $oferta = OfertaAsignatura::findOrFail($request->oferta_id);
            $procesados = 0;
            $errores = [];

            DB::beginTransaction();

            foreach ($dataRows as $rowIndex => $row) {
                try {
                    // Saltar filas vacías
                    if (empty(array_filter($row))) {
                        continue;
                    }

                    $estudianteData = [
                        'documento' => $row[$columnIndexes['documento']] ?? '',
                        'nombre' => $row[$columnIndexes['nombre']] ?? '',
                        'apellido' => $row[$columnIndexes['apellido']] ?? '',
                        'email' => $row[$columnIndexes['email']] ?? '',
                        'telefono' => $columnIndexes['telefono'] !== null ? ($row[$columnIndexes['telefono']] ?? '') : '',
                        'grupo' => $columnIndexes['grupo'] !== null ? ($row[$columnIndexes['grupo']] ?? '') : ''
                    ];

                    // Validar datos básicos
                    if (empty($estudianteData['documento']) || empty($estudianteData['nombre']) || 
                        empty($estudianteData['apellido']) || empty($estudianteData['email'])) {
                        $errores[] = "Fila " . ($rowIndex + 2) . ": Datos incompletos";
                        continue;
                    }

                    // Buscar o crear persona
                    $persona = Persona::where('documento', $estudianteData['documento'])
                                     ->orWhere('email', $estudianteData['email'])
                                     ->first();

                    if (!$persona) {
                        $persona = Persona::create([
                            'documento' => $estudianteData['documento'],
                            'nombre' => $estudianteData['nombre'],
                            'apellido' => $estudianteData['apellido'],
                            'email' => $estudianteData['email'],
                            'telefono' => $estudianteData['telefono']
                        ]);
                    }

                    // Buscar o crear estudiante
                    $estudiante = Estudiante::where('persona_id', $persona->id)->first();

                    if (!$estudiante) {
                        $estudiante = Estudiante::create([
                            'persona_id' => $persona->id,
                            'codigo_estudiantil' => 'EST-' . rand(100000, 999999),
                            'estado' => 'activo'
                        ]);
                    }

                    // Verificar si ya está asociado
                    $yaAsociado = $oferta->estudiantes()->where('estudiante_id', $estudiante->id)->exists();

                    if (!$yaAsociado) {
                        // Determinar grupo: usar el del archivo o el de la oferta por defecto
                        $grupoFinal = !empty($estudianteData['grupo']) ? $estudianteData['grupo'] : $oferta->grupo;

                        $oferta->estudiantes()->attach($estudiante->id, [
                            'grupo' => $grupoFinal,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                        $procesados++;
                    } else {
                        $errores[] = "Fila " . ($rowIndex + 2) . ": Estudiante ya registrado en esta oferta";
                    }

                } catch (\Exception $e) {
                    $errores[] = "Fila " . ($rowIndex + 2) . ": " . $e->getMessage();
                }
            }

            DB::commit();

            return response()->json([
                'message' => "Procesamiento completado. $procesados estudiantes procesados.",
                'procesados' => $procesados,
                'errores' => $errores
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al procesar Excel: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error al procesar el archivo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear múltiples estudiantes (método alternativo)
     */
    public function crearMasivo(Request $request)
    {
        $validated = $request->validate([
            'oferta_id' => 'required|exists:oferta_asignaturas,id',
            'estudiantes' => 'required|array',
            'estudiantes.*.documento' => 'required|string|max:255',
            'estudiantes.*.nombre' => 'required|string|max:255',
            'estudiantes.*.apellido' => 'required|string|max:255',
            'estudiantes.*.email' => 'required|email|max:255',
            'estudiantes.*.telefono' => 'nullable|string|max:20',
            'estudiantes.*.grupo' => 'nullable|string|max:255'
        ]);

        try {
            DB::beginTransaction();

            $oferta = OfertaAsignatura::findOrFail($validated['oferta_id']);
            $procesados = 0;
            $errores = [];

            foreach ($validated['estudiantes'] as $index => $estudianteData) {
                try {
                    // Buscar o crear persona
                    $persona = Persona::where('documento', $estudianteData['documento'])
                                     ->orWhere('email', $estudianteData['email'])
                                     ->first();

                    if (!$persona) {
                        $persona = Persona::create([
                            'documento' => $estudianteData['documento'],
                            'nombre' => $estudianteData['nombre'],
                            'apellido' => $estudianteData['apellido'],
                            'email' => $estudianteData['email'],
                            'telefono' => $estudianteData['telefono'] ?? null
                        ]);
                    }

                    // Buscar o crear estudiante
                    $estudiante = Estudiante::where('persona_id', $persona->id)->first();

                    if (!$estudiante) {
                        $estudiante = Estudiante::create([
                            'persona_id' => $persona->id,
                            'codigo_estudiantil' => 'EST-' . rand(100000, 999999),
                            'estado' => 'activo'
                        ]);
                    }

                    // Verificar si ya está asociado
                    $yaAsociado = $oferta->estudiantes()->where('estudiante_id', $estudiante->id)->exists();

                    if (!$yaAsociado) {
                        // Determinar grupo
                        $grupoFinal = $estudianteData['grupo'] ?? $oferta->grupo;

                        $oferta->estudiantes()->attach($estudiante->id, [
                            'grupo' => $grupoFinal,
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                        $procesados++;
                    } else {
                        $errores[] = "Estudiante " . ($index + 1) . ": Ya registrado en esta oferta";
                    }

                } catch (\Exception $e) {
                    $errores[] = "Estudiante " . ($index + 1) . ": " . $e->getMessage();
                }
            }

            DB::commit();

            return response()->json([
                'message' => "Procesamiento completado. $procesados estudiantes procesados.",
                'procesados' => $procesados,
                'errores' => $errores
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en creación masiva: ' . $e->getMessage());
            return response()->json([
                'message' => 'Error en la creación masiva: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar estudiante de una oferta
     */
    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'oferta_id' => 'required|exists:oferta_asignaturas,id',
            'estudiante_id' => 'required|exists:estudiantes,id'
        ]);

        try {
            $oferta = OfertaAsignatura::findOrFail($validated['oferta_id']);
            $oferta->estudiantes()->detach($validated['estudiante_id']);

            return response()->json([
                'message' => 'Estudiante eliminado de la oferta correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al eliminar estudiante: ' . $e->getMessage()
            ], 500);
        }
    }
}
