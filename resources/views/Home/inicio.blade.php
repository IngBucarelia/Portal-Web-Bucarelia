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
        right: auto;
        bottom: auto;
        transform: translate(-50%, -50%);
        text-align: center;
        background: rgba(89, 94, 75, 0.585);
        padding: 15px 22px;
        border-radius: 24px;
        width: min(560px, 82%);
    }

    .carousel-caption:not(:has(.titulocarusel, .textocarusel)),
    .carousel-caption:empty {
        display: none;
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
        right: auto;
        bottom: auto;
        transform: translate(-50%, -50%);
        text-align: center;
        background: rgba(89, 94, 75, 0.585);
        padding: 12px 16px;
        border-radius: 20px;
        width: 78%;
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
            @php
                $slideTitulo = trim((string) ($slide['titulo'] ?? ''));
                $slideTexto = trim((string) ($slide['texto'] ?? ''));
                $tieneTituloVisible = preg_match('/[^\p{Z}\s\p{Cf}\x{3164}]/u', $slideTitulo) === 1;
                $tieneTextoVisible = preg_match('/[^\p{Z}\s\p{Cf}\x{3164}]/u', $slideTexto) === 1;
            @endphp
            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                @if ($slide['tipo'] == 'imagen')
                    <img src="{{ $slide['archivo'] }}" class="d-block w-100 slider-img" alt="{{ $slideTitulo !== '' ? $slideTitulo : 'Slide Bucarelia' }}">
                @elseif ($slide['tipo'] == 'video')
                    <video class="d-block w-100 slider-img" autoplay loop muted playsinline>
                        <source src="{{ $slide['archivo'] }}" type="video/mp4">
                    </video>
                @endif
                @if ($tieneTituloVisible || $tieneTextoVisible)
                    <div class="carousel-caption">
                        @if ($tieneTituloVisible)
                            <h1 class="titulocarusel">{{ $slideTitulo }}</h1>
                        @endif
                        @if ($tieneTextoVisible)
                            <h2 class="textocarusel">{{ $slideTexto }}</h2>
                        @endif
                    </div>
                @endif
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

    <!-- Columna 2 (Imagen + Estación Climática Bucarelia) -->
    <div class="columna columna-derecha">
        <img src="{{ asset('storage/img/descripcion_act.jpg') }}" class="imagen-descripcion" alt="Equipo de colaboradores Bucarelia" loading="lazy">

        @php
            $clima = $clima ?? app(\App\Services\WeatherService::class)->getPlantationWeather();
        @endphp

        <article class="clima-card" aria-label="Condiciones climáticas en {{ $clima['stationName'] }}">
            <div class="clima-card__head">
                <div class="clima-card__location">
                    <span class="clima-pin" aria-hidden="true">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </span>
                    <div class="clima-card__loc-text">
                        <h2 class="clima-card__title">{{ $clima['stationName'] }}</h2>
                        <p class="clima-card__subtitle">{{ $clima['location'] }}</p>
                    </div>
                </div>

                <div class="clima-status">
                    <span class="clima-dot" aria-hidden="true"></span>
                    <span class="clima-status__text">{{ $clima['updatedAt'] ? $clima['updatedAt'] : 'En línea' }}</span>
                </div>
            </div>

            <div class="clima-card__body">
                <div class="clima-card__primary">
                    <div class="clima-hero-row">
                        <div class="clima-main-icon" aria-hidden="true">
                            @include('Home.partials.clima-icon', ['kind' => $clima['icon'], 'size' => 26])
                        </div>
                        <div class="clima-temp-stack">
                            <div class="clima-temp">
                                {{ $clima['temperature'] }}@if($clima['temperature'] !== '--')<span class="clima-unit">°C</span>@endif
                            </div>
                            <p class="clima-condition">{{ $clima['condition'] }}</p>
                        </div>
                    </div>

                    @if($clima['feelsLike'] !== null || ($clima['hiTemp'] !== null && $clima['loTemp'] !== null))
                        <div class="clima-side-stats">
                            @if($clima['feelsLike'] !== null)
                                <div class="clima-side-pill">
                                    <span class="clima-side-pill__label">Sensación</span>
                                    <strong class="clima-side-pill__val">{{ $clima['feelsLike'] }}°C</strong>
                                </div>
                            @endif
                            @if($clima['hiTemp'] !== null && $clima['loTemp'] !== null)
                                <div class="clima-side-pill">
                                    <span class="clima-side-pill__label">{{ $clima['rangeEstimated'] ? 'Hoy' : 'Máx / Mín' }}</span>
                                    <strong class="clima-side-pill__val">{{ $clima['hiTemp'] }}° / {{ $clima['loTemp'] }}°</strong>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                @if($clima['available'])
                    <dl class="clima-metrics">
                        <div class="clima-metric">
                            <dt>Humedad</dt>
                            <dd>{{ $clima['humidity'] !== null ? $clima['humidity'] . '%' : '--' }}</dd>
                        </div>
                        <div class="clima-metric">
                            <dt>Viento</dt>
                            <dd>
                                {{ $clima['windSpeed'] !== null ? $clima['windSpeed'] . ' m/s' : '--' }}
                                @if(!empty($clima['windDir']))
                                    <span class="clima-metric__sub">{{ $clima['windDir'] }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="clima-metric">
                            <dt>Presión</dt>
                            <dd>
                                {{ $clima['barometer'] !== null ? $clima['barometer'] . ' mmHg' : '--' }}
                                @if(!empty($clima['barometerTrend']))
                                    <span class="clima-metric__sub">{{ $clima['barometerTrend'] }}</span>
                                @endif
                            </dd>
                        </div>
                        <div class="clima-metric">
                            <dt>{{ $clima['rainLabel'] }}</dt>
                            <dd>{{ $clima['rainValue'] !== null ? $clima['rainValue'] . ' mm' : '--' }}</dd>
                        </div>
                    </dl>
                @endif
            </div>

            @if(!empty($clima['forecast']))
                <div class="clima-card__forecast" role="region" aria-label="Pronóstico de hoy">
                    <div class="clima-forecast__grid">
                        @foreach($clima['forecast'] as $slot)
                            <div class="clima-slot @if($slot['active']) is-active @endif" title="{{ $slot['desc'] }}">
                                <span class="clima-slot__label">{{ $slot['label'] }}</span>
                                <span class="clima-slot__mid">
                                    <span class="clima-slot__icon" aria-hidden="true">
                                        @include('Home.partials.clima-icon', ['kind' => $slot['icon'], 'size' => 14])
                                    </span>
                                    <strong class="clima-slot__temp">{{ $slot['temp'] }}</strong>
                                </span>
                                <span class="clima-slot__rain" aria-label="Lluvia {{ $slot['rainChance'] }}">
                                    <svg aria-hidden="true" width="9" height="9" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z" />
                                    </svg>
                                    {{ $slot['rainChance'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </article>
    </div>
</div>

<style>
    :root {
        --buc-clima-oklab: ;
    }

    @supports (background: linear-gradient(in oklab, white, black)) {
        :root {
            --buc-clima-oklab: in oklab;
        }
    }

    /* ===== ESTILOS BASE (Desktop) ===== */
    .contenedor-dos-columnas {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 2.25rem;
        inline-size: 100%;
        max-inline-size: 1200px;
        margin: 1.75rem auto 2.5rem;
        padding-inline: 1.25rem;
        box-sizing: border-box;
    }

    .contenedor-dos-columnas > .columna {
        flex: 1 1 0;
        min-inline-size: 0;
    }

    /* Columna Izquierda */
    .columna-izquierda {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .logo-empresa {
        width: 58%;
        max-width: 280px;
        margin: 0 auto 1.5rem;
    }

    .texto-columna {
        font-size: clamp(1rem, 0.94rem + 0.3vw, 1.15rem);
        line-height: 1.65;
        padding: 1.4rem 1.65rem;
        background: linear-gradient(155deg var(--buc-clima-oklab), #fafcfa, #f1f7f2);
        border: 1px solid rgba(16, 86, 30, 0.12);
        border-radius: 1.15rem;
        box-shadow: 0 12px 28px -20px rgba(8, 36, 14, 0.24);
        color: #1c3120;
        inline-size: 100%;
        box-sizing: border-box;
    }

    /* Columna Derecha */
    .columna-derecha {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .imagen-descripcion {
        display: block;
        inline-size: 100%;
        block-size: auto;
        border-radius: 1rem;
    }

    /* ===== TARJETA CLIMA COMPACTA Y MODERNA (SIN IFRAME NI SCROLL) ===== */
    .clima-card {
        container: clima / inline-size;
        position: relative;
        inline-size: 100%;
        box-sizing: border-box;
        border-radius: 1.1rem;
        color: #132817;
        background: linear-gradient(160deg var(--buc-clima-oklab), rgba(255, 255, 255, 0.98), rgba(242, 249, 244, 0.95));
        border: 1px solid rgba(16, 86, 30, 0.16);
        box-shadow:
            0 16px 32px -20px rgba(8, 38, 15, 0.26),
            inset 0 1px 0 rgba(255, 255, 255, 0.95);
        overflow: clip;
        font-variant-numeric: tabular-nums;
    }

    /* Aislar frente a reglas globales de public/css/estilos.css */
    .clima-card,
    .clima-card * {
        font-family: 'Poppins', system-ui, -apple-system, sans-serif !important;
        box-sizing: border-box;
    }

    .clima-card span,
    .clima-card p,
    .clima-card h2,
    .clima-card dl,
    .clima-card dt,
    .clima-card dd {
        margin: 0;
        width: auto;
    }

    .clima-card svg {
        display: block;
        flex-shrink: 0;
    }

    .clima-card__head {
        display: flex;
        flex-wrap: nowrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.58rem 0.9rem;
        color: #ffffff;
        background: linear-gradient(125deg var(--buc-clima-oklab), #103b19, #1b6129);
    }

    .clima-card__location {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        min-inline-size: 0;
    }

    .clima-pin {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 26px;
        block-size: 26px;
        border-radius: 0.5rem;
        background: rgba(255, 255, 255, 0.16);
        color: #d6fbe0 !important;
        font-size: 0.85rem !important;
        flex-shrink: 0;
    }

    .clima-card__loc-text {
        min-inline-size: 0;
    }

    .clima-card__title {
        font-size: 0.82rem;
        font-weight: 700;
        line-height: 1.2;
        color: #ffffff;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .clima-card__subtitle {
        font-size: 0.69rem;
        font-weight: 400;
        color: #d4f4dc;
        margin-block-start: 0.08rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .clima-status {
        display: inline-flex;
        align-items: center;
        gap: 0.34rem;
        padding: 0.18rem 0.5rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        flex-shrink: 0;
    }

    .clima-dot {
        inline-size: 6px;
        block-size: 6px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 0 2px rgba(74, 222, 128, 0.28);
    }

    .clima-card .clima-status__text {
        font-size: 0.66rem;
        font-weight: 600;
        color: #eefcf1;
        white-space: nowrap;
    }

    .clima-card__body {
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        padding: 0.72rem 0.9rem;
    }

    .clima-card__primary {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem 0.75rem;
    }

    .clima-hero-row {
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .clima-main-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 42px;
        block-size: 42px;
        border-radius: 0.75rem;
        background: rgba(17, 122, 44, 0.10);
        border: 1px solid rgba(17, 122, 44, 0.16);
        color: #0e6624;
        flex-shrink: 0;
    }

    .clima-temp-stack {
        min-inline-size: 0;
    }

    .clima-temp {
        font-size: clamp(1.65rem, 1.3rem + 0.9vw, 2.05rem);
        font-weight: 700;
        line-height: 1;
        letter-spacing: -0.03em;
        color: #0d2b13;
    }

    @supports (font-size: 1cqi) {
        .clima-temp {
            font-size: clamp(1.65rem, 5cqi, 2.05rem);
        }
    }

    .clima-card .clima-unit {
        font-size: 0.52em;
        font-weight: 600;
        color: #2f5b38;
        vertical-align: super;
        margin-inline-start: 0.08rem;
    }

    .clima-condition {
        font-size: 0.76rem;
        font-weight: 600;
        color: #26552d;
        margin-block-start: 0.14rem;
    }

    .clima-side-stats {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-shrink: 0;
    }

    .clima-side-pill {
        display: flex;
        flex-direction: column;
        padding: 0.34rem 0.58rem;
        border-radius: 0.65rem;
        background: #f3f9f4;
        border: 1px solid rgba(16, 86, 30, 0.12);
        text-align: left;
    }

    .clima-card .clima-side-pill__label {
        font-size: 0.62rem;
        font-weight: 600;
        color: #4f6b54;
        line-height: 1.15;
    }

    .clima-side-pill__val {
        font-size: 0.78rem;
        font-weight: 700;
        color: #0e2c14;
        line-height: 1.25;
        white-space: nowrap;
    }

    .clima-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.4rem;
    }

    .clima-metric {
        padding: 0.4rem 0.5rem;
        border-radius: 0.65rem;
        background: #ffffff;
        border: 1px solid rgba(16, 86, 30, 0.10);
        box-shadow: 0 2px 5px -4px rgba(10, 42, 16, 0.10);
        min-inline-size: 0;
    }

    .clima-metric dt {
        font-size: 0.61rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #546e59;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .clima-metric dd {
        font-size: 0.76rem;
        font-weight: 700;
        color: #102a15;
        line-height: 1.2;
        margin-block-start: 0.08rem;
        white-space: nowrap;
    }

    .clima-card .clima-metric__sub {
        display: block;
        font-size: 0.62rem;
        font-weight: 500;
        color: #55705b;
        margin-block-start: 0.04rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .clima-card__forecast {
        padding: 0.5rem 0.9rem 0.62rem;
        background: rgba(16, 86, 30, 0.04);
        border-block-start: 1px solid rgba(16, 86, 30, 0.10);
    }

    .clima-forecast__grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.38rem;
    }

    .clima-slot {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.1rem;
        padding: 0.3rem 0.2rem;
        border-radius: 0.6rem;
        background: rgba(255, 255, 255, 0.84);
        border: 1px solid rgba(16, 86, 30, 0.10);
        text-align: center;
        transition: background-color 150ms ease, border-color 150ms ease;
    }

    .clima-slot.is-active {
        background: #eaf7ed;
        border-color: rgba(14, 122, 42, 0.38);
    }

    .clima-card .clima-slot__label {
        font-size: 0.63rem;
        font-weight: 600;
        color: #46614b;
    }

    .clima-card .clima-slot__mid {
        display: inline-flex;
        align-items: center;
        gap: 0.2rem;
        color: #132817;
    }

    .clima-card .clima-slot__icon {
        color: #13742b;
        font-size: inherit;
    }

    .clima-slot__temp {
        font-size: 0.78rem;
        font-weight: 700;
        color: #0e2a13;
    }

    .clima-card .clima-slot__rain {
        display: inline-flex;
        align-items: center;
        gap: 0.14rem;
        font-size: 0.6rem;
        font-weight: 600;
        color: #196b2d;
    }

    @container clima (max-width: 390px) {
        .clima-card__head {
            flex-wrap: wrap;
        }

        .clima-metrics,
        .clima-forecast__grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    /* ===== RESPONSIVE DESIGN ===== */
    @media (max-width: 1024px) {
        .contenedor-dos-columnas {
            gap: 1.5rem;
        }
    }

    @media (max-width: 768px) {
        .contenedor-dos-columnas {
            flex-direction: column;
            gap: 1.5rem;
        }

        .contenedor-dos-columnas > .columna {
            inline-size: 100%;
        }

        .logo-empresa {
            width: 50%;
            margin-bottom: 1.1rem;
        }
    }

    @media (max-width: 480px) {
        .logo-empresa {
            width: 68%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .clima-slot {
            transition: none;
        }
    }

    @media (forced-colors: active) {
        .clima-card,
        .clima-metric,
        .clima-slot,
        .clima-side-pill {
            background: Canvas !important;
            color: CanvasText !important;
            border: 1px solid CanvasText !important;
        }
    }
</style>

<!-- Sección de productos -->
<style>
    .buc-products-sec {
        position: relative;
        width: 100%;
        padding: clamp(2.8rem, 4.5vw, 4.5rem) clamp(1rem, 3vw, 2rem);
        background:
            radial-gradient(640px 280px at 14% 8%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(680px 320px at 88% 92%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 54%, #0c3915 100%);
        color: #ffffff;
        overflow: clip;
    }

    .buc-products-sec,
    .buc-products-sec * {
        box-sizing: border-box;
    }

    :where(.buc-products-sec) span {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    :where(.buc-products-sec) a {
        font-family: inherit;
    }

    .buc-products-wrap {
        max-inline-size: 1240px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .buc-products-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem 1.5rem;
    }

    .buc-products-head__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.28rem 0.78rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #dcfce7;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 0.6rem;
    }

    .buc-products-head__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
    }

    .buc-products-head__title {
        margin: 0;
        font-family: 'Poppins', system-ui, -apple-system, sans-serif;
        font-size: clamp(1.85rem, 1.35rem + 1.5vw, 2.65rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.12;
        color: #ffffff;
    }

    .buc-products-head__sub {
        margin: 0.35rem 0 0;
        font-size: clamp(0.95rem, 0.9rem + 0.2vw, 1.08rem);
        color: rgba(220, 252, 231, 0.88);
        max-inline-size: 52ch;
    }

    .buc-products-all-link {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
        font-size: 0.88rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color 150ms ease, transform 150ms ease;
    }

    .buc-products-all-link:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .buc-products-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0.85rem;
        align-items: stretch;
    }

    @media (max-width: 1199px) {
        .buc-products-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    @media (max-width: 991px) {
        .buc-products-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 767px) {
        .buc-products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 480px) {
        .buc-products-grid {
            grid-template-columns: 1fr;
        }
    }

    .buc-prod-card {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 0.6rem;
        min-inline-size: 0;
        padding: 0.72rem;
        border-radius: 1.2rem;
        background: #ffffff;
        color: #132817;
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 22px 44px -22px rgba(4, 18, 7, 0.65);
        transition: transform 200ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 200ms ease;
        text-align: left;
    }

    .buc-prod-card:has(a.card-link:hover) {
        transform: translateY(-4px);
        box-shadow: 0 28px 50px -20px rgba(3, 15, 5, 0.78);
    }

    .buc-prod-card:has(a.card-link:focus-visible) {
        outline: 3px solid #eab308;
        outline-offset: 2px;
    }

    .buc-prod-card__media {
        position: relative;
        width: 100%;
        aspect-ratio: 16 / 10;
        flex-shrink: 0;
        border-radius: 0.9rem;
        overflow: hidden;
        background: #e9f4ec;
    }

    .buc-prod-card__media > .carousel {
        position: absolute;
        inset: 0;
        width: 100% !important;
        height: 100% !important;
    }

    .buc-prod-card__media .carousel-inner,
    .buc-prod-card__media .carousel-item {
        position: relative;
        width: 100% !important;
        height: 100% !important;
        max-height: none !important;
    }

    .buc-prod-card__img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .buc-prod-card__media::after {
        content: "";
        position: absolute;
        inset-inline: 0;
        inset-block-end: 0;
        block-size: 38%;
        background: linear-gradient(to top, rgba(8, 28, 12, 0.42), transparent);
        pointer-events: none;
    }

    .buc-prod-card__count {
        position: absolute;
        inset-block-end: 0.55rem;
        inset-inline-end: 0.55rem;
        z-index: 2;
        padding: 0.16rem 0.5rem;
        border-radius: 999px;
        background: rgba(10, 42, 16, 0.76);
        backdrop-filter: blur(6px);
        color: #f0fdf4;
        font-size: 0.7rem;
        font-weight: 600;
        pointer-events: none;
    }

    .buc-prod-card .carousel-control-prev,
    .buc-prod-card .carousel-control-next {
        z-index: 2;
        top: 0;
        bottom: 0;
        inline-size: 34px;
        block-size: 34px;
        margin: auto 0.4rem;
        border-radius: 999px;
        background: rgba(10, 38, 15, 0.62);
        opacity: 0.85;
    }

    .buc-prod-card .carousel-control-prev:hover,
    .buc-prod-card .carousel-control-next:hover {
        background: rgba(10, 38, 15, 0.9);
        opacity: 1;
    }

    .buc-prod-card .carousel-control-prev-icon,
    .buc-prod-card .carousel-control-next-icon {
        inline-size: 15px;
        block-size: 15px;
        padding: 0;
        background-color: transparent;
        border-radius: 0;
    }

    .buc-prod-card__title {
        margin: 0;
        padding-inline: 0.2rem;
        font-family: 'Poppins', system-ui, -apple-system, sans-serif;
        font-size: 0.96rem;
        font-weight: 700;
        line-height: 1.3;
        color: #0e3817;
        text-wrap: balance;
    }

    .buc-prod-card__desc {
        margin: 0;
        padding-inline: 0.2rem;
        font-size: 0.88rem;
        line-height: 1.56;
        color: #445d4a;
        text-align: left;
        letter-spacing: normal;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        overflow: hidden;
        overflow-wrap: anywhere;
    }

    .buc-prod-card__foot {
        margin-top: auto;
        padding: 0.68rem 0.2rem 0.1rem;
        border-top: 1px solid rgba(16, 62, 24, 0.09);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .buc-prod-card__cta {
        display: inline-flex;
        align-items: center;
        gap: 0.42rem;
        font-size: 0.86rem;
        font-weight: 700;
        color: #136e28;
        text-decoration: none;
    }

    .buc-prod-card__cta::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 1.2rem;
    }

    .buc-prod-card__cta:focus-visible {
        outline: none;
    }

    .buc-prod-card__cta svg {
        transition: transform 150ms ease;
    }

    .buc-prod-card:has(a.card-link:hover) .buc-prod-card__cta {
        color: #0b4a19;
    }

    .buc-prod-card:has(a.card-link:hover) .buc-prod-card__cta svg {
        transform: translateX(3px);
    }

    .buc-prod-card__badge {
        font-size: 0.72rem;
        font-weight: 600;
        color: #55705a;
        background: #eef7f0;
        padding: 0.16rem 0.55rem;
        border-radius: 999px;
    }
</style>

<section class="buc-products-sec" id="productos-inicio" aria-labelledby="buc-products-heading">
    <div class="buc-products-wrap">
        <div class="buc-products-head">
            <div>
                <div class="buc-products-head__eyebrow">
                    <span class="buc-products-head__dot" aria-hidden="true"></span>
                    <span>Palma de Aceite</span>
                </div>
                <h2 id="buc-products-heading" class="buc-products-head__title">Nuestros Productos</h2>
                <p class="buc-products-head__sub">Soluciones agroindustriales sostenibles producidas con altos estándares de calidad.</p>
            </div>

            <a href="{{ route('productos.productoslist') }}" class="buc-products-all-link">
                <span>Ver catálogo completo</span>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12" />
                    <polyline points="12 5 19 12 12 19" />
                </svg>
            </a>
        </div>

        <div class="buc-products-grid">
            @foreach($productos as $producto)
                @php
                    $imagenes = array_values(array_filter([
                        $producto->imagen1,
                        $producto->imagen2,
                        $producto->imagen3,
                    ]));
                @endphp
                <article class="buc-prod-card">
                    <div class="buc-prod-card__media media">
                        <div id="carouselProducto{{ $producto->id }}" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500" data-bs-pause="hover">
                            <div class="carousel-inner">
                                @foreach($imagenes as $key => $img)
                                    @php
                                        $ruta = 'storage/productos/' . basename($img);
                                    @endphp
                                    <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                        <img src="{{ asset($ruta) }}" class="buc-prod-card__img" alt="{{ $producto->titulo }} - fotografía {{ $key + 1 }}" loading="lazy">
                                    </div>
                                @endforeach
                            </div>

                            @if(count($imagenes) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselProducto{{ $producto->id }}" data-bs-slide="prev" aria-label="Imagen anterior de {{ $producto->titulo }}">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselProducto{{ $producto->id }}" data-bs-slide="next" aria-label="Siguiente imagen de {{ $producto->titulo }}">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                                <span class="buc-prod-card__count" aria-hidden="true">{{ count($imagenes) }} fotos</span>
                            @endif
                        </div>
                    </div>

                    <h3 class="buc-prod-card__title">{{ $producto->titulo }}</h3>

                    <p class="buc-prod-card__desc">{{ $producto->descripcion }}</p>

                    <div class="buc-prod-card__foot">
                        <a href="{{ route('producto.detalle', $producto->id) }}" class="buc-prod-card__cta card-link">
                            <span>Ver más</span>
                            <span class="visually-hidden"> sobre {{ $producto->titulo }}</span>
                            <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </a>
                        <span class="buc-prod-card__badge">Bucarelia</span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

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
                <h2 style="font-size:33px;" class="contador" data-final="66">0</h2>
            </div>
            <div class="contador-item">
                <h3 style="font-size:25px;">Empleados</h3>
                <h2 style="font-size:33px;" class="contador" data-final="450">0</h2>
            </div>
            <div class="contador-item">
                <h3 style="font-size:25px;">Hectáreas en Propiedad</h3>
                <h2 style="font-size:33px;" class="contador" data-final="6475">0</h2>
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
    <style>
        #popupModal {
            --buc-popup-deep: #082d13;
        }

        body:has(#popupModal.show) .modal-backdrop.show {
            opacity: 0.72;
            backdrop-filter: blur(5px);
        }

        #popupModal .buc-popup-dialog {
            max-width: min(940px, calc(100vw - 2rem));
        }

        #popupModal .buc-popup-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.74);
            border-radius: 1.4rem;
            background: #ffffff;
            box-shadow: 0 32px 90px -24px rgba(2, 20, 7, 0.62);
        }

        #popupModal .buc-popup-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.12fr) minmax(300px, 0.88fr);
            max-height: min(82dvh, 640px);
            min-height: 320px;
        }

        #popupModal .buc-popup-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            overflow: hidden;
            background:
                radial-gradient(400px 260px at 50% 50%, rgba(80, 145, 85, 0.32), transparent 72%),
                linear-gradient(145deg, var(--buc-popup-deep), #174d24);
        }

        #popupModal .buc-popup-image {
            display: block;
            width: 100%;
            height: 100%;
            max-height: min(82dvh, 640px);
            object-fit: contain;
        }

        #popupModal .buc-popup-content {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            min-width: 0;
            overflow-y: auto;
            padding: clamp(1.6rem, 3.8vw, 3rem);
            background:
                radial-gradient(360px 240px at 100% 0%, rgba(226, 245, 230, 0.78), transparent 70%),
                #ffffff;
        }

        #popupModal .buc-popup-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            padding: 0.34rem 0.7rem;
            border: 1px solid rgba(17, 122, 44, 0.16);
            border-radius: 999px;
            background: #eef8f0;
            color: #17652a;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.09em;
            text-transform: uppercase;
        }

        #popupModal .buc-popup-eyebrow::before {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #eab308;
            box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.16);
            content: "";
        }

        #popupModal .buc-popup-title {
            margin: 0;
            color: #12371b;
            font-family: 'Poppins', system-ui, sans-serif;
            font-size: clamp(1.65rem, 2.5vw, 2.35rem);
            font-weight: 800;
            letter-spacing: -0.035em;
            line-height: 1.15;
            overflow-wrap: anywhere;
        }

        #popupModal .buc-popup-rule {
            width: 52px;
            height: 4px;
            margin: 1.2rem 0;
            border-radius: 999px;
            background: linear-gradient(90deg, #1a8b37, #9cd36e);
        }

        #popupModal .buc-popup-description {
            margin: 0;
            color: #4a5e4d;
            font-size: clamp(0.98rem, 1vw, 1.08rem);
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        #popupModal .buc-popup-dismiss {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            min-height: 46px;
            margin-top: 1.65rem;
            padding: 0.68rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            background: linear-gradient(135deg, #16752d, #0d4b1d);
            box-shadow: 0 10px 24px -12px rgba(12, 67, 27, 0.7);
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 700;
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        #popupModal .buc-popup-dismiss:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 28px -12px rgba(12, 67, 27, 0.82);
        }

        #popupModal .buc-popup-dismiss > span {
            color: #ffffff !important;
        }

        #popupModal .buc-popup-close {
            position: absolute;
            z-index: 3;
            inset-block-start: 1rem;
            inset-inline-end: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border: 1px solid rgba(16, 62, 24, 0.12);
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 4px 16px rgba(4, 24, 9, 0.14);
            color: #174b24;
            cursor: pointer;
            transition: transform 150ms ease, background-color 150ms ease;
        }

        #popupModal .buc-popup-close:hover {
            transform: rotate(5deg);
            background: #ffffff;
        }

        #popupModal :is(.buc-popup-close, .buc-popup-dismiss):focus-visible {
            outline: 3px solid #eab308;
            outline-offset: 3px;
        }

        @media (max-width: 700px) {
            #popupModal .buc-popup-dialog {
                max-width: min(520px, calc(100vw - 1rem));
                margin: 0.5rem auto;
            }

            #popupModal .buc-popup-layout {
                display: flex;
                flex-direction: column;
                max-height: 92dvh;
                min-height: 0;
            }

            #popupModal .buc-popup-visual {
                flex: 0 0 auto;
                aspect-ratio: 16 / 9;
                max-height: 42dvh;
            }

            #popupModal .buc-popup-image {
                max-height: 42dvh;
            }

            #popupModal .buc-popup-content {
                justify-content: flex-start;
                padding: 1.35rem 1.4rem 1.5rem;
            }

            #popupModal .buc-popup-eyebrow {
                margin-bottom: 0.75rem;
            }

            #popupModal .buc-popup-title {
                font-size: clamp(1.45rem, 7vw, 1.9rem);
            }

            #popupModal .buc-popup-rule {
                margin: 0.9rem 0;
            }

            #popupModal .buc-popup-dismiss {
                margin-top: 1.15rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #popupModal .buc-popup-close,
            #popupModal .buc-popup-dismiss {
                transition: none;
            }
        }
    </style>

    <div class="modal fade buc-welcome-modal" id="popupModal" tabindex="-1" aria-labelledby="popupModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered buc-popup-dialog">
            <div class="modal-content buc-popup-card">
                <button type="button" class="buc-popup-close" data-bs-dismiss="modal" aria-label="Cerrar anuncio">
                    <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>

                <div class="buc-popup-layout">
                    <div class="buc-popup-visual">
                        <img
                            src="{{ asset('storage/' . $modal->imagen) }}"
                            class="buc-popup-image"
                            alt="{{ $modal->titulo }}"
                            fetchpriority="high"
                        >
                    </div>

                    <div class="buc-popup-content">
                        <span class="buc-popup-eyebrow">Información destacada</span>
                        <h2 id="popupModalTitle" class="buc-popup-title">{{ $modal->titulo }}</h2>
                        <span class="buc-popup-rule" aria-hidden="true"></span>
                        @if($modal->texto)
                            <p id="popupModalDescription" class="buc-popup-description">{{ $modal->texto }}</p>
                        @endif
                        <button type="button" class="buc-popup-dismiss" data-bs-dismiss="modal">
                            <span>Entendido</span>
                            <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                        </button>
                    </div>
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