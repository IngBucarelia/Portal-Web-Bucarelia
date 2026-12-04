@extends('layouts.plantilla')

@section('meta_description', 'Explora las vacantes disponibles en Palmas Oleaginosas Bucarelia S.A.S. y postúlate en línea.')

@section('titulo', 'Bucarelia - Trabaje con Nosotros')

@section('ContainerGlobal')
<style>
    .vacweb-page {
        background: #f4f8f5;
        color: #122917;
        min-block-size: calc(100dvh - 180px);
    }

    .vacweb-page,
    .vacweb-page *,
    .vacweb-dialog,
    .vacweb-dialog * {
        box-sizing: border-box;
    }

    /* Neutralizar reglas globales heredadas de public/css/estilos.css */
    :where(.vacweb-page, .vacweb-dialog) span,
    :where(.vacweb-page, .vacweb-dialog) a {
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .vacweb-hero {
        position: relative;
        padding: clamp(6.5rem, 8.5vw, 7.6rem) clamp(1rem, 3vw, 2rem) clamp(3.4rem, 5vw, 4.4rem);
        background:
            radial-gradient(640px 260px at 14% 12%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(620px 300px at 88% 88%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 55%, #0c3915 100%);
        color: #ffffff;
        overflow: clip;
    }

    .vacweb-hero__inner {
        max-inline-size: 1180px;
        margin-inline: auto;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.25rem 2rem;
    }

    .vacweb-hero__eyebrow {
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

    .vacweb-hero__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
        flex-shrink: 0;
    }

    .vacweb-hero__title {
        margin: 0;
        text-align: start;
        font-size: clamp(1.85rem, 1.35rem + 1.6vw, 2.7rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.12;
        color: #ffffff;
    }

    .vacweb-hero__sub {
        margin: 0.55rem 0 0;
        font-size: clamp(0.95rem, 0.9rem + 0.18vw, 1.05rem);
        line-height: 1.58;
        color: rgba(226, 248, 231, 0.88);
        max-inline-size: 58ch;
    }

    .vacweb-hero__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.65rem;
    }

    .vacweb-hero__track {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.32);
        color: #ffffff !important;
        font-size: 0.86rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color 150ms ease, transform 150ms ease;
    }

    .vacweb-hero__track:hover {
        background: rgba(255, 255, 255, 0.26);
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    .vacweb-hero__track:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .vacweb-main {
        max-inline-size: 1180px;
        margin-inline: auto;
        padding: 0 clamp(1rem, 3vw, 2rem) clamp(3rem, 5vw, 4.5rem);
        margin-block-start: -1.75rem;
        position: relative;
        z-index: 2;
    }

    .vacweb-search-bar {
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

    .vacweb-search-field {
        position: relative;
        flex: 1 1 260px;
        display: flex;
        align-items: center;
    }

    .vacweb-search-field svg {
        position: absolute;
        inset-inline-start: 0.9rem;
        color: #546e59;
        pointer-events: none;
    }

    .vacweb-search-input {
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

    .vacweb-search-input:focus {
        background: #ffffff;
        border-color: #15803d;
        outline: 2px solid rgba(21, 128, 61, 0.22);
        outline-offset: 0;
    }

    .vacweb-count-pill {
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

    .vacweb-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.25rem;
        align-items: stretch;
    }

    @media (max-width: 980px) {
        .vacweb-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .vacweb-grid {
            grid-template-columns: 1fr;
        }
    }

    .vacweb-card {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
        min-inline-size: 0;
        padding: 1.25rem;
        border-radius: 1.15rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 12px 28px -22px rgba(8, 36, 14, 0.35);
        transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
    }

    .vacweb-card:hover {
        transform: translateY(-3px);
        border-color: rgba(20, 122, 45, 0.28);
        box-shadow: 0 20px 38px -22px rgba(8, 36, 14, 0.32);
    }

    .vacweb-card[hidden] {
        display: none;
    }

    .vacweb-card__image {
        display: block;
        inline-size: calc(100% + 2.5rem);
        block-size: 180px;
        margin: -1.25rem -1.25rem 0;
        border-radius: 1.15rem 1.15rem 0 0;
        object-fit: cover;
        background: #eef4ef;
    }

    .vacweb-card__top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .vacweb-card__icon {
        inline-size: 44px;
        block-size: 44px;
        border-radius: 0.85rem;
        background: #eef7f0;
        border: 1px solid rgba(20, 122, 45, 0.16);
        color: #145c23;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .vacweb-card__badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.24rem 0.68rem;
        border-radius: 999px;
        background: #eef7f0;
        border: 1px solid rgba(20, 122, 45, 0.18);
        color: #145c23;
        font-size: 0.73rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .vacweb-card__badge-dot {
        inline-size: 6px;
        block-size: 6px;
        border-radius: 50%;
        background: #16a34a;
    }

    .vacweb-card__title {
        margin: 0;
        font-size: 1.08rem;
        font-weight: 700;
        line-height: 1.32;
        color: #0e2a14;
        text-wrap: balance;
    }

    .vacweb-card__desc {
        margin: 0;
        font-size: 0.89rem;
        line-height: 1.56;
        color: #48614d;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .vacweb-card__foot {
        margin-block-start: auto;
        padding-top: 0.85rem;
        border-top: 1px solid rgba(16, 62, 24, 0.08);
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.55rem;
    }

    @media (max-width: 400px) {
        .vacweb-card__foot {
            grid-template-columns: 1fr;
        }
    }

    .vacweb-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        min-block-size: 42px;
        padding: 0.5rem 0.9rem;
        border-radius: 999px;
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        white-space: nowrap;
        transition: background-color 150ms ease, color 150ms ease, transform 150ms ease;
    }

    .vacweb-btn:hover {
        transform: translateY(-1px);
    }

    .vacweb-btn:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .vacweb-btn--outline {
        background: #eef7f0;
        border-color: rgba(20, 122, 45, 0.22);
        color: #0f5f22;
    }

    .vacweb-btn--outline:hover {
        background: #ddf0e2;
        color: #0b4619;
    }

    .vacweb-btn--primary {
        background: #147a2d;
        color: #ffffff !important;
    }

    .vacweb-btn--primary:hover {
        background: #0f5c22;
        color: #ffffff !important;
    }

    .vacweb-empty {
        text-align: center;
        padding: 3rem 1.25rem;
        border-radius: 1.15rem;
        background: #ffffff;
        border: 1px dashed rgba(16, 62, 24, 0.2);
        color: #4c6451;
    }

    .vacweb-empty[hidden] {
        display: none;
    }

    .vacweb-empty__title {
        margin: 0 0 0.4rem;
        font-size: 1.05rem;
        font-weight: 700;
        color: #132d18;
    }

    .vacweb-empty__text {
        margin: 0 0 1.1rem;
        font-size: 0.9rem;
    }

    /* Modal nativo <dialog> de requisitos */
    dialog.vacweb-dialog {
        margin: auto;
        padding: 0;
        border: 1px solid rgba(16, 62, 24, 0.18);
        border-radius: 1.25rem;
        inline-size: min(720px, calc(100vw - 1.5rem));
        max-block-size: min(88dvh, 800px);
        background: #ffffff;
        color: #122917;
        box-shadow: 0 28px 60px -18px rgba(4, 20, 8, 0.5);
        overflow: hidden;
    }

    dialog.vacweb-dialog[open] {
        display: flex;
        flex-direction: column;
    }

    dialog.vacweb-dialog:modal {
        overscroll-behavior: contain;
    }

    dialog.vacweb-dialog::backdrop {
        background: rgba(6, 24, 10, 0.65);
        backdrop-filter: blur(4px);
        overflow: hidden;
        overscroll-behavior: contain;
    }

    .vacweb-dialog__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.3rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 100%);
        color: #ffffff;
        flex-shrink: 0;
    }

    .vacweb-dialog__title {
        margin: 0;
        text-align: start;
        font-size: 1.06rem;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.3;
    }

    .vacweb-dialog__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 36px;
        block-size: 36px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.26);
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        cursor: pointer;
        flex-shrink: 0;
    }

    .vacweb-dialog__close:hover {
        background: rgba(255, 255, 255, 0.26);
    }

    .vacweb-dialog__close:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .vacweb-dialog__body {
        padding: 1.25rem 1.3rem;
        overflow-y: auto;
        flex: 1 1 auto;
        min-block-size: 0;
    }

    .vacweb-dialog__lead {
        margin: 0 0 1rem;
        padding: 0.85rem 1rem;
        border-radius: 0.85rem;
        background: #f2f8f3;
        border-inline-start: 3px solid #15803d;
        font-size: 0.9rem;
        line-height: 1.55;
        color: #16371d;
        white-space: pre-line;
    }

    .vacweb-req-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.8rem;
    }

    @media (max-width: 600px) {
        .vacweb-req-grid {
            grid-template-columns: 1fr;
        }
    }

    .vacweb-req-item {
        padding: 0.8rem 0.95rem;
        border-radius: 0.85rem;
        background: #f9fcfa;
        border: 1px solid rgba(16, 62, 24, 0.1);
    }

    .vacweb-req-item--full {
        grid-column: 1 / -1;
    }

    .vacweb-req-item__label {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #4f6b55;
        margin-bottom: 0.28rem;
    }

    .vacweb-req-item__text {
        margin: 0;
        font-size: 0.88rem;
        line-height: 1.5;
        color: #1a3320;
        white-space: pre-line;
    }

    .vacweb-dialog__foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.6rem;
        padding: 0.9rem 1.3rem;
        border-top: 1px solid rgba(16, 62, 24, 0.08);
        background: #f9fcfa;
        flex-shrink: 0;
    }

    @media (prefers-reduced-motion: reduce) {
        .vacweb-card,
        .vacweb-btn,
        .vacweb-hero__track {
            transition: none;
        }
    }
</style>

@php
    $totalVacantes = $vacantes->count();
@endphp

<main class="vacweb-page">
    <section class="vacweb-hero" aria-labelledby="vacweb-heading">
        <div class="vacweb-hero__inner">
            <div>
                <div class="vacweb-hero__eyebrow">
                    <span class="vacweb-hero__dot" aria-hidden="true"></span>
                    <span>Talento Humano</span>
                </div>
                <h1 id="vacweb-heading" class="vacweb-hero__title">Trabaje con Nosotros</h1>
                <p class="vacweb-hero__sub">
                    Explora nuestras convocatorias laborales activas y sé parte del equipo de Palmas Oleaginosas Bucarelia S.A.S.
                </p>
            </div>

            <div class="vacweb-hero__actions">
                <button
                    type="button"
                    class="vacweb-hero__track"
                    command="show-modal"
                    commandfor="vacweb-consulta-dialog"
                    data-open-consulta
                >
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <span>Consultar mi postulación</span>
                </button>
            </div>
        </div>
    </section>

    <div class="vacweb-main">
        <search>
            <div class="vacweb-search-bar">
                <div class="vacweb-search-field">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <label for="vacweb-search" class="visually-hidden">Buscar vacante disponible</label>
                    <input
                        id="vacweb-search"
                        type="search"
                        class="vacweb-search-input"
                        placeholder="Buscar por cargo, estudios o perfil requerido..."
                        autocomplete="off"
                    >
                </div>

                <span
                    id="vacweb-count"
                    class="vacweb-count-pill"
                    aria-live="polite"
                    data-total="{{ $totalVacantes }}"
                >
                    {{ $totalVacantes }} {{ $totalVacantes === 1 ? 'vacante disponible' : 'vacantes disponibles' }}
                </span>
            </div>
        </search>

        @if($totalVacantes > 0)
            <section class="vacweb-grid" aria-label="Vacantes laborales disponibles">
                @foreach($vacantes as $v)
                    @php
                        $searchText = mb_strtolower(
                            $v->titulo . ' '
                            . $v->descripcion . ' '
                            . $v->estudios . ' '
                            . $v->conocimientos . ' '
                            . $v->destrezas . ' '
                            . $v->experiencia . ' '
                            . $v->requisitos_adicionales
                        );

                        $payload = [
                            'titulo' => $v->titulo,
                            'descripcion' => $v->descripcion,
                            'imagen_url' => $v->imagen ? asset('storage/' . $v->imagen) : null,
                            'estudios' => $v->estudios,
                            'experiencia' => $v->experiencia,
                            'conocimientos' => $v->conocimientos,
                            'destrezas' => $v->destrezas,
                            'requisitos_adicionales' => $v->requisitos_adicionales,
                            'apply_url' => route('postular.create', $v->id),
                        ];
                    @endphp

                    <article
                        class="vacweb-card"
                        data-vacweb-item
                        data-search-text="{{ $searchText }}"
                    >
                        @if($v->imagen)
                            <img
                                class="vacweb-card__image"
                                src="{{ asset('storage/' . $v->imagen) }}"
                                alt="Imagen de {{ $v->titulo }}"
                                loading="lazy"
                            >
                        @endif

                        <div class="vacweb-card__top">
                            <span class="vacweb-card__icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                                </svg>
                            </span>

                            <span class="vacweb-card__badge">
                                <span class="vacweb-card__badge-dot" aria-hidden="true"></span>
                                <span>Activa</span>
                            </span>
                        </div>

                        <h2 class="vacweb-card__title">{{ $v->titulo }}</h2>
                        <p class="vacweb-card__desc">{{ $v->descripcion }}</p>

                        <div class="vacweb-card__foot">
                            <button
                                type="button"
                                class="vacweb-btn vacweb-btn--outline"
                                data-vac-req
                                data-vacante='@json($payload, JSON_HEX_APOS | JSON_HEX_AMP)'
                            >
                                <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <span>Requisitos</span>
                            </button>

                            <a href="{{ route('postular.create', $v->id) }}" class="vacweb-btn vacweb-btn--primary">
                                <span>Postularse</span>
                                <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="5" y1="12" x2="19" y2="12" />
                                    <polyline points="12 5 19 12 12 19" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </section>

            <div id="vacweb-empty-search" class="vacweb-empty" hidden>
                <h2 class="vacweb-empty__title">Sin coincidencias</h2>
                <p class="vacweb-empty__text">Intenta con otra palabra clave para encontrar vacantes disponibles.</p>
            </div>
        @else
            <div class="vacweb-empty">
                <h2 class="vacweb-empty__title">No hay vacantes abiertas por el momento</h2>
                <p class="vacweb-empty__text">Si ya aplicaste anteriormente, puedes revisar el estado de tu proceso aquí.</p>
                <button
                    type="button"
                    class="vacweb-btn vacweb-btn--primary"
                    command="show-modal"
                    commandfor="vacweb-consulta-dialog"
                    data-open-consulta
                >Consultar estado de mi postulación</button>
            </div>
        @endif
    </div>
</main>

<dialog id="vacweb-req-dialog" class="vacweb-dialog" closedby="any" aria-labelledby="vacweb-req-title">
    <div class="vacweb-dialog__head">
        <h1 id="vacweb-req-title" class="vacweb-dialog__title">Requisitos de la vacante</h1>
        <button type="button" id="vacweb-req-close" class="vacweb-dialog__close" aria-label="Cerrar requisitos" autofocus>
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="vacweb-dialog__body">
        <p id="vacweb-req-desc" class="vacweb-dialog__lead"></p>

        <div class="vacweb-req-grid">
            <div class="vacweb-req-item">
                <div class="vacweb-req-item__label">Estudios realizados</div>
                <p id="vacweb-req-estudios" class="vacweb-req-item__text"></p>
            </div>

            <div class="vacweb-req-item">
                <div class="vacweb-req-item__label">Experiencia</div>
                <p id="vacweb-req-experiencia" class="vacweb-req-item__text"></p>
            </div>

            <div class="vacweb-req-item">
                <div class="vacweb-req-item__label">Conocimientos</div>
                <p id="vacweb-req-conocimientos" class="vacweb-req-item__text"></p>
            </div>

            <div class="vacweb-req-item">
                <div class="vacweb-req-item__label">Destrezas y habilidades</div>
                <p id="vacweb-req-destrezas" class="vacweb-req-item__text"></p>
            </div>

            <div id="vacweb-req-adicional-wrap" class="vacweb-req-item vacweb-req-item--full" hidden>
                <div class="vacweb-req-item__label">Requisitos adicionales</div>
                <p id="vacweb-req-adicional" class="vacweb-req-item__text"></p>
            </div>
        </div>
    </div>

    <div class="vacweb-dialog__foot">
        <button type="button" id="vacweb-req-cancel" class="vacweb-btn vacweb-btn--outline">Cerrar</button>
        <a id="vacweb-req-apply" href="#" class="vacweb-btn vacweb-btn--primary">Postularme a esta vacante</a>
    </div>
</dialog>

@include('public.partials.consulta-modal')

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('vacweb-search');
        const countLabel = document.getElementById('vacweb-count');
        const cards = Array.from(document.querySelectorAll('article[data-vacweb-item]'));
        const emptySearch = document.getElementById('vacweb-empty-search');
        const total = Number(countLabel?.getAttribute('data-total') || cards.length);

        const dialog = document.getElementById('vacweb-req-dialog');
        const reqTitle = document.getElementById('vacweb-req-title');
        const reqDesc = document.getElementById('vacweb-req-desc');
        const reqEstudios = document.getElementById('vacweb-req-estudios');
        const reqExperiencia = document.getElementById('vacweb-req-experiencia');
        const reqConocimientos = document.getElementById('vacweb-req-conocimientos');
        const reqDestrezas = document.getElementById('vacweb-req-destrezas');
        const reqAdicionalWrap = document.getElementById('vacweb-req-adicional-wrap');
        const reqAdicional = document.getElementById('vacweb-req-adicional');
        const reqApply = document.getElementById('vacweb-req-apply');
        const closeBtn = document.getElementById('vacweb-req-close');
        const cancelBtn = document.getElementById('vacweb-req-cancel');

        searchInput?.addEventListener('input', () => {
            const term = searchInput.value.trim().toLowerCase();
            let visible = 0;

            cards.forEach((card) => {
                const text = card.getAttribute('data-search-text') || '';
                const matches = term === '' || text.includes(term);
                card.hidden = !matches;
                if (matches) visible += 1;
            });

            if (emptySearch) {
                emptySearch.hidden = !(term !== '' && visible === 0 && cards.length > 0);
            }

            if (countLabel) {
                if (term !== '') {
                    countLabel.textContent = `${visible} ${visible === 1 ? 'resultado' : 'resultados'} de ${total}`;
                } else {
                    countLabel.textContent = `${total} ${total === 1 ? 'vacante disponible' : 'vacantes disponibles'}`;
                }
            }
        });

        // Light-dismiss fallback cuando closedby no está disponible
        if (dialog && !('closedBy' in HTMLDialogElement.prototype)) {
            const outside = (e) => {
                const r = dialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            let pressedOutside = false;
            dialog.addEventListener('pointerdown', (e) => { pressedOutside = outside(e); });
            dialog.addEventListener('pointerup', (e) => {
                if (pressedOutside && outside(e)) dialog.close();
            });
        }

        dialog?.addEventListener('close', () => {
            dialog.returnValue = '';
        });

        closeBtn?.addEventListener('click', () => dialog?.close('close'));
        cancelBtn?.addEventListener('click', () => dialog?.close('cancel'));

        document.addEventListener('click', (event) => {
            const btn = event.target instanceof Element ? event.target.closest('button[data-vac-req]') : null;
            if (!btn || !dialog) return;

            let vac = null;
            try { vac = JSON.parse(btn.getAttribute('data-vacante') || 'null'); } catch {}
            if (!vac) return;

            if (reqTitle) reqTitle.textContent = vac.titulo || 'Requisitos de la vacante';
            if (reqDesc) reqDesc.textContent = vac.descripcion || 'Sin descripción adicional.';
            if (reqEstudios) reqEstudios.textContent = vac.estudios || 'No especificado.';
            if (reqExperiencia) reqExperiencia.textContent = vac.experiencia || 'No especificado.';
            if (reqConocimientos) reqConocimientos.textContent = vac.conocimientos || 'No especificado.';
            if (reqDestrezas) reqDestrezas.textContent = vac.destrezas || 'No especificado.';

            if (reqAdicionalWrap && reqAdicional) {
                if (vac.requisitos_adicionales && String(vac.requisitos_adicionales).trim() !== '') {
                    reqAdicional.textContent = vac.requisitos_adicionales;
                    reqAdicionalWrap.hidden = false;
                } else {
                    reqAdicional.textContent = '';
                    reqAdicionalWrap.hidden = true;
                }
            }

            if (reqApply && vac.apply_url) {
                reqApply.href = vac.apply_url;
            }

            dialog.showModal();
        });
    });
</script>
@endsection
