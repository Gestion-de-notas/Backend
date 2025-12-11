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
        Schema::create('contenido_ofertas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contenido_id')->constrained('contenidos');
            $table->foreignId('oferta_id')->constrained('oferta_asignaturas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contenido_ofertas');
    }
};
