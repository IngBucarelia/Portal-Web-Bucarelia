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
    color: #193b0c; ">⚙ Procesos</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
<a href="{{ route('procesos.create') }}" class="btn btn-success mb-3">➕ Nuevo</a>

<table class="table table-bordered">
<tr>
    <th>Nombre</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>
@foreach($procesos as $p)
<tr>
    <td>{{ $p->nombre }}</td>
    <td>{{ $p->activo ? 'Activo' : 'Inactivo' }}</td>
    <td>
        <a href="{{ route('procesos.edit',$p) }}" class="btn btn-warning btn-sm">✏</a>
        <form method="POST" action="{{ route('procesos.destroy',$p) }}" style="display:inline">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">🗑</button>
        </form>
    </td>
</tr>
@endforeach
</table>
<br>
<a href="{{ route('eventos.home') }}" class="btn btn-secondary w-100">Terminar</a>
 </div>
@endsection
