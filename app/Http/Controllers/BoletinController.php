<?php

namespace App\Http\Controllers;

use App\Models\Boletin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BoletinController extends Controller
{
    public function index()
    {
        $boletines = Boletin::where('activo', 1)
            ->orderBy('anio', 'desc')
            ->orderBy('mes', 'desc')
            ->get();

        return view('boletines.index', compact('boletines'));
    }

    public function show(Boletin $boletin)
    {
        return view('boletines.show', compact('boletin'));
    }

    public function create()
    {
        return redirect()->route('boletines.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'archivo_pdf' => 'required|mimes:pdf|max:5120',
            'mes' => 'required|numeric|min:1|max:12',
            'anio' => 'required|numeric'
        ]);

        $archivo = $request->file('archivo_pdf');

        $nombre = time().'_'.$archivo->getClientOriginalName();

        $directorio = public_path('storage/boletines');
        File::ensureDirectoryExists($directorio);
        $archivo->move($directorio, $nombre);

        $ruta = 'boletines/'.$nombre;

        Boletin::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'archivo_pdf' => $ruta,
            'mes' => $request->mes,
            'anio' => $request->anio
        ]);

        return redirect()->route('boletines.index')
            ->with('success', 'Boletín cargado correctamente');
    }

    public function edit(Boletin $boletin)
    {
        return view('boletines.edit', compact('boletin'));
    }

    public function update(Request $request, Boletin $boletin)
    {
        $data = $request->validate([
            'titulo' => 'required',
            'mes' => 'required|numeric|min:1|max:12',
            'anio' => 'required|numeric',
            'archivo_pdf' => 'nullable|mimes:pdf|max:5120'
        ]);

        if ($request->hasFile('archivo_pdf')) {
            Storage::disk('public')->delete($boletin->archivo_pdf);
            $data['archivo_pdf'] = $request->file('archivo_pdf')
                ->store('boletines', 'public');
        }

        $boletin->update($data);

        return redirect()->route('boletines.index');
    }

    public function destroy(Boletin $boletin)
    {
        $boletin->update(['activo' => 0]);
        return back();
    }

   public function descargar(Boletin $boletin)
    {
        $path = public_path('storage/' . $boletin->archivo_pdf);

        abort_unless(file_exists($path), 404);

        return response()->download($path);
    }
}