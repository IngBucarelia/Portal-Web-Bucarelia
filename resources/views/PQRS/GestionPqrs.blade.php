@extends('layouts.plantilla')


@section('meta_description', 'Te ayudamos a que puedas crear una pqrs sin problema, bucarelia esta para ayudarte')
@section('titulo', 'Bucarelia-gestión-de-pqrs')

@section('ContainerGlobal')
<style>
    @media (max-width: 768px) {
     .img_portada img {
        width: 100%;
        height: 300px;
        object-fit: contain;
    }
    .contenedor {
        display: flex;
        flex-direction: column;
        align-items: center; /* Opcional: centra horizontalmente los elementos */
        width: 100%;
    }

    .conten_gestion_pqrs {
        width: 100%; /* Hace que cada div hijo ocupe todo el ancho disponible */
        margin-bottom: -410px; /* Espacio entre elementos */
        margin-top:-100px;
    }
}
</style>

<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/img_portada_gestion.jpg') }}" class="d-block" alt="portada gestion pqrs">
    </div>
</div>

<div class="conten_gestion_pqrs">
    <video autoplay loop muted playsinline class="d-block w-100" style="max-width: 100%; height: auto;margin-bottom: 20px !important">
        <source src="{{ asset('storage/img/procesopqrs.mp4') }}" type="video/mp4">
        Tu navegador no soporta videos HTML5.
    </video>
</div><br><br><br><br><br><br><br><br>

@include('components.barra-de-contacto')

@endsection