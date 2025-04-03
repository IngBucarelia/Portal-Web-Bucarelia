@extends('layouts.plantilla')


@section('meta_description', 'Generamos mas valor a nuestros productos, por ello la torta de palmiste esta pensada para generar concentrados')
@section('titulo', 'Bucarelia-torta-de-palmiste')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/PortadaProductos.png') }}" class="d-block" alt="portada productos">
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
             text-shadow: -1px 0 #000, 0 5px #000, 1px 0 #000, 0 -1px #000;">Torta de Palmiste </h1>
          
        <p>La torta de palmiste, un subproducto derivado del proceso de extracción del aceite de palmiste, es un recurso valioso con diversas aplicaciones en la industria agrícola y alimentaria.
            <br>
            <br>
            La torta de palmiste, también conocida como "torta de palmiste expulsada", se obtiene tras la extracción mecánica de los núcleos de la fruta de la palma aceitera para la producción de aceite. Esta torta conserva una cantidad significativa de nutrientes y compuestos orgánicos, lo que la convierte en un ingrediente versátil y beneficioso para múltiples usos.
            </p>
             <h1 style="text-align: center; 
             font-family: Tahoma  Black; 
             font-weight: bold; 
             font-size: 60px; 
             color: #589f40; 
             text-shadow: -1px 0 #000, 0 5px #000, 1px 0 #000, 0 -1px #000;">Usos De la Torta de Palmiste</h1>
             <p>En la agricultura, la torta de palmiste se utiliza como fertilizante orgánico debido a su contenido en nutrientes esenciales como nitrógeno, fósforo y potasio. Al incorporarse al suelo, la torta de palmiste mejora su estructura, aumenta su capacidad de retención de agua y estimula la actividad microbiana, lo que contribuye a la salud y fertilidad del suelo y al crecimiento de los cultivos.
                <br>
                <br>
                Además de su función como fertilizante, la torta de palmiste también se emplea en la alimentación animal. Rica en proteínas y fibra, la torta de palmiste es un componente valioso en la formulación de piensos para rumiantes y aves de corral. Su inclusión en la dieta animal ayuda a satisfacer sus requerimientos nutricionales y promueve un crecimiento saludable y una producción eficiente.
                <br>
                <br>
                La torta de palmiste también puede ser utilizada como materia prima en la producción de biocombustibles y productos químicos renovables. Mediante procesos de fermentación y conversión, la torta de palmiste puede ser transformada en biogás, biodiesel u otros bioproductos, contribuyendo así a la diversificación de fuentes de energía y la reducción de la dependencia de combustibles fósiles.
                <br>
                 <br> 
                En conclusión, la torta de palmiste es un subproducto valioso que encuentra aplicación en diversos sectores, desde la agricultura hasta la industria alimentaria y la energética. Su versatilidad y contenido nutricional la convierten en un recurso importante para la promoción de prácticas agrícolas
                </p>

    </div>

    <div class="conten_img_text_ac_palmiste">
        <img src="{{ asset('storage/img/palmiste.jpg') }}" class="d-block" alt="imagen de palmiste de palma de aceite">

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