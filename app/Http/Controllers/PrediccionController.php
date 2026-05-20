<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrediccionRequest;
use App\Models\Prediccion;
use App\Models\Participante;
use App\Models\Carrera;
use App\Models\Piloto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;

class PrediccionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Prediccion::with(['carrera', 'participante', 'pilotoP1', 'pilotoP2', 'pilotoP3'])
            ->latest('created_at');

        $participante = null;

        // Si se pasa un ID de participante, filtramos las predicciones
        if ($request->has('participante_id')) {
            $participanteId = $request->input('participante_id');
            $query->where('participante_id', $participanteId);
            $participante = Participante::find($participanteId);
        }

        // Filtrar por sprint o carrera normal
        if ($request->has('is_sprint')) {
            $query->where('is_sprint', $request->input('is_sprint'));
        }


        $predicciones = $query->paginate(15);

        return view('predicciones.index', [
            'predicciones' => $predicciones,
            'participante' => $participante, // Pasamos el participante a la vista
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Obtener la próxima carrera (la más cercana en el futuro)
        $proximaCarrera = Carrera::proxima()->first();

        // Obtener todos los pilotos para los selectores del formulario
        $pilotos = Piloto::orderBy('nombre_piloto')->get();

        // Obtener todos los participantes para el selector
        $participantes = Participante::orderBy('participante')->get();

        return view('predicciones.create', [
            'proximaCarrera' => $proximaCarrera,
            'pilotos' => $pilotos,
            'participantes' => $participantes,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePrediccionRequest $request)
    {
        $validatedData = $request->validated();

        // Aseguramos que 'safety_car' tenga un valor booleano
        $validatedData['safety_car'] = $request->has('safety_car');
        $validatedData['is_sprint'] = $request->input('is_sprint', false);

        // Usamos updateOrCreate para evitar duplicados.
        // Si ya existe una predicción para ese participante y carrera (y tipo de carrera), la actualiza.
        // Si no, la crea.
        Prediccion::updateOrCreate(
            [
                'participante_id' => $validatedData['participante_id'],
                'carrera_id' => $validatedData['carrera_id'],
                'is_sprint' => $validatedData['is_sprint'],
            ],
            $validatedData
        );


        return redirect()->route('predicciones.create')
                         ->with('success', '¡Tu predicción ha sido guardada con éxito!');
    }

    /**
     * Obtiene la próxima carrera y devuelve el formulario como HTML para una petición AJAX.
     */
    public function getProximaCarreraAjax(Request $request)
    {
        // Obtenemos la fecha de la carrera actual desde la petición AJAX.
        // Puede ser null si es la primera vez que se carga o no hay carrera mostrada.
        $fechaDesde = $request->input('fecha_actual');

        // Usamos el scope 'proxima' con la fecha que recibimos para encontrar la siguiente carrera.
        $proximaCarrera = Carrera::proxima($fechaDesde)->first();

        if (! $proximaCarrera) {
            // No se encontró carrera, devolvemos una respuesta vacía con código 204 (No Content)
            return response()->noContent();
        }

        $pilotos = Piloto::orderBy('nombre_piloto', 'asc')->get();
        $participantes = Participante::orderBy('participante')->get();

        // Renderizamos solo la vista parcial del formulario y la devolvemos como respuesta
        return view('predicciones._form', compact('proximaCarrera', 'pilotos', 'participantes'));
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function all()
    {
        $predicciones = Prediccion::with(['carrera', 'participante', 'pilotoP1', 'pilotoP2', 'pilotoP3'])
            ->latest('created_at')
            ->get()
            ->groupBy('participante.participante');

        return view('predicciones._all', compact('predicciones'));
    }
}
