@extends('layouts.plantilla')

@section('meta_description', 'Detalla nuestra noticia e infórmate con nosotros, Bucarelia siempre piensa en ti')
@section('titulo', 'Bucarelia - Detalle de la noticia')

@section('ContainerGlobal')

<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/noticias.png') }}" class="d-block w-100" alt="portada de detalle noticia">
    </div>
</div>

@include('components.barra-de-contacto')

{{-- Título y descripción de la noticia --}}
<div class="row mt-4" style="max-width: 1600px;">
    <h1 id="h1_detalle_noticia">{{$noticia->titulo}}</h1>
    <div class="detalle_noticia mt-3 d-flex justify-content-center" >
        <p style="max-width: 1600px;width:100%">{{$noticia->texto_noticia}}</p>
    </div>
</div>

{{-- Carrusel de imágenes --}}
<div class="row mt-4" >
    <div id="noticiaCarrusel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            {{-- Verificar si las fotos están en un campo JSON o si están relacionadas en una tabla --}}
            @php
                // Si las fotos están en un campo JSON
                $fotos = json_decode($noticia->foto_noticia); 
            @endphp

            @if ($fotos && count($fotos) > 0) 
                {{-- Iterar sobre las fotos en caso de estar en un campo JSON --}}
                @foreach($fotos as $index => $foto)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/'.$foto) }}" class="d-block mx-auto" style="height: 400px; object-fit: cover;" alt="Imagen de la noticia">
                    </div>
                @endforeach
            @elseif ($noticia->fotos && $noticia->fotos->isNotEmpty()) 
                {{-- Iterar sobre las fotos relacionadas si están en una tabla aparte --}}
                @foreach($noticia->fotos as $index => $foto)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/'.$foto->ruta_foto) }}" class="d-block w-100" style="height: 700px; object-fit: cover;" alt="Imagen de la noticia">
                    </div>
                @endforeach
            @else
                {{-- En caso de que no haya fotos, mostrar una imagen por defecto --}}
                <div class="carousel-item active">
                    <img src="{{ asset('storage/img/default.jpg') }}" class="d-block w-100" style="height: 700px; object-fit: cover;" alt="Imagen por defecto">
                </div>
            @endif
        </div>

        {{-- Controles del carrusel --}}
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
<br><br><br><br>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Ir al Inicio de Noticias</a>
@endsection
