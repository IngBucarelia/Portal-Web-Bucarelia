<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Modal;
use Illuminate\Support\Facades\Storage;


class ModalController extends Controller
{
    // Método para mostrar el modal en la vista principal

    public function index()
    {
        $modales = Modal::all(); 
        return view('admin.modal.index', compact('modales'));
    }


    public function showModal()
    {
        $modal = Modal::latest()->first(); // Obtiene el último modal registrado
        return view('Home.inicio', compact('modal'));
    }

    // Método para guardar o actualizar el modal
    public function saveModal(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'texto' => 'nullable|string',
            'imagen' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagenNombre = $request->file('imagen')->getClientOriginalName();
        $request->file('imagen')->move(public_path('storage/modales'), $imagenNombre);
        
        // Guarda solo la ruta relativa en la base de datos
        $imagenPath = 'modales/' . $imagenNombre;
        
        Modal::create([
            'titulo' => $request->titulo,
            'texto' => $request->texto,
            'imagen' => $imagenPath,
        ]);

        return redirect()->route('modal.index')->with('success', 'Modal guardado correctamente');
    }

    public function create()
    {
        return view('admin.modal.modal-form');
        // Asegúrate de que la vista existe
    }

    public function destroy($id)
    {
        $modal = Modal::findOrFail($id);

        // Eliminar la imagen asociada
        if ($modal->imagen) {
            Storage::disk('public')->delete($modal->imagen);
        }

        $modal->delete();

        return redirect()->route('modal.index')->with('success', 'Modal eliminado correctamente.');
    }
    public function edit($id)
    {
        $modal = Modal::findOrFail($id);
        return view('admin.modal.modal-form', compact('modal'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'texto' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $modal = Modal::findOrFail($id);
    
        // Si el usuario sube una nueva imagen, reemplazarla
        if ($request->hasFile('imagen')) {
            // Eliminar imagen anterior
            Storage::disk('public')->delete($modal->imagen);
    
            // Guardar la nueva imagen
            $imagenNombre = $request->file('imagen')->getClientOriginalName();
            $request->file('imagen')->move(public_path('storage/modales'), $imagenNombre);
            
            // Guarda solo la ruta relativa en la base de datos
            $imagenPath = 'modales/' . $imagenNombre;
            $modal->imagen = $imagenPath;
        }
    
        // Actualizar datos del modal
        $modal->titulo = $request->titulo;
        $modal->texto = $request->texto;
        $modal->save();
    
        return redirect()->route('modal.index')->with('success', 'Modal actualizado correctamente');
    }
    


}
