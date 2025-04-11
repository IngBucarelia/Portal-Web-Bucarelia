@extends('layouts.plantilla')


@section('meta_description', 'Contamos con multiples plataformas para que conoscas mas de bucarelia, por ello siguenos en facebook')
@section('titulo','Bucarelia-multimedia')

@section('ContainerGlobal')
<div class="conten_img_portadas">
    <div class="img_portada ">
        <video autoplay muted>
            <source src="{{ asset('storage/img/banermultimedia.mp4') }}" type="video/mp4">
        </video>
    </div>
</div>
</div>
<br>
<br>
<br>
<br>
<div class="conten_titulo_redes">
    <h1 class="titulo-facebook">
    Publicaciones en Redes Sociales</h1>
    <div class="conten_icon_redes">
        <a class="boton-redes" href="https://www.facebook.com/BucareliaOficial?mibextid=LQQJ4d" target="_blank">
            <img src="{{asset('storage/img/facebook.png')}}" alt="FACEBOOK">
        </a>
        <a class="boton-redes" href="https://www.instagram.com/bucareliaoficial?igsh=MXZqMzZmaDJzYXJidw%3D%3D&utm_source=qr" target="_blank">
            <img src="{{asset('storage/img/instagram.png')}}" alt="INSTAGRAM">
        </a>
        <a class="boton-redes" href="https://www.linkedin.com/" target="_blank">
            <img src="{{asset('storage/img/linkedin.png')}}" alt="LINKEDIN">
        </a>
    </div>
</div>
<style>
    .conten_titulo_redes {
    display: flex;
    align-items: center;  /* Alinea verticalmente */
    justify-content: center; /* Centra en la página */
    gap: 15px;  /* Espacio entre el título y redes */
    padding: 10px 20px;
    border-radius: 10px;
}

.titulo-facebook {
    font-family: "Tahoma Black";
    font-weight: bold;
    font-size: 70px;
    color: #26552d;
    margin: 0;
}

.conten_icon_redes {
    display: flex;
    gap: 10px; /* Espacio entre los iconos */
}

.boton-redes img {
    width: 40px;  /* Ajusta el tamaño de los íconos */
    height: 40px;
    transition: transform 0.3s ease-in-out;
}

.boton-redes img:hover {
    transform: scale(1.1); /* Efecto de agrandamiento al pasar el mouse */
}

</style>


<div class="contenedor-publicaciones">
    <div class="tagembed-widget" data-widget-id="153138" 
        view-url="https://widget.tagembed.com/153138">
    </div>
    <script src="//widget.tagembed.com/embed.min.js" type="text/javascript"></script>
</div>

<style>
    
</style>
@include('components.barra-de-contacto')

@endsection
