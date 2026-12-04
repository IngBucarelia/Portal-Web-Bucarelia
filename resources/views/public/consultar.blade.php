@extends('layouts.plantilla')

@section('meta_description', 'Consulta en línea el estado de tu postulación en Palmas Oleaginosas Bucarelia S.A.S.')

@section('titulo', 'Bucarelia - Consultar Postulación')

@section('ContainerGlobal')
<style>
    .conspage {
        background: #f4f8f5;
        color: #122917;
        min-block-size: calc(100dvh - 180px);
    }

    .conspage,
    .conspage * {
        box-sizing: border-box;
    }

    :where(.conspage) span,
    :where(.conspage) a {
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .conspage-hero {
        padding: clamp(6.4rem, 8.2vw, 7.4rem) clamp(1rem, 3vw, 2rem) clamp(3.3rem, 5vw, 4.3rem);
        background:
            radial-gradient(640px 260px at 14% 12%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(620px 300px at 88% 88%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 55%, #0c3915 100%);
        color: #ffffff;
    }

    .conspage-hero__inner {
        max-inline-size: 760px;
        margin-inline: auto;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem 1.5rem;
    }

    .conspage-hero__eyebrow {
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

    .conspage-hero__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
    }

    .conspage-hero__title {
        margin: 0;
        text-align: start;
        font-size: clamp(1.65rem, 1.25rem + 1.3vw, 2.3rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        color: #ffffff;
    }

    .conspage-hero__back {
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

    .conspage-hero__back:hover {
        background: rgba(255, 255, 255, 0.26);
        color: #ffffff !important;
    }

    .conspage-main {
        max-inline-size: 760px;
        margin-inline: auto;
        padding: 0 clamp(1rem, 3vw, 2rem) clamp(3rem, 5vw, 4.5rem);
        margin-block-start: -1.75rem;
        position: relative;
        z-index: 2;
    }

    .conspage-card {
        padding: 1.5rem;
        border-radius: 1.25rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.12);
        box-shadow: 0 18px 36px -22px rgba(8, 36, 14, 0.28);
    }

    .conspage-alert {
        padding: 0.85rem 1rem;
        border-radius: 0.85rem;
        background: #fef2f2;
        border: 1px solid rgba(220, 38, 38, 0.25);
        color: #991b1b;
        font-size: 0.88rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .conspage-label {
        display: block;
        margin: 0 0 0.28rem;
        font-size: 0.85rem;
        font-weight: 600;
        color: #1c3921;
    }

    .conspage-hint {
        display: block;
        font-size: 0.77rem;
        color: #5a725f;
        margin-bottom: 0.45rem;
    }

    .conspage .conspage-input {
        inline-size: 100%;
        width: 100%;
        height: auto;
        min-block-size: 46px;
        block-size: 46px;
        margin: 0 0 1rem;
        padding: 0.6rem 0.9rem;
        border-radius: 0.78rem;
        border: 1px solid rgba(16, 62, 24, 0.2);
        background: #f8fbf9;
        background-color: #f8fbf9;
        color: #112615;
        box-shadow: none;
        font: inherit;
        font-size: max(0.94rem, 1em);
    }

    .conspage .conspage-input:focus {
        background: #ffffff;
        background-color: #ffffff;
        border-color: #15803d;
        outline: 2px solid rgba(21, 128, 61, 0.22);
        outline-offset: 0;
    }

    .conspage-submit {
        inline-size: 100%;
        min-block-size: 46px;
        padding: 0.68rem 1.2rem;
        border-radius: 999px;
        border: 0;
        background: #147a2d;
        color: #ffffff;
        font-size: 0.92rem;
        font-weight: 700;
        cursor: pointer;
    }

    .conspage-submit:hover {
        background: #0f5f22;
    }
</style>

<main class="conspage">
    <section class="conspage-hero" aria-labelledby="conspage-heading">
        <div class="conspage-hero__inner">
            <div>
                <div class="conspage-hero__eyebrow">
                    <span class="conspage-hero__dot" aria-hidden="true"></span>
                    <span>Talento Humano</span>
                </div>
                <h1 id="conspage-heading" class="conspage-hero__title">Consultar estado de postulación</h1>
            </div>

            <a href="{{ route('vacantes.public') }}" class="conspage-hero__back">
                <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12" />
                    <polyline points="12 19 5 12 12 5" />
                </svg>
                <span>Ver vacantes</span>
            </a>
        </div>
    </section>

    <div class="conspage-main">
        <section class="conspage-card">
            @if(session('error'))
                <div class="conspage-alert" role="alert">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('postulacion.consulta') }}">
                @csrf
                <label for="conspage-doc" class="conspage-label">Número de documento</label>
                <span id="conspage-hint" class="conspage-hint">Ingresa la cédula con la que registraste tu postulación.</span>
                <input
                    id="conspage-doc"
                    type="text"
                    name="documento"
                    class="conspage-input"
                    inputmode="numeric"
                    maxlength="50"
                    aria-describedby="conspage-hint"
                    value="{{ old('documento') }}"
                    placeholder="Ej: 1098..."
                    required
                >
                <button type="submit" class="conspage-submit">Consultar estado</button>
            </form>
        </section>
    </div>
</main>
@endsection
