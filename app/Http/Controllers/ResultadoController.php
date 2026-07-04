<?php

namespace App\Http\Controllers;

use App\Models\Prediccion;
use App\Models\Carrera;
use App\Models\Piloto;
use App\Models\Resultado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ResultadoController extends Controller
{
    /**
     * Middleware para proteger las rutas solo para administradores.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (Auth::check() && Auth::user()->isAdmin()) {
                return $next($request);
            }
            return redirect('/dashboard')->withErrors('No tienes permiso para acceder a esta sección.');
        });
    }

    /**
     * Muestra una lista de los resultados.
     */
    public function index()
    {
        $resultados = Resultado::with(['carrera', 'pilotoP1', 'pilotoP2', 'pilotoP3', 'pilotoAbandono'])
            ->latest()
            ->paginate(10);

        return view('resultados.index', compact('resultados'));
    }

    /**
     * Muestra el formulario para crear un nuevo resultado.
     */
    public function create()
    {
        $carrerasSinResultado = Carrera::whereDoesntHave('resultado')->orderBy('fecha')->get();
        $pilotos = Piloto::orderBy('nombre_piloto')->get();

        return view('resultados.create', compact('carrerasSinResultado', 'pilotos'));
    }

    /**
     * Almacena un nuevo resultado en la base de datos.
     */
    public function store(Request $request)
    {
        $request->merge(['safety_car' => $request->has('safety_car')]);

        $validated = $request->validate([
            'carrera_id' => ['required', 'exists:carreras,id', Rule::unique('resultados')],
            'p1_piloto_id' => ['required', 'exists:pilotos,id'],
            'p2_piloto_id' => ['required', 'exists:pilotos,id', 'different:p1_piloto_id'],
            'p3_piloto_id' => ['required', 'exists:pilotos,id', 'different:p1_piloto_id', 'different:p2_piloto_id'],
            'safety_car' => ['required', 'boolean'],
            'abandono_piloto_id' => ['nullable', 'exists:pilotos,id'],
        ], [
            'carrera_id.unique' => 'Ya existe un resultado para esta carrera.',
            'p2_piloto_id.different' => 'El piloto del 2do puesto debe ser diferente al del 1er puesto.',
            'p3_piloto_id.different' => 'El piloto del 3er puesto debe ser diferente a los dos primeros.',
        ]);

        $resultado = Resultado::create($validated);

        $this->calcularPuntosPredicciones($resultado);

        return redirect()->route('resultados.index')->with('success', 'Resultado de la carrera guardado exitosamente.');
    }

    /**
     * Muestra el formulario para editar un resultado existente.
     */
    public function edit(Resultado $resultado)
    {
        $resultado->load('carrera');
        $pilotos = Piloto::orderBy('nombre_piloto')->get();

        return view('resultados.edit', compact('resultado', 'pilotos'));
    }

    /**
     * Actualiza un resultado existente y recalcula los puntos de las predicciones asociadas.
     */
    public function update(Request $request, Resultado $resultado)
    {
        $request->merge(['safety_car' => $request->has('safety_car')]);

        $validated = $request->validate([
            'p1_piloto_id' => ['required', 'exists:pilotos,id'],
            'p2_piloto_id' => ['required', 'exists:pilotos,id', 'different:p1_piloto_id'],
            'p3_piloto_id' => ['required', 'exists:pilotos,id', 'different:p1_piloto_id', 'different:p2_piloto_id'],
            'safety_car' => ['required', 'boolean'],
            'abandono_piloto_id' => ['nullable', 'exists:pilotos,id'],
        ], [
            'p2_piloto_id.different' => 'El piloto del 2do puesto debe ser diferente al del 1er puesto.',
            'p3_piloto_id.different' => 'El piloto del 3er puesto debe ser diferente a los dos primeros.',
        ]);

        $resultado->update($validated);

        // Recalculamos los puntos de todas las predicciones de esa carrera con el resultado actualizado.
        $this->calcularPuntosPredicciones($resultado);

        return redirect()->route('resultados.index')->with('success', 'Resultado actualizado y puntajes recalculados correctamente.');
    }

    /**
     * Muestra la comparación entre las predicciones de todos los participantes
     * y el resultado real de una carrera específica.
     */
    public function comparar(Carrera $carrera)
    {
        $carrera->load(['resultado.pilotoP1', 'resultado.pilotoP2', 'resultado.pilotoP3', 'resultado.pilotoAbandono']);

        if (! $carrera->resultado) {
            return redirect()->route('resultados.index')->withErrors('Esta carrera aún no tiene un resultado cargado.');
        }

        $predicciones = Prediccion::with(['participante', 'pilotoP1', 'pilotoP2', 'pilotoP3', 'pilotoAbandono'])
            ->where('carrera_id', $carrera->id)
            ->orderByDesc('puntos_obtenidos')
            ->get();

        return view('resultados.comparar', compact('carrera', 'predicciones'));
    }

    /**
     * Calcula y guarda los puntos obtenidos por cada predicción de la carrera
     * asociada al resultado dado.
     */
    private function calcularPuntosPredicciones(Resultado $resultado): void
    {
        $predicciones = Prediccion::where('carrera_id', $resultado->carrera_id)->get();

        $podioReal = [$resultado->p1_piloto_id, $resultado->p2_piloto_id, $resultado->p3_piloto_id];

        foreach ($predicciones as $prediccion) {
            $puntos = 0;

            if ($prediccion->p1_piloto_id == $resultado->p1_piloto_id) {
                $puntos += 3;
            }
            if ($prediccion->p2_piloto_id == $resultado->p2_piloto_id) {
                $puntos += 2;
            }
            if ($prediccion->p3_piloto_id == $resultado->p3_piloto_id) {
                $puntos += 1;
            }

            if ($prediccion->p1_piloto_id != $resultado->p1_piloto_id && in_array($prediccion->p1_piloto_id, $podioReal)) {
                $puntos += 1;
            }
            if ($prediccion->p2_piloto_id != $resultado->p2_piloto_id && in_array($prediccion->p2_piloto_id, $podioReal)) {
                $puntos += 1;
            }
            if ($prediccion->p3_piloto_id != $resultado->p3_piloto_id && in_array($prediccion->p3_piloto_id, $podioReal)) {
                $puntos += 1;
            }

            if ($prediccion->safety_car == $resultado->safety_car) {
                $puntos += 1;
            }

            if ($prediccion->abandono_piloto_id && $prediccion->abandono_piloto_id == $resultado->abandono_piloto_id) {
                $puntos += 1;
            }

            $prediccion->update(['puntos_obtenidos' => $puntos]);
        }
    }
}