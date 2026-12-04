<?php

namespace App\Http\Controllers;

use App\Models\Cumpleano;
use App\Models\CumpleanoTrabajador;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CumpleanoTrabajadorController extends Controller
{
    /* ==========================
       INDEX – LISTADO
    ========================== */
    public function index(Request $request)
    {
        $query = $request->buscar;
        $mesActual = now()->month;

        $cumpleanos = CumpleanoTrabajador::where('activo', 1)
            ->where('mes_nacimiento', $mesActual)
            ->when($query, function ($q) use ($query) {
                $q->where('nombre', 'like', "%$query%")
                  ->orWhere('cargo', 'like', "%$query%")
                  ->orWhere('area', 'like', "%$query%");
            })
            ->orderBy('dia_nacimiento')
            ->paginate(7);

        return view('cumpleanos.index', compact('cumpleanos'));
    }

    /* ==========================
       CREATE
    ========================== */
    public function create()
    {
        return view('cumpleanos.create');
    }

    /* ==========================
       STORE
    ========================== */
    public function store(Request $request)
    {
        $request->validate([
            'documento' => 'required',
            'nombre' => 'required',
            'cargo' => 'required',
            'area' => 'required',
            'fecha_nacimiento' => 'required|date',
        ]);

        $fecha = Carbon::parse($request->fecha_nacimiento);

        CumpleanoTrabajador::create([
            'documento' => $request->documento,
            'nombre' => $request->nombre,
            'cargo' => $request->cargo,
            'area' => $request->area,
            'fecha_nacimiento' => $fecha,
            'mes_nacimiento' => $fecha->month,
            'dia_nacimiento' => $fecha->day,
            'activo' => 1
        ]);

        return redirect()->route('cumpleanos.calendario')
            ->with('success', 'Cumpleaños registrado correctamente');
    }
    public function show($id)
{
    abort(404);
}

    /* ==========================
       EDIT
    ========================== */
    public function edit($id)
{
    $cumpleano = CumpleanoTrabajador::findOrFail($id);
    return view('cumpleanos.edit', compact('cumpleano'));
}

    /* ==========================
       UPDATE
    ========================== */
    public function update(Request $request, CumpleanoTrabajador $cumpleano)
    {
        $fecha = Carbon::parse($request->fecha_nacimiento);

        $cumpleano->update([
            'documento' => $request->documento,
            'nombre' => $request->nombre,
            'cargo' => $request->cargo,
            'area' => $request->area,
            'fecha_nacimiento' => $fecha,
            'mes_nacimiento' => $fecha->month,
            'dia_nacimiento' => $fecha->day,
        ]);

        return redirect()->route('cumpleanos.index')
            ->with('success', 'Cumpleaños actualizado');
    }

    /* ==========================
       DELETE (LÓGICO)
    ========================== */
    public function destroy(CumpleanoTrabajador $cumpleano)
    {
        $cumpleano->update(['activo' => 0]);

        return redirect()->route('cumpleanos.index')
            ->with('success', 'Registro eliminado');
    }

    /* ==========================
       CALENDARIO
    ========================== */
    public function calendario()
    {
        return view('cumpleanos.calendario');
    }

    public function calendarioData()
    {
        $cumpleanos = CumpleanoTrabajador::where('activo', 1)->get();

        return response()->json(
            $cumpleanos->map(function ($c) {
                return [
                    'title' => '🎂 ' . $c->nombre,
                    'start' => now()->year . '-' .
                            str_pad($c->mes_nacimiento, 2, '0', STR_PAD_LEFT) . '-' .
                            str_pad($c->dia_nacimiento, 2, '0', STR_PAD_LEFT),
                    'allDay' => true,
                ];
            })
        );
    }
}