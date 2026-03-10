<?php

namespace App\Http\Controllers;

use App\Models\Recurso;
use Illuminate\Http\Request;

class RecursoController extends Controller
{
    public function index() {
        $recursos = Recurso::all();
        return view('recursos.index', compact('recursos'));
    }

    public function store(Request $request) {
        $request->validate(['nombre'=>'required']);
        Recurso::create($request->all());
        return back();
    }

    public function destroy(Recurso $recurso) {
        $recurso->delete();
        return back();
    }
}