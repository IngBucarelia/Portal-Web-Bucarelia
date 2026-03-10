<?php

namespace App\Http\Controllers;

use App\Models\DocumentoDescarga;

class DocumentoDescargaController extends Controller
{
    public function index()
    {
        $descargas = DocumentoDescarga::with([
                'user:id,name,email',
                'documento:id,codigo,titulo'
            ])
            ->orderBy('fecha_descarga', 'desc')
            ->get();

        return view('sgc.descargas.index', compact('descargas'));
    }
}