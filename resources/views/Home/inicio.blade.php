@extends('layouts.plantilla')

@section('meta_description', 'Palmas de aceite, como las que se pueden extraer de los suelos de Bucarelia, te dan la sensación de maravilla al probar su sabor.')

@section('titulo', 'Bucarelia-inicio')

@section('ContainerGlobal')
<style>
    /* Carrusel hero principal */
    #carouselExample.buc-hero-carousel {
        --buc-hero-height: clamp(320px, 56.25vw, min(740px, 84dvh));
        position: relative;
        inline-size: 100%;
        max-inline-size: 100%;
        block-size: var(--buc-hero-height);
        min-block-size: 300px;
        overflow: hidden;
        background: radial-gradient(ellipse at 50% 45%, #163d21 0%, #0b2212 60%, #061209 100%);
        isolation: isolate;
    }

    #carouselExample.buc-hero-carousel .carousel-inner,
    #carouselExample.buc-hero-carousel .carousel-item {
        inline-size: 100%;
        max-inline-size: 100%;
        block-size: var(--buc-hero-height);
        max-block-size: none;
        overflow: hidden;
    }

    #carouselExample.buc-hero-carousel .carousel-item {
        position: relative;
        background: transparent;
    }

    #carouselExample.buc-hero-carousel .buc-hero-slide {
        position: relative;
        inline-size: 100%;
        block-size: 100%;
        display: grid;
        place-items: center;
        background: radial-gradient(ellipse at 50% 45%, #163d21 0%, #0b2212 60%, #061209 100%);
    }

    #carouselExample.buc-hero-carousel .buc-hero-ambient {
        position: absolute;
        inset: 0;
        z-index: 0;
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        filter: blur(26px) saturate(1.15) brightness(0.46);
        transform: scale(1.12);
        pointer-events: none;
    }

    #carouselExample.buc-hero-carousel :is(img, video).buc-hero-media {
        position: relative;
        z-index: 1;
        display: block;
        inline-size: 100%;
        max-inline-size: 100%;
        block-size: 100%;
        max-block-size: 100%;
        object-fit: contain;
        object-position: center;
    }

    #carouselExample.buc-hero-carousel :is(img, video).buc-hero-media.is-edge-cover {
        object-fit: cover;
    }

    #carouselExample.buc-hero-carousel .buc-hero-slide::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 2;
        pointer-events: none;
        background: linear-gradient(
            180deg,
            rgba(6, 18, 9, 0.38) 0%,
            rgba(6, 18, 9, 0.04) 24%,
            rgba(6, 18, 9, 0.04) 74%,
            rgba(6, 18, 9, 0.44) 100%
        );
    }

    #carouselExample.buc-hero-carousel .buc-hero-overlay {
        position: absolute;
        inset: 0;
        z-index: 3;
        display: grid;
        place-items: center;
        padding-block: clamp(4.6rem, 9dvh, 6rem) clamp(3.2rem, 6dvh, 4.25rem);
        padding-inline: clamp(3.6rem, 7vw, 5.5rem);
        pointer-events: none;
    }

    #carouselExample.buc-hero-carousel .buc-hero-caption {
        display: grid;
        gap: 0.6rem;
        inline-size: min(680px, 100%);
        margin: 0;
        padding: clamp(1rem, 2.5vw, 1.85rem) clamp(1.25rem, 3.5vw, 2.5rem);
        border-radius: 1.5rem;
        border: 1px solid rgba(255, 255, 255, 0.22);
        background: rgba(11, 34, 17, 0.52);
        backdrop-filter: blur(12px) saturate(135%);
        -webkit-backdrop-filter: blur(12px) saturate(135%);
        box-shadow: 0 24px 48px -20px rgba(0, 0, 0, 0.45);
        text-align: center;
        pointer-events: auto;
    }

    #carouselExample.buc-hero-carousel .titulocarusel {
        margin: 0;
        font-family: Tahoma, Geneva, Verdana, sans-serif;
        font-weight: 700;
        font-size: clamp(1.3rem, 0.9rem + 2.1vw, 2.85rem);
        line-height: 1.18;
        letter-spacing: -0.015em;
        color: #ffffff;
        text-shadow: 0 2px 14px rgba(0, 0, 0, 0.45);
        text-wrap: balance;
    }

    #carouselExample.buc-hero-carousel .textocarusel {
        margin: 0;
        font-family: "Times New Roman", Times, Georgia, serif;
        font-weight: 700;
        font-size: clamp(0.95rem, 0.82rem + 0.9vw, 1.55rem);
        line-height: 1.38;
        color: #f3f7cb;
        text-shadow: 0 1px 10px rgba(0, 0, 0, 0.4);
        text-wrap: pretty;
    }

    #carouselExample.buc-hero-carousel .buc-hero-arrow {
        position: absolute;
        inset-block-start: 50%;
        inset-block-end: auto;
        transform: translateY(-50%);
        z-index: 4;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 46px;
        block-size: 46px;
        padding: 0;
        border: 1px solid rgba(255, 255, 255, 0.26);
        border-radius: 999px;
        background: rgba(11, 34, 17, 0.56);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        color: #ffffff;
        opacity: 0.92;
        touch-action: manipulation;
        transition: background-color 160ms ease, transform 160ms ease, opacity 160ms ease;
    }

    #carouselExample.buc-hero-carousel .carousel-control-prev.buc-hero-arrow {
        inset-inline-start: clamp(0.65rem, 2vw, 1.4rem);
        inset-inline-end: auto;
    }

    #carouselExample.buc-hero-carousel .carousel-control-next.buc-hero-arrow {
        inset-inline-end: clamp(0.65rem, 2vw, 1.4rem);
        inset-inline-start: auto;
    }

    #carouselExample.buc-hero-carousel .buc-hero-arrow:hover {
        opacity: 1;
        background: rgba(23, 97, 44, 0.85);
    }

    #carouselExample.buc-hero-carousel .buc-hero-arrow:focus-visible,
    #carouselExample.buc-hero-carousel .carousel-indicators button:focus-visible {
        outline: 3px solid #eab308;
        outline-offset: 2px;
        opacity: 1;
    }

    #carouselExample.buc-hero-carousel .buc-hero-arrow svg {
        inline-size: 20px;
        block-size: 20px;
        display: block;
    }

    #carouselExample.buc-hero-carousel .carousel-indicators {
        z-index: 4;
        margin: 0;
        inset-block-end: clamp(0.65rem, 2vh, 1.15rem);
        inset-inline: 50% auto;
        transform: translateX(-50%);
        inline-size: fit-content;
        gap: 0.25rem;
        padding: 0.25rem 0.5rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        background: rgba(11, 34, 17, 0.48);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        align-items: center;
    }

    #carouselExample.buc-hero-carousel .carousel-indicators button {
        box-sizing: border-box;
        inline-size: 22px;
        block-size: 24px;
        padding: 8px 5px;
        margin: 0;
        border: 0;
        border-radius: 999px;
        background-color: rgba(255, 255, 255, 0.48);
        background-clip: content-box;
        opacity: 1;
        touch-action: manipulation;
        transition: inline-size 180ms ease, background-color 180ms ease;
    }

    #carouselExample.buc-hero-carousel .carousel-indicators button.active {
        inline-size: 38px;
        background-color: #ffffff;
    }

    @media (max-width: 640px) {
        #carouselExample.buc-hero-carousel {
            --buc-hero-height: clamp(290px, 66vw, 430px);
        }

        #carouselExample.buc-hero-carousel .buc-hero-overlay {
            padding-block: 4.5rem 3rem;
            padding-inline: 3.1rem;
        }

        #carouselExample.buc-hero-carousel .buc-hero-arrow {
            inline-size: 38px;
            block-size: 38px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #carouselExample.buc-hero-carousel .buc-hero-arrow,
        #carouselExample.buc-hero-carousel .carousel-indicators button {
            transition: none;
        }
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
    /* Tablet (768px en adelante) */
    @media (max-width: 768px) {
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
        .conten_parrafo {
            font-size: 1.3rem;
        }

        .card1 {
            width: 30%;
        }
    }

    /* Pantallas grandes (1200px en adelante) */
    @media (min-width: 1200px) {
        .contenedor {
            max-width: 1200px;
            margin: 0 auto;
        }

        .inner-header h1 {
            font-size: 3rem;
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
@if ($slides->isNotEmpty())
    @php
        $slidesCount = $slides->count();
        $heroHeadingRendered = false;
    @endphp
    <section
        id="carouselExample"
        class="carousel slide buc-hero-carousel"
        data-bs-ride="carousel"
        data-bs-interval="7500"
        data-bs-pause="hover"
        aria-roledescription="carousel"
        aria-label="Galería principal de Palmas Bucarelia"
    >
        @if ($slidesCount > 1)
            <div class="carousel-indicators">
                @foreach ($slides as $key => $slide)
                    <button
                        type="button"
                        data-bs-target="#carouselExample"
                        data-bs-slide-to="{{ $key }}"
                        class="{{ $key === 0 ? 'active' : '' }}"
                        aria-current="{{ $key === 0 ? 'true' : 'false' }}"
                        aria-label="Ir a diapositiva {{ $key + 1 }} de {{ $slidesCount }}"
                    ></button>
                @endforeach
            </div>
        @endif

        <div class="carousel-inner">
            @foreach ($slides as $key => $slide)
                @php
                    $slideTitulo = trim((string) ($slide['titulo'] ?? ''));
                    $slideTexto = trim((string) ($slide['texto'] ?? ''));
                    $tieneTituloVisible = preg_match('/[^\p{Z}\s\p{Cf}\x{3164}]/u', $slideTitulo) === 1;
                    $tieneTextoVisible = preg_match('/[^\p{Z}\s\p{Cf}\x{3164}]/u', $slideTexto) === 1;
                @endphp
                <div
                    class="carousel-item {{ $key === 0 ? 'active' : '' }}"
                    role="group"
                    aria-roledescription="slide"
                    aria-label="Diapositiva {{ $key + 1 }} de {{ $slidesCount }}"
                >
                    <div class="buc-hero-slide">
                        @if ($slide['tipo'] == 'imagen')
                            <img
                                src="{{ $slide['archivo'] }}"
                                class="buc-hero-ambient"
                                alt=""
                                aria-hidden="true"
                                loading="{{ $key === 0 ? 'eager' : 'lazy' }}"
                                decoding="async"
                            >
                            <img
                                src="{{ $slide['archivo'] }}"
                                class="buc-hero-media"
                                alt="{{ $tieneTituloVisible ? $slideTitulo : 'Imagen destacada Bucarelia' }}"
                                loading="{{ $key === 0 ? 'eager' : 'lazy' }}"
                                fetchpriority="{{ $key === 0 ? 'high' : 'low' }}"
                                decoding="async"
                            >
                        @elseif ($slide['tipo'] == 'video')
                            <video
                                class="buc-hero-media"
                                @if ($key === 0) autoplay @endif
                                loop
                                muted
                                playsinline
                                preload="{{ $key === 0 ? 'auto' : 'metadata' }}"
                            >
                                <source src="{{ $slide['archivo'] }}" type="video/mp4">
                            </video>
                        @endif

                        @if ($tieneTituloVisible || $tieneTextoVisible)
                            <div class="buc-hero-overlay">
                                <div class="buc-hero-caption">
                                    @if ($tieneTituloVisible)
                                        @if (!$heroHeadingRendered)
                                            @php $heroHeadingRendered = true; @endphp
                                            <h1 class="titulocarusel">{{ $slideTitulo }}</h1>
                                        @else
                                            <h2 class="titulocarusel">{{ $slideTitulo }}</h2>
                                        @endif
                                    @endif
                                    @if ($tieneTextoVisible)
                                        <p class="textocarusel">{{ $slideTexto }}</p>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if ($slidesCount > 1)
            <button
                class="carousel-control-prev buc-hero-arrow"
                type="button"
                data-bs-target="#carouselExample"
                data-bs-slide="prev"
                aria-label="Diapositiva anterior"
            >
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
            </button>
            <button
                class="carousel-control-next buc-hero-arrow"
                type="button"
                data-bs-target="#carouselExample"
                data-bs-slide="next"
                aria-label="Siguiente diapositiva"
            >
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </button>
        @endif

        <p id="buc-hero-status" class="visually-hidden" role="status" aria-live="polite"></p>
    </section>

    <script>
        (function () {
            const heroCarousel = document.getElementById('carouselExample');
            if (!heroCarousel) return;

            const statusRegion = document.getElementById('buc-hero-status');
            const items = heroCarousel.querySelectorAll('.carousel-item');
            const indicatorButtons = heroCarousel.querySelectorAll('.carousel-indicators button');

            function updateMediaFit(mediaEl) {
                const width = heroCarousel.clientWidth;
                const height = heroCarousel.clientHeight;
                if (!width || !height) return;

                const stageRatio = width / height;
                const mediaWidth = mediaEl.tagName === 'VIDEO' ? mediaEl.videoWidth : mediaEl.naturalWidth;
                const mediaHeight = mediaEl.tagName === 'VIDEO' ? mediaEl.videoHeight : mediaEl.naturalHeight;

                if (!mediaWidth || !mediaHeight) return;

                const mediaRatio = mediaWidth / mediaHeight;
                const ratioMatch = mediaRatio / stageRatio;

                // Solo usa cover cuando el formato coincide casi por completo; en cualquier otro caso preserva el encuadre íntegro.
                if (ratioMatch >= 0.88 && ratioMatch <= 1.16) {
                    mediaEl.classList.add('is-edge-cover');
                } else {
                    mediaEl.classList.remove('is-edge-cover');
                }
            }

            function syncAllMediaFit() {
                heroCarousel.querySelectorAll('.buc-hero-media').forEach(updateMediaFit);
            }

            heroCarousel.querySelectorAll('.buc-hero-media').forEach((mediaEl) => {
                if (mediaEl.tagName === 'VIDEO') {
                    if (mediaEl.readyState >= 1) updateMediaFit(mediaEl);
                    mediaEl.addEventListener('loadedmetadata', () => updateMediaFit(mediaEl));
                } else {
                    if (mediaEl.complete) updateMediaFit(mediaEl);
                    mediaEl.addEventListener('load', () => updateMediaFit(mediaEl));
                }
            });

            if ('ResizeObserver' in window) {
                const ro = new ResizeObserver(syncAllMediaFit);
                ro.observe(heroCarousel);
            } else {
                window.addEventListener('resize', syncAllMediaFit);
            }

            function syncSlideVideos(activeIndex) {
                items.forEach((item, index) => {
                    const video = item.querySelector('video.buc-hero-media');
                    if (!video) return;
                    if (index === activeIndex) {
                        const playPromise = video.play();
                        if (playPromise && typeof playPromise.catch === 'function') {
                            playPromise.catch(() => {});
                        }
                    } else {
                        video.pause();
                    }
                });
            }

            heroCarousel.addEventListener('slid.bs.carousel', (event) => {
                const activeIndex = typeof event.to === 'number' ? event.to : 0;

                indicatorButtons.forEach((btn, index) => {
                    btn.setAttribute('aria-current', index === activeIndex ? 'true' : 'false');
                });

                syncSlideVideos(activeIndex);

                if (statusRegion) {
                    statusRegion.textContent = `Diapositiva ${activeIndex + 1} de ${items.length}`;
                }
            });

            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                heroCarousel.setAttribute('data-bs-ride', 'false');
            }
        })();
    </script>
@endif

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

    .buc-products-all-link,
    .buc-products-all-link > span {
        color: #ffffff !important;
        font-size: inherit;
    }

    .buc-products-all-link:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .buc-products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 215px), 1fr));
        gap: clamp(0.9rem, 1.8vw, 1.25rem);
        align-items: stretch;
    }

    .buc-products-grid:has(> :only-child) {
        inline-size: min(400px, 100%);
        margin-inline: auto;
    }

    .buc-products-grid:has(> :nth-child(2):last-child) {
        inline-size: min(760px, 100%);
        margin-inline: auto;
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

<style>
    .buc-news-sec {
        padding-block: clamp(3rem, 6vw, 4.75rem);
        padding-inline: clamp(1rem, 4vw, 2rem);
        background: linear-gradient(180deg, #ffffff 0%, #f5fbf6 100%);
    }

    .buc-news-sec *,
    .buc-news-sec *::before,
    .buc-news-sec *::after {
        box-sizing: border-box;
    }

    .buc-news-sec :is(span, a) {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .buc-news-wrap {
        inline-size: min(1220px, 100%);
        margin-inline: auto;
        display: grid;
        gap: clamp(1.4rem, 3vw, 2.25rem);
    }

    .buc-news-head {
        display: grid;
        justify-items: center;
        text-align: center;
        gap: 0.55rem;
    }

    .buc-news-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.3rem 0.85rem;
        border-radius: 999px;
        border: 1px solid rgba(20, 108, 42, 0.16);
        background: #edf7ef;
        color: #146c2a;
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .buc-news-eyebrow::before {
        content: "";
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
    }

    .buc-news-title {
        margin: 0;
        font-family: Tahoma, 'Poppins', system-ui, sans-serif;
        font-size: clamp(1.85rem, 1.35rem + 1.5vw, 2.65rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.14;
        color: #0f5f22;
        text-wrap: balance;
    }

    .buc-news-showcase {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.18fr);
        gap: clamp(1.5rem, 4vw, 3rem);
        align-items: center;
        padding: clamp(1.25rem, 3.5vw, 2.5rem);
        border: 1px solid rgba(16, 62, 24, 0.12);
        border-radius: 1.5rem;
        background: #ffffff;
        box-shadow: 0 24px 56px -34px rgba(10, 42, 16, 0.26);
    }

    .buc-news-copy {
        display: grid;
        gap: 1rem;
        justify-items: start;
        text-align: start;
        min-inline-size: 0;
    }

    .buc-news-copy__heading {
        margin: 0;
        font-family: 'Poppins', Arial, system-ui, sans-serif;
        font-size: clamp(1.3rem, 1.05rem + 0.8vw, 1.75rem);
        font-weight: 700;
        line-height: 1.24;
        color: #146c2a;
        text-wrap: balance;
    }

    .buc-news-copy__text {
        margin: 0;
        max-inline-size: 52ch;
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: clamp(0.95rem, 0.9rem + 0.2vw, 1.05rem);
        line-height: 1.7;
        color: #354b3a;
        text-wrap: pretty;
    }

    .buc-news-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        min-block-size: 46px;
        margin-top: 0.35rem;
        padding: 0.68rem 1.4rem;
        border-radius: 0.85rem;
        background: #146c2a;
        color: #ffffff !important;
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.94rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 14px 26px -16px rgba(14, 74, 31, 0.72);
        transition: background-color 160ms ease, transform 160ms ease;
    }

    .buc-news-cta > span {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
        font-size: 0.94rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .buc-news-cta:hover {
        background: #0e4f1e;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
        transform: translateY(-1px);
    }

    .buc-news-cta:focus-visible {
        outline: 3px solid #eab308;
        outline-offset: 2px;
        color: #ffffff !important;
    }

    .buc-news-cta:hover > span,
    .buc-news-cta:focus-visible > span {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
    }

    .buc-news-cta svg {
        inline-size: 17px;
        block-size: 17px;
        color: #ffffff;
        transition: transform 160ms ease;
    }

    .buc-news-cta:hover svg {
        transform: translateX(3px);
    }

    .buc-news-visual {
        min-inline-size: 0;
        padding: clamp(0.7rem, 1.8vw, 1.1rem);
        border: 1px solid rgba(20, 108, 42, 0.1);
        border-radius: 1.15rem;
        background: linear-gradient(145deg, #f8fcf9 0%, #eef6ef 100%);
    }

    .buc-news-visual img {
        display: block;
        inline-size: 100%;
        block-size: auto;
        max-block-size: 410px;
        margin: 0 auto;
        border-radius: 0.85rem;
        object-fit: contain;
    }

    .buc-news-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: clamp(0.9rem, 2.2vw, 1.4rem);
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .buc-news-stats > li {
        display: flex;
        min-inline-size: 0;
    }

    .buc-stat-card {
        display: flex;
        inline-size: 100%;
        align-items: center;
        gap: 1rem;
        min-inline-size: 0;
        padding: clamp(1rem, 2.5vw, 1.35rem);
        border: 1px solid rgba(20, 108, 42, 0.14);
        border-radius: 1.15rem;
        background: linear-gradient(155deg, #ffffff 0%, #f8fbf6 55%, #f7f8e6 100%);
        box-shadow: 0 16px 34px -26px rgba(10, 42, 16, 0.25);
    }

    .buc-stat-card__icon {
        display: grid;
        inline-size: 50px;
        block-size: 50px;
        flex: 0 0 50px;
        place-items: center;
        border-radius: 0.9rem;
        border: 1px solid rgba(20, 108, 42, 0.16);
        background: #edf7ef;
        color: #146c2a;
    }

    .buc-stat-card__icon svg {
        inline-size: 24px;
        block-size: 24px;
    }

    .buc-stat-card__body {
        display: grid;
        gap: 0.15rem;
        min-inline-size: 0;
    }

    .buc-stat-card__value {
        margin: 0;
        font-family: 'Poppins', Tahoma, system-ui, sans-serif;
        font-size: clamp(1.75rem, 1.4rem + 1vw, 2.3rem);
        font-weight: 800;
        line-height: 1.1;
        color: #0e4a1f;
        font-variant-numeric: tabular-nums;
    }

    .buc-stat-card__label {
        margin: 0;
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.9rem;
        font-weight: 600;
        line-height: 1.3;
        color: #465d4b;
    }

    @media (max-width: 900px) {
        .buc-news-showcase {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 720px) {
        .buc-news-stats {
            grid-template-columns: 1fr;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .buc-news-cta,
        .buc-news-cta svg {
            transition: none;
        }

        .buc-news-cta:hover,
        .buc-news-cta:hover svg {
            transform: none;
        }
    }
</style>

<section class="buc-news-sec" aria-labelledby="buc-news-title">
    <div class="buc-news-wrap">
        <header class="buc-news-head">
            <span class="buc-news-eyebrow">Actualidad Bucarelia</span>
            <h2 id="buc-news-title" class="buc-news-title">Noticias Bucarelia</h2>
        </header>

        <div class="buc-news-showcase">
            <div class="buc-news-copy">
                <h3 class="buc-news-copy__heading">Últimas noticias</h3>
                <p class="buc-news-copy__text">
                    Descubre las últimas novedades y acontecimientos relevantes en nuestro módulo de noticias.
                    Mantente al día con las historias que nos inspiran, los logros que celebramos y los cambios
                    que impulsan nuestra misión.
                </p>
                <a href="{{ route('noticias') }}" class="buc-news-cta">
                    <span>Ver Noticias</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
            </div>

            <div class="buc-news-visual">
                <img
                    src="{{ asset('storage/img/noticiainicio.jpg') }}"
                    alt="Colaborador de Palmas Bucarelia compartiendo noticias y comunicación institucional"
                    loading="lazy"
                    decoding="async"
                >
            </div>
        </div>

        <ul id="buc-news-stats" class="buc-news-stats" role="list">
            <li>
                <article class="buc-stat-card">
                    <span class="buc-stat-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                    </span>
                    <div class="buc-stat-card__body">
                        <p class="buc-stat-card__value contador" data-final="66">66</p>
                        <h3 class="buc-stat-card__label">Años de Historia</h3>
                    </div>
                </article>
            </li>

            <li>
                <article class="buc-stat-card">
                    <span class="buc-stat-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </span>
                    <div class="buc-stat-card__body">
                        <p class="buc-stat-card__value contador" data-final="450">450</p>
                        <h3 class="buc-stat-card__label">Empleados</h3>
                    </div>
                </article>
            </li>

            <li>
                <article class="buc-stat-card">
                    <span class="buc-stat-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                            <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                        </svg>
                    </span>
                    <div class="buc-stat-card__body">
                        <p class="buc-stat-card__value contador" data-final="6475">6475</p>
                        <h3 class="buc-stat-card__label">Hectáreas en Propiedad</h3>
                    </div>
                </article>
            </li>
        </ul>
    </div>
</section>

<script>
    (function () {
        const statsRoot = document.getElementById('buc-news-stats');
        if (!statsRoot) return;

        const counters = statsRoot.querySelectorAll('.contador[data-final]');
        const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function setFinalValues() {
            counters.forEach((el) => {
                el.textContent = el.getAttribute('data-final') || '0';
            });
        }

        if (prefersReduced || !('IntersectionObserver' in window) || !('requestAnimationFrame' in window)) {
            setFinalValues();
            return;
        }

        let animated = false;

        function animateCounters() {
            if (animated) return;
            animated = true;

            const duration = 1000;
            const start = performance.now();

            function frame(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);

                counters.forEach((el) => {
                    const target = Number(el.getAttribute('data-final')) || 0;
                    el.textContent = String(Math.round(target * eased));
                });

                if (progress < 1) {
                    requestAnimationFrame(frame);
                } else {
                    setFinalValues();
                }
            }

            requestAnimationFrame(frame);
        }

        const observer = new IntersectionObserver((entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                animateCounters();
                observer.disconnect();
            }
        }, { threshold: 0.35 });

        observer.observe(statsRoot);
    })();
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
@endsection