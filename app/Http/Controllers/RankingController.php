<?php

namespace App\Http\Controllers;

use App\Models\Participante;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RankingController extends Controller
{
    public function index(): View
    {
        // Usamos withSum para obtener la suma de 'puntos_obtenidos' de la relación 'predicciones'.
        // Laravel creará una propiedad virtual llamada 'predicciones_sum_puntos_obtenidos'.
        $participantes = Participante::withSum('predicciones', 'puntos_obtenidos')
            ->orderBy('predicciones_sum_puntos_obtenidos', 'desc') // Ordenamos por la suma calculada
            ->paginate(15); // Paginamos los resultados

        return view('ranking.index', [
            'participantes' => $participantes
        ]);
    }
}
