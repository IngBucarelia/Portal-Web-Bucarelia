@extends('layouts.plantilla')

@section('ContainerGlobal')

<div class="container mt-5">
    <h3>Reservas Aprobadas</h3>

    <table class="table">
        <thead>
            <tr>
                <th>Sala</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>
            @foreach($reservas as $r)
            <tr>
                <td>{{ $r->sala->nombre }}</td>
                <td>{{ $r->fecha }}</td>
                <td>{{ $r->hora_inicio }} - {{ $r->hora_fin }}</td>
                <td>
                    <form method="POST" action="{{ route('reservas.atender',$r) }}">
                        @csrf
                        <input type="text" name="observaciones_atencion" placeholder="Observaciones" class="form-control mb-1">
                        <button class="btn btn-primary btn-sm">Atender</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection