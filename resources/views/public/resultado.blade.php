@extends('layouts.plantilla')

@section('ContainerGlobal')

<style>
body {
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}')!important;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

.form-container {
    max-width: 900px;
    margin: 40px auto;
    background: rgba(255,255,255,0.9);
    padding: 25px;
    border-radius: 15px;
}

.progress-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
}

/* Línea base */
.progress-container::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 5%;
    width: 90%;
    height: 4px;
    background: #ccc;
    z-index: 0;
}

.step {
    position: relative;
    z-index: 1;
    background: #ccc;
    color: #000;
    padding: 10px;
    border-radius: 50px;
    font-size: 12px;
    text-align: center;
    width: 22%;
    transition: .3s;
}

/* Activos */
.step.active {
    background: #28a745;
    color: #fff;
}

/* Rechazado */
.step.rejected {
    background: #dc3545;
    color: #fff;
}
</style>

<div class="container" style="margin-top:115px;margin-bottom:-100px">

<div class="container mt-5">

<div class="card p-4 shadow">

<h3 class="text-center mb-4">Resultado de tu postulación</h3>
@php
function estadoIndex($estado){
    $map = [
        'en_revision' => 1,
        'en_proceso' => 2,
        'finalista' => 3,
        'aceptado' => 4,
        'rechazado' => 4,
    ];
    return $map[$estado] ?? 0;
}
@endphp
<table class="table table-bordered">

<thead class="table-success">
<tr>
    <th>Vacante</th>
    <th>Estado</th>
    <th>Fecha</th>
</tr>
</thead>

<tbody>
@foreach($postulaciones as $p)
<tr>
    <td>{{ $p->vacante->titulo ?? '' }}</td>

    <td>
        @if($p->estado == 'en_revision')
            <span class="badge bg-warning">En revisiÃ³n</span>
        @elseif($p->estado == 'en_proceso')
            <span class="badge bg-info">En proceso</span>
        @elseif($p->estado == 'finalista')
            <span class="badge bg-primary">Finalista</span>
        @elseif($p->estado == 'aceptado')
            <span class="badge bg-success">Aceptado</span>
        @elseif($p->estado == 'rechazado')
            <span class="badge bg-danger">Rechazado</span>
        @else
            <span class="badge bg-secondary">{{ $p->estado }}</span>
        @endif
    </td>

    <td>{{ $p->created_at->format('d/m/Y') }}</td>
</tr>
@endforeach
</tbody>

</table>
@foreach($postulaciones as $p)

<div class="mb-4 p-3 border rounded bg-light">

<h5>Vacante: {{ $p->vacante->titulo }}</h5>

<div class="progress-container mt-3">

    @php $step = estadoIndex($p->estado); @endphp

    <div class="step {{ $step >= 1 ? 'active' : '' }}">📄 En revisión</div>
    <div class="step {{ $step >= 2 ? 'active' : '' }}">⚙ En proceso</div>
    <div class="step {{ $step >= 3 ? 'active' : '' }}">⭐ Finalista</div>

    @if($p->estado == 'rechazado')
        <div class="step rejected active">❌ Rechazado</div>
    @else
        <div class="step {{ $step >= 4 ? 'active' : '' }}">✅ Aceptado</div>
    @endif

</div>

</div>

@endforeach
<a href="{{ route('vacantes.public') }}" class="btn btn-secondary w-100">
 Volver
</a>

</div>

</div>

</div>