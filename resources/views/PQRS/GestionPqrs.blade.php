@extends('layouts.plantilla')


@section('meta_description', 'Te ayudamos a que puedas crear una pqrs sin problema, bucarelia esta para ayudarte')
@section('titulo', 'Bucarelia-gestión-de-pqrs')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/img_portada_gestion.jpg') }}" class="d-block" alt="portada gestion pqrs">
    </div>
</div>

<div class="conten_gestion_pqrs">
    
    <img src="{{ asset('storage/img/img_proceso_pgrs.png') }}" class="d-block" alt="mapa de proceso">

</div>
@include('components.barra-de-contacto')

@endsection