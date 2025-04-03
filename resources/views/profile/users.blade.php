@extends('layouts.plantilla')

@section('meta_description', 'Administrar usuarios en la plataforma')

@section('titulo', 'Administración de Usuarios')

@section('ContainerGlobal')

<div class="container">
    <div class="table-responsive">
        <h1 id="titulo_usuarios">Administración de Usuarios</h1>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Área</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->area_de_trabajo }}</td>
                    <td><span class="@if($user->Estado == 1) text-success @else text-warning @endif">
                            @if($user->Estado == 1)
                                Activo
                            @else
                                Inactivo
                            @endif
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('profile.updateusers', $user->id)}}" class="btn btn-primary btn-sm rounded-4 py -2 px-4">Editar</a>
                        <a href="javascript: document.getElementById('update-status-{{$user->id}}').submit()" class="btn btn-danger btn-sm rounded-4 py -2 px-4">Cambiar Estado</a>
                        <form id='update-status-{{$user->id}}' action="{{ route('users.status', $user->id)}}" method="POST">
                            @method('patch')
                            @csrf
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div id="paginado-principal" class="mt-3">
            <!-- Aquí se añadirán los botones de paginación dinámicamente -->
        </div>
    </div>
    <div class="card-footer fw-bold">
        Bienvenido {{auth()->user()->name}}
        @if(session()->has('info'))
    <div class="alert alert-success">
        {{ session()->get('info') }}
    </div>
@endif
    </div>
</div>

@endsection