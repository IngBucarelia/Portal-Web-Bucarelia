@extends('layouts.plantilla')



@section('titulo', 'ESTADO PQRS')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/p5.png') }}" class="d-block" alt="...">
    </div>
</div>

<div class="conten_gestion_pqrs">
    <h1>Mapa de proceso PQRS</h1>

    <img src="{{ asset('storage/img/p3.jpg') }}" class="d-block" alt="...">

</div>

@endsection