@extends('layouts.plantilla')

@section('meta_description', 'Consulta el estado y la respuesta de tu PQRS con el número de radicado.')
@section('titulo', 'Consultar PQRS - Bucarelia')

@section('ContainerGlobal')
<style>
    .pqrs-lookup-page {
        --pqrs-green: #17612c;
        --pqrs-green-dark: #104c21;
        --pqrs-green-soft: #edf6ef;
        --pqrs-border: #dce8df;
        --pqrs-text: #26382a;
        width: 100%;
        margin: 0 auto 3rem;
        color: var(--pqrs-text);
    }

    .pqrs-lookup-page *,
    .pqrs-lookup-page *::before,
    .pqrs-lookup-page *::after {
        box-sizing: border-box;
    }

    .pqrs-lookup-page .img_portada {
        width: 100%;
        height: auto;
        max-height: none;
        margin: 0;
    }

    .pqrs-lookup-page .img_portada img {
        display: block;
        width: 100%;
        height: auto;
        max-height: none;
        object-fit: cover;
    }

    .pqrs-lookup__content {
        width: calc(100% - 2rem);
        max-width: 760px;
        margin: 0 auto;
        padding: clamp(2rem, 5vw, 3.5rem) 0 1rem;
    }

    .pqrs-lookup__back {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        margin-bottom: 1rem;
        color: var(--pqrs-green);
        font-size: .9rem;
        font-weight: 700;
        text-decoration: none;
    }

    .pqrs-lookup__back:hover {
        color: var(--pqrs-green-dark);
        text-decoration: underline;
    }

    .pqrs-lookup__card {
        padding: clamp(1.25rem, 4vw, 2.25rem);
        border: 1px solid var(--pqrs-border);
        border-radius: 1.1rem;
        background: #fff;
        box-shadow: 0 18px 42px -30px rgba(16, 48, 23, .42);
    }

    .pqrs-lookup__eyebrow {
        margin: 0 0 .45rem;
        color: var(--pqrs-green);
        font-size: .78rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .pqrs-lookup__title {
        margin: 0 0 .55rem;
        color: var(--pqrs-text);
        font-size: clamp(1.5rem, 4vw, 2rem);
        font-weight: 700;
        line-height: 1.2;
    }

    .pqrs-lookup__description {
        margin: 0 0 1.5rem;
        color: #68776b;
        font-size: .95rem;
        line-height: 1.6;
    }

    .pqrs-lookup__label {
        display: block;
        margin-bottom: .45rem;
        color: #35523b;
        font-size: .88rem;
        font-weight: 700;
    }

    .pqrs-lookup__controls {
        display: flex;
        gap: .65rem;
    }

    .pqrs-lookup-page input.pqrs-lookup__input {
        width: 100%;
        min-width: 0;
        height: 48px;
        min-height: 48px;
        margin: 0;
        padding: .7rem .85rem;
        border: 1px solid #cbd9ce;
        border-radius: .7rem;
        outline: none;
        background: #fff;
        color: var(--pqrs-text);
        box-shadow: none;
        font: inherit;
        font-size: .95rem;
        transition: border-color 150ms ease, box-shadow 150ms ease;
    }

    .pqrs-lookup-page input.pqrs-lookup__input:focus {
        border-color: #5b9a69;
        box-shadow: 0 0 0 3px rgba(23, 97, 44, .12);
    }

    .pqrs-lookup__submit {
        display: inline-flex;
        flex: 0 0 auto;
        min-height: 48px;
        height: 48px;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .7rem 1.1rem;
        border: 1px solid var(--pqrs-green);
        border-radius: .7rem;
        background: var(--pqrs-green);
        color: #fff;
        font: inherit;
        font-size: .92rem;
        font-weight: 700;
        line-height: 1;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color 150ms ease, border-color 150ms ease;
    }

    .pqrs-lookup__submit span {
        color: #fff;
        font-size: inherit;
        font-family: inherit;
    }

    .pqrs-lookup__submit:hover:not(:disabled) {
        border-color: var(--pqrs-green-dark);
        background: var(--pqrs-green-dark);
    }

    .pqrs-lookup__submit:disabled {
        cursor: wait;
        opacity: .7;
    }

    .pqrs-lookup__submit svg {
        width: 18px;
        height: 18px;
    }

    .pqrs-lookup-page .menu-lateral {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: stretch;
        gap: .75rem;
        width: min(760px, calc(100% - 2rem));
        height: auto;
        margin: 0 auto 2rem;
        padding: .85rem;
        transform: none;
        border: 1px solid var(--pqrs-border);
        border-radius: 1rem;
        background: #fff;
        color: var(--pqrs-text);
        box-shadow: 0 14px 28px -24px rgba(16, 48, 23, .35);
    }

    .pqrs-lookup-page .menu-lateral .opcion {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: .75rem;
        padding: .75rem;
        border: 1px solid #e8efe9;
        border-radius: .75rem;
        background: #fbfdfb;
        text-align: left;
    }

    .pqrs-lookup-page .menu-lateral .opcion > div {
        display: grid;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        place-items: center;
        border: 1px solid #dce9df;
        border-radius: .7rem;
        background: var(--pqrs-green-soft);
    }

    .pqrs-lookup-page .menu-lateral .opcion > div img {
        width: 24px;
        height: 24px;
        object-fit: contain;
    }

    .pqrs-lookup-page .menu-lateral .opcion h2 {
        min-width: 0;
        margin: 0;
        color: #35523b;
        font-size: .78rem;
        font-weight: 700;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .pqrs-lookup-page .menu {
        display: none !important;
    }

    .pqrs-lookup__hint {
        margin: .55rem 0 0;
        color: #68776b;
        font-size: .8rem;
        line-height: 1.5;
    }

    .pqrs-result {
        position: fixed;
        inset: 0;
        width: calc(100% - 2rem);
        max-width: 480px;
        max-height: calc(100vh - 2rem);
        margin: auto;
        padding: 0;
        overflow-y: auto;
        border: 1px solid var(--pqrs-border);
        border-radius: 1.1rem;
        background: #fff;
        color: var(--pqrs-text);
        box-shadow: 0 24px 70px rgba(12, 35, 17, .28);
    }

    .pqrs-result::backdrop {
        background: rgba(15, 30, 18, .58);
        backdrop-filter: blur(3px);
    }

    .pqrs-result__content {
        padding: clamp(1.35rem, 5vw, 2rem);
        text-align: center;
    }

    .pqrs-result__icon {
        display: grid;
        width: 58px;
        height: 58px;
        place-items: center;
        margin: 0 auto 1rem;
        border-radius: 50%;
        background: #edf6ef;
        color: var(--pqrs-green);
        font-size: 1.5rem;
        font-weight: 700;
    }

    .pqrs-result[data-state="pending"] .pqrs-result__icon {
        background: #fff5df;
        color: #8a5a00;
    }

    .pqrs-result[data-state="error"] .pqrs-result__icon {
        background: #fff0ef;
        color: #a2332b;
    }

    .pqrs-result__title {
        margin: 0 0 .65rem;
        color: var(--pqrs-text);
        font-size: 1.3rem;
        font-weight: 700;
    }

    .pqrs-result__message {
        margin: 0;
        color: #5e6d61;
        font-size: .95rem;
        line-height: 1.65;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    .pqrs-result__close {
        min-height: 44px;
        margin-top: 1.4rem;
        padding: .65rem 1.2rem;
        border: 0;
        border-radius: .7rem;
        background: var(--pqrs-green);
        color: #fff;
        font: inherit;
        font-weight: 700;
        cursor: pointer;
    }

    .pqrs-result__close:hover {
        background: var(--pqrs-green-dark);
    }

    @media (max-width: 640px) {
        .pqrs-lookup__controls {
            flex-direction: column;
        }

        .pqrs-lookup__submit {
            width: 100%;
        }

        .pqrs-lookup-page .menu-lateral {
            grid-template-columns: 1fr;
            gap: .5rem;
            padding: .7rem;
        }
    }
</style>

<main class="pqrs-lookup-page">
    <div class="img_portada">
        <x-section-banner-image name="portada_pqrs.jpg" alt="Consulta de PQRS Bucarelia" class="d-block" />
    </div>

    <section class="pqrs-lookup__content" aria-labelledby="pqrs-lookup-title">
        <a class="pqrs-lookup__back" href="{{ route('pqrs') }}">
            <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6" />
            </svg>
            Volver a opciones PQRS
        </a>

        <div class="pqrs-lookup__card">
            <p class="pqrs-lookup__eyebrow">Seguimiento de solicitudes</p>
            <h1 class="pqrs-lookup__title" id="pqrs-lookup-title">Consulta tu PQRS</h1>
            <p class="pqrs-lookup__description">Ingresa el número de radicado que recibiste al presentar tu solicitud para consultar su estado y respuesta.</p>

            <form id="pqrs-lookup-form" action="{{ route('datosRadicado') }}" method="get" novalidate>
                <label class="pqrs-lookup__label" for="radicado">Número de radicado</label>
                <div class="pqrs-lookup__controls">
                    <input
                        class="pqrs-lookup__input"
                        type="text"
                        name="radicado"
                        id="radicado"
                        maxlength="50"
                        autocomplete="off"
                        placeholder="Ej. RAD-000001"
                        aria-describedby="pqrs-lookup-hint"
                    >
                    <button class="pqrs-lookup__submit" type="submit">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="10.8" cy="10.8" r="6.8" />
                            <path d="m16 16 4.5 4.5" />
                        </svg>
                        <span id="pqrs-lookup-button-label">Buscar</span>
                    </button>
                </div>
                <p class="pqrs-lookup__hint" id="pqrs-lookup-hint">Verifica que el número esté completo, incluyendo las letras y guiones.</p>
            </form>
        </div>
    </section>

    <dialog class="pqrs-result" id="pqrs-result" aria-labelledby="pqrs-result-title" aria-describedby="pqrs-result-message">
        <div class="pqrs-result__content">
            <span class="pqrs-result__icon" id="pqrs-result-icon" aria-hidden="true"></span>
            <h2 class="pqrs-result__title" id="pqrs-result-title"></h2>
            <p class="pqrs-result__message" id="pqrs-result-message"></p>
            <button class="pqrs-result__close" id="pqrs-result-close" type="button" autofocus>Cerrar</button>
        </div>
    </dialog>
    @include('components.barra-de-contacto')
</main>

<script>
    (function () {
        const lookupForm = document.getElementById('pqrs-lookup-form');
        const lookupInput = document.getElementById('radicado');
        const lookupButton = lookupForm.querySelector('button[type="submit"]');
        const lookupButtonLabel = document.getElementById('pqrs-lookup-button-label');
        const resultDialog = document.getElementById('pqrs-result');
        const resultIcon = document.getElementById('pqrs-result-icon');
        const resultTitle = document.getElementById('pqrs-result-title');
        const resultMessage = document.getElementById('pqrs-result-message');
        const resultCloseButton = document.getElementById('pqrs-result-close');

        function showResult(state, icon, title, message) {
            resultDialog.dataset.state = state;
            resultIcon.textContent = icon;
            resultTitle.textContent = title;
            resultMessage.textContent = message;
            resultDialog.showModal();
        }

        resultCloseButton.addEventListener('click', function () {
            resultDialog.close();
            lookupInput.focus();
        });

        resultDialog.addEventListener('click', function (event) {
            if (event.target === resultDialog) {
                resultDialog.close();
                lookupInput.focus();
            }
        });

        lookupForm.addEventListener('submit', async function (event) {
            event.preventDefault();
            const radicado = lookupInput.value.trim().toUpperCase();

            if (!radicado) {
                showResult('error', '!', 'Ingresa tu radicado', 'Escribe el número de radicado que recibiste al registrar la PQRS.');
                return;
            }

            lookupButton.disabled = true;
            lookupButton.setAttribute('aria-busy', 'true');
            lookupButtonLabel.textContent = 'Consultando...';

            try {
                const url = new URL(@json(route('datosRadicado')), window.location.origin);
                url.searchParams.set('radicado', radicado);

                let response;
                try {
                    response = await fetch(url, {
                        headers: { Accept: 'application/json' }
                    });
                } catch (error) {
                    console.error('No se pudo conectar para consultar la PQRS:', error);
                    showResult('error', '!', 'No se pudo realizar la búsqueda', 'Revisa tu conexión e inténtalo de nuevo.');
                    return;
                }

                let data;
                try {
                    data = await response.json();
                } catch (error) {
                    console.error('La consulta de PQRS devolvió una respuesta inválida:', error);
                    showResult('error', '!', 'No pudimos procesar la búsqueda', 'Ocurrió un problema al leer la respuesta. Inténtalo nuevamente.');
                    return;
                }

                if (!data || typeof data !== 'object') {
                    showResult('error', '!', 'No pudimos procesar la búsqueda', 'La respuesta recibida no tiene un formato válido. Inténtalo nuevamente.');
                    return;
                }

                if (response.status === 404 && data.estado === 'no_encontrada') {
                    showResult('error', '!', 'Radicado no encontrado', data.mensaje);
                    return;
                }

                if (!response.ok) {
                    const validationMessage = data.errors && data.errors.radicado && data.errors.radicado[0];
                    showResult(
                        'error',
                        '!',
                        'No se pudo consultar la PQRS',
                        validationMessage || data.message || 'Ocurrió un error inesperado. Inténtalo nuevamente.'
                    );
                    return;
                }

                if (data.estado === 'pendiente') {
                    showResult('pending', '…', 'Tu solicitud sigue en gestión', data.mensaje);
                    return;
                }

                if (data.estado === 'respondida' && data.respuesta) {
                    showResult('answered', '✓', 'Respuesta de tu PQRS', data.respuesta);
                    return;
                }

                showResult('error', '!', 'No pudimos procesar la búsqueda', 'La respuesta recibida no tiene un estado reconocido. Inténtalo nuevamente.');
            } finally {
                lookupButton.disabled = false;
                lookupButton.removeAttribute('aria-busy');
                lookupButtonLabel.textContent = 'Buscar';
            }
        });
    })();
</script>
@endsection
