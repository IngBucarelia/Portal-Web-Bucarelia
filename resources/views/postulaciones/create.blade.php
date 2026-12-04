@extends('layouts.plantilla')

@section('meta_description', 'Postúlate en línea a la vacante ' . $vacante->titulo . ' en Palmas Oleaginosas Bucarelia S.A.S.')

@section('titulo', 'Bucarelia - Postulación: ' . $vacante->titulo)

@section('ContainerGlobal')
<style>
    .postweb-page {
        background: #f4f8f5;
        color: #122917;
        min-block-size: calc(100dvh - 180px);
    }

    .postweb-page,
    .postweb-page * {
        box-sizing: border-box;
    }

    /* Neutralizar reglas globales heredadas de public/css/estilos.css */
    :where(.postweb-page) span,
    :where(.postweb-page) a {
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .postweb-hero {
        position: relative;
        padding: clamp(6.4rem, 8.2vw, 7.4rem) clamp(1rem, 3vw, 2rem) clamp(3.3rem, 5vw, 4.3rem);
        background:
            radial-gradient(640px 260px at 14% 12%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(620px 300px at 88% 88%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 55%, #0c3915 100%);
        color: #ffffff;
        overflow: clip;
    }

    .postweb-hero__inner {
        max-inline-size: 1180px;
        margin-inline: auto;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.2rem 2rem;
    }

    .postweb-hero__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.65rem;
    }

    .postweb-hero__back {
        display: inline-flex;
        align-items: center;
        gap: 0.48rem;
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
        transition: background-color 150ms ease, transform 150ms ease;
    }

    .postweb-hero__back:hover {
        background: rgba(255, 255, 255, 0.26);
        color: #ffffff !important;
        transform: translateY(-1px);
    }

    .postweb-hero__back:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .postweb-hero__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.48rem;
        padding: 0.28rem 0.8rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.11);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #dcfce7;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 0.65rem;
    }

    .postweb-hero__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
        flex-shrink: 0;
    }

    .postweb-hero__title {
        margin: 0;
        text-align: start;
        font-size: clamp(1.7rem, 1.25rem + 1.4vw, 2.45rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.15;
        color: #ffffff;
    }

    .postweb-hero__sub {
        margin: 0.5rem 0 0;
        font-size: clamp(0.93rem, 0.88rem + 0.18vw, 1.03rem);
        line-height: 1.56;
        color: rgba(226, 248, 231, 0.88);
        max-inline-size: 62ch;
    }

    .postweb-main {
        max-inline-size: 1180px;
        margin-inline: auto;
        padding: 0 clamp(1rem, 3vw, 2rem) clamp(3rem, 5vw, 4.5rem);
        margin-block-start: -1.75rem;
        position: relative;
        z-index: 2;
    }

    .postweb-layout {
        display: grid;
        grid-template-columns: minmax(290px, 1fr) minmax(0, 1.85fr);
        gap: 1.35rem;
        align-items: start;
    }

    @media (max-width: 960px) {
        .postweb-layout {
            grid-template-columns: 1fr;
        }
    }

    .postweb-card {
        border-radius: 1.25rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 18px 36px -22px rgba(8, 36, 14, 0.26);
        overflow: hidden;
    }

    .postweb-req-card {
        position: sticky;
        inset-block-start: 5.75rem;
    }

    @media (max-width: 960px) {
        .postweb-req-card {
            position: static;
        }
    }

    .postweb-card__head {
        padding: 1.05rem 1.25rem;
        background: linear-gradient(135deg, #103f1a 0%, #175825 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }

    .postweb-card__head-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: #ffffff;
    }

    .postweb-card__body {
        padding: 1.25rem;
    }

    .postweb-req-list {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .postweb-req-item {
        padding: 0.78rem 0.95rem;
        border-radius: 0.85rem;
        background: #f7fbf8;
        border: 1px solid rgba(16, 62, 24, 0.09);
    }

    .postweb-req-item__label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #4f6b55;
        margin-bottom: 0.25rem;
    }

    .postweb-req-item__text {
        margin: 0;
        font-size: 0.875rem;
        line-height: 1.5;
        color: #19321e;
        white-space: pre-line;
    }

    .postweb-alert {
        padding: 0.9rem 1.1rem;
        border-radius: 0.95rem;
        margin-bottom: 1.25rem;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .postweb-alert--success {
        background: #eaf7ee;
        border: 1px solid rgba(20, 122, 45, 0.28);
        color: #0e4e1d;
    }

    .postweb-alert--error {
        background: #fef2f2;
        border: 1px solid rgba(220, 38, 38, 0.28);
        color: #991b1b;
    }

    .postweb-alert__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.55rem;
        margin-top: 0.75rem;
    }

    .postweb-alert__link {
        display: inline-flex;
        align-items: center;
        padding: 0.4rem 0.85rem;
        border-radius: 999px;
        border: 0;
        background: #147a2d;
        color: #ffffff !important;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .postweb-alert__link--ghost {
        background: #ffffff;
        color: #0e5a20 !important;
        border: 1px solid rgba(20, 122, 45, 0.28);
    }

    .postweb-fieldset {
        margin: 0 0 1.6rem;
        padding: 0 0 1.35rem;
        border: 0;
        border-bottom: 1px solid rgba(16, 62, 24, 0.09);
    }

    .postweb-fieldset:last-of-type {
        margin-bottom: 1rem;
        padding-bottom: 0;
        border-bottom: 0;
    }

    .postweb-legend {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        font-size: 1rem;
        font-weight: 700;
        color: #113a19;
        margin: 0 0 0.95rem;
        padding: 0;
        width: 100%;
    }

    .postweb-legend__bar {
        inline-size: 4px;
        block-size: 1.1em;
        border-radius: 999px;
        background: #15803d;
        flex-shrink: 0;
    }

    .postweb-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem 1.05rem;
    }

    @media (max-width: 640px) {
        .postweb-fields {
            grid-template-columns: 1fr;
        }
    }

    .postweb-field {
        display: flex;
        flex-direction: column;
        gap: 0.28rem;
        min-inline-size: 0;
    }

    .postweb-field--full {
        grid-column: 1 / -1;
    }

    .postweb-label {
        display: inline-block;
        margin: 0;
        font-size: 0.84rem;
        font-weight: 600;
        color: #1c3921;
    }

    .postweb-req-star {
        color: #b91c1c;
        font-weight: 700;
    }

    .postweb-hint {
        display: block;
        font-size: 0.76rem;
        color: #5a725f;
        line-height: 1.35;
    }

    .postweb-page .postweb-input,
    .postweb-page .postweb-select,
    .postweb-page .postweb-textarea {
        inline-size: 100%;
        width: 100%;
        margin: 0;
        padding: 0.62rem 0.9rem;
        border-radius: 0.78rem;
        border: 1px solid rgba(16, 62, 24, 0.2);
        background: #f8fbf9;
        background-color: #f8fbf9;
        color: #112615;
        box-shadow: none;
        font: inherit;
        font-size: max(0.94rem, 1em);
        transition: border-color 150ms ease, background-color 150ms ease;
    }

    .postweb-page .postweb-input,
    .postweb-page .postweb-select {
        height: auto;
        min-block-size: 46px;
        block-size: 46px;
    }

    .postweb-page .postweb-textarea {
        height: auto;
        min-block-size: 118px;
        resize: vertical;
        line-height: 1.5;
    }

    .postweb-page .postweb-input:focus,
    .postweb-page .postweb-select:focus,
    .postweb-page .postweb-textarea:focus {
        background: #ffffff;
        background-color: #ffffff;
        border-color: #15803d;
        outline: 2px solid rgba(21, 128, 61, 0.22);
        outline-offset: 0;
    }

    :is(.postweb-input, .postweb-select, .postweb-textarea):is(:user-invalid, .user-invalid-fallback) {
        border-color: #dc2626;
        background-color: #fef2f2;
    }

    :is(.postweb-input, .postweb-select, .postweb-textarea):is(:user-valid, .user-valid-fallback) {
        border-color: #15803d;
    }

    .postweb-error-msg {
        display: none;
        align-items: center;
        gap: 0.35rem;
        color: #b91c1c;
        font-size: 0.78rem;
        font-weight: 600;
        margin-top: 0.15rem;
    }

    :is(.postweb-input, .postweb-select, .postweb-textarea):is(:user-invalid, .user-invalid-fallback) + .postweb-error-msg {
        display: flex;
    }

    .postweb-check-card {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.85rem 1rem;
        border-radius: 0.85rem;
        background: #f5faf6;
        border: 1px solid rgba(16, 62, 24, 0.15);
    }

    .postweb-check-card input[type="checkbox"] {
        inline-size: 20px;
        block-size: 20px;
        margin: 0.12rem 0 0;
        flex-shrink: 0;
        accent-color: #147a2d;
        cursor: pointer;
    }

    .postweb-check-card label {
        display: inline;
        margin: 0;
        font-size: 0.88rem;
        font-weight: 600;
        color: #16331b;
        line-height: 1.45;
        cursor: pointer;
    }

    .postweb-check-card:has(input:is(:user-invalid, .user-invalid-fallback)) {
        border-color: #dc2626;
        background: #fef2f2;
    }

    .postweb-check-card:has(input:is(:user-invalid, .user-invalid-fallback)) + .postweb-error-msg {
        display: flex;
    }

    .postweb-upload-box {
        border: 1px dashed rgba(16, 62, 24, 0.28);
        border-radius: 0.9rem;
        padding: 0.9rem;
        background: #f8fbf9;
    }

    .postweb-file-meta {
        margin-top: 0.65rem;
        padding: 0.5rem 0.75rem;
        border-radius: 0.68rem;
        background: #eaf5ed;
        border: 1px solid rgba(20, 122, 45, 0.18);
        color: #133c1c;
        font-size: 0.82rem;
        font-weight: 600;
    }

    .postweb-file-meta--warn {
        background: #fef2f2;
        border-color: rgba(220, 38, 38, 0.28);
        color: #991b1b;
    }

    .postweb-file-meta[hidden] {
        display: none;
    }

    .postweb-legal {
        margin: 1rem 0 1.2rem;
        padding: 0.9rem 1rem;
        border-radius: 0.88rem;
        background: #f5f9f6;
        border: 1px solid rgba(16, 62, 24, 0.1);
        font-size: 0.8rem;
        line-height: 1.55;
        color: #4b6350;
    }

    .postweb-submit {
        inline-size: 100%;
        min-block-size: 48px;
        padding: 0.75rem 1.4rem;
        border-radius: 999px;
        border: 0;
        background: #147a2d;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        box-shadow: 0 14px 28px -14px rgba(10, 56, 20, 0.55);
        transition: background-color 150ms ease, transform 150ms ease;
    }

    .postweb-submit:hover {
        background: #0f5f22;
        transform: translateY(-1px);
    }

    .postweb-submit:focus-visible {
        outline: 3px solid #eab308;
        outline-offset: 2px;
    }

    .postweb-submit:disabled {
        opacity: 0.72;
        cursor: wait;
    }

    @media (prefers-reduced-motion: reduce) {
        .postweb-hero__back,
        .postweb-submit {
            transition: none;
        }
    }
</style>

<main class="postweb-page">
    <section class="postweb-hero" aria-labelledby="postweb-heading">
        <div class="postweb-hero__inner">
            <div>
                <div class="postweb-hero__eyebrow">
                    <span class="postweb-hero__dot" aria-hidden="true"></span>
                    <span>Postulación en Línea</span>
                </div>

                <h1 id="postweb-heading" class="postweb-hero__title">{{ $vacante->titulo }}</h1>
                @if(filled($vacante->descripcion))
                    <p class="postweb-hero__sub">{{ $vacante->descripcion }}</p>
                @endif
            </div>

            <div class="postweb-hero__actions">
                <a href="{{ route('vacantes.public') }}" class="postweb-hero__back">
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12" />
                        <polyline points="12 19 5 12 12 5" />
                    </svg>
                    <span>Volver a vacantes</span>
                </a>
            </div>
        </div>
    </section>

    <div class="postweb-main">
        <div class="postweb-layout">
            {{-- Resumen de requisitos de la vacante --}}
            <aside class="postweb-card postweb-req-card" aria-labelledby="postweb-req-heading">
                <div class="postweb-card__head">
                    <h2 id="postweb-req-heading" class="postweb-card__head-title">Perfil requerido</h2>
                </div>

                <div class="postweb-card__body">
                    <div class="postweb-req-list">
                        @if(filled($vacante->estudios))
                            <div class="postweb-req-item">
                                <div class="postweb-req-item__label">Estudios realizados</div>
                                <p class="postweb-req-item__text">{{ $vacante->estudios }}</p>
                            </div>
                        @endif

                        @if(filled($vacante->experiencia))
                            <div class="postweb-req-item">
                                <div class="postweb-req-item__label">Experiencia</div>
                                <p class="postweb-req-item__text">{{ $vacante->experiencia }}</p>
                            </div>
                        @endif

                        @if(filled($vacante->conocimientos))
                            <div class="postweb-req-item">
                                <div class="postweb-req-item__label">Conocimientos</div>
                                <p class="postweb-req-item__text">{{ $vacante->conocimientos }}</p>
                            </div>
                        @endif

                        @if(filled($vacante->destrezas))
                            <div class="postweb-req-item">
                                <div class="postweb-req-item__label">Destrezas y habilidades</div>
                                <p class="postweb-req-item__text">{{ $vacante->destrezas }}</p>
                            </div>
                        @endif

                        @if(filled($vacante->requisitos_adicionales))
                            <div class="postweb-req-item">
                                <div class="postweb-req-item__label">Requisitos adicionales</div>
                                <p class="postweb-req-item__text">{{ $vacante->requisitos_adicionales }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </aside>

            {{-- Formulario de postulación --}}
            <section class="postweb-card" aria-labelledby="postweb-form-heading">
                <div class="postweb-card__head">
                    <h2 id="postweb-form-heading" class="postweb-card__head-title">Formulario de postulación</h2>
                </div>

                <div class="postweb-card__body">
                    @if(session('success'))
                        <div class="postweb-alert postweb-alert--success" role="status">
                            <strong>{{ session('success') }}</strong>
                            <div>Tu información fue recibida por nuestro equipo de Talento Humano.</div>
                            <div class="postweb-alert__actions">
                                <button
                                    type="button"
                                    class="postweb-alert__link"
                                    command="show-modal"
                                    commandfor="vacweb-consulta-dialog"
                                    data-open-consulta
                                >Consultar estado</button>
                                <a href="{{ route('vacantes.public') }}" class="postweb-alert__link postweb-alert__link--ghost">Ver más vacantes</a>
                            </div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="postweb-alert postweb-alert--error" role="alert">
                            <strong>Por favor revisa los campos señalados:</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="postweb-form" method="POST" action="{{ route('postular.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="vacante_id" value="{{ $vacante->id }}">

                        {{-- 1. Términos y Requisitos --}}
                        <fieldset class="postweb-fieldset">
                            <legend class="postweb-legend">
                                <span class="postweb-legend__bar" aria-hidden="true"></span>
                                <span>Términos y requisitos</span>
                            </legend>

                            <div class="postweb-fields">
                                <div class="postweb-field postweb-field--full">
                                    <label for="post-acepta-req" class="postweb-label">
                                        ¿Cumple con los requisitos de la vacante? <span class="postweb-req-star" aria-hidden="true">*</span>
                                    </label>
                                    <select
                                        id="post-acepta-req"
                                        name="acepta_requisitos"
                                        class="postweb-select"
                                        data-error="err-acepta-req"
                                        required
                                    >
                                        <option value="" disabled @selected(!old('acepta_requisitos'))>Seleccione una opción...</option>
                                        <option value="si" @selected(old('acepta_requisitos') === 'si')>Sí, cumplo con todo</option>
                                        <option value="no" @selected(old('acepta_requisitos') === 'no')>No cumplo con todo</option>
                                    </select>
                                    <div id="err-acepta-req" class="postweb-error-msg">
                                        <span role="img" aria-label="Error">⚠</span> Debes seleccionar si cumples con los requisitos.
                                    </div>
                                </div>

                                <div class="postweb-field postweb-field--full">
                                    <div class="postweb-check-card">
                                        <input
                                            type="checkbox"
                                            id="acepta_datos"
                                            name="acepta_datos"
                                            value="1"
                                            data-error="err-acepta-datos"
                                            @checked((bool) old('acepta_datos'))
                                            required
                                        >
                                        <label for="acepta_datos">
                                            Acepto el tratamiento de mis datos personales <span class="postweb-req-star" aria-hidden="true">*</span>
                                        </label>
                                    </div>
                                    <div id="err-acepta-datos" class="postweb-error-msg">
                                        <span role="img" aria-label="Error">⚠</span> Debes autorizar el tratamiento de tus datos personales para continuar.
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                        {{-- 2. Datos Personales y Contacto --}}
                        <fieldset class="postweb-fieldset">
                            <legend class="postweb-legend">
                                <span class="postweb-legend__bar" aria-hidden="true"></span>
                                <span>Datos personales y contacto</span>
                            </legend>

                            <div class="postweb-fields">
                                <div class="postweb-field">
                                    <label for="post-documento" class="postweb-label">
                                        Documento de identidad <span class="postweb-req-star" aria-hidden="true">*</span>
                                    </label>
                                    <span id="hint-documento" class="postweb-hint">Solo números, sin puntos ni espacios.</span>
                                    <input
                                        id="post-documento"
                                        type="text"
                                        name="documento"
                                        class="postweb-input"
                                        inputmode="numeric"
                                        maxlength="50"
                                        autocorrect="off"
                                        autocapitalize="none"
                                        spellcheck="false"
                                        aria-describedby="hint-documento"
                                        data-error="err-documento"
                                        value="{{ old('documento') }}"
                                        placeholder="Ej: 1098..."
                                        required
                                    >
                                    <div id="err-documento" class="postweb-error-msg">
                                        <span role="img" aria-label="Error">⚠</span> Ingresa tu número de documento.
                                    </div>
                                </div>

                                <div class="postweb-field">
                                    <label for="post-nombre" class="postweb-label">
                                        Nombre completo <span class="postweb-req-star" aria-hidden="true">*</span>
                                    </label>
                                    <span id="hint-nombre" class="postweb-hint">Nombres y apellidos completos.</span>
                                    <input
                                        id="post-nombre"
                                        type="text"
                                        name="nombre"
                                        class="postweb-input"
                                        autocomplete="name"
                                        maxlength="255"
                                        aria-describedby="hint-nombre"
                                        data-error="err-nombre"
                                        value="{{ old('nombre') }}"
                                        placeholder="Nombre y apellidos"
                                        required
                                    >
                                    <div id="err-nombre" class="postweb-error-msg">
                                        <span role="img" aria-label="Error">⚠</span> Ingresa tu nombre completo.
                                    </div>
                                </div>

                                <div class="postweb-field">
                                    <label for="post-email" class="postweb-label">
                                        Correo electrónico <span class="postweb-req-star" aria-hidden="true">*</span>
                                    </label>
                                    <span id="hint-email" class="postweb-hint">Formato: nombre@ejemplo.com</span>
                                    <input
                                        id="post-email"
                                        type="email"
                                        name="email"
                                        class="postweb-input"
                                        autocomplete="email"
                                        maxlength="255"
                                        autocorrect="off"
                                        autocapitalize="none"
                                        spellcheck="false"
                                        aria-describedby="hint-email"
                                        data-error="err-email"
                                        value="{{ old('email') }}"
                                        placeholder="ejemplo@correo.com"
                                        required
                                    >
                                    <div id="err-email" class="postweb-error-msg">
                                        <span role="img" aria-label="Error">⚠</span> Ingresa un correo electrónico válido.
                                    </div>
                                </div>

                                <div class="postweb-field">
                                    <label for="post-celular-principal" class="postweb-label">
                                        Celular principal <span class="postweb-req-star" aria-hidden="true">*</span>
                                    </label>
                                    <span id="hint-cel1" class="postweb-hint">Número de contacto activo.</span>
                                    <input
                                        id="post-celular-principal"
                                        type="tel"
                                        name="celular_principal"
                                        class="postweb-input"
                                        autocomplete="tel"
                                        inputmode="tel"
                                        maxlength="50"
                                        aria-describedby="hint-cel1"
                                        data-error="err-cel1"
                                        value="{{ old('celular_principal') }}"
                                        placeholder="Ej: 3101234567"
                                        required
                                    >
                                    <div id="err-cel1" class="postweb-error-msg">
                                        <span role="img" aria-label="Error">⚠</span> Ingresa tu número de celular principal.
                                    </div>
                                </div>

                                <div class="postweb-field">
                                    <label for="post-celular-secundario" class="postweb-label">Celular secundario (Opcional)</label>
                                    <input
                                        id="post-celular-secundario"
                                        type="tel"
                                        name="celular_secundario"
                                        class="postweb-input"
                                        inputmode="tel"
                                        maxlength="50"
                                        value="{{ old('celular_secundario') }}"
                                        placeholder="Número alternativo"
                                    >
                                </div>

                                <div class="postweb-field">
                                    <label for="post-whatsapp" class="postweb-label">WhatsApp (Opcional)</label>
                                    <input
                                        id="post-whatsapp"
                                        type="tel"
                                        name="whatsapp"
                                        class="postweb-input"
                                        inputmode="tel"
                                        maxlength="50"
                                        value="{{ old('whatsapp') }}"
                                        placeholder="Ej: 3101234567"
                                    >
                                </div>

                                <div class="postweb-field">
                                    <label for="post-residencia" class="postweb-label">Lugar de residencia</label>
                                    <input
                                        id="post-residencia"
                                        type="text"
                                        name="residencia"
                                        class="postweb-input"
                                        autocomplete="address-level2"
                                        maxlength="255"
                                        value="{{ old('residencia') }}"
                                        placeholder="Ciudad / Municipio / Vereda"
                                    >
                                </div>

                                <div class="postweb-field">
                                    <label for="post-nacionalidad" class="postweb-label">Nacionalidad</label>
                                    <input
                                        id="post-nacionalidad"
                                        type="text"
                                        name="nacionalidad"
                                        class="postweb-input"
                                        autocomplete="country-name"
                                        maxlength="100"
                                        value="{{ old('nacionalidad') }}"
                                        placeholder="Ej: Colombiana"
                                    >
                                </div>

                                <div class="postweb-field">
                                    <label for="post-fecha-nac" class="postweb-label">Fecha de nacimiento</label>
                                    <input
                                        id="post-fecha-nac"
                                        type="date"
                                        name="fecha_nacimiento"
                                        class="postweb-input"
                                        autocomplete="bday"
                                        value="{{ old('fecha_nacimiento') }}"
                                    >
                                </div>

                                <div class="postweb-field">
                                    <label for="post-edad" class="postweb-label">Edad</label>
                                    <input
                                        id="post-edad"
                                        type="number"
                                        name="edad"
                                        class="postweb-input"
                                        min="16"
                                        max="99"
                                        inputmode="numeric"
                                        value="{{ old('edad') }}"
                                        placeholder="Años"
                                    >
                                </div>
                            </div>
                        </fieldset>

                        {{-- 3. Formación y Experiencia --}}
                        <fieldset class="postweb-fieldset">
                            <legend class="postweb-legend">
                                <span class="postweb-legend__bar" aria-hidden="true"></span>
                                <span>Formación y experiencia laboral</span>
                            </legend>

                            @php
                                $nivelesEstudio = [
                                    'No se leer ni escribir',
                                    'Primaria',
                                    'Bachillerato Incompleto',
                                    'Bachiller',
                                    'Técnico',
                                    'Tecnólogo',
                                    'Profesional',
                                    'Especialista',
                                    'Magíster',
                                    'Doctorado',
                                ];
                            @endphp

                            <div class="postweb-fields">
                                <div class="postweb-field">
                                    <label for="post-nivel-estudio" class="postweb-label">Nivel de estudios alcanzado</label>
                                    <select id="post-nivel-estudio" name="nivel_estudio" class="postweb-select">
                                        <option value="" disabled @selected(!old('nivel_estudio'))>Seleccione su nivel...</option>
                                        @foreach($nivelesEstudio as $nivel)
                                            <option value="{{ $nivel }}" @selected(old('nivel_estudio') === $nivel)>{{ $nivel }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="postweb-field">
                                    <label for="post-familiares" class="postweb-label">¿Tiene familiares trabajando en Bucarelia?</label>
                                    <select id="post-familiares" name="familiares_empresa" class="postweb-select">
                                        <option value="">Seleccione...</option>
                                        <option value="si" @selected(old('familiares_empresa') === 'si')>Sí</option>
                                        <option value="no" @selected(old('familiares_empresa') === 'no')>No</option>
                                    </select>
                                </div>

                                <div class="postweb-field postweb-field--full">
                                    <label for="post-experiencia" class="postweb-label">Detalle su experiencia laboral</label>
                                    <span id="hint-exp" class="postweb-hint">Incluye cargos, empresas, funciones principales y tiempo trabajado (máximo 1000 caracteres).</span>
                                    <textarea
                                        id="post-experiencia"
                                        name="experiencia_laboral"
                                        class="postweb-textarea"
                                        maxlength="1000"
                                        aria-describedby="hint-exp"
                                        placeholder="Ej: Auxiliar de Campo en Finca La Esperanza (2 años). Labores: Recolección, control de plagas y fertilización..."
                                    >{{ old('experiencia_laboral') }}</textarea>
                                </div>
                            </div>
                        </fieldset>

                        {{-- 4. Referencia de Contacto --}}
                        <fieldset class="postweb-fieldset">
                            <legend class="postweb-legend">
                                <span class="postweb-legend__bar" aria-hidden="true"></span>
                                <span>Referencia personal o familiar</span>
                            </legend>

                            <div class="postweb-fields">
                                <div class="postweb-field">
                                    <label for="post-ref-nombre" class="postweb-label">Nombre de referencia</label>
                                    <input
                                        id="post-ref-nombre"
                                        type="text"
                                        name="referencia_nombre"
                                        class="postweb-input"
                                        maxlength="255"
                                        value="{{ old('referencia_nombre') }}"
                                        placeholder="Nombre completo"
                                    >
                                </div>

                                <div class="postweb-field">
                                    <label for="post-ref-tel" class="postweb-label">Teléfono de contacto</label>
                                    <input
                                        id="post-ref-tel"
                                        type="tel"
                                        name="referencia_telefono"
                                        class="postweb-input"
                                        inputmode="tel"
                                        maxlength="50"
                                        value="{{ old('referencia_telefono') }}"
                                        placeholder="Número telefónico"
                                    >
                                </div>

                                <div class="postweb-field postweb-field--full">
                                    <label for="post-ref-parentesco" class="postweb-label">Parentesco o relación</label>
                                    <input
                                        id="post-ref-parentesco"
                                        type="text"
                                        name="referencia_parentesco"
                                        class="postweb-input"
                                        maxlength="100"
                                        value="{{ old('referencia_parentesco') }}"
                                        placeholder="Ej: Hermano, exjefe, compañero"
                                    >
                                </div>
                            </div>
                        </fieldset>

                        {{-- 5. Hoja de vida --}}
                        <fieldset class="postweb-fieldset">
                            <legend class="postweb-legend">
                                <span class="postweb-legend__bar" aria-hidden="true"></span>
                                <span>Hoja de vida (PDF)</span>
                            </legend>

                            <div class="postweb-fields">
                                <div class="postweb-field postweb-field--full">
                                    <label for="post-cv" class="postweb-label">Adjuntar hoja de vida (Opcional)</label>
                                    <span id="hint-cv" class="postweb-hint">Solo archivos en formato PDF de máximo 2 MB.</span>
                                    <div class="postweb-upload-box">
                                        <input
                                            id="post-cv"
                                            type="file"
                                            name="cv"
                                            class="form-control"
                                            accept="application/pdf,.pdf"
                                            aria-describedby="hint-cv"
                                        >
                                        <div id="post-cv-meta" class="postweb-file-meta" hidden></div>
                                    </div>
                                </div>
                            </div>
                        </fieldset>

                        <p class="postweb-legal">
                            Autorizo de manera previa, expresa e informada a Palmas Oleaginosas Bucarelia S.A.S. para tratar mis datos personales conforme a la Ley 1581 de 2012, el Decreto 1377 de 2013 y la Ley 2365 de 2024, con la finalidad de gestionar mi participación en procesos de selección, verificar la información suministrada y contactarme para oportunidades laborales. Declaro que conozco mis derechos como titular de la información y que puedo consultarlos en la Política de Tratamiento de Datos Personales de la compañía.
                        </p>

                        <button id="postweb-submit-btn" type="submit" class="postweb-submit">
                            <span>Enviar mi postulación</span>
                            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13" />
                                <polygon points="22 2 15 22 11 13 2 9 22 2" />
                            </svg>
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</main>

@include('public.partials.consulta-modal')

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('postweb-form');
        const submitBtn = document.getElementById('postweb-submit-btn');
        const birthInput = document.getElementById('post-fecha-nac');
        const ageInput = document.getElementById('post-edad');
        const cvInput = document.getElementById('post-cv');
        const cvMeta = document.getElementById('post-cv-meta');

        if (!form) return;

        // Autocompletar edad al elegir fecha de nacimiento si el campo edad está vacío o fue calculado antes
        birthInput?.addEventListener('change', () => {
            if (!birthInput.value || !ageInput) return;
            const birth = new Date(birthInput.value + 'T00:00:00');
            if (Number.isNaN(birth.getTime())) return;
            const today = new Date();
            let age = today.getFullYear() - birth.getFullYear();
            const m = today.getMonth() - birth.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age -= 1;
            if (age >= 14 && age <= 99) {
                ageInput.value = String(age);
            }
        });

        // Mostrar nombre y validar peso del PDF seleccionado
        cvInput?.addEventListener('change', () => {
            if (!cvMeta) return;
            const file = cvInput.files?.[0];
            if (!file) {
                cvMeta.hidden = true;
                cvMeta.textContent = '';
                cvMeta.classList.remove('postweb-file-meta--warn');
                cvInput.setCustomValidity('');
                return;
            }
            const sizeKb = Math.round(file.size / 1024);
            const sizeLabel = sizeKb < 1024 ? `${Math.max(1, sizeKb)} KB` : `${(file.size / (1024 * 1024)).toFixed(2)} MB`;
            if (file.size > 2 * 1024 * 1024) {
                cvMeta.textContent = `El archivo "${file.name}" pesa ${sizeLabel} y supera el límite permitido de 2 MB.`;
                cvMeta.classList.add('postweb-file-meta--warn');
                cvInput.setCustomValidity('El archivo PDF no debe superar los 2 MB.');
            } else {
                cvMeta.textContent = `Archivo adjunto: ${file.name} (${sizeLabel})`;
                cvMeta.classList.remove('postweb-file-meta--warn');
                cvInput.setCustomValidity('');
            }
            cvMeta.hidden = false;
        });

        // Sincronizar aria-invalid y mensajes accesibles después de interacción
        const linkError = (el, shown) => {
            const errorId = el.dataset.error;
            if (!errorId) return;
            const ids = (el.getAttribute('aria-describedby') || '').split(/\s+/).filter((id) => id && id !== errorId);
            if (shown) ids.push(errorId);
            if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
            else el.removeAttribute('aria-describedby');
        };

        const announcer = document.createElement('div');
        announcer.setAttribute('aria-live', 'polite');
        announcer.classList.add('visually-hidden');
        document.body.append(announcer);
        let announceTimer;
        let announcedField;

        const spokenText = (node) => {
            const copy = node.cloneNode(true);
            copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove());
            copy.querySelectorAll('[role="img"][aria-label]').forEach((n) => n.replaceWith(`${n.getAttribute('aria-label')}: `));
            return copy.textContent.replace(/\s+/g, ' ').trim();
        };

        const announceError = (el) => {
            const error = document.getElementById(el.dataset.error);
            if (!error) return;
            const label = el.labels?.[0] ? `${spokenText(el.labels[0])}: ` : '';
            clearTimeout(announceTimer);
            announcer.textContent = '';
            announcedField = el;
            announceTimer = setTimeout(() => {
                announcer.textContent = label + spokenText(error);
            }, 500);
        };

        const supportsUserInvalid = CSS.supports('selector(:user-invalid)');
        const dirtyState = new WeakMap();
        const flagged = new WeakSet();
        const announced = new WeakSet();

        const syncAria = (el, announce = false) => {
            if (!el.matches?.('input, select, textarea')) return;
            const invalid = supportsUserInvalid
                ? el.matches(':user-invalid')
                : el.classList.contains('user-invalid-fallback');

            if (invalid) {
                if (announce && !announced.has(el)) {
                    announceError(el);
                    announced.add(el);
                }
                el.setAttribute('aria-invalid', 'true');
                linkError(el, true);
                flagged.add(el);
            } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
                el.setAttribute('aria-invalid', 'false');
                linkError(el, false);
                flagged.delete(el);
                announced.delete(el);
                if (announcedField === el) {
                    clearTimeout(announceTimer);
                    announcer.textContent = '';
                }
            }
        };

        form.querySelectorAll('input, select, textarea').forEach((el) => syncAria(el));

        if (!supportsUserInvalid) {
            const updateFallback = (input, announce = false) => {
                const isValid = input.validity.valid;
                input.classList.toggle('user-invalid-fallback', !isValid);
                input.classList.toggle('user-valid-fallback', isValid);
                syncAria(input, announce);
            };

            form.addEventListener('blur', (e) => {
                const input = e.target;
                if (!input.checkValidity) return;
                const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
                state.hasBlurred = true;
                dirtyState.set(input, state);
                if (state.hasInteracted) updateFallback(input, true);
            }, true);

            form.addEventListener('input', (e) => {
                const input = e.target;
                if (!input.checkValidity) return;
                const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
                state.hasInteracted = true;
                dirtyState.set(input, state);
                if (state.hasBlurred) updateFallback(input, false);
            });

            form.addEventListener('change', (e) => {
                const input = e.target;
                if (!input.checkValidity) return;
                const state = dirtyState.get(input) || { hasInteracted: false, hasBlurred: false };
                state.hasInteracted = true;
                dirtyState.set(input, state);
                if (state.hasBlurred) updateFallback(input, true);
            }, true);

            form.addEventListener('invalid', (e) => {
                const input = e.target;
                dirtyState.set(input, { hasInteracted: true, hasBlurred: true });
                announced.add(input);
                updateFallback(input, false);
            }, true);
        } else {
            form.addEventListener('blur', (e) => syncAria(e.target, true), true);
            form.addEventListener('input', (e) => {
                if (e.target.hasAttribute('aria-invalid')) syncAria(e.target);
            });
            form.addEventListener('change', (e) => syncAria(e.target, true), true);
            form.addEventListener('invalid', (e) => {
                announced.add(e.target);
                syncAria(e.target);
            }, true);
        }

        form.addEventListener('submit', () => {
            if (form.checkValidity() && submitBtn) {
                submitBtn.disabled = true;
            }
        });
    });
</script>
@endsection
