@extends('layouts.plantilla')



@section('titulo', 'INICIO')

@section('ContainerGlobal')

    <div class="contenlogo">
        <img class="logovueltas" src="{{ asset('storage/img/p3.jpg') }}" alt="logo">

    </div>


    



    <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item " data-bs-interval="1000">
                <img src="{{ asset('storage/img/p5.jpeg') }}" class="d-block" alt="...">
            </div>
            <div class="carousel-item " data-bs-interval="1000">
                <img src="{{ asset('storage/img/p4.jpg') }}" class="d-block" alt="...">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="block-effect" style="--td: 1.2s">
                        <div class="block-reveal" style="--bc: #0eb226; --d: .1s">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Hic, optio ducimus rerum quo, distinctio sint nihil bunt
                        remque accusamus vero. Vero?
                        </div>
                        <div class="block-reveal" style="--bc: #bf9940; --d: .5s">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Nam recusandae porro ea,
                             architecto cum culpa ipsam placeat mollitia tenetur, fuga quaerat ullam
                             minima soluta inventore accusamus officiis. Nihil, recusandae veritatis?
                        
                        </div>
                      </h1>
                  </div>
            </div>
            <div class="carousel-item active" data-bs-interval="1000">
                <img src="{{ asset('storage/img/p3.jpg') }}" class="d-block " alt="...">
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

<div class="conten">

</div>

  <div class="header">
    <!--Content before waves-->
    <div class="inner-header">
    <!--Just the logo.. Don't mind this-->
   
    <h1>PRODUCTOS</h1>
    <H2>PALMAS DE ACEITE</H2>
   
<div class="cards-container">

    
    <div class="card1">
        <div class="face front">
            <img src="{{asset('storage/img/aceitepalmiste.jpg')}}" alt="Aceite Palmiste">
            <h3>ACEITE PALMISTE</h3>
        </div>
        <div class="face back">
            <h3>ACEITE DE PALMA</h3>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Eius harum molestiae iste, nihil doloribus fugiat distinctio ducimus maxime totam nulla fuga odio non aperiam eos?</p>
            <div class="link">
                <a href="#">Detalles</a>
            </div>
        </div>
    </div>

    <div class="card1">
        <div class="face front">
            <img src="{{asset('storage/img/cascara.jpg')}}" alt="cascara">
            <h3>CASCARILLA</h3>
        </div>
        <div class="face back">
            <h3>CASCARILLA</h3>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Eius harum molestiae iste, nihil doloribus fugiat distinctio ducimus maxime totam nulla fuga odio non aperiam eos?</p>
            <div class="link">
                <a href="#">Detalles</a>
            </div>
        </div>
    </div>
    
    <div class="card1">
        <div class="face front">
            <img src="{{asset('storage/img/aceitepalma.jpg')}}" alt="Aceite De Palma">
            <h3>ACEITE CRUDO</h3>
        </div>
        <div class="face back">
            <h3>ACEITE CRUDO</h3>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Eius harum molestiae iste, nihil doloribus fugiat distinctio ducimus maxime totam nulla fuga odio non aperiam eos?</p>
            <div class="link">
                <a href="#">Detalles</a>
            </div>
        </div>
    </div>
    
    <div class="card1">
        <div class="face front">
            <img src="{{asset('storage/img/palmiste.jpg')}}" alt="Palmiste">
            <h3>TORTA DE PALMISTE</h3>
        </div>
        <div class="face back">
            <h3>TORTA DE PALMISTE</h3>
            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Eius harum molestiae iste, nihil doloribus fugiat distinctio ducimus maxime totam nulla fuga odio non aperiam eos?</p>
            <div class="link">
                <a href="#">Detalles</a>
            </div>
        </div>
    </div>
    
    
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




    <div class="conten_noticia">
        <h1>Noticias Bucarelia</h1>
        <div class="conten_sec">
            <div class="colum">
                <h2>Años de historia</h2>
                <h1 class="contador" data-final="61">0</h1>
            </div>
            <div class="colum">
                <h2>Empleados</h2>
                <h1 class="contador" data-final="250">0</h1>
            </div>
            <div class="colum">
                <h2>Hectáreas sembradas</h2>
                <h1 class="contador" data-final="4050">0</h1>
            </div>
        </div>
        
        <div class="sec_noticias_bucareia">
            <div class="noticia">
                <div class="contenido_noticia">
                    <h2>Últimas noticias</h2>
            
                    <p>
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, ad amet cum accusantium
                        optio enim dolorum sit quasi iure reprehenderit saepe aut ducimus aliquam et atque! Repellat
                        necessitatibus porro placeat!
                    </p>
                    <a href="">Ver Noticias</a>
                </div>
                <img src="{{ asset('storage/img/p5.jpeg') }}" alt="Imagen 6">
            </div>
        </div>   
    </div>
    
    
        
        <script>
            function iniciarContador(elemento) {
                var numeroFinal = parseInt(elemento.getAttribute('data-final'));
                var duracion = 2000;
                var intervalo = 10;
                var incremento = numeroFinal / (duracion / intervalo);
                var numeroActual = 0;
                var intervaloContador = setInterval(function() {
                    numeroActual += incremento;
                    elemento.innerText = Math.round(numeroActual);
                    if (numeroActual >= numeroFinal) {
                        elemento.innerText = numeroFinal;
                        clearInterval(intervaloContador);
                    }
                }, intervalo);
            }
        
            var contadores = document.querySelectorAll('.contador');
            contadores.forEach(function(contador) {
                iniciarContador(contador);
            });
        </script>
    
@endsection
