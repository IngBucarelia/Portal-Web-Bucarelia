@extends('layouts.plantilla')


@section('meta_description', 'Generamos la mejor cascarilla de la región para poder generar energía en las calderas de las empresas que lo necesiten')
@section('titulo', 'Bucarelia-cascarilla')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/PortadaProductos.png') }}" class="d-block" alt="porta productos">
    </div>
</div>
@include('components.barra-de-contacto')
<div class="conten_ac_palmiste">
    <div class="conten_texto_ac_palmiste">
        <h1 style="text-align: center; 
             font-family: Tahoma  Black; 
             font-weight: bold; 
             font-size: 60px; 
             color: #589f40; 
             text-shadow: -1px 0 #000, 0 5px #000, 1px 0 #000, 0 -1px #000;">Cascarilla </h1>
          
        <p>La cascarilla derivada del proceso de extracción del aceite de palma y palmiste es un subproducto valioso que encuentra aplicación en diversas áreas, destacando su versatilidad y utilidad en múltiples sectores.
            <br>
            <br>  
            La cascarilla, obtenida tras el prensado de los núcleos de la fruta de la palma aceitera, presenta una composición rica en fibras y nutrientes que la hacen idónea para diferentes fines. Una de las aplicaciones principales de la cascarilla es su uso como fuente de biomasa para la generación de energía. Gracias a su contenido energético y su disponibilidad como residuo de la producción de aceite, la cascarilla se convierte en un recurso valioso para la generación de electricidad y calor en instalaciones industriales.
            <br>
            <br>
            Además de su uso como biomasa, la cascarilla también se emplea como fertilizante orgánico en la agricultura. Su composición nutritiva, rica en potasio y otros minerales, la convierte en un complemento ideal para mejorar la calidad del suelo y promover el crecimiento de cultivos. Esta práctica contribuye a cerrar el ciclo de nutrientes y fomenta la sostenibilidad en la agricultura.
            <br>
            <br>
            Otro uso importante de la cascarilla es en la producción de piensos para animales. Su contenido en fibra y nutrientes la hace adecuada como ingrediente en la formulación de dietas balanceadas para el ganado. La cascarilla proporciona una fuente de energía y fibra que contribuye al bienestar y rendimiento de los animales, especialmente en sistemas de producción pecuaria.
            <br>
            <br>
            En resumen, la cascarilla derivada del proceso de extracción del aceite de palma y palmiste representa un recurso valioso con múltiples aplicaciones. Su aprovechamiento en la generación de energía, agricultura y alimentación animal resalta su importancia como componente integral de la industria agroindustrial y su contribución a la economía circular y sostenibilidad ambiental.
            </p>
             <h1 style="text-align: center; 
             font-family: Tahoma  Black; 
             font-weight: bold; 
             font-size: 60px; 
             color: #589f40; 
             text-shadow: -1px 0 #000, 0 5px #000, 1px 0 #000, 0 -1px #000;">Usos de la Cascarilla</h1>
             <p>
                Se usa como fuente de combustión en calderas, es una biomasa usada para la elaboración de carbón activado, papel moneda, entre otros.
                 <br>
                 <br>
                Este producto posee propiedades oleofílicas y de adsorción que le permiten atrapar los aceites y sólidos presentes en el agua. Es apta para ser utilizada en la remoción de contaminantes de aguas residuales industriales y en el tratamiento de potabilización.  

             </p>
    </div>

    <div class="conten_img_text_ac_palmiste">
        <img src="{{ asset('storage/img/cascara.png') }}" class="d-block" alt="imagen de cascarilla" loading="lazy">

    </div>

</div>

<div class="conten_img_usos">
    <img src="{{ asset('storage/img/img_usos_productos/1.png') }}" class="d-block" alt="usos del aceite de aplma" loading="lazy">
    <img src="{{ asset('storage/img/img_usos_productos/2.png') }}" class="d-block" alt="usos del aceite de aplma" loading="lazy">
    <img src="{{ asset('storage/img/img_usos_productos/3.png') }}" class="d-block" alt="usos del aceite de aplma" loading="lazy">
    <img src="{{ asset('storage/img/img_usos_productos/4.png') }}" class="d-block" alt="usos del aceite de aplma" loading="lazy">
    <img src="{{ asset('storage/img/img_usos_productos/5.png') }}" class="d-block" alt="usos del aceite de aplma" loading="lazy">
  
</div>


@endsection