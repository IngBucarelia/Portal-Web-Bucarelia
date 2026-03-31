<?php

namespace App\Http\Controllers;

use App\Models\Vacante;
use Illuminate\Http\Request;

class VacanteController extends Controller
{
    public function index()
    {
        
        $vacantes = Vacante::withCount('postulaciones')->get();

        return view('vacantes.index', compact('vacantes'));
    }

    public function create()
    {
        return view('vacantes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'estudios' => 'required',
            'conocimientos' => 'required',
            'destrezas' => 'required',
            'experiencia' => 'required',
        ]);

        Vacante::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'estudios' => $request->estudios,
            'conocimientos' => $request->conocimientos,
            'destrezas' => $request->destrezas,
            'experiencia' => $request->experiencia,
            'requisitos_adicionales' => $request->requisitos_adicionales,
            'activa' => $request->has('activa'),
        ]);

        return redirect()->route('vacantes.index')
            ->with('success','Vacante creada correctamente');
    }

    public function edit(Vacante $vacante)
    {
        return view('vacantes.edit', compact('vacante'));
    }

    public function update(Request $request, Vacante $vacante)
    {
        $vacante->update($request->all());

        return redirect()->route('vacantes.index')
            ->with('success','Vacante actualizada');
    }

    public function destroy(Vacante $vacante)
    {
        $vacante->delete();

        return back()->with('success','Vacante eliminada');
    }

    public function desactivar($id)
{
    $vacante = Vacante::findOrFail($id);

    $vacante->update([
        'estado' => 'no_disponible'
    ]);

    return back()->with('success','Vacante desactivada correctamente');
}
    
    
}