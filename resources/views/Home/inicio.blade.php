@extends('layouts.plantilla')

@section('meta_description', 'Palmas de aceite, como las que se pueden extraer de los suelos de Bucarelia, te dan la sensación de maravilla al probar su sabor.')

@section('titulo', 'Bucarelia-inicio')

@section('ContainerGlobal')
<style>
    /* Estilos base (Mobile First) */
    .carousel {
        width: 100%;
        height: 400px;
        overflow: hidden;
    }

    .slider-img {
        object-fit: cover;
        width: 100%;
        height: 100%;
    }

    .carousel-caption {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        background: rgba(89, 94, 75, 0.585);
        padding: 15px;
        border-radius: 30px;
        width: 30%;
    }

    .titulocarusel {
        font-family: Tahoma, sans-serif;
        font-weight: bold;
        font-size: 1.8rem;
        color: #fff;
        text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000;
        margin-bottom: 10px;
    }

    .textocarusel {
        font-family: "Times New Roman", serif;
        font-weight: bold;
        font-size: 1.2rem;
        color: #f0f5b7;
    }

    /* Contenedor principal */
    .contenedor {
        display: flex;
        flex-direction: column;
        width: 100%;
        padding: 20px 10px;
        background-color: #f9f9f9;
    }

    .conten_inf_empresa {
        width: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        margin-bottom: 20px;
    }

    .conten_inf_empresa img {
        width: 80%;
        max-width: 400px;
        height: auto;
        margin-bottom: 1.5rem;
    }

    .conten_parrafo {
        width: 100%;
        text-align: center;
        font-size: 1rem;
        line-height: 1.6;
        color: #333;
        margin-bottom: 1rem;
    }

    .conten_parrafo iframe {
        width: 100%;
        height: 250px;
        border: none;
    }

    /* Sección de productos */
    .header {
        width: 100%;
        position: relative;
        text-align: center;
        background: linear-gradient(to right, #014b06, #09812b);
        padding: 10px 0 20px;
        overflow: hidden;
        z-index: 1;
    }

    .inner-header {
        padding-bottom: 40px;
        position: relative;
    }

    .inner-header h2 {
        font-family: Arial, sans-serif;
        font-weight: bold;
        font-size: 1.5rem;
        color: #fffff;
        margin-bottom: 20px;
    }

    .cards-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        padding: 0 10px;
        width: 100%;
    }

    .card1 {
        width: calc(100% - 20px); /* Para móviles: ocupa casi todo el ancho */
        max-width: 350px; /* Máximo ancho de cada tarjeta */
        height: 400px;
        perspective: 1000px;
        margin-bottom: 20px;
    }
    

    .producto-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    /* Sección de noticias */
    .conten_noticia {
        width: 100%;
        padding: 20px 10px;
        text-align: center;
    }

    .conten_noticia h1 {
        font-family: Tahoma, sans-serif;
        font-weight: bold;
        font-size: 2rem;
        color: #09812b;
        margin: 20px 0;
    }

    .sec_noticias_bucareia {
        margin-top: 20px;
    }

    .noticia {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .contenido_noticia {
        width: 100%;
        margin-bottom: 20px;
    }

    .contenido_noticia h2 {
        font-family: Arial, sans-serif;
        font-weight: bold;
        font-size: 1.5rem;
        color: #09812b;
        margin-bottom: 10px;
    }

    .contenido_noticia p {
        font-size: 1rem;
        line-height: 1.6;
        color: #333;
        padding: 0 10px;
    }

    .contenido_noticia a {
        display: inline-block;
        padding: 10px 20px;
        background-color: #09812b;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        margin: 10px 0;
    }

    .noticia img {
        width: 100%;
        max-width: 500px;
        height: auto;
        margin-top: 20px;
    }

    /* Contadores */
    .conten_sec {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 30px;
    }

    .colum {
        width: 100%;
        margin-bottom: 20px;
    }

    .colum h3 {
        font-family: Arial, sans-serif;
        font-weight: bold;
        font-size: 1.2rem;
        color: #194509;
        margin-bottom: 5px;
    }

    .colum h2 {
        font-family: Arial, sans-serif;
        font-weight: bold;
        font-size: 1.8rem;
        color: #19eb4e;
        text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000;
    }
    /* Tablet (768px en adelante) */
    @media (max-width: 768px) {
        .carousel {
            height: 250px;
        }
        .carousel-caption {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        background: rgba(89, 94, 75, 0.585);
        padding: 15px;
        border-radius: 30px;
        width: 70%;
    }

        .titulocarusel {
            font-size: 1rem;
        }

        .textocarusel {
            font-size: 1rem;
            margin-bottom:-10px;

            
        }

        .contenedor {
            flex-direction: row;
            flex-wrap: wrap;
        }

        .conten_inf_empresa {
            flex: 1 1 50%;
            padding: 2rem;
        }

        .conten_parrafo {
            font-size: 1.2rem;
        }

        .inner-header h1 {
            font-size: 2.5rem;
        }

        .inner-header h2 {
            font-size: 2rem;
        }

        .conten_noticia h1 {
            font-size: 2.5rem;
        }

        .contenido_noticia h2 {
            font-size: 2rem;
        }

        .conten_sec {
            flex-direction: row;
            justify-content: space-around;
        }

        .colum {
            width: 30%;
        }
        
         .header {
        width: 100%;
        position: relative;
        text-align: center;
        background: linear-gradient(to right, #014b06, #09812b);
        padding: 10px 0 20px;
        overflow: auto;
        z-index: 1;
        height:100%;
        }
        .card1 {
        width: 150px;
        height: 200px;
        perspective: 1000px;
        position: relative;
    }
    
    
    
    .front {
        background: #fff;
        z-index: 2;
    }
    
    .back {
        background: #f9f9f9;
        transform: rotateY(180deg);
        z-index: 1;
    }
    
    .card1:hover .front {
        transform: rotateY(180deg);
    }
    
    .card1:hover .back {
        transform: rotateY(0);
        z-index: 1;
    }

    }
   
    /* Pantallas medianas (992px en adelante) */
    @media (min-width: 992px) {
        .carousel {
            height: 600px;
        }

        .titulocarusel {
            font-size: 3rem;
        }

        .textocarusel {
            font-size: 1.8rem;
        }

        .conten_parrafo {
            font-size: 1.3rem;
        }

        .card1 {
            width: 30%;
        }

        .conten_noticia h1 {
            font-size: 3rem;
        }
    }

    /* Pantallas grandes (1200px en adelante) */
    @media (min-width: 1200px) {
        .carousel {
            height: 700px;
        }

        .contenedor {
            max-width: 1200px;
            margin: 0 auto;
        }

        .inner-header h1 {
            font-size: 3rem;
        }

        .conten_noticia h1 {
            font-size: 3.5rem;
        }

        .colum h3 {
            font-size: 1.5rem;
        }

        .colum h2 {
            font-size: 2.5rem;
        }
    }
</style>

<script>
    // Función para cerrar el popup
    function cerrarPopup() {
        var overlay = document.getElementById("overlay");
        overlay.style.display = "none";
    }

    // Función para mostrar el popup cuando la página se carga
    window.onload = function() {
        var overlay = document.getElementById("overlay");
        @if ($tarjetaunica)
        overlay.style.display = "flex";
        @endif
    };
</script>

<!-- Carrusel principal -->
<div id="carouselExample" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach ($slides as $key => $slide)
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                @if ($slide['tipo'] == 'imagen')
                    <img src="{{ $slide['archivo'] }}" class="d-block w-100 slider-img" alt="Slide">
                @elseif ($slide['tipo'] == 'video')
                    <video class="d-block w-100 slider-img" autoplay loop muted>
                        <source src="{{ $slide['archivo'] }}" type="video/mp4">
                    </video>
                @endif
                <div class="carousel-caption">
                    <h1 class="titulocarusel">{{ $slide['titulo'] }}</h1>
                    <h2 class="textocarusel">{{ $slide['texto'] }}</h2>
                </div>
            </div>
        @endforeach
    </div>
    
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
    </button>
</div>

<!-- Sección de información de la empresa -->
<div class="contenedor-dos-columnas">
    <!-- Columna 1 (Logo + Texto) -->
    <div class="columna columna-izquierda">
        <img src="{{ asset('storage/img/logo-slider.png') }}" class="logo-empresa" alt="logo">
        <div class="texto-columna">
            Transformamos vidas y territorios a través de una agroindustria sostenible y cercana, que genera valor compartido con su gente, su entorno y sus raíces.
        </div>
    </div>

    <!-- Columna 2 (Imagen + Iframe) -->
    <div class="columna columna-derecha">
        <img src="{{ asset('storage/img/descripcion_act.jpg') }}" class="imagen-descripcion" alt="descripcion_act" loading="lazy">
        <iframe src='https://www.weatherlink.com/embeddablePage/show/416ad006ac384ba9b7b924894ce11336/wide' class="widget-clima"></iframe>
    </div>
</div>

<style>
    /* ===== ESTILOS BASE (Desktop) ===== */
    .contenedor-dos-columnas {
        display: flex;
        justify-content: space-between;
        gap: 40px;
        width: 100%;
        max-width: 1200px;
        margin: 30px auto;
        padding: 0 20px;
        box-sizing: border-box;
    }

    .columna {
        flex: 1;
        min-width: 0;
    }

    /* Columna Izquierda */
    .columna-izquierda {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .logo-empresa {
        width: 60%;
        max-width: 300px;
        margin: 0 auto 30px;
    }

    .texto-columna {
        font-size: 20px;
        line-height: 1.6;
        padding: 20px;
        background: #f9f9f9;
        border-radius: 8px;
        width: 100%;
        box-sizing: border-box;
    }

    /* Columna Derecha */
    .imagen-descripcion {
        width: 100%;
        height: auto;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .widget-clima {
        width: 100%;
        height: 300px;
        border: none;
        border-radius: 8px;
    }

    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 1024px) {
        .texto-columna {
            font-size: 18px;
            padding: 15px;
        }
        
        .widget-clima {
            height: 250px;
        }
    }

    @media (max-width: 768px) {
        .contenedor-dos-columnas {
            flex-direction: column;
            gap: 30px;
        }
        
        .columna {
            width: 100%;
        }
        
        .logo-empresa {
            width: 50%;
            margin-bottom: 20px;
        }
        
        .texto-columna {
            font-size: 16px;
            margin-left: 0;
        }
    }

    @media (max-width: 480px) {
        .logo-empresa {
            width: 70%;
        }
        
        .widget-clima {
            height: 200px;
        }
    }
</style>

<!-- Sección de productos -->
<div class="header">
    <div class="inner-header">
        <h1>PRODUCTOS</h1>
        <h2>Palma de Aceite</h2>
        <div class="cards-container">
            @foreach($productos as $producto)
                <div class="card1">
                    <div class="face front">
                        <div id="carouselProducto{{ $producto->id }}" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @php
                                    $imagenes = array_filter([
                                        $producto->imagen1,
                                        $producto->imagen2,
                                        $producto->imagen3,
                                    ]);
                                @endphp

                                @foreach($imagenes as $key => $img)
                                    @php
                                        $nombreImagen = basename($img);
                                        $ruta = 'storage/productos/' . $nombreImagen;
                                    @endphp
                                    <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                        <img src="{{ asset($ruta) }}" class="d-block w-100 h-100 producto-img" alt="{{ $producto->titulo }}" loading="lazy">
                                    </div>
                                @endforeach
                            </div>

                            @if(count($imagenes) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselProducto{{ $producto->id }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Anterior</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselProducto{{ $producto->id }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Siguiente</span>
                                </button>
                            @endif
                        </div>
                        <h3>{{ $producto->titulo }}</h3>
                    </div>

                    <div class="face back">
                        <h3>{{ $producto->titulo }}</h3>
                        <p class="descripcion-corta">{{ $producto->descripcion }}</p>
                        <a href="{{ route('producto.detalle', $producto->id) }}" class="ver-mas">Ver más</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="conten_noticia">
    <h1>Noticias Bucarelia</h1>
    
    <div class="contenedor-tres-columnas">
        <!-- Columna 1: Texto descriptivo -->
        <div class="columna columna-texto">
            <div class="contenido_noticia">
                <h2>Últimas noticias</h2>
                <p>
                    Descubre las últimas novedades y acontecimientos relevantes en nuestro módulo de noticias.
                    Mantente al día con las historias que nos inspiran, los logros que celebramos y los cambios
                    que impulsan nuestra misión.
                </p>
                <a href="{{route('noticias')}}" class="boton-noticias">Ver Noticias</a>
            </div>
        </div>
        
        <!-- Columna 2: Imagen -->
        <div class="columna columna-imagen">
            <img src="{{ asset('storage/img/noticiainicio.jpg') }}" alt="Noticias Bucarelia" loading="lazy" class="imagen-noticia">
        </div>
        
        <!-- Columna 3: Contadores -->
        <div class="columna columna-contadores">
            <div class="contador-item">
                <h3 style="font-size:25px;">Años de Historia</h3>
                <h2 style="font-size:33px;" class="contador" data-final="65">0</h2>
            </div>
            <div class="contador-item">
                <h3 style="font-size:25px;">Empleados</h3>
                <h2 style="font-size:33px;" class="contador" data-final="441">0</h2>
            </div>
            <div class="contador-item">
                <h3 style="font-size:25px;">Hectáreas en Propiedad</h3>
                <h2 style="font-size:33px;" class="contador" data-final="6302">0</h2>
            </div>
        </div>
    </div>
</div>

<style>
    /* ===== ESTILOS PARA DESKTOP (Pantallas normales) ===== */
    .conten_noticia {
        max-width: 1200px;
        margin: 40px auto;
        padding: 30px;
    }
    
    .contenedor-tres-columnas {
        display: flex;
        gap: 40px;
    }
    
    .columna {
        flex: 1;
    }
    
    /* Columna de texto */
    .columna-texto {
        min-width: 300px;
    }
    
    /* Columna de imagen */
    .imagen-noticia {
        width: 700px;
        height: auto;
        border-radius: 8px;
        object-fit: cover;
        margin-left:-130px;
    }
    
    /* Columna de contadores */
    .columna-contadores {
        display: flex;
        flex-direction: column;
        gap: 25px;
        min-width: 250px;
    }
    
    .contador-item {
        background: #f7f7c9;
        padding: 8px;
        border-radius: 18px;
        text-align: center;
        height:120px;
        margin-left:40px;
    }
    
    /* ===== ESTILOS RESPONSIVE (Solo para pantallas pequeñas) ===== */
    @media (max-width: 992px) {
        .contenedor-tres-columnas {
            flex-wrap: wrap;
        }
         .imagen-noticia {
        width: 300px;
        height: auto;
        border-radius: 8px;
        object-fit: cover;
        margin-left:30px;
    }
    
        
        .columna-texto, 
        .columna-imagen {
            flex: 1 1 45%;
        }
        
        .columna-contadores {
            flex-direction: row;
            flex: 1 1 100%;
            margin-top: 30px;
        }
    }
    
    @media (max-width: 768px) {
        .columna-texto, 
        .columna-imagen,
        .columna-contadores {
            flex: 1 1 100%;
        }
        
        .columna-contadores {
            flex-direction: column;
            gap: 15px;
        }
    }
</style>

<script>
    // Contadores animados (funciona en todos los tamaños)
    document.addEventListener('DOMContentLoaded', function() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const contadores = document.querySelectorAll('.contador');
                    contadores.forEach(contador => {
                        const final = +contador.getAttribute('data-final');
                        let current = 0;
                        const incremento = final / 50;
                        
                        const timer = setInterval(() => {
                            current += incremento;
                            if (current > final) {
                                contador.textContent = final;
                                clearInterval(timer);
                            } else {
                                contador.textContent = Math.floor(current);
                            }
                        }, 20);
                    });
                    observer.disconnect();
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(document.querySelector('.columna-contadores'));
    });
</script>

@if(isset($modal) && $modal) 
    <div class="modal fade" id="popupModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg"> 
            <div class="modal-content p-3">
                <div class="modal-header text-white" style="background-color: #014b06">
                    <h3 class="modal-title text-center w-100">{{ $modal->titulo }}</h3>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('storage/' . $modal->imagen) }}" class="img-fluid rounded" alt="Imagen del Modal">
                    <p class="mt-3 fs-5">{{ $modal->texto }}</p>
                </div>
            </div>
        </div>
    </div>

    @include('components.barra-de-contacto')

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var modal = new bootstrap.Modal(document.getElementById('popupModal'));
            modal.show();
        });
    </script>
@endif

<script defer>
    function iniciarContador() {
        var contadores = document.querySelectorAll('.contador');
        contadores.forEach(function(elemento) {
            var numeroFinal = parseInt(elemento.getAttribute('data-final'));
            var duracion = 5000;
            var intervalo = 50;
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
            var activado = false;

            function activarContador() {
                var rect = seccionNoticias.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom >= 0 && !activado) {
                    activado = true;
                    intervaloContador = setInterval(actualizarContador, intervalo);
                    window.removeEventListener('scroll', activarContador);
                }
            }

            window.addEventListener('scroll', activarContador);
        });
    }

    iniciarContador();
</script>
@endsection