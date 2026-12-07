@once
<style>
    .pqrs-hero {
        position: relative;
        padding: clamp(6.9rem, 8.8vw, 7.95rem) clamp(1rem, 3vw, 2rem) clamp(3.4rem, 5vw, 4.4rem);
        background:
            radial-gradient(640px 260px at 14% 12%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(620px 300px at 88% 88%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 55%, #0c3915 100%);
        color: #ffffff;
        overflow: clip;
    }

    .pqrs-hero *,
    .pqrs-hero *::before,
    .pqrs-hero *::after {
        box-sizing: border-box;
    }

    /* Neutralizar reglas globales heredadas de public/css/estilos.css */
    :where(.pqrs-hero) :is(span, a) {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .pqrs-hero__inner {
        max-inline-size: var(--pqrs-hero-max, 980px);
        margin-inline: auto;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.15rem 1.75rem;
    }

    .pqrs-hero__copy {
        flex: 1 1 300px;
        min-inline-size: 0;
    }

    .pqrs-hero__eyebrow {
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

    .pqrs-hero__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
        flex-shrink: 0;
    }

    .pqrs-hero__title {
        margin: 0;
        text-align: start;
        font-size: clamp(1.85rem, 1.35rem + 1.6vw, 2.65rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.12;
        color: #ffffff;
        text-wrap: balance;
    }

    .pqrs-hero__sub {
        margin: 0.55rem 0 0;
        font-size: clamp(0.95rem, 0.9rem + 0.18vw, 1.05rem);
        line-height: 1.58;
        color: rgba(226, 248, 231, 0.88);
        max-inline-size: 58ch;
        text-wrap: pretty;
    }

    .pqrs-hero__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.65rem;
    }

    .pqrs-hero__stat {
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

    .pqrs-hero__track {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.32);
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
        font-size: 0.86rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color 150ms ease, transform 150ms ease;
    }

    .pqrs-hero__track > span,
    .pqrs-hero__track svg {
        color: #ffffff !important;
    }

    .pqrs-hero__track:hover {
        background: rgba(255, 255, 255, 0.26);
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    .pqrs-hero__track:focus-visible {
        outline: 3px solid #eab308;
        outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {
        .pqrs-hero__track {
            transition: none;
        }

        .pqrs-hero__track:hover {
            transform: none;
        }
    }
</style>
@endonce

<section
    class="pqrs-hero"
    aria-labelledby="{{ $headingId }}"
    style="--pqrs-hero-max: {{ $maxWidth ?? '980px' }};"
>
    <div class="pqrs-hero__inner">
        <div class="pqrs-hero__copy">
            <div class="pqrs-hero__eyebrow">
                <span class="pqrs-hero__dot" aria-hidden="true"></span>
                <span>{{ $eyebrow }}</span>
            </div>
            <h1 id="{{ $headingId }}" class="pqrs-hero__title">{{ $title }}</h1>
            <p class="pqrs-hero__sub">{{ $subtitle }}</p>
        </div>

        @if(!empty($backHref) || !empty($statLabel))
            <div class="pqrs-hero__actions">
                @if(!empty($statLabel))
                    <div class="pqrs-hero__stat" aria-hidden="true">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                        <span>{{ $statLabel }}</span>
                    </div>
                @endif

                @if(!empty($backHref))
                    <a class="pqrs-hero__track" href="{{ $backHref }}">
                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6" />
                        </svg>
                        <span>{{ $backLabel ?? 'Volver a opciones PQRS' }}</span>
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>
