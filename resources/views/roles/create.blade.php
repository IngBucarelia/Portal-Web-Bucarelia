
@extends('layouts.plantilla')

@section('ContainerGlobal')
<style>
     body {
         background-image: url('/storage/img/fondo_intra.jpg');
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
    color: #193b0c; ">👥 Roles</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
<form method="POST" action="{{ isset($role) ? route('roles.update',$role) : route('roles.store') }}">
@csrf
@if(isset($role)) @method('PUT') @endif

<input name="nombre" class="form-control mb-2"
       value="{{ $role->nombre ?? '' }}" placeholder="Nombre del rol">

<button class="btn btn-success">Guardar</button>
</form>
<a href="{{ url()->previous() }}" class="btn btn-secondary w-100">Atrás</a>
</div>
@endsection
