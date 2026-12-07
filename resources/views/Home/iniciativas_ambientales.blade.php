@extends('layouts.plantilla')

@section('meta_description', 'Trabajamos de la mano con el medio ambiente construyendo desarrollo sostenible en la región de Puerto Wilches.')
@section('titulo', 'Bucarelia - Iniciativas Ambientales')

@section('ContainerGlobal')
<style>
    .amb-banner-shell,
    .amb-banner-frame {
        width: 100%;
        height: auto;
        max-height: none;
        margin: 0;
    }

    .amb-banner-frame img {
        display: block;
        width: 100%;
        height: auto;
        max-height: none;
        margin: 0;
        object-fit: cover;
    }

    .amb-page {
        --amb-green-deep: #0b2f13;
        --amb-green: #146c2a;
        --amb-green-dark: #0e4f1e;
        --amb-green-brand: #1b4f22;
        --amb-mint: #f4f9f5;
        --amb-mint-soft: #edf6ef;
        --amb-gold: #eab308;
        --amb-border: rgba(20, 108, 42, 0.14);
        --amb-text: #1f3323;
        --amb-muted: #465d4b;
        background: linear-gradient(180deg, #ffffff 0%, var(--amb-mint) 55%, #ffffff 100%);
        color: var(--amb-text);
        overflow-x: clip;
    }

    .amb-page *,
    .amb-page *::before,
    .amb-page *::after {
        box-sizing: border-box;
    }

    /* Neutralizar reglas globales heredadas de public/css/estilos.css */
    :where(.amb-page) :is(span, a) {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .amb-container {
        inline-size: min(1180px, calc(100% - 2rem));
        margin-inline: auto;
    }

    .amb-intro {
        display: grid;
        justify-items: center;
        text-align: center;
        gap: 0.9rem;
        padding-block: clamp(2.5rem, 5vw, 3.85rem) clamp(1.5rem, 3vw, 2.5rem);
    }

    .amb-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.3rem 0.85rem;
        border-radius: 999px;
        border: 1px solid rgba(20, 108, 42, 0.18);
        background: var(--amb-mint-soft);
        color: var(--amb-green);
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .amb-eyebrow::before {
        content: "";
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: var(--amb-gold);
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
    }

    .amb-title {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(2rem, 1.35rem + 2.1vw, 3.1rem);
        line-height: 1.14;
        letter-spacing: -0.025em;
        color: var(--amb-green-brand);
        text-wrap: balance;
    }

    .amb-lead {
        margin: 0;
        max-inline-size: 62ch;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: clamp(0.96rem, 0.9rem + 0.24vw, 1.08rem);
        line-height: 1.7;
        color: var(--amb-muted);
        text-wrap: pretty;
    }

    .amb-pillars-nav {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.6rem;
        list-style: none;
        margin: 0.4rem 0 0;
        padding: 0;
    }

    .amb-pillar-link {
        display: inline-flex;
        align-items: center;
        min-block-size: 40px;
        padding: 0.45rem 1rem;
        border-radius: 999px;
        border: 1px solid var(--amb-border);
        background: #ffffff;
        color: var(--amb-green-brand);
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 8px 18px -16px rgba(11, 47, 19, 0.42);
        transition: border-color 150ms ease, background-color 150ms ease, transform 150ms ease;
    }

    .amb-pillar-link:hover {
        border-color: var(--amb-green);
        background: var(--amb-mint-soft);
        color: var(--amb-green-dark);
        transform: translateY(-1px);
    }

    .amb-pillar-link:focus-visible {
        outline: 3px solid var(--amb-gold);
        outline-offset: 2px;
    }

    /* Cuadrícula de tarjetas ambientales */
    .amb-cards-sec {
        padding-block: 0.5rem clamp(3rem, 6vw, 4.75rem);
    }

    .amb-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        grid-auto-rows: 1fr;
        gap: clamp(1rem, 2.5vw, 1.5rem);
        align-items: stretch;
    }

    .amb-card {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        block-size: 100%;
        min-inline-size: 0;
        padding: clamp(0.95rem, 2.2vw, 1.2rem);
        border: 1px solid var(--amb-border);
        border-radius: 1.35rem;
        background: #ffffff;
        box-shadow: 0 20px 44px -30px rgba(11, 47, 19, 0.28);
        scroll-margin-top: 6rem;
        transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
    }

    .amb-card:hover {
        transform: translateY(-3px);
        border-color: rgba(20, 108, 42, 0.28);
        box-shadow: 0 26px 50px -28px rgba(11, 47, 19, 0.34);
    }

    .amb-card__media {
        position: relative;
        inline-size: 100%;
        aspect-ratio: 16 / 10;
        border-radius: 0.95rem;
        overflow: hidden;
        background: var(--amb-mint-soft);
        border: 1px solid rgba(20, 108, 42, 0.08);
    }

    .amb-card__media img {
        display: block;
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        transition: transform 240ms ease;
    }

    .amb-card:hover .amb-card__media img {
        transform: scale(1.03);
    }

    .amb-card__tag {
        position: absolute;
        inset-block-start: 0.75rem;
        inset-inline-start: 0.75rem;
        padding: 0.26rem 0.72rem;
        border-radius: 999px;
        background: rgba(11, 47, 19, 0.84);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.72rem;
        font-weight: 600;
    }

    .amb-card__body {
        flex: 1 1 auto;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
        padding-inline: 0.2rem;
        text-align: start;
    }

    .amb-card__title {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(1.18rem, 1.05rem + 0.45vw, 1.42rem);
        line-height: 1.25;
        color: var(--amb-green-brand);
        text-wrap: balance;
    }

    .amb-card__summary {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.94rem;
        line-height: 1.65;
        color: var(--amb-muted);
        text-wrap: pretty;
    }

    /* Disclosure nativo accesible (<details> / <summary>) */
    .amb-more {
        display: grid;
        gap: 0.85rem;
        margin-block-start: 0.25rem;
        padding-block-start: 0.25rem;
    }

    .amb-grid:not(:has(.amb-more[open])) .amb-more {
        margin-block-start: auto;
    }

    .amb-more__btn {
        list-style: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        justify-self: start;
        min-block-size: 44px;
        padding: 0.6rem 1.2rem;
        border-radius: 0.8rem;
        background: #146c2a;
        color: #ffffff !important;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        user-select: none;
        box-shadow: 0 12px 22px -14px rgba(14, 74, 31, 0.72);
        transition: background-color 160ms ease, transform 150ms ease;
    }

    .amb-more__btn::-webkit-details-marker {
        display: none;
    }

    .amb-more__btn::marker {
        content: "";
    }

    .amb-more__btn > span {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
        font-size: inherit;
        font-weight: inherit;
    }

    .amb-more__btn:hover {
        background: #0e4f1e;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    .amb-more__btn:hover > span,
    .amb-more__btn:focus-visible > span {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
    }

    .amb-more__btn:focus-visible {
        outline: 3px solid var(--amb-gold);
        outline-offset: 2px;
    }

    .amb-more__btn svg {
        inline-size: 17px;
        block-size: 17px;
        color: #ffffff;
        transition: transform 180ms ease;
    }

    .amb-more[open] .amb-more__btn svg {
        transform: rotate(180deg);
    }

    .amb-more:not([open]) .amb-more__label-open {
        display: none;
    }

    .amb-more[open] .amb-more__label-closed {
        display: none;
    }

    .amb-more__detail {
        display: grid;
        gap: 0.75rem;
        padding: 0.95rem 1rem;
        border-radius: 0.9rem;
        border: 1px solid rgba(20, 108, 42, 0.14);
        background: var(--amb-mint);
    }

    .amb-more__detail p {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.9rem;
        line-height: 1.66;
        color: #364d3b;
        text-wrap: pretty;
    }

    @media (max-width: 960px) {
        .amb-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .amb-grid {
            grid-template-columns: minmax(0, 1fr);
            grid-auto-rows: auto;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .amb-pillar-link,
        .amb-card,
        .amb-card__media img,
        .amb-more__btn,
        .amb-more__btn svg {
            transition: none;
        }

        .amb-pillar-link:hover,
        .amb-card:hover,
        .amb-card:hover .amb-card__media img,
        .amb-more__btn:hover {
            transform: none;
        }
    }
</style>

<div class="conten_img_portadas amb-banner-shell">
    <div class="img_portada amb-banner-frame">
        <x-section-banner-image name="portada_iniciativas_amb.jpg" alt="Iniciativas Ambientales Bucarelia" class="d-block" fetchpriority="high" />
    </div>
</div>

<main class="amb-page">
    <section class="amb-container amb-intro" aria-labelledby="amb-main-heading">
        <span class="amb-eyebrow">Sostenibilidad Ambiental</span>
        <h1 id="amb-main-heading" class="amb-title">Iniciativas Ambientales</h1>
        <p class="amb-lead">
            Trabajamos de la mano con el medio ambiente construyendo desarrollo sostenible en Puerto Wilches y el Magdalena Medio
            a través de acciones concretas para proteger el agua, aprovechar los residuos y conservar la biodiversidad.
        </p>

        <ul class="amb-pillars-nav" role="list">
            <li><a href="#iniciativa-agua" class="amb-pillar-link">Gestión del Agua</a></li>
            <li><a href="#iniciativa-residuos" class="amb-pillar-link">Gestión de residuos sólidos</a></li>
            <li><a href="#iniciativa-biodiversidad" class="amb-pillar-link">Gestión de la biodiversidad</a></li>
        </ul>
    </section>

    <section class="amb-container amb-cards-sec" aria-label="Programas ambientales Bucarelia">
        <div class="amb-grid">
            <article id="iniciativa-agua" class="amb-card" aria-labelledby="amb-agua-title">
                <div class="amb-card__media">
                    <span class="amb-card__tag">Recurso Hídrico</span>
                    <img
                        src="{{ asset('storage/img/agua.jpg') }}"
                        alt="Gestión sostenible del agua en Palmas Bucarelia"
                        loading="lazy"
                        decoding="async"
                    >
                </div>

                <div class="amb-card__body">
                    <h2 id="amb-agua-title" class="amb-card__title">Gestión del Agua</h2>
                    <p class="amb-card__summary">
                        Estamos comprometidos con la protección y conservación del recurso hídrico. Participamos en proyectos
                        como «Bosques para el Agua» y la red ABC en colaboración con la DWA.
                    </p>

                    <details class="amb-more">
                        <summary class="amb-more__btn">
                            <span class="amb-more__label-closed">Leer más</span>
                            <span class="amb-more__label-open">Leer menos</span>
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </summary>
                        <div class="amb-more__detail">
                            <p>
                                A través de estos proyectos, buscamos preservar este recurso vital mediante la reforestación
                                con especies nativas de la zona y la implementación de estrategias para prevenir la contaminación.
                            </p>
                            <p>
                                El segundo proyecto en el que participamos es la red ABC (Agua, Biodiversidad y Clima), en
                                colaboración con la DWA (Autoridad del Agua en Holanda), corporaciones ambientales y otras
                                entidades. Esta red trabaja de manera conjunta en el proceso «InspiraAgua», que tiene como
                                objetivo principal la protección del recurso hídrico y la gestión sostenible del agua.
                            </p>
                            <p>
                                A través de nuestra participación en estos proyectos, reafirmamos nuestro compromiso con la
                                preservación del agua, reconociendo su importancia vital para el medio ambiente y la comunidad
                                en general.
                            </p>
                        </div>
                    </details>
                </div>
            </article>

            <article id="iniciativa-residuos" class="amb-card" aria-labelledby="amb-residuos-title">
                <div class="amb-card__media">
                    <span class="amb-card__tag">Economía Circular</span>
                    <img
                        src="{{ asset('storage/img/residuos.jpg') }}"
                        alt="Gestión responsable de residuos sólidos en Palmas Bucarelia"
                        loading="lazy"
                        decoding="async"
                    >
                </div>

                <div class="amb-card__body">
                    <h2 id="amb-residuos-title" class="amb-card__title">Gestión de residuos sólidos</h2>
                    <p class="amb-card__summary">
                        Implementamos acciones para reducir plásticos, proporcionando porta-comidas reutilizables y apoyando
                        a recicladores locales.
                    </p>

                    <details class="amb-more">
                        <summary class="amb-more__btn">
                            <span class="amb-more__label-closed">Leer más</span>
                            <span class="amb-more__label-open">Leer menos</span>
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </summary>
                        <div class="amb-more__detail">
                            <p>
                                Además, estamos comprometidos con el apoyo a los recicladores informales de la zona,
                                facilitándoles la recolección de botellas limpias y secas. También nos hemos involucrado en la
                                recolección de tapas para apoyar a niños con cáncer.
                            </p>
                            <p>
                                Con el fin de promover una cultura de reducción y reciclaje, llevamos a cabo campañas de
                                formación dirigidas a nuestros colaboradores. Estas iniciativas tienen como objetivo mejorar la
                                separación en la fuente y reducir la cantidad de residuos generados.
                            </p>
                            <p>
                                Mediante estas acciones, reafirmamos nuestro compromiso con la gestión sostenible de los
                                residuos sólidos y trabajamos día a día para mejorar nuestro impacto ambiental.
                            </p>
                        </div>
                    </details>
                </div>
            </article>

            <article id="iniciativa-biodiversidad" class="amb-card" aria-labelledby="amb-bio-title">
                <div class="amb-card__media">
                    <span class="amb-card__tag">Conservación AVC</span>
                    <img
                        src="{{ asset('storage/img/diversidad.jpg') }}"
                        alt="Conservación de biodiversidad y fauna en Palmas Bucarelia"
                        loading="lazy"
                        decoding="async"
                    >
                </div>

                <div class="amb-card__body">
                    <h2 id="amb-bio-title" class="amb-card__title">Gestión de la biodiversidad</h2>
                    <p class="amb-card__summary">
                        Realizamos estudios de Altos Valores de Conservación para proteger ecosistemas clave y promovemos el
                        rescate de fauna en peligro.
                    </p>

                    <details class="amb-more">
                        <summary class="amb-more__btn">
                            <span class="amb-more__label-closed">Leer más</span>
                            <span class="amb-more__label-open">Leer menos</span>
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </summary>
                        <div class="amb-more__detail">
                            <p>
                                Adelantamos importantes estudios de Altos Valores de Conservación (AVC), los cuales nos han
                                permitido identificar y delimitar nuestras zonas de alto valor de conservación. Estas áreas son
                                protegidas de manera activa por la compañía, garantizando la preservación de su riqueza natural.
                            </p>
                            <p>
                                Además, llevamos a cabo actividades de avistamiento y registro de fauna en estas zonas,
                                contribuyendo al monitoreo y conservación de la biodiversidad local. En un esfuerzo por proteger
                                y preservar la vida silvestre, hemos participado en el rescate de animales en peligro.
                            </p>
                            <p>
                                Estas acciones reflejan nuestro compromiso con la protección y conservación del medio ambiente y
                                la biodiversidad.
                            </p>
                        </div>
                    </details>
                </div>
            </article>
        </div>
    </section>
</main>

@include('components.barra-de-contacto')
@endsection
