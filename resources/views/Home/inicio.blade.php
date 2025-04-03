@extends('layouts.plantilla')

@section('meta_description', 'Palmas de aceite, como las que se pueden extraer de los suelos de Bucarelia, te dan la sensación de maravilla al probar su sabor.')

@section('titulo', 'Bucarelia-inicio')

@section('ContainerGlobal')


<script>
    // Función para cerrar el popup
    function cerrarPopup() {
        var overlay = document.getElementById("overlay");
        overlay.style.display = "none"; // Oculta el overlay y el popup
    }

    // Función para mostrar el popup cuando la página se carga
    window.onload = function() {
        var overlay = document.getElementById("overlay");
        @if ($tarjetaunica)
        overlay.style.display = "flex"; // Muestra el overlay y el popup si tarjetaunica tiene contenido
        @endif
    };
</script>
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
                <div class="carousel-caption"><br><br>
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
<style>
    .carousel {
        max-width: 100%;
        height: 700px ; /* Ajusta la altura del slider */
        overflow: hidden;
    }

    .slider-img {
        object-fit: cover; /* Hace que la imagen cubra el área */
        height: 700px; /* Mantiene la altura */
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
        margin-top:50px;
    }

    
    .titulocarusel {
        margin-top: -40px;text-align: center; 
        font-family: Tahoma  Black; 
        font-weight: bold; 
        font-size: 50px; 
        color: #fff; 
        text-shadow: -1px 0 #000, 0 5px #000, 1px 0 #000, 0 -1px #000;
    }

    .textocarusel {
       text-align: center; 
        font-family: Times New Roman Black; 
        font-weight: bold; 
        font-size: 30px; 
        color: #f0f5b7; 
    }

    .producto-img {
    width: 100%;  /* Ocupa el 100% del ancho */
    height: 100%; /* Ocupa el 100% de la altura */
    object-fit: cover; /* Asegura que la imagen cubra todo el espacio sin deformarse */
    border-radius: 10px; 
    }
    .descripcion-corta {
        display: -webkit-box;
        -webkit-line-clamp: 7; /* Muestra solo 7 líneas */
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .ver-mas {
        color: rgb(192, 240, 189);
        cursor: pointer;
        font-weight: bold;
        text-decoration: underline;
    }


    /* responsive*/
    @media screen and (max-width: 1200px) {
    .conten_inf_empresa {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .conten_parrafo p {
        width: 90% !important;
    }

    .img_labor_empleado img {
        width: 100% !important;
        max-width: 400px !important;
    }

    .cards-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
    }

    .card1 {
       width: 100%;  /* Asegura que la tarjeta ocupe todo el ancho disponible */
    height: 100%; /* Ocupa todo el alto disponible */
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
    }
}

@media screen and (max-width: 768px) {
    .conten_inf_empresa {
        padding: 10px;
    }

    .conten_parrafo p {
        width: 100% !important;
    }

    .img_labor_empleado img {
        max-width: 300px !important;
    }

    .cards-container {
        flex-direction: column;
        align-items: center;
    }

    .card1 {
        width: 90% !important;
    }

    h1 {
        font-size: 30px !important;
    }

    h2 {
        font-size: 25px !important;
    }
}

@media screen and (max-width: 480px) {
    .card1 {
        width: 100% !important;
    }

    .conten_noticia h1 {
        font-size: 40px !important;
    }

    .colum h3 {
        font-size: 20px !important;
    }

    .colum h2 {
        font-size: 30px !important;
    }
}    
</style>
    <div class="conten_inf_empresa">
        <div class="img_logo_parrafo">
            <img src="{{ asset('storage/img/logo_portada.png') }}" alt="logo">
        </div>
    
        <div class="conten_parrafo">
            <p style="width: 400px; " >
                Somos una empresa agroindustrial dedicada al cultivo y procesamiento de palma de aceite.
                Impulsamos prácticas sostenibles en todas nuestras operaciones, estamos comprometidos 
                con el bienestar de las comunidades locales y con el medio ambiente.
            </p>
        </div>
    
        <div class="img_labor_empleado" style="width: 300px">
            <img  style="width: 650px !important" src="{{ asset('storage/img/descripcion_act.jpg') }}" alt="descripcion_act" loading="lazy">
        </div>
    </div>
    



<div class="conten">

</div>

  <div class="header">
    <!--Content before waves-->
    <div class="inner-header">
    <!--Just the logo.. Don't mind this-->
   
    <h1 style="margin-top: 20px;text-align: center; 
        font-family: Tahoma  Black; 
        font-weight: bold; 
        font-size: 60px; 
        color: #ffffff; 
        ">PRODUCTOS</h1>
        <h2 style="text-align: center; 
        font-family: Arial Black; 
        font-weight: bold; 
        font-size: 40px; 
        color: #fffff;">Palma de Aceite</h2>
   <div class="cards-container" >
    @foreach($productos as $producto)
        <div class="card1">
            <div class="face front">
                <div id="carouselProducto{{ $producto->id }}" class="carousel slide" data-bs-ride="carousel">
                   <div class="carousel-inner">
                        @php
                            // Filtramos imágenes vacías y extraemos solo la parte correcta de la ruta
                            $imagenes = array_filter([
                                str_replace('/home2/bucareli/public_html/paginabucarelia/public/', '', $producto->imagen1),
                                str_replace('/home2/bucareli/public_html/paginabucarelia/public/', '', $producto->imagen2),
                                str_replace('/home2/bucareli/public_html/paginabucarelia/public/', '', $producto->imagen3),
                            ]);
                        @endphp
                    
                        @foreach($imagenes as $key => $imagen)
                            @if($imagen && file_exists(public_path($imagen)))
                                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                    <img src="{{ asset($imagen) }}" class="d-block w-100 h-100 producto-img" alt="{{ $producto->titulo }}" loading="lazy">
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselProducto{{ $producto->id }}" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselProducto{{ $producto->id }}" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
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
    <br><br>
    
    
    <!--Waves end-->
    
    </div>
    <style>
        

    </style>
    <div class="conten_noticia" >
        <h1 style="margin-top: 20px;text-align: center; 
        font-family: Tahoma  Black; 
        font-weight: bold; 
        font-size: 70px; 
        color: #09812b; ">Noticias Bucarelia</h1>
        
    
        <div class="sec_noticias_bucareia" style="margin-top: -60px">
            <div class="noticia">
                <div class="contenido_noticia">
                    <h2 style="text-align: center; 
                    font-family: Arial Black; 
                    font-weight: bold; 
                    font-size: 60px; 
                    color: #09812b; 
                    ">Últimas noticias</h2>
                    
                </div>
                <div class="contenido_noticia">
                   
                   <br><br> <p>
                        Descubre las últimas novedades y acontecimientos relevantes en nuestro módulo de noticias.
                         Mantente al día con las historias que nos inspiran, los logros que celebramos y los cambios
                          que impulsan nuestra misión. Explora nuestro
                         mundo en constante evolución y sé parte de la conversación. ¡Bienvenido a nuestra comunidad informativa!
                    </p>
                   
                </div>
                <div class="contenido_noticia">
                    <a style:" background-color: #c5ebc8 !important;" href="{{route('noticias')}}">Ver Noticias</a>
                    
                </div>
                
                <video autoplay muted class="v_noticia">
                    <source src="{{ asset('storage/img/inicio_noticia.mp4') }}" type="video/mp4">
                
                </video>
            </div>
        </div>
        <div class="conten_sec" style="margin-bottom: -10px !important:margin-top:-50px;">
            <div class="colum">
                <h3 style="text-align: center; 
                font-family: Arial Black; 
                font-weight: bold; 
                font-size: 30px; 
                color: #194509; 
                ">Años de historia</h3>
                <h2 class="contador" data-final="64" style="text-align: center; font-family: Arial Black; font-weight: bold; font-size: 50px; color: #19eb4e; text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000; margin-top:-3px">0</h2>
            </div>
            <div class="colum">
                <h3 style="text-align: center; 
                font-family: Arial Black; 
                font-weight: bold; 
                font-size: 30px; 
                color: #194509; 
                ">Empleados</h3>
                <h2 class="contador" data-final="364" style="text-align: center; font-family: Arial Black; font-weight: bold; font-size: 50px; color: #19eb4e; text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000; margin-top:-3px">0</h2>
            </div>
            <div class="colum">
                <h3 style="text-align: center; 
                font-family: Arial Black; 
                font-weight: bold; 
                font-size: 30px; 
                color: #194509; 
                ">Hectáreas en producción</h3>
                <h2 class="contador" data-final="3180" style="text-align: center; font-family: Arial Black; font-weight: bold; font-size: 50px; color: #19eb4e; text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000; margin-top:-3px" >0</h2>
            </div>
        </div>
    </div>
    @if(isset($modal) && $modal) 
        <div class="modal fade" id="popupModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg"> 
                <div class="modal-content p-3">
                    <div class="modal-header text-white" style="background-color: #014b06">
                        <h3 class="modal-title text-center w-100 "  >{{ $modal->titulo }}</h3>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img src="{{ asset('storage/' . $modal->imagen) }}" class="img-fluid  rounded " style="width: 570px !important;padding:-50px !important;" alt="Imagen del Modal">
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
