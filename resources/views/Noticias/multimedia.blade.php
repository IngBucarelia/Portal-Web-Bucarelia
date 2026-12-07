@extends('layouts.plantilla')

@section('meta_description', 'Explora nuestras publicaciones oficiales en redes sociales, contenido audiovisual y canales de Palmas Oleaginosas Bucarelia S.A.S.')
@section('titulo', 'Bucarelia - Multimedia')

@section('ContainerGlobal')
<style>
    .multi-web {
        background: #f4f8f5;
        color: #122917;
        font-family: 'Poppins', 'Roboto', system-ui, sans-serif;
        min-block-size: calc(100dvh - 180px);
        overflow-x: clip;
    }

    .multi-web *,
    .multi-web *::before,
    .multi-web *::after {
        box-sizing: border-box;
    }

    /* Neutralizar reglas globales heredadas de public/css/estilos.css */
    :where(.multi-web) :is(span, a) {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .multi-sr-only:where(:not(:focus-within, :active)) {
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

    /* Header idéntico al patrón de Noticias */
    .multi-hero {
        position: relative;
        padding: clamp(6.5rem, 8.5vw, 7.6rem) clamp(1rem, 3vw, 2rem) clamp(3.4rem, 5vw, 4.4rem);
        background:
            radial-gradient(640px 260px at 14% 12%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(620px 300px at 88% 88%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 55%, #0c3915 100%);
        color: #ffffff;
        overflow: clip;
    }

    .multi-hero__inner {
        max-inline-size: 1180px;
        margin-inline: auto;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.25rem 2rem;
    }

    .multi-hero__eyebrow {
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

    .multi-hero__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
        flex-shrink: 0;
    }

    .multi-hero__title {
        margin: 0;
        text-align: start;
        font-size: clamp(1.85rem, 1.35rem + 1.6vw, 2.7rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.12;
        color: #ffffff;
        text-wrap: balance;
    }

    .multi-hero__sub {
        margin: 0.55rem 0 0;
        font-size: clamp(0.95rem, 0.9rem + 0.18vw, 1.05rem);
        line-height: 1.58;
        color: rgba(226, 248, 231, 0.88);
        max-inline-size: 58ch;
        text-wrap: pretty;
    }

    .multi-hero__stat {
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

    /* Contenedor principal solapado al hero igual que Noticias */
    .multi-main {
        max-inline-size: 1180px;
        margin-inline: auto;
        padding: 0 clamp(1rem, 3vw, 2rem) clamp(3.25rem, 5.5vw, 4.75rem);
        margin-block-start: -1.75rem;
        position: relative;
        z-index: 2;
        display: grid;
        gap: 1.75rem;
    }

    /* Barra flotante de redes sociales oficiales */
    .multi-channels-bar {
        display: grid;
        gap: 0.95rem;
        padding: clamp(0.95rem, 2.2vw, 1.2rem);
        border-radius: 1.2rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.12);
        box-shadow: 0 18px 36px -22px rgba(8, 36, 14, 0.28);
    }

    .multi-channels-bar__top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
    }

    .multi-channels-bar__heading {
        margin: 0;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #3f5c45;
    }

    .multi-channels-bar__hint {
        margin: 0;
        font-size: 0.82rem;
        color: #546e59;
    }

    .multi-social-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        grid-auto-rows: 1fr;
        gap: 0.7rem;
        align-items: stretch;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .multi-social-item {
        min-inline-size: 0;
        display: flex;
    }

    .multi-social-card {
        display: flex;
        align-items: center;
        gap: 0.68rem;
        inline-size: 100%;
        block-size: 100%;
        min-block-size: 54px;
        min-inline-size: 0;
        padding: 0.62rem 0.78rem;
        border-radius: 0.9rem;
        border: 1px solid rgba(16, 62, 24, 0.12);
        background: #f8fbf9;
        color: #16301b;
        text-decoration: none;
        transition: transform 150ms ease, border-color 150ms ease, background-color 150ms ease, box-shadow 150ms ease;
    }

    .multi-social-card:hover {
        transform: translateY(-2px);
        border-color: var(--net-accent, #146c2a);
        background: #ffffff;
        box-shadow: 0 12px 24px -18px rgba(10, 40, 16, 0.35);
    }

    .multi-social-card:focus-visible {
        outline: 3px solid #eab308;
        outline-offset: 2px;
    }

    .multi-social-card__icon {
        display: grid;
        place-items: center;
        inline-size: 36px;
        block-size: 36px;
        flex: 0 0 36px;
        border-radius: 0.68rem;
        background: var(--net-bg, #edf6ef);
        color: var(--net-accent, #146c2a);
        border: 1px solid rgba(16, 62, 24, 0.08);
    }

    .multi-social-card__icon svg {
        inline-size: 18px;
        block-size: 18px;
        display: block;
    }

    .multi-social-card__text {
        display: grid;
        gap: 0.08rem;
        min-inline-size: 0;
        text-align: start;
    }

    .multi-social-card__name {
        font-size: 0.84rem;
        font-weight: 700;
        line-height: 1.2;
        color: #132d18;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .multi-social-card__sub {
        font-size: 0.72rem;
        font-weight: 500;
        line-height: 1.2;
        color: #546e59;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Sección de publicaciones */
    .multi-feed-sec {
        display: grid;
        gap: 1.15rem;
    }

    .multi-feed-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem 1.5rem;
        padding-inline: 0.15rem;
    }

    .multi-feed-header__copy {
        display: grid;
        gap: 0.38rem;
        text-align: start;
    }

    .multi-feed-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.42rem;
        inline-size: fit-content;
        padding: 0.24rem 0.72rem;
        border-radius: 999px;
        background: #eaf5ed;
        border: 1px solid rgba(20, 108, 42, 0.16);
        color: #146c2a;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .multi-feed-title {
        margin: 0;
        font-size: clamp(1.38rem, 1.15rem + 0.85vw, 1.85rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.2;
        color: #143d1c;
        text-wrap: balance;
    }

    .multi-feed-sub {
        margin: 0;
        max-inline-size: 62ch;
        font-size: 0.94rem;
        line-height: 1.62;
        color: #465d4b;
        text-wrap: pretty;
    }

    .multi-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-block-size: 44px;
        padding: 0.65rem 1.35rem;
        border-radius: 999px;
        border: 1px solid #146c2a;
        background: #146c2a;
        background-color: #146c2a;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
        font-family: inherit;
        font-size: 0.9rem;
        font-weight: 700;
        line-height: 1.2;
        text-decoration: none;
        box-shadow: 0 12px 24px -16px rgba(20, 108, 42, 0.72);
        transition: background-color 160ms ease, transform 160ms ease, box-shadow 160ms ease;
    }

    .multi-btn-primary > span,
    .multi-btn-primary svg {
        color: #ffffff !important;
        font-size: inherit;
        font-weight: inherit;
    }

    .multi-btn-primary svg {
        inline-size: 17px;
        block-size: 17px;
        flex-shrink: 0;
    }

    .multi-btn-primary:hover,
    .multi-btn-primary:focus-visible {
        background: #0e4f1e;
        background-color: #0e4f1e;
        border-color: #0e4f1e;
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 16px 28px -16px rgba(14, 79, 30, 0.85);
    }

    .multi-btn-primary:focus-visible {
        outline: 3px solid #eab308;
        outline-offset: 2px;
    }

    /* Superficie del muro de publicaciones */
    .multi-feed-surface {
        padding: clamp(1rem, 2.5vw, 1.5rem);
        border-radius: 1.25rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.12);
        box-shadow: 0 18px 40px -28px rgba(8, 36, 14, 0.26);
        contain: layout style;
    }

    .multi-feed-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding-block-end: 0.95rem;
        margin-block-end: 1.1rem;
        border-bottom: 1px solid rgba(16, 62, 24, 0.09);
    }

    .multi-feed-live {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.84rem;
        font-weight: 700;
        color: #184420;
    }

    .multi-feed-live__dot {
        inline-size: 8px;
        block-size: 8px;
        border-radius: 50%;
        background: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.18);
        flex-shrink: 0;
    }

    .multi-feed-source-note {
        margin: 0;
        font-size: 0.8rem;
        color: #546e59;
    }

    .multi-feed-stage {
        position: relative;
        min-block-size: 360px;
    }

    .multi-feed-stage.is-resolved {
        min-block-size: 0;
    }

    .multi-feed-widget-wrap {
        inline-size: 100%;
        border-radius: 0.9rem;
        overflow: hidden;
    }

    .multi-feed-widget-wrap .tagembed-widget,
    .multi-feed-widget-wrap iframe {
        inline-size: 100% !important;
        max-inline-size: 100%;
        border: 0;
    }

    /* Skeleton de carga siguiendo patrón accesible de MWG */
    .multi-skeleton {
        --skeleton-tone: color-mix(in oklab, #ffffff 88%, #122917);
        --skeleton-highlight: color-mix(in oklab, #ffffff 96%, #146c2a);
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 1.15rem;
    }

    .multi-skeleton[hidden] {
        display: none;
    }

    .multi-skeleton__card {
        display: grid;
        gap: 0.75rem;
        padding: 0.85rem;
        border-radius: 1rem;
        border: 1px solid rgba(16, 62, 24, 0.1);
        background: #ffffff;
    }

    .multi-skeleton[aria-busy="true"] .multi-skeleton__media,
    .multi-skeleton[aria-busy="true"] .multi-skeleton__line {
        border-radius: 0.65rem;
        background-color: var(--skeleton-tone);
        user-select: none;
    }

    .multi-skeleton[aria-busy="true"] .multi-skeleton__media {
        inline-size: 100%;
        aspect-ratio: 16 / 10;
    }

    .multi-skeleton[aria-busy="true"] .multi-skeleton__line {
        block-size: 0.95rem;
        inline-size: var(--line-w, 100%);
    }

    .multi-skeleton[aria-busy="true"] .multi-skeleton__line--short {
        --line-w: 44%;
        block-size: 0.78rem;
    }

    .multi-skeleton[aria-busy="true"] .multi-skeleton__line--mid {
        --line-w: 76%;
    }

    @media (prefers-reduced-motion: no-preference) {
        .multi-skeleton[aria-busy="true"] :is(.multi-skeleton__media, .multi-skeleton__line) {
            background-image: linear-gradient(
                110deg,
                transparent 20%,
                var(--skeleton-highlight) 50%,
                transparent 80%
            );
            background-size: 200% 100%;
            background-attachment: fixed;
            animation: multi-shimmer 1.8s linear infinite;
        }

        @keyframes multi-shimmer {
            from {
                background-position: 200% 0;
            }
            to {
                background-position: -200% 0;
            }
        }
    }

    @media (forced-colors: active) {
        .multi-skeleton[aria-busy="true"] {
            --skeleton-tone: GrayText;
            --skeleton-highlight: GrayText;
        }

        .multi-skeleton[aria-busy="true"] :is(.multi-skeleton__media, .multi-skeleton__line) {
            forced-color-adjust: none;
        }
    }

    /* Respaldo ordenado si el embed externo tarda o está bloqueado */
    .multi-feed-fallback {
        display: grid;
        justify-items: center;
        text-align: center;
        gap: 0.85rem;
        padding: clamp(2rem, 4vw, 3rem) 1.25rem;
        border-radius: 1rem;
        border: 1px dashed rgba(20, 108, 42, 0.25);
        background: #f8fbf9;
    }

    .multi-feed-fallback[hidden] {
        display: none;
    }

    .multi-feed-fallback__icon {
        display: grid;
        place-items: center;
        inline-size: 52px;
        block-size: 52px;
        border-radius: 1rem;
        background: #eaf5ed;
        color: #146c2a;
    }

    .multi-feed-fallback__title {
        margin: 0;
        font-size: 1.08rem;
        font-weight: 700;
        color: #143d1c;
        text-wrap: balance;
    }

    .multi-feed-fallback__desc {
        margin: 0;
        max-inline-size: 52ch;
        font-size: 0.91rem;
        line-height: 1.6;
        color: #465d4b;
        text-wrap: pretty;
    }

    .multi-feed-fallback__actions {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 0.75rem;
        margin-block-start: 0.25rem;
    }

    @media (max-width: 1080px) {
        .multi-social-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .multi-skeleton {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .multi-social-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .multi-skeleton {
            grid-template-columns: minmax(0, 1fr);
        }

        .multi-btn-primary {
            inline-size: 100%;
        }
    }

    @media (max-width: 380px) {
        .multi-social-grid {
            grid-template-columns: minmax(0, 1fr);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .multi-social-card,
        .multi-btn-primary {
            transition: none;
        }

        .multi-social-card:hover,
        .multi-btn-primary:hover {
            transform: none;
        }
    }
</style>

<main class="multi-web">
    <section class="multi-hero" aria-labelledby="multi-web-heading">
        <div class="multi-hero__inner">
            <div>
                <div class="multi-hero__eyebrow">
                    <span class="multi-hero__dot" aria-hidden="true"></span>
                    <span>Comunidad y Contenido Digital</span>
                </div>
                <h1 id="multi-web-heading" class="multi-hero__title">Multimedia Bucarelia</h1>
                <p class="multi-hero__sub">
                    Explora nuestras publicaciones oficiales en redes sociales, campañas audiovisuales e hitos de Palmas Oleaginosas Bucarelia S.A.S.
                </p>
            </div>

            <div class="multi-hero__stat" aria-label="Redes sociales conectadas">
                <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="14" rx="2" />
                    <polygon points="10 8.5 15.5 11.5 10 14.5 10 8.5" fill="currentColor" stroke="none" />
                    <line x1="8" y1="21" x2="16" y2="21" />
                    <line x1="12" y1="18" x2="12" y2="21" />
                </svg>
                <span>6 canales oficiales</span>
            </div>
        </div>
    </section>

    <div class="multi-main">
        <nav class="multi-channels-bar" aria-labelledby="multi-channels-heading">
            <div class="multi-channels-bar__top">
                <h2 id="multi-channels-heading" class="multi-channels-bar__heading">Canales oficiales en redes sociales</h2>
                <p class="multi-channels-bar__hint">Accede directamente a cada plataforma oficial de Bucarelia</p>
            </div>

            <ul class="multi-social-grid">
                <li class="multi-social-item">
                    <a
                        class="multi-social-card"
                        style="--net-accent: #1877f2; --net-bg: #eef5ff;"
                        href="https://www.facebook.com/BucareliaOficial?mibextid=LQQJ4d"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <span class="multi-social-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.6V4.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.5-4 4.1V11H7.7v3h2.6v8h3.2z"/>
                            </svg>
                        </span>
                        <span class="multi-social-card__text">
                            <span class="multi-social-card__name">Facebook</span>
                            <span class="multi-social-card__sub">@BucareliaOficial</span>
                        </span>
                    </a>
                </li>

                <li class="multi-social-item">
                    <a
                        class="multi-social-card"
                        style="--net-accent: #d62976; --net-bg: #fdf1f6;"
                        href="https://www.instagram.com/bucareliaoficial?igsh=MXZqMzZmaDJzYXJidw%3D%3D&utm_source=qr"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <span class="multi-social-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" />
                                <circle cx="12" cy="12" r="4.2" />
                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                            </svg>
                        </span>
                        <span class="multi-social-card__text">
                            <span class="multi-social-card__name">Instagram</span>
                            <span class="multi-social-card__sub">@bucareliaoficial</span>
                        </span>
                    </a>
                </li>

                <li class="multi-social-item">
                    <a
                        class="multi-social-card"
                        style="--net-accent: #0a66c2; --net-bg: #eef5fc;"
                        href="https://www.linkedin.com/"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <span class="multi-social-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5C4.14 3.5 3.25 4.39 3.25 5.5C3.25 6.6 4.14 7.5 5.25 7.5C6.35 7.5 7.25 6.6 7.25 5.5C7.25 4.39 6.35 3.5 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.16 8.22C14.37 8.22 13.48 9.2 13.02 9.93V8.5H9.65C9.7 9.48 9.65 19.5 9.65 19.5H13.02V13.36C13.02 13.02 13.05 12.69 13.15 12.45C13.42 11.78 14.03 11.09 15.07 11.09C16.41 11.09 17.06 12.11 17.06 13.6V19.5H20.44V13.02Z"/>
                            </svg>
                        </span>
                        <span class="multi-social-card__text">
                            <span class="multi-social-card__name">LinkedIn</span>
                            <span class="multi-social-card__sub">Perfil corporativo</span>
                        </span>
                    </a>
                </li>

                <li class="multi-social-item">
                    <a
                        class="multi-social-card"
                        style="--net-accent: #dc2626; --net-bg: #fef2f2;"
                        href="https://www.youtube.com/channel/UCIwV_RDmlgXyeeMxktGkspA"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <span class="multi-social-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M21.58 7.19a2.75 2.75 0 0 0-1.94-1.94C17.93 4.8 12 4.8 12 4.8s-5.93 0-7.64.45A2.75 2.75 0 0 0 2.42 7.19 28.7 28.7 0 0 0 2 12a28.7 28.7 0 0 0 .42 4.81 2.75 2.75 0 0 0 1.94 1.94c1.71.45 7.64.45 7.64.45s5.93 0 7.64-.45a2.75 2.75 0 0 0 1.94-1.94A28.7 28.7 0 0 0 22 12a28.7 28.7 0 0 0-.42-4.81ZM10 15.2V8.8L15.6 12 10 15.2Z"/>
                            </svg>
                        </span>
                        <span class="multi-social-card__text">
                            <span class="multi-social-card__name">YouTube</span>
                            <span class="multi-social-card__sub">Canal de videos</span>
                        </span>
                    </a>
                </li>

                <li class="multi-social-item">
                    <a
                        class="multi-social-card"
                        style="--net-accent: #111827; --net-bg: #f3f4f6;"
                        href="https://www.tiktok.com/@palmasbucarelia?_r=1&_t=ZS-940K1jpiOcE"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <span class="multi-social-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3 15.28 6.34 6.34 0 0 0 9.34 21.6a6.34 6.34 0 0 0 6.34-6.34V8.42a8.16 8.16 0 0 0 4.77 1.52V6.49c-.29 0-.58-.03-.86.2z"/>
                            </svg>
                        </span>
                        <span class="multi-social-card__text">
                            <span class="multi-social-card__name">TikTok</span>
                            <span class="multi-social-card__sub">@palmasbucarelia</span>
                        </span>
                    </a>
                </li>

                <li class="multi-social-item">
                    <a
                        class="multi-social-card"
                        style="--net-accent: #146c2a; --net-bg: #edf6ef;"
                        href="https://whatsapp.com/channel/0029VaoQB80GU3BG1C068026"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <span class="multi-social-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                            </svg>
                        </span>
                        <span class="multi-social-card__text">
                            <span class="multi-social-card__name">WhatsApp</span>
                            <span class="multi-social-card__sub">Canal oficial</span>
                        </span>
                    </a>
                </li>
            </ul>
        </nav>

        <section class="multi-feed-sec" aria-labelledby="multi-feed-heading">
            <div class="multi-feed-header">
                <div class="multi-feed-header__copy">
                    <span class="multi-feed-eyebrow">Publicaciones recientes</span>
                    <h2 id="multi-feed-heading" class="multi-feed-title">Publicaciones en Redes Sociales</h2>
                    <p class="multi-feed-sub">
                        Mantente al día con nuestras jornadas comunitarias, contenidos audiovisuales y comunicados compartidos en nuestros canales digitales.
                    </p>
                </div>

                <a href="{{ route('noticias') }}" class="multi-btn-primary">
                    <span>Ver módulo de noticias</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m13 6 6 6-6 6" />
                    </svg>
                </a>
            </div>

            <div class="multi-feed-surface">
                <div class="multi-feed-toolbar">
                    <span class="multi-feed-live">
                        <span class="multi-feed-live__dot" aria-hidden="true"></span>
                        <span>Muro social institucional</span>
                    </span>
                    <p class="multi-feed-source-note">Contenido sincronizado de nuestras redes oficiales</p>
                </div>

                <p id="multi-feed-status" class="multi-sr-only" role="status"></p>

                <div class="multi-feed-stage">
                    <section id="multi-feed-skeleton" class="multi-skeleton" aria-busy="true" inert aria-hidden="true">
                        <article class="multi-skeleton__card">
                            <div class="multi-skeleton__media"></div>
                            <div class="multi-skeleton__line multi-skeleton__line--short"></div>
                            <div class="multi-skeleton__line"></div>
                            <div class="multi-skeleton__line multi-skeleton__line--mid"></div>
                        </article>
                        <article class="multi-skeleton__card">
                            <div class="multi-skeleton__media"></div>
                            <div class="multi-skeleton__line multi-skeleton__line--short"></div>
                            <div class="multi-skeleton__line"></div>
                            <div class="multi-skeleton__line multi-skeleton__line--mid"></div>
                        </article>
                        <article class="multi-skeleton__card">
                            <div class="multi-skeleton__media"></div>
                            <div class="multi-skeleton__line multi-skeleton__line--short"></div>
                            <div class="multi-skeleton__line"></div>
                            <div class="multi-skeleton__line multi-skeleton__line--mid"></div>
                        </article>
                    </section>

                    <div id="multi-feed-fallback" class="multi-feed-fallback" hidden>
                        <span class="multi-feed-fallback__icon" aria-hidden="true">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="14" rx="2" />
                                <polygon points="10 8.5 15.5 11.5 10 14.5 10 8.5" fill="currentColor" stroke="none" />
                                <line x1="8" y1="21" x2="16" y2="21" />
                                <line x1="12" y1="18" x2="12" y2="21" />
                            </svg>
                        </span>
                        <h3 class="multi-feed-fallback__title">Las publicaciones externas no pudieron mostrarse aquí</h3>
                        <p class="multi-feed-fallback__desc">
                            Es posible que un bloqueador de contenido o la conexión actual restrinja el muro integrado.
                            Puedes ver nuestras publicaciones directamente en Facebook o explorar las noticias institucionales.
                        </p>
                        <div class="multi-feed-fallback__actions">
                            <a
                                href="https://www.facebook.com/BucareliaOficial?mibextid=LQQJ4d"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="multi-btn-primary"
                            >
                                <span>Ir a Facebook oficial</span>
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M5 12h14" />
                                    <path d="m13 6 6 6-6 6" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="multi-feed-widget-wrap contenedor-publicaciones">
                        <div
                            id="multi-tagembed-widget"
                            class="tagembed-widget"
                            data-widget-id="153138"
                            view-url="https://widget.tagembed.com/153138"
                        ></div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<script id="tagembed-embed-script" src="https://widget.tagembed.com/embed.min.js" defer></script>
<script>
    (() => {
        const widget = document.getElementById('multi-tagembed-widget');
        const stage = widget ? widget.closest('.multi-feed-stage') : null;
        const skeleton = document.getElementById('multi-feed-skeleton');
        const fallback = document.getElementById('multi-feed-fallback');
        const statusEl = document.getElementById('multi-feed-status');
        const embedScript = document.getElementById('tagembed-embed-script');

        if (!widget || !skeleton || !fallback) return;

        let resolved = false;
        let mutationObserver = null;
        let resizeObserver = null;

        const stopObservers = () => {
            if (mutationObserver) mutationObserver.disconnect();
            if (resizeObserver) resizeObserver.disconnect();
        };

        if (statusEl) {
            setTimeout(() => {
                if (!resolved) {
                    statusEl.textContent = 'Cargando publicaciones en redes sociales.';
                }
            }, 180);
        }

        const markLoaded = () => {
            if (resolved) return;
            resolved = true;
            stopObservers();
            skeleton.hidden = true;
            skeleton.setAttribute('aria-busy', 'false');
            fallback.hidden = true;
            if (stage) stage.classList.add('is-resolved');
            if (statusEl) statusEl.textContent = '';
        };

        const markFailed = () => {
            if (resolved) return;
            resolved = true;
            stopObservers();
            skeleton.hidden = true;
            skeleton.setAttribute('aria-busy', 'false');
            fallback.hidden = false;
            if (stage) stage.classList.add('is-resolved');
            if (statusEl) statusEl.textContent = '';
        };

        const hasMountedFeed = () => {
            if (!widget) return false;
            return widget.children.length > 0 && widget.getBoundingClientRect().height > 80;
        };

        const checkAndResolve = () => {
            if (hasMountedFeed()) {
                markLoaded();
            }
        };

        mutationObserver = new MutationObserver(checkAndResolve);
        mutationObserver.observe(widget, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['style', 'height', 'class'],
        });

        if ('ResizeObserver' in window) {
            resizeObserver = new ResizeObserver(checkAndResolve);
            resizeObserver.observe(widget);
        }

        if (embedScript) {
            embedScript.addEventListener('error', markFailed, { once: true });
        }

        checkAndResolve();

        setTimeout(() => {
            if (hasMountedFeed()) {
                markLoaded();
            } else {
                markFailed();
            }
        }, 7000);
    })();
</script>

@include('components.barra-de-contacto')
@endsection
