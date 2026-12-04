<?php

namespace App\Http\Controllers;

use App\Models\Recurso;
use Illuminate\Http\Request;

class RecursoController extends Controller
{
    public function index()
    {
        $recursos = Recurso::orderBy('nombre')->get();
        return view('recursos.index', compact('recursos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        Recurso::create($validated);

        return redirect()->route('recursos.index')
            ->with('success', 'Recurso creado correctamente.');
    }

    public function update(Request $request, Recurso $recurso)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $recurso->update($validated);

        return redirect()->route('recursos.index')
            ->with('success', 'Recurso actualizado correctamente.');
    }

    public function destroy(Recurso $recurso)
    {
        $recurso->delete();

        return redirect()->route('recursos.index')
            ->with('success', 'Recurso eliminado correctamente.');
    }
}