<?php

namespace App\Services;

use App\Models\Carrera;
use App\Models\Prediccion;
use App\Models\Resultado;
use Illuminate\Support\Facades\Log;

class RankingService
{
    /**
     * Puntuaciones para los aciertos.
     * Se pueden mover a un archivo de configuración (config/predictions.php) para mayor flexibilidad.
     */
    private const PUNTOS = [
        'P1_EXACTO' => 3,
        'P2_EXACTO' => 2,
        'P3_EXACTO' => 1,
        'PODIO_INCORRECTO' => 1,
        'SAFETY_CAR' => 1,
        'ABANDONO' => 1,
    ];

    /**
     * Calcula y guarda los puntos para todas las predicciones de una carrera específica.
     *
     * @param Carrera $carrera
     * @return void
     */
    public function calcularPuntosCarrera(Carrera $carrera): void
    {
        // Cargar la relación 'resultado' y 'predicciones' para evitar N+1 queries.
        $carrera->load('resultado', 'predicciones');

        $resultado = $carrera->resultado;

        if (!$resultado) {
            Log::warning("Se intentó calcular los puntos para la carrera ID: {$carrera->id} pero no tiene un resultado cargado.");
            // O podrías lanzar una excepción: throw new \Exception("El resultado para la carrera {$carrera->nombre} no está disponible.");
            return;
        }

        foreach ($carrera->predicciones as $prediccion) {
            $puntos = $this->calcularPuntosPrediccion($prediccion, $resultado);
            $prediccion->update(['puntos_obtenidos' => $puntos]);
        }
    }

    /**
     * Calcula los puntos para una única predicción comparándola con el resultado.
     *
     * @param Prediccion $prediccion
     * @param Resultado $resultado
     * @return int
     */
    private function calcularPuntosPrediccion(Prediccion $prediccion, Resultado $resultado): int
    {
        $puntos = 0;

        $podioResultado = [
            $resultado->p1_piloto_id,
            $resultado->p2_piloto_id,
            $resultado->p3_piloto_id,
        ];

        // --- Puntos por Podio ---

        // Acierto P1 exacto
        if ($prediccion->p1_piloto_id === $resultado->p1_piloto_id) {
            $puntos += self::PUNTOS['P1_EXACTO'];
        }
        // Acierto P1 en otra posición del podio
        elseif (in_array($prediccion->p1_piloto_id, [$resultado->p2_piloto_id, $resultado->p3_piloto_id])) {
            $puntos += self::PUNTOS['PODIO_INCORRECTO'];
        }

        // Acierto P2 exacto
        if ($prediccion->p2_piloto_id === $resultado->p2_piloto_id) {
            $puntos += self::PUNTOS['P2_EXACTO'];
        }
        // Acierto P2 en otra posición del podio
        elseif (in_array($prediccion->p2_piloto_id, [$resultado->p1_piloto_id, $resultado->p3_piloto_id])) {
            $puntos += self::PUNTOS['PODIO_INCORRECTO'];
        }

        // Acierto P3 exacto
        if ($prediccion->p3_piloto_id === $resultado->p3_piloto_id) {
            $puntos += self::PUNTOS['P3_EXACTO'];
        }
        // Acierto P3 en otra posición del podio
        elseif (in_array($prediccion->p3_piloto_id, [$resultado->p1_piloto_id, $resultado->p2_piloto_id])) {
            $puntos += self::PUNTOS['PODIO_INCORRECTO'];
        }

        // --- Puntos por otros eventos ---

        // Acierto Safety Car
        if ($prediccion->safety_car == $resultado->safety_car) {
            $puntos += self::PUNTOS['SAFETY_CAR'];
        }

        // Acierto Piloto que abandona
        if ($prediccion->abandono_piloto_id === $resultado->abandono_piloto_id) {
            $puntos += self::PUNTOS['ABANDONO'];
        }

        return $puntos;
    }
}
