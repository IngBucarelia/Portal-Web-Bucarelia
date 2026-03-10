@extends('layouts.plantilla')

@section('ContainerGlobal')
<div class="container">
    <h1 class="text-center" style="text-align: left; 
font-family: Arial Black; 
font-weight: bold; 
font-size: 50px; 
color: #146606;">Lista de Productos Bucarelia</h1>
    @foreach($productos as $producto)
    <br><div class="producto-container">
        <!-- Título del producto -->
        <h2 class="titulo-producto">{{ $producto->titulo }}</h2>
        <br>
        <div class="producto-content">
            <!-- Carrusel de imágenes -->
            <div id="carouselProducto{{ $producto->id }}" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                @foreach([$producto->imagen1, $producto->imagen2, $producto->imagen3] as $key => $imagen)
                    @php
                        // Asegurar que la ruta de la imagen sea correcta
                        $rutaImagen = str_replace('/home2/bucareli/public_html/paginabucarelia/public/', '', $imagen);
                    @endphp
            
                    @if($imagen && file_exists(public_path($rutaImagen))) <!-- Verifica si la imagen existe -->
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <img src="{{ asset($rutaImagen) }}" class="d-block w-100 imagen-producto" alt="Imagen del producto">
                        </div>
                    @endif
                @endforeach
            </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselProducto{{ $producto->id }}" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselProducto{{ $producto->id }}" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            </div>

            <!-- Descripción del producto -->
            <div class="descripcion-container">
                <p class="descripcion-producto">{{ $producto->descripcion }}</p>
                <a href="{{ route('producto.detalle', $producto->id) }}" class="btn btn-primary w-100">Ver Producto</a>
            </div>
        </div>
    </div>
    @endforeach
</div>

<style>
    body {
        background-color: #e8f5e9;
        font-family: 'Arial', sans-serif;
    }

    .container {
        max-width: 1300px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        margin-top: 30px;
        text-align: center;
        margin-bottom: -50px;
        margin-top: 155px;
    }

    .producto-container {
        margin-bottom: 30px;
        padding: 15px;
        border-radius: 20px;
        background: #f1f8e9;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .titulo-producto {
        font-size: 34px;
        color: #2e7d32;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .producto-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .carousel {
        width: 40%; /* Tamaño reducido del carrusel */
    }

    .imagen-producto {
        height: 300px; /* Tamaño fijo para imágenes */
        object-fit: cover;
        border-radius: 20px
    }

    .descripcion-container {
        width: 55%;
        max-height: 250px;
        overflow-y: auto;
        padding: 10px;
        text-align: justify;
        border: 1px solid #ddd;
        border-radius: 10px;
    }

    .btn-primary {
        background: #66bb6a;
        border: none;
        font-weight: bold;
        margin-top: 10px;
    }

    .btn-primary:hover {
        background: #388e3c;
    }
    
    @media (max-width: 768px) {
    .producto-content {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .carousel {
        width: 100% !important;
        margin-bottom: 15px;
    }

    .descripcion-container {
        width: 100% !important;
        max-height: none;
        overflow: visible;
        text-align: justify;
    }

    .titulo-producto {
        font-size: 24px;
    }

    .imagen-producto {
        height: auto;
        max-height: 300px;
        width:70% !important;
        margin-left:10px;
    }

    .btn-primary {
        width: 100%;
    }
}


</style>
@endsection
