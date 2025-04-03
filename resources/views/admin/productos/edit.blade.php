@extends('layouts.plantilla')
@section('ContainerGlobal')
<div class="container" style="margin-top: 20pxpx;">
    <h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #194509; 
    text-shadow: -1px 0 #e1f909, 0 1px #e4c813, 1px 0 #000, 0 -1px #000; margin-bottom:12px;">Editar Producto</h2>
    <form action="{{ route('productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <label>Título</label>
        <input type="text" name="titulo" value="{{ $producto->titulo }}" required>

        <label>Descripción</label>
        <textarea name="descripcion" required>{{ $producto->descripcion }}</textarea>

        <label>Imagen 1</label>
        @if($producto->imagen1)
            <img src="{{ asset('storage/productos/' . basename($producto->imagen1)) }}" width="100">
        @endif
        <input type="file" name="imagen1">

        <label>Imagen 2</label>
        @if($producto->imagen2)
            <img src="{{ asset('storage/productos/' . basename($producto->imagen2)) }}" width="100">
        @endif
        <input type="file" name="imagen2">

        <label>Imagen 3</label>
        @if($producto->imagen3)
            <img src="{{ asset('storage/productos/' . basename($producto->imagen3)) }}" width="100">
        @endif
        <input type="file" name="imagen3"><br><br>

        <button type="submit"  class="btn btn-success mb-3 w-100">Actualizar</button><br><br>
        <a href="{{ url()->previous() }}" class="btn btn-secondary w-100">Cancelar</a>

    </form>
</div>

<style>
    body {
        background-color: #e8f5e9; /* Fondo verde claro */
        font-family: 'Arial', sans-serif;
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