<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CarreraController extends Controller
{
    /**
     * Muestra una lista de las carreras.
     */
    public function index(): View
    {
        $carreras = Carrera::orderBy('fecha', 'desc')->get();
        return view('carreras.index', compact('carreras'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('carreras.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'circuito' => 'required|string|max:255',
            'fecha' => 'required|date',
            'is_sprint' => 'nullable|boolean',
        ]);

        $validated['is_sprint'] = $request->has('is_sprint');

        Carrera::create($validated);

        return redirect()->route('carreras.index')->with('success', 'Carrera creada con éxito.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Carrera $carrera): View
    {
        return view('carreras.edit', compact('carrera'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Carrera $carrera): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'circuito' => 'required|string|max:255',
            'fecha' => 'required|date',
            'is_sprint' => 'nullable|boolean',
        ]);

        $validated['is_sprint'] = $request->has('is_sprint');

        $carrera->update($validated);

        return redirect()->route('carreras.index')->with('success', 'Carrera actualizada con éxito.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Carrera $carrera): RedirectResponse
    {
        $carrera->delete();
        return redirect()->route('carreras.index')->with('success', 'Carrera eliminada con éxito.');
    }
}
