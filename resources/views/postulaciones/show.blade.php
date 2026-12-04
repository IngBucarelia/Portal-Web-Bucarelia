@extends('layouts.admin')

@section('meta_description', 'Detalle de la postulación de ' . $postulacion->nombre)
@section('titulo', 'Detalle de postulación')

@section('ContainerGlobal')
@php
    $estadoActual = (string) $postulacion->estado;
    $estadoClase = match ($estadoActual) {
        'pendiente' => 'pending',
        'en_revision' => 'review',
        'en_proceso' => 'process',
        'finalista' => 'finalist',
        'aceptado' => 'accepted',
        'rechazado' => 'rejected',
        'Vacante Cubierta' => 'covered',
        default => 'other',
    };
    $estadoNombre = [
        'pendiente' => 'Pendiente',
        'en_revision' => 'En revisión',
        'en_proceso' => 'En proceso',
        'finalista' => 'Finalista',
        'aceptado' => 'Aceptado',
        'rechazado' => 'Rechazado',
        'Vacante Cubierta' => 'Vacante cubierta',
    ][$estadoActual] ?? ucfirst(str_replace('_', ' ', $estadoActual));
@endphp

<style>
    .application-detail {
        --app-green: #1d6530;
        --app-ink: #17291c;
        --app-muted: #637268;
        --app-border: rgba(16, 62, 24, .1);
        max-width: 1380px;
        margin: 0 auto;
        display: grid;
        gap: 1.15rem;
    }

    .application-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.35rem 1.5rem;
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 1.25rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #fff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, .5);
    }

    .application-head__main {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        min-width: min(100%, 340px);
    }

    .application-head__icon {
        display: grid;
        flex: 0 0 48px;
        width: 48px;
        height: 48px;
        place-items: center;
        border: 1px solid rgba(255,255,255,.24);
        border-radius: 1rem;
        background: rgba(255,255,255,.13);
        color: #fff;
    }

    .application-head__eyebrow {
        margin: 0 0 .25rem;
        color: rgba(226,246,230,.78);
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .application-head h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.35rem, 1.05rem + 1vw, 1.9rem);
        font-weight: 750;
        letter-spacing: -.025em;
        overflow-wrap: anywhere;
    }

    .application-head__meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .55rem 1rem;
        margin-top: .55rem;
        color: rgba(238,248,240,.88);
        font-size: .88rem;
    }

    .application-head__meta-item {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
    }

    .application-head__meta-item svg {
        flex: 0 0 auto;
        opacity: .8;
    }

    .application-head__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .65rem;
    }

    .application-back,
    .application-download {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        padding: .5rem .85rem;
        border: 1px solid rgba(255,255,255,.27);
        border-radius: .75rem;
        background: rgba(255,255,255,.1);
        color: #fff;
        font-size: .85rem;
        font-weight: 650;
        text-decoration: none;
        transition: background-color 140ms ease, transform 140ms ease;
    }

    .application-back:hover,
    .application-download:hover {
        transform: translateY(-1px);
        background: rgba(255,255,255,.2);
        color: #fff;
    }

    .application-back:focus-visible,
    .application-download:focus-visible,
    .application-state__select:focus-visible,
    .application-state__submit:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 2px;
    }

    .application-status {
        display: inline-flex;
        align-items: center;
        gap: .42rem;
        padding: .4rem .72rem;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 750;
        white-space: nowrap;
    }

    .application-status::before {
        width: .45rem;
        height: .45rem;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .application-status--pending { border-color: #f2dfad; background: #fff8e6; color: #865e08; }
    .application-status--review { border-color: #c9d9f6; background: #eff5ff; color: #315a9a; }
    .application-status--process { border-color: #c8dff0; background: #eef8ff; color: #28668c; }
    .application-status--finalist { border-color: #ddcff0; background: #f7f1ff; color: #69469a; }
    .application-status--accepted { border-color: #b8dfc0; background: #effaf1; color: #236331; }
    .application-status--rejected { border-color: #f0c7c4; background: #fff2f1; color: #9c3933; }
    .application-status--covered { border-color: #d3d9d4; background: #f1f3f1; color: #58665b; }
    .application-status--other { border-color: #d9e3da; background: #f5f8f5; color: #48594b; }

    .application-layout {
        display: grid;
        grid-template-columns: minmax(0, .95fr) minmax(0, 1.35fr);
        align-items: start;
        gap: 1.15rem;
    }

    .application-column {
        display: grid;
        gap: 1rem;
        min-width: 0;
    }

    .application-card {
        overflow: hidden;
        border: 1px solid var(--app-border);
        border-radius: 1.05rem;
        background: rgba(255,255,255,.97);
        box-shadow: 0 14px 32px -24px rgba(8,36,14,.32);
    }

    .application-card__head {
        display: flex;
        align-items: center;
        gap: .7rem;
        padding: .95rem 1.1rem;
        border-block-end: 1px solid rgba(16,62,24,.08);
        background: #fbfdfb;
    }

    .application-card__icon {
        display: grid;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        place-items: center;
        border-radius: .7rem;
        background: #edf6ef;
        color: #286437;
    }

    .application-card__title {
        margin: 0;
        color: #23432a;
        font-size: .98rem;
        font-weight: 750;
    }

    .application-card__body {
        padding: 1rem 1.1rem;
    }

    .application-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem .85rem;
        margin: 0;
    }

    .application-field {
        min-width: 0;
    }

    .application-field--wide {
        grid-column: 1 / -1;
    }

    .application-field dt {
        margin: 0 0 .22rem;
        color: var(--app-muted);
        font-size: .73rem;
        font-weight: 700;
        letter-spacing: .035em;
        text-transform: uppercase;
    }

    .application-field dd {
        margin: 0;
        color: var(--app-ink);
        font-size: .9rem;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .application-field dd.is-muted {
        color: #7a887e;
    }

    .application-field dd.is-multiline {
        white-space: pre-line;
    }

    .application-checks {
        display: flex;
        flex-wrap: wrap;
        gap: .55rem;
    }

    .application-check {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .4rem .62rem;
        border: 1px solid #d5e5d8;
        border-radius: .65rem;
        background: #f5faf6;
        color: #31573a;
        font-size: .78rem;
        font-weight: 650;
    }

    .application-check--no {
        border-color: #edd4d1;
        background: #fff7f6;
        color: #8e413a;
    }

    .application-state__body {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        align-items: end;
        gap: .75rem;
    }

    .application-state__field {
        display: grid;
        gap: .35rem;
    }

    .application-state__field label {
        color: #526457;
        font-size: .76rem;
        font-weight: 700;
    }

    .application-state__select {
        min-height: 42px;
        padding: .45rem .7rem;
        border: 1px solid #cfddd1;
        border-radius: .7rem;
        background: #fff;
        color: var(--app-ink);
        font-size: .88rem;
    }

    .application-state__select:focus-visible {
        outline-color: rgba(29,101,48,.28);
        border-color: var(--app-green);
    }

    .application-state__submit {
        min-height: 42px;
        padding: .5rem .9rem;
        border: 1px solid var(--app-green);
        border-radius: .7rem;
        background: var(--app-green);
        color: #fff;
        font-size: .84rem;
        font-weight: 700;
        cursor: pointer;
    }

    .application-state__submit:hover {
        background: #164c25;
    }

    .application-cv {
        overflow: hidden;
        border: 1px solid #dce5dd;
        border-radius: .8rem;
        background: #f5f7f5;
    }

    .application-cv iframe {
        display: block;
        width: 100%;
        height: min(78vh, 900px);
        min-height: 520px;
        border: 0;
        background: #f5f7f5;
    }

    .application-cv__empty {
        display: grid;
        min-height: 240px;
        place-items: center;
        padding: 2rem;
        color: #647469;
        text-align: center;
    }

    .application-cv__empty svg {
        margin-bottom: .65rem;
        color: #89a18e;
    }

    .application-cv__empty p {
        margin: 0;
        font-size: .9rem;
    }

    @media (max-width: 1000px) {
        .application-layout {
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr);
        }
    }

    @media (max-width: 820px) {
        .application-layout {
            grid-template-columns: 1fr;
        }

        .application-cv iframe {
            height: 68vh;
        }
    }

    @media (max-width: 560px) {
        .application-head {
            padding: 1rem;
        }

        .application-head__main {
            gap: .7rem;
        }

        .application-head__icon {
            flex-basis: 40px;
            width: 40px;
            height: 40px;
        }

        .application-head__actions {
            width: 100%;
        }

        .application-back {
            flex: 1;
        }

        .application-card__head {
            padding: .8rem .9rem;
        }

        .application-card__body {
            padding: .9rem;
        }

        .application-fields {
            grid-template-columns: 1fr 1fr;
            gap: .85rem .65rem;
        }

        .application-state__body {
            grid-template-columns: 1fr;
        }

        .application-state__submit {
            width: 100%;
        }

        .application-cv iframe {
            min-height: 420px;
            height: 62vh;
        }
    }
</style>

<main class="application-detail">
    <header class="application-head">
        <div class="application-head__main">
            <span class="application-head__icon" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4" />
                    <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                </svg>
            </span>
            <div>
                <p class="application-head__eyebrow">Detalle de postulación</p>
                <h1>{{ $postulacion->nombre }}</h1>
                <div class="application-head__meta">
                    <span class="application-head__meta-item">
                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="17" rx="2" />
                            <path d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        {{ $postulacion->created_at ? $postulacion->created_at->format('d/m/Y') : 'Fecha no disponible' }}
                    </span>
                    <span class="application-head__meta-item">
                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="7" width="18" height="14" rx="2" />
                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                        </svg>
                        {{ $postulacion->vacante->titulo ?? 'Vacante no disponible' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="application-head__actions">
            <span class="application-status application-status--{{ $estadoClase }}">{{ $estadoNombre }}</span>
            <a href="{{ url()->previous() }}" class="application-back">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Volver a la lista
            </a>
            @if($postulacion->cv)
                <a href="{{ asset('storage/cv/'.$postulacion->cv) }}" class="application-download" download>
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <path d="m7 10 5 5 5-5M12 15V3" />
                    </svg>
                    Descargar CV
                </a>
            @endif
        </div>
    </header>

    <div class="application-layout">
        <div class="application-column">
            <section class="application-card" aria-labelledby="application-personal-title">
                <div class="application-card__head">
                    <span class="application-card__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                        </svg>
                    </span>
                    <h2 id="application-personal-title" class="application-card__title">Información personal</h2>
                </div>
                <div class="application-card__body">
                    <dl class="application-fields">
                        <div class="application-field">
                            <dt>Documento</dt>
                            <dd>{{ $postulacion->documento }}</dd>
                        </div>
                        <div class="application-field">
                            <dt>Nacionalidad</dt>
                            <dd>{{ $postulacion->nacionalidad }}</dd>
                        </div>
                        <div class="application-field">
                            <dt>Fecha de nacimiento</dt>
                            <dd>{{ $postulacion->fecha_nacimiento }}</dd>
                        </div>
                        <div class="application-field">
                            <dt>Edad</dt>
                            <dd>{{ $postulacion->edad }} años</dd>
                        </div>
                        <div class="application-field application-field--wide">
                            <dt>Lugar de residencia</dt>
                            <dd>{{ $postulacion->residencia }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="application-card" aria-labelledby="application-contact-title">
                <div class="application-card__head">
                    <span class="application-card__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 2.8a2 2 0 0 1-.6 1.8L7.7 9.6a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 1.8-.6l2.8.5a2 2 0 0 1 1.7 2.7z" />
                        </svg>
                    </span>
                    <h2 id="application-contact-title" class="application-card__title">Contacto</h2>
                </div>
                <div class="application-card__body">
                    <dl class="application-fields">
                        <div class="application-field application-field--wide">
                            <dt>Correo electrónico</dt>
                            <dd>{{ $postulacion->email }}</dd>
                        </div>
                        <div class="application-field">
                            <dt>WhatsApp</dt>
                            <dd class="{{ $postulacion->whatsapp ? '' : 'is-muted' }}">{{ $postulacion->whatsapp ?: 'No registra' }}</dd>
                        </div>
                        <div class="application-field">
                            <dt>Celular principal</dt>
                            <dd>{{ $postulacion->celular_principal }}</dd>
                        </div>
                        <div class="application-field application-field--wide">
                            <dt>Celular adicional</dt>
                            <dd class="{{ $postulacion->celular_secundario ? '' : 'is-muted' }}">{{ $postulacion->celular_secundario ?: 'No registra' }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="application-card" aria-labelledby="application-profile-title">
                <div class="application-card__head">
                    <span class="application-card__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                        </svg>
                    </span>
                    <h2 id="application-profile-title" class="application-card__title">Formación y referencia</h2>
                </div>
                <div class="application-card__body">
                    <dl class="application-fields">
                        <div class="application-field application-field--wide">
                            <dt>Nivel de estudio</dt>
                            <dd>{{ $postulacion->nivel_estudio }}</dd>
                        </div>
                        <div class="application-field application-field--wide">
                            <dt>Nombre de referencia</dt>
                            <dd>{{ $postulacion->referencia_nombre }}</dd>
                        </div>
                        <div class="application-field">
                            <dt>Teléfono de referencia</dt>
                            <dd>{{ $postulacion->referencia_telefono }}</dd>
                        </div>
                        <div class="application-field">
                            <dt>Parentesco</dt>
                            <dd>{{ $postulacion->referencia_parentesco }}</dd>
                        </div>
                        <div class="application-field application-field--wide">
                            <dt>Familiares en Bucarelia</dt>
                            <dd>{{ strtoupper((string) $postulacion->familiares_empresa) }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="application-card" aria-labelledby="application-experience-title">
                <div class="application-card__head">
                    <span class="application-card__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="7" width="18" height="14" rx="2" />
                            <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                        </svg>
                    </span>
                    <h2 id="application-experience-title" class="application-card__title">Experiencia laboral</h2>
                </div>
                <div class="application-card__body">
                    <dl class="application-fields">
                        <div class="application-field application-field--wide">
                            <dt>Experiencia reportada</dt>
                            <dd class="is-multiline {{ $postulacion->experiencia_laboral ? '' : 'is-muted' }}">{{ $postulacion->experiencia_laboral ?: 'No detalló experiencia laboral.' }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="application-card" aria-labelledby="application-consent-title">
                <div class="application-card__head">
                    <span class="application-card__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </span>
                    <h2 id="application-consent-title" class="application-card__title">Requisitos y autorizaciones</h2>
                </div>
                <div class="application-card__body">
                    <div class="application-checks">
                        <span class="application-check {{ $postulacion->acepta_requisitos == 'si' ? '' : 'application-check--no' }}">
                            {{ $postulacion->acepta_requisitos == 'si' ? 'Cumple requisitos' : 'No cumple requisitos' }}
                        </span>
                        <span class="application-check {{ $postulacion->acepta_datos ? '' : 'application-check--no' }}">
                            {{ $postulacion->acepta_datos ? 'Acepta tratamiento de datos' : 'No acepta tratamiento de datos' }}
                        </span>
                    </div>
                </div>
            </section>
        </div>

        <div class="application-column">
            <section class="application-card" aria-labelledby="application-state-title">
                <div class="application-card__head">
                    <span class="application-card__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 8v4l3 2" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>
                    </span>
                    <h2 id="application-state-title" class="application-card__title">Gestión de la postulación</h2>
                </div>
                <div class="application-card__body">
                    <form method="POST" action="{{ route('post.estado', $postulacion->id) }}" class="application-state__body">
                        @csrf
                        <div class="application-state__field">
                            <label for="application-state">Estado actual: {{ $estadoNombre }}</label>
                            <select id="application-state" name="estado" class="application-state__select">
                                <option value="pendiente" {{ $postulacion->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                <option value="en_revision" {{ $postulacion->estado == 'en_revision' ? 'selected' : '' }}>En revisión</option>
                                <option value="en_proceso" {{ $postulacion->estado == 'en_proceso' ? 'selected' : '' }}>En proceso</option>
                                <option value="finalista" {{ $postulacion->estado == 'finalista' ? 'selected' : '' }}>Finalista</option>
                                <option value="aceptado" {{ $postulacion->estado == 'aceptado' ? 'selected' : '' }}>Aceptado</option>
                                <option value="rechazado" {{ $postulacion->estado == 'rechazado' ? 'selected' : '' }}>Descartado</option>
                                <option value="Vacante Cubierta" {{ $postulacion->estado == 'Vacante Cubierta' ? 'selected' : '' }}>Vacante cubierta</option>
                            </select>
                        </div>
                        <button class="application-state__submit" type="submit">Actualizar estado</button>
                    </form>
                </div>
            </section>

            <section class="application-card" aria-labelledby="application-cv-title">
                <div class="application-card__head">
                    <span class="application-card__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <path d="M14 2v6h6M8 13h8M8 17h8" />
                        </svg>
                    </span>
                    <h2 id="application-cv-title" class="application-card__title">Hoja de vida</h2>
                </div>
                <div class="application-card__body">
                    <div class="application-cv">
                        @if($postulacion->cv)
                            <iframe
                                src="{{ asset('storage/cv/'.$postulacion->cv) }}"
                                title="Hoja de vida de {{ $postulacion->nombre }}"
                                loading="lazy"
                            ></iframe>
                        @else
                            <div class="application-cv__empty">
                                <div>
                                    <svg aria-hidden="true" width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <path d="M14 2v6h6M9 13l6 6M15 13l-6 6" />
                                    </svg>
                                    <p>No se adjuntó una hoja de vida a esta postulación.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>
@endsection
