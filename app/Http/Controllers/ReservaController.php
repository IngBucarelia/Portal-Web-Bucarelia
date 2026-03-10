<?php

namespace App\Http\Controllers;

use App\Models\Recurso;
use App\Models\Reserva;
use App\Models\Sala;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index() {
        $reservas = Reserva::with('sala','user')->latest()->get();
        return view('reservas.index', compact('reservas'));
    }

    public function create() {
        return view('reservas.create', [
            'salas'=>Sala::where('activo',1)->get(),
            'recursos'=>Recurso::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'sala_id'      => 'required',
            'fecha'        => 'required|date',
            'hora_inicio'  => 'required',
            'hora_fin'     => 'required|after:hora_inicio',
            'recursos'     => 'array'
        ]);

        // ==============================
        // 1️⃣ VALIDAR CRUCE DE SALA
        // ==============================
        $existeSala = Reserva::where('sala_id', $request->sala_id)
            ->where('fecha', $request->fecha)
            ->where('estado', '!=', 'rechazada')
            ->where(function ($q) use ($request) {
                $q->whereBetween('hora_inicio', [$request->hora_inicio, $request->hora_fin])
                ->orWhereBetween('hora_fin', [$request->hora_inicio, $request->hora_fin])
                ->orWhere(function ($q2) use ($request) {
                        $q2->where('hora_inicio', '<=', $request->hora_inicio)
                        ->where('hora_fin', '>=', $request->hora_fin);
                });
            })
            ->exists();

        if ($existeSala) {
            return back()->withErrors([
                'sala_id' => 'La sala ya está reservada en ese horario'
            ]);
        }

        // ==============================
        // 2️⃣ VALIDAR CRUCE DE RECURSOS
        // ==============================
        if ($request->recursos) {

            foreach ($request->recursos as $recursoId) {

                $recursoOcupado = Reserva::where('fecha', $request->fecha)
                    ->where('estado', '!=', 'rechazada')
                    ->whereHas('recursos', function ($q) use ($recursoId) {
                        $q->where('recursos.id', $recursoId);
                    })
                    ->where(function ($q) use ($request) {
                        $q->whereBetween('hora_inicio', [$request->hora_inicio, $request->hora_fin])
                        ->orWhereBetween('hora_fin', [$request->hora_inicio, $request->hora_fin])
                        ->orWhere(function ($q2) use ($request) {
                                $q2->where('hora_inicio', '<=', $request->hora_inicio)
                                ->where('hora_fin', '>=', $request->hora_fin);
                        });
                    })
                    ->exists();

                if ($recursoOcupado) {
                    return back()->withErrors([
                        'recursos' => 'Uno o más recursos ya están reservados en ese horario'
                    ]);
                }
            }
        }

        // ==============================
        // 3️⃣ CREAR RESERVA
        // ==============================
        $reserva = Reserva::create([
            'sala_id'     => $request->sala_id,
            'user_id'     => auth()->id(),
            'fecha'       => $request->fecha,
            'hora_inicio' => $request->hora_inicio,
            'hora_fin'    => $request->hora_fin,
            'motivo'      => $request->motivo,
            'estado'      => 'pendiente'
        ]);

        // ==============================
        // 4️⃣ ASOCIAR RECURSOS
        // ==============================
        $reserva->recursos()->sync($request->recursos ?? []);

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva creada correctamente');
    }

    // APROBACIÓN
    public function aprobar(Reserva $reserva) {
        $reserva->update(['estado'=>'aprobada']);
        return back();
    }

    public function rechazar(Reserva $reserva) {
        $reserva->update(['estado'=>'rechazada']);
        return back();
    }

    public function atender(Reserva $reserva)
    {
        // Evitar atender dos veces
        if ($reserva->atendida) {
            return redirect()->route('reservas.index')
                ->withErrors('Esta reserva ya fue atendida');
        }

        return view('reservas.atender', compact('reserva'));
    }

    public function guardarAtencion(Request $request, Reserva $reserva)
    {
        if ($reserva->atendida) {
            return redirect()->route('reservas.index')
                ->withErrors('Esta reserva ya fue atendida');
        }

        $request->validate([
            'observaciones_atencion' => 'nullable|string'
        ]);

        $reserva->update([
            'atendido_por' => auth()->id(),
            'atendida' => true,
            'observaciones_atencion' => $request->observaciones_atencion,
            'estado' => 'aprobada'
        ]);

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva atendida correctamente');
    }

    public function show(Reserva $reserva)
{
    $reserva->load(['sala', 'user', 'recursos', 'atendidoPor']);

    return view('reservas.show', compact('reserva'));
}
}
