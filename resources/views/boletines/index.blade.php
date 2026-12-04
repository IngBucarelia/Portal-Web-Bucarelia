@extends('layouts.admin')

@section('titulo', 'Boletines')

@section('ContainerGlobal')
@php
    $meses = [
        1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
        5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
        9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
    ];
@endphp

<style>
    .bulletin-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }

    .bulletin-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.3rem 1.5rem;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 1.25rem;
        background:
            radial-gradient(440px 170px at 88% 0%, rgba(134, 239, 172, .17), transparent 70%),
            linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #fff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, .55);
    }

    .bulletin-head__content {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .bulletin-head__icon,
    .bulletin-card__icon {
        display: grid;
        place-items: center;
        border-radius: 14px;
    }

    .bulletin-head__icon {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        border: 1px solid rgba(255, 255, 255, .2);
        background: rgba(255, 255, 255, .12);
        color: #dcfce7;
    }

    .bulletin-head__title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.25rem, 1.05rem + .75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .bulletin-head__subtitle {
        margin: .25rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .88rem;
    }

    .bulletin-btn {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .55rem 1rem;
        border: 1px solid transparent;
        border-radius: .78rem;
        font: inherit;
        font-size: .86rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 140ms ease, transform 140ms ease;
    }

    .bulletin-btn:hover {
        transform: translateY(-1px);
    }

    .bulletin-btn--new {
        border-color: rgba(255, 255, 255, .28);
        background: rgba(255, 255, 255, .15);
        color: #fff;
    }

    .bulletin-btn--new:hover {
        background: rgba(255, 255, 255, .25);
        color: #fff;
    }

    .bulletin-btn--cancel {
        border-color: rgba(100, 116, 139, .2);
        background: #f1f5f9;
        color: #475569;
    }

    .bulletin-btn--cancel:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .bulletin-btn--save {
        background: #147a2d;
        color: #fff;
    }

    .bulletin-btn--save:hover {
        background: #0f5f22;
        color: #fff;
    }

    .bulletin-btn:focus-visible,
    .bulletin-dialog :is(button, input, textarea, select):focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .bulletin-alert {
        margin: 0;
        border-radius: .85rem;
    }

    .bulletin-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 380px), 1fr));
        gap: 1rem;
    }

    .bulletin-card {
        display: flex;
        min-width: 0;
        flex-direction: column;
        gap: .9rem;
        padding: 1.15rem;
        border: 1px solid rgba(16, 62, 24, .11);
        border-radius: 1.1rem;
        background: #fff;
        box-shadow: 0 12px 28px -22px rgba(8, 36, 14, .3);
        transition: transform 150ms ease, box-shadow 150ms ease, border-color 150ms ease;
    }

    .bulletin-card:hover {
        transform: translateY(-2px);
        border-color: rgba(20, 122, 45, .25);
        box-shadow: 0 18px 32px -22px rgba(8, 36, 14, .35);
    }

    .bulletin-card__header {
        display: flex;
        align-items: flex-start;
        gap: .8rem;
    }

    .bulletin-card__icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        background: #eef7f0;
        color: #17632a;
    }

    .bulletin-card__meta {
        min-width: 0;
    }

    .bulletin-card__period {
        display: inline-flex;
        margin-bottom: .28rem;
        padding: .2rem .55rem;
        border-radius: 999px;
        background: #f1f6f2;
        color: #43604a;
        font-size: .72rem;
        font-weight: 700;
    }

    .bulletin-card__title {
        margin: 0;
        color: #173a1f;
        font-size: 1.03rem;
        font-weight: 700;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .bulletin-card__description {
        margin: 0;
        color: #53665a;
        font-size: .86rem;
        line-height: 1.55;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .bulletin-card__actions {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        margin-top: auto;
        padding-top: .8rem;
        border-top: 1px solid rgba(16, 62, 24, .08);
    }

    .bulletin-action {
        display: inline-flex;
        min-height: 36px;
        align-items: center;
        justify-content: center;
        gap: .35rem;
        padding: .4rem .65rem;
        border: 1px solid #dce7de;
        border-radius: .65rem;
        background: #fff;
        color: #31503a;
        font: inherit;
        font-size: .77rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .bulletin-action:hover {
        border-color: #b7d0bc;
        background: #f4f8f4;
        color: #174b24;
    }

    .bulletin-action--download {
        border-color: #147a2d;
        background: #147a2d;
        color: #fff;
    }

    .bulletin-action--download:hover {
        border-color: #0f5f22;
        background: #0f5f22;
        color: #fff;
    }

    .bulletin-action--delete {
        border-color: #f1d0d0;
        color: #a53d3d;
    }

    .bulletin-action--delete:hover {
        border-color: #e5b4b4;
        background: #fff5f5;
        color: #8f2727;
    }

    .bulletin-empty {
        padding: 2.5rem 1.25rem;
        border: 1px dashed rgba(16, 62, 24, .2);
        border-radius: 1.1rem;
        background: rgba(255, 255, 255, .92);
        text-align: center;
        color: #53665a;
    }

    .bulletin-empty__title {
        margin: 0 0 .35rem;
        color: #173a1f;
        font-size: 1.05rem;
        font-weight: 700;
    }

    .bulletin-empty__text {
        margin: 0;
        font-size: .86rem;
    }

    .bulletin-dialog {
        width: min(620px, calc(100vw - 2rem));
        max-height: min(90vh, 760px);
        margin: auto;
        padding: 0;
        overflow: auto;
        border: 1px solid #dce5dd;
        border-radius: 1.15rem;
        background: #fff;
        color: #1d2b20;
        box-shadow: 0 24px 70px rgba(11, 34, 17, .24);
    }

    .bulletin-dialog::backdrop {
        background: rgba(12, 27, 16, .58);
        backdrop-filter: blur(3px);
    }

    .bulletin-dialog__header,
    .bulletin-dialog__footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.1rem 1.3rem;
    }

    .bulletin-dialog__header {
        border-bottom: 1px solid #e8eee9;
    }

    .bulletin-dialog__eyebrow {
        margin: 0 0 .2rem;
        color: #59715e;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .bulletin-dialog__title {
        margin: 0;
        color: #173a1f;
        font-size: 1.18rem;
        font-weight: 700;
    }

    .bulletin-dialog__close {
        display: inline-grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border: 0;
        border-radius: 10px;
        background: #f1f5f2;
        color: #425b48;
        cursor: pointer;
    }

    .bulletin-dialog__body {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        padding: 1.2rem 1.3rem;
    }

    .bulletin-dialog__field--full {
        grid-column: 1 / -1;
    }

    .bulletin-dialog__field label {
        display: block;
        margin-bottom: .4rem;
        color: #334b38;
        font-size: .84rem;
        font-weight: 700;
    }

    .bulletin-dialog__field input,
    .bulletin-dialog__field textarea,
    .bulletin-dialog__field select {
        width: 100%;
        min-height: 42px;
        padding: .58rem .7rem;
        border: 1px solid #cdd9cf;
        border-radius: .7rem;
        background: #fff;
        color: #1d2b20;
        font: inherit;
        font-size: .88rem;
    }

    .bulletin-dialog__field textarea {
        min-height: 92px;
        resize: vertical;
    }

    .bulletin-dialog__hint {
        margin: .35rem 0 0;
        color: #68786d;
        font-size: .76rem;
    }

    .bulletin-dialog__footer {
        justify-content: flex-end;
        border-top: 1px solid #e8eee9;
    }

    @media (max-width: 700px) {
        .bulletin-head {
            align-items: flex-start;
            padding: 1.05rem;
        }

        .bulletin-head__content {
            align-items: flex-start;
        }

        .bulletin-head__icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .bulletin-btn--new {
            width: 100%;
        }

        .bulletin-dialog__header,
        .bulletin-dialog__body,
        .bulletin-dialog__footer {
            padding-right: 1rem;
            padding-left: 1rem;
        }
    }

    @media (max-width: 480px) {
        .bulletin-dialog__body {
            grid-template-columns: 1fr;
        }

        .bulletin-dialog__field--full {
            grid-column: auto;
        }

        .bulletin-card__actions > * {
            flex: 1 1 auto;
        }
    }
</style>

<main class="bulletin-page">
    <header class="bulletin-head">
        <div class="bulletin-head__content">
            <span class="bulletin-head__icon" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="8" y1="13" x2="16" y2="13" />
                    <line x1="8" y1="17" x2="16" y2="17" />
                </svg>
            </span>
            <div>
                <h1 class="bulletin-head__title">Boletines mensuales</h1>
                <p class="bulletin-head__subtitle">Consulta, descarga y administra las novedades de Bucarelia.</p>
            </div>
        </div>

        @if(auth()->user()->tienePermiso('eventos.manage'))
            <button type="button" class="bulletin-btn bulletin-btn--new" id="abrir-modal-boletin">
                <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Nuevo boletín
            </button>
        @endif
    </header>

    @if(session('success'))
        <div class="alert alert-success bulletin-alert" role="status">{{ session('success') }}</div>
    @endif

    @if($boletines->isNotEmpty())
        <section class="bulletin-grid" aria-label="Boletines mensuales">
            @foreach($boletines as $boletin)
                @php
                    $mesNombre = $meses[(int) $boletin->mes] ?? 'Mes ' . $boletin->mes;
                @endphp
                <article class="bulletin-card">
                    <header class="bulletin-card__header">
                        <span class="bulletin-card__icon" aria-hidden="true">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                <polyline points="14 2 14 8 20 8" />
                                <line x1="8" y1="13" x2="16" y2="13" />
                                <line x1="8" y1="17" x2="16" y2="17" />
                            </svg>
                        </span>
                        <div class="bulletin-card__meta">
                            <span class="bulletin-card__period">{{ $mesNombre }} · {{ $boletin->anio }}</span>
                            <h2 class="bulletin-card__title">{{ $boletin->titulo }}</h2>
                        </div>
                    </header>

                    <p class="bulletin-card__description">
                        {{ filled($boletin->descripcion) ? $boletin->descripcion : 'Sin descripción disponible.' }}
                    </p>

                    <div class="bulletin-card__actions">
                        <a href="{{ route('boletines.descargar', $boletin) }}" class="bulletin-action bulletin-action--download">
                            <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                            Descargar PDF
                        </a>
                        <a href="{{ asset('storage/' . $boletin->archivo_pdf) }}" target="_blank" rel="noopener" class="bulletin-action">
                            Ver PDF
                        </a>

                        @if(auth()->user()->tienePermiso('eventos.manage'))
                            <a href="{{ route('boletines.edit', $boletin) }}" class="bulletin-action">Editar</a>
                            <form action="{{ route('boletines.destroy', $boletin) }}" method="POST" onsubmit="return confirm('¿Eliminar este boletín?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bulletin-action bulletin-action--delete">Eliminar</button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    @else
        <div class="bulletin-empty">
            <h2 class="bulletin-empty__title">Aún no hay boletines</h2>
            <p class="bulletin-empty__text">Los boletines disponibles aparecerán aquí.</p>
        </div>
    @endif
</main>

@if(auth()->user()->tienePermiso('eventos.manage'))
    <dialog id="modal-boletin" class="bulletin-dialog" aria-labelledby="modal-boletin-title">
        <form action="{{ route('boletines.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="bulletin-dialog__header">
                <div>
                    <p class="bulletin-dialog__eyebrow">Archivo de publicaciones</p>
                    <h2 class="bulletin-dialog__title" id="modal-boletin-title">Nuevo boletín</h2>
                </div>
                <button type="button" class="bulletin-dialog__close" data-close-bulletin-modal aria-label="Cerrar ventana">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>

            <div class="bulletin-dialog__body">
                @if($errors->any())
                    <div class="alert alert-danger bulletin-alert bulletin-dialog__field--full" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bulletin-dialog__field bulletin-dialog__field--full">
                    <label for="boletin-titulo">Título</label>
                    <input id="boletin-titulo" type="text" name="titulo" value="{{ old('titulo') }}" required>
                </div>

                <div class="bulletin-dialog__field bulletin-dialog__field--full">
                    <label for="boletin-descripcion">Descripción (opcional)</label>
                    <textarea id="boletin-descripcion" name="descripcion">{{ old('descripcion') }}</textarea>
                </div>

                <div class="bulletin-dialog__field">
                    <label for="boletin-mes">Mes</label>
                    <select id="boletin-mes" name="mes" required>
                        <option value="">Selecciona un mes</option>
                        @foreach($meses as $numeroMes => $nombreMes)
                            <option value="{{ $numeroMes }}" @selected((string) old('mes', now()->month) === (string) $numeroMes)>{{ $nombreMes }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="bulletin-dialog__field">
                    <label for="boletin-anio">Año</label>
                    <input id="boletin-anio" type="number" name="anio" value="{{ old('anio', now()->year) }}" required>
                </div>

                <div class="bulletin-dialog__field bulletin-dialog__field--full">
                    <label for="boletin-pdf">Archivo del boletín (PDF)</label>
                    <input id="boletin-pdf" type="file" name="archivo_pdf" accept="application/pdf,.pdf" required>
                    <p class="bulletin-dialog__hint">Solo archivos PDF, máximo 5 MB.</p>
                </div>
            </div>

            <div class="bulletin-dialog__footer">
                <button type="button" class="bulletin-btn bulletin-btn--cancel" data-close-bulletin-modal>Cancelar</button>
                <button type="submit" class="bulletin-btn bulletin-btn--save">Guardar boletín</button>
            </div>
        </form>
    </dialog>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dialog = document.getElementById('modal-boletin');
    const openButton = document.getElementById('abrir-modal-boletin');

    openButton?.addEventListener('click', function () {
        dialog.showModal();
    });

    document.querySelectorAll('[data-close-bulletin-modal]').forEach(function (button) {
        button.addEventListener('click', function () {
            dialog.close();
        });
    });

    dialog?.addEventListener('click', function (event) {
        if (event.target === dialog) dialog.close();
    });

    @if($errors->any())
        dialog?.showModal();
    @endif
});
</script>
@endsection
