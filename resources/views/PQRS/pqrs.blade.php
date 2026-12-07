@extends('layouts.plantilla')

@section('meta_description', 'Radica una nueva PQRS o consulta una solicitud existente de Palmas Oleaginosas Bucarelia.')
@section('titulo', 'PQRS - Bucarelia')

@section('ContainerGlobal')
<style>
    .pqrs-entry-page {
        --pqrs-green: #146c2a;
        --pqrs-green-dark: #0e4f1e;
        --pqrs-border: rgba(16, 62, 24, 0.12);
        --pqrs-text: #16301b;
        width: 100%;
        min-block-size: calc(100dvh - 180px);
        margin: 0;
        padding-block-end: 3rem;
        background: #f4f8f5;
        color: var(--pqrs-text);
    }

    .pqrs-entry-page *,
    .pqrs-entry-page *::before,
    .pqrs-entry-page *::after {
        box-sizing: border-box;
    }

    /* Neutralizar reglas globales heredadas de public/css/estilos.css */
    :where(.pqrs-entry-page) :is(span, a) {
        font-family: inherit;
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .pqrs-entry__content {
        width: calc(100% - 2rem);
        max-width: 980px;
        margin: -1.75rem auto 0;
        padding: 0;
        position: relative;
        z-index: 2;
    }

    .pqrs-entry__options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        grid-auto-rows: 1fr;
        align-items: stretch;
        gap: 1.25rem;
    }

    .pqrs-entry__option {
        display: flex;
        block-size: 100%;
        min-height: 220px;
        flex-direction: column;
        align-items: flex-start;
        padding: clamp(1.25rem, 3vw, 2rem);
        border: 1px solid var(--pqrs-border);
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 18px 42px -34px rgba(16, 48, 23, .55);
        color: inherit;
        text-decoration: none;
        transition: border-color 150ms ease, box-shadow 150ms ease, transform 150ms ease;
    }

    .pqrs-entry__option:hover,
    .pqrs-entry__option:focus-visible {
        transform: translateY(-2px);
        border-color: #9dc5a6;
        box-shadow: 0 20px 42px -30px rgba(16, 48, 23, .5);
        color: inherit;
    }

    .pqrs-entry__option:focus-visible {
        outline: 3px solid rgba(23, 97, 44, .25);
        outline-offset: 3px;
    }

    .pqrs-entry__icon {
        display: grid;
        width: 48px;
        height: 48px;
        place-items: center;
        margin-bottom: 1rem;
        border-radius: .85rem;
        background: #edf6ef;
        color: var(--pqrs-green);
    }

    .pqrs-entry__icon svg {
        width: 24px;
        height: 24px;
    }

    .pqrs-entry__option h2 {
        margin: 0 0 .5rem;
        color: #23432b;
        font-size: 1.2rem;
        font-weight: 700;
    }

    .pqrs-entry__option p {
        margin: 0 0 1.25rem;
        color: #68776b;
        font-size: .92rem;
        line-height: 1.55;
    }

    .pqrs-entry__action {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        margin-top: auto;
        color: var(--pqrs-green);
        font-size: .9rem;
        font-weight: 700;
    }

    .pqrs-entry__action svg {
        width: 17px;
        height: 17px;
        transition: transform 150ms ease;
    }

    .pqrs-entry__option:hover .pqrs-entry__action svg {
        transform: translateX(3px);
    }

    @media (max-width: 640px) {
        .pqrs-entry__options {
            grid-template-columns: 1fr;
            grid-auto-rows: auto;
            gap: .85rem;
        }

        .pqrs-entry__option {
            min-height: 0;
        }
    }
</style>

<main class="pqrs-entry-page">
    @include('PQRS.partials.hero', [
        'headingId' => 'pqrs-entry-heading',
        'eyebrow' => 'Atención al Ciudadano',
        'title' => 'PQRS Bucarelia',
        'subtitle' => '¿Qué deseas hacer? Elige una opción para radicar una nueva solicitud o consultar el estado de tu radicado.',
        'statLabel' => '2 gestiones en línea',
        'maxWidth' => '980px',
    ])

    <section class="pqrs-entry__content" aria-label="Opciones disponibles de PQRS">
        <div class="pqrs-entry__options">
            <a class="pqrs-entry__option" href="{{ route('formpqrs') }}">
                <span class="pqrs-entry__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                </span>
                <h2>Crear una PQRS</h2>
                <p>Presenta una petición, queja, reclamo, reconocimiento o sugerencia.</p>
                <span class="pqrs-entry__action">
                    Iniciar solicitud
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </span>
            </a>

            <a class="pqrs-entry__option" href="{{ route('consultaPqrs') }}">
                <span class="pqrs-entry__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="10.8" cy="10.8" r="6.8" />
                        <path d="m16 16 4.5 4.5" />
                    </svg>
                </span>
                <h2>Consultar una PQRS</h2>
                <p>Revisa si ya hay una respuesta usando el número de radicado de tu solicitud.</p>
                <span class="pqrs-entry__action">
                    Consultar radicado
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </span>
            </a>
        </div>
    </section>
</main>
@endsection
