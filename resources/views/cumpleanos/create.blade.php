@extends('layouts.plantilla')

@section('ContainerGlobal')
<style>
     body {
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<div class="container" style="margin-top:115px; background-color:rgba(249, 248, 246, 0.692); padding:20px; border-radius:30px;">

    <h3 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #193b0c; ">🎂 Cumpleaños del mes</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('cumpleanos.store') }}">
        @csrf

        <input class="form-control mb-2" name="documento" placeholder="Documento" required>
        <input class="form-control mb-2" name="nombre" placeholder="Nombre" required>
        <input class="form-control mb-2" name="cargo" placeholder="Cargo">
        <input class="form-control mb-2" name="area" placeholder="Área">

        <label>Fecha de nacimiento</label>
        <input type="date" class="form-control mb-3" name="fecha_nacimiento" required>

        <button class="btn btn-success">Guardar</button>
        <a href="{{ route('cumpleanos.index') }}" class="btn btn-secondary">Volver</a>
    </form>
</div>
@endsection
