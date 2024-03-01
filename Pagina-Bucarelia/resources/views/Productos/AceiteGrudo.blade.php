@extends('layouts.plantilla')



@section('titulo', 'ACEITE GRUDO')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/PortadaProductos.png') }}" class="d-block" alt="...">
    </div>
</div>

<div class="conten_ac_palmiste">
    <div class="conten_texto_ac_palmiste">
        <p>El aceite crudo de palma, derivado de la fruta de la palma aceitera, representa un recurso natural de gran valor con una amplia gama de aplicaciones y beneficios. Este líquido preciado, reconocido por su estabilidad térmica y versatilidad, ha adquirido prominencia tanto en la gastronomía como en la industria cosmética y de cuidado personal.
            En la culinaria, el aceite de palma despliega su utilidad en diversas preparaciones, desde frituras hasta horneados, gracias a su textura untuosa y su sabor característico. Además, su capacidad para resistir altas temperaturas lo hace altamente deseable en la cocina. Asimismo, en el ámbito de la cosmética y el cuidado personal, este aceite ofrece propiedades hidratantes y nutritivas, enriqueciendo la piel y el cabello con su contenido antioxidante y vitamínico.
            El proceso de extracción del aceite crudo de palma involucra la recolección de las frutas de la palma aceitera, seguida de un procedimiento de prensado y refinamiento para obtener un producto final de pureza óptima. Este proceso combina métodos tradicionales con tecnología moderna para asegurar la calidad y la eficiencia en la producción.
            En términos de beneficios, el aceite de palma es una fuente natural de vitamina E, esencial para la salud de la piel y el sistema inmunológico. Su perfil lipídico, rico en ácidos grasos saturados, lo convierte en una opción nutritiva y energética para el consumo humano.
            </p>
             <h1>Usos Del Aceite de Palma crudo</h1>
             <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ea quo incidunt adipisci ut id placeat
                 odit molestiae aspernatur cum, magnam nisi? Odit, suscipit! Ducimus non repellendus, velit veniam
                  nihil voluptas. Lorem ipsum, dolor sit amet consectetur adipisicing elit. Incidunt quia exercitationem quaerat, esse expedita reprehenderit a provident,
                   corrupti eius facilis minima vel mollitia deserunt tempore consequatur sequi distinctio illo perspiciatis.</p>

    </div>

    <div class="conten_img_text_ac_palmiste">
        <img src="{{ asset('storage/img/aceitepalma.jpg') }}" class="d-block" alt="...">

    </div>

</div>

<div class="conten_img_usos">
    <img src="{{ asset('storage/img/nuestroequipo.jpeg') }}" class="d-block" alt="...">
    <img src="{{ asset('storage/img/nuestroequipo.jpeg') }}" class="d-block" alt="...">
    <img src="{{ asset('storage/img/nuestroequipo.jpeg') }}" class="d-block" alt="...">
    <img src="{{ asset('storage/img/nuestroequipo.jpeg') }}" class="d-block" alt="...">

</div>


@endsection