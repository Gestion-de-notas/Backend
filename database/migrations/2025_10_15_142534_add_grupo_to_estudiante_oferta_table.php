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
        Schema::table('estudiante_oferta', function (Blueprint $table) {
            $table->string('grupo')->nullable()->after('oferta_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('estudiante_oferta', function (Blueprint $table) {
            $table->dropColumn('grupo');
        });
    }
};