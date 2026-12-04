@extends('layouts.admin')


@section('meta_description', 'Documentos para las politicas de la empresa numero uno en palmas de aceite bucarelia')
@section('titulo', 'Bucarelia-formulario-de-agregar-documentos')

@section('ContainerGlobal') <!-- Navbar personalizado -->
<div class="container">
    <h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #194509; 
    margin-top:100px;
    margin-bottom:12px;">Agregar contenido al carrusel de inicio</h2>
    
    <form action="{{ route('carrusel.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="tipo">Tipo de Archivo</label>
            <select name="tipo" class="form-control" required>
                <option value="imagen">Imagen</option>
                <option value="video">Video</option>
            </select>
        </div>
        
        <div class="mb-3">
            <label for="archivo">Subir Archivo</label>
            <input type="file" name="archivo" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="texto">titulo (Opcional)</label>
            <input type="text" name="titulo" class="form-control">
        </div>

        <div class="mb-3">
            <label for="texto">Texto (Opcional)</label>
            <input type="text" name="texto" class="form-control">
        </div>
        
        <button type="submit" class="btn btn-success w-100">Guardar</button><br><br>
        <a href="{{ url()->previous() }}" class="btn btn-secondary w-100">Atrás</a>
    </form>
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
        margin-bottom: -30px;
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
