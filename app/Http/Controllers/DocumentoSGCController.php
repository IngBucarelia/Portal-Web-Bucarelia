<?php

namespace App\Http\Controllers;

use App\Models\DocumentoDescarga;
use App\Models\DocumentoSGC;
use App\Models\Proceso;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentoSGCController extends Controller
{
    public function index()
{
    $user = auth()->user();

    if ($user->tienePermiso('sgc.manage')) {
        $documentos = DocumentoSGC::with('proceso', 'roles')->get();
        return view('sgc.index', compact('documentos'));
    }
    

    // El ID del área/rol del usuario actual
    $rolId = $user->effectiveRol()?->id ?? $user->area_de_trabajo;

    $documentos = DocumentoSGC::with('proceso', 'roles')
        ->where('activo', true) // 1. Primero: Solo documentos activos
        ->where(function ($query) use ($rolId) {
            // Condición A: Ver si el documento es transversal
          $query->where('transversal', 1);

            // Condición B: Ver si el rol del usuario está asociado al documento
            if ($rolId) {
                $query->orWhereHas('roles', function ($q) use ($rolId) {
                    $q->where('roles.id', $rolId);
                });
            }
            
            
        })
        ->get();
        



    return view('sgc.index', compact('documentos'));
}

    public function create()
    {
        $procesos = Proceso::all();
        $roles = Rol::all();

        return view('sgc.documentos.create', compact('procesos','roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'  => 'required|string|max:255',
            'archivo' => 'required|mimes:pdf'
        ]);
    
        $archivo = $request->file('archivo');
    
        $nombreArchivo = time().'_'.$archivo->getClientOriginalName();
    
        $rutaDestino = public_path('storage/documentos');
    
        $archivo->move($rutaDestino, $nombreArchivo);
    
        $path = 'documentos/'.$nombreArchivo;
    
        $doc = DocumentoSGC::create([
            'codigo'      => $request->codigo,
            'titulo'      => $request->titulo,
            'descripcion' => $request->descripcion,
            'proceso_id'  => $request->proceso_id,
            'archivo'     => $path,
            'transversal' => $request->has('transversal'),
            'activo'      => true
        ]);
    
        if($request->has('transversal')){
    
            $roles = Rol::pluck('id')->toArray();
    
            $doc->roles()->sync($roles);
    
        }else{
    
            $doc->roles()->sync($request->roles ?? []);
    
        }
    
        return redirect()
            ->route('sgc.documentos.index')
            ->with('success','Documento cargado correctamente');
    }

    public function edit(DocumentoSGC $documento)
    {
        $procesos = Proceso::all();
        $roles = Rol::all();
    
        return view('sgc.documentos.edit', compact(
            'documento',
            'procesos',
            'roles'
        ));
    }

    public function update(Request $request, DocumentoSGC $documento)
    {
        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'archivo' => 'nullable|mimes:pdf'
        ]);
    
        if($request->hasFile('archivo')){
    
            $rutaAnterior = public_path('storage/'.$documento->archivo);
    
            if(file_exists($rutaAnterior)){
                unlink($rutaAnterior);
            }
    
            $archivo = $request->file('archivo');
    
            $nombreArchivo = time().'_'.$archivo->getClientOriginalName();
    
            $rutaDestino = public_path('storage/documentos');
    
            $archivo->move($rutaDestino, $nombreArchivo);
    
            $data['archivo'] = 'documentos/'.$nombreArchivo;
        }
    
        $data['codigo'] = $request->codigo;
        $data['descripcion'] = $request->descripcion;
        $data['transversal'] = $request->has('transversal');
    
        $documento->update($data);
    
        if($request->has('transversal')){
    
            $roles = Rol::pluck('id')->toArray();
    
            $documento->roles()->sync($roles);
    
        }else{
    
            $documento->roles()->sync($request->roles ?? []);
    
        }
    
        return redirect()
            ->route('sgc.documentos.index')
            ->with('success','Documento actualizado correctamente');
    }

    public function destroy(DocumentoSGC $documento)
    {
        Storage::disk('public')->delete($documento->archivo);
        $documento->delete();

        return back();
    }


    public function descargar(DocumentoSGC $documento)
    {
        $ruta = public_path('storage/'.$documento->archivo);
    
        abort_if(!file_exists($ruta), 404);
    
        $documento->descargas()->create([
            'user_id' => auth()->id()
        ]);
    
        return response()->download($ruta, $documento->codigo.'.pdf');
    }
}