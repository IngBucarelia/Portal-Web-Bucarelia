<?php

namespace App\Http\Controllers;

use App\Models\Proceso;
use Illuminate\Http\Request;

// app/Http/Controllers/ProcesoController.php
class ProcesoController extends Controller
{
    public function index()
    {
        $procesos = Proceso::orderBy('nombre')->get();

        return view('procesos.index', compact('procesos'));
    }

    public function create()
    {
        return redirect()->route('procesos.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        Proceso::create($validated);

        return redirect()->route('procesos.index')
            ->with('success', 'Proceso creado correctamente.');
    }

    public function edit(Proceso $proceso)
    {
        return redirect()->route('procesos.index');
    }

    public function update(Request $request, Proceso $proceso)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
        ]);

        $proceso->update($validated);

        return redirect()->route('procesos.index')
            ->with('success', 'Proceso actualizado correctamente.');
    }

    public function destroy(Proceso $proceso)
    {
        $proceso->delete();

        return redirect()->route('procesos.index')
            ->with('success', 'Proceso eliminado correctamente.');
    }
}