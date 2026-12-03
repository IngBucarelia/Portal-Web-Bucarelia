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
    try {
        // 1. Validación con los nuevos límites (500MB = 512000 KB)
        $request->validate([
            'titulo' => 'required|max:200',
            'archivo' => 'required|file|mimes:mp4,mov,avi,jpg,jpeg,png|max:512000'
        ], [
            'archivo.max' => 'El archivo es demasiado grande (máximo 500MB).',
            'archivo.mimes' => 'El formato del archivo no es permitido.'
        ]);

        if ($request->hasFile('archivo')) {
            $file = $request->file('archivo');
            $nombre = time() . '_' . $file->getClientOriginalName();

            // 2. Guardar físicamente el archivo
            // Se guarda en storage/app/public/multimedia
            $ruta = $file->storeAs(
                'multimedia',
                $nombre,
                'public'
            );

            // 3. Crear el registro en la base de datos
            // Usamos \App\Models\Multimedia para asegurar la ruta del modelo
            \App\Models\Multimedia::create([
                'titulo' => $request->titulo,
                'descripcion' => $request->descripcion,
                'archivo' => $ruta,
                'tipo' => $file->getClientOriginalExtension(),
                'creado_por' => auth()->user()->name,
                'activo' => 1 // Lo dejamos activo por defecto
            ]);

            return back()->with('success', '¡Excelente! El archivo se subió y registró correctamente.');
        }

        return back()->withErrors(['archivo' => 'No se pudo procesar el archivo.']);

    } catch (\Illuminate\Http\Exceptions\PostTooLargeException $e) {
        // Este catch atrapa el error 413 que viste en la imagen
        return back()->withErrors(['archivo' => 'El archivo es demasiado pesado para la configuración actual del servidor.']);
    } catch (\Exception $e) {
        // Este catch atrapa cualquier otro error (BD, permisos, etc.)
        return back()->withErrors(['archivo' => 'Ocurrió un error inesperado: ' . $e->getMessage()]);
    }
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