<?php

namespace App\Http\Controllers;

use App\Models\Proceso;
use Illuminate\Http\Request;

// app/Http/Controllers/ProcesoController.php
class ProcesoController extends Controller
{
    public function index()
    {
        $procesos = Proceso::all();
        return view('procesos.index', compact('procesos'));
    }

    public function create()
    {
        return view('procesos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'=>'required'
        ]);

        Proceso::create($request->all());
        return redirect()->route('procesos.index');
    }

    public function edit(Proceso $proceso)
    {
        return view('procesos.create', compact('proceso'));
    }

    public function update(Request $request, Proceso $proceso)
    {
        $request->validate([
            'nombre'=>'required'
        ]);

        $proceso->update($request->all());
        return redirect()->route('procesos.index');
    }

    public function destroy(Proceso $proceso)
    {
        $proceso->delete();
        return back();
    }
}