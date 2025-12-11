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
        Schema::create('contenidos', function (Blueprint $table) {
            $table->id();
            $table->string('tipo');
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('archivo_url')->nullable();
            $table->string('archivo_firmado_url')->nullable();
            $table->string('estado');
            $table->json('metadata_firma')->nullable();
            $table->foreignId('creado_por_profesor_id')->constrained('profesores');
            $table->date('fecha_creado');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contenidos');
    }
};
