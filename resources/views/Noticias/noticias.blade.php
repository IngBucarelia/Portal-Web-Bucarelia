@extends('layouts.plantilla')

@section('meta_description', 'Infórmate con nosotros en nuestra sección de noticias Bucarelia')
@section('titulo', 'Bucarelia - Noticias')

@section('ContainerGlobal')
@php
    use Carbon\Carbon;

    $flatNoticias = collect();
    $mesesDisponibles = [];

    foreach ($noticias as $mesKey => $noticiasMes) {
        $mesEtiqueta = ucfirst(Carbon::parse($mesKey . '-01')->locale('es')->translatedFormat('F Y'));
        $mesesDisponibles[$mesKey] = [
            'label' => $mesEtiqueta,
            'count' => $noticiasMes->count(),
        ];

        foreach ($noticiasMes as $item) {
            $flatNoticias->push([
                'model' => $item,
                'month' => $mesKey,
                'monthLabel' => $mesEtiqueta,
            ]);
        }
    }

    $totalNoticias = $flatNoticias->count();
@endphp

<style>
    .noti-web {
        background: #f4f8f5;
        color: #122917;
        min-block-size: calc(100dvh - 180px);
    }

    .noti-web,
    .noti-web * {
        box-sizing: border-box;
    }

    /* Neutralizar reglas globales heredadas de public/css/estilos.css */
    :where(.noti-web) span,
    :where(.noti-web) a {
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .noti-hero {
        position: relative;
        padding: clamp(6.5rem, 8.5vw, 7.6rem) clamp(1rem, 3vw, 2rem) clamp(3.4rem, 5vw, 4.4rem);
        background:
            radial-gradient(640px 260px at 14% 12%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(620px 300px at 88% 88%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 55%, #0c3915 100%);
        color: #ffffff;
        overflow: clip;
    }

    .noti-hero__inner {
        max-inline-size: 1180px;
        margin-inline: auto;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.25rem 2rem;
    }

    .noti-hero__eyebrow {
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

    .noti-hero__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
        flex-shrink: 0;
    }

    .noti-hero__title {
        margin: 0;
        text-align: start;
        font-size: clamp(1.85rem, 1.35rem + 1.6vw, 2.7rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.12;
        color: #ffffff;
    }

    .noti-hero__sub {
        margin: 0.55rem 0 0;
        font-size: clamp(0.95rem, 0.9rem + 0.18vw, 1.05rem);
        line-height: 1.58;
        color: rgba(226, 248, 231, 0.88);
        max-inline-size: 58ch;
    }

    .noti-hero__stat {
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

    .noti-main {
        max-inline-size: 1180px;
        margin-inline: auto;
        padding: 0 clamp(1rem, 3vw, 2rem) clamp(3rem, 5vw, 4.5rem);
        margin-block-start: -1.75rem;
        position: relative;
        z-index: 2;
    }

    .noti-filter-bar {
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

    .noti-search-field {
        position: relative;
        flex: 1 1 260px;
        display: flex;
        align-items: center;
    }

    .noti-search-field svg {
        position: absolute;
        inset-inline-start: 0.9rem;
        color: #546e59;
        pointer-events: none;
    }

    .noti-search-input,
    .noti-month-select {
        min-block-size: 44px;
        border-radius: 0.8rem;
        border: 1px solid rgba(16, 62, 24, 0.16);
        background: #f8fbf9;
        color: #122917;
        font-size: max(0.9rem, 1em);
        transition: border-color 150ms ease, background-color 150ms ease;
    }

    .noti-search-input {
        inline-size: 100%;
        padding: 0.5rem 1rem 0.5rem 2.55rem;
    }

    .noti-month-select {
        inline-size: auto;
        width: auto;
        max-inline-size: 100%;
        block-size: 44px;
        height: 44px;
        margin: 0;
        padding: 0.48rem 0.95rem;
        min-inline-size: 190px;
        border-radius: 0.8rem;
        border: 1px solid rgba(16, 62, 24, 0.16);
        background: #f8fbf9;
        background-color: #f8fbf9;
        color: #122917;
        box-shadow: none;
        cursor: pointer;
    }

    .noti-search-input:focus,
    .noti-month-select:focus {
        background: #ffffff;
        border-color: #15803d;
        outline: 2px solid rgba(21, 128, 61, 0.22);
        outline-offset: 0;
    }

    .noti-count-pill {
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

    .noti-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.25rem;
        align-items: stretch;
    }

    @media (max-width: 980px) {
        .noti-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .noti-grid {
            grid-template-columns: 1fr;
        }
    }

    .noti-card {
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

    .noti-card[hidden] {
        display: none;
    }

    .noti-card:has(a.card-link:hover) {
        transform: translateY(-4px);
        border-color: rgba(20, 122, 45, 0.28);
        box-shadow: 0 22px 42px -22px rgba(8, 36, 14, 0.34);
    }

    .noti-card:has(a.card-link:focus-visible) {
        outline: 3px solid #eab308;
        outline-offset: 2px;
    }

    .noti-card a.card-link {
        text-decoration: none;
        color: inherit;
        font-size: inherit;
        font-weight: inherit;
    }

    .noti-card a.card-link:focus-visible {
        outline: none;
    }

    .noti-card a.card-link::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 1.15rem;
    }

    .noti-card button,
    .noti-card a:not(.card-link) {
        position: relative;
        z-index: 2;
    }

    .noti-card__img {
        inline-size: 100%;
        aspect-ratio: 16 / 10;
        object-fit: cover;
        border-radius: 0.88rem;
        display: block;
        background: #e9f4ec;
    }

    .noti-card__media {
        position: relative;
        inline-size: 100%;
        aspect-ratio: 16 / 10;
        flex-shrink: 0;
        border-radius: 0.88rem;
        overflow: hidden;
        background: #e9f4ec;
    }

    .noti-card__carousel {
        position: absolute;
        inset: 0;
        inline-size: 100% !important;
        width: 100% !important;
        block-size: 100% !important;
        height: 100% !important;
    }

    .noti-card__carousel .carousel-inner,
    .noti-card__carousel .carousel-item {
        position: relative;
        inline-size: 100% !important;
        width: 100% !important;
        block-size: 100% !important;
        height: 100% !important;
        max-block-size: none !important;
        max-height: none !important;
    }

    .noti-card__carousel .carousel-item img {
        position: absolute;
        inset: 0;
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        display: block;
    }

    .noti-card__carousel::after {
        content: "";
        position: absolute;
        inset-inline: 0;
        inset-block-end: 0;
        block-size: 38%;
        background: linear-gradient(to top, rgba(8, 28, 12, 0.42), transparent);
        pointer-events: none;
    }

    .noti-card__photo-count {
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

    .noti-card__carousel .carousel-control-prev,
    .noti-card__carousel .carousel-control-next {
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

    .noti-card__carousel .carousel-control-prev:hover,
    .noti-card__carousel .carousel-control-next:hover {
        background: rgba(10, 38, 15, 0.9);
        opacity: 1;
    }

    .noti-card__carousel .carousel-control-prev-icon,
    .noti-card__carousel .carousel-control-next-icon {
        inline-size: 15px;
        block-size: 15px;
        padding: 0;
        background-color: transparent;
        border-radius: 0;
    }

    .noti-card__head {
        padding-inline: 0.28rem;
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }

    .noti-card__meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
    }

    .noti-card__date {
        display: inline-flex;
        align-items: center;
        gap: 0.32rem;
        padding: 0.2rem 0.62rem;
        border-radius: 999px;
        background: #eef7f0;
        color: #145c23;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .noti-card__title {
        margin: 0;
        font-size: 1.06rem;
        font-weight: 700;
        line-height: 1.32;
        color: #0e2a14;
        text-wrap: balance;
    }

    .noti-card__desc {
        margin: 0;
        padding-inline: 0.28rem;
        font-size: 0.89rem;
        line-height: 1.54;
        color: #48614d;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .noti-card__foot {
        margin-block-start: auto;
        padding: 0.6rem 0.28rem 0.15rem;
        border-top: 1px solid rgba(16, 62, 24, 0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .noti-card__cta {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.84rem;
        font-weight: 700;
        color: #147a2d;
    }

    .noti-card__cta svg {
        transition: transform 150ms ease;
    }

    .noti-card:has(a.card-link:hover) .noti-card__cta {
        color: #0b4a19;
    }

    .noti-card:has(a.card-link:hover) .noti-card__cta svg {
        transform: translateX(3px);
    }

    .noti-card__brand {
        font-size: 0.72rem;
        font-weight: 600;
        color: #55705a;
        background: #eef7f0;
        padding: 0.16rem 0.55rem;
        border-radius: 999px;
    }

    .noti-empty {
        text-align: center;
        padding: 2.75rem 1.25rem;
        border-radius: 1.15rem;
        background: #ffffff;
        border: 1px dashed rgba(16, 62, 24, 0.2);
        color: #4c6451;
    }

    .noti-empty[hidden] {
        display: none;
    }

    .noti-empty__title {
        margin: 0 0 0.35rem;
        font-size: 1.02rem;
        font-weight: 700;
        color: #132d18;
    }

    .noti-empty__text {
        margin: 0;
        font-size: 0.9rem;
    }

    @media (prefers-reduced-motion: reduce) {
        .noti-card,
        .noti-card__cta svg {
            transition: none;
        }
    }
</style>

<main class="noti-web">
    <section class="noti-hero" aria-labelledby="noti-web-heading">
        <div class="noti-hero__inner">
            <div>
                <div class="noti-hero__eyebrow">
                    <span class="noti-hero__dot" aria-hidden="true"></span>
                    <span>Actualidad Corporativa</span>
                </div>
                <h1 id="noti-web-heading" class="noti-hero__title">Noticias Bucarelia</h1>
                <p class="noti-hero__sub">
                    Entérate de los hitos, actividades comunitarias, gestión sostenible y novedades de Palmas Oleaginosas Bucarelia S.A.S.
                </p>
            </div>

            <div class="noti-hero__stat" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2" />
                    <path d="M18 14h-8" />
                    <path d="M15 18h-5" />
                    <path d="M10 6h8v4h-8V6Z" />
                </svg>
                <span>{{ $totalNoticias }} {{ $totalNoticias === 1 ? 'publicación' : 'publicaciones' }}</span>
            </div>
        </div>
    </section>

    <div class="noti-main">
        <search>
            <div class="noti-filter-bar">
                <div class="noti-search-field">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <label for="noti-web-search" class="visually-hidden">Buscar noticia</label>
                    <input
                        id="noti-web-search"
                        type="search"
                        class="noti-search-input"
                        placeholder="Buscar por título o resumen..."
                        autocomplete="off"
                    >
                </div>

                <label for="noti-month-filter" class="visually-hidden">Filtrar por mes</label>
                <select id="noti-month-filter" class="noti-month-select" aria-label="Filtrar noticias por mes">
                    <option value="">Todos los meses ({{ $totalNoticias }})</option>
                    @foreach($mesesDisponibles as $mesKey => $infoMes)
                        <option value="{{ $mesKey }}">{{ $infoMes['label'] }} ({{ $infoMes['count'] }})</option>
                    @endforeach
                </select>

                <span
                    id="noti-web-count"
                    class="noti-count-pill"
                    aria-live="polite"
                    data-total="{{ $totalNoticias }}"
                >
                    {{ $totalNoticias }} {{ $totalNoticias === 1 ? 'noticia disponible' : 'noticias disponibles' }}
                </span>
            </div>
        </search>

        @if($totalNoticias > 0)
            @php
                $fallbackImg = asset('storage/img/noticiainicio.jpg');
            @endphp
            <section class="noti-grid" aria-label="Listado de noticias publicadas">
                @foreach($flatNoticias as $globalIndex => $entry)
                    @php
                        $noti = $entry['model'];
                        $imagenes = array_values(array_filter(
                            $noti->imagenesLista(),
                            fn (string $ruta): bool => is_file(public_path('storage/' . ltrim($ruta, '/')))
                        ));
                        $imgCount = count($imagenes);
                        $fechaTexto = $noti->created_at
                            ? ucfirst($noti->created_at->locale('es')->translatedFormat('d M Y'))
                            : $entry['monthLabel'];
                    @endphp

                    <article
                        class="noti-card"
                        data-noti-item
                        data-month="{{ $entry['month'] }}"
                        data-search-text="{{ mb_strtolower($noti->titulo . ' ' . $noti->descripcion) }}"
                    >
                        @if($imgCount > 1)
                            <div class="noti-card__media media">
                                <div
                                    id="carouselNoti{{ $noti->id }}"
                                    class="carousel slide noti-card__carousel"
                                    data-bs-ride="carousel"
                                    data-bs-interval="5000"
                                    data-bs-pause="hover"
                                >
                                    <div class="carousel-inner">
                                        @foreach($imagenes as $index => $foto)
                                            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                <img
                                                    src="{{ asset('storage/' . ltrim($foto, '/')) }}"
                                                    alt="{{ $noti->titulo }} - fotografía {{ $index + 1 }}"
                                                    onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
                                                    @if($globalIndex === 0 && $index === 0)
                                                        fetchpriority="high"
                                                    @elseif($index > 0)
                                                        fetchpriority="low"
                                                        loading="lazy"
                                                    @elseif($globalIndex >= 3)
                                                        loading="lazy"
                                                    @endif
                                                >
                                            </div>
                                        @endforeach
                                    </div>
                                    <button
                                        class="carousel-control-prev"
                                        type="button"
                                        data-bs-target="#carouselNoti{{ $noti->id }}"
                                        data-bs-slide="prev"
                                        aria-label="Imagen anterior de {{ $noti->titulo }}"
                                    >
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    </button>
                                    <button
                                        class="carousel-control-next"
                                        type="button"
                                        data-bs-target="#carouselNoti{{ $noti->id }}"
                                        data-bs-slide="next"
                                        aria-label="Siguiente imagen de {{ $noti->titulo }}"
                                    >
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    </button>
                                    <span class="noti-card__photo-count" aria-hidden="true">{{ $imgCount }} fotos</span>
                                </div>
                            </div>
                        @elseif($imgCount === 1)
                            <img
                                src="{{ asset('storage/' . ltrim($imagenes[0], '/')) }}"
                                class="noti-card__img"
                                alt="{{ $noti->titulo }}"
                                onerror="this.onerror=null;this.src='{{ $fallbackImg }}';"
                                @if($globalIndex === 0)
                                    fetchpriority="high"
                                @elseif($globalIndex >= 3)
                                    loading="lazy"
                                @endif
                            >
                        @else
                            <img
                                src="{{ $fallbackImg }}"
                                class="noti-card__img"
                                alt="{{ $noti->titulo }}"
                                @if($globalIndex === 0)
                                    fetchpriority="high"
                                @elseif($globalIndex >= 3)
                                    loading="lazy"
                                @endif
                            >
                        @endif

                        <header class="noti-card__head">
                            <div class="noti-card__meta">
                                <span class="noti-card__date">{{ $fechaTexto }}</span>
                            </div>
                            <h2 class="noti-card__title">
                                <a href="{{ route('detalle_noticia', $noti->id) }}" class="card-link">{{ $noti->titulo }}</a>
                            </h2>
                        </header>

                        <p class="noti-card__desc">{{ $noti->descripcion }}</p>

                        <div class="noti-card__foot">
                            <span class="noti-card__cta" aria-hidden="true">
                                <span>Leer noticia</span>
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </span>
                            <span class="noti-card__brand">Bucarelia</span>
                        </div>
                    </article>
                @endforeach
            </section>

            <div id="noti-web-empty-search" class="noti-empty" hidden>
                <h2 class="noti-empty__title">Sin noticias para este filtro</h2>
                <p class="noti-empty__text">Prueba otra palabra clave o selecciona todos los meses.</p>
            </div>
        @else
            <div class="noti-empty">
                <h2 class="noti-empty__title">No hay noticias publicadas este año</h2>
                <p class="noti-empty__text">Cuando se publiquen nuevas noticias institucionales aparecerán disponibles aquí.</p>
            </div>
        @endif
    </div>
</main>

@include('components.barra-de-contacto')

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('noti-web-search');
        const monthSelect = document.getElementById('noti-month-filter');
        const countLabel = document.getElementById('noti-web-count');
        const cards = Array.from(document.querySelectorAll('article[data-noti-item]'));
        const emptyState = document.getElementById('noti-web-empty-search');
        const total = Number(countLabel?.getAttribute('data-total') || cards.length);

        const applyFilters = () => {
            const term = (searchInput?.value || '').trim().toLowerCase();
            const month = monthSelect?.value || '';
            const hasFilter = term !== '' || month !== '';
            let visible = 0;

            cards.forEach((card) => {
                const cardText = card.getAttribute('data-search-text') || '';
                const cardMonth = card.getAttribute('data-month') || '';
                const matchesText = term === '' || cardText.includes(term);
                const matchesMonth = month === '' || cardMonth === month;
                const show = matchesText && matchesMonth;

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
                    countLabel.textContent = `${total} ${total === 1 ? 'noticia disponible' : 'noticias disponibles'}`;
                }
            }
        };

        searchInput?.addEventListener('input', applyFilters);
        monthSelect?.addEventListener('change', applyFilters);
    });
</script>
@endsection
