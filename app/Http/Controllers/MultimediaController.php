<?php

namespace App\Http\Controllers;

use App\Models\Multimedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MultimediaController extends Controller
{

    public function index()
    {
        $multimedia = Multimedia::where('activo',1)->latest()->get();

        return view('multimedia.index', compact('multimedia'));
    }

    public function create()
    {
        return view('multimedia.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:200',
            'archivo' => 'required|file|mimes:mp4,mov,avi,jpg,jpeg,png|max:51200'
        ]);

        $file = $request->file('archivo');

        $nombre = time().'_'.$file->getClientOriginalName();

        // guarda en storage/app/public/multimedia
        $ruta = $file->storeAs(
            'multimedia',
            $nombre,
            'public'
        );

        Multimedia::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'archivo' => $ruta,
            'tipo' => $file->getClientOriginalExtension(),
            'creado_por' => auth()->user()->name
        ]);

        return back()->with('success','Archivo cargado correctamente');
    }


    public function descargar(Multimedia $multimedia)
    {
        $multimedia->increment('descargas');

        $ruta = storage_path('app/public/'.$multimedia->archivo);

        return response()->download(
            $ruta,
            $multimedia->titulo.'.'.$multimedia->tipo
        );
    }

    public function destroy(Multimedia $multimedia)
    {
        Storage::disk('public')->delete($multimedia->archivo);

        $multimedia->delete();

        return back()->with('success','Archivo eliminado');
    }

}