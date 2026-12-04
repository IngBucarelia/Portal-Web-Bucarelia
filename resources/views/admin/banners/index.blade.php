@extends('layouts.admin')

@section('meta_description', 'Administración de los banners de las secciones públicas.')
@section('titulo', 'Banners por sección')

@section('ContainerGlobal')
<style>
    .banners-page {
        max-width: 1380px;
        margin: 0 auto;
        display: grid;
        gap: 1.25rem;
    }

    .banners-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.4rem 1.6rem;
        border-radius: 1.25rem;
        background: linear-gradient(135deg, #0f3a18 0%, #1c6830 58%, #123d1b 100%);
        color: #fff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, 0.55);
    }

    .banners-head h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.4rem, 1.1rem + 1vw, 1.9rem);
        font-weight: 750;
        letter-spacing: -0.025em;
    }

    .banners-head p {
        margin: .35rem 0 0;
        color: rgba(235, 248, 237, .88);
        font-size: .95rem;
    }

    .banners-count {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .55rem .85rem;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 999px;
        background: rgba(255,255,255,.12);
        color: #fff;
        font-size: .85rem;
        font-weight: 650;
        white-space: nowrap;
    }

    .banners-alert {
        padding: .85rem 1rem;
        border: 1px solid #b8dfc0;
        border-radius: .85rem;
        background: #effaf1;
        color: #174e24;
        font-weight: 600;
    }

    .banners-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 390px), 1fr));
        gap: 1rem;
    }

    .banner-card {
        overflow: hidden;
        border: 1px solid rgba(21, 72, 32, .12);
        border-radius: 1.15rem;
        background: #fff;
        box-shadow: 0 14px 32px -23px rgba(8, 36, 14, .32);
    }

    .banner-preview {
        position: relative;
        display: grid;
        place-items: center;
        aspect-ratio: 16 / 7;
        overflow: hidden;
        background: linear-gradient(135deg, #edf5ee, #dceadd);
    }

    .banner-preview img,
    .banner-preview video {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .banner-missing {
        padding: 1rem;
        color: #774b00;
        font-size: .9rem;
        font-weight: 650;
        text-align: center;
    }

    .banner-card__body {
        display: grid;
        gap: .8rem;
        padding: 1.1rem;
    }

    .banner-card__top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: .8rem;
    }

    .banner-card h2 {
        margin: 0;
        color: #153d1d;
        font-size: 1.05rem;
        font-weight: 750;
    }

    .banner-card p {
        margin: .35rem 0 0;
        color: #526457;
        font-size: .9rem;
        line-height: 1.45;
    }

    .banner-type {
        flex: 0 0 auto;
        padding: .32rem .6rem;
        border-radius: 999px;
        background: #edf6ef;
        color: #286437;
        font-size: .72rem;
        font-weight: 750;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .banner-shared {
        padding: .65rem .75rem;
        border-left: 3px solid #6fa979;
        border-radius: .35rem;
        background: #f3f8f4;
        color: #355a3b;
        font-size: .82rem;
    }

    .banner-form {
        display: grid;
        gap: .65rem;
        padding-top: .15rem;
    }

    .banner-form label {
        color: #263d2b;
        font-size: .86rem;
        font-weight: 700;
    }

    .banner-form input[type="file"] {
        width: 100%;
        min-height: 44px;
        padding: .45rem;
        border: 1px solid #d5e0d7;
        border-radius: .7rem;
        background: #fbfdfb;
        color: #27382b;
        font-size: .85rem;
    }

    .banner-form input[type="file"]:focus-visible {
        outline: 3px solid rgba(58, 132, 72, .22);
        border-color: #428250;
    }

    .banner-help {
        margin: 0 !important;
        color: #647469 !important;
        font-size: .78rem !important;
    }

    .banner-error {
        margin: 0 !important;
        color: #a12a26 !important;
        font-size: .82rem !important;
        font-weight: 650;
    }

    .banner-submit {
        justify-self: start;
        min-height: 42px;
        padding: .55rem 1rem;
        border: 0;
        border-radius: .7rem;
        background: #1d6530;
        color: #fff;
        font: inherit;
        font-size: .88rem;
        font-weight: 700;
        cursor: pointer;
        transition: background-color .15s ease, transform .15s ease;
    }

    .banner-submit:hover {
        transform: translateY(-1px);
        background: #164c25;
    }

    .banner-submit:focus-visible {
        outline: 3px solid rgba(58, 132, 72, .3);
        outline-offset: 2px;
    }

    @media (max-width: 560px) {
        .banners-head {
            padding: 1.1rem;
        }

        .banner-card__body {
            padding: .9rem;
        }

        .banner-card__top {
            flex-direction: column;
        }

        .banner-submit {
            width: 100%;
        }
    }
</style>

<main class="banners-page">
    <header class="banners-head">
        <div>
            <h1>Banners por sección</h1>
            <p>Previsualiza y reemplaza los recursos de portada del sitio público.</p>
        </div>
        <span class="banners-count">{{ $banners->count() }} recursos administrables</span>
    </header>

    @if (session('alerta'))
        <div class="banners-alert" role="status">{{ session('alerta') }}</div>
    @endif

    <section class="banners-grid" aria-label="Banners administrables">
        @foreach ($banners as $banner)
            @php($fieldName = 'archivo_' . $banner['key'])
            <article class="banner-card">
                <div class="banner-preview">
                    @if ($banner['exists'])
                        @if ($banner['type'] === 'video')
                            <video
                                controls
                                muted
                                playsinline
                                preload="metadata"
                                data-banner-preview="{{ $banner['key'] }}"
                                src="{{ $banner['url'] }}"
                                aria-label="Vista previa del video de {{ $banner['title'] }}"
                            ></video>
                        @else
                            <img
                                src="{{ $banner['url'] }}"
                                alt="Vista previa del banner de {{ $banner['title'] }}"
                                loading="lazy"
                                data-banner-preview="{{ $banner['key'] }}"
                            >
                        @endif
                    @else
                        <div class="banner-missing">No se encontró el archivo de portada configurado.</div>
                    @endif
                </div>

                <div class="banner-card__body">
                    <div class="banner-card__top">
                        <div>
                            <h2>{{ $banner['title'] }}</h2>
                            <p>{{ $banner['description'] }}</p>
                        </div>
                        <span class="banner-type">{{ $banner['type'] === 'video' ? 'Video MP4' : 'Imagen' }}</span>
                    </div>

                    @if (!empty($banner['shared']))
                        <div class="banner-shared">
                            Este archivo se muestra tanto en el formulario como en la consulta de PQRS.
                        </div>
                    @endif

                    <form
                        class="banner-form"
                        method="POST"
                        action="{{ route('banners.update', $banner['key']) }}"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @method('PUT')
                        <label for="{{ $fieldName }}">Seleccionar nuevo {{ $banner['type'] === 'video' ? 'video' : 'banner' }}</label>
                        <input
                            id="{{ $fieldName }}"
                            name="{{ $fieldName }}"
                            type="file"
                            accept="{{ $banner['type'] === 'video' ? 'video/mp4' : 'image/jpeg,image/png,.jpg,.jpeg,.png' }}"
                            required
                            data-banner-input
                            data-banner-key="{{ $banner['key'] }}"
                        >

                        @if ($errors->has($fieldName))
                            <p class="banner-error" role="alert">{{ $errors->first($fieldName) }}</p>
                        @endif

                        <p class="banner-help">
                            {{ $banner['type'] === 'video' ? 'Formato MP4, máximo 100 MB.' : 'Formato JPG/JPEG/PNG, máximo 20 MB.' }}
                        </p>
                        <button class="banner-submit" type="submit">Guardar cambio</button>
                    </form>
                </div>
            </article>
        @endforeach
    </section>
</main>

<script>
    (() => {
        const activePreviewUrls = new WeakMap();

        document.querySelectorAll('[data-banner-input]').forEach((input) => {
            input.addEventListener('change', () => {
                const file = input.files && input.files[0];
                const preview = document.querySelector(
                    `[data-banner-preview="${input.dataset.bannerKey}"]`
                );

                if (!file || !preview) {
                    return;
                }

                const previousUrl = activePreviewUrls.get(preview);
                if (previousUrl) {
                    URL.revokeObjectURL(previousUrl);
                }

                const previewUrl = URL.createObjectURL(file);
                activePreviewUrls.set(preview, previewUrl);
                preview.src = previewUrl;

                if (preview instanceof HTMLVideoElement) {
                    preview.load();
                }
            });
        });
    })();
</script>
@endsection
