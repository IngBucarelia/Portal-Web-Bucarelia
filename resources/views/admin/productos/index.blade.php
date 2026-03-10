@extends('layouts.plantilla')
@section('ContainerGlobal')




<div class="container" style="margin-top: 115px;">
    <h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #dbf8d0; 
    ">Administrar Productos</h2><br><br>
    
    
    <table class="table table-bordered table-hover align-middle">
        <tr>
            <th>Consecutivo</th>
            <th>Título</th>
            <th>Imagen 1</th>
            <th>Imagen 2</th>
            <th>Imagen 3</th>
            <th>Acciones</th>
        </tr>
        @foreach ($productos as $producto)
        <tr>
            <td>{{ $producto->id }}</td>
            <td>{{ $producto->titulo }}</td>
            <td>
                @if($producto->imagen1)
                    <img src="{{ asset('storage/productos/' . basename($producto->imagen1)) }}" width="100">
                @endif
            </td>
            <td>
                @if($producto->imagen1)
                    <img src="{{ asset('storage/productos/' . basename($producto->imagen2)) }}" width="100">
                @endif
            </td>
            <td>
                @if($producto->imagen1)
                    <img src="{{ asset('storage/productos/' . basename($producto->imagen3)) }}" width="100">
                @endif
            </td>
            <td>
                <a href="{{ route('productos.edit', $producto->id) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('productos.destroy', $producto->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este producto?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
                
            </td>
        </tr>
        @endforeach
    </table><br><br><br>
    <a href="{{ route('productos.create') }}" class="btn btn-success mb-3 w-100">Agregar Producto</a><br><br>
    <a href="{{ url()->previous() }}" class="btn btn-secondary w-100">Atrás</a>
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
        background: rgba(25, 79, 2, 0.212);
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
    
    
    @media (max-width: 768px) {
    table.table {
        display: block;
        width: 100%;
        overflow-x: auto;
    }

    table.table tr {
        display: flex;
        flex-direction: column;
        border: 1px solid #ccc;
        margin-bottom: 20px;
        padding: 10px;
    }

    table.table th {
        display: none;
    }

    table.table td {
        display: block;
        width: 100%;
        text-align: center;
        padding: 10px 0;
        border: none;
    }

    table.table td:nth-child(1)::before {
        content: "Consecutivo: ";
        font-weight: bold;
    }

    table.table td:nth-child(2)::before {
        content: "Título: ";
        font-weight: bold;
    }

    table.table td:nth-child(6)::before {
        content: "Acciones: ";
        font-weight: bold;
        display: block;
        margin-top: 10px;
    }

    /* Carrusel visual simulado */
    table.table td:nth-child(3),
    table.table td:nth-child(4),
    table.table td:nth-child(5) {
        display: inline-block;
        width: 30%;
    }

    table.table tr td img {
        width: 100%;
        height: auto;
        border-radius: 10px;
        margin-bottom: 10px;
    }

    /* Centrar acciones */
    table.table td:last-child {
        display: flex;
        flex-direction: column;
        gap: 10px;
        align-items: center;
    }
}

</style>
@endsection