<?php

namespace App\Http\Controllers;

use App\Models\Sala;
use Illuminate\Http\Request;

class SalaController extends Controller
{
    public function index() {
        $salas = Sala::all();
        return view('salas.index', compact('salas'));
    }

    public function create() {
        return view('salas.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nombre'=>'required',
            'capacidad'=>'nullable|numeric'
        ]);

        Sala::create($request->all());
        return redirect()->route('salas.index');
    }

    public function edit(Sala $sala) {
        return view('salas.edit', compact('sala'));
    }

    public function update(Request $request, Sala $sala) {
        $sala->update($request->all());
        return redirect()->route('salas.index');
    }

    public function destroy(Sala $sala) {
        $sala->delete();
        return back();
    }
}