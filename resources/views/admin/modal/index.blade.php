@extends('layouts.admin')

@section('meta_description', 'Administración de modales del sitio web público de Bucarelia.')
@section('titulo', 'Administrar Modales')

@section('ContainerGlobal')
<style>
    .modal-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .modal-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.45rem;
        border-radius: 1.25rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, 0.55);
    }

    .modal-head__title {
        margin: 0;
        font-size: clamp(1.25rem, 1.05rem + 0.75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .modal-head__sub {
        margin: 0.22rem 0 0;
        font-size: 0.875rem;
        color: rgba(226, 246, 230, 0.86);
    }

    .modal-head__actions {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.55rem;
    }

    .modal-btn-create {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-block-size: 44px;
        padding: 0.55rem 1.05rem;
        border-radius: 999px;
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 600;
        font-family: inherit;
        transition: background-color 150ms ease, transform 150ms ease;
        cursor: pointer;
    }

    .modal-btn-create {
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: #146c2a;
        color: #ffffff !important;
    }

    .modal-btn-create:hover {
        color: #ffffff !important;
        background: #17612c;
        transform: translateY(-1px);
    }

    .modal-btn-create > span,
    .modal-btn-create svg {
        color: #ffffff !important;
        stroke: #ffffff;
        font-size: inherit;
    }

    .modal-panel {
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, 0.24);
        overflow: clip;
    }

    .modal-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.15rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.08);
        background: rgba(244, 249, 245, 0.65);
    }

    .modal-search-box {
        position: relative;
        flex: 1 1 260px;
        display: flex;
        align-items: center;
    }

    .modal-search-box svg {
        position: absolute;
        inset-inline-start: 0.85rem;
        color: #55705a;
        pointer-events: none;
    }

    .modal-search-input {
        inline-size: 100%;
        min-block-size: 42px;
        padding: 0.48rem 0.9rem 0.48rem 2.45rem;
        border-radius: 0.78rem;
        border: 1px solid rgba(16, 62, 24, 0.18);
        background: #ffffff;
        color: #112615;
        font-size: max(0.9rem, 1em);
    }

    .modal-search-input:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .modal-count {
        margin-inline-start: auto;
        font-size: 0.8rem;
        font-weight: 600;
        color: #4f6754;
        white-space: nowrap;
    }

    .modal-table-wrap {
        overflow: auto;
        max-inline-size: 100%;
        container: modaltable / inline-size;
    }

    .modal-table {
        inline-size: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .modal-table [hidden] {
        display: none !important;
    }

    .modal-table thead th {
        position: sticky;
        inset-block-start: 0;
        z-index: 2;
        padding: 0.8rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.12);
        background: #f2f7f3;
        color: #2f4b35;
        font-size: 0.74rem;
        font-weight: 700;
        text-align: start;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
    }

    .modal-table tbody tr {
        transition: background-color 140ms ease;
    }

    .modal-table tbody tr:hover {
        background: rgba(236, 248, 239, 0.55);
    }

    .modal-table tbody td {
        padding: 0.88rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.07);
        vertical-align: middle;
        color: #18301d;
        font-size: 0.875rem;
    }

    .modal-table tbody tr:last-child td {
        border-block-end: 0;
    }

    .modal-id {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-inline-size: 38px;
        padding: 0.24rem 0.62rem;
        border: 1px solid rgba(20, 99, 38, 0.15);
        border-radius: 999px;
        background: #edf5ef;
        color: #146326;
        font-size: 0.78rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .mod-title {
        max-inline-size: 250px;
        color: #102414;
        font-size: 0.94rem;
        font-weight: 700;
        line-height: 1.35;
    }

    .modal-text {
        max-inline-size: 460px;
        margin: 0;
        color: #556c59;
        font-size: 0.83rem;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 3;
        line-clamp: 3;
        overflow: hidden;
        overflow-wrap: anywhere;
    }

    .modal-thumb {
        display: block;
        inline-size: 104px;
        block-size: 68px;
        border: 1px solid rgba(16, 62, 24, 0.14);
        border-radius: 0.7rem;
        background: #f2f7f3;
        object-fit: cover;
    }

    .modal-thumb-empty {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 104px;
        block-size: 68px;
        border: 1px dashed rgba(100, 116, 139, 0.35);
        border-radius: 0.7rem;
        background: #f1f5f9;
        color: #64748b;
        font-size: 0.75rem;
    }

    .modal-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.45rem;
    }

    .modal-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 38px;
        block-size: 38px;
        border: 1px solid transparent;
        border-radius: 0.72rem;
        cursor: pointer;
        transition: background-color 140ms ease, color 140ms ease, transform 140ms ease;
    }

    .modal-icon-btn:hover {
        transform: translateY(-1px);
    }

    .modal-icon-btn--edit {
        border-color: rgba(202, 138, 4, 0.25);
        background: #fef9c3;
        color: #854d0e;
    }

    .modal-icon-btn--edit:hover {
        background: #ca8a04;
        color: #ffffff;
    }

    .modal-icon-btn--delete {
        border-color: rgba(220, 38, 38, 0.18);
        background: #fef2f2;
        color: #b91c1c;
    }

    .modal-icon-btn--delete:hover {
        background: #dc2626;
        color: #ffffff;
    }

    .modal-empty {
        padding: 2.5rem 1rem !important;
        color: #647568 !important;
        text-align: center;
    }

    dialog.mod-dialog {
        margin: auto;
        padding: 0;
        border: 1px solid rgba(16, 62, 24, 0.16);
        border-radius: 1.25rem;
        inline-size: min(620px, calc(100vw - 1.5rem));
        max-block-size: min(90dvh, 840px);
        background: #ffffff;
        color: #132817;
        box-shadow: 0 28px 60px -18px rgba(6, 26, 10, 0.45);
        overflow: hidden;
    }

    dialog.mod-dialog--confirm {
        inline-size: min(440px, calc(100vw - 1.5rem));
    }

    dialog.mod-dialog::backdrop {
        background: rgba(7, 25, 11, 0.60);
        backdrop-filter: blur(4px);
    }

    html:has(dialog.mod-dialog[open]) {
        overflow: hidden;
    }

    .mod-dialog__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.3rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 100%);
        color: #ffffff;
    }

    .mod-dialog__title {
        margin: 0;
        color: #ffffff;
        font-size: 1.06rem;
        font-weight: 700;
    }

    .mod-dialog__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 36px;
        block-size: 36px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        cursor: pointer;
    }

    .mod-dialog__close:hover {
        background: rgba(255, 255, 255, 0.24);
    }

    .mod-dialog__body {
        padding: 1.2rem 1.3rem 1.25rem;
        overflow-y: auto;
        max-block-size: calc(min(90dvh, 840px) - 66px);
    }

    .mod-field {
        margin-block-end: 1rem;
    }

    .mod-field label {
        display: block;
        margin-block-end: 0.35rem;
        color: #213d27;
        font-size: 0.82rem;
        font-weight: 600;
    }

    .mod-input,
    .mod-textarea {
        inline-size: 100%;
        padding: 0.56rem 0.85rem;
        border: 1px solid rgba(16, 62, 24, 0.22);
        border-radius: 0.72rem;
        background: #ffffff;
        color: #112615;
        font-size: max(0.92rem, 1em);
    }

    .mod-input {
        min-block-size: 44px;
    }

    .mod-textarea {
        min-block-size: 132px;
        resize: vertical;
        line-height: 1.5;
    }

    .mod-input:focus-visible,
    .mod-textarea:focus-visible,
    .modal-icon-btn:focus-visible,
    .modal-btn-create:focus-visible,
    .mod-dialog__close:focus-visible,
    .mod-btn:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
        border-color: #15803d;
    }

    .mod-image-preview {
        display: flex;
        align-items: center;
        justify-content: center;
        inline-size: 100%;
        aspect-ratio: 16 / 9;
        margin-block-end: 0.6rem;
        overflow: hidden;
        border: 1px dashed rgba(16, 62, 24, 0.22);
        border-radius: 0.75rem;
        background: #f8fbf9;
        color: #6b8470;
        font-size: 0.8rem;
        text-align: center;
    }

    .mod-image-preview :is(img, video) {
        display: block;
        inline-size: 100%;
        block-size: 100%;
        object-fit: contain;
    }

    .mod-file-input {
        inline-size: 100%;
        color: #36503b;
        font-size: 0.78rem;
    }

    .mod-dialog__foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.6rem;
        padding-block-start: 0.9rem;
        margin-block-start: 0.5rem;
        border-block-start: 1px solid rgba(16, 62, 24, 0.08);
    }

    .mod-btn {
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border: 1px solid transparent;
        border-radius: 0.78rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
    }

    .mod-btn--cancel {
        border-color: rgba(100, 116, 139, 0.25);
        background: #f1f5f9;
        color: #334155;
    }

    .mod-btn--cancel:hover {
        background: #e2e8f0;
    }

    .mod-btn--save {
        background: #146c2a;
        color: #ffffff !important;
    }

    .mod-btn--save:hover {
        background: #17612c;
        color: #ffffff !important;
    }

    .mod-btn--save > span,
    .mod-btn--save svg {
        color: #ffffff !important;
        stroke: #ffffff;
        font-size: inherit;
    }

    .mod-btn--danger {
        background: #dc2626;
        color: #ffffff;
    }

    .mod-btn--danger:hover {
        background: #b91c1c;
    }

    .mod-swal-box {
        padding: 1.75rem 1.5rem 1.45rem;
        text-align: center;
    }

    .mod-swal-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        inline-size: 68px;
        block-size: 68px;
        margin: 0 auto 1rem;
        border: 3px solid #fca5a5;
        border-radius: 50%;
        background: #fef2f2;
        color: #dc2626;
    }

    .mod-swal-title {
        margin: 0 0 0.45rem;
        color: #112615;
        font-size: 1.22rem;
        font-weight: 700;
    }

    .mod-swal-msg {
        margin: 0 0 1.25rem;
        color: #4f6454;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .mod-swal-actions {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
    }

    @container modaltable (width < 760px) {
        .modal-table,
        .modal-table thead,
        .modal-table tbody,
        .modal-table tr,
        .modal-table th,
        .modal-table td {
            display: block;
        }

        .modal-table thead {
            display: none;
        }

        .modal-table tbody {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 0.85rem;
        }

        .modal-table tbody tr {
            padding: 0.35rem 0;
            border: 1px solid rgba(16, 62, 24, 0.12);
            border-radius: 1rem;
            background: #ffffff;
        }

        .modal-table tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.55rem 0.9rem;
            border-block-end: 1px solid rgba(16, 62, 24, 0.06);
        }

        .modal-table tbody td[data-label]::before {
            content: attr(data-label);
            flex-shrink: 0;
            color: #56705b;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .modal-table tbody td.modal-cell-text {
            align-items: flex-start;
        }

        .modal-table tbody td.modal-empty {
            display: block;
        }

        .modal-table tbody td.modal-empty::before {
            display: none;
        }
    }

    @media (pointer: coarse) {
        .modal-icon-btn,
        .mod-dialog__close {
            inline-size: 44px;
            block-size: 44px;
        }
    }
</style>

<div class="modal-page">
    <section class="modal-head" aria-label="Encabezado de administración de modales">
        <div>
            <h1 class="modal-head__title">Administrar Modales</h1>
            <p class="modal-head__sub">Gestiona los avisos emergentes que se muestran en el sitio web público.</p>
        </div>

        <div class="modal-head__actions">
            <button
                type="button"
                id="modal-open-create-btn"
                class="modal-btn-create"
                command="show-modal"
                commandfor="modal-create-dialog"
            >
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span>Nuevo modal</span>
            </button>
        </div>
    </section>

    <section class="modal-panel" aria-label="Listado de modales">
        <search>
            <div class="modal-toolbar">
                <div class="modal-search-box">
                    <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <label for="modal-search-input" class="visually-hidden">Buscar modal</label>
                    <input
                        id="modal-search-input"
                        type="search"
                        class="modal-search-input"
                        placeholder="Filtrar por título o texto..."
                        autocomplete="off"
                    >
                </div>

                <span id="modal-count-label" class="modal-count" aria-live="polite">
                    {{ $modales->count() }} {{ $modales->count() === 1 ? 'modal registrado' : 'modales registrados' }}
                </span>
            </div>
        </search>

        <div tabindex="0" role="region" aria-labelledby="modal-table-caption" class="modal-table-wrap">
            <table class="modal-table">
                <caption id="modal-table-caption" class="visually-hidden">Listado de modales del sitio web</caption>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Título</th>
                        <th scope="col">Texto</th>
                        <th scope="col">Archivo</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="modal-table-body">
                    @forelse ($modales as $modal)
                        @php
                            $imageUrl = $modal->imagen ? asset('storage/' . ltrim($modal->imagen, '/')) : null;
                            $modalPayload = [
                                'id' => $modal->id,
                                'titulo' => $modal->titulo,
                                'texto' => $modal->texto,
                                'imagen_url' => $imageUrl,
                                'tipo_archivo' => $modal->tipoArchivo(),
                                'update_url' => route('modal.update', $modal->id),
                                'delete_url' => route('modal.destroy', $modal->id),
                            ];
                        @endphp
                        <tr data-modal-search="{{ mb_strtolower($modal->id . ' ' . $modal->titulo . ' ' . ($modal->texto ?? '')) }}">
                            <td data-label="ID">
                                <span class="modal-id">#{{ $modal->id }}</span>
                            </td>
                            <td data-label="Título">
                                <div class="mod-title">{{ $modal->titulo }}</div>
                            </td>
                            <td data-label="Texto" class="modal-cell-text">
                                <p class="modal-text" title="{{ $modal->texto }}">{{ $modal->texto ?: 'Sin texto descriptivo.' }}</p>
                            </td>
                            <td data-label="Archivo">
                                @if($imageUrl)
                                    @if($modal->esVideo())
                                        <video class="modal-thumb" preload="metadata" muted playsinline aria-label="Video del modal: {{ $modal->titulo }}">
                                            <source src="{{ $imageUrl }}">
                                        </video>
                                    @else
                                        <img
                                            src="{{ $imageUrl }}"
                                            class="modal-thumb"
                                            alt="Imagen del modal: {{ $modal->titulo }}"
                                            loading="lazy"
                                        >
                                    @endif
                                @else
                                    <span class="modal-thumb-empty">Sin archivo</span>
                                @endif
                            </td>
                            <td data-label="Acciones" class="text-end">
                                <div class="modal-actions">
                                    <button
                                        type="button"
                                        class="modal-icon-btn modal-icon-btn--edit"
                                        data-action="edit"
                                        data-modal-id="{{ $modal->id }}"
                                        data-modal='@json($modalPayload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Editar modal"
                                        aria-label="Editar modal {{ $modal->titulo }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        class="modal-icon-btn modal-icon-btn--delete"
                                        data-action="delete"
                                        data-modal='@json($modalPayload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Eliminar modal"
                                        aria-label="Eliminar modal {{ $modal->titulo }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6v14a2 2 0 0 1-2-2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="modal-empty">Todavía no hay modales registrados.</td>
                        </tr>
                    @endforelse
                    @if($modales->isNotEmpty())
                        <tr id="modal-no-results" hidden>
                            <td colspan="5" class="modal-empty">No se encontraron modales con ese criterio.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>
</div>

<form id="modal-delete-form" method="POST" action="" class="d-none">
    @csrf
    @method('DELETE')
</form>

<dialog id="modal-create-dialog" class="mod-dialog" closedby="any" aria-labelledby="modal-create-title">
    <div class="mod-dialog__head">
        <h2 id="modal-create-title" class="mod-dialog__title">Crear nuevo modal</h2>
        <button type="button" class="mod-dialog__close" data-dialog-close="modal-create-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="mod-dialog__body">
        @if($errors->any() && old('_modal') === 'create')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('modal.save') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_modal" value="create">

            <div class="mod-field">
                <label for="modal-create-titulo">Título</label>
                <input
                    id="modal-create-titulo"
                    type="text"
                    name="titulo"
                    class="mod-input"
                    value="{{ old('_modal') === 'create' ? old('titulo') : '' }}"
                    maxlength="255"
                    placeholder="Escribe el título del aviso"
                    required
                    autofocus
                >
            </div>

            <div class="mod-field">
                <label for="modal-create-texto">Texto</label>
                <textarea
                    id="modal-create-texto"
                    name="texto"
                    class="mod-textarea"
                    placeholder="Agrega una descripción o información para mostrar en el aviso"
                >{{ old('_modal') === 'create' ? old('texto') : '' }}</textarea>
            </div>

            <div class="mod-field">
                <label for="modal-create-imagen">Imagen o video</label>
                <div id="modal-create-preview" class="mod-image-preview">
                    <span>Vista previa del archivo</span>
                </div>
                <input
                    id="modal-create-imagen"
                    type="file"
                    name="imagen"
                    class="mod-file-input"
                    accept="image/jpeg,image/png,image/gif,video/mp4,video/webm,video/quicktime"
                    required
                >
                <small class="text-muted">Imágenes JPG, PNG o GIF (máximo 2 MB). Videos MP4, WEBM o MOV (máximo 15 MB).</small>
            </div>

            <div class="mod-dialog__foot">
                <button type="button" class="mod-btn mod-btn--cancel" data-dialog-close="modal-create-dialog">Cancelar</button>
                <button type="submit" class="mod-btn mod-btn--save">Guardar modal</button>
            </div>
        </form>
    </div>
</dialog>

<dialog id="modal-edit-dialog" class="mod-dialog" closedby="any" aria-labelledby="modal-edit-title">
    <div class="mod-dialog__head">
        <h2 id="modal-edit-title" class="mod-dialog__title">Editar modal</h2>
        <button type="button" class="mod-dialog__close" data-dialog-close="modal-edit-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="mod-dialog__body">
        @if($errors->any() && old('_modal') === 'edit')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form
            id="modal-edit-form"
            method="POST"
            action="{{ old('_modal') === 'edit' && old('_modal_id') ? route('modal.update', old('_modal_id')) : '' }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')
            <input type="hidden" name="_modal" value="edit">
            <input type="hidden" name="_modal_id" value="{{ old('_modal_id') }}">

            <div class="mod-field">
                <label for="modal-edit-titulo">Título</label>
                <input
                    id="modal-edit-titulo"
                    type="text"
                    name="titulo"
                    class="mod-input"
                    value="{{ old('_modal') === 'edit' ? old('titulo') : '' }}"
                    maxlength="255"
                    required
                >
            </div>

            <div class="mod-field">
                <label for="modal-edit-texto">Texto</label>
                <textarea id="modal-edit-texto" name="texto" class="mod-textarea">{{ old('_modal') === 'edit' ? old('texto') : '' }}</textarea>
            </div>

            <div class="mod-field">
                <label for="modal-edit-imagen">Imagen o video</label>
                <div id="modal-edit-preview" class="mod-image-preview">
                    <span>Archivo actual del modal</span>
                </div>
                <input
                    id="modal-edit-imagen"
                    type="file"
                    name="imagen"
                    class="mod-file-input"
                    accept="image/jpeg,image/png,image/gif,video/mp4,video/webm,video/quicktime"
                >
                <small class="text-muted">Opcional. Conserva el archivo actual si no seleccionas otro. Videos: máximo 15 MB; imágenes: máximo 2 MB.</small>
            </div>

            <div class="mod-dialog__foot">
                <button type="button" class="mod-btn mod-btn--cancel" data-dialog-close="modal-edit-dialog">Cancelar</button>
                <button type="submit" class="mod-btn mod-btn--save">Guardar cambios</button>
            </div>
        </form>
    </div>
</dialog>

<dialog id="modal-delete-dialog" class="mod-dialog mod-dialog--confirm" closedby="any" aria-labelledby="modal-delete-title">
    <div class="mod-swal-box">
        <div class="mod-swal-icon" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
        </div>
        <h2 id="modal-delete-title" class="mod-swal-title">¿Eliminar modal?</h2>
        <p id="modal-delete-msg" class="mod-swal-msg"></p>
        <div class="mod-swal-actions">
            <button type="button" class="mod-btn mod-btn--cancel" data-dialog-close="modal-delete-dialog" autofocus>Cancelar</button>
            <button type="button" id="modal-delete-accept" class="mod-btn mod-btn--danger">Sí, eliminar</button>
        </div>
    </div>
</dialog>

<script>
    (() => {
        const tableBody = document.getElementById('modal-table-body');
        const searchInput = document.getElementById('modal-search-input');
        const countLabel = document.getElementById('modal-count-label');
        const noResults = document.getElementById('modal-no-results');

        if (!searchInput || !tableBody || !countLabel) return;

        const createDialog = document.getElementById('modal-create-dialog');
        const openCreateButton = document.getElementById('modal-open-create-btn');
        const createTitle = document.getElementById('modal-create-titulo');
        const createImage = document.getElementById('modal-create-imagen');
        const createImagePreview = document.getElementById('modal-create-preview');
        const editDialog = document.getElementById('modal-edit-dialog');
        const editForm = document.getElementById('modal-edit-form');
        const editTitle = document.getElementById('modal-edit-titulo');
        const editText = document.getElementById('modal-edit-texto');
        const editImage = document.getElementById('modal-edit-imagen');
        const imagePreview = document.getElementById('modal-edit-preview');
        const deleteDialog = document.getElementById('modal-delete-dialog');
        const deleteMessage = document.getElementById('modal-delete-msg');
        const deleteAccept = document.getElementById('modal-delete-accept');
        const deleteForm = document.getElementById('modal-delete-form');

        const rows = Array.from(tableBody.querySelectorAll('tr[data-modal-search]'));
        const total = rows.length;
        let currentImageUrl = '';
        let currentMediaType = 'imagen';
        let previewObjectUrl = null;
        let createPreviewObjectUrl = null;
        let pendingDeleteUrl = '';

        if (openCreateButton && createDialog && !('commandForElement' in HTMLButtonElement.prototype)) {
            openCreateButton.addEventListener('click', () => createDialog.showModal());
        }

        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const isOutside = (event, dialog) => {
                const rect = dialog.getBoundingClientRect();
                return event.clientX < rect.left || event.clientX > rect.right
                    || event.clientY < rect.top || event.clientY > rect.bottom;
            };

            document.querySelectorAll('dialog[closedby="any"]').forEach(dialog => {
                let pressedOutside = false;
                dialog.addEventListener('pointerdown', event => {
                    pressedOutside = isOutside(event, dialog);
                });
                dialog.addEventListener('pointerup', event => {
                    if (pressedOutside && isOutside(event, dialog)) dialog.close();
                });
            });
        }

        document.querySelectorAll('dialog.mod-dialog').forEach(dialog => {
            dialog.addEventListener('close', () => {
                dialog.returnValue = '';
            });
        });

        document.querySelectorAll('[data-dialog-close]').forEach(button => {
            button.addEventListener('click', () => {
                const dialog = document.getElementById(button.getAttribute('data-dialog-close'));
                if (dialog) dialog.close('cancel');
            });
        });

        const renderImagePreview = (src, mediaType = 'imagen') => {
            if (previewObjectUrl) {
                URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = null;
            }

            imagePreview.replaceChildren();
            if (!src) {
                const placeholder = document.createElement('span');
                placeholder.textContent = 'Sin archivo seleccionado';
                imagePreview.appendChild(placeholder);
                return;
            }

            const preview = document.createElement(mediaType === 'video' ? 'video' : 'img');
            preview.src = src;
            if (mediaType === 'video') {
                preview.controls = true;
                preview.muted = true;
                preview.playsInline = true;
                preview.preload = 'metadata';
                preview.setAttribute('aria-label', 'Vista previa del video del modal');
            } else {
                preview.alt = 'Vista previa de la imagen del modal';
            }
            imagePreview.appendChild(preview);
            if (src.startsWith('blob:')) previewObjectUrl = src;
        };

        createImage?.addEventListener('change', () => {
            if (createPreviewObjectUrl) {
                URL.revokeObjectURL(createPreviewObjectUrl);
                createPreviewObjectUrl = null;
            }

            createImagePreview.replaceChildren();
            const file = createImage.files && createImage.files[0];
            if (!file) {
                const placeholder = document.createElement('span');
                placeholder.textContent = 'Vista previa del archivo';
                createImagePreview.appendChild(placeholder);
                return;
            }

            createPreviewObjectUrl = URL.createObjectURL(file);
            const preview = document.createElement(file.type.startsWith('video/') ? 'video' : 'img');
            preview.src = createPreviewObjectUrl;
            if (file.type.startsWith('video/')) {
                preview.controls = true;
                preview.muted = true;
                preview.playsInline = true;
                preview.preload = 'metadata';
                preview.setAttribute('aria-label', 'Vista previa del video del nuevo modal');
            } else {
                preview.alt = 'Vista previa de la imagen del nuevo modal';
            }
            createImagePreview.appendChild(preview);
        });

        editImage?.addEventListener('change', () => {
            const file = editImage.files && editImage.files[0];
            renderImagePreview(
                file ? URL.createObjectURL(file) : currentImageUrl,
                file ? (file.type.startsWith('video/') ? 'video' : 'imagen') : currentMediaType
            );
        });

        tableBody.addEventListener('click', event => {
            const target = event.target instanceof Element ? event.target.closest('button[data-action]') : null;
            if (!target) return;

            let modal;
            try {
                modal = JSON.parse(target.getAttribute('data-modal') || 'null');
            } catch (error) {
                console.error('No se pudo leer la información del modal seleccionado.', error);
                return;
            }
            if (!modal) return;

            if (target.dataset.action === 'edit' && editDialog && editForm) {
                editForm.action = modal.update_url;
                editForm.querySelector('input[name="_modal_id"]').value = modal.id;
                editTitle.value = modal.titulo || '';
                editText.value = modal.texto || '';
                editImage.value = '';
                currentImageUrl = modal.imagen_url || '';
                currentMediaType = modal.tipo_archivo || 'imagen';
                renderImagePreview(currentImageUrl, currentMediaType);
                editDialog.showModal();
                editTitle.focus();
            } else if (target.dataset.action === 'delete' && deleteDialog) {
                pendingDeleteUrl = modal.delete_url;
                deleteMessage.textContent = `El modal "${modal.titulo}" se eliminará permanentemente. Esta acción no se puede deshacer.`;
                deleteDialog.showModal();
            }
        });

        deleteDialog?.addEventListener('close', () => {
            pendingDeleteUrl = '';
            if (deleteAccept) deleteAccept.disabled = false;
        });

        deleteAccept?.addEventListener('click', () => {
            if (!pendingDeleteUrl || !deleteForm) return;
            deleteForm.action = pendingDeleteUrl;
            deleteAccept.disabled = true;
            deleteForm.submit();
        });

        if (total > 0) {
            searchInput.addEventListener('input', () => {
                const query = searchInput.value.trim().toLocaleLowerCase();
                let visible = 0;

                rows.forEach(row => {
                    const matches = row.dataset.modalSearch.includes(query);
                    row.hidden = !matches;
                    if (matches) visible += 1;
                });

                if (noResults) noResults.hidden = visible > 0;

                countLabel.textContent = query
                    ? `${visible} ${visible === 1 ? 'modal encontrado' : 'modales encontrados'}`
                    : `${total} ${total === 1 ? 'modal registrado' : 'modales registrados'}`;
            });
        }

        const failedModal = @json(old('_modal'));
        const failedModalId = @json(old('_modal_id'));
        if (failedModal === 'create' && createDialog) {
            createDialog.showModal();
            createTitle?.focus();
        }

        if (failedModal === 'edit' && editDialog && editForm) {
            const failedButton = Array.from(tableBody.querySelectorAll('button[data-action="edit"]'))
                .find(button => button.dataset.modalId === String(failedModalId));

            if (failedButton) {
                const modal = JSON.parse(failedButton.getAttribute('data-modal'));
                editForm.action = modal.update_url;
                currentImageUrl = modal.imagen_url || '';
                currentMediaType = modal.tipo_archivo || 'imagen';
                renderImagePreview(currentImageUrl, currentMediaType);
                editDialog.showModal();
                editTitle.focus();
            }
        }
    })();
</script>
@endsection
