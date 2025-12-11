<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Persona;
use App\Models\User;
use App\Models\Profesor;
use App\Models\Directivo;
use Illuminate\Support\Facades\Hash;

class PersonaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create an Admin user (Directivo)
        $personaAdmin = Persona::create([
            'nombre' => 'Admin',
            'apellido' => 'User',
            'email' => 'admin@admin.com',
            'documento' => '12345678'
        ]);
        User::create([
            'persona_id' => $personaAdmin->id,
            'email_login' => 'admin@admin.com',
            'password_hash' => Hash::make('password'),
            'is_active' => true,
            'debe_cambiar_password' => false,
        ]);
        Directivo::create([
            'persona_id' => $personaAdmin->id,
            'cargo' => 'Rector'
        ]);

        // Create 5 Professors
        for ($i = 0; $i < 5; $i++) {
            $persona = Persona::create([
                'nombre' => 'Profesor' . $i,
                'apellido' => 'Test' . $i,
                'email' => 'profesor' . $i . '@test.com',
                'documento' => 'prof' . $i,
            ]);
            User::create([
                'persona_id' => $persona->id,
                'email_login' => 'profesor' . $i . '@test.com',
                'password_hash' => Hash::make('password'),
            ]);
            Profesor::create([
                'persona_id' => $persona->id,
                'categoria' => 'Titular'
            ]);
        }
        
        // Create 4 users without a specific role
        for ($i = 0; $i < 4; $i++) {
            $persona = Persona::create([
                'nombre' => 'User' . $i,
                'apellido' => 'SinRol' . $i,
                'email' => 'user' . $i . '@test.com',
                'documento' => 'user' . $i,
            ]);
            User::create([
                'persona_id' => $persona->id,
                'email_login' => 'user' . $i . '@test.com',
                'password_hash' => Hash::make('password'),
            ]);
        }
    }
}
