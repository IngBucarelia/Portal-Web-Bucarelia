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

.form-container {
    max-width: 900px;
    margin: 40px auto;
    background: rgba(255,255,255,0.9);
    padding: 25px;
    border-radius: 15px;
}
</style>

<div class="container" style="margin-top:115px;margin-bottom:-100px">

<div class="container mt-5">

<div class="card p-4 shadow">

<h3 class="text-center mb-3">🔍 Consultar estado de postulación</h3>

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ route('postulacion.consulta') }}">
@csrf

<div class="mb-3">
    <label>Número de documento</label>
    <input type="text" name="documento" class="form-control" required>
</div>

<button class="btn btn-success w-100">
    Consultar
</button>

</form>

</div>

</div>
</div>
