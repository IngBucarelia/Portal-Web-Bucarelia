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
        border-style: 20px;
    }
                   
    .container {
        max-width: 1000px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        margin-top: 30px;
        text-align: center;
        margin-bottom: -40px;
        margin-top: 5px;
        border-radius:40px;
    }

    h1 {
        color: #2e7d32;
        font-weight: bold;
    }

    .carousel {
        max-width: 100%;
        
    }

    .imagen-producto {
        height: 500px; /* Tamaño fijo para imágenes */
        object-fit: cover; /* Asegura que la imagen llene el espacio sin deformarse */
        border-radius:40px;
    }

    .descripcion-producto {
        text-align: justify;
        max-height: 150px; /* Limita la altura para que no sea muy larga */
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 7; /* Limita a 7 líneas */
        -webkit-box-orient: vertical;
        
    }

    .btn-primary {
        background: #66bb6a;
        border: none;
        font-weight: bold;
    }

    .btn-primary:hover {
        background: #388e3c;
    }

    .descripcion-producto {
    text-align: justify;
    overflow: visible; /* Asegura que el contenido no se oculte */
    display: block; /* Evita restricciones en el texto */
}

.descripcion-container {
    max-height: 200px; /* Altura fija */
    overflow-y: auto; /* Activa el scroll vertical */
    border: 1px solid #ddd;
    padding: 10px;
    text-align: justify;
    margin-top: 10px;
    border-radius:20px;
}
</style>
@endsection
