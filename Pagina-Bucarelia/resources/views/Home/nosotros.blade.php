@extends('layouts.plantilla')



@section('titulo','QUIÉNES SOMOS')

@section('ContainerGlobal')



<div class="conten_img_portadas">
    <div class="img_portada ">
        <video autoplay muted>
            <source src="{{ asset('storage/img/portada_somos.mp4') }}" type="video/mp4">
        </video>
    </div>
</div>

@include('components.barra-de-contacto')

 <div class="conten_quienes_somos">
  
        <img src="{{ asset('storage/img/mision.png') }}" type="mision">
    
 </div>

 <div class="conten_quienes_somos">

    <video autoplay muted style="width: 100vw;">
        <source src="{{ asset('storage/img/vision.mp4') }}" type="video/mp4">
    
    </video>

 </div>

 <div class="conten_quienes_somos">

    <video autoplay muted style="width: 100vw;">
        <source src="{{ asset('storage/img/valores.mp4') }}" type="video/mp4">
    
    </video>

 </div>



@endsection