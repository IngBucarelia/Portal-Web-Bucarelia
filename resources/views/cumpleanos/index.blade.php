@extends('layouts.admin')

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
<div class="container" style="margin-top:115px; background-color:rgba(250, 250, 250, 0.692); padding:20px; border-radius:30px;">

   <h3 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #16370a; ">
    🎂 Cumpleaños de {{ ucfirst(now()->translatedFormat('F')) }}
</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" class="row mb-3">
        <div class="col-md-4">
            <input class="form-control" name="buscar" placeholder="Buscar nombre o documento"
                   value="{{ request('buscar') }}">
        </div>
        <div class="col-md-3">
            <input class="form-control" name="area" placeholder="Área"
                   value="{{ request('area') }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Filtrar</button>
        </div>
        @if(auth()->user()->tienePermiso('cumpleanos.manage'))
        <div class="col-md-3 text-end">
            <a href="{{ route('cumpleanos.create') }}" class="btn btn-success">➕ Nuevo</a>
        </div>
        @endif
    </form>

    <table class="table table-hover text-center">
<thead>
<tr>
    <th>Nombre</th>
    <th>Cargo</th>
    <th>Área</th>
    <th>Día</th>
     @if(auth()->user()->tienePermiso('cumpleanos.manage'))
    <th>Acciones</th>
    @endif
</tr>
</thead>
<tbody>
@foreach($cumpleanos as $c)
<tr>
    <td>{{ $c->nombre }}</td>
    <td>{{ $c->cargo }}</td>
    <td>{{ $c->area }}</td>
    <td>{{ $c->dia_nacimiento }}</td>
     @if(auth()->user()->tienePermiso('cumpleanos.manage'))
    <td>
        <a href="{{ route('cumpleanos.edit',$c) }}" class="btn btn-sm btn-warning">Editar</a>
        <form action="{{ route('cumpleanos.destroy',$c) }}"
              method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Eliminar</button>
        </form>
    </td>
    @endif
</tr>
@endforeach
</tbody>
</table>

    {{ $cumpleanos->links() }}
    <a href="{{ route('eventos.home') }}" class="btn btn-secondary w-100">Terminar</a>
</div>
@endsection