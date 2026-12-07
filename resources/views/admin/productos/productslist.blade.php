@extends('layouts.plantilla')

@section('meta_description', 'Catálogo de productos de palma de aceite de Palmas Oleaginosas Bucarelia S.A.S.')
@section('titulo', 'Bucarelia - Productos')

@section('ContainerGlobal')
@php
    $totalProductos = $productos->count();
@endphp

<style>
    .plist-web {
        background: #f4f8f5;
        color: #122917;
        min-block-size: calc(100dvh - 180px);
    }

    .plist-web,
    .plist-web * {
        box-sizing: border-box;
    }

    /* Neutralizar reglas globales heredadas de public/css/estilos.css */
    :where(.plist-web) :is(span, a) {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .plist-hero {
        position: relative;
        padding: clamp(6.5rem, 8.5vw, 7.6rem) clamp(1rem, 3vw, 2rem) clamp(3.4rem, 5vw, 4.4rem);
        background:
            radial-gradient(640px 260px at 14% 12%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(620px 300px at 88% 88%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 55%, #0c3915 100%);
        color: #ffffff;
        overflow: clip;
    }

    .plist-hero__inner {
        max-inline-size: 1180px;
        margin-inline: auto;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.25rem 2rem;
    }

    .plist-hero__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.48rem;
        padding: 0.3rem 0.82rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.11);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #dcfce7;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 0.7rem;
    }

    .plist-hero__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
        flex-shrink: 0;
    }

    .plist-hero__title {
        margin: 0;
        text-align: start;
        font-size: clamp(1.85rem, 1.35rem + 1.6vw, 2.7rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.12;
        color: #ffffff;
    }

    .plist-hero__sub {
        margin: 0.55rem 0 0;
        font-size: clamp(0.95rem, 0.9rem + 0.18vw, 1.05rem);
        line-height: 1.58;
        color: rgba(226, 248, 231, 0.88);
        max-inline-size: 58ch;
    }

    .plist-hero__stat {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.55rem 1rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #ffffff;
        font-size: 0.86rem;
        font-weight: 600;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .plist-main {
        max-inline-size: 1180px;
        margin-inline: auto;
        padding: 0 clamp(1rem, 3vw, 2rem) clamp(3rem, 5vw, 4.5rem);
        margin-block-start: -1.75rem;
        position: relative;
        z-index: 2;
    }

    .plist-filter-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 0.85rem 1.05rem;
        border-radius: 1.15rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.12);
        box-shadow: 0 18px 36px -22px rgba(8, 36, 14, 0.28);
        margin-bottom: 1.5rem;
    }

    .plist-search-field {
        position: relative;
        flex: 1 1 260px;
        display: flex;
        align-items: center;
    }

    .plist-search-field svg {
        position: absolute;
        inset-inline-start: 0.9rem;
        color: #546e59;
        pointer-events: none;
    }

    .plist-search-input {
        inline-size: 100%;
        min-block-size: 44px;
        padding: 0.5rem 1rem 0.5rem 2.55rem;
        border-radius: 0.8rem;
        border: 1px solid rgba(16, 62, 24, 0.16);
        background: #f8fbf9;
        color: #122917;
        font-size: max(0.9rem, 1em);
        transition: border-color 150ms ease, background-color 150ms ease;
    }

    .plist-search-input:focus {
        background: #ffffff;
        border-color: #15803d;
        outline: 2px solid rgba(21, 128, 61, 0.22);
        outline-offset: 0;
    }

    .plist-count-pill {
        margin-inline-start: auto;
        font-size: 0.82rem;
        font-weight: 600;
        color: #46614c;
        padding: 0.36rem 0.8rem;
        border-radius: 999px;
        background: #eef6f0;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .plist-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 310px), 1fr));
        gap: 1.25rem;
        align-items: stretch;
    }

    .plist-card {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 0.72rem;
        min-inline-size: 0;
        padding: 0.75rem;
        border-radius: 1.15rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 12px 28px -22px rgba(8, 36, 14, 0.35);
        transition: transform 190ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 190ms ease, border-color 190ms ease;
    }

    .plist-card[hidden] {
        display: none;
    }

    .plist-card:has(a.card-link:hover) {
        transform: translateY(-4px);
        border-color: rgba(20, 122, 45, 0.28);
        box-shadow: 0 22px 42px -22px rgba(8, 36, 14, 0.34);
    }

    .plist-card:has(a.card-link:focus-visible) {
        outline: 3px solid #eab308;
        outline-offset: 2px;
    }

    .plist-card a.card-link {
        text-decoration: none;
        color: inherit;
        font-size: inherit;
        font-weight: inherit;
    }

    .plist-card a.card-link:focus-visible {
        outline: none;
    }

    .plist-card a.card-link::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 1.15rem;
    }

    .plist-card button,
    .plist-card a:not(.card-link) {
        position: relative;
        z-index: 2;
    }

    .plist-card__img {
        inline-size: 100%;
        aspect-ratio: 16 / 10;
        object-fit: cover;
        border-radius: 0.88rem;
        display: block;
        background: #e9f4ec;
    }

    .plist-card__media {
        position: relative;
        inline-size: 100%;
        aspect-ratio: 16 / 10;
        flex-shrink: 0;
        border-radius: 0.88rem;
        overflow: hidden;
        background: #e9f4ec;
    }

    .plist-card__carousel {
        position: absolute;
        inset: 0;
        inline-size: 100% !important;
        width: 100% !important;
        block-size: 100% !important;
        height: 100% !important;
    }

    .plist-card__carousel .carousel-inner,
    .plist-card__carousel .carousel-item {
        position: relative;
        inline-size: 100% !important;
        width: 100% !important;
        block-size: 100% !important;
        height: 100% !important;
        max-block-size: none !important;
        max-height: none !important;
    }

    .plist-card__carousel .carousel-item img {
        position: absolute;
        inset: 0;
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        display: block;
    }

    .plist-card__carousel::after {
        content: "";
        position: absolute;
        inset-inline: 0;
        inset-block-end: 0;
        block-size: 38%;
        background: linear-gradient(to top, rgba(8, 28, 12, 0.42), transparent);
        pointer-events: none;
    }

    .plist-card__photo-count {
        position: absolute;
        inset-block-end: 0.55rem;
        inset-inline-end: 0.55rem;
        z-index: 2;
        padding: 0.16rem 0.55rem;
        border-radius: 999px;
        background: rgba(10, 42, 16, 0.76);
        backdrop-filter: blur(6px);
        color: #f0fdf4;
        font-size: 0.72rem;
        font-weight: 600;
        pointer-events: none;
    }

    .plist-card__carousel .carousel-control-prev,
    .plist-card__carousel .carousel-control-next {
        z-index: 2;
        top: 0;
        bottom: 0;
        inline-size: 34px;
        block-size: 34px;
        margin: auto 0.45rem;
        border-radius: 999px;
        background: rgba(10, 38, 15, 0.62);
        opacity: 0.88;
    }

    .plist-card__carousel .carousel-control-prev:hover,
    .plist-card__carousel .carousel-control-next:hover {
        background: rgba(10, 38, 15, 0.9);
        opacity: 1;
    }

    .plist-card__carousel .carousel-control-prev-icon,
    .plist-card__carousel .carousel-control-next-icon {
        inline-size: 15px;
        block-size: 15px;
        padding: 0;
        background-color: transparent;
        border-radius: 0;
    }

    .plist-card__head {
        padding-inline: 0.28rem;
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .plist-card__title {
        margin: 0;
        font-size: 1.08rem;
        font-weight: 700;
        line-height: 1.32;
        color: #0e2a14;
        text-wrap: balance;
    }

    .plist-card__desc {
        margin: 0;
        padding-inline: 0.28rem;
        font-size: 0.89rem;
        line-height: 1.54;
        color: #48614d;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        line-clamp: 3;
        overflow: hidden;
        overflow-wrap: anywhere;
    }

    .plist-card__foot {
        margin-block-start: auto;
        padding: 0.6rem 0.28rem 0.15rem;
        border-top: 1px solid rgba(16, 62, 24, 0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .plist-card__cta {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.84rem;
        font-weight: 700;
        color: #147a2d;
    }

    .plist-card__cta svg {
        transition: transform 150ms ease;
    }

    .plist-card:has(a.card-link:hover) .plist-card__cta {
        color: #0b4a19;
    }

    .plist-card:has(a.card-link:hover) .plist-card__cta svg {
        transform: translateX(3px);
    }

    .plist-card__brand {
        font-size: 0.72rem;
        font-weight: 600;
        color: #55705a;
        background: #eef7f0;
        padding: 0.16rem 0.55rem;
        border-radius: 999px;
    }

    .plist-empty {
        text-align: center;
        padding: 2.75rem 1.25rem;
        border-radius: 1.15rem;
        background: #ffffff;
        border: 1px dashed rgba(16, 62, 24, 0.2);
        color: #4c6451;
    }

    .plist-empty[hidden] {
        display: none;
    }

    .plist-empty__title {
        margin: 0 0 0.35rem;
        font-size: 1.02rem;
        font-weight: 700;
        color: #132d18;
    }

    .plist-empty__text {
        margin: 0;
        font-size: 0.9rem;
    }

    @media (prefers-reduced-motion: reduce) {
        .plist-card,
        .plist-card__cta svg {
            transition: none;
        }
    }
</style>

<main class="plist-web">
    <section class="plist-hero" aria-labelledby="plist-web-heading">
        <div class="plist-hero__inner">
            <div>
                <div class="plist-hero__eyebrow">
                    <span class="plist-hero__dot" aria-hidden="true"></span>
                    <span>Portafolio Palma de Aceite</span>
                </div>
                <h1 id="plist-web-heading" class="plist-hero__title">Nuestros Productos</h1>
                <p class="plist-hero__sub">
                    Conoce cada derivado agroindustrial de Palmas Oleaginosas Bucarelia S.A.S., su proceso y sus aplicaciones.
                </p>
            </div>

            <div class="plist-hero__stat" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                </svg>
                <span>{{ $totalProductos }} {{ $totalProductos === 1 ? 'producto' : 'productos' }}</span>
            </div>
        </div>
    </section>

    <div class="plist-main">
        <search>
            <div class="plist-filter-bar">
                <div class="plist-search-field">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <label for="plist-web-search" class="visually-hidden">Buscar producto</label>
                    <input
                        id="plist-web-search"
                        type="search"
                        class="plist-search-input"
                        placeholder="Buscar por nombre o descripción..."
                        autocomplete="off"
                    >
                </div>

                <span
                    id="plist-web-count"
                    class="plist-count-pill"
                    aria-live="polite"
                    data-total="{{ $totalProductos }}"
                >
                    {{ $totalProductos }} {{ $totalProductos === 1 ? 'producto disponible' : 'productos disponibles' }}
                </span>
            </div>
        </search>

        @if($totalProductos > 0)
            @php
                $fallbackImg = asset('storage/img/descripcion_act.jpg');
            @endphp
            <section class="plist-grid" aria-label="Listado de productos Bucarelia">
                @foreach($productos as $globalIndex => $producto)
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
                        $imgCount = count($imagenes);
                    @endphp

                    <article
                        class="plist-card"
                        data-prod-item
                        data-search-text="{{ mb_strtolower($producto->titulo . ' ' . $producto->descripcion) }}"
                    >
                        @if($imgCount > 1)
                            <div class="plist-card__media media">
                                <div
                                    id="carouselListProd{{ $producto->id }}"
                                    class="carousel slide plist-card__carousel"
                                    data-bs-ride="carousel"
                                    data-bs-interval="5000"
                                    data-bs-pause="hover"
                                >
                                    <div class="carousel-inner">
                                        @foreach($imagenes as $index => $imgUrl)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                <img
                                                    src="{{ $imgUrl }}"
                                                    alt="{{ $producto->titulo }} - fotografía {{ $index + 1 }}"
                                                    @if($globalIndex === 0 && $index === 0)
                                                        fetchpriority="high"
                                                    @elseif($index > 0 || $globalIndex >= 3)
                                                        loading="lazy"
                                                        fetchpriority="low"
                                                    @endif
                                                >
                                            </div>
                                        @endforeach
                                    </div>
                                    <button
                                        class="carousel-control-prev"
                                        type="button"
                                        data-bs-target="#carouselListProd{{ $producto->id }}"
                                        data-bs-slide="prev"
                                        aria-label="Imagen anterior de {{ $producto->titulo }}"
                                    >
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    </button>
                                    <button
                                        class="carousel-control-next"
                                        type="button"
                                        data-bs-target="#carouselListProd{{ $producto->id }}"
                                        data-bs-slide="next"
                                        aria-label="Siguiente imagen de {{ $producto->titulo }}"
                                    >
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    </button>
                                    <span class="plist-card__photo-count" aria-hidden="true">{{ $imgCount }} fotos</span>
                                </div>
                            </div>
                        @elseif($imgCount === 1)
                            <img
                                src="{{ $imagenes[0] }}"
                                class="plist-card__img"
                                alt="{{ $producto->titulo }}"
                                @if($globalIndex === 0)
                                    fetchpriority="high"
                                @elseif($globalIndex >= 3)
                                    loading="lazy"
                                @endif
                            >
                        @else
                            <img
                                src="{{ $fallbackImg }}"
                                class="plist-card__img"
                                alt="{{ $producto->titulo }}"
                                @if($globalIndex >= 3)
                                    loading="lazy"
                                @endif
                            >
                        @endif

                        <header class="plist-card__head">
                            <h2 class="plist-card__title">
                                <a href="{{ route('producto.detalle', $producto->id) }}" class="card-link">{{ $producto->titulo }}</a>
                            </h2>
                        </header>

                        <p class="plist-card__desc">{{ $producto->descripcion }}</p>

                        <div class="plist-card__foot">
                            <span class="plist-card__cta" aria-hidden="true">
                                <span>Ver ficha completa</span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </span>
                            <span class="plist-card__brand">Bucarelia</span>
                        </div>
                    </article>
                @endforeach
            </section>

            <div id="plist-web-empty-search" class="plist-empty" hidden>
                <h2 class="plist-empty__title">Sin productos para esta búsqueda</h2>
                <p class="plist-empty__text">Prueba otra palabra clave para consultar el portafolio Bucarelia.</p>
            </div>
        @else
            <div class="plist-empty">
                <h2 class="plist-empty__title">No hay productos registrados por el momento</h2>
                <p class="plist-empty__text">Cuando se publiquen productos aparecerán disponibles en esta sección.</p>
            </div>
        @endif
    </div>
</main>

@include('components.barra-de-contacto')

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('plist-web-search');
        const countLabel = document.getElementById('plist-web-count');
        const cards = Array.from(document.querySelectorAll('article[data-prod-item]'));
        const emptyState = document.getElementById('plist-web-empty-search');
        const total = Number(countLabel?.getAttribute('data-total') || cards.length);

        const applyFilters = () => {
            const term = (searchInput?.value || '').trim().toLowerCase();
            const hasFilter = term !== '';
            let visible = 0;

            cards.forEach((card) => {
                const cardText = card.getAttribute('data-search-text') || '';
                const show = !hasFilter || cardText.includes(term);

                card.hidden = !show;
                if (show) visible += 1;
            });

            if (emptyState) {
                emptyState.hidden = !(hasFilter && visible === 0 && cards.length > 0);
            }

            if (countLabel) {
                if (hasFilter) {
                    countLabel.textContent = `${visible} ${visible === 1 ? 'resultado' : 'resultados'} de ${total}`;
                } else {
                    countLabel.textContent = `${total} ${total === 1 ? 'producto disponible' : 'productos disponibles'}`;
                }
            }
        };

        if (searchInput) searchInput.addEventListener('input', applyFilters);
    });
</script>
@endsection
