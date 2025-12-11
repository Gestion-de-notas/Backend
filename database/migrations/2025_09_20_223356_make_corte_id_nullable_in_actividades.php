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
            $table->dropForeign(['corte_id']);
            $table->foreignId('corte_id')->nullable()->change()->constrained('cortes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('actividades', function (Blueprint $table) {
            $table->dropForeign(['corte_id']);
            $table->foreignId('corte_id')->nullable(false)->change()->constrained('cortes')->onDelete('cascade');
        });
    }
};
