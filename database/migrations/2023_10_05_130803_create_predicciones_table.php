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
        Schema::create('predicciones', function (Blueprint $table) {
            $table->id();
            // Cambiamos user_id por participante_id
            $table->foreignId('participante_id')->constrained('participantes')->onDelete('cascade');
            $table->foreignId('carrera_id')->constrained('carreras')->onDelete('cascade');
            $table->foreignId('p1_piloto_id')->constrained('pilotos');
            $table->foreignId('p2_piloto_id')->constrained('pilotos');
            $table->foreignId('p3_piloto_id')->constrained('pilotos');
            // Nuevos campos para la predicción
            $table->boolean('safety_car')->default(false);
            $table->foreignId('abandono_piloto_id')->nullable()->constrained('pilotos');
            $table->timestamps();

            // Un participante solo puede tener una predicción por carrera.
            $table->unique(['participante_id', 'carrera_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('predicciones');
    }
};
