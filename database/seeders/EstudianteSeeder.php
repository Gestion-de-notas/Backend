<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Persona;
use App\Models\User;
use App\Models\Estudiante;
use App\Models\OfertaAsignatura;
use Illuminate\Support\Facades\Hash;

class EstudianteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear algunos estudiantes de ejemplo
        $estudiantes = [
            [
                'documento' => '1001234567',
                'nombre' => 'Ana María',
                'apellido' => 'García López',
                'email' => 'ana.garcia@estudiante.com',
                'telefono' => '3001234567'
            ],
            [
                'documento' => '1001234568',
                'nombre' => 'Carlos Andrés',
                'apellido' => 'Rodríguez Pérez',
                'email' => 'carlos.rodriguez@estudiante.com',
                'telefono' => '3001234568'
            ],
            [
                'documento' => '1001234569',
                'nombre' => 'María Fernanda',
                'apellido' => 'Martínez Silva',
                'email' => 'maria.martinez@estudiante.com',
                'telefono' => '3001234569'
            ],
            [
                'documento' => '1001234570',
                'nombre' => 'Juan Pablo',
                'apellido' => 'Hernández Castro',
                'email' => 'juan.hernandez@estudiante.com',
                'telefono' => '3001234570'
            ],
            [
                'documento' => '1001234571',
                'nombre' => 'Laura Sofía',
                'apellido' => 'González Ramírez',
                'email' => 'laura.gonzalez@estudiante.com',
                'telefono' => '3001234571'
            ]
        ];

        foreach ($estudiantes as $estudianteData) {
            // Crear persona (sin cuenta de usuario)
            $persona = Persona::create([
                'documento' => $estudianteData['documento'],
                'nombre' => $estudianteData['nombre'],
                'apellido' => $estudianteData['apellido'],
                'email' => $estudianteData['email'],
                'telefono' => $estudianteData['telefono']
            ]);

            // Crear estudiante (sin cuenta de usuario - solo para gestión académica)
            $estudiante = Estudiante::create([
                'persona_id' => $persona->id,
                'codigo_estudiantil' => 'EST-' . rand(100000, 999999),
                'estado' => 'activo'
            ]);

            // Asociar estudiante a algunas ofertas de asignatura (aleatoriamente)
            $ofertas = OfertaAsignatura::all();
            if ($ofertas->count() > 0) {
                // Asociar cada estudiante a 2-3 ofertas aleatorias
                $ofertasAleatorias = $ofertas->random(min(3, $ofertas->count()));
                foreach ($ofertasAleatorias as $oferta) {
                    $estudiante->ofertas()->attach($oferta->id, [
                        'fecha_inscripcion' => now(),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }
        }

        $this->command->info('Estudiantes creados y asociados a ofertas de asignatura.');
    }
}
