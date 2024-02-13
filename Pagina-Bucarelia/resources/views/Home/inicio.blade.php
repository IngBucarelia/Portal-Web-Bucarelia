@extends('layouts.plantilla')



@section('titulo', 'INICIO')

@section('ContainerGlobal')

    <div class="contenlogo">
        <img class="logovueltas" src="{{ asset('storage/img/p3.jpg') }}" alt="logo">

    </div>


    



    <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item " data-bs-interval="1000">
                <img src="{{ asset('storage/img/p5.jpeg') }}" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item " data-bs-interval="1000">
                <img src="{{ asset('storage/img/p4.jpg') }}" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item active" data-bs-interval="1000">
                <img src="{{ asset('storage/img/p3.jpg') }}" class="d-block w-100 " alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    

    <div class="conten_inf_empresa">
       <div class="conten_parrafo">
        
        <div class="img_logo_parrafo">
            <img src="{{ asset('storage/img/p4.jpg') }}" alt="...">
            
        </div>
           <p>
               Lorem ipsum dolor sit, amet consectetur adipisicing elit. Neque,
                ut ratione? Cumque esse illum, nulla amet recusandae facilis iste
                 repudiandae veniam error soluta quibusdam omnis neque, est aperiam 
                 voluptatum velit.
            
           </p>
            
        </div>

        <div class="img_labor_empleado">
            <img src="{{ asset('storage/img/p3.jpg') }}" alt="...">
        </div>
    </div>

<a class="boton-whatsapp" href="https://wa.me/3125176655?text=Hola,%20estoy%20interesado%20en%20tu%20servicio" target="_blank">
    <img src="{{asset('storage/img/icon_whatsapp.png')}}" alt="WhatsApp">
</a>



  <div class="header">
    <!--Content before waves-->
    <div class="inner-header">
    <!--Just the logo.. Don't mind this-->
   
    <h1>PRODUCTOS</h1>
    <H2>PALMAS DE ACEITE</H2>
    <div class="conten_img_producto">
        <img src="{{asset('storage/img/aceitepalmiste.jpg')}}" alt="Aceite Palmiste">
        <img src="{{asset('storage/img/cascara.jpg')}}" alt="cascara">
        <img src="{{asset('storage/img/aceitepalma.jpg')}}" alt="Aceite De Palma">
        <img src="{{asset('storage/img/palmiste.jpg')}}" alt="Palmiste">

    </div>
    </div>
    
    <!--Waves Container-->
    <div>
    <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
    viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
    <defs>
    <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
    </defs>
    <g class="parallax">
    <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(255,255,255,0.7" />
    <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(255,255,255,0.5)" />
    <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(255,255,255,0.3)" />
    <use xlink:href="#gentle-wave" x="48" y="7" fill="#fff" />
    </g>
    </svg>
    </div>
    <!--Waves end-->
    
    </div>


    <footer>
        <p>
            Lorem ipsum dolor, sit amet consectetur adipisicing elit. Consequuntur molestiae non facere totam, iusto ex quas
            consectetur, aliquid quis reprehenderit enim, qui deleniti neque quae sapiente. Quibusdam laudantium asperiores
            eum.123
        </p>
    </footer>
@endsection
