<?php

namespace App\Http\Controllers;

use App\Models\Participante;
use Illuminate\Http\Request;

class ParticipanteController extends Controller
{
    public function index()
    {
        $participantes = Participante::orderBy('participante')->get();

        return view('participantes.index', compact('participantes'));
    }

    public function create()
    {
        return view('participantes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'participante' => 'required|string|max:255',
        ]);

        Participante::create($validated);

        return redirect()->route('participantes.index')->with('success', 'Participante creado correctamente.');
    }

    public function edit(Participante $participante)
    {
        return view('participantes.edit', compact('participante'));
    }

    public function update(Request $request, Participante $participante)
    {
        $validated = $request->validate([
            'participante' => 'required|string|max:255',
        ]);

        $participante->update($validated);

        return redirect()->route('participantes.index')->with('success', 'Participante actualizado correctamente.');
    }

    public function destroy(Participante $participante)
    {
        $participante->delete();

        return redirect()->route('participantes.index')->with('success', 'Participante eliminado correctamente.');
    }
}