@extends('layouts.plantilla')

@section('ContainerGlobal')
<div class="container">
    <h1 class="text-center" style="margin-top: 120px;text-align: center; 
    font-family: Tahoma  Black; 
    font-weight: bold; 
    font-size: 50px; 
    color: #206a00; 
    ">{{ $producto->titulo }}</h1>

    <!-- Carrusel con 3 imágenes -->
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
<br>
    <div class="descripcion-container">
        <p class="descripcion-producto">{{ $producto->descripcion }}</p>
    </div>
<br><br>
<a href="{{ url()->previous() }}" class="btn btn-primary w-100">Volver</a>

</div>

<style>
    body {
        background-color: #e8f5e9;
        font-family: 'Arial', sans-serif;
    }

    .container {
        max-width: 1000px;
        background: white;
        padding: 20px;
        border-radius: 20px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        margin: 20px auto;
        text-align: center;
    }

    h1 {
        color: #2e7d32;
        font-weight: bold;
        font-family: Tahoma Black;
        font-size: 50px;
        margin-top: 100px;
    }

    .carousel {
        width: 100%;
    }

    .imagen-producto {
        width: 100%;
        max-height: 500px;
        object-fit: cover;
        border-radius: 20px;
    }

    .descripcion-container {
        max-height: 200px;
        overflow-y: auto;
        border: 1px solid #ddd;
        padding: 10px;
        text-align: justify;
        margin-top: 20px;
        border-radius: 20px;
    }

    .descripcion-producto {
        text-align: justify;
        overflow: visible;
        display: block;
    }

    .btn-primary {
        background: #66bb6a;
        border: none;
        font-weight: bold;
        width: 100%;
    }

    .btn-primary:hover {
        background: #388e3c;
    }

    /* Responsividad */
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
        margin-left:30px;
    }

    .btn-primary {
        width: 100%;
    }
}


    @media (max-width: 480px) {
        h1 {
            font-size: 26px;
            margin-top: 40px;
        }

        .imagen-producto {
            max-height: 250px;
        }
    }
</style>

@endsection
