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
<div class="container" style="margin-top:115px;margin-bottom:-40px; background-color:rgba(249, 248, 246, 0.692); padding:20px; border-radius:30px;">

    <h3 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #193b0c; ">ðŸ“‘ Solicitude de Ajuste a Documento SGC</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif


<p><strong>Documento:</strong> {{ $ajuste->documento->titulo }}</p>
<p><strong>Solicitante:</strong> {{ $ajuste->user->name }}</p>
<p><strong>Comentario:</strong><br>{{ $ajuste->comentario }}</p>
@if($errors->any())
<div class="alert alert-danger">
<ul>
@foreach($errors->all() as $error)
<li>{{ $error }}</li>
@endforeach
</ul>
</div>
@endif
<form method="POST" action="{{ route('sgc.ajustes.atender',$ajuste) }}">
    @csrf
    @method('PUT')

    <select name="estado" class="form-control mb-2">
        <option value="pendiente">En revisi¨®n</option>
        <option value="aprobada">Atendida</option>
        <option value="rechazada">Rechazada</option>
    </select>

    <textarea name="respuesta"
              class="form-control mb-2"
              placeholder="Respuesta u observaciones"></textarea>

    <button class="btn btn-success">Guardar</button>
</form>
</div>
@endsection