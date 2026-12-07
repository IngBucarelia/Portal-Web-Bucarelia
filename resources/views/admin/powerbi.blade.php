@extends('layouts.admin')

@section('meta_description', 'Configuración de la URL del informe corporativo de Power BI.')
@section('titulo', 'URL Power BI')

@section('ContainerGlobal')
@php
    $hasConfiguredUrl = !empty(trim((string) ($powerbi->url ?? '')));
@endphp

<style>
    .pbi-page {
        max-inline-size: 920px;
        margin-inline: auto;
        display: grid;
        gap: 1.25rem;
    }

    .pbi-page *,
    .pbi-page *::before,
    .pbi-page *::after {
        box-sizing: border-box;
    }

    /* Neutralizar reglas globales heredadas de public/css/estilos.css */
    :where(.pbi-page) :is(span, a) {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .pbi-visually-hidden:where(:not(:focus-within, :active)) {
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

    .pbi-hero {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem 1.5rem;
        padding: clamp(1.3rem, 2.5vw, 1.65rem) clamp(1.35rem, 2.8vw, 1.85rem);
        border-radius: 1.25rem;
        background:
            radial-gradient(520px 200px at 94% 12%, rgba(234, 179, 8, 0.14), transparent 70%),
            linear-gradient(135deg, #0f3a18 0%, #1c6830 58%, #123d1b 100%);
        color: #ffffff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, 0.55);
    }

    .pbi-hero__main {
        display: flex;
        align-items: center;
        gap: 1rem;
        min-inline-size: 0;
    }

    .pbi-hero__icon {
        display: grid;
        place-items: center;
        inline-size: 48px;
        block-size: 48px;
        flex: 0 0 48px;
        border-radius: 0.9rem;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #e4f6e8;
    }

    .pbi-hero__title {
        margin: 0;
        color: #ffffff;
        font-size: clamp(1.3rem, 1.08rem + 0.85vw, 1.75rem);
        font-weight: 750;
        letter-spacing: -0.025em;
        line-height: 1.2;
        text-wrap: balance;
    }

    .pbi-hero__sub {
        margin: 0.35rem 0 0;
        color: rgba(235, 248, 237, 0.88);
        font-size: 0.92rem;
        line-height: 1.5;
        max-inline-size: 56ch;
        text-wrap: pretty;
    }

    .pbi-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.46rem 0.9rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        font-size: 0.82rem;
        font-weight: 650;
        white-space: nowrap;
        color: #ffffff;
    }

    .pbi-status-pill--ok {
        background: rgba(34, 197, 94, 0.22);
        border-color: rgba(134, 239, 172, 0.45);
    }

    .pbi-status-pill--warn {
        background: rgba(245, 158, 11, 0.24);
        border-color: rgba(253, 230, 138, 0.48);
    }

    .pbi-status-dot {
        inline-size: 8px;
        block-size: 8px;
        border-radius: 50%;
        background: currentColor;
        flex-shrink: 0;
    }

    .pbi-alert {
        display: flex;
        align-items: flex-start;
        gap: 0.7rem;
        padding: 0.9rem 1.1rem;
        border-radius: 0.9rem;
        font-size: 0.91rem;
        font-weight: 500;
        line-height: 1.5;
    }

    .pbi-alert--success {
        background: #ecfdf5;
        border: 1px solid #86efac;
        color: #166534;
    }

    .pbi-alert--danger {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .pbi-alert svg {
        inline-size: 18px;
        block-size: 18px;
        flex-shrink: 0;
        margin-block-start: 0.12rem;
    }

    .pbi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.15rem;
        padding: clamp(1.25rem, 2.5vw, 1.75rem);
        box-shadow: 0 10px 28px -22px rgba(15, 23, 42, 0.35);
    }

    .pbi-card__head {
        padding-block-end: 0.95rem;
        margin-block-end: 1.15rem;
        border-block-end: 1px solid #edf2f7;
    }

    .pbi-card__title {
        margin: 0;
        font-size: 1.08rem;
        font-weight: 700;
        color: #0f3a18;
    }

    .pbi-card__desc {
        margin: 0.25rem 0 0;
        font-size: 0.88rem;
        color: #475569;
        line-height: 1.5;
    }

    .pbi-field {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0.38rem;
    }

    .pbi-label {
        font-size: 0.9rem;
        font-weight: 650;
        color: #1e293b;
        display: inline-flex;
        align-items: center;
        gap: 0.28rem;
    }

    .pbi-req {
        color: #b91c1c;
        font-weight: 700;
    }

    .pbi-hint {
        margin: 0;
        font-size: 0.83rem;
        color: #475569;
        line-height: 1.45;
    }

    .pbi-input {
        inline-size: 100%;
        min-block-size: 46px;
        padding: 0.62rem 0.9rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.72rem;
        background: #ffffff;
        color: #0f172a;
        font-family: inherit;
        font-size: max(1rem, 1em);
        line-height: 1.4;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
    }

    .pbi-input:focus {
        outline: none;
        border-color: #1c6830;
        box-shadow: 0 0 0 3px rgba(28, 104, 48, 0.16);
    }

    .pbi-input:focus-visible {
        outline: 2px solid #146c2a;
        outline-offset: 2px;
    }

    .pbi-input:is(:user-invalid, .user-invalid-fallback) {
        border-color: #dc2626;
        background-color: #fef2f2;
    }

    .pbi-input:is(:user-valid, .user-valid-fallback) {
        border-color: #15803d;
    }

    .pbi-error-msg {
        display: none;
        align-items: center;
        gap: 0.42rem;
        margin-block-start: 0.15rem;
        font-size: 0.84rem;
        font-weight: 600;
        color: #b91c1c;
    }

    .pbi-input:is(:user-invalid, .user-invalid-fallback) + .pbi-error-msg {
        display: flex;
    }

    .pbi-actions {
        margin-block-start: 1.35rem;
        padding-block-start: 1.05rem;
        border-block-start: 1px solid #edf2f7;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 0.75rem;
    }

    .pbi-btn-primary {
        appearance: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-block-size: 44px;
        padding: 0.64rem 1.35rem;
        border: 1px solid #146c2a;
        border-radius: 0.72rem;
        background: #146c2a;
        background-color: #146c2a;
        color: #ffffff !important;
        -webkit-text-fill-color: #ffffff;
        font-family: inherit;
        font-size: 0.93rem;
        font-weight: 650;
        line-height: 1.2;
        cursor: pointer;
        box-shadow: 0 10px 22px -14px rgba(20, 108, 42, 0.7);
        transition: background-color 0.16s ease, transform 0.12s ease;
    }

    .pbi-btn-primary > span,
    .pbi-btn-primary svg {
        color: #ffffff !important;
        font-size: inherit;
        font-weight: inherit;
    }

    .pbi-btn-primary svg {
        inline-size: 17px;
        block-size: 17px;
        flex-shrink: 0;
    }

    .pbi-btn-primary:hover:not(:disabled),
    .pbi-btn-primary:focus-visible:not(:disabled) {
        background: #0e4f1e;
        background-color: #0e4f1e;
        border-color: #0e4f1e;
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    .pbi-btn-primary:focus-visible {
        outline: 3px solid #eab308;
        outline-offset: 2px;
    }

    .pbi-btn-primary:disabled {
        opacity: 0.65;
        cursor: not-allowed;
    }

    @media (max-width: 600px) {
        .pbi-btn-primary {
            inline-size: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .pbi-input,
        .pbi-btn-primary {
            transition: none;
        }

        .pbi-btn-primary:hover:not(:disabled) {
            transform: none;
        }
    }
</style>

<div class="pbi-page">
    <section class="pbi-hero" aria-labelledby="pbi-page-heading">
        <div class="pbi-hero__main">
            <span class="pbi-hero__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="20" x2="18" y2="10" />
                    <line x1="12" y1="20" x2="12" y2="4" />
                    <line x1="6" y1="20" x2="6" y2="14" />
                </svg>
            </span>
            <div>
                <h1 id="pbi-page-heading" class="pbi-hero__title">Actualizar URL de Power BI</h1>
                <p class="pbi-hero__sub">
                    Configura el enlace oficial del informe de Power BI al que accederán los usuarios con permiso en la intranet.
                </p>
            </div>
        </div>

        <span class="pbi-status-pill {{ $hasConfiguredUrl ? 'pbi-status-pill--ok' : 'pbi-status-pill--warn' }}">
            <span class="pbi-status-dot" aria-hidden="true"></span>
            <span>{{ $hasConfiguredUrl ? 'URL configurada' : 'Sin URL configurada' }}</span>
        </span>
    </section>

    @if(session('success'))
        <div class="pbi-alert pbi-alert--success" role="status">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                <polyline points="22 4 12 14.01 9 11.01" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @error('url')
        <div class="pbi-alert pbi-alert--danger" role="alert">
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
            <span>{{ $message }}</span>
        </div>
    @enderror

    <section class="pbi-card" aria-labelledby="pbi-card-heading">
        <div class="pbi-card__head">
            <h2 id="pbi-card-heading" class="pbi-card__title">Enlace del informe</h2>
            <p class="pbi-card__desc">Actualiza la dirección web de origen cuando publiques o renueves el tablero corporativo.</p>
        </div>

        <form id="pbi-url-form" action="{{ route('admin.powerbi.update') }}" method="POST">
            @csrf
            @method('POST')

            <div class="pbi-field">
                <label for="url" class="pbi-label">
                    URL del informe de Power BI <span class="pbi-req" aria-hidden="true">*</span>
                </label>
                <p id="url-hint" class="pbi-hint">
                    Ingresa una dirección web completa que comience por <code>https://</code> o <code>http://</code>.
                </p>
                <input
                    id="url"
                    type="url"
                    name="url"
                    class="pbi-input"
                    value="{{ old('url', $powerbi->url ?? '') }}"
                    placeholder="https://app.powerbi.com/view?r=..."
                    autocomplete="url"
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                    enterkeyhint="done"
                    required
                    aria-describedby="url-hint"
                    aria-invalid="{{ $errors->has('url') ? 'true' : 'false' }}"
                    data-error="url-client-error"
                >
                <div id="url-client-error" class="pbi-error-msg">
                    <svg role="img" aria-label="Error" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <span>Ingresa una URL válida (por ejemplo, https://app.powerbi.com/...).</span>
                </div>
            </div>

            <div class="pbi-actions">
                <button id="pbi-submit-btn" type="submit" class="pbi-btn-primary">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                        <polyline points="17 21 17 13 7 13 7 21" />
                        <polyline points="7 3 7 8 15 8" />
                    </svg>
                    <span>Actualizar URL</span>
                </button>
            </div>
        </form>
    </section>
</div>

<script>
    (() => {
        const form = document.getElementById('pbi-url-form');
        const input = document.getElementById('url');
        const submitBtn = document.getElementById('pbi-submit-btn');

        if (!form || !input) return;

        const supportsUserInvalid = CSS.supports('selector(:user-invalid)');
        let hasInteracted = false;
        let hasBlurred = false;

        const announcer = document.createElement('div');
        announcer.setAttribute('aria-live', 'polite');
        announcer.className = 'pbi-visually-hidden';
        document.body.append(announcer);

        let announceTimer;

        const linkError = (shown) => {
            const errorId = input.dataset.error;
            if (!errorId) return;
            const ids = (input.getAttribute('aria-describedby') || '')
                .split(/\s+/)
                .filter((id) => id && id !== errorId);
            if (shown) ids.push(errorId);
            if (ids.length) {
                input.setAttribute('aria-describedby', ids.join(' '));
            } else {
                input.removeAttribute('aria-describedby');
            }
        };

        const announceError = () => {
            const errorEl = document.getElementById(input.dataset.error);
            if (!errorEl) return;
            clearTimeout(announceTimer);
            announcer.textContent = '';
            announceTimer = setTimeout(() => {
                announcer.textContent = errorEl.textContent.replace(/\s+/g, ' ').trim();
            }, 350);
        };

        const syncState = (shouldAnnounce = false) => {
            const invalid = supportsUserInvalid
                ? input.matches(':user-invalid')
                : (!input.validity.valid && (hasBlurred || input.dataset.submitted === '1'));

            if (!supportsUserInvalid && (hasBlurred || input.dataset.submitted === '1')) {
                input.classList.toggle('user-invalid-fallback', !input.validity.valid);
                input.classList.toggle('user-valid-fallback', input.validity.valid);
            }

            if (invalid) {
                input.setAttribute('aria-invalid', 'true');
                linkError(true);
                if (shouldAnnounce) announceError();
            } else {
                input.setAttribute('aria-invalid', 'false');
                linkError(false);
                clearTimeout(announceTimer);
                announcer.textContent = '';
            }
        };

        input.addEventListener('input', () => {
            hasInteracted = true;
            if (hasBlurred || input.dataset.submitted === '1' || input.getAttribute('aria-invalid') === 'true') {
                syncState(false);
            }
        });

        input.addEventListener('blur', () => {
            hasBlurred = true;
            if (hasInteracted) {
                syncState(true);
            }
        });

        input.addEventListener('invalid', () => {
            input.dataset.submitted = '1';
            hasBlurred = true;
            syncState(false);
        });

        form.addEventListener('submit', () => {
            input.dataset.submitted = '1';
            if (form.checkValidity() && submitBtn) {
                submitBtn.disabled = true;
            }
        });
    })();
</script>
@endsection
