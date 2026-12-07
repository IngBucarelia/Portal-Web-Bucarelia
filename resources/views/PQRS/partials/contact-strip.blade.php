@once
<style>
    .pqrs-contact-strip {
        --pqrs-contact-green: #17612c;
        --pqrs-contact-green-dark: #104c21;
        --pqrs-contact-green-soft: #edf6ef;
        --pqrs-contact-border: #dce8df;
        --pqrs-contact-text: #26382a;
        --pqrs-contact-muted: #5d6d60;
        container: pqrs-contact / inline-size;
        inline-size: min(var(--pqrs-contact-max, 900px), calc(100% - var(--pqrs-contact-gutter, 0rem)));
        margin-inline: auto;
        margin-block: 1.5rem 2rem;
    }

    .pqrs-contact-strip *,
    .pqrs-contact-strip *::before,
    .pqrs-contact-strip *::after {
        box-sizing: border-box;
    }

    .pqrs-contact-strip__panel {
        padding: clamp(.85rem, 2.5cqi, 1.15rem);
        border: 1px solid var(--pqrs-contact-border);
        border-radius: 1rem;
        background: #ffffff;
        box-shadow: 0 14px 32px -26px rgba(16, 48, 23, .38);
    }

    .pqrs-contact-strip__heading {
        margin: 0 0 .75rem;
        color: var(--pqrs-contact-muted);
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .pqrs-contact-strip__list {
        display: grid;
        grid-template-columns: 1fr;
        gap: .75rem;
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .pqrs-contact-strip__item {
        min-inline-size: 0;
        display: flex;
    }

    .pqrs-contact-card-link {
        display: flex;
        inline-size: 100%;
        min-inline-size: 0;
        min-block-size: 56px;
        border-radius: .8rem;
        color: inherit;
        text-decoration: none;
    }

    .pqrs-contact-card-link:focus-visible {
        outline: 3px solid var(--pqrs-contact-green);
        outline-offset: 2px;
    }

    .pqrs-contact-card {
        display: flex;
        inline-size: 100%;
        min-inline-size: 0;
        align-items: center;
        gap: .75rem;
        padding: .75rem .85rem;
        border: 1px solid #e5ede6;
        border-radius: .8rem;
        background: #fbfdfb;
        transition: border-color 150ms ease, background-color 150ms ease, transform 150ms ease;
    }

    .pqrs-contact-card-link:hover .pqrs-contact-card,
    .pqrs-contact-card-link:focus-visible .pqrs-contact-card {
        border-color: #9dc5a6;
        background: #f3f9f4;
        transform: translateY(-1px);
    }

    .pqrs-contact-card__icon {
        display: grid;
        inline-size: 42px;
        block-size: 42px;
        flex: 0 0 42px;
        place-items: center;
        border: 1px solid var(--pqrs-contact-border);
        border-radius: .7rem;
        background: var(--pqrs-contact-green-soft);
        color: var(--pqrs-contact-green);
    }

    .pqrs-contact-card__icon svg {
        display: block;
        inline-size: 20px;
        block-size: 20px;
    }

    .pqrs-contact-card__body {
        display: grid;
        gap: .15rem;
        min-inline-size: 0;
    }

    .pqrs-contact-card__label {
        color: var(--pqrs-contact-muted);
        font-size: .74rem;
        font-weight: 600;
        line-height: 1.2;
    }

    .pqrs-contact-card__value {
        color: var(--pqrs-contact-text);
        font-size: .86rem;
        font-weight: 700;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .pqrs-contact-card-link:hover .pqrs-contact-card__value {
        color: var(--pqrs-contact-green-dark);
    }

    @container pqrs-contact (inline-size >= 620px) {
        .pqrs-contact-strip__list {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .pqrs-contact-card {
            transition: none;
        }

        .pqrs-contact-card-link:hover .pqrs-contact-card,
        .pqrs-contact-card-link:focus-visible .pqrs-contact-card {
            transform: none;
        }
    }
</style>
@endonce

<aside
    class="pqrs-contact-strip"
    aria-labelledby="pqrs-contact-strip-heading"
    style="--pqrs-contact-max: {{ $maxWidth ?? '900px' }}; --pqrs-contact-gutter: {{ $gutter ?? '0rem' }};"
>
    <div class="pqrs-contact-strip__panel">
        <h2 class="pqrs-contact-strip__heading" id="pqrs-contact-strip-heading">Canales de atención PQRS</h2>

        <ul class="pqrs-contact-strip__list" role="list">
            <li class="pqrs-contact-strip__item">
                <a class="pqrs-contact-card-link" href="tel:+573228927397">
                    <article class="pqrs-contact-card">
                        <span class="pqrs-contact-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                        </span>
                        <div class="pqrs-contact-card__body">
                            <span class="pqrs-contact-card__label">Teléfono</span>
                            <span class="pqrs-contact-card__value">+57 3228927397</span>
                        </div>
                    </article>
                </a>
            </li>

            <li class="pqrs-contact-strip__item">
                <a class="pqrs-contact-card-link" href="mailto:pqrs@bucarelia.com.co">
                    <article class="pqrs-contact-card">
                        <span class="pqrs-contact-card__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        </span>
                        <div class="pqrs-contact-card__body">
                            <span class="pqrs-contact-card__label">Correo electrónico</span>
                            <span class="pqrs-contact-card__value">pqrs@bucarelia.com.co</span>
                        </div>
                    </article>
                </a>
            </li>

            <li class="pqrs-contact-strip__item">
                <article class="pqrs-contact-card">
                    <span class="pqrs-contact-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    </span>
                    <div class="pqrs-contact-card__body">
                        <span class="pqrs-contact-card__label">Horario de atención</span>
                        <span class="pqrs-contact-card__value">L-V 6am-3pm · S 6am-11am</span>
                    </div>
                </article>
            </li>
        </ul>
    </div>
</aside>
