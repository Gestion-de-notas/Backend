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
        Schema::table('oferta_asignaturas', function (Blueprint $table) {
            $table->integer('cupos')->after('periodo_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('oferta_asignaturas', function (Blueprint $table) {
            $table->dropColumn('cupos');
        });
    }
};

