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
        Schema::table('notas', function (Blueprint $table) {
            // Eliminar columnas antiguas
            $table->dropForeign(['matricula_id']);
            $table->dropForeign(['profesor_id']);
            $table->dropColumn(['matricula_id', 'profesor_id', 'puntaje_obtenido', 'fecha_registro']);
            
            // Agregar nuevas columnas
            $table->foreignId('estudiante_id')->constrained('estudiantes')->onDelete('cascade');
            $table->decimal('calificacion', 3, 2); // 0.00 a 5.00
            $table->text('observaciones')->nullable();
            $table->timestamp('fecha_calificacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notas', function (Blueprint $table) {
            $table->dropForeign(['estudiante_id']);
            $table->dropColumn(['estudiante_id', 'calificacion', 'observaciones', 'fecha_calificacion']);
            
            $table->foreignId('matricula_id')->constrained('matriculas');
            $table->foreignId('profesor_id')->constrained('profesores');
            $table->decimal('puntaje_obtenido', 5, 2);
            $table->date('fecha_registro');
        });
    }
};
