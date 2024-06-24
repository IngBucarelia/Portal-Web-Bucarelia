@extends('layouts.plantilla')



@section('titulo', 'Bucarelia-RACIMO')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/PortadaProductos.png') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')
<div class="conten_ac_palmiste">
    <div class="conten_texto_ac_palmiste">
        <p> 
            Racimo de fruta fresca: Nuestro producto consiste en un racimo de fruta fresca
             de palma de aceite (Elaeis guineensis),
            cultivada en nuestras plantaciones siguiendo rigurosos estándares agronómicos.
            <br>
            <br>  
            Cada racimo está compuesto por numerosas frutas conocidas como drupas, que contienen
             una pulpa rica en aceite. La palma de aceite es una especie de gran importancia económica y alimentaria, y nuestras frutas son cuidadosamente seleccionadas en su punto óptimo de madurez para garantizar la máxima calidad y frescura.
            </p>
             <h1>Usos Del Racimo</h1>
             <p>
                Estas frutas pueden ser utilizadas en diversas aplicaciones, desde la extracción de aceite hasta la producción
                 de alimentos procesados. Nuestro producto se destaca por su frescura, sabor y versatilidad,
                 ofreciendo una opción confiable y de alta calidad para diversas necesidades industriales y culinarias.
             </p>

    </div>

    <div class="conten_img_text_ac_palmiste">
        <img src="{{ asset('storage/img/racimo.jpg') }}" class="d-block" alt="...">

    </div>

</div>

<div class="conten_img_usos">
    
    <img src="{{ asset('storage/img/img_usos_productos/1.png') }}" class="d-block" alt="...">
    <img src="{{ asset('storage/img/img_usos_productos/2.png') }}" class="d-block" alt="...">
    <img src="{{ asset('storage/img/img_usos_productos/3.png') }}" class="d-block" alt="...">
    <img src="{{ asset('storage/img/img_usos_productos/4.png') }}" class="d-block" alt="...">
    <img src="{{ asset('storage/img/img_usos_productos/5.png') }}" class="d-block" alt="...">
  

</div>


@endsection