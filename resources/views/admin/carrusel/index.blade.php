@extends('layouts.plantilla')


@section('meta_description', 'Documentos para las politicas de la empresa numero uno en palmas de aceite bucarelia')
@section('titulo', 'Bucarelia-formulario-de-agregar-documentos')

@section('ContainerGlobal') <!-- Navbar personalizado -->

<style>
    body{
    background-image: url('/storage/img/fondo_intra.jpg') !important;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
  }

    .container {
        max-width: 1200px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        margin-top: 30px;
        margin-bottom: -30px
    }

    h2 {
        color: #2e7d32; /* Verde oscuro */
        text-align: center;
        font-weight: bold;
    }

    .btn-agregar {
        background: #66bb6a; /* Verde más claro */
        color: white;
        font-weight: bold;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        transition: 0.3s;
    }

    .btn-agregar:hover {
        background: #388e3c; /* Verde más fuerte */
    }

    .table {
        background: #f1f8e9; /* Fondo de la tabla */
        text-align: center;
        border-radius: 10px;
        overflow: hidden;
    }

    .table th {
        background: #66bb6a;
        color: white;
        font-size: 16px;
    }

    .table td {
        vertical-align: middle;
    }

    .img-thumbnail, .video-thumbnail {
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .btn-danger {
        background: #e53935;
        border: none;
        font-weight: bold;
    }

    .btn-danger:hover {
        background: #b71c1c;
    }

    .text-muted {
        font-size: 16px;
        font-weight: bold;
    }
</style>

<div class="container">
    <div class="d-flex justify-content-center align-items-center mb-3">
        <h2 style="text-align: center; 
        font-family: Arial Black; 
        font-weight: bold; 
        font-size: 40px; 
        color: #194509; 
        margin-bottom:12px;
        margin-top:100px">Administrar Carrusel Página Inicio</h2><br><br>
        
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Archivo</th>
                    <th>Titulo</th>
                    <th>Texto</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($slides as $slide)
                <tr>
                    <td class="fw-bold">{{ ucfirst($slide->tipo) }}</td>
                    <td>
                        @if($slide->archivo)
                        @if($slide->tipo == 'imagen')
                            <img src="{{ asset($slide->archivo) }}" width="100" class="img-thumbnail">
                        @else
                            <video style="width: 100px; height:100px;" controls class="video-thumbnail">
                                <source src="{{ asset($slide->archivo) }}" type="video/mp4">
                            </video>
                        @endif
                    @else
                        <span class="text-muted">No disponible</span>
                    @endif
                    
                    </td>
                    <td>{{ $slide->titulo ?? '-' }}</td>
                    <td>{{ $slide->texto ?? '-' }}</td>
                    <td>
                        <form action="{{ route('carrusel.destroy', $slide->id) }}" method="POST" 
                            onsubmit="return confirm('¿Seguro que quieres eliminar este slide?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No hay slides en el carrusel</td>
                </tr>
                @endforelse
            </tbody>
        </table><br>

        <a href="{{ route('carrusel.create') }}" class="btn btn-success mb-3 w-100">
            <i class="fas fa-plus"></i> Agregar Slide
        </a><br><br>
        <a href="{{ url()->previous() }}" class="btn btn-secondary w-100">Atrás</a>
        
    </div>
</div>
@endsection
