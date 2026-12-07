@extends('layouts.plantilla')

@section('meta_description', 'Conoce nuestra Política de Atención al Cliente, canales PQRS y lineamientos de respuesta en Palmas Oleaginosas Bucarelia S.A.S.')
@section('titulo', 'Bucarelia - Política de Atención al Cliente')

@section('ContainerGlobal')
<style>
    .pac-banner-shell,
    .pac-banner-frame {
        width: 100%;
        height: auto;
        max-height: none;
        margin: 0;
    }

    .pac-banner-frame img {
        display: block;
        width: 100%;
        height: auto;
        max-height: none;
        margin: 0;
        object-fit: cover;
    }

    .pac-page {
        --pac-green-deep: #0b2f13;
        --pac-green: #146c2a;
        --pac-green-dark: #0e4f1e;
        --pac-green-brand: #1b4f22;
        --pac-mint: #f4f9f5;
        --pac-mint-soft: #edf6ef;
        --pac-gold: #eab308;
        --pac-cream: #fefce8;
        --pac-border: rgba(20, 108, 42, 0.14);
        --pac-text: #1f3323;
        --pac-muted: #465d4b;
        background: linear-gradient(180deg, #ffffff 0%, var(--pac-mint) 52%, #ffffff 100%);
        color: var(--pac-text);
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        overflow-x: clip;
    }

    .pac-page *,
    .pac-page *::before,
    .pac-page *::after {
        box-sizing: border-box;
    }

    /* Neutraliza reglas globales heredadas de public/css/estilos.css */
    :where(.pac-page) :is(span, a) {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .pac-sr-only:where(:not(:focus-within, :active)) {
        position: absolute !important;
        clip-path: inset(50%) !important;
        overflow: hidden !important;
        width: 1px !important;
        height: 1px !important;
        margin: -1px !important;
        padding: 0 !important;
        border: 0 !important;
        white-space: nowrap !important;
    }

    .pac-container {
        inline-size: min(1180px, calc(100% - 2rem));
        margin-inline: auto;
    }

    #canales,
    #lineamientos,
    #documentos {
        scroll-margin-top: 6.5rem;
    }

    .pac-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.3rem 0.85rem;
        border-radius: 999px;
        border: 1px solid rgba(20, 108, 42, 0.18);
        background: var(--pac-mint-soft);
        color: var(--pac-green);
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .pac-eyebrow::before {
        content: "";
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: var(--pac-gold);
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
        flex-shrink: 0;
    }

    /* Encabezado introductorio */
    .pac-intro {
        display: grid;
        justify-items: center;
        text-align: center;
        gap: 0.95rem;
        padding-block: clamp(2.5rem, 5vw, 3.85rem) clamp(1.75rem, 3.5vw, 2.75rem);
    }

    .pac-title {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(2rem, 1.35rem + 2.1vw, 3.1rem);
        line-height: 1.14;
        letter-spacing: -0.025em;
        color: var(--pac-green-brand);
        text-wrap: balance;
    }

    .pac-lead {
        margin: 0;
        max-inline-size: 62ch;
        font-size: clamp(0.96rem, 0.9rem + 0.24vw, 1.08rem);
        line-height: 1.7;
        color: var(--pac-muted);
        text-wrap: pretty;
    }

    .pac-quick-list {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.6rem;
        list-style: none;
        margin: 0.35rem 0 0;
        padding: 0;
    }

    .pac-quick-link {
        display: inline-flex;
        align-items: center;
        min-block-size: 44px;
        padding: 0.45rem 1.05rem;
        border-radius: 999px;
        border: 1px solid var(--pac-border);
        background: #ffffff;
        color: var(--pac-green-brand);
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 8px 18px -16px rgba(11, 47, 19, 0.42);
        transition: border-color 150ms ease, background-color 150ms ease, transform 150ms ease;
    }

    .pac-quick-link:hover {
        border-color: var(--pac-green);
        background: var(--pac-mint-soft);
        color: var(--pac-green-dark);
        transform: translateY(-1px);
    }

    .pac-quick-link:focus-visible {
        outline: 3px solid var(--pac-gold);
        outline-offset: 2px;
    }

    /* Sección 1: Canales de atención */
    .pac-section {
        padding-block: clamp(1.5rem, 3.5vw, 2.75rem) clamp(2.5rem, 5vw, 3.75rem);
    }

    .pac-section--tinted {
        border-block: 1px solid rgba(20, 108, 42, 0.08);
        background: linear-gradient(180deg, rgba(237, 246, 239, 0.55) 0%, rgba(244, 249, 245, 0.9) 100%);
        padding-block: clamp(2.75rem, 5vw, 4rem);
    }

    .pac-channels-layout {
        display: grid;
        grid-template-columns: minmax(0, 0.92fr) minmax(0, 1.38fr);
        gap: clamp(1.5rem, 3.5vw, 2.75rem);
        align-items: start;
    }

    .pac-channels-aside {
        position: sticky;
        inset-block-start: 6.5rem;
        display: grid;
        gap: 1.15rem;
    }

    .pac-section-head {
        display: grid;
        gap: 0.7rem;
        text-align: start;
    }

    .pac-section-head--centered {
        justify-items: center;
        text-align: center;
        margin-block-end: clamp(1.5rem, 3vw, 2.25rem);
    }

    .pac-section-title {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(1.5rem, 1.2rem + 1.15vw, 2.1rem);
        line-height: 1.2;
        letter-spacing: -0.02em;
        color: var(--pac-green-brand);
        text-wrap: balance;
    }

    .pac-section-desc {
        margin: 0;
        max-inline-size: 56ch;
        font-size: 0.96rem;
        line-height: 1.68;
        color: var(--pac-muted);
        text-wrap: pretty;
    }

    .pac-commitment-card {
        display: grid;
        gap: 0.65rem;
        padding: clamp(1.15rem, 2.4vw, 1.45rem);
        border: 1px solid rgba(20, 108, 42, 0.16);
        border-inline-start: 4px solid var(--pac-green);
        border-radius: 1.15rem;
        background: #ffffff;
        box-shadow: 0 18px 38px -28px rgba(11, 47, 19, 0.28);
    }

    .pac-commitment-card__label {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: var(--pac-green);
    }

    .pac-commitment-card__label svg {
        inline-size: 16px;
        block-size: 16px;
        flex-shrink: 0;
    }

    .pac-commitment-card p {
        margin: 0;
        font-size: 0.91rem;
        line-height: 1.68;
        color: var(--pac-text);
        text-wrap: pretty;
    }

    .pac-channel-list {
        display: grid;
        gap: 1rem;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .pac-channel-item {
        min-inline-size: 0;
    }

    .pac-channel-card {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr);
        gap: 1.05rem;
        align-items: start;
        padding: clamp(1.05rem, 2.2vw, 1.35rem);
        border: 1px solid var(--pac-border);
        border-radius: 1.2rem;
        background: #ffffff;
        box-shadow: 0 18px 36px -30px rgba(11, 47, 19, 0.28);
        transition: transform 180ms ease, border-color 180ms ease, box-shadow 180ms ease;
    }

    .pac-channel-card:hover {
        transform: translateY(-2px);
        border-color: rgba(20, 108, 42, 0.28);
        box-shadow: 0 24px 44px -28px rgba(11, 47, 19, 0.34);
    }

    .pac-channel-icon {
        display: grid;
        place-items: center;
        inline-size: 48px;
        block-size: 48px;
        border-radius: 0.9rem;
        border: 1px solid rgba(20, 108, 42, 0.14);
        background: var(--pac-mint-soft);
        color: var(--pac-green);
        flex-shrink: 0;
    }

    .pac-channel-icon svg {
        inline-size: 22px;
        block-size: 22px;
        display: block;
    }

    .pac-channel-body {
        display: grid;
        gap: 0.4rem;
        min-inline-size: 0;
        text-align: start;
    }

    .pac-channel-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
    }

    .pac-channel-num {
        display: inline-flex;
        align-items: center;
        padding: 0.18rem 0.62rem;
        border-radius: 999px;
        background: var(--pac-cream);
        border: 1px solid rgba(234, 179, 8, 0.35);
        color: #7c5800;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .pac-channel-title {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-weight: 700;
        font-size: clamp(1.04rem, 0.98rem + 0.25vw, 1.16rem);
        line-height: 1.3;
        color: var(--pac-green-brand);
        text-wrap: balance;
    }

    .pac-channel-desc {
        margin: 0;
        max-inline-size: 64ch;
        font-size: 0.93rem;
        line-height: 1.66;
        color: var(--pac-muted);
        text-wrap: pretty;
    }

    /* Sección 2: Lineamientos de igual ancho y alto */
    .pac-guidelines-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        grid-auto-rows: 1fr;
        gap: clamp(1rem, 2.4vw, 1.45rem);
        align-items: stretch;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .pac-guideline-item {
        min-inline-size: 0;
        display: flex;
    }

    .pac-guideline-card {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        inline-size: 100%;
        block-size: 100%;
        min-inline-size: 0;
        padding: clamp(1.2rem, 2.4vw, 1.55rem);
        border: 1px solid var(--pac-border);
        border-radius: 1.3rem;
        background: #ffffff;
        box-shadow: 0 20px 42px -30px rgba(11, 47, 19, 0.26);
        transition: transform 180ms ease, border-color 180ms ease, box-shadow 180ms ease;
    }

    .pac-guideline-card:hover {
        transform: translateY(-3px);
        border-color: rgba(20, 108, 42, 0.28);
        box-shadow: 0 26px 48px -28px rgba(11, 47, 19, 0.32);
    }

    .pac-guideline-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .pac-guideline-icon {
        display: grid;
        place-items: center;
        inline-size: 46px;
        block-size: 46px;
        border-radius: 0.85rem;
        background: var(--pac-mint-soft);
        border: 1px solid rgba(20, 108, 42, 0.14);
        color: var(--pac-green);
        flex-shrink: 0;
    }

    .pac-guideline-icon svg {
        inline-size: 22px;
        block-size: 22px;
        display: block;
    }

    .pac-guideline-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.24rem 0.72rem;
        border-radius: 999px;
        background: var(--pac-cream);
        border: 1px solid rgba(234, 179, 8, 0.35);
        color: #7c5800;
        font-size: 0.72rem;
        font-weight: 700;
        line-height: 1.25;
    }

    .pac-guideline-title {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(1.12rem, 1.04rem + 0.3vw, 1.26rem);
        line-height: 1.25;
        color: var(--pac-green-brand);
        text-wrap: balance;
    }

    .pac-guideline-desc {
        margin: 0;
        font-size: 0.93rem;
        line-height: 1.66;
        color: var(--pac-muted);
        text-wrap: pretty;
    }

    /* Sección 3: Cierre y CTA a /ver-documentos */
    .pac-cta-sec {
        padding-block: clamp(2.5rem, 5vw, 3.75rem) clamp(3.25rem, 6vw, 4.75rem);
    }

    .pac-cta-card {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) auto;
        gap: clamp(1.25rem, 3vw, 2.25rem);
        align-items: center;
        padding: clamp(1.4rem, 3.2vw, 2.25rem);
        border: 1px solid rgba(20, 108, 42, 0.18);
        border-radius: 1.45rem;
        background:
            radial-gradient(480px 200px at 96% 12%, rgba(234, 179, 8, 0.14), transparent 72%),
            linear-gradient(135deg, #ffffff 0%, var(--pac-mint) 100%);
        box-shadow: 0 24px 48px -32px rgba(11, 47, 19, 0.32);
    }

    .pac-cta-content {
        display: grid;
        justify-items: start;
        gap: 0.75rem;
        text-align: start;
        min-inline-size: 0;
    }

    .pac-cta-title {
        margin: 0;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-weight: 800;
        font-size: clamp(1.35rem, 1.15rem + 0.8vw, 1.75rem);
        line-height: 1.22;
        color: var(--pac-green-brand);
        text-wrap: balance;
    }

    .pac-cta-desc {
        margin: 0;
        max-inline-size: 66ch;
        font-size: 0.94rem;
        line-height: 1.68;
        color: var(--pac-muted);
        text-wrap: pretty;
    }

    .pac-cta-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
    }

    .pac-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        min-block-size: 46px;
        padding: 0.72rem 1.6rem;
        border-radius: 999px;
        border: 1px solid #146c2a;
        background: #146c2a;
        background-color: #146c2a;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        font-size: 0.95rem;
        font-weight: 700;
        line-height: 1.2;
        text-decoration: none;
        box-shadow: 0 14px 28px -18px rgba(20, 108, 42, 0.75);
        transition: background-color 160ms ease, transform 160ms ease, box-shadow 160ms ease;
    }

    .pac-btn-primary > span,
    .pac-btn-primary svg {
        color: #ffffff !important;
        font-size: inherit;
        font-weight: inherit;
    }

    .pac-btn-primary svg {
        inline-size: 18px;
        block-size: 18px;
        flex-shrink: 0;
        transition: transform 160ms ease;
    }

    .pac-btn-primary:hover,
    .pac-btn-primary:focus-visible {
        background: #0e4f1e;
        background-color: #0e4f1e;
        border-color: #0e4f1e;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 18px 34px -18px rgba(14, 79, 30, 0.85);
    }

    .pac-btn-primary:hover svg {
        transform: translateX(3px);
    }

    .pac-btn-primary:focus-visible {
        outline: 3px solid var(--pac-gold);
        outline-offset: 3px;
    }

    @media (max-width: 960px) {
        .pac-channels-layout {
            grid-template-columns: minmax(0, 1fr);
        }

        .pac-channels-aside {
            position: static;
        }

        .pac-guidelines-grid {
            grid-template-columns: minmax(0, 1fr);
            grid-auto-rows: auto;
        }

        .pac-cta-card {
            grid-template-columns: minmax(0, 1fr);
        }

        .pac-cta-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 560px) {
        .pac-channel-card {
            grid-template-columns: minmax(0, 1fr);
        }

        .pac-btn-primary {
            inline-size: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .pac-quick-link,
        .pac-channel-card,
        .pac-guideline-card,
        .pac-btn-primary,
        .pac-btn-primary svg {
            transition: none;
        }

        .pac-quick-link:hover,
        .pac-channel-card:hover,
        .pac-guideline-card:hover,
        .pac-btn-primary:hover,
        .pac-btn-primary:hover svg {
            transform: none;
        }
    }
</style>

<div class="conten_img_portadas pac-banner-shell">
    <div class="img_portada pac-banner-frame">
        <x-section-banner-image name="portada_atencion_cliente.jpg" alt="Portada Política de Atención al Cliente Bucarelia" class="d-block" />
    </div>
</div>

<main class="pac-page">
    <section class="pac-container pac-intro" aria-labelledby="pac-main-heading">
        <span class="pac-eyebrow">Compromiso con nuestras partes interesadas</span>
        <h1 id="pac-main-heading" class="pac-title">Política de Atención al Cliente</h1>
        <p class="pac-lead">
            En Palmas Oleaginosas Bucarelia, estamos comprometidos con la satisfacción y atención de nuestras partes interesadas.
            Por ello, hemos establecido diversos canales de atención para recibir y gestionar sus Peticiones, Quejas, Reclamos y Sugerencias (PQRS).
        </p>

        <nav aria-label="Secciones de la política">
            <ul class="pac-quick-list">
                <li><a href="#canales" class="pac-quick-link">Canales de atención</a></li>
                <li><a href="#lineamientos" class="pac-quick-link">Lineamientos de respuesta</a></li>
                <li><a href="#documentos" class="pac-quick-link">Documentos al público</a></li>
            </ul>
        </nav>
    </section>

    <section id="canales" class="pac-container pac-section" aria-labelledby="pac-channels-heading">
        <div class="pac-channels-layout">
            <div class="pac-channels-aside">
                <div class="pac-section-head">
                    <span class="pac-eyebrow">Recepción de PQRS</span>
                    <h2 id="pac-channels-heading" class="pac-section-title">Canales de atención disponibles</h2>
                    <p class="pac-section-desc">
                        A continuación, detallamos nuestros canales de atención habilitados para recibir y gestionar sus solicitudes.
                    </p>
                </div>

                <div class="pac-commitment-card">
                    <span class="pac-commitment-card__label">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 12l2 2 4-4" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>
                        Nuestro compromiso
                    </span>
                    <p>
                        En Palmas Oleaginosas Bucarelia, nos comprometemos a gestionar de manera oportuna y efectiva todas las PQRS
                        recibidas a través de nuestros canales de atención. Valoramos la retroalimentación de nuestros grupos de interés
                        y trabajamos continuamente para mejorar nuestros procesos y servicios en función de sus necesidades y expectativas.
                    </p>
                </div>
            </div>

            <ol class="pac-channel-list" role="list">
                <li class="pac-channel-item">
                    <article class="pac-channel-card" aria-labelledby="pac-ch-1">
                        <span class="pac-channel-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                                <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                            </svg>
                        </span>
                        <div class="pac-channel-body">
                            <div class="pac-channel-meta">
                                <span class="pac-channel-num">Canal 01</span>
                                <h3 id="pac-ch-1" class="pac-channel-title">Buzones</h3>
                            </div>
                            <p class="pac-channel-desc">
                                Ubicados en nuestras instalaciones de sede en Bucaramanga, así como en nuestras plantaciones y planta extractora.
                                Estos buzones están disponibles para que puedan dejar sus PQRS de manera física en cualquier momento.
                            </p>
                        </div>
                    </article>
                </li>

                <li class="pac-channel-item">
                    <article class="pac-channel-card" aria-labelledby="pac-ch-2">
                        <span class="pac-channel-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M2 12h20" />
                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                            </svg>
                        </span>
                        <div class="pac-channel-body">
                            <div class="pac-channel-meta">
                                <span class="pac-channel-num">Canal 02</span>
                                <h3 id="pac-ch-2" class="pac-channel-title">Página web</h3>
                            </div>
                            <p class="pac-channel-desc">
                                Nuestro sitio web cuenta con un formulario de contacto específico para recibir PQRS. Los usuarios pueden completar
                                este formulario en línea para enviarnos sus comentarios, sugerencias o reclamos de manera rápida y sencilla.
                            </p>
                        </div>
                    </article>
                </li>

                <li class="pac-channel-item">
                    <article class="pac-channel-card" aria-labelledby="pac-ch-3">
                        <span class="pac-channel-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                            </svg>
                        </span>
                        <div class="pac-channel-body">
                            <div class="pac-channel-meta">
                                <span class="pac-channel-num">Canal 03</span>
                                <h3 id="pac-ch-3" class="pac-channel-title">Línea de atención de WhatsApp</h3>
                            </div>
                            <p class="pac-channel-desc">
                                Hemos habilitado una línea de WhatsApp exclusiva para la atención de PQRS. Los usuarios pueden enviarnos un mensaje
                                a este número para comunicar sus inquietudes y recibir una pronta respuesta por parte de nuestro equipo de atención al usuario.
                            </p>
                        </div>
                    </article>
                </li>

                <li class="pac-channel-item">
                    <article class="pac-channel-card" aria-labelledby="pac-ch-4">
                        <span class="pac-channel-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                        </span>
                        <div class="pac-channel-body">
                            <div class="pac-channel-meta">
                                <span class="pac-channel-num">Canal 04</span>
                                <h3 id="pac-ch-4" class="pac-channel-title">Vía telefónica</h3>
                            </div>
                            <p class="pac-channel-desc">
                                Nuestras partes interesadas pueden comunicarse con nuestro equipo de atención al usuario a través de nuestra línea
                                telefónica dedicada. Estaremos disponibles para atender cualquier consulta o solicitud de información relacionada
                                con nuestras operaciones y servicios.
                            </p>
                        </div>
                    </article>
                </li>

                <li class="pac-channel-item">
                    <article class="pac-channel-card" aria-labelledby="pac-ch-5">
                        <span class="pac-channel-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </span>
                        <div class="pac-channel-body">
                            <div class="pac-channel-meta">
                                <span class="pac-channel-num">Canal 05</span>
                                <h3 id="pac-ch-5" class="pac-channel-title">Atención personalizada</h3>
                            </div>
                            <p class="pac-channel-desc">
                                Nuestros colaboradores designados para la atención al público están disponibles para recibir a los usuarios personalmente
                                en nuestras instalaciones. Ellos estarán capacitados para brindar asistencia y resolver cualquier inquietud que pueda surgir.
                            </p>
                        </div>
                    </article>
                </li>
            </ol>
        </div>
    </section>

    <section id="lineamientos" class="pac-section pac-section--tinted" aria-labelledby="pac-guidelines-heading">
        <div class="pac-container">
            <div class="pac-section-head pac-section-head--centered">
                <span class="pac-eyebrow">Estándares de atención</span>
                <h2 id="pac-guidelines-heading" class="pac-section-title">Lineamientos para una atención adecuada</h2>
                <p class="pac-section-desc">
                    Para garantizar una atención adecuada, hemos establecido los siguientes lineamientos:
                </p>
            </div>

            <ol class="pac-guidelines-grid" role="list">
                <li class="pac-guideline-item">
                    <article class="pac-guideline-card" aria-labelledby="pac-guide-1">
                        <div class="pac-guideline-top">
                            <span class="pac-guideline-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </span>
                            <span class="pac-guideline-pill">8 a 15 días hábiles</span>
                        </div>
                        <h3 id="pac-guide-1" class="pac-guideline-title">1. Tiempo de respuesta</h3>
                        <p class="pac-guideline-desc">
                            Dependiendo del tipo de PQRS, el tiempo de respuesta oscilará entre 8 y 15 días hábiles. Este plazo nos permite realizar
                            una investigación exhaustiva y brindar una respuesta completa y satisfactoria a cada solicitud recibida.
                        </p>
                    </article>
                </li>

                <li class="pac-guideline-item">
                    <article class="pac-guideline-card" aria-labelledby="pac-guide-2">
                        <div class="pac-guideline-top">
                            <span class="pac-guideline-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m22 2-7 20-4-9-9-4Z" />
                                    <path d="M22 2 11 13" />
                                </svg>
                            </span>
                            <span class="pac-guideline-pill">Canal preferido</span>
                        </div>
                        <h3 id="pac-guide-2" class="pac-guideline-title">2. Canal de respuesta</h3>
                        <p class="pac-guideline-desc">
                            Las respuestas a las PQRS se darán a través del mismo canal utilizado para su radicación. En caso de que el usuario haya
                            manifestado un canal de preferencia en el formulario de diligenciamiento, la respuesta se enviará por ese medio.
                            Nos comprometemos a utilizar el canal más adecuado para garantizar una comunicación efectiva con nuestros usuarios.
                        </p>
                    </article>
                </li>

                <li class="pac-guideline-item">
                    <article class="pac-guideline-card" aria-labelledby="pac-guide-3">
                        <div class="pac-guideline-top">
                            <span class="pac-guideline-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                    <path d="m9 12 2 2 4-4" />
                                </svg>
                            </span>
                            <span class="pac-guideline-pill">Confidencialidad</span>
                        </div>
                        <h3 id="pac-guide-3" class="pac-guideline-title">3. Anonimato</h3>
                        <p class="pac-guideline-desc">
                            En Palmas Oleaginosas Bucarelia, respetamos la privacidad y el anonimato de nuestros usuarios. Si un usuario desea mantener
                            su identidad en reserva al presentar una PQRS, garantizamos que se mantendrá el anonimato durante todo el proceso de atención.
                            La confidencialidad de la información personal es de suma importancia para nosotros.
                        </p>
                    </article>
                </li>
            </ol>
        </div>
    </section>

    <section id="documentos" class="pac-container pac-cta-sec" aria-labelledby="pac-closing-heading">
        <div class="pac-cta-card">
            <div class="pac-cta-content">
                <span class="pac-eyebrow">Transparencia institucional</span>
                <h2 id="pac-closing-heading" class="pac-cta-title">Gestión transparente, eficiente y confiable</h2>
                <p class="pac-cta-desc">
                    Estos lineamientos están diseñados para asegurar una gestión transparente, eficiente y confiable de las PQRS recibidas.
                    En Palmas Oleaginosas Bucarelia, valoramos la retroalimentación de nuestras partes interesadas y nos esforzamos por mantener
                    altos estándares de calidad en nuestro servicio de atención al cliente.
                </p>
            </div>

            <div class="pac-cta-actions">
                <a href="{{ route('documentos') }}" class="pac-btn-primary">
                    <span>Ver más</span>
                    <span class="pac-sr-only"> sobre documentos al público</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m13 6 6 6-6 6" />
                    </svg>
                </a>
            </div>
        </div>
    </section>
</main>

@include('components.barra-de-contacto')
@endsection
