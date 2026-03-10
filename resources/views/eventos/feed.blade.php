@extends('layouts.plantilla')

@section('titulo', 'Eventos')

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

@section('ContainerGlobal')
<div class="container feed-container" style="background-color: #1f5d0a5b">

    <h2 class="feed-title" style="color: #dbf8d0" >Eventos Recientes</h2> <button type="button" onclick="history.back()" class="btn btn-secondary">
            Volver
        </button><br><br>

    @forelse($eventos as $evento)

        <div class="card feed-card animate__animated animate__fadeInUp">

            {{-- HEADER --}}
            <div class="card-header feed-header">
                <div>
                    <h5>{{ $evento->titulo }}</h5>
                    <small>Evento Bucarelia</small>
                </div>
            </div>

            {{-- CARRUSEL DE IMÁGENES --}}
            @php
                $imagenes = array_filter([
                    $evento->imagen_1,
                    $evento->imagen_2,
                    $evento->imagen_3
                ]);
            @endphp

            @if(count($imagenes))
<div id="carouselEvento{{ $evento->id }}" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">

        @foreach($imagenes as $index => $img)
            <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
                <img src="{{ asset('storage/'.$img) }}"
                     class="d-block w-100 feed-img">
            </div>
        @endforeach

    </div>

    @if(count($imagenes) > 1)
        <button class="carousel-control-prev"
                type="button"
                data-bs-target="#carouselEvento{{ $evento->id }}"
                data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next"
                type="button"
                data-bs-target="#carouselEvento{{ $evento->id }}"
                data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    @endif
</div>
@endif


            {{-- BODY --}}
            <div class="card-body feed-body">
                <p>{{ $evento->descripcion }}</p>

                <a href="{{ route('eventos.show', $evento->id) }}"
                   class="btn btn-feed">
                    Ver evento
                </a>
            </div>

        </div>

    @empty
        <div class="alert alert-info text-center">
            No hay eventos registrados
        </div>
    @endforelse
    
    <div class="d-flex justify-content-center mt-4">
    {{ $eventos->links() }}
</div>
<br><br>

</div>
</div>

<style>
/* FONDO */
body{
   background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-attachment: fixed;
}

/* CONTENEDOR */
.feed-container{
    margin-top:120px;
    max-width:900px;
}

/* TÍTULO */
.feed-title{
    text-align:center;
    font-weight:900;
    font-size:50px;
    margin-bottom:40px;
    color:#143c05;
}

/* CARD */
.feed-card{
    border-radius:25px;
    overflow:hidden;
    margin-bottom:40px;
    background:#fff;
    transition:transform .3s ease, box-shadow .3s ease;
}

.feed-card:hover{
    transform:translateY(-5px);
    box-shadow:0 20px 40px rgba(0,0,0,.2);
}

/* HEADER */
.feed-header{
    background:#f8f9fa;
    padding:20px;
}

.feed-header h5{
    margin:0;
    font-weight:800;
    color:#143c05;
}

.feed-header small{
    color:#6c757d;
}

/* IMÁGENES */
.feed-img{
    height:420px;
    object-fit:cover;
}

/* BODY */
.feed-body{
    padding:25px;
    font-size:17px;
    line-height:1.6;
}

/* BOTÓN */
.btn-feed{
    background:#143c05;
    color:white;
    border-radius:30px;
    padding:10px 30px;
    font-weight:600;
    transition:all .3s ease;
}

.btn-feed:hover{
    background:#1f5d0a;
    transform:scale(1.05);
    color:white;
}
</style>
@endsection
