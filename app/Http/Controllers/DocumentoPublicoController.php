<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DocumentoPublico;
use Illuminate\Support\Facades\Storage;

class DocumentoPublicoController extends Controller {
    
    public function index() {
        $documentos = DocumentoPublico::query()->get()->fresh();
        return view('admin.documentos_publicos.index', compact('documentos'));
    }

    public function create() {
        return view('admin.documentos_publicos.create');
    }

    public function store(Request $request) {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'archivo' => 'required|mimes:pdf|max:2048'
        ]);
    
        // Guardar en public/storage/documentos
        $archivoNombre = time() . '_' . $request->file('archivo')->getClientOriginalName();
        $archivoPath = $request->file('archivo')->move(public_path('storage/documentos_publicos'), $archivoNombre);
    
        DocumentoPublico::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'archivo' => 'storage/documentos_publicos/' . $archivoNombre, // Ruta pública
        ]);
    
        return redirect()->route('documentos_publicos.index')->with('success', 'Documento agregado correctamente');
    }
    

    public function show(DocumentoPublico $documentoPublico) {
        return view('documentos_publicos.show', compact('documentoPublico'));
    }

    public function edit($id) {
        $documentoPublico = DocumentoPublico::findOrFail($id);
        return view('admin.documentos_publicos.edit', compact('documentoPublico'));
    }
    

    public function update(Request $request, $id) {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'archivo' => 'nullable|mimes:pdf|max:2048',
        ]);
    
        $documento = DocumentoPublico::findOrFail($id);
    
        if ($request->hasFile('archivo')) {
            // Eliminar el archivo anterior si existe
            if ($documento->archivo) {
                Storage::delete(str_replace('storage/', 'public/', $documento->archivo));
            }
    
            // Guardar el nuevo archivo
            $archivoNombre = time() . '_' . $request->file('archivo')->getClientOriginalName();
            $archivoPath = $request->file('archivo')->move(public_path('storage/documentos_publicos'), $archivoNombre);
    
            // Guardar solo la ruta pública en la base de datos
            $documento->archivo = 'storage/documentos_publicos/' . $archivoNombre;
        }
    
        // Actualizar datos del documento
        $documento->titulo = $request->titulo;
        $documento->descripcion = $request->descripcion;
        $documento->save();
    
        return redirect()->route('documentos_publicos.index')->with('success', 'Documento actualizado correctamente.');
    }
    
    

    public function destroy($id)
{
    $documento = DocumentoPublico::findOrFail($id);

    // Eliminar el archivo del almacenamiento
    Storage::disk('public')->delete(str_replace('storage/', '', $documento->archivo));

    // Eliminar el registro de la base de datos
    $documento->delete();

    return redirect()->route('documentos_publicos.index')->with('success', 'Documento eliminado correctamente.');
}

public function mostrarDocumentos()
{
    $documentos = DocumentoPublico::all(); // Obtener todos los documentos

    return view('contacto.docPublicos', compact('documentos')); 
}




    
    
}
