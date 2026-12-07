@extends('layouts.plantilla')

@section('meta_description', 'Conoce nuestra Misión, Visión y Valores Corporativos en Palmas Oleaginosas Bucarelia S.A.S., referentes en palmicultura sostenible en Colombia.')
@section('titulo', 'Bucarelia - Quiénes Somos')

@section('ContainerGlobal')
<style>
    .somos-banner-shell,
    .somos-banner-frame {
        width: 100%;
        height: auto;
        max-height: none;
        margin: 0;
    }

    .somos-banner-frame img {
        display: block;
        width: 100%;
        height: auto;
        max-height: none;
        margin: 0;
        object-fit: cover;
    }

    .somos-page {
        --somos-green-deep: #0b2f13;
        --somos-green: #146c2a;
        --somos-green-dark: #0e4f1e;
        --somos-green-brand: #1b4f22;
        --somos-mint: #f4f9f5;
        --somos-mint-soft: #edf6ef;
        --somos-gold: #eab308;
        --somos-cream: #fefce8;
        --somos-border: rgba(20, 108, 42, 0.14);
        --somos-text: #1f3323;
        --somos-muted: #465d4b;
        background: linear-gradient(180deg, #ffffff 0%, var(--somos-mint) 50%, #ffffff 100%);
        color: var(--somos-text);
        overflow-x: clip;
    }

    .somos-page *,
    .somos-page *::before,
    .somos-page *::after {
        box-sizing: border-box;
    }

    /* Neutraliza reglas globales de span/a en public/css/estilos.css sin ganar a clases locales */
    :where(.somos-page) :is(span, a) {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    #mision,
    #vision,
    #valores {
        scroll-margin-top: 6rem;
    }

    .somos-container {
        inline-size: min(1180px, calc(100% - 2rem));
        margin-inline: auto;
    }

    .somos-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.3rem 0.85rem;
        border-radius: 999px;
        border: 1px solid rgba(20, 108, 42, 0.18);
        background: var(--somos-mint-soft);
        color: var(--somos-green);
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .somos-eyebrow::before {
        content: "";
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: var(--somos-gold);
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
    }

    /* Encabezado de sección */
    .somos-intro {
        display: grid;
        justify-items: center;
        text-align: center;
        gap: 0.9rem;
        padding-block: clamp(2.5rem, 5vw, 3.85rem) clamp(1.5rem, 3vw, 2.5rem);
    }

    .somos-title {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(2rem, 1.35rem + 2.1vw, 3.15rem);
        line-height: 1.14;
        letter-spacing: -0.025em;
        color: var(--somos-green-brand);
        text-wrap: balance;
    }

    .somos-lead {
        margin: 0;
        max-inline-size: 62ch;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: clamp(0.96rem, 0.9rem + 0.25vw, 1.1rem);
        line-height: 1.7;
        color: var(--somos-muted);
        text-wrap: pretty;
    }

    .somos-nav-pills {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.6rem;
        list-style: none;
        margin: 0.45rem 0 0;
        padding: 0;
    }

    .somos-nav-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        min-block-size: 40px;
        padding: 0.45rem 1rem;
        border-radius: 999px;
        border: 1px solid var(--somos-border);
        background: #ffffff;
        color: var(--somos-green-brand);
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 8px 18px -16px rgba(11, 47, 19, 0.45);
        transition: border-color 150ms ease, background-color 150ms ease, transform 150ms ease;
    }

    .somos-nav-pill:hover {
        border-color: var(--somos-green);
        background: var(--somos-mint-soft);
        color: var(--somos-green-dark);
        transform: translateY(-1px);
    }

    .somos-nav-pill:focus-visible {
        outline: 3px solid var(--somos-gold);
        outline-offset: 2px;
    }

    /* Tarjetas editoriales Misión y Visión */
    .somos-pillars {
        display: grid;
        gap: clamp(1.5rem, 3.2vw, 2.35rem);
        padding-block: 0.5rem clamp(2.75rem, 5.5vw, 4.25rem);
    }

    .somos-card {
        display: grid;
        grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.15fr);
        gap: clamp(1.4rem, 3.5vw, 2.75rem);
        align-items: center;
        padding: clamp(1.25rem, 3.2vw, 2.25rem);
        border: 1px solid var(--somos-border);
        border-radius: 1.5rem;
        background: #ffffff;
        box-shadow: 0 22px 48px -32px rgba(11, 47, 19, 0.25);
    }

    .somos-card--reverse {
        grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.95fr);
    }

    .somos-card--reverse .somos-card__media {
        order: 2;
    }

    .somos-card--reverse .somos-card__body {
        order: 1;
    }

    .somos-card__media {
        position: relative;
        min-inline-size: 0;
        padding: clamp(0.75rem, 2vw, 1.2rem);
        border-radius: 1.15rem;
        border: 1px solid var(--somos-border);
        background: linear-gradient(145deg, #f8fcf9 0%, var(--somos-mint-soft) 100%);
        aspect-ratio: 16 / 10;
        display: grid;
        place-items: center;
        overflow: hidden;
    }

    .somos-card__media img {
        display: block;
        inline-size: 100%;
        block-size: 100%;
        object-fit: contain;
        border-radius: 0.75rem;
    }

    .somos-card__badge {
        position: absolute;
        inset-block-start: 0.85rem;
        inset-inline-start: 0.85rem;
        padding: 0.28rem 0.75rem;
        border-radius: 999px;
        background: rgba(11, 47, 19, 0.84);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        color: #ffffff;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .somos-card__body {
        display: grid;
        gap: 0.85rem;
        min-inline-size: 0;
        justify-items: start;
        text-align: start;
    }

    .somos-card__title {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(1.5rem, 1.15rem + 1vw, 2.1rem);
        line-height: 1.2;
        color: var(--somos-green-brand);
        text-wrap: balance;
    }

    .somos-card__text {
        margin: 0;
        max-inline-size: 62ch;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: clamp(0.95rem, 0.9rem + 0.22vw, 1.05rem);
        line-height: 1.75;
        color: var(--somos-muted);
        text-wrap: pretty;
    }

    .somos-vision-goal {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.48rem 0.95rem;
        border-radius: 0.8rem;
        border: 1px solid rgba(20, 108, 42, 0.16);
        background: linear-gradient(145deg, #ffffff 0%, var(--somos-cream) 100%);
        color: var(--somos-green-brand);
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.84rem;
        font-weight: 700;
    }

    /* Valores Corporativos (banda verde institucional) */
    .somos-values-band {
        padding-block: clamp(3rem, 6vw, 4.75rem);
        background:
            radial-gradient(640px 260px at 14% 12%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(620px 300px at 88% 88%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0b2f13 0%, #145323 58%, #0d3a17 100%);
        color: #ffffff;
    }

    .somos-values-wrap {
        display: grid;
        grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.15fr);
        gap: clamp(1.5rem, 4vw, 3rem);
        align-items: center;
    }

    .somos-values__media {
        min-inline-size: 0;
        padding: clamp(0.85rem, 2vw, 1.25rem);
        border-radius: 1.35rem;
        border: 1px solid rgba(255, 255, 255, 0.22);
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 24px 48px -22px rgba(4, 18, 7, 0.65);
        aspect-ratio: 4 / 3;
        display: grid;
        place-items: center;
    }

    .somos-values__media img {
        display: block;
        inline-size: 100%;
        block-size: 100%;
        object-fit: contain;
        border-radius: 0.85rem;
    }

    .somos-values__content {
        display: grid;
        gap: 1rem;
        min-inline-size: 0;
    }

    .somos-values__eyebrow {
        justify-self: start;
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.24);
        color: #dcfce7;
    }

    .somos-values__title {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(1.65rem, 1.25rem + 1.2vw, 2.35rem);
        line-height: 1.18;
        color: #ffffff;
        text-wrap: balance;
    }

    .somos-values__sub {
        margin: 0;
        max-inline-size: 52ch;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.95rem;
        line-height: 1.62;
        color: rgba(220, 252, 231, 0.88);
    }

    .somos-values__grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
        list-style: none;
        margin: 0.35rem 0 0;
        padding: 0;
    }

    .somos-value-item {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        min-inline-size: 0;
        padding: 0.85rem 1rem;
        border-radius: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        transition: background-color 160ms ease, border-color 160ms ease, transform 160ms ease;
    }

    .somos-value-item:hover {
        background: rgba(255, 255, 255, 0.16);
        border-color: rgba(255, 255, 255, 0.38);
        transform: translateY(-2px);
    }

    .somos-value-item:last-child:nth-child(odd) {
        grid-column: 1 / -1;
    }

    .somos-value-item__num {
        display: grid;
        inline-size: 32px;
        block-size: 32px;
        flex: 0 0 32px;
        place-items: center;
        border-radius: 0.6rem;
        background: rgba(234, 179, 8, 0.22);
        border: 1px solid rgba(234, 179, 8, 0.45);
        color: #fef08a;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.78rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .somos-value-item__name {
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.98rem;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.3;
    }

    /* Bloque de navegación final */
    .somos-outro {
        padding-block: clamp(2.25rem, 4.5vw, 3.5rem);
    }

    .somos-outro__box {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem 2rem;
        padding: clamp(1.25rem, 3vw, 2rem);
        border-radius: 1.35rem;
        border: 1px solid var(--somos-border);
        background: #ffffff;
        box-shadow: 0 18px 40px -28px rgba(11, 47, 19, 0.25);
    }

    .somos-outro__copy h2 {
        margin: 0 0 0.25rem;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: clamp(1.15rem, 1rem + 0.5vw, 1.45rem);
        font-weight: 800;
        color: var(--somos-green-brand);
    }

    .somos-outro__copy p {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.93rem;
        color: var(--somos-muted);
    }

    .somos-outro__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .somos-cta-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-block-size: 46px;
        padding: 0.68rem 1.35rem;
        border-radius: 0.85rem;
        background: #146c2a;
        color: #ffffff !important;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.92rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 14px 26px -16px rgba(14, 74, 31, 0.72);
        transition: background-color 160ms ease, transform 160ms ease;
    }

    .somos-cta-primary > span {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
        font-size: inherit;
        font-weight: inherit;
    }

    .somos-cta-primary:hover {
        background: #0e4f1e;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    .somos-cta-primary:hover > span,
    .somos-cta-primary:focus-visible > span {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
    }

    .somos-cta-primary svg {
        inline-size: 17px;
        block-size: 17px;
        color: #ffffff;
    }

    .somos-cta-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-block-size: 46px;
        padding: 0.68rem 1.3rem;
        border-radius: 0.85rem;
        border: 1px solid rgba(20, 108, 42, 0.24);
        background: var(--somos-mint-soft);
        color: var(--somos-green-dark);
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.92rem;
        font-weight: 700;
        text-decoration: none;
        transition: background-color 160ms ease, border-color 160ms ease;
    }

    .somos-cta-secondary:hover {
        background: #dfeee2;
        border-color: var(--somos-green);
        color: #0b3c17;
    }

    .somos-cta-primary:focus-visible,
    .somos-cta-secondary:focus-visible {
        outline: 3px solid var(--somos-gold);
        outline-offset: 2px;
    }

    @media (max-width: 900px) {
        .somos-card,
        .somos-card--reverse,
        .somos-values-wrap {
            grid-template-columns: 1fr;
        }

        .somos-card--reverse .somos-card__media,
        .somos-card--reverse .somos-card__body {
            order: initial;
        }
    }

    @media (max-width: 560px) {
        .somos-values__grid {
            grid-template-columns: 1fr;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .somos-nav-pill,
        .somos-value-item,
        .somos-cta-primary,
        .somos-cta-secondary {
            transition: none;
        }

        .somos-nav-pill:hover,
        .somos-value-item:hover,
        .somos-cta-primary:hover {
            transform: none;
        }
    }
</style>

<div class="conten_img_portadas somos-banner-shell">
    <div class="img_portada somos-banner-frame">
        <x-section-banner-image name="portada_somos.jpg" alt="Nosotros" class="d-block" fetchpriority="high" />
    </div>
</div>

<main class="somos-page">
    <section class="somos-container somos-intro" aria-labelledby="somos-main-heading">
        <span class="somos-eyebrow">Identidad Corporativa</span>
        <h1 id="somos-main-heading" class="somos-title">Quiénes Somos</h1>
        <p class="somos-lead">
            En Palmas Oleaginosas Bucarelia trabajamos con excelencia técnica, innovación sostenible y sentido humano para
            impulsar el desarrollo agroindustrial y el bienestar de nuestra región.
        </p>

        <ul class="somos-nav-pills" role="list">
            <li><a href="#mision" class="somos-nav-pill">Nuestra Misión</a></li>
            <li><a href="#vision" class="somos-nav-pill">Nuestra Visión</a></li>
            <li><a href="#valores" class="somos-nav-pill">Valores Corporativos</a></li>
        </ul>
    </section>

    <section class="somos-container somos-pillars" aria-label="Propósito institucional">
        <article id="mision" class="somos-card" aria-labelledby="somos-mision-title">
            <div class="somos-card__media">
                <span class="somos-card__badge">Propósito</span>
                <img
                    src="{{ asset('storage/img/mision.png') }}"
                    alt="Ilustración de Nuestra Misión en Palmas Bucarelia"
                    loading="lazy"
                    decoding="async"
                >
            </div>

            <div class="somos-card__body">
                <span class="somos-eyebrow">Nuestra razón de ser</span>
                <h2 id="somos-mision-title" class="somos-card__title">Nuestra Misión</h2>
                <p class="somos-card__text">
                    Producimos y transformamos palma de aceite con excelencia, responsabilidad y compromiso con la
                    sostenibilidad, entregando productos de alta calidad y servicios técnicos especializados al sector
                    agroindustrial. Promovemos el desarrollo agrícola responsable mediante prácticas innovadoras y una
                    gestión ética, generando valor para nuestros clientes, colaboradores, comunidades y el entorno.
                </p>
            </div>
        </article>

        <article id="vision" class="somos-card somos-card--reverse" aria-labelledby="somos-vision-title">
            <div class="somos-card__media">
                <span class="somos-card__badge">Horizonte 2030</span>
                <img
                    src="{{ asset('storage/img/vision.png') }}"
                    alt="Ilustración de Nuestra Visión en Palmas Bucarelia"
                    loading="lazy"
                    decoding="async"
                >
            </div>

            <div class="somos-card__body">
                <span class="somos-eyebrow">Hacia dónde vamos</span>
                <h2 id="somos-vision-title" class="somos-card__title">Nuestra Visión</h2>
                <p class="somos-card__text">
                    Ser en 2030 una empresa referente del sector palmero colombiano por su eficiencia operativa,
                    innovación sostenible y contribución significativa al desarrollo rural y ambiental del país.
                </p>
                <span class="somos-vision-goal">Meta estratégica · 2030</span>
            </div>
        </article>
    </section>

    <section id="valores" class="somos-values-band" aria-labelledby="somos-valores-title">
        <div class="somos-container somos-values-wrap">
            <div class="somos-values__media">
                <img
                    src="{{ asset('storage/img/valores.png') }}"
                    alt="Ilustración de los Valores Corporativos de Palmas Bucarelia"
                    loading="lazy"
                    decoding="async"
                >
            </div>

            <div class="somos-values__content">
                <span class="somos-eyebrow somos-values__eyebrow">Principios que nos guían</span>
                <h2 id="somos-valores-title" class="somos-values__title">Valores Corporativos</h2>
                <p class="somos-values__sub">
                    Siete pilares que orientan cada decisión en nuestras plantaciones, planta extractora y relaciones con la comunidad.
                </p>

                <ul class="somos-values__grid" role="list">
                    @foreach ([
                        'Compromiso',
                        'Excelencia',
                        'Transparencia',
                        'Respeto',
                        'Confiabilidad',
                        'Sinergia',
                        'Competitividad',
                    ] as $index => $valor)
                        <li class="somos-value-item">
                            <span class="somos-value-item__num" aria-hidden="true">{{ sprintf('%02d', $index + 1) }}</span>
                            <span class="somos-value-item__name">{{ $valor }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <section class="somos-container somos-outro" aria-label="Explorar más sobre Bucarelia">
        <div class="somos-outro__box">
            <div class="somos-outro__copy">
                <h2>Conoce más de nuestra trayectoria y productos</h2>
                <p>Descubre nuestra historia desde 1960 o explora el portafolio agroindustrial Bucarelia.</p>
            </div>
            <div class="somos-outro__actions">
                <a href="{{ route('historia') }}" class="somos-cta-primary">
                    <span>Conocer Nuestra Historia</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
                <a href="{{ route('productos.productoslist') }}" class="somos-cta-secondary">
                    <span>Ver Nuestros Productos</span>
                </a>
            </div>
        </div>
    </section>
</main>

@include('components.barra-de-contacto')
@endsection
