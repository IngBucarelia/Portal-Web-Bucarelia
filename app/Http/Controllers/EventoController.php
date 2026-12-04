<?php

namespace App\Http\Controllers;

use App\Models\CumpleanoTrabajador;
use App\Models\DocumentoDescarga;
use App\Models\Evento;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str; 


class EventoController extends Controller
{
    private function ensureCanManageEventos(): void
    {
        abort_unless((bool) auth()->user()?->tienePermiso('eventos.manage'), 403);
    }

    public function index()
    {
        return redirect()->route('eventos.calendario');
    }

    public function feed()
    {
        return redirect()->route('eventos.calendario');
    }

    public function calendario()
    {
        $eventos = Evento::orderBy('fecha_inicio')->get();
        $eventosCalendario = $eventos->map(function (Evento $evento) {
            return [
                'title' => $evento->titulo,
                'start' => $evento->fecha_inicio,
                'end' => $evento->fecha_fin
                    ? Carbon::parse($evento->fecha_fin)->addDay()->toDateString()
                    : null,
                'allDay' => true,
            ];
        });

        return view('eventos.calendario', compact('eventos', 'eventosCalendario'));
    }

    public function create()
    {
        return redirect()->route('eventos.calendario');
    }

    public function home()
    {
        $hoy = Carbon::now();
        $contadorDescargas = DocumentoDescarga::count();

        $cumpleanosHoy = CumpleanoTrabajador::where('activo', 1)
            ->where('mes_nacimiento', $hoy->month)
            ->where('dia_nacimiento', $hoy->day)
            ->get();

        return view('eventos.home', compact('cumpleanosHoy','contadorDescargas'));
    }

   public function store(Request $request)
    {
       $this->ensureCanManageEventos();

        $data = $request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'imagen_1' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagen_2' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagen_3' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        foreach (['imagen_1','imagen_2','imagen_3'] as $img) {
            if ($request->hasFile($img)) {
                $file = $request->file($img);
                $directory = public_path('storage/eventos');
                File::ensureDirectoryExists($directory);

                $filename = time().'_'.Str::random(10).'.'.$file->getClientOriginalExtension();
                $file->move($directory, $filename);
                $data[$img] = 'eventos/'.$filename;
            }
        }

        Evento::create($data);

        return redirect()
            ->route('eventos.calendario')
            ->with('success', 'Evento creado correctamente');
    }


    public function show(Evento $evento)
    {
        return view('eventos.show', compact('evento'));
    }

     public function edit(Evento $evento)
    {
        return view('eventos.edit', compact('evento'));
    }

   public function update(Request $request, Evento $evento)
{
    $request->validate([
        'titulo'      => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'imagen_1'    => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'imagen_2'    => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'imagen_3'    => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
    ]);

    $data = [
        'titulo'      => $request->titulo,
        'descripcion' => $request->descripcion,
    ];

    foreach (['imagen_1', 'imagen_2', 'imagen_3'] as $img) {

        if ($request->hasFile($img)) {

            if ($evento->$img && file_exists(public_path('storage/' . $evento->$img))) {
                unlink(public_path('storage/' . $evento->$img));
            }

            $nombre = time() . '_' . Str::random(10) . '.' . $request->file($img)->extension();
            $request->file($img)->move(public_path('storage/eventos'), $nombre);

            $data[$img] = 'eventos/' . $nombre;
        }
    }

    $evento->update($data);

    return redirect()
        ->route('eventos.edit', $evento->id)
        ->with('success', 'Evento actualizado correctamente');
}

    public function destroy(Evento $evento)
{
    foreach (['imagen_1', 'imagen_2', 'imagen_3'] as $img) {
        if ($evento->$img && file_exists(public_path('storage/' . $evento->$img))) {
            unlink(public_path('storage/' . $evento->$img));
        }
    }

    $evento->delete();

    return redirect()
        ->route('eventos.index')
        ->with('success', 'Evento eliminado correctamente');
}

}

