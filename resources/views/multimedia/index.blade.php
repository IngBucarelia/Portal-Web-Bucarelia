@extends('layouts.admin')

@section('titulo', 'Recursos multimedia')

@section('ContainerGlobal')
<style>
    .media-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .media-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.3rem 1.5rem;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 1.25rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #fff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, .55);
    }

    .media-head__content {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .media-head__icon {
        display: grid;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 14px;
        background: rgba(255, 255, 255, .12);
        color: #e4f6e8;
    }

    .media-head__title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.25rem, 1.05rem + .75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .media-head__subtitle {
        margin: .25rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .88rem;
    }

    .media-btn {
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

    .media-btn:hover {
        transform: translateY(-1px);
    }

    .media-btn--create {
        border-color: rgba(255, 255, 255, .28);
        background: rgba(255, 255, 255, .15);
        color: #fff;
    }

    .media-btn--create:hover {
        background: rgba(255, 255, 255, .25);
        color: #fff;
    }

    .media-btn--download {
        min-height: 36px;
        padding: .4rem .72rem;
        border-color: rgba(20, 122, 45, .2);
        background: #eaf5ed;
        color: #0e6624;
        white-space: nowrap;
    }

    .media-btn--download:hover {
        background: #147a2d;
        color: #fff;
    }

    .media-btn--cancel {
        border-color: rgba(100, 116, 139, .2);
        background: #f1f5f9;
        color: #475569;
    }

    .media-btn--cancel:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .media-btn--submit {
        background: #147a2d;
        color: #fff;
    }

    .media-btn--submit:hover {
        background: #0f5f22;
        color: #fff;
    }

    .media-btn:focus-visible,
    .media-search__input:focus-visible,
    .media-dialog :is(button, input, textarea):focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .media-alert {
        margin: 0;
        border-radius: .85rem;
    }

    .media-panel {
        overflow: clip;
        border: 1px solid rgba(16, 62, 24, .11);
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, .97);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, .24);
    }

    .media-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .8rem;
        padding: 1rem 1.15rem;
        border-bottom: 1px solid rgba(16, 62, 24, .08);
        background: rgba(244, 249, 245, .65);
    }

    .media-search {
        position: relative;
        display: flex;
        flex: 1 1 280px;
        max-width: 460px;
        align-items: center;
    }

    .media-search__icon {
        position: absolute;
        left: .85rem;
        color: #55705a;
        pointer-events: none;
    }

    .media-search__input {
        width: 100%;
        min-height: 42px;
        padding: .48rem .9rem .48rem 2.45rem;
        border: 1px solid rgba(16, 62, 24, .18);
        border-radius: .78rem;
        background: #fff;
        color: #112615;
        font: inherit;
        font-size: .9rem;
    }

    .media-search__input:focus-visible {
        border-color: #15803d;
    }

    .media-count {
        margin-left: auto;
        color: #4f6754;
        font-size: .82rem;
        font-weight: 600;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .media-table-wrap {
        overflow: auto;
        max-width: 100%;
    }

    .media-table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .media-table thead th {
        position: sticky;
        top: 0;
        z-index: 1;
        padding: .8rem 1rem;
        border-bottom: 1px solid rgba(16, 62, 24, .12);
        background: #f2f7f3;
        color: #2f4b35;
        font-size: .73rem;
        font-weight: 700;
        letter-spacing: .05em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .media-table tbody tr {
        transition: background-color 140ms ease;
    }

    .media-table tbody tr:hover {
        background: rgba(236, 248, 239, .55);
    }

    .media-table tbody td {
        padding: .82rem 1rem;
        border-bottom: 1px solid rgba(16, 62, 24, .07);
        color: #18301d;
        font-size: .88rem;
        vertical-align: middle;
    }

    .media-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .media-item {
        display: flex;
        min-width: 240px;
        align-items: center;
        gap: .8rem;
    }

    .media-item__icon {
        display: grid;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        place-items: center;
        border: 1px solid rgba(20, 122, 45, .16);
        border-radius: .8rem;
        background: #edf6ef;
        color: #28723a;
    }

    .media-item__title {
        overflow: hidden;
        color: #173a1f;
        font-weight: 700;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .media-item__description {
        display: -webkit-box;
        margin: .16rem 0 0;
        overflow: hidden;
        color: #68786d;
        font-size: .78rem;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 1;
    }

    .media-type {
        display: inline-flex;
        align-items: center;
        padding: .32rem .62rem;
        border: 1px solid #d5e4d8;
        border-radius: 999px;
        background: #f2f8f3;
        color: #315a39;
        font-size: .74rem;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .media-download-count {
        color: #425b48;
        font-variant-numeric: tabular-nums;
    }

    .media-empty {
        padding: 3rem 1rem !important;
        color: #627268 !important;
        text-align: center;
    }

    .media-empty__title {
        display: block;
        margin-bottom: .3rem;
        color: #25432c;
        font-weight: 700;
    }

    .media-dialog {
        width: min(580px, calc(100vw - 2rem));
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

    .media-dialog::backdrop {
        background: rgba(12, 27, 16, .58);
        backdrop-filter: blur(3px);
    }

    .media-dialog__header,
    .media-dialog__footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.15rem 1.35rem;
    }

    .media-dialog__header {
        border-bottom: 1px solid #e8eee9;
    }

    .media-dialog__eyebrow {
        margin: 0 0 .2rem;
        color: #59715e;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .media-dialog__title {
        margin: 0;
        color: #173a1f;
        font-size: 1.2rem;
        font-weight: 700;
    }

    .media-dialog__close {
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

    .media-dialog__body {
        display: grid;
        gap: 1rem;
        padding: 1.25rem 1.35rem;
    }

    .media-dialog__hint {
        margin: 0;
        color: #627268;
        font-size: .86rem;
        line-height: 1.5;
    }

    .media-dialog__field label {
        display: block;
        margin-bottom: .4rem;
        color: #334b38;
        font-size: .86rem;
        font-weight: 700;
    }

    .media-dialog__field input,
    .media-dialog__field textarea {
        width: 100%;
        border: 1px solid #cdd9cf;
        border-radius: .72rem;
        background: #fff;
        color: #1d2b20;
        font: inherit;
        font-size: .9rem;
    }

    .media-dialog__field input[type="file"] {
        padding: .55rem;
    }

    .media-dialog__field input[type="text"],
    .media-dialog__field textarea {
        padding: .65rem .75rem;
    }

    .media-dialog__field textarea {
        min-height: 96px;
        resize: vertical;
    }

    .media-dialog__footer {
        justify-content: flex-end;
        border-top: 1px solid #e8eee9;
    }

    @media (max-width: 700px) {
        .media-page {
            gap: 1rem;
        }

        .media-head {
            align-items: flex-start;
            padding: 1.05rem;
        }

        .media-head__content {
            align-items: flex-start;
        }

        .media-head__icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .media-btn--create {
            width: 100%;
        }

        .media-toolbar {
            align-items: stretch;
        }

        .media-search {
            max-width: none;
        }

        .media-count {
            width: 100%;
            margin-left: 0;
        }

        .media-table {
            min-width: 720px;
        }

        .media-dialog__header,
        .media-dialog__body,
        .media-dialog__footer {
            padding-right: 1rem;
            padding-left: 1rem;
        }
    }
</style>

<main class="media-page">
    <header class="media-head">
        <div class="media-head__content">
            <span class="media-head__icon" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <circle cx="8.5" cy="8.5" r="1.5" />
                    <polyline points="21 15 16 10 5 21" />
                </svg>
            </span>
            <div>
                <h1 class="media-head__title">Recursos multimedia</h1>
                <p class="media-head__subtitle">Consulta, busca y descarga los archivos de la biblioteca.</p>
            </div>
        </div>

        @if(auth()->user()->tienePermiso('multimedia.manage'))
            <button type="button" class="media-btn media-btn--create" id="abrirModalSubir">
                <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Subir recurso
            </button>
        @endif
    </header>

    @if(session('success'))
        <div class="alert alert-success media-alert" role="status">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger media-alert" role="alert">{{ session('error') }}</div>
    @endif

    <section class="media-panel" aria-label="Biblioteca multimedia">
        <div class="media-toolbar">
            <label class="media-search">
                <span class="visually-hidden">Buscar recursos multimedia</span>
                <svg class="media-search__icon" aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <circle cx="11" cy="11" r="7" />
                    <line x1="20" y1="20" x2="16" y2="16" />
                </svg>
                <input id="media-search" class="media-search__input" type="search" placeholder="Buscar por título, tipo o descripción" autocomplete="off">
            </label>
            <span id="media-count" class="media-count" aria-live="polite">
                {{ $multimedia->count() }} {{ $multimedia->count() === 1 ? 'recurso' : 'recursos' }}
            </span>
        </div>

        <div class="media-table-wrap">
            <table class="media-table">
                <caption class="visually-hidden">Recursos multimedia disponibles para descarga</caption>
                <thead>
                    <tr>
                        <th scope="col">Recurso</th>
                        <th scope="col">Formato</th>
                        <th scope="col">Descargas</th>
                        <th scope="col" class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody id="media-table-body">
                    @forelse($multimedia as $recurso)
                        @php
                            $extension = strtolower((string) $recurso->tipo);
                            $esImagen = in_array($extension, ['jpg', 'jpeg', 'png'], true);
                        @endphp
                        <tr data-media-row>
                            <td data-label="Recurso">
                                <div class="media-item">
                                    <span class="media-item__icon" aria-hidden="true">
                                        @if($esImagen)
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                                <circle cx="8.5" cy="8.5" r="1.5" />
                                                <polyline points="21 15 16 10 5 21" />
                                            </svg>
                                        @else
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                                <polygon points="10 9 15 12 10 15 10 9" />
                                            </svg>
                                        @endif
                                    </span>
                                    <div class="media-item__text">
                                        <div class="media-item__title">{{ $recurso->titulo }}</div>
                                        <p class="media-item__description">{{ $recurso->descripcion ?: 'Sin descripción' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Formato">
                                <span class="media-type">{{ $extension ?: 'Archivo' }}</span>
                            </td>
                            <td data-label="Descargas">
                                <span class="media-download-count">{{ number_format((int) $recurso->descargas) }}</span>
                            </td>
                            <td data-label="Acción" class="text-end">
                                <a href="{{ route('multimedias.descargar', $recurso->id) }}" class="media-btn media-btn--download">
                                    <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                        <polyline points="7 10 12 15 17 10" />
                                        <line x1="12" y1="15" x2="12" y2="3" />
                                    </svg>
                                    Descargar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="media-empty">
                                <span class="media-empty__title">Aún no hay recursos multimedia</span>
                                Los archivos disponibles aparecerán aquí.
                            </td>
                        </tr>
                    @endforelse
                    @if($multimedia->isNotEmpty())
                        <tr id="media-no-results" hidden>
                            <td colspan="4" class="media-empty">
                                <span class="media-empty__title">No encontramos coincidencias</span>
                                Prueba con otro título, formato o descripción.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>
</main>

<dialog id="modalSubirMultimedia" class="media-dialog" aria-labelledby="modalSubirMultimediaTitulo">
    <form method="POST" action="{{ route('multimedias.store') }}" enctype="multipart/form-data" id="formMultimedia">
        @csrf
        <div class="media-dialog__header">
            <div>
                <p class="media-dialog__eyebrow">Biblioteca multimedia</p>
                <h2 class="media-dialog__title" id="modalSubirMultimediaTitulo">Subir un recurso</h2>
            </div>
            <button type="button" class="media-dialog__close" id="cerrarModalSubir" aria-label="Cerrar ventana">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>

        <div class="media-dialog__body">
            <p class="media-dialog__hint">
                Formatos permitidos: JPG, PNG, MP4, MOV y AVI. Tamaño máximo: 500 MB.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger media-alert" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="media-dialog__field">
                <label for="multimedia-titulo">Título</label>
                <input id="multimedia-titulo" type="text" name="titulo" maxlength="200" value="{{ old('titulo') }}" required>
            </div>

            <div class="media-dialog__field">
                <label for="multimedia-descripcion">Descripción <span class="text-muted">(opcional)</span></label>
                <textarea id="multimedia-descripcion" name="descripcion">{{ old('descripcion') }}</textarea>
            </div>

            <div class="media-dialog__field">
                <label for="multimedia-archivo">Seleccionar archivo</label>
                <input
                    id="multimedia-archivo"
                    type="file"
                    name="archivo"
                    accept=".mp4,.mov,.avi,.jpg,.jpeg,.png,video/mp4,video/quicktime,video/x-msvideo,image/jpeg,image/png"
                    required
                >
                <p id="multimedia-error-archivo" class="text-danger small mt-2 mb-0" hidden></p>
            </div>
        </div>

        <div class="media-dialog__footer">
            <button type="button" class="media-btn media-btn--cancel" id="cancelarModalSubir">Cancelar</button>
            <button type="submit" class="media-btn media-btn--submit" id="guardarMultimedia">
                <span id="textoGuardarMultimedia">Subir archivo</span>
            </button>
        </div>
    </form>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('media-search');
    const rows = Array.from(document.querySelectorAll('[data-media-row]'));
    const noResults = document.getElementById('media-no-results');
    const countLabel = document.getElementById('media-count');

    const applySearch = function () {
        const searchTerm = (searchInput.value || '').trim().toLocaleLowerCase();
        let visibleCount = 0;

        rows.forEach(function (row) {
            const matches = row.textContent.toLocaleLowerCase().includes(searchTerm);
            row.hidden = !matches;
            if (matches) visibleCount += 1;
        });

        if (noResults) noResults.hidden = searchTerm === '' || visibleCount > 0;
        countLabel.textContent = `${visibleCount} ${visibleCount === 1 ? 'recurso' : 'recursos'}`;
    };

    searchInput?.addEventListener('input', applySearch);

    const dialog = document.getElementById('modalSubirMultimedia');
    const openButton = document.getElementById('abrirModalSubir');
    const closeButton = document.getElementById('cerrarModalSubir');
    const cancelButton = document.getElementById('cancelarModalSubir');
    const form = document.getElementById('formMultimedia');
    const fileInput = document.getElementById('multimedia-archivo');
    const fileError = document.getElementById('multimedia-error-archivo');
    const submitButton = document.getElementById('guardarMultimedia');
    const submitText = document.getElementById('textoGuardarMultimedia');

    openButton?.addEventListener('click', function () {
        dialog.showModal();
    });

    [closeButton, cancelButton].forEach(function (button) {
        button?.addEventListener('click', function () {
            dialog.close();
        });
    });

    dialog?.addEventListener('click', function (event) {
        if (event.target === dialog) dialog.close();
    });

    fileInput?.addEventListener('change', function () {
        fileError.hidden = true;
        fileError.textContent = '';
    });

    form?.addEventListener('submit', function (event) {
        const file = fileInput.files[0];
        if (file && file.size > 500 * 1024 * 1024) {
            event.preventDefault();
            fileError.textContent = 'El archivo excede el tamaño máximo de 500 MB.';
            fileError.hidden = false;
            return;
        }

        submitButton.disabled = true;
        submitText.textContent = 'Subiendo archivo...';
    });

    @if ($errors->any())
        dialog.showModal();
    @endif
});
</script>
@endsection
