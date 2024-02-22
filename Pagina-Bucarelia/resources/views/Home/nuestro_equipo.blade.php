@extends('layouts.plantilla')



@section('titulo', 'Nuestro equipo')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/nuestroequipo.jpeg') }}" class="d-block" alt="...">
    </div>
</div>

<div class="conten_equipo">

    <div class="cards-container">
        
        <div class="card1">
            <div class="face front">
                <img src="{{asset('storage/img/aceitepalmiste.png')}}" alt="Aceite Palmiste">
                
            </div>
            <div class="face back">
                <h3>ACEITE DE PALMALMISTE</h3>
                <p>El aceite crudo de palmiste es extraído de la almendra del fruto de la palma 
                    de aceite mediante extracción mecánica. Ideal para la fabricación de productos cosméticos y culinarios,
                    es la opción natural para un estilo de vida saludable y sostenible.</p>
                    <div class="link">
                        <a href="#">Detalles</a>
                    </div>
                </div>
            </div>
            
            <div class="card1">
                <div class="face front">
                    <img src="{{asset('storage/img/aceitepalmiste.png')}}" alt="Aceite Palmiste">
                    
                </div>
                <div class="face back">
                    <h3>ACEITE DE PALMALMISTE</h3>
                    <p>El aceite crudo de palmiste es extraído de la almendra del fruto de la palma 
                        de aceite mediante extracción mecánica. Ideal para la fabricación de productos cosméticos y culinarios,
                 es la opción natural para un estilo de vida saludable y sostenible.</p>
                 <div class="link">
                     <a href="#">Detalles</a>
                    </div>
                </div>
    </div>
    
    <div class="card1">
        <div class="face front">
            <img src="{{asset('storage/img/aceitepalmiste.png')}}" alt="Aceite Palmiste">
        </div>
        <div class="face back">
            <h3>ACEITE DE PALMALMISTE</h3>
            <p>El aceite crudo de palmiste es extraído de la almendra del fruto de la palma 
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

