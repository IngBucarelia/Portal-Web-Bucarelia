@extends('layouts.plantilla')

@section('meta_description', 'Estado actual de tus postulaciones en Palmas Oleaginosas Bucarelia S.A.S.')

@section('titulo', 'Bucarelia - Resultado de Postulación')

@section('ContainerGlobal')
@php
    $estadoLabels = [
        'pendiente' => ['label' => 'Recibida', 'step' => 0, 'badge' => 'pending'],
        'en_revision' => ['label' => 'En revisión', 'step' => 1, 'badge' => 'revision'],
        'en_proceso' => ['label' => 'En proceso', 'step' => 2, 'badge' => 'proceso'],
        'finalista' => ['label' => 'Finalista', 'step' => 3, 'badge' => 'finalista'],
        'aceptado' => ['label' => 'Aceptado', 'step' => 4, 'badge' => 'aceptado'],
        'rechazado' => ['label' => 'No seleccionado', 'step' => 4, 'badge' => 'rechazado'],
    ];
    $postulante = $postulaciones->first();
@endphp

<style>
    .respage {
        background: #f4f8f5;
        color: #122917;
        min-block-size: calc(100dvh - 180px);
    }

    .respage,
    .respage * {
        box-sizing: border-box;
    }

    :where(.respage) span,
    :where(.respage) a {
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .respage-hero {
        padding: clamp(6.4rem, 8.2vw, 7.4rem) clamp(1rem, 3vw, 2rem) clamp(3.3rem, 5vw, 4.3rem);
        background:
            radial-gradient(640px 260px at 14% 12%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(620px 300px at 88% 88%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 55%, #0c3915 100%);
        color: #ffffff;
    }

    .respage-hero__inner {
        max-inline-size: 920px;
        margin-inline: auto;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem 1.5rem;
    }

    .respage-hero__eyebrow {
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

    .respage-hero__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
    }

    .respage-hero__title {
        margin: 0;
        text-align: start;
        font-size: clamp(1.65rem, 1.25rem + 1.3vw, 2.3rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        color: #ffffff;
    }

    .respage-hero__sub {
        margin: 0.45rem 0 0;
        color: rgba(226, 248, 231, 0.88);
        font-size: 0.94rem;
    }

    .respage-hero__back {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        min-block-size: 42px;
        padding: 0.5rem 1.1rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.32);
        color: #ffffff !important;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .respage-hero__back:hover {
        background: rgba(255, 255, 255, 0.26);
        color: #ffffff !important;
    }

    .respage-main {
        max-inline-size: 920px;
        margin-inline: auto;
        padding: 0 clamp(1rem, 3vw, 2rem) clamp(3rem, 5vw, 4.5rem);
        margin-block-start: -1.75rem;
        position: relative;
        z-index: 2;
    }

    .respage-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .respage-card {
        padding: 1.25rem;
        border-radius: 1.15rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.12);
        box-shadow: 0 16px 32px -22px rgba(8, 36, 14, 0.28);
    }

    .respage-card__top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        margin-bottom: 1rem;
    }

    .respage-card__title {
        margin: 0;
        font-size: 1.06rem;
        font-weight: 700;
        color: #0e2a14;
    }

    .respage-card__meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .respage-date {
        font-size: 0.8rem;
        font-weight: 600;
        color: #56705b;
    }

    .respage-badge {
        display: inline-flex;
        padding: 0.24rem 0.7rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
    }

    .respage-badge--pending { background: #f1f5f9; color: #475569; }
    .respage-badge--revision { background: #fef9c3; color: #854d0e; }
    .respage-badge--proceso { background: #dbeafe; color: #1e40af; }
    .respage-badge--finalista { background: #ede9fe; color: #5b21b6; }
    .respage-badge--aceptado { background: #dcfce7; color: #14532d; }
    .respage-badge--rechazado { background: #fee2e2; color: #991b1b; }

    .respage-steps {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.55rem;
    }

    @media (max-width: 640px) {
        .respage-steps {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .respage-step {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.55rem 0.7rem;
        border-radius: 0.75rem;
        background: #f4f7f5;
        border: 1px solid rgba(16, 62, 24, 0.08);
        color: #637968;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .respage-step__dot {
        inline-size: 8px;
        block-size: 8px;
        border-radius: 50%;
        background: #cbd5e1;
        flex-shrink: 0;
    }

    .respage-step--done {
        background: #eaf7ee;
        border-color: rgba(20, 122, 45, 0.22);
        color: #0e5a20;
    }

    .respage-step--done .respage-step__dot {
        background: #16a34a;
    }

    .respage-step--rejected {
        background: #fef2f2;
        border-color: rgba(220, 38, 38, 0.25);
        color: #991b1b;
    }

    .respage-step--rejected .respage-step__dot {
        background: #dc2626;
    }
</style>

<main class="respage">
    <section class="respage-hero" aria-labelledby="respage-heading">
        <div class="respage-hero__inner">
            <div>
                <div class="respage-hero__eyebrow">
                    <span class="respage-hero__dot" aria-hidden="true"></span>
                    <span>Seguimiento</span>
                </div>
                <h1 id="respage-heading" class="respage-hero__title">Estado de tus postulaciones</h1>
                @if($postulante)
                    <p class="respage-hero__sub">{{ $postulante->nombre }} · Documento {{ $postulante->documento }}</p>
                @endif
            </div>

            <a href="{{ route('vacantes.public') }}" class="respage-hero__back">
                <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12" />
                    <polyline points="12 19 5 12 12 5" />
                </svg>
                <span>Volver a vacantes</span>
            </a>
        </div>
    </section>

    <div class="respage-main">
        <section class="respage-list" aria-label="Postulaciones encontradas">
            @foreach($postulaciones as $p)
                @php
                    $estadoKey = (string) ($p->estado ?: 'pendiente');
                    $info = $estadoLabels[$estadoKey] ?? [
                        'label' => ucfirst(str_replace('_', ' ', $estadoKey)),
                        'step' => 0,
                        'badge' => 'pending',
                    ];
                    $stepNum = $info['step'];
                @endphp

                <article class="respage-card">
                    <div class="respage-card__top">
                        <h2 class="respage-card__title">{{ $p->vacante->titulo ?? 'Vacante registrada' }}</h2>
                        <div class="respage-card__meta">
                            <span class="respage-date">{{ $p->created_at ? $p->created_at->format('d/m/Y') : '—' }}</span>
                            <span class="respage-badge respage-badge--{{ $info['badge'] }}">{{ $info['label'] }}</span>
                        </div>
                    </div>

                    <div class="respage-steps">
                        <div class="respage-step {{ $stepNum >= 1 ? 'respage-step--done' : '' }}">
                            <span class="respage-step__dot" aria-hidden="true"></span>
                            <span>En revisión</span>
                        </div>
                        <div class="respage-step {{ $stepNum >= 2 ? 'respage-step--done' : '' }}">
                            <span class="respage-step__dot" aria-hidden="true"></span>
                            <span>En proceso</span>
                        </div>
                        <div class="respage-step {{ $stepNum >= 3 ? 'respage-step--done' : '' }}">
                            <span class="respage-step__dot" aria-hidden="true"></span>
                            <span>Finalista</span>
                        </div>
                        @if($estadoKey === 'rechazado')
                            <div class="respage-step respage-step--rejected">
                                <span class="respage-step__dot" aria-hidden="true"></span>
                                <span>No seleccionado</span>
                            </div>
                        @else
                            <div class="respage-step {{ $stepNum >= 4 ? 'respage-step--done' : '' }}">
                                <span class="respage-step__dot" aria-hidden="true"></span>
                                <span>Aceptado</span>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    </div>
</main>
@endsection
