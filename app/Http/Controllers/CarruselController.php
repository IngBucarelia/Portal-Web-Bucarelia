<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Carrusel;
use Illuminate\Support\Facades\Storage;


class CarruselController extends Controller
{
    public function index()
    {
        $slides = Carrusel::all();
        return view('admin.carrusel.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.carrusel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:imagen,video',
            'archivo' => 'required|file|mimes:jpg,jpeg,png,mp4',
            'titulo' => 'nullable|string',
            'texto' => 'nullable|string',
        ]);
    
        // Obtener el nombre original del archivo
        $archivoNombre = time() . '_' . $request->file('archivo')->getClientOriginalName();
    
        // Mover el archivo a public/storage/carrusel
        $request->file('archivo')->move(public_path('storage/carrusel'), $archivoNombre);
    
        // Guardar la ruta en la base de datos (ruta accesible desde asset())
        Carrusel::create([
            'tipo' => $request->tipo,
            'archivo' => 'storage/carrusel/' . $archivoNombre,
            'titulo' => $request->input('titulo') ?? '',
            'texto' => $request->texto,
        ]);
    
        return redirect()->route('carrusel.index')->with('alerta', 'Slide agregado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $slide = Carrusel::findOrFail($id);
        $tipo = $request->input('tipo');
        $fileRequirement = $tipo !== $slide->tipo ? 'required' : 'nullable';
        $fileTypes = $tipo === 'video' ? 'mimes:mp4' : 'mimes:jpg,jpeg,png';

        $request->validate([
            'tipo' => 'required|in:imagen,video',
            'archivo' => $fileRequirement . '|file|' . $fileTypes,
            'titulo' => 'nullable|string',
            'texto' => 'nullable|string',
        ]);

        $previousFile = null;
        if ($request->hasFile('archivo')) {
            $archivoNombre = time() . '_' . $request->file('archivo')->getClientOriginalName();
            $request->file('archivo')->move(public_path('storage/carrusel'), $archivoNombre);

            $previousFile = str_replace('storage/', '', $slide->archivo);
            $slide->archivo = 'storage/carrusel/' . $archivoNombre;
        }

        $slide->tipo = $request->tipo;
        $slide->titulo = $request->input('titulo') ?? '';
        $slide->texto = $request->texto;
        $slide->save();

        if ($previousFile) {
            Storage::disk('public')->delete($previousFile);
        }

        return redirect()->route('carrusel.index')->with('alerta', 'Slide actualizado correctamente.');
    }


    public function destroy($id)
    {
        $slide = Carrusel::findOrFail($id);
    
        // Eliminar el archivo del almacenamiento
        Storage::disk('public')->delete($slide->archivo);
    
        // Eliminar el registro de la base de datos
        $slide->delete();
    
        return redirect()->route('carrusel.index')->with('alerta', 'Slide eliminado.');
    }
}
