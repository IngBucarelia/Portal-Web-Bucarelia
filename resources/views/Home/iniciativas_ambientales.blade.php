@extends('layouts.plantilla')



@section('titulo','Bucarelia-INICIATIVAS AMBIENTALES')

@section('ContainerGlobal')
<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_iniciativas_amb.jpg') }}" alt="Historia bucarelia">
    
    </div>
</div>
@include('components.barra-de-contacto')

<div class="conten_ambientales">
    <div class="conten_inf">
        <div class="icon_amb">
            <img src="{{ asset('storage/img/agua.png') }}" alt="">
        </div>
        <div class="conten_inf_amb">
            <h2>Gestión del Agua</h2>
            <p>Estamos comprometidos con la protección y conservación del recurso hídrico, y actualmente participamos en dos proyectos fundamentales en este sentido.
                <br>
                <br>
                El primero es "Bosques para el Agua", una iniciativa enfocada en la protección y restauración de las rondas hídricas. A través de este proyecto, buscamos preservar este recurso vital mediante la reforestación con especies nativas de la zona y la implementación de estrategias para prevenir la contaminación.
                <br>
                <br>
                El segundo proyecto en el que participamos es la red ABC (Agua, Biodiversidad y Clima), en colaboración con la DWA (Autoridad del Agua en Holanda), corporaciones ambientales y otras entidades. Esta red trabaja de manera conjunta en el proceso "InspiraAgua", que tiene como objetivo principal la protección del recurso hídrico y la gestión sostenible del agua.
                <br>
                <br>
                A través de nuestra participación en estos proyectos, reafirmamos nuestro compromiso con la preservación del agua, reconociendo su importancia vital para el medio ambiente y la comunidad en general.
                    
                </p>
        </div>
    </div>
    <div class="conten_inf">
        <div class="icon_amb">
            <img src="{{ asset('storage/img/residuos.png') }}" alt="">
        </div>
        <div class="conten_inf_amb">
            <h2>Gestión de residuos solidos</h2>
            <p>Implementamos diversas acciones para reducir el uso de plásticos y promover prácticas más sostenibles.
                <br>
                <br>
                Una de nuestras iniciativas consiste en proporcionar a nuestros colaboradores porta-comidas tanto para líquidos como para alimentos sólidos, con el objetivo de eliminar los envases de plástico de un solo uso. Esta medida no solo reduce nuestra huella ambiental, sino que también fomenta hábitos más responsables entre nuestro equipo.
                <br>
                <br>
                Además, estamos comprometidos con el apoyo a los recicladores informales de la zona, facilitándoles la recolección de botellas limpias y secas. También nos hemos involucrado en la recolección de tapas para apoyar a niños con cáncer, como parte de nuestros esfuerzos de separación en la fuente.
                <br>
                <br>
                Con el fin de promover una cultura de reducción y reciclaje, llevamos a cabo campañas de formación dirigidas a nuestros colaboradores. Estas iniciativas tienen como objetivo mejorar la separación en la fuente y reducir la cantidad de residuos generados, contribuyendo así a la preservación del medio ambiente y la reducción de la contaminación.
                <br>
                <br>
                Mediante estas acciones, reafirmamos nuestro compromiso con la gestión sostenible de los residuos sólidos y trabajamos día a día para mejorar nuestro impacto ambiental de manera positiva.
            </p>
        </div>
    </div>
    <div class="conten_inf">
        <div class="icon_amb">
            <img src="{{ asset('storage/img/biodiversidad.png') }}" alt="">
        </div>
        <div class="conten_inf_amb">
            <h2>Gestión de la biodiversidad</h2>
            <p>Adelantamos importantes estudios de Altos Valores de Conservación (AVC), los cuales nos han permitido identificar y delimitar nuestras zonas de alto valor de conservación. Estas áreas son protegidas de manera activa por la compañía, garantizando la preservación de su riqueza natural.
                <br>
                <br>
                Además, llevamos a cabo actividades de avistamiento y registro de fauna en estas zonas, contribuyendo al monitoreo y conservación de la biodiversidad local. En un esfuerzo por proteger y preservar la vida silvestre, hemos participado en el rescate de animales en peligro, como fue el caso de un oso hormiguero afectado por los incendios forestales. Gracias a la colaboración con el grupo ambiental de Puente Sogamoso, pudimos rescatar al oso hormiguero y entregarlo a las autoridades ambientales pertinentes para su atención y cuidado.
                <br>
                <br>
                Estas acciones reflejan nuestro compromiso con la protección y conservación del medio ambiente y la biodiversidad, así como nuestra responsabilidad hacia las comunidades y los ecosistemas en los que operamos. Continuaremos trabajando activamente para preservar y promover la biodiversidad en todas nuestras operaciones.
            </p>
        </div>
    </div>
</div>



@endsection