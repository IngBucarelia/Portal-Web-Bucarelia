<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
   use App\Models\DocumentoSGC;
use App\Models\SolicitudAjuste;

class SolicitudAjusteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'documento_id'=>'required',
            'comentario'=>'required'
        ]);

        SolicitudAjuste::create([
            'documento_sgc_id'=>$request->documento_id,
            'user_id'=>auth()->id(),
            'comentario'=>$request->comentario
        ]);

        return back()->with('success','Solicitud enviada');
    }

    public function index()
    {
        $ajustes = SolicitudAjuste::with('documento','user')
            ->orderBy('created_at','desc')
            ->get();

        return view('sgc.ajustes.index', compact('ajustes'));
    }

    public function show(SolicitudAjuste $ajuste)
    {
        return view('sgc.ajustes.show', compact('ajuste'));
    }

   public function atender(Request $request, SolicitudAjuste $ajuste)
    {
        $data = $request->validate([
            'estado' => 'required|in:pendiente,aprobada,rechazada',
            'respuesta' => 'nullable|string'
        ]);
    
        $ajuste->update($data);
    
        return redirect()
            ->route('sgc.ajustes.index')
            ->with('success','Solicitud actualizada');
    }

 

    public function porDocumento(DocumentoSGC $documento)
    {
        $ajustes = $documento->solicitudesAjuste()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('sgc.ajustes.index', compact('documento', 'ajustes'));
    }
}
