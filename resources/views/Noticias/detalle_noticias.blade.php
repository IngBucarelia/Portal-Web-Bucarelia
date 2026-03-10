@extends('layouts.plantilla')

@section('meta_description', 'Detalla nuestra noticia e infórmate con nosotros, Bucarelia siempre piensa en ti')
@section('titulo', 'Bucarelia - Detalle de la noticia')

@section('ContainerGlobal')
<style>
    body{
    background-image: url('/storage/img/fondo_intra.jpg') !important;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
  }
    /* Estilos base (Mobile First) */
    .noticia-container {
        width: 95%;
        margin: 0 auto;
        padding: 15px;
        font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
        color: #333;
        line-height: 1.6;
        margin-top:-130px;
    }
    
    /* Carrusel */
    .carousel-container {
        margin-top: 10px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-radius: 6px;
        overflow: hidden;
    }
    
    .carousel-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    
    /* Contenido de noticia - Mobile: una columna */
    .noticia-content {
        display: flex;
        flex-direction: column;
        gap: 25px;
        margin-top: 30px;
    }
    
    .noticia-imagen {
        width: 100%;
    }
    
    .noticia-imagen img {
        width: 100%;
        height: auto;
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .noticia-titulo {
        font-size: 1.8rem;
        font-weight: 700;
        color: #222;
        line-height: 1.3;
        margin-top:120px;
    }
    
    .noticia-cuerpo {
        font-size: 1rem;
        color: #444;
    }
    
    .noticia-cuerpo p {
        margin-bottom: 15px;
    }
    
    /* Botón de regreso */
    .btn-regreso {
        display: inline-block;
        margin-top: 30px;
        padding: 8px 20px;
        background-color: #2c3e50;
        color: white;
        border: none;
        border-radius: 4px;
        text-decoration: none;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }
    
    /* Tablet (768px en adelante) */
    @media (min-width: 768px) {
        .noticia-container {
            width: 90%;
            padding: 20px;
        }
        
        .carousel-container {
            margin-top: 90px;
        }
        
        .carousel-item img {
            height: 400px;
        }
        
        .noticia-titulo {
            font-size: 2rem;
        }
        
        .noticia-cuerpo {
            font-size: 1.35rem;
        }
        
        .btn-regreso {
            padding: 10px 25px;
            font-size: 1rem;
        }
    }
    
    /* Pantallas medianas (992px en adelante) */
    @media (min-width: 992px) {
        .noticia-content {
            flex-direction: row;
            gap: 40px;
            margin-top: 40px;
        }
        
        .noticia-imagen {
            flex: 1;
            min-width: 300px;
        }
        
        .noticia-texto {
            flex: 2;
            font-size: 1.5rem;
        }
        
        .carousel-item img {
            height: 500px;
        }
        
        .noticia-titulo {
            font-size: 4.2rem;
            
            
        }
    }
    
    /* Pantallas grandes (1200px en adelante) */
    @media (min-width: 1200px) {
        .noticia-container {
            max-width: 1200px;
        }
        
        .carousel-container {
            margin-top: 100px;
            margin-bottom: 30px;
        }
    }
    
    /* Ajustes para pantallas muy pequeñas (menos de 400px) */
    @media (max-width: 400px) {
        .carousel-item img {
            height: 250px;
        }
        
        .noticia-titulo {
            font-size: 1.6rem;
        }
    }
</style>

<div class="noticia-container" style="background-color: rgba(245, 245, 245, 0.777);border-radius:35px; margin-top:100px">
    {{-- Carrusel de imágenes --}}
    
      <h1 class="noticia-titulo"></h1>
    <div class="carousel-container">
        <div id="noticiaCarrusel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @php
                    $fotos = json_decode($noticia->foto_noticia); 
                @endphp

                @if ($fotos && count($fotos) > 0)
                    @foreach($fotos as $index => $foto)
                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/'.$foto) }}" class="d-block w-100" alt="Imagen de la noticia">
                        </div>
                    @endforeach
                @elseif ($noticia->fotos && $noticia->fotos->isNotEmpty())
                    @foreach($noticia->fotos as $index => $foto)
                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                            <img src="{{ asset('storage/'.$foto->ruta_foto) }}" class="d-block w-100" alt="Imagen de la noticia">
                        </div>
                    @endforeach
                @else
                    <div class="carousel-item active">
                        <img src="{{ asset('storage/img/default.jpg') }}" class="d-block w-100" alt="Imagen por defecto">
                    </div>
                @endif
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#noticiaCarrusel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#noticiaCarrusel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>
        </div>
    </div>

    {{-- Contenido principal --}}
    <div class="noticia-content">
        <div class="noticia-imagen"><br><br><br>
            <img src="{{ asset('storage/img/noticiainicio.jpg') }}" alt="descripcion_act" loading="lazy"><br><br><br><br><br><br>
            @if ($fotos && count($fotos) > 0)
                <img src="{{ asset('storage/'.$fotos[0]) }}" alt="Imagen destacada">
            @elseif ($noticia->fotos && $noticia->fotos->isNotEmpty())
                <img src="{{ asset('storage/'.$noticia->fotos[0]->ruta_foto) }}" alt="Imagen destacada">
            @else
                <img src="{{ asset('storage/img/default.jpg') }}" alt="Imagen por defecto">
            @endif
             
        </div>
        
        <div class="noticia-texto">
            <h1 class="noticia-titulo">{{$noticia->titulo}}</h1>
            <div class="noticia-cuerpo" style=" text-align: justify;">
                {!! nl2br(e($noticia->texto_noticia)) !!}
            </div>
        </div>
    </div>

    <a href="{{ url()->previous() }}" class="btn-regreso">← Volver a Noticias</a>
</div>

<br><br>
@include('components.barra-de-contacto')
@endsection