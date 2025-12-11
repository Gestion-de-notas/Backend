<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PeriodoAcademico;

class PeriodoAcademicoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PeriodoAcademico::create(['nombre' => '2024-1', 'fecha_inicio' => '2024-02-01', 'fecha_fin' => '2024-06-15']);
        PeriodoAcademico::create(['nombre' => '2024-2', 'fecha_inicio' => '2024-08-01', 'fecha_fin' => '2024-12-15']);
    }
}
