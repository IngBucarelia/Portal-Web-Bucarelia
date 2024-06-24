@extends('layouts.plantilla')



@section('titulo', 'Bucarelia-ESTADO PQRS')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/img_portada_gestion.png') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')

<div class="conten_gestion_pqrs">
    
    <img src="{{ asset('storage/img/img_proceso_pgrs.png') }}" class="d-block" alt="...">

</div>

@endsection