<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reserva;
use App\Models\Recurso;
use App\Models\Sala;

class ReservaSalaController extends Controller
{
    public function index()
    {
        $reservas = Reserva::with(['sala', 'user', 'recursos', 'atendidoPor'])
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->get();

        $salas = Sala::orderBy('nombre')->get();
        $salasDisponibles = Sala::where('activo', 1)->orderBy('nombre')->get();
        $recursos = Recurso::orderBy('nombre')->get();

        return view('reservas.index', compact('reservas', 'salas', 'salasDisponibles', 'recursos'));
    }

    public function create()
    {
        return redirect()->route('reservas.index');
    }

    public function store(Request $request)
{
    $request->validate([
        'sala_id' => 'required',
        'fecha' => 'required|date',
        'hora_inicio' => 'required',
        'hora_fin' => 'required|after:hora_inicio',
        'motivo' => 'nullable|string' // validación opcional para el motivo
    ]);

    // VALIDACIÓN CRUCE DE AGENDA
    $existe = Reserva::where('sala_id', $request->sala_id)
        ->where('fecha', $request->fecha)
        ->where(function ($q) use ($request) {
            $q->whereBetween('hora_inicio', [$request->hora_inicio, $request->hora_fin])
              ->orWhereBetween('hora_fin', [$request->hora_inicio, $request->hora_fin])
              ->orWhere(function ($q2) use ($request) {
                  $q2->where('hora_inicio', '<=', $request->hora_inicio)
                     ->where('hora_fin', '>=', $request->hora_fin);
              });
        })
        // Opcional: Si quieres que las reservas rechazadas no bloqueen el horario, desbanca las de estado 'rechazado'
        // ->where('estado', '!=', 'rechazado') 
        ->exists();

    if ($existe) {
        return back()->withErrors('❌ La sala ya está reservada en ese horario');
    }

    // CREACIÓN DE LA RESERVA CON ESTADO PENDIENTE
    $reserva = Reserva::create([
        'sala_id' => $request->sala_id,
        'user_id' => auth()->id(),
        'fecha' => $request->fecha,
        'hora_inicio' => $request->hora_inicio,
        'hora_fin' => $request->hora_fin,
        'motivo' => $request->motivo,
        'estado' => 'pendiente' // 👈 Aquí asignamos el estado inicial fijo
    ]);

    $reserva->recursos()->sync($request->recursos ?? []);

    return redirect()->route('reservas.index')
        ->with('success', 'Reserva creada correctamente y queda pendiente de aprobación');
}

    public function edit(Reserva $reserva)
    {
        $this->authorize('update', $reserva);

        $salas = Sala::where('activo',1)->get();
        $recursos = Recurso::all();

        return view('reservas.edit', compact('reserva','salas','recursos'));
    }

    public function update(Request $request, Reserva $reserva)
    {
        $this->authorize('update', $reserva);

        $request->validate([
            'fecha' => 'required',
            'hora_inicio' => 'required',
            'hora_fin' => 'required|after:hora_inicio'
        ]);

        $reserva->update($request->all());
        $reserva->recursos()->sync($request->recursos ?? []);

        return redirect()->route('reservas.index')
            ->with('success','Reserva actualizada');
    }

    public function destroy(Reserva $reserva)
    {
        $this->authorize('delete', $reserva);

        $reserva->update(['estado'=>'cancelada']);

        return back()->with('success','Reserva cancelada');
    }

    public function rechazar(Reserva $reserva)
    {
        $this->authorize('approve', $reserva);

        $reserva->update(['estado'=>'rechazada']);

        return back()->with('error','Reserva rechazada');
    }

    public function calendarioData()
    {
        return Reserva::with('sala')
            ->where('estado','aprobada')
            ->get()
            ->map(function($r){
                return [
                    'title' => $r->sala->nombre,
                    'start' => $r->fecha.'T'.$r->hora_inicio,
                    'end'   => $r->fecha.'T'.$r->hora_fin,
                    'color' => $r->sala->color
                ];
            });
    }



    public function pendientes()
    {
        abort_unless((bool) auth()->user()?->tienePermiso('reservas.approve'), 403);

        $reservas = Reserva::where('estado','pendiente')->get();

        return view('reservas.pendientes', compact('reservas'));
    }

    public function aprobadas()
    {
        abort_unless((bool) auth()->user()?->tienePermiso('reservas.attend'), 403);

        $reservas = Reserva::where('estado','aprobada')->get();

        return view('reservas.aprobadas', compact('reservas'));
    }

    public function atendidas()
    {
        abort_unless((bool) auth()->user()?->tienePermiso('reservas.attend'), 403);

        $reservas = Reserva::where('estado','atendida')->get();

        return view('reservas.atendidas', compact('reservas'));
    }

    public function aprobar(Reserva $reserva)
    {
        abort_unless((bool) auth()->user()?->tienePermiso('reservas.approve'), 403);

        $reserva->update([
            'estado' => 'aprobada'
        ]);

        return back()->with('success','Aprobada correctamente');
    }
    public function guardarAtencion(Request $request, Reserva $reserva)
    {
        abort_unless((bool) auth()->user()?->tienePermiso('reservas.attend'), 403);

        $reserva->update([
            'estado' => 'atendida',
            'atendida' => 1,
            'atendido_por' => auth()->id(),
            'observaciones_atencion' => $request->observaciones_atencion
        ]);

        return back()->with('success','Reserva atendida');
    }

    
    public function show(Reserva $reserva)
    {
        return redirect()->route('reservas.index');
    }
}