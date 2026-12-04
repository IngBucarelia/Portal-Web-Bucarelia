@extends('layouts.admin')

@section('titulo', 'Panel General | Intranet Bucarelia')

@section('ContainerGlobal')

<style>
    :root {
        --lg-green-950: #0a2410;
        --lg-green-900: #123819;
        --lg-green-800: #005200;
        --lg-green-700: #26552d;
        --lg-green-600: #087706;
        --lg-green-500: #0eb044;
        --lg-mint-200: #d9f3df;
        --lg-gold-600: #8a6a00;
        --lg-gold-500: #b38c00;
        --lg-ink: #112214;
        --lg-muted: #3d5241;
        --lg-glass-bg: rgba(255, 255, 255, 0.88);
        --lg-glass-bg-strong: #ffffff;
        --lg-glass-border: rgba(16, 62, 24, 0.12);
        --lg-glass-edge: rgba(255, 255, 255, 0.96);
        --lg-shadow: 0 12px 28px -14px rgba(10, 42, 16, 0.16), 0 3px 10px -4px rgba(10, 42, 16, 0.06);
        --in-oklab: ;
    }

    @supports (background: linear-gradient(in oklab, white, black)) {
        :root {
            --in-oklab: in oklab;
        }
    }

    /* Reset seguro para el panel administrativo */
    .intra-main {
        width: 100%;
        max-width: 1320px;
        margin-inline: auto;
        margin-block-start: 0;
        padding-block-end: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 1.75rem;
    }

    .intra-main span {
        font-family: inherit !important;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .intra-main a {
        font-family: inherit !important;
        color: inherit;
        text-decoration: none;
    }

    .intra-main :is(a, button, input, [tabindex]):focus-visible {
        outline: 3px solid var(--lg-green-800);
        outline-offset: 2px;
    }

    /* Superficie Liquid Glass base */
    .glass-panel {
        position: relative;
        background: #ffffff;
        border: 1px solid var(--lg-glass-border);
        border-radius: 1.35rem;
        box-shadow:
            var(--lg-shadow),
            inset 0 1px 0 var(--lg-glass-edge),
            inset 0 -1px 0 rgba(0, 82, 0, 0.04);
        transition: transform 180ms ease-out, box-shadow 180ms ease-out, background-color 180ms ease-out;
    }

    @supports (backdrop-filter: blur(20px)) {
        .glass-panel {
            background: var(--lg-glass-bg);
            backdrop-filter: blur(18px) saturate(155%);
            -webkit-backdrop-filter: blur(18px) saturate(155%);
        }
    }

    /* Hero Liquid Glass Esmeralda */
    .intra-hero {
        position: relative;
        overflow: hidden;
        padding: clamp(1.5rem, 1rem + 2vw, 2.5rem);
        border-radius: 1.75rem;
        color: #ffffff;
        background: linear-gradient(
            135deg var(--in-oklab),
            rgba(0, 82, 0, 0.78),
            rgba(22, 61, 29, 0.84) 60%,
            rgba(12, 42, 18, 0.88)
        );
        border: 1px solid rgba(255, 255, 255, 0.28);
        box-shadow:
            0 24px 48px -18px rgba(4, 24, 9, 0.55),
            inset 0 1px 1px rgba(255, 255, 255, 0.36),
            inset 0 -1px 0 rgba(255, 255, 255, 0.1);
    }

    @supports (backdrop-filter: blur(22px)) {
        .intra-hero {
            backdrop-filter: blur(22px) saturate(170%);
            -webkit-backdrop-filter: blur(22px) saturate(170%);
        }
    }

    .intra-hero::after {
        content: "";
        position: absolute;
        inset-block-start: -45%;
        inset-inline-end: -12%;
        width: 22rem;
        height: 22rem;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(14, 176, 68, 0.32), transparent 68%);
        pointer-events: none;
    }

    .intra-hero-grid {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(0, 1fr);
        gap: 1.5rem;
        align-items: end;
    }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.35rem 0.85rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #ecfdf0 !important;
        font-size: 0.8125rem;
        font-weight: 600;
        letter-spacing: 0.01em;
        margin-block-end: 0.875rem;
    }

    .hero-title {
        margin: 0;
        font-size: clamp(1.5rem, 1.15rem + 1.5vw, 2.25rem);
        line-height: 1.2;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #ffffff;
        text-wrap: balance;
    }

    .hero-subtitle {
        margin: 0.5rem 0 0;
        font-size: 1rem;
        line-height: 1.5;
        color: rgba(236, 253, 240, 0.9);
        max-width: 56ch;
        text-wrap: pretty;
    }

    .hero-controls {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        align-items: stretch;
    }

    .hero-meta-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.5rem;
    }

    .hero-meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #f4faf5 !important;
        font-size: 0.8125rem;
        font-weight: 500;
    }

    .hero-search-form {
        position: relative;
        display: flex;
        align-items: center;
    }

    .hero-search-icon {
        position: absolute;
        inset-inline-start: 1rem;
        color: rgba(255, 255, 255, 0.85);
        pointer-events: none;
    }

    .hero-search-input {
        width: 100%;
        min-height: 48px;
        padding: 0.65rem 2.75rem 0.65rem 2.75rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.32);
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        font: inherit;
        font-size: max(0.95rem, 1em);
        transition: background-color 160ms ease, border-color 160ms ease;
    }

    .hero-search-input::placeholder {
        color: rgba(236, 253, 240, 0.78);
    }

    .hero-search-input:hover {
        background: rgba(255, 255, 255, 0.22);
    }

    .hero-search-input:focus-visible {
        outline: 3px solid #b6f2a5;
        outline-offset: 2px;
        background: rgba(255, 255, 255, 0.24);
    }

    .hero-search-clear {
        position: absolute;
        inset-inline-end: 0.35rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        min-height: 40px;
        border: 0;
        border-radius: 999px;
        background: transparent;
        color: #ffffff;
        cursor: pointer;
    }

    .hero-search-clear[hidden] {
        display: none;
    }

    .hero-search-clear:hover {
        background: rgba(255, 255, 255, 0.18);
    }

    /* Encabezados de sección */
    .section-head {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.5rem 1rem;
        margin-block-end: 1rem;
    }

    .section-heading {
        margin: 0;
        font-size: 1.125rem;
        line-height: 1.3;
        font-weight: 700;
        letter-spacing: -0.01em;
        color: var(--lg-green-950);
    }

    .section-caption {
        margin: 0;
        font-size: 0.875rem;
        color: var(--lg-muted);
    }

    /* Accesos rápidos */
    .quick-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(165px, 1fr));
        gap: 1rem;
    }

    .quick-tile {
        display: flex;
        align-items: center;
        gap: 0.875rem;
        padding: 1rem 1.125rem;
        min-height: 68px;
        border-radius: 1.25rem;
        color: var(--lg-ink) !important;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .quick-tile:hover {
        transform: translateY(-2px);
        background: var(--lg-glass-bg-strong);
        box-shadow:
            0 24px 44px -16px rgba(6, 26, 10, 0.38),
            inset 0 1px 0 #ffffff;
    }

    .quick-tile:active {
        transform: translateY(0);
    }

    .icon-badge {
        flex-shrink: 0;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.875rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(
            135deg var(--in-oklab),
            rgba(0, 82, 0, 0.14),
            rgba(14, 176, 68, 0.18)
        );
        color: var(--lg-green-800);
        border: 1px solid rgba(0, 82, 0, 0.14);
    }

    /* Módulos administrativos */
    .modules-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 1.25rem;
        align-items: stretch;
    }

    .module-card {
        container-type: inline-size;
        display: flex;
        flex-direction: column;
        padding: 1.35rem;
        border-radius: 1.375rem;
    }

    .module-card[hidden] {
        display: none;
    }

    .module-card:hover {
        background: var(--lg-glass-bg-strong);
        transform: translateY(-2px);
    }

    .module-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-block-end: 0.875rem;
        padding-block-end: 0.75rem;
        border-block-end: 1px solid rgba(0, 82, 0, 0.1);
    }

    .module-title {
        margin: 0;
        font-size: 1.05rem;
        line-height: 1.3;
        font-weight: 700;
        color: var(--lg-green-900);
        text-wrap: balance;
    }

    .module-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }

    .module-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        min-block-size: 44px;
        padding: 0.5rem 0.65rem;
        border-radius: 0.75rem;
        font-size: 0.9125rem;
        font-weight: 500;
        color: var(--lg-ink) !important;
        transition: background-color 150ms ease, color 150ms ease, transform 150ms ease;
    }

    .module-link:hover {
        background: rgba(0, 82, 0, 0.08);
        color: var(--lg-green-800) !important;
    }

    .module-link-text {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-width: 0;
    }

    .module-chevron {
        flex-shrink: 0;
        color: var(--lg-muted);
        opacity: 0.7;
        transition: transform 150ms ease, opacity 150ms ease;
    }

    .module-link:hover .module-chevron {
        transform: translateX(2px);
        opacity: 1;
        color: var(--lg-green-800);
    }

    /* Pills de estado integradas en la paleta corporativa */
    .status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.18rem 0.55rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .status-pill--emerald {
        background: rgba(0, 82, 0, 0.12);
        color: var(--lg-green-800) !important;
        border: 1px solid rgba(0, 82, 0, 0.2);
    }

    .status-pill--gold {
        background: rgba(179, 140, 0, 0.16);
        color: #6b5200 !important;
        border: 1px solid rgba(179, 140, 0, 0.34);
    }

    .status-pill--count {
        background: #b42318;
        color: #ffffff !important;
        min-width: 1.45rem;
    }

    .empty-filter {
        padding: 2rem 1.5rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
    }

    .empty-filter[hidden] {
        display: none;
    }

    .empty-filter p {
        margin: 0;
        font-size: 0.975rem;
        color: var(--lg-muted);
    }

    .btn-glass-reset {
        min-height: 44px;
        padding: 0.5rem 1.125rem;
        border-radius: 999px;
        border: 1px solid var(--lg-green-800);
        background: var(--lg-green-800);
        color: #ffffff;
        font: inherit;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-glass-reset:hover {
        background: var(--lg-green-600);
    }

    /* Sección Calendarios y Cumpleaños de Hoy */
    .bottom-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1.25rem;
        align-items: stretch;
    }

    .calendar-tile {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.35rem;
        border-radius: 1.375rem;
        color: var(--lg-ink) !important;
    }

    .calendar-tile:hover {
        background: var(--lg-glass-bg-strong);
        transform: translateY(-2px);
    }

    .calendar-tile h3 {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--lg-green-900);
    }

    .calendar-tile p {
        margin: 0.25rem 0 0;
        font-size: 0.875rem;
        color: var(--lg-muted);
    }

    .birthday-card {
        padding: 1.35rem;
        border-radius: 1.375rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .birthday-card h3 {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--lg-green-900);
        display: flex;
        align-items: center;
        gap: 0.625rem;
    }

    .birthday-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .birthday-item {
        padding: 0.625rem 0.75rem;
        border-radius: 0.875rem;
        background: rgba(0, 82, 0, 0.06);
        border: 1px solid rgba(0, 82, 0, 0.1);
    }

    .birthday-name {
        display: block;
        font-weight: 700;
        color: var(--lg-green-900);
        font-size: 0.9375rem;
    }

    .birthday-role {
        display: block;
        font-size: 0.8125rem;
        color: var(--lg-muted);
    }

    .birthday-empty {
        margin: 0;
        font-size: 0.9rem;
        color: var(--lg-muted);
    }

    .visually-hidden:where(:not(:focus-within, :active)) {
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

    @media (max-width: 900px) {
        .intra-main {
            margin-block-start: 6.25rem;
        }

        .intra-hero-grid {
            grid-template-columns: 1fr;
        }

        .hero-meta-row {
            justify-content: flex-start;
        }
    }

    @media (prefers-reduced-transparency: reduce) {
        .glass-panel {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }

        .intra-hero {
            background: #12481a;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .glass-panel,
        .quick-tile,
        .module-card,
        .module-link,
        .module-chevron,
        .calendar-tile,
        .hero-search-input {
            transition: none;
        }

        .quick-tile:hover,
        .module-card:hover,
        .calendar-tile:hover {
            transform: none;
        }
    }

    @media (forced-colors: active) {
        .glass-panel,
        .intra-hero {
            background: Canvas;
            color: CanvasText;
            border: 2px solid CanvasText;
        }

        .intra-main :is(a, button, input, [tabindex]):focus-visible {
            outline: 2px solid Highlight;
        }
    }
</style>

<div class="intra-main">
    {{-- HERO LIQUID GLASS --}}
    <header class="intra-hero">
        <div class="intra-hero-grid">
            <div>
                <div class="hero-eyebrow">
                    <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2L2 7l10 5 10-5-10-5z" />
                        <path d="M2 17l10 5 10-5" />
                        <path d="M2 12l10 5 10-5" />
                    </svg>
                    <span>Intranet Corporativa · Palmas Oleaginosas Bucarelia S.A.S.</span>
                </div>
                <h1 class="hero-title">¿Qué deseas gestionar hoy?</h1>
                <p class="hero-subtitle">
                    Bienvenido, {{ auth()->user()->name }}. Accede de forma directa a tus módulos, documentos y calendarios corporativos.
                </p>
            </div>

            <div class="hero-controls">
                <div class="hero-meta-row">
                    <span class="hero-meta-pill">
                        <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        <span>{{ ucfirst(now()->translatedFormat('l, j \\d\\e F')) }}</span>
                    </span>
                    @if(auth()->user()->isAdmin())
                        <span class="hero-meta-pill">Administrador</span>
                    @elseif(auth()->user()->effectiveRol())
                        <span class="hero-meta-pill">{{ auth()->user()->effectiveRol()->nombre }}</span>
                    @endif
                </div>

                <search>
                    <form class="hero-search-form" role="search" onsubmit="return false;">
                        <label for="module-filter" class="visually-hidden">Buscar módulo o acción</label>
                        <svg class="hero-search-icon" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        <input
                            id="module-filter"
                            type="search"
                            class="hero-search-input"
                            placeholder="Buscar módulo o acción (SGC, reservas, vacantes...)"
                            autocomplete="off"
                            spellcheck="false"
                        >
                        <button id="module-filter-clear" type="button" class="hero-search-clear" aria-label="Limpiar búsqueda" hidden>
                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </form>
                </search>
            </div>
        </div>
    </header>

    {{-- ACCESOS RÁPIDOS --}}
    <section aria-labelledby="quick-heading">
        <div class="section-head">
            <h2 id="quick-heading" class="section-heading">Accesos Rápidos</h2>
            <p class="section-caption">Consulta inmediata de uso diario</p>
        </div>

        <div class="quick-grid">
            <a href="{{ route('noticias') }}" class="glass-panel quick-tile">
                <span class="icon-badge" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2" />
                        <path d="M18 14h-8" />
                        <path d="M15 18h-5" />
                        <path d="M10 6h8v4h-8V6Z" />
                    </svg>
                </span>
                <span>Noticias</span>
            </a>

            @if(auth()->user()->tieneAlgunPermiso(['eventos.view', 'eventos.manage']))
                <a href="{{ route('boletines.index') }}" class="glass-panel quick-tile">
                    <span class="icon-badge" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                        </svg>
                    </span>
                    <span>Boletines</span>
                </a>

                <a href="{{ route('eventos.index') }}" class="glass-panel quick-tile">
                    <span class="icon-badge" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                    </span>
                    <span>Eventos</span>
                </a>
            @endif

            @if(auth()->user()->tieneAlgunPermiso(['documentos.view', 'documentos.manage']))
                <a href="{{ route('consultaDoc') }}" class="glass-panel quick-tile">
                    <span class="icon-badge" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                        </svg>
                    </span>
                    <span>Documentos</span>
                </a>
            @endif

            @if(auth()->user()->tieneAlgunPermiso(['cumpleanos.view', 'cumpleanos.manage']))
                <a href="{{ route('cumpleanos.index') }}" class="glass-panel quick-tile">
                    <span class="icon-badge" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8" />
                            <path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1" />
                            <path d="M2 21h20" />
                            <path d="M7 8v3" />
                            <path d="M12 8v3" />
                            <path d="M17 8v3" />
                        </svg>
                    </span>
                    <span>Cumpleaños</span>
                </a>
            @endif
        </div>
    </section>

    {{-- MÓDULOS ADMINISTRATIVOS Y OPERATIVOS --}}
    <section aria-labelledby="modules-heading">
        <div class="section-head">
            <h2 id="modules-heading" class="section-heading">Módulos Administrativos</h2>
            <p id="modules-count" class="section-caption" aria-live="polite"></p>
        </div>

        <div id="modules-grid" class="modules-grid">
            @if(auth()->user()->tieneAlgunPermiso(['documentos.view', 'documentos.manage']))
                <article class="glass-panel module-card" data-search="documentos politicas power bi circulares">
                    <header class="module-header">
                        <span class="icon-badge" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                            </svg>
                        </span>
                        <h3 class="module-title">Documentos</h3>
                    </header>
                    <ul class="module-list">
                        <li>
                            <a href="{{ route('consultaDoc') }}" class="module-link">
                                <span class="module-link-text">Ver documentos</span>
                                <span class="module-chevron" aria-hidden="true">›</span>
                            </a>
                        </li>
                        @if(auth()->user()->tienePermiso('documentos.manage'))
                            <li>
                                <a href="{{ route('registrarDocumento','doc') }}" class="module-link">
                                    <span class="module-link-text">Agregar documentos</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('registrarDocumento','politicas') }}" class="module-link">
                                    <span class="module-link-text">Agregar políticas</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.powerbi') }}" class="module-link">
                                    <span class="module-link-text">Power BI</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('circular.crear') }}" class="module-link">
                                    <span class="module-link-text">Circulares</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </article>
            @endif

            @if(auth()->user()->tieneAlgunPermiso(['sgc.view', 'sgc.manage']))
                <article class="glass-panel module-card" data-search="sistema gestion calidad sgc documentos descargas procesos">
                    <header class="module-header">
                        <span class="icon-badge" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                <polyline points="9 12 11 14 15 10" />
                            </svg>
                        </span>
                        <h3 class="module-title">Sistema de Gestión de la Calidad</h3>
                    </header>
                    <ul class="module-list">
                        <li>
                            <a href="{{ route('sgc.documentos.index') }}" class="module-link">
                                <span class="module-link-text">Ver documentos SGC</span>
                                <span class="module-chevron" aria-hidden="true">›</span>
                            </a>
                        </li>
                        @if(auth()->user()->tienePermiso('sgc.manage'))
                            <li>
                                <a href="{{ route('sgc.documentos.create') }}" class="module-link">
                                    <span class="module-link-text">Cargar documento SGC</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('sgc.descargas.index') }}" class="module-link">
                                    <span class="module-link-text">Historial de descargas</span>
                                    @if($contadorDescargas > 0)
                                        <span class="status-pill status-pill--count">{{ $contadorDescargas }}</span>
                                    @else
                                        <span class="module-chevron" aria-hidden="true">›</span>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('procesos.index') }}" class="module-link">
                                    <span class="module-link-text">Administrar Procesos</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </article>
            @endif

            @if(auth()->user()->tieneAlgunPermiso(['sitio_publico.manage', 'banners.manage', 'pqrs.manage']))
                <article class="glass-panel module-card" data-search="admin sitio web público productos modales carrusel de inicio noticias banners pqrs">
                    <header class="module-header">
                        <span class="icon-badge" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="2" y1="12" x2="22" y2="12" />
                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                            </svg>
                        </span>
                        <h3 class="module-title">Sitio Web Público y PQRS</h3>
                    </header>
                    <ul class="module-list">
                        @if(auth()->user()->tienePermiso('sitio_publico.manage'))
                            <li>
                                <a href="{{ route('productos.index') }}" class="module-link">
                                    <span class="module-link-text">Productos</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('modal.index') }}" class="module-link">
                                    <span class="module-link-text">Modales</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('carrusel.index') }}" class="module-link">
                                    <span class="module-link-text">Carrusel de inicio</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.noticias.index') }}" class="module-link">
                                    <span class="module-link-text">Noticias</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->tienePermiso('banners.manage'))
                            <li>
                                <a href="{{ route('banners.index') }}" class="module-link">
                                    <span class="module-link-text">Banners por sección</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->tienePermiso('pqrs.manage'))
                            <li>
                                <a href="{{ route('responderPqrs') }}" class="module-link">
                                    <span class="module-link-text">PQRS</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </article>
            @endif

            @if(auth()->user()->tieneAlgunPermiso(['usuarios.manage', 'roles.manage']))
                <article class="glass-panel module-card" data-search="usuarios roles permisos cuentas listar administrar">
                    <header class="module-header">
                        <span class="icon-badge" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </span>
                        <h3 class="module-title">Usuarios y Roles</h3>
                    </header>
                    <ul class="module-list">
                        @if(auth()->user()->tienePermiso('usuarios.manage'))
                            <li>
                                <a href="{{ route('usuarios.index') }}" class="module-link">
                                    <span class="module-link-text">Listar usuarios</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->tienePermiso('roles.manage'))
                            <li>
                                <a href="{{ route('roles.index') }}" class="module-link">
                                    <span class="module-link-text">Administrar roles</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </article>
            @endif

            @if(auth()->user()->tienePermiso('vacantes.manage'))
                <article class="glass-panel module-card" data-search="vacantes admin postulaciones empleo registrar listado">
                    <header class="module-header">
                        <span class="icon-badge" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                            </svg>
                        </span>
                        <h3 class="module-title">Vacantes y Postulaciones</h3>
                    </header>
                    <ul class="module-list">
                        <li>
                            <a href="{{ route('vacantes.index') }}" class="module-link">
                                <span class="module-link-text">Listado</span>
                                <span class="module-chevron" aria-hidden="true">›</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('vacantes.create') }}" class="module-link">
                                <span class="module-link-text">Registrar</span>
                                <span class="module-chevron" aria-hidden="true">›</span>
                            </a>
                        </li>
                    </ul>
                </article>
            @endif

            @if(auth()->user()->tieneAlgunPermiso(['cumpleanos.view', 'cumpleanos.manage']))
                <article class="glass-panel module-card" data-search="cumpleanos colaboradores listado registrar calendario">
                    <header class="module-header">
                        <span class="icon-badge" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8" />
                                <path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1" />
                                <path d="M2 21h20" />
                                <path d="M7 8v3" />
                                <path d="M12 8v3" />
                                <path d="M17 8v3" />
                            </svg>
                        </span>
                        <h3 class="module-title">Cumpleaños</h3>
                    </header>
                    <ul class="module-list">
                        <li>
                            <a href="{{ route('cumpleanos.index') }}" class="module-link">
                                <span class="module-link-text">Listado</span>
                                <span class="module-chevron" aria-hidden="true">›</span>
                            </a>
                        </li>
                        @if(auth()->user()->tienePermiso('cumpleanos.manage'))
                            <li>
                                <a href="{{ route('cumpleanos.create') }}" class="module-link">
                                    <span class="module-link-text">Registrar</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('cumpleanos.calendario') }}" class="module-link">
                                <span class="module-link-text">Calendario</span>
                                <span class="module-chevron" aria-hidden="true">›</span>
                            </a>
                        </li>
                    </ul>
                </article>
            @endif

            @if(auth()->user()->tieneAlgunPermiso(['reservas.view', 'reservas.approve', 'reservas.attend', 'reservas.admin']))
                <article class="glass-panel module-card" data-search="reservas salas recursos pendientes aprobadas administrar">
                    <header class="module-header">
                        <span class="icon-badge" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18" />
                                <path d="M5 21V7l8-4v18" />
                                <path d="M19 21V11l-6-4" />
                                <path d="M9 9v.01" />
                                <path d="M9 12v.01" />
                                <path d="M9 15v.01" />
                                <path d="M9 18v.01" />
                            </svg>
                        </span>
                        <h3 class="module-title">Reservas de Salas</h3>
                    </header>
                    <ul class="module-list">
                        @if(auth()->user()->tienePermiso('reservas.view'))
                            <li>
                                <a href="{{ route('reservas.index') }}" class="module-link">
                                    <span class="module-link-text">Ver reservas</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('reservas.create') }}" class="module-link">
                                    <span class="module-link-text">Nueva reserva</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->tienePermiso('reservas.approve'))
                            <li>
                                <a href="{{ route('reservas.pendientes') }}" class="module-link">
                                    <span class="module-link-text">Reservas Pendientes</span>
                                    <span class="status-pill status-pill--gold">Aprobar</span>
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->tienePermiso('reservas.attend'))
                            <li>
                                <a href="{{ route('reservas.aprobadas') }}" class="module-link">
                                    <span class="module-link-text">Reservas Aprobadas</span>
                                    <span class="status-pill status-pill--emerald">Atender</span>
                                </a>
                            </li>
                        @endif
                        @if(auth()->user()->tienePermiso('reservas.admin'))
                            <li>
                                <a href="{{ route('salas.index') }}" class="module-link">
                                    <span class="module-link-text">Administrar salas</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('recursos.index') }}" class="module-link">
                                    <span class="module-link-text">Administrar recursos</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </article>
            @endif

            @if(auth()->user()->tieneAlgunPermiso(['eventos.view', 'eventos.manage']))
                <article class="glass-panel module-card" data-search="boletines pdf listado registrar">
                    <header class="module-header">
                        <span class="icon-badge" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="16" y1="13" x2="8" y2="13" />
                                <line x1="16" y1="17" x2="8" y2="17" />
                            </svg>
                        </span>
                        <h3 class="module-title">Boletines</h3>
                    </header>
                    <ul class="module-list">
                        <li>
                            <a href="{{ route('boletines.index') }}" class="module-link">
                                <span class="module-link-text">Listado</span>
                                <span class="module-chevron" aria-hidden="true">›</span>
                            </a>
                        </li>
                        @if(auth()->user()->tienePermiso('eventos.manage'))
                            <li>
                                <a href="{{ route('boletines.create') }}" class="module-link">
                                    <span class="module-link-text">Registrar</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </article>

                <article class="glass-panel module-card" data-search="zona eventos calendario muro registrar">
                    <header class="module-header">
                        <span class="icon-badge" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                <line x1="16" y1="2" x2="16" y2="6" />
                                <line x1="8" y1="2" x2="8" y2="6" />
                                <line x1="3" y1="10" x2="21" y2="10" />
                            </svg>
                        </span>
                        <h3 class="module-title">Zona de Eventos</h3>
                    </header>
                    <ul class="module-list">
                        <li>
                            <a href="{{ route('eventos.index') }}" class="module-link">
                                <span class="module-link-text">Ver Eventos</span>
                                <span class="module-chevron" aria-hidden="true">›</span>
                            </a>
                        </li>
                        @if(auth()->user()->tienePermiso('eventos.manage'))
                            <li>
                                <a href="{{ route('eventos.create') }}" class="module-link">
                                    <span class="module-link-text">Registrar Evento</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="{{ route('eventos.calendario') }}" class="module-link">
                                <span class="module-link-text">Ver Calendario</span>
                                <span class="module-chevron" aria-hidden="true">›</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('eventos.feed') }}" class="module-link">
                                <span class="module-link-text">Muro de Eventos</span>
                                <span class="module-chevron" aria-hidden="true">›</span>
                            </a>
                        </li>
                    </ul>
                </article>
            @endif

            @if(auth()->user()->tieneAlgunPermiso(['multimedia.view', 'multimedia.manage']))
                <article class="glass-panel module-card" data-search="multimedia biblioteca videos imagenes cargar">
                    <header class="module-header">
                        <span class="icon-badge" aria-hidden="true">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="23 7 16 12 23 17 23 7" />
                                <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
                            </svg>
                        </span>
                        <h3 class="module-title">Zona Multimedia</h3>
                    </header>
                    <ul class="module-list">
                        <li>
                            <a href="{{ route('multimedias.index') }}" class="module-link">
                                <span class="module-link-text">Biblioteca Multimedia</span>
                                <span class="module-chevron" aria-hidden="true">›</span>
                            </a>
                        </li>
                        @if(auth()->user()->tienePermiso('multimedia.manage'))
                            <li>
                                <a href="{{ route('multimedias.create') }}" class="module-link">
                                    <span class="module-link-text">Cargar Video o Imagen</span>
                                    <span class="module-chevron" aria-hidden="true">›</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </article>
            @endif
        </div>

        <div id="modules-empty" class="glass-panel empty-filter" role="status" aria-live="polite" hidden>
            <p>No se encontraron módulos que coincidan con tu búsqueda.</p>
            <button id="modules-empty-reset" type="button" class="btn-glass-reset">Mostrar todos los módulos</button>
        </div>
    </section>

    {{-- CALENDARIOS Y CUMPLEAÑOS DE HOY --}}
    <section aria-labelledby="calendars-heading">
        <div class="section-head">
            <h2 id="calendars-heading" class="section-heading">Calendarios y Celebraciones</h2>
            <p class="section-caption">Agenda corporativa del día</p>
        </div>

        <div class="bottom-grid">
            <a href="{{ route('eventos.calendario') }}" class="glass-panel calendar-tile">
                <span class="icon-badge" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                </span>
                <div>
                    <h3>Calendario de Eventos</h3>
                    <p>Consulta fechas y actividades programadas</p>
                </div>
            </a>

            <a href="{{ route('cumpleanos.calendario') }}" class="glass-panel calendar-tile">
                <span class="icon-badge" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8" />
                        <path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1" />
                        <path d="M2 21h20" />
                        <path d="M7 8v3" />
                        <path d="M12 8v3" />
                        <path d="M17 8v3" />
                    </svg>
                </span>
                <div>
                    <h3>Calendario de Cumpleaños</h3>
                    <p>Revisa los cumpleaños del mes</p>
                </div>
            </a>

            <article class="glass-panel birthday-card">
                <h3>
                    <span class="icon-badge" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                        </svg>
                    </span>
                    <span>Cumpleaños de Hoy</span>
                </h3>

                @if($cumpleanosHoy->isNotEmpty())
                    <ul class="birthday-list">
                        @foreach($cumpleanosHoy as $c)
                            <li class="birthday-item">
                                <span class="birthday-name">{{ $c->nombre }}</span>
                                <span class="birthday-role">{{ $c->cargo }} · {{ $c->area }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="birthday-empty">No hay cumpleaños registrados para hoy.</p>
                @endif
            </article>
        </div>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const filterInput = document.getElementById('module-filter');
        const clearBtn = document.getElementById('module-filter-clear');
        const countEl = document.getElementById('modules-count');
        const emptyEl = document.getElementById('modules-empty');
        const emptyResetBtn = document.getElementById('modules-empty-reset');
        const cards = Array.from(document.querySelectorAll('#modules-grid .module-card'));

        if (!filterInput || !cards.length) return;

        const normalize = (str) => (str || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();

        const applyFilter = () => {
            const q = normalize(filterInput.value);
            let visible = 0;

            cards.forEach((card) => {
                const haystack = normalize(card.dataset.search + ' ' + card.textContent);
                const matches = !q || haystack.includes(q);
                card.hidden = !matches;
                if (matches) visible += 1;
            });

            if (clearBtn) clearBtn.hidden = !q;
            if (emptyEl) emptyEl.hidden = visible > 0;
            if (countEl) {
                countEl.textContent = q
                    ? `${visible} de ${cards.length} módulos`
                    : `${cards.length} módulos disponibles`;
            }
        };

        const resetFilter = () => {
            filterInput.value = '';
            applyFilter();
            filterInput.focus();
        };

        filterInput.addEventListener('input', applyFilter);
        if (clearBtn) clearBtn.addEventListener('click', resetFilter);
        if (emptyResetBtn) emptyResetBtn.addEventListener('click', resetFilter);

        applyFilter();
    });
</script>

@endsection
