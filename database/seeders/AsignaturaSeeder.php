<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Asignatura;

class AsignaturaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Asignatura::create(['nombre' => 'Cálculo Diferencial', 'codigo' => 'MAT001', 'cantidad_creditos' => 4, 'departamento' => 'Ciencias Básicas']);
        Asignatura::create(['nombre' => 'Programación Orientada a Objetos', 'codigo' => 'SYS001', 'cantidad_creditos' => 4, 'departamento' => 'Sistemas']);
        Asignatura::create(['nombre' => 'Bases de Datos', 'codigo' => 'SYS002', 'cantidad_creditos' => 4, 'departamento' => 'Sistemas']);
        Asignatura::create(['nombre' => 'Inglés I', 'codigo' => 'HUM001', 'cantidad_creditos' => 2, 'departamento' => 'Humanidades']);
    }
}
