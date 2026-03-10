@extends('layouts.plantilla')

@section('ContainerGlobal')
<div class="container">
    <h1 class="text-center" style="margin-top: 120px;text-align: center; 
    font-family: Tahoma  Black; 
    font-weight: bold; 
    font-size: 50px; 
    color: #09812b; 
    ">Lista de Documentos Públicos</h1>
    
    

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>Título</th>
                    <th>Descripción</th>
                    <th>Previsualización</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($documentos as $documento)
                    <tr>
                        <td>{{ $documento->titulo }}</td>
                        <td>{{ Str::limit($documento->descripcion, 100) }}</td>
                        <td>
                            <iframe src="{{ asset($documento->archivo) }}" width="100" height="120"></iframe>
                        </td>
                        <td>
                            <a href="{{ asset($documento->archivo) }}" target="_blank" class="btn btn-primary btn-sm">Ver PDF</a><br><br>
                            <a href="{{ route('documentos_publicos.edit', $documento) }}" class="btn btn-warning btn-sm">Editar</a><br><br>
                            <form action="{{ route('documentos_publicos.destroy', $documento) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este documento?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table><br><br>
        <a href="{{ route('documentos_publicos.create') }}" class="btn btn-success mb-3 w-100">Subir Nuevo Documento</a><br><br>
        <a href="{{ url()->previous() }}" class="btn btn-secondary w-100">Cancelar</a>

    </div>
</div>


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
@endsection
