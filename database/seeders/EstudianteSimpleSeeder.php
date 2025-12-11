<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Persona;
use App\Models\User;
use App\Models\Estudiante;
use App\Models\OfertaAsignatura;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EstudianteSimpleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Crear un estudiante de prueba (sin cuenta de usuario)
            $persona = Persona::create([
                'documento' => '1001234567',
                'nombre' => 'Ana María',
                'apellido' => 'García López',
                'email' => 'ana.garcia@estudiante.com',
                'telefono' => '3001234567'
            ]);

            // Crear estudiante (solo para gestión académica, no aparece en gestión de personas)
            $estudiante = Estudiante::create([
                'persona_id' => $persona->id,
                'codigo_estudiantil' => 'EST-' . rand(100000, 999999),
                'estado' => 'activo'
            ]);

            // Obtener la primera oferta disponible
            $oferta = OfertaAsignatura::first();
            if ($oferta) {
                // Asociar estudiante a la oferta usando la tabla pivot
                DB::table('estudiante_oferta')->insert([
                    'estudiante_id' => $estudiante->id,
                    'oferta_id' => $oferta->id,
                    'fecha_inscripcion' => now(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                $this->command->info("Estudiante {$persona->nombre} asociado a la oferta {$oferta->id}");
            }

            $this->command->info('Estudiante de prueba creado exitosamente.');
            
        } catch (\Exception $e) {
            $this->command->error('Error al crear estudiante: ' . $e->getMessage());
        }
    }
}
