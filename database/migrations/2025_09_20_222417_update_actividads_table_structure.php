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
        Schema::table('actividades', function (Blueprint $table) {
            // Agregar nueva columna para la relación con oferta_asignaturas
            $table->foreignId('oferta_asignatura_id')->constrained('oferta_asignaturas')->onDelete('cascade');
            
            // Renombrar columnas existentes
            $table->renameColumn('titulo', 'nombre');
            $table->dropColumn('peso_en_corte');
            $table->dropColumn('puntaje_maximo');
            
            // Agregar nuevas columnas
            $table->date('fecha_entrega')->nullable();
            $table->decimal('peso', 5, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('actividades', function (Blueprint $table) {
            $table->dropForeign(['oferta_asignatura_id']);
            $table->dropColumn('oferta_asignatura_id');
            $table->renameColumn('nombre', 'titulo');
            $table->dropColumn('fecha_entrega');
            $table->dropColumn('peso');
            $table->decimal('peso_en_corte', 5, 2);
            $table->decimal('puntaje_maximo', 5, 2);
        });
    }
};
