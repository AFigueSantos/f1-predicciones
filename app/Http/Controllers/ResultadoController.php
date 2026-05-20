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
        // Este middleware se asegura de que solo los usuarios administradores puedan acceder
        // a los métodos de este controlador.
        $this->middleware(function ($request, $next) {
            if (Auth::check() && Auth::user()->isAdmin()) {
                return $next($request);
            }
            // Si no es admin, lo redirige al dashboard con un error.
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
        // Obtenemos las carreras que aún no tienen un resultado cargado.
        $carrerasSinResultado = Carrera::whereDoesntHave('resultado')->orderBy('fecha')->get();
        $pilotos = Piloto::orderBy('nombre_piloto')->get();

        return view('resultados.create', compact('carrerasSinResultado', 'pilotos'));
    }

    /**
     * Almacena un nuevo resultado en la base de datos.
     */
    public function store(Request $request)
    {
        // Aseguramos que 'safety_car' tenga un valor booleano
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

        // 1. Creamos el resultado oficial de la carrera
        $resultado = Resultado::create($validated);

        // 2. Obtenemos todas las predicciones para esa carrera
        $predicciones = Prediccion::where('carrera_id', $resultado->carrera_id)->get();

        // Array con los pilotos del podio real para facilitar la comprobación
        $podioReal = [$resultado->p1_piloto_id, $resultado->p2_piloto_id, $resultado->p3_piloto_id];

        // 3. Iteramos sobre cada predicción para calcular sus puntos
        foreach ($predicciones as $prediccion) {
            $puntos = 0;

            // Puntos por acierto exacto de posición
            if ($prediccion->p1_piloto_id == $resultado->p1_piloto_id) {
                $puntos += 3;
            }
            if ($prediccion->p2_piloto_id == $resultado->p2_piloto_id) {
                $puntos += 2;
            }
            if ($prediccion->p3_piloto_id == $resultado->p3_piloto_id) {
                $puntos += 1;
            }

            // Puntos por piloto en podio pero en posición incorrecta
            if ($prediccion->p1_piloto_id != $resultado->p1_piloto_id && in_array($prediccion->p1_piloto_id, $podioReal)) {
                $puntos += 1;
            }
            if ($prediccion->p2_piloto_id != $resultado->p2_piloto_id && in_array($prediccion->p2_piloto_id, $podioReal)) {
                $puntos += 1;
            }
            if ($prediccion->p3_piloto_id != $resultado->p3_piloto_id && in_array($prediccion->p3_piloto_id, $podioReal)) {
                $puntos += 1;
            }

            // Puntos por acertar Safety Car
            if ($prediccion->safety_car == $resultado->safety_car) {
                $puntos += 1;
            }

            // Puntos por acertar abandono
            if ($prediccion->abandono_piloto_id && $prediccion->abandono_piloto_id == $resultado->abandono_piloto_id) {
                $puntos += 1;
            }

            // 4. Actualizamos la predicción con los puntos obtenidos
            $prediccion->update(['puntos_obtenidos' => $puntos]);
        }

        return redirect()->route('resultados.index')->with('success', 'Resultado de la carrera guardado exitosamente.');
    }
}
