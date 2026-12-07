@extends('layouts.plantilla')

@section('meta_description', 'Conoce la historia de Palmas Oleaginosas Bucarelia S.A.S., desde nuestra fundación el 7 de noviembre de 1960 hasta nuestra palmicultura sostenible actual.')
@section('titulo', 'Bucarelia - Historia')

@section('ContainerGlobal')
<style>
    .his-banner-shell,
    .his-banner-frame {
        width: 100%;
        height: auto;
        max-height: none;
        margin: 0;
    }

    .his-banner-frame img {
        display: block;
        width: 100%;
        height: auto;
        max-height: none;
        margin: 0;
        object-fit: cover;
    }

    .his-page {
        --his-green-deep: #0b2f13;
        --his-green: #146c2a;
        --his-green-dark: #0e4f1e;
        --his-green-brand: #26552d;
        --his-mint: #f4f9f5;
        --his-mint-soft: #edf6ef;
        --his-gold: #eab308;
        --his-cream: #fefce8;
        --his-border: rgba(20, 108, 42, 0.14);
        --his-text: #223526;
        --his-muted: #465d4b;
        background: linear-gradient(180deg, #ffffff 0%, var(--his-mint) 48%, #ffffff 100%);
        color: var(--his-text);
        overflow-x: clip;
    }

    .his-page *,
    .his-page *::before,
    .his-page *::after,
    #his-lightbox *,
    #his-lightbox *::before,
    #his-lightbox *::after {
        box-sizing: border-box;
    }

    :where(.his-page, #his-lightbox) :is(span, a) {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .his-container {
        inline-size: min(1180px, calc(100% - 2rem));
        margin-inline: auto;
    }

    .his-section {
        padding-block: clamp(2.75rem, 5.5vw, 4.5rem);
    }

    .his-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.3rem 0.85rem;
        border-radius: 999px;
        border: 1px solid rgba(20, 108, 42, 0.18);
        background: var(--his-mint-soft);
        color: var(--his-green);
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .his-eyebrow::before {
        content: "";
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: var(--his-gold);
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
    }

    .his-hero-intro {
        display: grid;
        justify-items: center;
        text-align: center;
        gap: 1.05rem;
        padding-block: clamp(2.5rem, 5vw, 4rem) clamp(1.75rem, 3.5vw, 2.75rem);
    }

    .his-main-title {
        margin: 0;
        font-family: Tahoma, 'Poppins', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(2rem, 1.35rem + 2.2vw, 3.25rem);
        line-height: 1.12;
        letter-spacing: -0.02em;
        color: var(--his-green-brand);
        text-wrap: balance;
    }

    .his-main-title span {
        display: block;
        color: var(--his-green);
    }

    .his-lead {
        margin: 0;
        max-inline-size: 66ch;
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: clamp(0.98rem, 0.92rem + 0.25vw, 1.12rem);
        line-height: 1.72;
        color: var(--his-muted);
        text-wrap: pretty;
    }

    .his-facts {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr));
        gap: 0.9rem;
        inline-size: 100%;
        list-style: none;
        margin: 1rem 0 0;
        padding: 0;
    }

    .his-fact-card {
        display: grid;
        gap: 0.2rem;
        padding: 1rem 1.1rem;
        border: 1px solid var(--his-border);
        border-radius: 1rem;
        background: linear-gradient(155deg, #ffffff 0%, #f8fbf6 60%, var(--his-cream) 100%);
        box-shadow: 0 14px 28px -24px rgba(11, 47, 19, 0.35);
        text-align: start;
    }

    .his-fact-card__kicker {
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--his-green);
    }

    .his-fact-card__value {
        font-family: Tahoma, 'Poppins', system-ui, sans-serif;
        font-size: 1.08rem;
        font-weight: 700;
        line-height: 1.3;
        color: var(--his-text);
    }

    /* Capítulos editoriales de historia */
    .his-chapters {
        display: grid;
        gap: clamp(1.5rem, 3.2vw, 2.35rem);
        padding-block: 0.5rem clamp(2.75rem, 5.5vw, 4.25rem);
    }

    .his-chapter {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.08fr);
        gap: clamp(1.4rem, 3.5vw, 2.75rem);
        align-items: center;
        padding: clamp(1.25rem, 3.2vw, 2.25rem);
        border: 1px solid var(--his-border);
        border-radius: 1.5rem;
        background: #ffffff;
        box-shadow: 0 22px 48px -32px rgba(11, 47, 19, 0.25);
    }

    .his-chapter--reverse .his-chapter__media {
        order: 2;
    }

    .his-chapter--reverse .his-chapter__body {
        order: 1;
    }

    .his-chapter__media {
        position: relative;
        min-inline-size: 0;
        border-radius: 1.15rem;
        overflow: hidden;
        background: var(--his-mint-soft);
        border: 1px solid var(--his-border);
        aspect-ratio: 16 / 10;
    }

    .his-chapter__media img {
        display: block;
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
    }

    .his-chapter__tag {
        position: absolute;
        inset-block-end: 0.85rem;
        inset-inline-start: 0.85rem;
        padding: 0.32rem 0.78rem;
        border-radius: 999px;
        background: rgba(11, 47, 19, 0.82);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.76rem;
        font-weight: 600;
    }

    .his-chapter__body {
        display: grid;
        gap: 0.85rem;
        min-inline-size: 0;
        text-align: start;
    }

    .his-chapter__title {
        margin: 0;
        font-family: Tahoma, 'Poppins', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(1.4rem, 1.1rem + 0.9vw, 1.95rem);
        line-height: 1.2;
        color: var(--his-green-brand);
        text-wrap: balance;
    }

    .his-chapter__text {
        margin: 0;
        max-inline-size: 62ch;
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: clamp(0.95rem, 0.9rem + 0.2vw, 1.03rem);
        line-height: 1.72;
        color: var(--his-muted);
        text-wrap: pretty;
    }

    .his-distances {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        list-style: none;
        margin: 0.25rem 0 0;
        padding: 0;
    }

    .his-distances li {
        padding: 0.28rem 0.68rem;
        border-radius: 999px;
        background: var(--his-mint);
        border: 1px solid rgba(20, 108, 42, 0.14);
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--his-green-brand);
    }

    /* Galería histórica (banda verde institucional) */
    .his-archive {
        position: relative;
        padding-block: clamp(3rem, 6vw, 4.75rem);
        background:
            radial-gradient(640px 260px at 14% 12%, rgba(234, 179, 8, 0.13), transparent 70%),
            radial-gradient(620px 300px at 88% 88%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0b2f13 0%, #145323 56%, #0d3a17 100%);
        color: #ffffff;
    }

    .his-archive__head {
        display: grid;
        justify-items: center;
        text-align: center;
        gap: 0.6rem;
        margin-bottom: clamp(1.75rem, 3.5vw, 2.5rem);
    }

    .his-archive__eyebrow {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.24);
        color: #dcfce7;
    }

    .his-archive__title {
        margin: 0;
        font-family: Tahoma, 'Poppins', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(1.85rem, 1.35rem + 1.5vw, 2.65rem);
        line-height: 1.16;
        color: #ffffff;
        text-wrap: balance;
    }

    .his-archive__sub {
        margin: 0;
        max-inline-size: 56ch;
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.96rem;
        line-height: 1.6;
        color: rgba(220, 252, 231, 0.88);
    }

    .his-archive__grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 240px), 1fr));
        gap: clamp(0.9rem, 2vw, 1.35rem);
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .his-archive__item {
        display: flex;
        min-inline-size: 0;
    }

    .his-archive__trigger {
        appearance: none;
        display: flex;
        flex-direction: column;
        inline-size: 100%;
        padding: 0.65rem;
        border-radius: 1.15rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        color: #ffffff;
        text-align: start;
        cursor: pointer;
        transition: transform 180ms ease, background-color 180ms ease, border-color 180ms ease;
    }

    .his-archive__trigger:hover {
        transform: translateY(-3px);
        background: rgba(255, 255, 255, 0.14);
        border-color: rgba(255, 255, 255, 0.42);
    }

    .his-archive__trigger:focus-visible {
        outline: 3px solid var(--his-gold);
        outline-offset: 2px;
    }

    .his-archive__thumb {
        inline-size: 100%;
        aspect-ratio: 4 / 3;
        border-radius: 0.82rem;
        overflow: hidden;
        background: rgba(5, 20, 8, 0.45);
    }

    .his-archive__thumb img {
        display: block;
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        transition: transform 240ms ease;
    }

    .his-archive__trigger:hover .his-archive__thumb img {
        transform: scale(1.03);
    }

    .his-archive__meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.65rem 0.25rem 0.2rem;
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.84rem;
        font-weight: 600;
        color: #f0fdf4;
    }

    /* En la actualidad y usos */
    .his-now {
        padding-block: clamp(3rem, 6vw, 4.75rem);
    }

    .his-now__head {
        display: grid;
        justify-items: center;
        text-align: center;
        gap: 0.65rem;
        margin-bottom: clamp(1.5rem, 3vw, 2.25rem);
    }

    .his-now__title {
        margin: 0;
        font-family: Tahoma, 'Poppins', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(1.85rem, 1.35rem + 1.5vw, 2.65rem);
        line-height: 1.16;
        color: var(--his-green-brand);
        text-wrap: balance;
    }

    .his-now__panel {
        display: grid;
        gap: 1.75rem;
        padding: clamp(1.35rem, 3.5vw, 2.5rem);
        border: 1px solid var(--his-border);
        border-radius: 1.5rem;
        background: #ffffff;
        box-shadow: 0 22px 48px -32px rgba(11, 47, 19, 0.22);
    }

    .his-now__prose {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: clamp(1rem, 2.5vw, 1.75rem);
    }

    .his-now__prose p {
        margin: 0;
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: clamp(0.95rem, 0.9rem + 0.2vw, 1.03rem);
        line-height: 1.72;
        color: var(--his-muted);
        text-wrap: pretty;
    }

    .his-uses {
        display: grid;
        gap: 1rem;
        padding-top: 1.35rem;
        border-top: 1px solid rgba(20, 108, 42, 0.12);
    }

    .his-uses__heading {
        margin: 0;
        font-family: Tahoma, 'Poppins', system-ui, sans-serif;
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--his-green-brand);
        text-align: center;
    }

    .his-uses__grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 210px), 1fr));
        gap: clamp(0.85rem, 2vw, 1.2rem);
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .his-use-card {
        display: grid;
        place-items: center;
        padding: 0.85rem;
        border-radius: 1rem;
        border: 1px solid rgba(20, 108, 42, 0.12);
        background: linear-gradient(155deg, #ffffff 0%, var(--his-mint) 100%);
        aspect-ratio: 1 / 1;
        transition: transform 170ms ease, border-color 170ms ease;
    }

    .his-use-card:hover {
        transform: translateY(-2px);
        border-color: rgba(20, 108, 42, 0.28);
    }

    .his-use-card img {
        display: block;
        inline-size: 100%;
        block-size: 100%;
        object-fit: contain;
    }

    .his-now__actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.85rem;
        padding-top: 0.5rem;
    }

    .his-cta-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        min-block-size: 46px;
        padding: 0.68rem 1.45rem;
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

    .his-cta-primary > span {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
        font-size: inherit;
        font-weight: inherit;
    }

    .his-cta-primary:hover {
        background: #0e4f1e;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    .his-cta-primary:hover > span,
    .his-cta-primary:focus-visible > span {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
    }

    .his-cta-primary:focus-visible {
        outline: 3px solid var(--his-gold);
        outline-offset: 2px;
        color: #ffffff !important;
    }

    .his-cta-primary svg {
        inline-size: 17px;
        block-size: 17px;
        color: #ffffff;
    }

    /* Lightbox accesible */
    #his-lightbox {
        width: min(880px, calc(100% - 2rem));
        max-height: calc(100dvh - 2rem);
        margin: auto;
        padding: 0;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 1.25rem;
        background: #0b2611;
        color: #ffffff;
        box-shadow: 0 28px 70px rgba(0, 0, 0, 0.55);
        overflow: hidden;
    }

    #his-lightbox::backdrop {
        background: rgba(5, 18, 8, 0.76);
        backdrop-filter: blur(5px);
    }

    .his-lightbox__bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.85rem 1.15rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.14);
    }

    .his-lightbox__title {
        margin: 0;
        font-family: Tahoma, 'Poppins', system-ui, sans-serif;
        font-size: 1rem;
        font-weight: 700;
        color: #ffffff;
    }

    .his-lightbox__close {
        appearance: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        min-inline-size: 40px;
        min-block-size: 40px;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: #146c2a;
        color: #ffffff !important;
        font-family: 'Poppins', system-ui, sans-serif;
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
    }

    .his-lightbox__close > span {
        color: #ffffff !important;
        font-size: inherit;
    }

    .his-lightbox__close:focus-visible {
        outline: 3px solid var(--his-gold);
        outline-offset: 2px;
    }

    .his-lightbox__stage {
        padding: 1rem;
        display: grid;
        place-items: center;
        background: #07190b;
    }

    .his-lightbox__stage img {
        display: block;
        max-inline-size: 100%;
        max-block-size: 72dvh;
        inline-size: auto;
        block-size: auto;
        border-radius: 0.75rem;
        object-fit: contain;
    }

    @media (max-width: 900px) {
        .his-chapter,
        .his-now__prose {
            grid-template-columns: 1fr;
        }

        .his-chapter--reverse .his-chapter__media,
        .his-chapter--reverse .his-chapter__body {
            order: initial;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .his-archive__trigger,
        .his-archive__thumb img,
        .his-use-card,
        .his-cta-primary {
            transition: none;
        }

        .his-archive__trigger:hover,
        .his-archive__trigger:hover .his-archive__thumb img,
        .his-use-card:hover,
        .his-cta-primary:hover {
            transform: none;
        }
    }
</style>

<div class="conten_img_portadas his-banner-shell">
    <div class="img_portada his-banner-frame">
        <x-section-banner-image name="portada_his.jpg" alt="Historia bucarelia" class="d-block" fetchpriority="high" />
    </div>
</div>

<main class="his-page">
    <section class="his-container his-hero-intro" aria-labelledby="his-main-heading">
        <span class="his-eyebrow">Trayectoria desde 1960</span>
        <h1 id="his-main-heading" class="his-main-title">
            Hacemos
            <span>Palmicultura Sostenible</span>
        </h1>
        <p class="his-lead">
            En Palmas Oleaginosas Bucarelia, abrazamos la palmicultura sostenible con estándares de calidad superiores.
            Protegemos nuestro entorno, promovemos el progreso de nuestras comunidades y creamos un ambiente de
            crecimiento para nuestros colaboradores. Juntos, avanzamos hacia un futuro más brillante y sostenible.
        </p>

        <ul class="his-facts" role="list">
            <li class="his-fact-card">
                <span class="his-fact-card__kicker">Fundación</span>
                <span class="his-fact-card__value">7 de noviembre de 1960</span>
            </li>
            <li class="his-fact-card">
                <span class="his-fact-card__kicker">Núcleo productivo</span>
                <span class="his-fact-card__value">4.768 hectáreas en el Magdalena Medio</span>
            </li>
            <li class="his-fact-card">
                <span class="his-fact-card__kicker">Red regional</span>
                <span class="his-fact-card__value">~170 proveedores de fruto</span>
            </li>
            <li class="his-fact-card">
                <span class="his-fact-card__kicker">Ubicación estratégica</span>
                <span class="his-fact-card__value">20 km de Puerto Wilches</span>
            </li>
        </ul>
    </section>

    <section class="his-container his-chapters" aria-label="Etapas de nuestra historia">
        <article class="his-chapter">
            <div class="his-chapter__media">
                <img
                    src="{{ asset('storage/img/his2.webp') }}"
                    alt="Plantaciones históricas de Palmas Oleaginosas Bucarelia en el Magdalena Medio"
                    loading="lazy"
                    decoding="async"
                >
                <span class="his-chapter__tag">Magdalena Medio · 1960</span>
            </div>

            <div class="his-chapter__body">
                <span class="his-eyebrow">Nuestros orígenes</span>
                <h2 class="his-chapter__title">Historia Bucarelia</h2>
                <p class="his-chapter__text">
                    Bienvenidos a Palmas Oleaginosas Bucarelia, una empresa con una historia arraigada en el corazón del
                    Magdalena Medio. Desde nuestra fundación el 7 de noviembre de 1960, hemos cultivado un legado de
                    compromiso y excelencia en la industria. Con 4.768 hectáreas distribuidas en un solo núcleo y varios
                    predios, nuestras plantaciones y planta extractora se sitúan estratégicamente rodeadas por el río
                    Magdalena al oeste y el río Sogamoso al sur, a 47 km de la Troncal de la Paz.
                </p>
                <ul class="his-distances" role="list" aria-label="Distancias de referencia">
                    <li>20 km de Puerto Wilches</li>
                    <li>35 km de Barrancabermeja</li>
                    <li>142 km de Bucaramanga</li>
                    <li>474 km de Bogotá</li>
                    <li>636 km de Barranquilla</li>
                    <li>744 km de Cali</li>
                </ul>
            </div>
        </article>

        <article class="his-chapter his-chapter--reverse">
            <div class="his-chapter__media">
                <img
                    src="{{ asset('storage/img/his1.webp') }}"
                    alt="Operación y crecimiento de la empresa Palmas Oleaginosas Bucarelia"
                    loading="lazy"
                    decoding="async"
                >
                <span class="his-chapter__tag">Resiliencia · Desde 2008</span>
            </div>

            <div class="his-chapter__body">
                <span class="his-eyebrow">Superación y crecimiento</span>
                <h2 class="his-chapter__title">La empresa Bucarelia</h2>
                <p class="his-chapter__text">
                    A lo largo de nuestra trayectoria, hemos enfrentado desafíos, incluida la enfermedad de pudrición de
                    cogollo (PC) que golpeó a las plantaciones en el Magdalena Medio desde 2008. Sin embargo, gracias al
                    ingenio y la dedicación de nuestros colaboradores, hemos superado la adversidad. Hemos implementado
                    nuevas estrategias, establecido relaciones comerciales sólidas y reavivado procesos de siembra para
                    asegurar la continuidad de nuestra producción. Actualmente, contamos con aproximadamente 170 proveedores
                    de fruto, ubicados en diversas áreas, y seguimos fortaleciendo nuestras relaciones comerciales para
                    contribuir al desarrollo económico regional.
                </p>
            </div>
        </article>
    </section>

    <section class="his-archive" aria-labelledby="his-archive-heading">
        <div class="his-container">
            <header class="his-archive__head">
                <span class="his-eyebrow his-archive__eyebrow">Memoria Fotográfica</span>
                <h2 id="his-archive-heading" class="his-archive__title">Imágenes antiguas</h2>
                <p class="his-archive__sub">
                    Un recorrido visual por los primeros años de trabajo, territorio y comunidad que construyeron Bucarelia.
                </p>
            </header>

            <ul class="his-archive__grid" role="list">
                @foreach ([
                    ['file' => 'img_historia1.jpg', 'title' => 'Archivo histórico 1'],
                    ['file' => 'img_historia2.jpg', 'title' => 'Archivo histórico 2'],
                    ['file' => 'img_historia3.jpg', 'title' => 'Archivo histórico 3'],
                    ['file' => 'img_historia4.jpg', 'title' => 'Archivo histórico 4'],
                ] as $photo)
                    <li class="his-archive__item">
                        <button
                            type="button"
                            class="his-archive__trigger"
                            data-lightbox-src="{{ asset('storage/img/' . $photo['file']) }}"
                            data-lightbox-title="{{ $photo['title'] }}"
                        >
                            <span class="his-archive__thumb">
                                <img
                                    src="{{ asset('storage/img/' . $photo['file']) }}"
                                    alt="{{ $photo['title'] }} - Palmas Bucarelia"
                                    loading="lazy"
                                    decoding="async"
                                >
                            </span>
                            <span class="his-archive__meta">
                                <span>{{ $photo['title'] }}</span>
                                <span>Ampliar <span aria-hidden="true">↗</span></span>
                            </span>
                        </button>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section class="his-container his-now" aria-labelledby="his-now-heading">
        <header class="his-now__head">
            <span class="his-eyebrow">Presente y proyección</span>
            <h2 id="his-now-heading" class="his-now__title">En la actualidad</h2>
        </header>

        <div class="his-now__panel">
            <div class="his-now__prose">
                <p>
                    En BUCARELIA, estamos comprometidos con la renovación constante de nuestras siembras. Apostamos por un
                    cultivo sostenible y renovado que garantiza la calidad desde la semilla hasta la cosecha. Utilizamos
                    exclusivamente semillas de calidad certificada y operamos un vivero especializado donde cada planta es
                    cuidadosamente monitoreada bajo los más altos estándares de calidad.
                </p>
                <p>
                    Nos esforzamos por fomentar el conocimiento y asegurar un ambiente de trabajo seguro en nuestras
                    plantaciones. Esto nos permite contar con un equipo de trabajadores comprometidos con el desarrollo
                    integral de nuestra región y la sostenibilidad a largo plazo de nuestras operaciones.
                </p>
            </div>

            <div class="his-uses">
                <h3 class="his-uses__heading">Usos y aplicaciones en la vida diaria</h3>
                <ul class="his-uses__grid" role="list">
                    @foreach ([
                        ['file' => '1.png', 'alt' => 'Aplicaciones de productos Bucarelia 1'],
                        ['file' => '2.png', 'alt' => 'Aplicaciones de productos Bucarelia 2'],
                        ['file' => '3.png', 'alt' => 'Aplicaciones de productos Bucarelia 3'],
                        ['file' => '4.png', 'alt' => 'Aplicaciones de productos Bucarelia 4'],
                    ] as $uso)
                        <li class="his-use-card">
                            <img
                                src="{{ asset('storage/img/img_usos_productos/' . $uso['file']) }}"
                                alt="{{ $uso['alt'] }}"
                                loading="lazy"
                                decoding="async"
                            >
                        </li>
                    @endforeach
                </ul>

                <div class="his-now__actions">
                    <a href="{{ route('productos.productoslist') }}" class="his-cta-primary">
                        <span>Explorar Nuestros Productos</span>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12" />
                            <polyline points="12 5 19 12 12 19" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <dialog id="his-lightbox" closedby="any" aria-labelledby="his-lightbox-title">
        <div class="his-lightbox__bar">
            <h2 id="his-lightbox-title" class="his-lightbox__title">Archivo histórico</h2>
            <button type="button" class="his-lightbox__close" id="his-lightbox-close" autofocus>
                <span>Cerrar</span>
            </button>
        </div>
        <div class="his-lightbox__stage">
            <img id="his-lightbox-img" src="" alt="">
        </div>
    </dialog>
</main>

@include('components.barra-de-contacto')

<script>
    (function () {
        const dialog = document.getElementById('his-lightbox');
        const dialogImg = document.getElementById('his-lightbox-img');
        const dialogTitle = document.getElementById('his-lightbox-title');
        const closeBtn = document.getElementById('his-lightbox-close');
        let lastTrigger = null;

        if (!dialog || !dialogImg || !dialogTitle || !closeBtn) return;

        document.querySelectorAll('[data-lightbox-src]').forEach((btn) => {
            btn.addEventListener('click', () => {
                lastTrigger = btn;
                dialogImg.src = btn.getAttribute('data-lightbox-src') || '';
                const title = btn.getAttribute('data-lightbox-title') || 'Archivo histórico';
                dialogImg.alt = title + ' - Palmas Bucarelia';
                dialogTitle.textContent = title;
                dialog.showModal();
            });
        });

        function closeDialog() {
            if (dialog.open) {
                dialog.close();
            }
        }

        closeBtn.addEventListener('click', closeDialog);

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                closeDialog();
            }
        });

        dialog.addEventListener('close', () => {
            if (lastTrigger) {
                lastTrigger.focus();
                lastTrigger = null;
            }
        });
    })();
</script>
@endsection
