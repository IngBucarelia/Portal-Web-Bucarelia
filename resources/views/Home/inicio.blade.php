@extends('layouts.plantilla')

@section('meta_description', 'Palmas de aceite, como las que se pueden extraer de los suelos de Bucarelia, te dan la sensación de maravilla al probar su sabor.')

@section('titulo', 'Bucarelia-inicio')

@section('ContainerGlobal')
@php
    $slidesCount = $slides->count();
    $heroFallbackImg = asset('storage/img/descripcion_act.jpg');
    $clima = $clima ?? app(\App\Services\WeatherService::class)->getPlantationWeather();
@endphp

<style>
    /* =========================================================
       HOME BUCARELIA · REDISEÑO
       Paleta y lenguaje visual alineados con la página de Noticias
       (verdes institucionales, dorado y tarjetas limpias).
       La tipografía base del sitio se conserva tal cual.
       ========================================================= */
    .buc-home {
        --buc-green-950: #082a10;
        --buc-green-900: #0a3113;
        --buc-green-800: #0e4a1f;
        --buc-green-700: #114d1d;
        --buc-green-600: #146c2a;
        --buc-green-550: #17612c;
        --buc-green-500: #1b8a3a;
        --buc-gold: #eab308;
        --buc-ink: #122917;
        --buc-ink-strong: #0e2a14;
        --buc-ink-soft: #48614d;
        --buc-surface: #ffffff;
        --buc-surface-soft: #f4f8f5;
        --buc-mint: #eef7f0;
        --buc-border: rgba(16, 62, 24, 0.11);
        --buc-shadow-soft: 0 12px 28px -22px rgba(8, 36, 14, 0.35);
        --buc-shadow-card: 0 24px 56px -34px rgba(10, 42, 16, 0.26);
        position: relative;
        background: var(--buc-surface-soft);
        color: var(--buc-ink);
        overflow-x: clip;
    }

    .buc-home *,
    .buc-home *::before,
    .buc-home *::after {
        box-sizing: border-box;
    }

    /* Neutralizar reglas globales heredadas de public/css/estilos.css */
    :where(.buc-home) span,
    :where(.buc-home) a {
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    :where(.buc-home) a {
        text-decoration: none;
    }

    :where(.buc-home) h1 {
        margin: 0;
        text-align: inherit;
    }

    :where(.buc-home) ul {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .buc-home :is(a, button):focus-visible {
        outline: 3px solid var(--buc-gold);
        outline-offset: 3px;
    }

    /* ===== BOTONES Y ETIQUETAS ===== */
    .buc-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.55rem;
        min-block-size: 48px;
        padding: 0.72rem 1.35rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 0.9rem;
        background: var(--buc-green-600);
        color: #ffffff !important;
        font-size: 0.94rem;
        font-weight: 700;
        line-height: 1.2;
        text-align: center;
        text-decoration: none;
        box-shadow: 0 14px 28px -16px rgba(8, 52, 20, 0.8);
        transition: background-color 180ms ease, transform 180ms ease, box-shadow 180ms ease;
        cursor: pointer;
    }

    .buc-btn > span,
    .buc-btn svg,
    .buc-btn > span * {
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
        font-size: inherit;
    }

    .buc-btn svg {
        inline-size: 17px;
        block-size: 17px;
        flex-shrink: 0;
        stroke: #ffffff;
        transition: transform 180ms ease;
    }

    .buc-btn:hover {
        background: var(--buc-green-550);
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 20px 34px -16px rgba(8, 52, 20, 0.9);
    }

    .buc-btn:hover svg {
        transform: translateX(3px);
    }

    .buc-btn:focus-visible {
        color: #ffffff !important;
        outline: 3px solid var(--buc-gold);
        outline-offset: 3px;
    }

    .buc-btn--alt {
        background: var(--buc-green-550);
        border-color: rgba(255, 255, 255, 0.3);
    }

    .buc-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.3rem 0.85rem;
        border-radius: 999px;
        border: 1px solid rgba(20, 108, 42, 0.16);
        background: #edf7ef;
        color: var(--buc-green-600);
        font-size: 0.74rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        line-height: 1.3;
        text-transform: uppercase;
    }

    .buc-eyebrow::before {
        content: "";
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: var(--buc-gold);
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
        flex-shrink: 0;
    }

    .buc-eyebrow--dark {
        background: rgba(255, 255, 255, 0.11);
        border-color: rgba(255, 255, 255, 0.22);
        color: #dcfce7;
    }

    .buc-section-title {
        margin: 0;
        color: #0f5f22;
        font-size: clamp(1.85rem, 1.35rem + 1.5vw, 2.65rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.12;
        text-wrap: balance;
    }

    /* ===== HERO CON ESCENARIO 3D ===== */
    .buc-hero {
        position: relative;
        isolation: isolate;
        overflow: clip;
        padding: clamp(7.5rem, 10vw, 9.25rem) clamp(1rem, 3vw, 2rem) clamp(3.75rem, 6vw, 5.5rem);
        background:
            radial-gradient(640px 280px at 14% 8%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(680px 340px at 88% 88%, rgba(74, 222, 128, 0.13), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 54%, #0c3915 100%);
        color: #ffffff;
    }

    .buc-hero__backdrop {
        position: absolute;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .buc-hero__orb {
        position: absolute;
        border-radius: 50%;
    }

    .buc-hero__orb--gold {
        inline-size: 440px;
        block-size: 440px;
        inset-block-start: -190px;
        inset-inline-start: -140px;
        background: radial-gradient(circle, rgba(234, 179, 8, 0.22), transparent 66%);
    }

    .buc-hero__orb--green {
        inline-size: 560px;
        block-size: 560px;
        inset-inline-end: -180px;
        inset-block-end: -260px;
        background: radial-gradient(circle, rgba(74, 222, 128, 0.2), transparent 68%);
    }

    .buc-hero__grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255, 255, 255, 0.055) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, 0.055) 1px, transparent 1px);
        background-size: 58px 58px;
        -webkit-mask-image: radial-gradient(ellipse 70% 78% at 62% 42%, #000 10%, transparent 72%);
        mask-image: radial-gradient(ellipse 70% 78% at 62% 42%, #000 10%, transparent 72%);
    }

    .buc-hero__inner {
        position: relative;
        z-index: 1;
        inline-size: min(1180px, 100%);
        margin-inline: auto;
        display: grid;
        grid-template-columns: minmax(0, 1.02fr) minmax(0, 0.98fr);
        align-items: center;
        gap: clamp(2.25rem, 5vw, 4.25rem);
    }

    .buc-hero__copy {
        display: grid;
        justify-items: start;
        gap: 1.15rem;
        min-inline-size: 0;
    }

    .buc-hero__title {
        display: grid;
        gap: 0.05em;
        margin: 0;
        color: #ffffff;
        font-size: clamp(2.05rem, 1.25rem + 2.6vw, 3.2rem);
        line-height: 1.06;
        letter-spacing: -0.03em;
        text-align: start;
        text-wrap: balance;
    }

    .buc-hero__title-light {
        color: rgba(255, 255, 255, 0.94);
        font-weight: 300;
    }

    .buc-hero__title-strong {
        color: #ffffff;
        font-weight: 800;
    }

    .buc-hero__tagline {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        margin: 0;
        color: var(--buc-gold);
        font-size: clamp(1.02rem, 0.85rem + 0.5vw, 1.3rem);
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .buc-hero__tagline::before {
        content: "";
        inline-size: 30px;
        block-size: 3px;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--buc-gold), rgba(234, 179, 8, 0.25));
        flex-shrink: 0;
    }

    .buc-hero__lead {
        margin: 0;
        max-inline-size: 48ch;
        color: rgba(226, 248, 231, 0.88);
        font-size: clamp(0.98rem, 0.92rem + 0.28vw, 1.08rem);
        line-height: 1.68;
        text-wrap: pretty;
    }

    .buc-hero__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-block-start: 0.45rem;
    }

    .buc-hero__stage {
        position: relative;
        justify-self: end;
        inline-size: 100%;
        max-inline-size: 560px;
        perspective: 1500px;
        perspective-origin: 58% 42%;
    }

    .buc-hero-stage__frame {
        --base-rx: 4deg;
        --base-ry: -10deg;
        position: relative;
        transform-style: preserve-3d;
        transform:
            rotateX(calc(var(--base-rx) + var(--tilt-x, 0deg)))
            rotateY(calc(var(--base-ry) + var(--tilt-y, 0deg)));
        transition: transform 650ms cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }

    .buc-hero__stage.is-tilting .buc-hero-stage__frame {
        transition: transform 110ms linear;
    }

    .buc-hero-stage__layer {
        position: absolute;
        border-radius: 1.8rem;
        pointer-events: none;
    }

    .buc-hero-stage__layer--a {
        inset: -5% -5% 10% 9%;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: linear-gradient(145deg, rgba(234, 179, 8, 0.2), rgba(20, 108, 42, 0.18) 48%, rgba(255, 255, 255, 0.04));
        box-shadow: 0 30px 60px -30px rgba(0, 0, 0, 0.55);
        transform: translateZ(-110px) rotate(-5deg);
    }

    .buc-hero-stage__layer--b {
        inset: 9% 8% -7% -4%;
        border: 1px solid rgba(255, 255, 255, 0.14);
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.12), rgba(20, 108, 42, 0.35) 55%, rgba(6, 28, 12, 0.55));
        box-shadow: 0 34px 70px -34px rgba(0, 0, 0, 0.65);
        transform: translateZ(-55px) rotate(3.5deg);
    }

    .buc-hero-card {
        position: relative;
        z-index: 1;
        inline-size: 100%;
        aspect-ratio: 4 / 3;
        overflow: hidden;
        isolation: isolate;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 1.6rem;
        background: radial-gradient(ellipse at 50% 45%, #163d21 0%, #0b2212 60%, #061209 100%);
        box-shadow:
            0 44px 90px -34px rgba(0, 9, 3, 0.85),
            0 20px 38px -20px rgba(0, 0, 0, 0.55),
            inset 0 1px 0 rgba(255, 255, 255, 0.24);
        transform: translateZ(30px);
    }

    .buc-hero-card::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 5;
        border-radius: inherit;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.14) 0%, transparent 32%);
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08);
        opacity: 0.75;
        pointer-events: none;
    }

    .buc-hero-carousel {
        position: absolute;
        inset: 0;
        overflow: hidden;
    }

    .buc-hero-carousel,
    .buc-hero-carousel .carousel-inner,
    .buc-hero-carousel .carousel-item {
        inline-size: 100% !important;
        max-inline-size: 100% !important;
        block-size: 100% !important;
        max-block-size: none !important;
        margin: 0;
    }

    .buc-hero-carousel .carousel-inner,
    .buc-hero-carousel .carousel-item {
        position: relative;
        overflow: hidden;
    }

    .buc-hero-carousel .carousel-item {
        width: 100% !important;
    }

    .buc-hero-slide {
        position: relative;
        inline-size: 100%;
        block-size: 100%;
        overflow: hidden;
        background: transparent;
    }

    .buc-hero-card > .buc-hero-slide {
        position: absolute;
        inset: 0;
    }

    .buc-hero-media {
        position: absolute;
        inset: 0;
        display: block;
        inline-size: 100%;
        block-size: 100%;
        max-inline-size: none;
        object-fit: contain;
        object-position: center;
    }

    .buc-hero-slide::after {
        content: "";
        position: absolute;
        inset: 0;
        z-index: 1;
        background: linear-gradient(180deg, rgba(6, 18, 9, 0.1) 0%, rgba(6, 18, 9, 0) 32%, rgba(6, 18, 9, 0) 64%, rgba(6, 18, 9, 0.34) 100%);
        pointer-events: none;
    }

    .buc-hero-slide__caption {
        position: absolute;
        inset-block-end: 1rem;
        inset-inline-start: 1rem;
        z-index: 2;
        display: grid;
        gap: 0.25rem;
        inline-size: fit-content;
        max-inline-size: min(78%, 360px);
        padding: 0.75rem 0.95rem;
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 1rem;
        background: rgba(8, 34, 16, 0.62);
        box-shadow: 0 18px 34px -18px rgba(0, 0, 0, 0.65);
        backdrop-filter: blur(12px) saturate(140%);
        -webkit-backdrop-filter: blur(12px) saturate(140%);
    }

    .buc-hero-slide__title {
        margin: 0;
        color: #ffffff;
        font-size: clamp(0.92rem, 0.86rem + 0.3vw, 1.06rem);
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -0.01em;
    }

    .buc-hero-slide__text {
        margin: 0;
        color: #dcfce7;
        font-size: 0.8rem;
        font-weight: 500;
        line-height: 1.4;
    }

    .buc-hero-dots {
        position: absolute;
        inset-block-start: 1rem;
        inset-inline-start: 1rem;
        z-index: 6;
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        padding: 0.36rem 0.55rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 999px;
        background: rgba(8, 34, 16, 0.55);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .buc-hero-dot {
        display: block;
        inline-size: 8px;
        block-size: 8px;
        margin: 0;
        padding: 0;
        border: 0;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.45);
        cursor: pointer;
        appearance: none;
        transition: inline-size 180ms ease, background-color 180ms ease;
    }

    .buc-hero-dot:hover {
        background: rgba(255, 255, 255, 0.8);
    }

    .buc-hero-dot.active {
        inline-size: 24px;
        background: #ffffff;
    }

    .buc-hero-nav {
        position: absolute;
        inset-block-start: 1rem;
        inset-inline-end: 1rem;
        z-index: 6;
        display: inline-flex;
        gap: 0.4rem;
    }

    .buc-hero-nav__btn {
        display: inline-grid;
        place-items: center;
        inline-size: 40px;
        block-size: 40px;
        margin: 0;
        padding: 0;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 999px;
        background: rgba(8, 34, 16, 0.55);
        color: #ffffff;
        cursor: pointer;
        appearance: none;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        transition: background-color 160ms ease, transform 160ms ease;
    }

    .buc-hero-nav__btn:hover {
        background: var(--buc-green-600);
        transform: translateY(-1px);
    }

    .buc-hero-nav__btn svg {
        display: block;
        inline-size: 18px;
        block-size: 18px;
        color: #ffffff;
    }

    .buc-hero-chip {
        position: absolute;
        z-index: 7;
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.62rem 0.85rem;
        border: 1px solid rgba(255, 255, 255, 0.75);
        border-radius: 1rem;
        background: rgba(255, 255, 255, 0.96);
        color: var(--buc-ink);
        box-shadow: 0 24px 44px -24px rgba(0, 12, 4, 0.7);
        transform: translateZ(120px);
        animation: buc-chip-bob 5.6s ease-in-out infinite alternate;
        pointer-events: none;
    }

    .buc-hero-chip--top {
        inset-block-start: 7%;
        inset-inline-end: -4%;
    }

    .buc-hero-chip__icon {
        display: grid;
        place-items: center;
        inline-size: 36px;
        block-size: 36px;
        flex-shrink: 0;
        border: 1px solid rgba(20, 108, 42, 0.14);
        border-radius: 0.72rem;
        background: #edf7ef;
        color: var(--buc-green-600);
    }

    .buc-hero-chip__icon svg {
        display: block;
        inline-size: 19px;
        block-size: 19px;
    }

    .buc-hero-chip__label {
        display: block;
        color: #55705a;
        font-size: 0.66rem;
        font-weight: 600;
        line-height: 1.2;
    }

    .buc-hero-chip__value {
        display: block;
        color: var(--buc-ink-strong);
        font-size: 0.86rem;
        font-weight: 700;
        line-height: 1.25;
        white-space: nowrap;
    }

    @keyframes buc-chip-bob {
        from { translate: 0 0; }
        to { translate: 0 -9px; }
    }

    @media (max-width: 1024px) {
        .buc-hero__inner { gap: 2.25rem; }
        .buc-hero-stage__frame { --base-rx: 3deg; --base-ry: -6deg; }
    }

    @media (max-width: 920px) {
        .buc-hero { padding-block-start: clamp(7rem, 16vw, 8.5rem); }
        .buc-hero__inner { grid-template-columns: 1fr; gap: 2.75rem; }
        .buc-hero__stage { justify-self: center; max-inline-size: 540px; }
        .buc-hero-chip--top { inset-inline-end: -0.25rem; }
    }

    @media (max-width: 620px) {
        .buc-hero { padding-block-end: 3rem; }
        .buc-hero__stage { max-inline-size: 100%; }
        .buc-hero-stage__frame { --base-rx: 0deg; --base-ry: 0deg; }
        .buc-hero-chip { display: none; }
        .buc-hero-card { border-radius: 1.25rem; }
        .buc-hero-stage__layer { border-radius: 1.4rem; }
        .buc-hero-dots { inset-block-start: 0.75rem; inset-inline-start: 0.75rem; }
        .buc-hero-nav { inset-block-start: 0.75rem; inset-inline-end: 0.75rem; }
        .buc-hero-nav__btn { inline-size: 36px; block-size: 36px; }
        .buc-hero-slide__caption {
            inset-inline-start: 0.75rem;
            inset-block-end: 0.75rem;
            max-inline-size: calc(100% - 1.5rem);
            padding: 0.62rem 0.75rem;
        }
    }
</style>
<style>
    /* ===== QUIÉNES SOMOS ===== */
    .buc-about {
        position: relative;
        padding: clamp(3.5rem, 6vw, 5.5rem) clamp(1rem, 3vw, 2rem);
        background:
            radial-gradient(520px 280px at 92% 8%, rgba(74, 222, 128, 0.08), transparent 70%),
            linear-gradient(180deg, #f4f8f5 0%, #ffffff 100%);
    }

    .buc-about__inner {
        inline-size: min(1180px, 100%);
        margin-inline: auto;
        display: grid;
        grid-template-columns: minmax(0, 0.98fr) minmax(0, 1.02fr);
        align-items: center;
        gap: clamp(2rem, 5vw, 4rem);
    }

    .buc-about__copy {
        display: grid;
        justify-items: start;
        gap: 1.05rem;
        min-inline-size: 0;
    }

    .buc-about__text {
        margin: 0;
        max-inline-size: 54ch;
        color: var(--buc-ink-soft);
        font-size: clamp(0.98rem, 0.93rem + 0.22vw, 1.08rem);
        line-height: 1.72;
        text-wrap: pretty;
    }

    .buc-about__highlights {
        display: grid;
        gap: 0.7rem;
        inline-size: 100%;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .buc-about__highlight {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.72rem 0.85rem;
        border: 1px solid rgba(20, 108, 42, 0.12);
        border-radius: 0.95rem;
        background: rgba(255, 255, 255, 0.78);
        box-shadow: 0 10px 24px -22px rgba(8, 36, 14, 0.4);
    }

    .buc-about__highlight-icon {
        display: grid;
        place-items: center;
        inline-size: 38px;
        block-size: 38px;
        flex-shrink: 0;
        border: 1px solid rgba(20, 108, 42, 0.14);
        border-radius: 0.75rem;
        background: #edf7ef;
        color: var(--buc-green-600);
    }

    .buc-about__highlight-icon svg {
        display: block;
        inline-size: 19px;
        block-size: 19px;
    }

    .buc-about__highlight strong {
        display: block;
        color: var(--buc-ink-strong);
        font-size: 0.92rem;
        font-weight: 700;
        line-height: 1.3;
    }

    .buc-about__highlight div > span {
        display: block;
        margin-block-start: 0.12rem;
        color: #48614d;
        font-size: 0.84rem;
        line-height: 1.45;
    }

    .buc-about__visual {
        position: relative;
        display: grid;
        min-inline-size: 0;
    }

    .buc-about__photo {
        position: relative;
        margin: 0;
        aspect-ratio: 16 / 10;
        overflow: hidden;
        border: 1px solid rgba(16, 62, 24, 0.12);
        border-radius: 1.5rem;
        background: #ffffff;
        box-shadow: var(--buc-shadow-card);
    }

    .buc-about__photo > img {
        display: block;
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        transition: scale 600ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .buc-about__visual:hover .buc-about__photo > img {
        scale: 1.035;
    }

    .buc-about__logo {
        position: absolute;
        inset-block-start: 1rem;
        inset-inline-start: 1rem;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        padding: 0.55rem 0.8rem;
        border: 1px solid rgba(255, 255, 255, 0.85);
        border-radius: 0.95rem;
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 16px 32px -18px rgba(0, 20, 8, 0.55);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
    }

    .buc-about__logo img {
        display: block;
        block-size: 38px;
        inline-size: auto;
        max-inline-size: 190px;
        object-fit: contain;
    }

    @media (max-width: 920px) {
        .buc-about__inner { grid-template-columns: 1fr; gap: 2.25rem; }
        .buc-about__visual .clima-card { inline-size: min(94%, 520px); }
    }

    @media (max-width: 560px) {
        .buc-about__photo { aspect-ratio: 16 / 11; }
        .buc-about__visual .clima-card { inline-size: 100%; margin-block-start: 0.85rem; }
        .buc-about__logo { inset-block-start: 0.75rem; inset-inline-start: 0.75rem; }
        .buc-about__logo img { block-size: 30px; }
    }

    /* ===== PRODUCTOS ===== */
    .buc-products {
        position: relative;
        overflow: clip;
        padding: clamp(3.5rem, 6vw, 5.25rem) clamp(1rem, 3vw, 2rem);
        background:
            radial-gradient(640px 280px at 14% 8%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(680px 320px at 88% 92%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 54%, #0c3915 100%);
        color: #ffffff;
    }

    .buc-products__inner {
        inline-size: min(1180px, 100%);
        margin-inline: auto;
        display: grid;
        gap: clamp(1.75rem, 3.5vw, 2.5rem);
    }

    .buc-products__head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem 1.75rem;
    }

    .buc-products__title {
        margin: 0.7rem 0 0;
        color: #ffffff;
        font-size: clamp(1.85rem, 1.35rem + 1.5vw, 2.65rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.12;
    }

    .buc-products__sub {
        margin: 0.4rem 0 0;
        max-inline-size: 54ch;
        color: rgba(220, 252, 231, 0.88);
        font-size: clamp(0.95rem, 0.9rem + 0.2vw, 1.05rem);
        line-height: 1.6;
    }

    .buc-products__grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 235px), 1fr));
        gap: clamp(0.95rem, 1.8vw, 1.3rem);
        align-items: stretch;
    }

    .buc-products__grid:has(> :only-child) {
        inline-size: min(420px, 100%);
        margin-inline: auto;
    }

    .buc-products__grid:has(> :nth-child(2):last-child) {
        inline-size: min(800px, 100%);
        margin-inline: auto;
    }

    .buc-product-card {
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 0.7rem;
        min-inline-size: 0;
        padding: 0.75rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 1.15rem;
        background: #ffffff;
        color: #132817;
        box-shadow: 0 22px 44px -22px rgba(4, 18, 7, 0.65);
        text-align: left;
        transition: transform 200ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 200ms ease;
    }

    .buc-product-card:has(a.card-link:hover) {
        transform: translateY(-5px);
        box-shadow: 0 30px 56px -22px rgba(3, 15, 5, 0.8);
    }

    .buc-product-card:has(a.card-link:focus-visible) {
        outline: 3px solid var(--buc-gold);
        outline-offset: 2px;
    }

    .buc-product-card__media {
        position: relative;
        inline-size: 100%;
        aspect-ratio: 16 / 10;
        flex-shrink: 0;
        overflow: hidden;
        border-radius: 0.88rem;
        background: #e9f4ec;
    }

    .buc-product-card__media > .carousel {
        position: absolute;
        inset: 0;
        inline-size: 100% !important;
        block-size: 100% !important;
    }

    .buc-product-card .carousel-inner,
    .buc-product-card .carousel-item {
        position: relative;
        inline-size: 100% !important;
        max-inline-size: 100% !important;
        block-size: 100% !important;
        max-block-size: none !important;
    }

    .buc-product-card .carousel-item {
        width: 100% !important;
    }

    .buc-product-card__img {
        position: absolute;
        inset: 0;
        display: block;
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
    }

    .buc-product-card__media::after {
        content: "";
        position: absolute;
        inset-inline: 0;
        inset-block-end: 0;
        z-index: 1;
        block-size: 36%;
        background: linear-gradient(to top, rgba(8, 28, 12, 0.42), transparent);
        pointer-events: none;
    }

    .buc-product-card .carousel-control-prev,
    .buc-product-card .carousel-control-next {
        top: 0;
        bottom: 0;
        z-index: 3;
        width: 34px;
        height: 34px;
        inline-size: 34px;
        block-size: 34px;
        max-height: none;
        max-block-size: none;
        margin: auto 0.45rem;
        border-radius: 999px;
        background: rgba(10, 38, 15, 0.62);
        opacity: 0.88;
    }

    .buc-product-card .carousel-control-prev:hover,
    .buc-product-card .carousel-control-next:hover {
        background: rgba(10, 38, 15, 0.9);
        opacity: 1;
    }

    .buc-product-card .carousel-control-prev-icon,
    .buc-product-card .carousel-control-next-icon {
        inline-size: 15px;
        block-size: 15px;
        padding: 0;
        border-radius: 0;
        background-color: transparent;
    }

    .buc-product-card__count {
        position: absolute;
        inset-block-end: 0.55rem;
        inset-inline-end: 0.55rem;
        z-index: 2;
        padding: 0.16rem 0.55rem;
        border-radius: 999px;
        background: rgba(10, 42, 16, 0.76);
        color: #f0fdf4;
        font-size: 0.72rem;
        font-weight: 600;
        pointer-events: none;
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
    }

    .buc-product-card__title {
        margin: 0;
        padding-inline: 0.28rem;
        color: var(--buc-ink-strong);
        font-size: 1.04rem;
        font-weight: 700;
        line-height: 1.32;
        text-wrap: balance;
    }

    .buc-product-card__desc {
        margin: 0;
        padding-inline: 0.28rem;
        color: var(--buc-ink-soft);
        font-size: 0.89rem;
        line-height: 1.55;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        overflow: hidden;
        overflow-wrap: anywhere;
    }

    .buc-product-card__foot {
        margin-block-start: auto;
        padding: 0.6rem 0.28rem 0.15rem;
        border-block-start: 1px solid rgba(16, 62, 24, 0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .buc-product-card__cta {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        color: #147a2d;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
    }

    .buc-product-card__cta::after {
        content: "";
        position: absolute;
        inset: 0;
        border-radius: 1.15rem;
    }

    .buc-product-card__cta svg {
        transition: transform 150ms ease;
    }

    .buc-product-card:has(a.card-link:hover) .buc-product-card__cta {
        color: #0b4a19;
    }

    .buc-product-card:has(a.card-link:hover) .buc-product-card__cta svg {
        transform: translateX(3px);
    }

    .buc-product-card__brand {
        padding: 0.16rem 0.55rem;
        border-radius: 999px;
        background: #eef7f0;
        color: #55705a;
        font-size: 0.72rem;
        font-weight: 600;
    }

    /* ===== NOTICIAS Y CIFRAS ===== */
    .buc-news {
        padding: clamp(3.5rem, 6vw, 5.25rem) clamp(1rem, 3vw, 2rem) clamp(4rem, 6vw, 5.5rem);
        background: linear-gradient(180deg, #ffffff 0%, #f5fbf6 100%);
    }

    .buc-news__inner {
        inline-size: min(1180px, 100%);
        margin-inline: auto;
        display: grid;
        gap: clamp(1.5rem, 3vw, 2.3rem);
    }

    .buc-news__head {
        display: grid;
        justify-items: center;
        gap: 0.75rem;
        text-align: center;
    }

    .buc-news__showcase {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.18fr);
        align-items: center;
        gap: clamp(1.5rem, 4vw, 3rem);
        padding: clamp(1.25rem, 3.5vw, 2.5rem);
        border: 1px solid rgba(16, 62, 24, 0.12);
        border-radius: 1.5rem;
        background: #ffffff;
        box-shadow: var(--buc-shadow-card);
    }

    .buc-news__copy {
        display: grid;
        justify-items: start;
        gap: 1rem;
        min-inline-size: 0;
    }

    .buc-news__copy-title {
        margin: 0;
        color: var(--buc-green-600);
        font-size: clamp(1.3rem, 1.05rem + 0.8vw, 1.75rem);
        font-weight: 700;
        line-height: 1.24;
        text-wrap: balance;
    }

    .buc-news__text {
        margin: 0;
        max-inline-size: 52ch;
        color: #354b3a;
        font-size: clamp(0.95rem, 0.9rem + 0.2vw, 1.05rem);
        line-height: 1.7;
        text-wrap: pretty;
    }

    .buc-news__visual {
        min-inline-size: 0;
        padding: clamp(0.7rem, 1.8vw, 1.1rem);
        border: 1px solid rgba(20, 108, 42, 0.1);
        border-radius: 1.15rem;
        background: linear-gradient(145deg, #f8fcf9 0%, #eef6ef 100%);
        perspective: 1000px;
    }

    .buc-news__visual img {
        display: block;
        inline-size: 100%;
        block-size: auto;
        max-block-size: 410px;
        margin: 0 auto;
        border-radius: 0.85rem;
        object-fit: contain;
        box-shadow: 0 20px 40px -26px rgba(8, 36, 14, 0.45);
        transform: rotateY(-4deg) rotateX(1.5deg);
        transition: transform 600ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    .buc-news__visual:hover img {
        transform: rotateY(0deg) rotateX(0deg) scale(1.01);
    }

    .buc-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: clamp(0.9rem, 2.2vw, 1.4rem);
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .buc-stats > li {
        display: flex;
        min-inline-size: 0;
    }

    .buc-stat {
        display: flex;
        align-items: center;
        gap: 1rem;
        inline-size: 100%;
        min-inline-size: 0;
        padding: clamp(1rem, 2.4vw, 1.35rem);
        border: 1px solid rgba(20, 108, 42, 0.14);
        border-radius: 1.15rem;
        background: linear-gradient(155deg, #ffffff 0%, #f8fbf6 55%, #f7f8e6 100%);
        box-shadow: 0 16px 34px -26px rgba(10, 42, 16, 0.25);
    }

    .buc-stat__icon {
        display: grid;
        place-items: center;
        inline-size: 50px;
        block-size: 50px;
        flex: 0 0 50px;
        border: 1px solid rgba(20, 108, 42, 0.16);
        border-radius: 0.9rem;
        background: #edf7ef;
        color: var(--buc-green-600);
    }

    .buc-stat__icon svg {
        display: block;
        inline-size: 24px;
        block-size: 24px;
    }

    .buc-stat__body {
        display: grid;
        gap: 0.15rem;
        min-inline-size: 0;
    }

    .buc-stat__value {
        margin: 0;
        color: #0e4a1f;
        font-size: clamp(1.75rem, 1.4rem + 1vw, 2.3rem);
        font-weight: 800;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }

    .buc-stat__label {
        margin: 0;
        color: #465d4b;
        font-size: 0.9rem;
        font-weight: 600;
        line-height: 1.3;
    }

    @media (max-width: 900px) {
        .buc-news__showcase { grid-template-columns: 1fr; }
        .buc-news__visual img { transform: none; }
    }

    @media (max-width: 720px) {
        .buc-stats { grid-template-columns: 1fr; }
    }

    @media (prefers-reduced-motion: reduce) {
        .buc-hero-stage__frame,
        .buc-btn,
        .buc-btn svg,
        .buc-hero-nav__btn,
        .buc-hero-dot,
        .buc-product-card,
        .buc-product-card__cta svg,
        .buc-news__visual img,
        .buc-about__photo > img {
            transition: none;
        }

        .buc-hero-chip { animation: none; }
        .buc-hero-stage__frame { transform: none; }
        .buc-news__visual img { transform: none; }
        .buc-btn:hover,
        .buc-hero-nav__btn:hover { transform: none; }
        .buc-product-card:has(a.card-link:hover) { transform: none; }
    }
</style>
<style>
    /* ===== TARJETA CLIMÁTICA (ESTACIÓN BUCARELIA) ===== */
    :root {
        --buc-clima-oklab: ;
    }

    @supports (background: linear-gradient(in oklab, white, black)) {
        :root {
            --buc-clima-oklab: in oklab;
        }
    }

    .clima-card {
        container: clima / inline-size;
        position: relative;
        inline-size: 100%;
        box-sizing: border-box;
        overflow: clip;
        border: 1px solid rgba(16, 86, 30, 0.16);
        border-radius: 1.1rem;
        background: linear-gradient(160deg var(--buc-clima-oklab), rgba(255, 255, 255, 0.98), rgba(242, 249, 244, 0.95));
        box-shadow:
            0 16px 32px -20px rgba(8, 38, 15, 0.26),
            inset 0 1px 0 rgba(255, 255, 255, 0.95);
        color: #132817;
        font-variant-numeric: tabular-nums;
    }

    .buc-about__visual .clima-card {
        position: relative;
        z-index: 3;
        inline-size: min(92%, 480px);
        margin: -2.35rem auto 0;
    }

    .clima-card,
    .clima-card * {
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
        background: linear-gradient(125deg var(--buc-clima-oklab), #0a3113, #1b6129);
        color: #ffffff;
    }

    .clima-card__location {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        min-inline-size: 0;
    }

    .clima-card .clima-pin {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 26px;
        block-size: 26px;
        flex-shrink: 0;
        border-radius: 0.5rem;
        background: rgba(255, 255, 255, 0.16);
        color: #d6fbe0;
        font-size: 0.85rem;
    }

    .clima-card__loc-text {
        min-inline-size: 0;
    }

    .clima-card .clima-card__title {
        color: #ffffff;
        font-size: 0.82rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .clima-card .clima-card__subtitle {
        margin-block-start: 0.08rem;
        color: #d4f4dc;
        font-size: 0.69rem;
        font-weight: 400;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .clima-status {
        display: inline-flex;
        align-items: center;
        gap: 0.34rem;
        flex-shrink: 0;
        padding: 0.18rem 0.5rem;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
    }

    .clima-dot {
        inline-size: 6px;
        block-size: 6px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 0 2px rgba(74, 222, 128, 0.28);
    }

    .clima-card .clima-status__text {
        color: #eefcf1;
        font-size: 0.66rem;
        font-weight: 600;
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
        flex-shrink: 0;
        border: 1px solid rgba(17, 122, 44, 0.16);
        border-radius: 0.75rem;
        background: rgba(17, 122, 44, 0.1);
        color: #0e6624;
    }

    .clima-temp-stack {
        min-inline-size: 0;
    }

    .clima-temp {
        color: #0d2b13;
        font-size: clamp(1.65rem, 1.3rem + 0.9vw, 2.05rem);
        font-weight: 700;
        line-height: 1;
        letter-spacing: -0.03em;
    }

    @supports (font-size: 1cqi) {
        .clima-temp {
            font-size: clamp(1.65rem, 5cqi, 2.05rem);
        }
    }

    .clima-card .clima-unit {
        color: #2f5b38;
        font-size: 0.52em;
        font-weight: 600;
        vertical-align: super;
        margin-inline-start: 0.08rem;
    }

    .clima-card .clima-condition {
        margin-block-start: 0.14rem;
        color: #26552d;
        font-size: 0.76rem;
        font-weight: 600;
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
        border: 1px solid rgba(16, 86, 30, 0.12);
        border-radius: 0.65rem;
        background: #f3f9f4;
        text-align: left;
    }

    .clima-card .clima-side-pill__label {
        color: #4f6b54;
        font-size: 0.62rem;
        font-weight: 600;
        line-height: 1.15;
    }

    .clima-card .clima-side-pill__val {
        color: #0e2c14;
        font-size: 0.78rem;
        font-weight: 700;
        line-height: 1.25;
        white-space: nowrap;
    }

    .clima-metrics {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.4rem;
    }

    .clima-metric {
        min-inline-size: 0;
        padding: 0.4rem 0.5rem;
        border: 1px solid rgba(16, 86, 30, 0.1);
        border-radius: 0.65rem;
        background: #ffffff;
        box-shadow: 0 2px 5px -4px rgba(10, 42, 16, 0.1);
    }

    .clima-metric dt {
        color: #546e59;
        font-size: 0.61rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .clima-metric dd {
        margin-block-start: 0.08rem;
        color: #102a15;
        font-size: 0.76rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .clima-card .clima-metric__sub {
        display: block;
        margin-block-start: 0.04rem;
        color: #55705b;
        font-size: 0.62rem;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>
<style>
    .clima-card__forecast {
        padding: 0.5rem 0.9rem 0.62rem;
        border-block-start: 1px solid rgba(16, 86, 30, 0.1);
        background: rgba(16, 86, 30, 0.04);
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
        border: 1px solid rgba(16, 86, 30, 0.1);
        border-radius: 0.6rem;
        background: rgba(255, 255, 255, 0.84);
        text-align: center;
        transition: background-color 150ms ease, border-color 150ms ease;
    }

    .clima-slot.is-active {
        border-color: rgba(14, 122, 42, 0.38);
        background: #eaf7ed;
    }

    .clima-card .clima-slot__label {
        color: #46614b;
        font-size: 0.63rem;
        font-weight: 600;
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

    .clima-card .clima-slot__temp {
        color: #0e2a13;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .clima-card .clima-slot__rain {
        display: inline-flex;
        align-items: center;
        gap: 0.14rem;
        color: #196b2d;
        font-size: 0.6rem;
        font-weight: 600;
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

<main class="buc-home">
    <!-- ===================== HERO ===================== -->
    <section class="buc-hero" aria-labelledby="buc-home-title">
        <div class="buc-hero__backdrop" aria-hidden="true">
            <span class="buc-hero__orb buc-hero__orb--gold"></span>
            <span class="buc-hero__orb buc-hero__orb--green"></span>
            <span class="buc-hero__grid"></span>
        </div>

        <div class="buc-hero__inner">
            <div class="buc-hero__copy">
                <span class="buc-eyebrow buc-eyebrow--dark">Agroindustria sostenible · Santander</span>

                <h1 id="buc-home-title" class="buc-hero__title">
                    <span class="buc-hero__title-light">Palmas Oleaginosas</span>
                    <span class="buc-hero__title-strong">Bucarelia S.A.S.</span>
                </h1>

                <p class="buc-hero__tagline">La Nueva Generación</p>

                <p class="buc-hero__lead">
                    Agroindustria sostenible que transforma vidas y territorios, generando valor compartido con su gente, su entorno y sus raíces.
                </p>

                <div class="buc-hero__actions">
                    <a href="{{ route('quienes_somos') }}" class="buc-btn">
                        <span>Conócenos</span>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12" />
                            <polyline points="12 5 19 12 12 19" />
                        </svg>
                    </a>
                    <a href="{{ route('noticias') }}" class="buc-btn buc-btn--alt">
                        <span>Últimas noticias</span>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12" />
                            <polyline points="12 5 19 12 12 19" />
                        </svg>
                    </a>
                </div>
            </div>

            <div class="buc-hero__stage" data-buc-stage>
                <div class="buc-hero-stage__frame">
                    <span class="buc-hero-stage__layer buc-hero-stage__layer--a" aria-hidden="true"></span>
                    <span class="buc-hero-stage__layer buc-hero-stage__layer--b" aria-hidden="true"></span>

                    <div class="buc-hero-card">
                        @if ($slides->isNotEmpty())
                            <div
                                id="bucHeroCarousel"
                                class="carousel slide buc-hero-carousel"
                                data-bs-ride="carousel"
                                data-bs-interval="7500"
                                data-bs-pause="hover"
                                aria-roledescription="carousel"
                                aria-label="Galería principal de Palmas Bucarelia"
                            >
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
                                                        class="buc-hero-media"
                                                        alt="{{ $tieneTituloVisible ? $slideTitulo : 'Imagen destacada Bucarelia' }}"
                                                        loading="{{ $key === 0 ? 'eager' : 'lazy' }}"
                                                        decoding="async"
                                                        @if($key === 0) fetchpriority="high" @endif
                                                    >
                                                @elseif ($slide['tipo'] == 'video')
                                                    <video
                                                        class="buc-hero-media"
                                                        @if($key === 0) autoplay @endif
                                                        loop
                                                        muted
                                                        playsinline
                                                        preload="{{ $key === 0 ? 'auto' : 'metadata' }}"
                                                    >
                                                        <source src="{{ $slide['archivo'] }}" type="video/mp4">
                                                    </video>
                                                @endif

                                                @if ($tieneTituloVisible || $tieneTextoVisible)
                                                    <div class="buc-hero-slide__caption">
                                                        @if ($tieneTituloVisible)
                                                            <p class="buc-hero-slide__title">{{ $slideTitulo }}</p>
                                                        @endif
                                                        @if ($tieneTextoVisible)
                                                            <p class="buc-hero-slide__text">{{ $slideTexto }}</p>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            @if ($slidesCount > 1)
                                <div class="buc-hero-dots" role="tablist" aria-label="Seleccionar diapositiva">
                                    @foreach ($slides as $key => $slide)
                                        <button
                                            type="button"
                                            class="buc-hero-dot {{ $key === 0 ? 'active' : '' }}"
                                            data-bs-target="#bucHeroCarousel"
                                            data-bs-slide-to="{{ $key }}"
                                            aria-label="Ir a diapositiva {{ $key + 1 }} de {{ $slidesCount }}"
                                            @if($key === 0) aria-current="true" @endif
                                        ></button>
                                    @endforeach
                                </div>

                                <div class="buc-hero-nav">
                                    <button
                                        class="buc-hero-nav__btn"
                                        type="button"
                                        data-bs-target="#bucHeroCarousel"
                                        data-bs-slide="prev"
                                        aria-label="Diapositiva anterior"
                                    >
                                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m15 18-6-6 6-6" />
                                        </svg>
                                    </button>
                                    <button
                                        class="buc-hero-nav__btn"
                                        type="button"
                                        data-bs-target="#bucHeroCarousel"
                                        data-bs-slide="next"
                                        aria-label="Siguiente diapositiva"
                                    >
                                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m9 18 6-6-6-6" />
                                        </svg>
                                    </button>
                                </div>

                                <p id="buc-hero-status" class="visually-hidden" role="status" aria-live="polite"></p>
                            @endif
                        @else
                            <div class="buc-hero-slide">
                                <img
                                    src="{{ $heroFallbackImg }}"
                                    class="buc-hero-media"
                                    alt="Equipo de colaboradores de Palmas Oleaginosas Bucarelia"
                                    loading="eager"
                                    fetchpriority="high"
                                    decoding="async"
                                >
                                <div class="buc-hero-slide__caption">
                                    <p class="buc-hero-slide__title">Bucarelia</p>
                                    <p class="buc-hero-slide__text">Comprometidos con el campo y su gente.</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="buc-hero-chip buc-hero-chip--top" aria-hidden="true">
                        <span class="buc-hero-chip__icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                            </svg>
                        </span>
                        <span>
                            <span class="buc-hero-chip__label">Agroindustria</span>
                            <span class="buc-hero-chip__value">Sostenible y cercana</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ===================== QUIÉNES SOMOS ===================== -->
    <section class="buc-about" aria-labelledby="buc-about-title">
        <div class="buc-about__inner">
            <div class="buc-about__copy">
                <span class="buc-eyebrow">Quiénes somos</span>
                <h2 id="buc-about-title" class="buc-section-title">Una agroindustria sostenible y cercana</h2>
                <p class="buc-about__text">
                    Transformamos vidas y territorios a través de una agroindustria sostenible y cercana, que genera valor compartido con su gente, su entorno y sus raíces.
                </p>

                <ul class="buc-about__highlights" role="list">
                    <li class="buc-about__highlight">
                        <span class="buc-about__highlight-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                            </svg>
                        </span>
                        <div>
                            <strong>Sostenibilidad</strong>
                            <span>Prácticas responsables con nuestro entorno y nuestros recursos.</span>
                        </div>
                    </li>
                    <li class="buc-about__highlight">
                        <span class="buc-about__highlight-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </span>
                        <div>
                            <strong>Valor compartido</strong>
                            <span>Crecemos junto a nuestra gente y las comunidades de la región.</span>
                        </div>
                    </li>
                </ul>

                <a href="{{ route('quienes_somos') }}" class="buc-btn">
                    <span>Conoce nuestra historia</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
            </div>

            <div class="buc-about__visual">
                <figure class="buc-about__photo">
                    <img
                        src="{{ asset('storage/img/descripcion_act.jpg') }}"
                        alt="Equipo de colaboradores Bucarelia"
                        loading="lazy"
                        decoding="async"
                    >
                    <span class="buc-about__logo">
                        <img src="{{ asset('storage/img/logo-slider.png') }}" alt="Palmas Oleaginosas Bucarelia S.A.S." loading="lazy" decoding="async">
                    </span>
                </figure>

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
                                <p class="clima-card__title">{{ $clima['stationName'] }}</p>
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
    </section>
    <!-- ===================== PRODUCTOS ===================== -->
    <section class="buc-products" id="productos-inicio" aria-labelledby="buc-products-title">
        <div class="buc-products__inner">
            <div class="buc-products__head">
                <div>
                    <span class="buc-eyebrow buc-eyebrow--dark">Palma de aceite</span>
                    <h2 id="buc-products-title" class="buc-products__title">Nuestros Productos</h2>
                    <p class="buc-products__sub">Soluciones agroindustriales sostenibles producidas con altos estándares de calidad.</p>
                </div>

                <a href="{{ route('productos.productoslist') }}" class="buc-btn">
                    <span>Ver catálogo completo</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12" />
                        <polyline points="12 5 19 12 12 19" />
                    </svg>
                </a>
            </div>

            <div class="buc-products__grid">
                @foreach($productos as $producto)
                    @php
                        $imagenes = array_values(array_filter([
                            $producto->imagen1,
                            $producto->imagen2,
                            $producto->imagen3,
                        ]));
                    @endphp
                    <article class="buc-product-card">
                        <div class="buc-product-card__media media">
                            <div id="carouselProducto{{ $producto->id }}" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500" data-bs-pause="hover">
                                <div class="carousel-inner">
                                    @foreach($imagenes as $key => $img)
                                        @php
                                            $ruta = 'storage/productos/' . basename($img);
                                        @endphp
                                        <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                                            <img src="{{ asset($ruta) }}" class="buc-product-card__img" alt="{{ $producto->titulo }} - fotografía {{ $key + 1 }}" loading="lazy">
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
                                    <span class="buc-product-card__count" aria-hidden="true">{{ count($imagenes) }} fotos</span>
                                @endif
                            </div>
                        </div>

                        <h3 class="buc-product-card__title">{{ $producto->titulo }}</h3>

                        <p class="buc-product-card__desc">{{ $producto->descripcion }}</p>

                        <div class="buc-product-card__foot">
                            <a href="{{ route('producto.detalle', $producto->id) }}" class="buc-product-card__cta card-link">
                                <span>Ver más</span>
                                <span class="visually-hidden"> sobre {{ $producto->titulo }}</span>
                                <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </a>
                            <span class="buc-product-card__brand">Bucarelia</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    <!-- ===================== NOTICIAS Y CIFRAS ===================== -->
    <section class="buc-news" aria-labelledby="buc-news-title">
        <div class="buc-news__inner">
            <header class="buc-news__head">
                <span class="buc-eyebrow">Actualidad Bucarelia</span>
                <h2 id="buc-news-title" class="buc-section-title">Noticias Bucarelia</h2>
            </header>

            <div class="buc-news__showcase">
                <div class="buc-news__copy">
                    <h3 class="buc-news__copy-title">Últimas noticias</h3>
                    <p class="buc-news__text">
                        Descubre las últimas novedades y acontecimientos relevantes en nuestro módulo de noticias.
                        Mantente al día con las historias que nos inspiran, los logros que celebramos y los cambios
                        que impulsan nuestra misión.
                    </p>
                    <a href="{{ route('noticias') }}" class="buc-btn">
                        <span>Ver Noticias</span>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12" />
                            <polyline points="12 5 19 12 12 19" />
                        </svg>
                    </a>
                </div>

                <div class="buc-news__visual">
                    <img
                        src="{{ asset('storage/img/noticiainicio.jpg') }}"
                        alt="Colaborador de Palmas Bucarelia compartiendo noticias y comunicación institucional"
                        loading="lazy"
                        decoding="async"
                    >
                </div>
            </div>

            <ul id="buc-news-stats" class="buc-stats" role="list">
                <li>
                    <article class="buc-stat">
                        <span class="buc-stat__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </span>
                        <div class="buc-stat__body">
                            <p class="buc-stat__value contador" data-final="66">66</p>
                            <h3 class="buc-stat__label">Años de Historia</h3>
                        </div>
                    </article>
                </li>

                <li>
                    <article class="buc-stat">
                        <span class="buc-stat__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </span>
                        <div class="buc-stat__body">
                            <p class="buc-stat__value contador" data-final="450">450</p>
                            <h3 class="buc-stat__label">Empleados</h3>
                        </div>
                    </article>
                </li>

                <li>
                    <article class="buc-stat">
                        <span class="buc-stat__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" />
                                <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
                            </svg>
                        </span>
                        <div class="buc-stat__body">
                            <p class="buc-stat__value contador" data-final="6475">6475</p>
                            <h3 class="buc-stat__label">Hectáreas en Propiedad</h3>
                        </div>
                    </article>
                </li>
            </ul>
        </div>
    </section>
</main>

<script>
    /* Inclinación 3D del escenario principal siguiendo el cursor */
    (function () {
        const stage = document.querySelector('[data-buc-stage]');
        if (!stage) return;

        const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const finePointer = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
        if (reduceMotion || !finePointer) return;

        const MAX_TILT = 6;
        let frameRequest = null;
        let targetX = 0;
        let targetY = 0;

        const applyTilt = () => {
            stage.style.setProperty('--tilt-x', targetY.toFixed(2) + 'deg');
            stage.style.setProperty('--tilt-y', targetX.toFixed(2) + 'deg');
            frameRequest = null;
        };

        stage.addEventListener('pointermove', (event) => {
            const rect = stage.getBoundingClientRect();
            if (!rect.width || !rect.height) return;

            const px = (event.clientX - rect.left) / rect.width - 0.5;
            const py = (event.clientY - rect.top) / rect.height - 0.5;

            targetX = Math.max(-1, Math.min(1, px * 2)) * MAX_TILT;
            targetY = Math.max(-1, Math.min(1, py * 2)) * MAX_TILT * -1;

            stage.classList.add('is-tilting');
            if (!frameRequest) frameRequest = window.requestAnimationFrame(applyTilt);
        });

        const resetTilt = () => {
            targetX = 0;
            targetY = 0;
            stage.classList.remove('is-tilting');
            stage.style.setProperty('--tilt-x', '0deg');
            stage.style.setProperty('--tilt-y', '0deg');
        };

        stage.addEventListener('pointerleave', resetTilt);
        stage.addEventListener('pointercancel', resetTilt);
        window.addEventListener('blur', resetTilt);
    })();

    /* Sincronización de video y controles del carrusel del hero */
    (function () {
        const carousel = document.getElementById('bucHeroCarousel');
        if (!carousel) return;

        const items = Array.from(carousel.querySelectorAll('.carousel-item'));
        const dots = Array.from(document.querySelectorAll('.buc-hero-dot'));
        const status = document.getElementById('buc-hero-status');
        const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const setVideoState = (activeIndex) => {
            items.forEach((item, index) => {
                const video = item.querySelector('video');
                if (!video) return;

                if (index === activeIndex && !reduceMotion) {
                    video.muted = true;
                    const playPromise = video.play();
                    if (playPromise && typeof playPromise.catch === 'function') {
                        playPromise.catch(() => {});
                    }
                } else {
                    video.pause();
                }
            });
        };

        carousel.addEventListener('slid.bs.carousel', (event) => {
            const activeIndex = typeof event.to === 'number' ? event.to : 0;

            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === activeIndex);
                if (index === activeIndex) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });

            setVideoState(activeIndex);

            if (status) {
                status.textContent = 'Diapositiva ' + (activeIndex + 1) + ' de ' + items.length;
            }
        });

        if (reduceMotion) {
            carousel.setAttribute('data-bs-ride', 'false');
        }

        const initialIndex = Math.max(0, items.findIndex((item) => item.classList.contains('active')));
        setVideoState(initialIndex);
    })();

    /* Contadores animados de las cifras institucionales */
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
@if(isset($modales) && $modales->isNotEmpty())
    @php
        $primerModal = $modales->first();
    @endphp
    <style>
        #popupModal {
            --buc-popup-deep: #082d13;
        }

        body:has(#popupModal.show) .modal-backdrop.show {
            opacity: 0.72;
            backdrop-filter: blur(5px);
        }

        #popupModal .buc-popup-dialog {
            width: min(1020px, calc(100vw - 2rem));
            max-width: none;
        }

        #popupModal .buc-popup-card {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(20, 108, 42, 0.24);
            border-radius: 1.75rem;
            background: #ffffff;
            box-shadow: 0 32px 90px -24px rgba(2, 20, 7, 0.68);
        }

        #popupModal .buc-popup-slide {
            display: none;
        }

        #popupModal .buc-popup-slide.is-active {
            display: block;
            animation: buc-popup-slide-in 320ms ease both;
        }

        #popupModal .buc-popup-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.38fr) minmax(340px, 0.82fr);
            height: min(68dvh, 540px);
            min-height: 460px;
        }

        #popupModal .buc-popup-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
            overflow: hidden;
            background:
                radial-gradient(460px 300px at 50% 50%, rgba(80, 145, 85, 0.24), transparent 72%),
                linear-gradient(145deg, var(--buc-popup-deep), #174d24);
        }

        #popupModal .buc-popup-visual::after {
            position: absolute;
            inset: 0;
            z-index: 1;
            background: linear-gradient(90deg, transparent 72%, rgba(4, 27, 10, 0.14));
            pointer-events: none;
            content: "";
        }

        #popupModal .buc-popup-media {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        #popupModal .buc-popup-video {
            background: #06190a;
            object-fit: cover;
            pointer-events: none;
        }

        #popupModal .buc-popup-image {
            object-fit: contain;
        }

        #popupModal .buc-popup-audio {
            position: absolute;
            z-index: 2;
            inset-inline: 50% auto;
            inset-block-end: 1.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-height: 44px;
            padding: 0.65rem 1rem;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 999px;
            background: #146c2a;
            box-shadow: 0 12px 28px -14px rgba(3, 25, 9, 0.85);
            color: #ffffff !important;
            font-size: 0.82rem;
            font-weight: 700;
            transform: translateX(-50%);
            cursor: pointer;
            white-space: nowrap;
        }

        #popupModal .buc-popup-audio > span,
        #popupModal .buc-popup-audio svg {
            color: #ffffff !important;
            stroke: #ffffff;
            font-size: inherit;
        }

        #popupModal .buc-popup-audio:hover {
            background: #17612c;
        }

        #popupModal .buc-popup-audio[hidden] {
            display: none;
        }

        #popupModal .buc-popup-content {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            min-width: 0;
            min-height: 0;
            overflow-y: auto;
            padding: clamp(2rem, 4vw, 3.2rem);
            background:
                radial-gradient(420px 260px at 100% 0%, rgba(226, 245, 230, 0.92), transparent 70%),
                #ffffff;
        }

        #popupModal .buc-popup-actions {
            display: grid;
            gap: 1rem;
            width: 100%;
            margin-top: 1.55rem;
            padding-top: 1.35rem;
            border-top: 1px solid rgba(20, 108, 42, 0.12);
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
            align-self: flex-start;
            justify-self: stretch;
            padding: 0.68rem 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            background: #146c2a;
            box-shadow: 0 10px 24px -12px rgba(12, 67, 27, 0.7);
            color: #ffffff !important;
            font-size: 0.9rem;
            font-weight: 700;
            transition: transform 160ms ease, box-shadow 160ms ease;
        }

        #popupModal .buc-popup-dismiss > span,
        #popupModal .buc-popup-dismiss svg {
            color: #ffffff !important;
            stroke: #ffffff;
            font-size: inherit;
        }

        #popupModal .buc-popup-dismiss:hover {
            background: #17612c;
            transform: translateY(-2px);
            box-shadow: 0 14px 28px -12px rgba(12, 67, 27, 0.82);
        }

        #popupModal .buc-popup-dismiss > span {
            color: #ffffff !important;
        }

        #popupModal .buc-popup-navigation {
            display: grid;
            grid-template-columns: 44px minmax(72px, 1fr) 44px;
            align-items: center;
            gap: 0.65rem;
            width: 100%;
        }

        #popupModal .buc-popup-navigation__button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            width: 44px;
            height: 40px;
            padding: 0.55rem;
            border: 1px solid #146c2a;
            border-radius: 999px;
            background: #146c2a;
            color: #ffffff !important;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 160ms ease, transform 160ms ease;
        }

        #popupModal .buc-popup-navigation__button > span,
        #popupModal .buc-popup-navigation__button svg {
            color: #ffffff !important;
            stroke: #ffffff;
            font-size: inherit;
        }

        #popupModal .buc-popup-navigation__button:hover {
            background: #17612c;
            transform: translateY(-1px);
        }

        #popupModal .buc-popup-navigation__status {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 34px;
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            background: #edf7ef;
            color: #31583a;
            font-size: 0.78rem;
            font-weight: 700;
            white-space: nowrap;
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

        #popupModal :is(.buc-popup-close, .buc-popup-dismiss, .buc-popup-navigation__button, .buc-popup-audio):focus-visible {
            outline: 3px solid #eab308;
            outline-offset: 3px;
        }

        @keyframes buc-popup-slide-in {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 700px) {
            #popupModal .buc-popup-dialog {
                width: calc(100vw - 1rem);
                max-width: min(520px, calc(100vw - 1rem));
                margin: 0.5rem auto;
            }

            #popupModal .buc-popup-layout {
                display: flex;
                flex-direction: column;
                height: min(92dvh, 690px);
                min-height: 0;
                max-height: 92dvh;
            }

            #popupModal .buc-popup-visual {
                flex: 0 0 auto;
                height: min(36dvh, 235px);
                aspect-ratio: auto;
                max-height: 235px;
            }

            #popupModal .buc-popup-media {
                max-height: 235px;
            }

            #popupModal .buc-popup-content {
                justify-content: flex-start;
                flex: 1 1 auto;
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

            #popupModal .buc-popup-actions {
                margin-top: 1.15rem;
                padding-top: 1rem;
            }

            #popupModal .buc-popup-navigation {
                grid-template-columns: 44px minmax(64px, 1fr) 44px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #popupModal .buc-popup-close,
            #popupModal .buc-popup-dismiss,
            #popupModal .buc-popup-navigation__button,
            #popupModal .buc-popup-audio {
                transition: none;
            }

            #popupModal .buc-popup-slide.is-active {
                animation: none;
            }
        }
    </style>

    <div
        class="modal fade buc-welcome-modal"
        id="popupModal"
        tabindex="-1"
        aria-labelledby="popupModalTitle-{{ $primerModal->id }}"
        @if($primerModal->texto) aria-describedby="popupModalDescription-{{ $primerModal->id }}" @endif
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered buc-popup-dialog">
            <div class="modal-content buc-popup-card">
                <button type="button" class="buc-popup-close" data-bs-dismiss="modal" aria-label="Cerrar anuncio">
                    <svg aria-hidden="true" width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>

                @foreach($modales as $modalItem)
                    <div
                        class="buc-popup-slide {{ $loop->first ? 'is-active' : '' }}"
                        data-popup-slide
                        data-title-id="popupModalTitle-{{ $modalItem->id }}"
                        @if($modalItem->texto) data-description-id="popupModalDescription-{{ $modalItem->id }}" @endif
                        aria-hidden="{{ $loop->first ? 'false' : 'true' }}"
                    >
                        <div class="buc-popup-layout">
                            <div class="buc-popup-visual">
                                @if($modalItem->esVideo())
                                    <video
                                        src="{{ asset('storage/' . ltrim($modalItem->imagen, '/')) }}"
                                        class="buc-popup-media buc-popup-video"
                                        data-popup-video
                                        playsinline
                                        preload="auto"
                                        tabindex="-1"
                                        disablepictureinpicture
                                        aria-label="Video: {{ $modalItem->titulo }}"
                                    ></video>
                                    <button type="button" class="buc-popup-audio" data-popup-audio hidden>
                                        <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                                            <path d="M15.5 8.5a5 5 0 0 1 0 7" />
                                            <path d="M18.5 5.5a9 9 0 0 1 0 13" />
                                        </svg>
                                        <span>Activar audio</span>
                                    </button>
                                @else
                                    <img
                                        src="{{ asset('storage/' . ltrim($modalItem->imagen, '/')) }}"
                                        class="buc-popup-media buc-popup-image"
                                        alt="{{ $modalItem->titulo }}"
                                        @if($loop->first) fetchpriority="high" @else loading="lazy" @endif
                                    >
                                @endif
                            </div>

                            <div class="buc-popup-content">
                                <span class="buc-popup-eyebrow">Información destacada</span>
                                <h2 id="popupModalTitle-{{ $modalItem->id }}" class="buc-popup-title">{{ $modalItem->titulo }}</h2>
                                <span class="buc-popup-rule" aria-hidden="true"></span>
                                @if($modalItem->texto)
                                    <p id="popupModalDescription-{{ $modalItem->id }}" class="buc-popup-description">{{ $modalItem->texto }}</p>
                                @endif
                                <div class="buc-popup-actions">
                                    <button type="button" class="buc-popup-dismiss" data-bs-dismiss="modal">
                                        <span>Entendido</span>
                                        <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                    </button>

                                    @if($modales->count() > 1)
                                        <nav class="buc-popup-navigation" aria-label="Navegación de avisos">
                                            <button type="button" class="buc-popup-navigation__button" data-popup-previous aria-label="Mostrar aviso anterior">
                                                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="15 18 9 12 15 6" />
                                                </svg>
                                                <span class="visually-hidden">Anterior</span>
                                            </button>
                                            <span class="buc-popup-navigation__status" aria-live="polite">{{ $loop->iteration }} / {{ $modales->count() }}</span>
                                            <button type="button" class="buc-popup-navigation__button" data-popup-next aria-label="Mostrar aviso siguiente">
                                                <span class="visually-hidden">Siguiente</span>
                                                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="9 18 15 12 9 6" />
                                                </svg>
                                            </button>
                                        </nav>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @include('components.barra-de-contacto')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('popupModal');
            const slides = Array.from(modalElement?.querySelectorAll('[data-popup-slide]') || []);
            if (!modalElement || slides.length === 0) return;

            let currentSlide = 0;
            let rotationTimer = null;
            const modal = new bootstrap.Modal(modalElement);

            const playVideo = (video) => {
                if (!video) return;

                const audioButton = video.parentElement?.querySelector('[data-popup-audio]');
                video.muted = false;
                video.volume = 0.85;

                video.play()
                    .then(() => {
                        if (audioButton) audioButton.hidden = true;
                    })
                    .catch(error => {
                        if (audioButton) audioButton.hidden = false;
                        console.debug('El navegador bloqueó la reproducción automática con audio.', error);
                    });
            };

            const scheduleRotation = () => {
                window.clearTimeout(rotationTimer);
                if (slides.length < 2) return;

                const activeVideo = slides[currentSlide].querySelector('[data-popup-video]');
                rotationTimer = window.setTimeout(() => {
                    showSlide(currentSlide + 1);
                }, activeVideo ? 60000 : 8000);
            };

            const showSlide = index => {
                currentSlide = (index + slides.length) % slides.length;

                slides.forEach((slide, slideIndex) => {
                    const isActive = slideIndex === currentSlide;
                    slide.classList.toggle('is-active', isActive);
                    slide.setAttribute('aria-hidden', String(!isActive));

                    slide.querySelectorAll('[data-popup-video]').forEach(video => {
                        if (!isActive) {
                            video.pause();
                            video.currentTime = 0;
                            const audioButton = video.parentElement?.querySelector('[data-popup-audio]');
                            if (audioButton) audioButton.hidden = true;
                        }
                    });
                });

                const activeSlide = slides[currentSlide];
                modalElement.setAttribute('aria-labelledby', activeSlide.dataset.titleId);

                if (activeSlide.dataset.descriptionId) {
                    modalElement.setAttribute('aria-describedby', activeSlide.dataset.descriptionId);
                } else {
                    modalElement.removeAttribute('aria-describedby');
                }

                const activeVideo = activeSlide.querySelector('[data-popup-video]');
                playVideo(activeVideo);

                scheduleRotation();
            };

            modalElement.querySelectorAll('[data-popup-previous]').forEach(button => {
                button.addEventListener('click', () => showSlide(currentSlide - 1));
            });

            modalElement.querySelectorAll('[data-popup-next]').forEach(button => {
                button.addEventListener('click', () => showSlide(currentSlide + 1));
            });

            modalElement.querySelectorAll('[data-popup-audio]').forEach(button => {
                button.addEventListener('click', () => {
                    const video = button.parentElement?.querySelector('[data-popup-video]');
                    playVideo(video);
                });
            });

            modalElement.querySelectorAll('[data-popup-video]').forEach(video => {
                video.addEventListener('ended', () => {
                    if (video.closest('[data-popup-slide]') === slides[currentSlide]) {
                        showSlide(currentSlide + 1);
                    }
                });
            });

            modalElement.addEventListener('shown.bs.modal', () => showSlide(currentSlide));
            modalElement.addEventListener('hide.bs.modal', () => {
                window.clearTimeout(rotationTimer);
                modalElement.querySelectorAll('[data-popup-video]').forEach(video => video.pause());
            });

            modal.show();
        });
    </script>
@endif
@endsection
