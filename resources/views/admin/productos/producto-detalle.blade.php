@extends('layouts.plantilla')

@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($producto->descripcion), 155))

@section('titulo', $producto->titulo . ' | Productos Bucarelia')

@section('ContainerGlobal')
@php
    $imagenes = [];
    foreach ([$producto->imagen1, $producto->imagen2, $producto->imagen3] as $imagen) {
        if (!$imagen) {
            continue;
        }
        $rutaRel = 'storage/productos/' . basename($imagen);
        if (is_file(public_path($rutaRel))) {
            $imagenes[] = asset($rutaRel);
        }
    }
@endphp

<style>
    .pdet-page {
        background: #f4f8f5;
        padding-block: clamp(5.8rem, 8vw, 7rem) clamp(3rem, 5vw, 4.5rem);
        padding-inline: clamp(1rem, 3vw, 2rem);
    }

    :where(.pdet-page) span {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    :where(.pdet-page) a {
        font-family: inherit;
    }

    .pdet-wrap {
        max-inline-size: 1140px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .pdet-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.84rem;
        color: #546d59;
    }

    .pdet-breadcrumb a {
        color: #136e28;
        font-weight: 600;
        text-decoration: none;
    }

    .pdet-breadcrumb a:hover {
        text-decoration: underline;
    }

    .pdet-card {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: clamp(1.35rem, 3vw, 2.25rem);
        padding: clamp(1.15rem, 2.8vw, 2rem);
        border-radius: 1.4rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 22px 44px -26px rgba(8, 36, 14, 0.28);
    }

    @media (min-width: 860px) {
        .pdet-card {
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
            align-items: start;
        }
    }

    .pdet-gallery {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .pdet-stage {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 3;
        border-radius: 1rem;
        overflow: hidden;
        background: #eaf3ec;
        border: 1px solid rgba(16, 62, 24, 0.08);
    }

    .pdet-stage > .carousel {
        position: absolute;
        inset: 0;
        width: 100% !important;
        height: 100% !important;
    }

    .pdet-stage .carousel-inner,
    .pdet-stage .carousel-item {
        position: relative;
        width: 100% !important;
        height: 100% !important;
        max-height: none !important;
    }

    .pdet-stage img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .pdet-stage .carousel-control-prev,
    .pdet-stage .carousel-control-next {
        top: 0;
        bottom: 0;
        inline-size: 40px;
        block-size: 40px;
        margin: auto 0.6rem;
        border-radius: 999px;
        background: rgba(10, 38, 15, 0.68);
    }

    .pdet-stage .carousel-control-prev-icon,
    .pdet-stage .carousel-control-next-icon {
        inline-size: 18px;
        block-size: 18px;
        padding: 0;
        background-color: transparent;
        border-radius: 0;
    }

    .pdet-thumbs {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.65rem;
    }

    .pdet-thumb {
        appearance: none;
        padding: 0;
        border: 2px solid transparent;
        border-radius: 0.75rem;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        background: #eaf3ec;
        cursor: pointer;
        opacity: 0.72;
        transition: opacity 140ms ease, border-color 140ms ease, transform 140ms ease;
    }

    .pdet-thumb.is-active,
    .pdet-thumb:hover {
        opacity: 1;
        border-color: #15803d;
        transform: translateY(-1px);
    }

    .pdet-thumb img {
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        display: block;
    }

    .pdet-info {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        text-align: left;
    }

    .pdet-tag {
        align-self: flex-start;
        display: inline-flex;
        align-items: center;
        gap: 0.42rem;
        padding: 0.25rem 0.72rem;
        border-radius: 999px;
        background: #dcfce7;
        color: #146326;
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .pdet-title {
        margin: 0;
        font-family: 'Poppins', system-ui, -apple-system, sans-serif;
        font-size: clamp(1.65rem, 1.25rem + 1.2vw, 2.25rem);
        font-weight: 800;
        color: #0e3817;
        line-height: 1.18;
        text-wrap: balance;
    }

    .pdet-desc-box {
        padding: 1.15rem 1.25rem;
        border-radius: 1rem;
        background: #f8fbf9;
        border: 1px solid rgba(16, 62, 24, 0.09);
    }

    .pdet-desc-text {
        margin: 0;
        font-size: 0.98rem;
        line-height: 1.72;
        color: #263f2b;
        white-space: pre-line;
        overflow-wrap: anywhere;
    }

    .pdet-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 0.25rem;
    }

    .pdet-btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        min-block-size: 44px;
        padding: 0.6rem 1.2rem;
        border-radius: 999px;
        background: #147a2d;
        color: #ffffff;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 140ms ease, transform 140ms ease;
    }

    .pdet-btn-back:hover {
        background: #0e5c21;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .pdet-btn-home {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        min-block-size: 44px;
        padding: 0.6rem 1.2rem;
        border-radius: 999px;
        background: #eef6f0;
        border: 1px solid rgba(20, 122, 45, 0.22);
        color: #135e25;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
    }

    .pdet-btn-home:hover {
        background: #dff0e4;
        color: #0e4a1c;
    }
</style>

<section class="pdet-page" aria-labelledby="pdet-heading">
    <div class="pdet-wrap">
        <nav class="pdet-breadcrumb" aria-label="Ruta de navegación">
            <a href="{{ route('ini') }}">Inicio</a>
            <span aria-hidden="true">/</span>
            <a href="{{ route('productos.productoslist') }}">Productos</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $producto->titulo }}</span>
        </nav>

        <article class="pdet-card">
            <div class="pdet-gallery">
                <div class="pdet-stage">
                    <div id="carouselDetalleProducto" class="carousel slide" data-bs-ride="false">
                        <div class="carousel-inner">
                            @forelse($imagenes as $key => $imgUrl)
                                <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                    <img src="{{ $imgUrl }}" alt="{{ $producto->titulo }} - fotografía {{ $key + 1 }}">
                                </div>
                            @empty
                                <div class="d-flex align-items-center justify-content-center h-100 text-muted">Sin imágenes disponibles</div>
                            @endforelse
                        </div>

                        @if(count($imagenes) > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselDetalleProducto" data-bs-slide="prev" aria-label="Imagen anterior">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselDetalleProducto" data-bs-slide="next" aria-label="Imagen siguiente">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            </button>
                        @endif
                    </div>
                </div>

                @if(count($imagenes) > 1)
                    <div class="pdet-thumbs" role="group" aria-label="Miniaturas de {{ $producto->titulo }}">
                        @foreach($imagenes as $key => $imgUrl)
                            <button
                                type="button"
                                class="pdet-thumb {{ $key === 0 ? 'is-active' : '' }}"
                                data-bs-target="#carouselDetalleProducto"
                                data-bs-slide-to="{{ $key }}"
                                aria-label="Mostrar fotografía {{ $key + 1 }}"
                            >
                                <img src="{{ $imgUrl }}" alt="Miniatura {{ $key + 1 }}">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="pdet-info">
                <span class="pdet-tag">Palma de Aceite · Bucarelia</span>
                <h1 id="pdet-heading" class="pdet-title">{{ $producto->titulo }}</h1>

                <div class="pdet-desc-box">
                    <p class="pdet-desc-text">{{ $producto->descripcion }}</p>
                </div>

                <div class="pdet-actions">
                    <a href="{{ route('productos.productoslist') }}" class="pdet-btn-back">
                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12" />
                            <polyline points="12 19 5 12 12 5" />
                        </svg>
                        <span>Ver catálogo completo</span>
                    </a>
                    <a href="{{ route('ini') }}#productos-inicio" class="pdet-btn-home">Volver al inicio</a>
                </div>
            </div>
        </article>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const carousel = document.getElementById('carouselDetalleProducto');
        const thumbs = Array.from(document.querySelectorAll('.pdet-thumb'));
        if (!carousel || !thumbs.length) return;

        carousel.addEventListener('slid.bs.carousel', (e) => {
            thumbs.forEach((btn, idx) => {
                btn.classList.toggle('is-active', idx === e.to);
            });
        });
    });
</script>
@endsection
