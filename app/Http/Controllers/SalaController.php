<?php

namespace App\Http\Controllers;

use App\Models\Sala;
use Illuminate\Http\Request;

class SalaController extends Controller
{
    public function index()
    {
        $salas = Sala::orderBy('nombre')->get();
        return view('salas.index', compact('salas'));
    }

    public function create()
    {
        return redirect()->route('salas.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'nullable|string|max:255',
            'capacidad' => 'nullable|numeric',
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'activo' => 'required|boolean',
        ]);

        Sala::create($validated);

        return redirect()->route('salas.index')
            ->with('success', 'Sala creada correctamente.');
    }

    public function edit(Sala $sala)
    {
        return redirect()->route('salas.index');
    }

    public function update(Request $request, Sala $sala)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'nullable|string|max:255',
            'capacidad' => 'nullable|numeric',
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'activo' => 'required|boolean',
        ]);

        $sala->update($validated);

        return redirect()->route('salas.index')
            ->with('success', 'Sala actualizada correctamente.');
    }

    public function destroy(Sala $sala)
    {
        $sala->delete();

        return redirect()->route('salas.index')
            ->with('success', 'Sala eliminada correctamente.');
    }
}