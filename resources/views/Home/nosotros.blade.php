@extends('layouts.plantilla')


@section('meta_description', 'Al conocer nuestra empresa, sabras que es la mejor en el campo de la estracción de aceite de palma africana')
@section('titulo','Bucarelia-quiénes somos')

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
  
    <video autoplay muted style="width: 100vw;">
        <source src="{{ asset('storage/img/mision.mp4') }}" type="video/mp4">
    
    </video>
    
 </div>

 <div class="conten_quienes_somos">

    <video autoplay muted style="width: 100vw;">
        <source src="{{ asset('storage/img/Vision.mp4') }}" type="video/mp4">
    
    </video>

 </div>

 <div class="conten_quienes_somos">

    <video autoplay muted style="width: 100vw;">
        <source src="{{ asset('storage/img/valores.mp4') }}" type="video/mp4">
    
    </video>

 </div>



@endsection