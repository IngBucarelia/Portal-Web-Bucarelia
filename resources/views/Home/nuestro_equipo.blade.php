@extends('layouts.plantilla')



@section('titulo', 'Bucarelia-Nuestro equipo')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/nuestroequipo.jpeg') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')
<div class="conten_equipo">

    <div class="cards-container">
        
        <div class="card1">
            <div class="face front">
                <img src="{{asset('storage/img/aceitepalmiste.png')}}" alt="Aceite Palmiste">
                
            </div>
            <div class="face back">
                <h3></h3>
                <p> <strong>Juan Lopez</strong>  Supervisa y coordina las actividades de un equipo o departamento dentro de una organización.
                    Desarrolla y ejecuta planes estratégicos para alcanzar los objetivos de la organización.
                    Toma decisiones importantes para el funcionamiento eficiente y efectivo de su área de responsabilidad.
                    Administra recursos, como personal, presupuesto y equipos.</p>
                    
                </div>
            </div>
            
            <div class="card1">
                <div class="face front">
                    <img src="{{asset('storage/img/aceitepalmiste.png')}}" alt="Aceite Palmiste">
                    
                </div>
                <div class="face back">
                    <h3></h3>
                    <p><strong>Sara Paez</strong> Director general Establece la visión y la dirección estratégica de una organización o una parte significativa de ella.
                        Desarrolla y comunica objetivos y metas claras para toda la organización.
                        Supervisa y coordina el desempeño de varios departamentos o equipos.</p>
                 
                </div>
    </div>
    
    <div class="card1">
        <div class="face front">
            <img src="{{asset('storage/img/aceitepalmiste.png')}}" alt="Aceite Palmiste">
        </div>
        <div class="face back">
            <h3></h3>
            <p> <strong>Gustavo Almeida</strong> El aceite crudo de palmiste es extraído de la almendra del fruto de la palma 
                de aceite mediante extracción mecánica. Ideal para la fabricación de productos cosméticos y culinarios,
                es la opción natural para un estilo de vida saludable y sostenible.</p>
                
        </div>
    </div>
    
</div>

<div class="conten_equipo_img">
    
    <img src="{{asset('storage/img/noticias.png')}}" alt="Aceite Palmiste">
</div>
</div>

@endsection

