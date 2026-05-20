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
        Schema::table('predicciones', function (Blueprint $table) {
            $table->integer('puntos_obtenidos')->nullable()->default(0)->after('abandono_piloto_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('predicciones', function (Blueprint $table) {
            $table->dropColumn('puntos_obtenidos');
        });
    }
};
