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
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'documento' => 'required|string|max:50',
        ], [
            'documento.required' => 'Por favor ingresa tu número de documento.',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $validator->errors()->first('documento'),
                ], 422);
            }

            return back()->withErrors($validator)->withInput();
        }

        $documento = trim((string) $request->input('documento'));

        $postulaciones = Postulacion::with('vacante')
            ->where('documento', $documento)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        if ($postulaciones->isEmpty()) {
            $mensaje = 'No se encontraron postulaciones registradas para este número de documento.';
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $mensaje,
                ], 404);
            }

            return back()->with('error', $mensaje)->withInput();
        }

        if ($request->expectsJson()) {
            $labels = [
                'pendiente' => 'Recibida',
                'en_revision' => 'En revisión',
                'en_proceso' => 'En proceso',
                'finalista' => 'Finalista',
                'aceptado' => 'Aceptado',
                'rechazado' => 'No seleccionado',
            ];

            $steps = [
                'pendiente' => 0,
                'en_revision' => 1,
                'en_proceso' => 2,
                'finalista' => 3,
                'aceptado' => 4,
                'rechazado' => 4,
            ];

            $items = $postulaciones->map(function (Postulacion $p) use ($labels, $steps) {
                $estado = (string) ($p->estado ?: 'pendiente');

                return [
                    'vacante' => $p->vacante->titulo ?? 'Vacante registrada',
                    'estado' => $estado,
                    'estado_label' => $labels[$estado] ?? ucfirst(str_replace('_', ' ', $estado)),
                    'step' => $steps[$estado] ?? 0,
                    'rechazado' => $estado === 'rechazado',
                    'fecha' => $p->created_at ? $p->created_at->format('d/m/Y') : '—',
                ];
            })->values();

            return response()->json([
                'ok' => true,
                'nombre' => (string) ($postulaciones->first()->nombre ?? ''),
                'documento' => $documento,
                'postulaciones' => $items,
            ]);
        }

        return view('public.resultado', compact('postulaciones'));
    }
}