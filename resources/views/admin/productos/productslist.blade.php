@extends('layouts.plantilla')

@section('meta_description', 'Catálogo de productos de palma de aceite de Palmas Oleaginosas Bucarelia S.A.S.')

@section('titulo', 'Productos | Bucarelia')

@section('ContainerGlobal')
<style>
    .plist-page {
        background: #f4f8f5;
        padding-block: clamp(5.8rem, 8vw, 7rem) clamp(3rem, 5vw, 4.5rem);
        padding-inline: clamp(1rem, 3vw, 2rem);
    }

    :where(.plist-page) span {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    :where(.plist-page) a {
        font-family: inherit;
    }

    .plist-wrap {
        max-inline-size: 1220px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.75rem;
    }

    .plist-hero {
        padding: clamp(1.5rem, 3vw, 2.25rem);
        border-radius: 1.35rem;
        background:
            radial-gradient(520px 220px at 90% 10%, rgba(234, 179, 8, 0.16), transparent 70%),
            linear-gradient(135deg, #0a3113 0%, #145320 65%, #0d3b17 100%);
        color: #ffffff;
        box-shadow: 0 20px 40px -24px rgba(7, 30, 12, 0.55);
    }

    .plist-hero__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.24rem 0.72rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #dcfce7;
        margin-bottom: 0.65rem;
    }

    .plist-hero__title {
        margin: 0;
        font-family: 'Poppins', system-ui, -apple-system, sans-serif;
        font-size: clamp(1.75rem, 1.3rem + 1.4vw, 2.45rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .plist-hero__sub {
        margin: 0.4rem 0 0;
        color: rgba(226, 246, 230, 0.88);
        font-size: 0.96rem;
        max-inline-size: 62ch;
    }

    .plist-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(340px, 100%), 1fr));
        gap: 1.35rem;
    }

    .plist-card {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        min-inline-size: 0;
        padding: 1rem;
        border-radius: 1.2rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.10);
        box-shadow: 0 14px 32px -22px rgba(8, 36, 14, 0.24);
        transition: transform 180ms ease, box-shadow 180ms ease;
        text-align: left;
    }

    .plist-card:has(a.card-link:hover) {
        transform: translateY(-3px);
        box-shadow: 0 22px 40px -20px rgba(8, 36, 14, 0.34);
    }

    .plist-card__media {
        width: 100%;
        aspect-ratio: 4 / 3;
        flex-shrink: 0;
        border-radius: 0.92rem;
        overflow: hidden;
        background: #eaf3ec;
        position: relative;
    }

    .plist-card__media > .carousel {
        position: absolute;
        inset: 0;
        width: 100% !important;
        height: 100% !important;
    }

    .plist-card__media .carousel-inner,
    .plist-card__media .carousel-item {
        position: relative;
        width: 100% !important;
        height: 100% !important;
        max-height: none !important;
    }

    .plist-card__img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .plist-card .carousel-control-prev,
    .plist-card .carousel-control-next {
        z-index: 2;
        top: 0;
        bottom: 0;
        inline-size: 34px;
        block-size: 34px;
        margin: auto 0.45rem;
        border-radius: 999px;
        background: rgba(10, 38, 15, 0.62);
    }

    .plist-card .carousel-control-prev-icon,
    .plist-card .carousel-control-next-icon {
        inline-size: 15px;
        block-size: 15px;
        padding: 0;
        background-color: transparent;
        border-radius: 0;
    }

    .plist-card__title {
        margin: 0;
        font-family: 'Poppins', system-ui, -apple-system, sans-serif;
        font-size: 1.18rem;
        font-weight: 700;
        color: #0e3817;
        line-height: 1.3;
    }

    .plist-card__desc {
        margin: 0;
        font-size: 0.92rem;
        line-height: 1.62;
        color: #415946;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 4;
        line-clamp: 4;
        overflow: hidden;
        overflow-wrap: anywhere;
    }

    .plist-card__foot {
        margin-top: auto;
        padding-top: 0.72rem;
        border-top: 1px solid rgba(16, 62, 24, 0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .plist-card__cta {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.88rem;
        font-weight: 700;
        color: #136e28;
        text-decoration: none;
    }

    .plist-card__cta::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 1.2rem;
    }
</style>

<section class="plist-page" aria-labelledby="plist-title">
    <div class="plist-wrap">
        <header class="plist-hero">
            <div class="plist-hero__eyebrow">Portafolio Palma de Aceite</div>
            <h1 id="plist-title" class="plist-hero__title">Nuestros Productos</h1>
            <p class="plist-hero__sub">Conoce cada derivado agroindustrial de Palmas Oleaginosas Bucarelia S.A.S., su proceso y sus aplicaciones.</p>
        </header>

        <div class="plist-grid">
            @forelse($productos as $producto)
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
                <article class="plist-card">
                    <div class="plist-card__media media">
                        <div id="carouselListProd{{ $producto->id }}" class="carousel slide" data-bs-ride="false">
                            <div class="carousel-inner">
                                @foreach($imagenes as $key => $imgUrl)
                                    <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                        <img src="{{ $imgUrl }}" class="plist-card__img" alt="{{ $producto->titulo }} - fotografía {{ $key + 1 }}" loading="lazy">
                                    </div>
                                @endforeach
                            </div>

                            @if(count($imagenes) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselListProd{{ $producto->id }}" data-bs-slide="prev" aria-label="Imagen anterior">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselListProd{{ $producto->id }}" data-bs-slide="next" aria-label="Imagen siguiente">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <h2 class="plist-card__title">{{ $producto->titulo }}</h2>

                    <p class="plist-card__desc">{{ $producto->descripcion }}</p>

                    <div class="plist-card__foot">
                        <a href="{{ route('producto.detalle', $producto->id) }}" class="plist-card__cta card-link">
                            <span>Ver ficha completa</span>
                            <span class="visually-hidden"> de {{ $producto->titulo }}</span>
                            <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="5" y1="12" x2="19" y2="12" />
                                <polyline points="12 5 19 12 12 19" />
                            </svg>
                        </a>
                    </div>
                </article>
            @empty
                <div class="bg-white rounded-4 p-5 text-center text-muted">No hay productos registrados por el momento.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
