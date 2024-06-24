@extends('layouts.plantilla')



@section('titulo', 'Bucarelia-INICIO')

@section('ContainerGlobal')
    

<div class="conten_popup" id="overlay">
    <div class="popup" id="popup">
        <button onclick="cerrarPopup()">X</button>
        @if ($tarjetaunica)
        <img src="{{ asset('storage/img/img_bienvenida/'. $tarjetaunica->getFilename())}}" class="d-block" alt="...">      
        @else
        <p>Actualmente no hay avisos nuevos para mostrar por el momento</p>
        @endif
    </div>
    @if(session()->has('alerta'))
        <script>
            alert('{{ session('alerta') }}');
        </script>
   @endif
</div>
<script>
    
    // Función para cerrar el popup
    function cerrarPopup() {
        var overlay = document.getElementById("overlay");
        overlay.style.display = "none"; // Oculta el overlay y el popup
    }

    // Función para mostrar el popup cuando la página se carga
    window.onload = function() {
        var overlay = document.getElementById("overlay");
        overlay.style.display = "flex"; // Muestra el overlay y el popup
    };
</script>



<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
      <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <video autoplay muted >
            <source src="{{ asset('storage/img/portada.mp4') }}" type="video/mp4">
           
        </video>
      </div>
      <div class="carousel-item">
        <video autoplay muted >
            <source src="{{ asset('storage/img/portada2.mp4') }}" type="video/mp4">
           
        </video>
      </div>
      <div class="carousel-item">
        <video autoplay muted>
            <source src="{{ asset('storage/img/portada3.mp4') }}" type="video/mp4">
           
        </video>
      </div>

      <div class="carousel-item">
        <video autoplay muted>
            <source src="{{ asset('storage/img/portada4.mp4') }}" type="video/mp4">
           
        </video>
      </div>

      
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Anterior</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">siguinte</span>
    </button>
  </div>
    

    @include('components.barra-de-contacto')

    <div class="conten_inf_empresa">
       <div class="conten_parrafo">
        
        <div class="img_logo_parrafo">
            <img src="{{ asset('storage/img/logo_portada.png') }}" alt="...">
            
        </div>
           <p>
            Somos una empresa agroindustrial dedicada al cultivo y procesamiento de palma de aceite.
             Impulsamos prácticas sostenibles en todas nuestras operaciones, 
            estamos comprometidos con el bienestar de las comunidades locales y con el medio ambiente.
            
           </p>
            
        </div>

        <div class="img_labor_empleado">
            <img src="{{ asset('storage/img/descripcion_act.png') }}" alt="...">
        </div>
    </div>



<div class="conten">

</div>

  <div class="header">
    <!--Content before waves-->
    <div class="inner-header">
    <!--Just the logo.. Don't mind this-->
   
    <h1>PRODUCTOS</h1>
    <H2>PALMA DE ACEITE</H2>
   
<div class="cards-container">


    <div class="card1">
        <div class="face front">
            <img src="{{asset('storage/img/racimo.jpg')}}" alt="Palmiste">
            <h3>RACIMO DE FRUTA FRESCA</h3>
        </div>
        <div class="face back">
            <h3>RACIMO DE FRUTA FRESCA</h3>
            <p>Nuestro producto consiste en un racimo de fruta fresca de palma de aceite (Elaeis guineensis),
                 cultivada en nuestras plantaciones siguiendo rigurosos estándares agronómicos.</p>
            <div class="link">
                <a href="{{route('racimo')}}">VER MAS</a>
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
            <p>El aceite crudo de palma se extrae del mesocarpio de
                 la fruta de palma con alta calidad y métodos de extracción mecánica o solventes.</p>
            <div class="link">
                <a href="{{route('aceitegrudo')}}">VER MAS</a>
            </div>
        </div>
    </div>

    <div class="card1">
        <div class="face front">
            <img src="{{asset('storage/img/aceitepalmiste.png')}}" alt="Aceite Palmiste">
            <h3>ACEITE PALMISTE</h3>
        </div>
        <div class="face back">
            <h3>ACEITE DE PALMISTE</h3>
            <p>Aceite crudo de palmiste: extraído de la almendra de la palma,
                 ideal para cosméticos y cocina, promueve vida saludable y sostenible.</p>
            <div class="link">
                <a href="{{route('aceitepalmiste')}}">VER MAS</a>
            </div>
        </div>
    </div>

    <div class="card1">
        <div class="face front">
            <img src="{{asset('storage/img/cascara.png')}}" alt="cascara">
            <h3>CASCARILLA</h3>
        </div>
        <div class="face back">
            <h3>CASCARILLA</h3>
            <p>Cascarilla de palmiste: subproducto valioso,
                 úsalo como fibra orgánica o combustible ecológico para necesidades energéticas.</p>
            <div class="link">
                <a href="{{route('cascarilla')}}">VER MAS</a>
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
            <p> Torta de palmiste: concentrado proteico del fruto de palma. Suplemento para ganado o fertilizante orgánico,
                 aumenta productividad de cultivos sostenible.</p>
            <div class="link">
                <a href="{{route('torta')}}">VER MAS</a>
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
                <h1 class="contador" data-final="64">0</h1>
            </div>
            <div class="colum">
                <h2>Empleados</h2>
                <h1 class="contador" data-final="364">0</h1>
            </div>
            <div class="colum">
                <h2>Hectáreas en producción</h2>
                <h1 class="contador" data-final="3180">0</h1>
            </div>
        </div>
    
        <div class="sec_noticias_bucareia">
            <div class="noticia">
                <div class="contenido_noticia">
                    <h2>Últimas noticias</h2>
                    <p>
                        Descubre las últimas novedades y acontecimientos relevantes en nuestro módulo de noticias.
                         Mantente al día con las historias que nos inspiran, los logros que celebramos y los cambios
                          que impulsan nuestra misión. Explora nuestro
                         mundo en constante evolución y sé parte de la conversación. ¡Bienvenido a nuestra comunidad informativa!
                    </p>
                    <a href="{{route('noticias')}}">Ver Noticias</a>
                </div>
                
                <video autoplay muted class="v_noticia">
                    <source src="{{ asset('storage/img/inicio_noticia.mp4') }}" type="video/mp4">
                
                </video>
            </div>
        </div>
    </div>
    
    <script>
        function iniciarContador() {
            var contadores = document.querySelectorAll('.contador');
            contadores.forEach(function(elemento) {
                var numeroFinal = parseInt(elemento.getAttribute('data-final'));
                var duracion = 5000; // Hemos aumentado la duración total de la animación a 5000ms (5 segundos)
                var intervalo = 50; // Hemos aumentado el intervalo a 50ms
                var incremento = numeroFinal / (duracion / intervalo);
                var numeroActual = 0;
                var intervaloContador;
    
                function actualizarContador() {
                    numeroActual += incremento;
                    elemento.innerText = Math.round(numeroActual);
                    if (numeroActual >= numeroFinal) {
                        elemento.innerText = numeroFinal;
                        clearInterval(intervaloContador);
                    }
                }
    
                var seccionNoticias = document.querySelector('.sec_noticias_bucareia');
                var activado = false; // Variable para controlar si la animación ya ha sido activada
    
                function activarContador() {
                    var rect = seccionNoticias.getBoundingClientRect();
                    if (rect.top < window.innerHeight && rect.bottom >= 0 && !activado) {
                        activado = true; // Se marca como activado para que no se vuelva a activar
                        intervaloContador = setInterval(actualizarContador, intervalo);
                        // Remover el evento de scroll después de activar el contador
                        window.removeEventListener('scroll', activarContador);
                    }
                }
    
                window.addEventListener('scroll', activarContador);
            });
        }
    
        iniciarContador();
    </script>
    
    
@endsection
