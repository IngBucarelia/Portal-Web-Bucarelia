<?php

namespace App\Http\Controllers;

use App\Models\Postulacion;
use App\Models\Vacante;
use Illuminate\Http\Request;
use Carbon\Carbon;


class PostulacionController extends Controller
{   // aca estan las vacantes al publico con la funcionalidad 


    public function vacantesPublic()
    {
        $vacantes = Vacante::where('estado','activa')
            ->withCount('postulaciones')
            ->get();

        return view('public.vacantes', compact('vacantes'));
    }
    public function create($id)
    {
        $vacante = Vacante::findOrFail($id);
        return view('postulaciones.create', compact('vacante'));
    }

    public function store(Request $request)
{
    $request->validate([
        'documento' => 'required',
        'nombre' => 'required',
        'email' => 'required|email',
        'celular_principal' => 'required',
        'acepta_requisitos' => 'required',
        'acepta_datos' => 'required',
        'cv' => 'nullable|mimes:pdf|max:2048'
    ]);
    $edad = Carbon::parse($request->fecha_nacimiento)->age;

    $cv = null;

    if($request->hasFile('cv')){
        $file = $request->file('cv');
        $nombre = time().'_'.$request->documento.'.'.$file->getClientOriginalExtension();
        
        // ESTA ES LA CLAVE: 
        // Movemos el archivo directamente a /public/storage/cv
        $file->move(public_path('storage/cv'), $nombre);
        
        // Guardamos solo el nombre en la base de datos
        $cv = $nombre;
    }

    Postulacion::create([
            ...$request->all(),
            'cv' => $cv,
            'edad' => $edad
        ]);
    
        return back()->with('success','Postulaci贸n enviada correctamente');
    }
    
    public function formConsulta()
    {
        return view('public.consultar');
    }
    
        public function consultar(Request $request)
    {
        $request->validate([
            'documento' => 'required'
        ]);
    
        $postulaciones = Postulacion::with('vacante')
            ->where('documento', $request->documento)
            ->get();
    
        if($postulaciones->isEmpty()){
            return back()->with('error','No se encontraron postulaciones');
        }
    
        return view('public.resultado', compact('postulaciones'));
    }
}