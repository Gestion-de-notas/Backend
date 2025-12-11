<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('oferta_id')->constrained('oferta_asignaturas');
            $table->foreignId('estudiante_id')->constrained('estudiantes');
            $table->foreignId('asignatura_id')->constrained('asignaturas');
            $table->foreignId('periodo_id')->constrained('periodos_academicos');
            $table->string('estado');
            $table->date('fecha_matricula');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
