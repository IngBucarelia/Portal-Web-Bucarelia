@extends('layouts.admin')

@section('meta_description', 'Administración del carrusel de imágenes y videos de la página de inicio de Bucarelia.')
@section('titulo', 'Carrusel de inicio')

@section('ContainerGlobal')
<style>
    .slider-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .slider-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.45rem;
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 1.25rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #ffffff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, 0.55);
    }

    .slider-head__title {
        margin: 0;
        color: #ffffff;
        font-size: clamp(1.25rem, 1.05rem + 0.75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .slider-head__sub {
        margin: 0.22rem 0 0;
        color: rgba(226, 246, 230, 0.86);
        font-size: 0.875rem;
    }

    .slider-btn-create {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border: 1px solid rgba(255, 255, 255, 0.28);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        font-family: inherit;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 150ms ease, transform 150ms ease;
    }

    .slider-btn-create:hover {
        transform: translateY(-1px);
        background: rgba(255, 255, 255, 0.26);
        color: #ffffff;
    }

    .slider-panel {
        overflow: clip;
        border: 1px solid rgba(16, 62, 24, 0.11);
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, 0.96);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, 0.24);
    }

    .slider-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.15rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.08);
        background: rgba(244, 249, 245, 0.65);
    }

    .slider-search-box {
        position: relative;
        display: flex;
        flex: 1 1 280px;
        align-items: center;
    }

    .slider-search-box svg {
        position: absolute;
        inset-inline-start: 0.85rem;
        color: #55705a;
        pointer-events: none;
    }

    .slider-search-input,
    .slider-type-filter {
        min-block-size: 42px;
        border: 1px solid rgba(16, 62, 24, 0.18);
        border-radius: 0.78rem;
        background: #ffffff;
        color: #112615;
        font-size: max(0.9rem, 1em);
    }

    .slider-search-input {
        inline-size: 100%;
        padding: 0.48rem 0.9rem 0.48rem 2.45rem;
    }

    .slider-type-filter {
        min-inline-size: 150px;
        padding: 0.48rem 2rem 0.48rem 0.8rem;
    }

    .slider-search-input:focus-visible,
    .slider-type-filter:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .slider-count {
        margin-inline-start: auto;
        color: #4f6754;
        font-size: 0.8rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .slider-table-wrap {
        overflow: auto;
        max-inline-size: 100%;
    }

    .slider-table {
        inline-size: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .slider-table [hidden] {
        display: none !important;
    }

    .slider-table thead th {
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

    .slider-table tbody tr {
        transition: background-color 140ms ease;
    }

    .slider-table tbody tr:hover {
        background: rgba(236, 248, 239, 0.55);
    }

    .slider-table tbody td {
        padding: 0.85rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.07);
        vertical-align: middle;
        color: #18301d;
        font-size: 0.875rem;
    }

    .slider-table tbody tr:last-child td {
        border-block-end: 0;
    }

    .slider-type {
        display: inline-flex;
        align-items: center;
        gap: 0.42rem;
        padding: 0.3rem 0.68rem;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .slider-type--imagen {
        border-color: rgba(20, 99, 38, 0.14);
        background: #edf7ef;
        color: #146326;
    }

    .slider-type--video {
        border-color: rgba(37, 99, 235, 0.14);
        background: #eff6ff;
        color: #1d4ed8;
    }

    .slider-content {
        max-inline-size: 520px;
    }

    .slider-content__title {
        color: #102414;
        font-size: 0.94rem;
        font-weight: 700;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .slider-content__text {
        display: -webkit-box;
        margin: 0.24rem 0 0;
        overflow: hidden;
        color: #556c59;
        font-size: 0.82rem;
        line-height: 1.5;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        overflow-wrap: anywhere;
    }

    .slider-file {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        min-inline-size: 0;
    }

    .slider-preview-btn {
        position: relative;
        display: block;
        flex: 0 0 auto;
        inline-size: 128px;
        block-size: 76px;
        overflow: hidden;
        padding: 0;
        border: 1px solid rgba(16, 62, 24, 0.14);
        border-radius: 0.72rem;
        background: #eaf2ec;
        cursor: zoom-in;
        transition: transform 140ms ease, box-shadow 140ms ease;
    }

    .slider-preview-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px -10px rgba(10, 42, 16, 0.5);
    }

    .slider-preview-btn img,
    .slider-preview-btn video {
        display: block;
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
    }

    .slider-file__name {
        display: block;
        max-inline-size: 170px;
        overflow: hidden;
        color: #526756;
        font-size: 0.75rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .slider-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.45rem;
    }

    .slider-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 40px;
        block-size: 40px;
        border: 1px solid transparent;
        border-radius: 0.72rem;
        cursor: pointer;
        transition: background-color 140ms ease, color 140ms ease, transform 140ms ease;
    }

    .slider-icon-btn:hover {
        transform: translateY(-1px);
    }

    .slider-icon-btn--edit {
        border-color: rgba(202, 138, 4, 0.25);
        background: #fef9c3;
        color: #854d0e;
    }

    .slider-icon-btn--edit:hover {
        background: #ca8a04;
        color: #ffffff;
    }

    .slider-icon-btn--delete {
        border-color: rgba(220, 38, 38, 0.18);
        background: #fef2f2;
        color: #b91c1c;
    }

    .slider-icon-btn--delete:hover {
        background: #dc2626;
        color: #ffffff;
    }

    .slider-empty {
        padding: 2.5rem 1rem !important;
        color: #647568 !important;
        text-align: center;
    }

    .slider-icon-btn:focus-visible,
    .slider-btn-create:focus-visible,
    .slider-preview-btn:focus-visible,
    .slider-dialog__close:focus-visible,
    .slider-dialog-btn:focus-visible,
    .slider-input:focus-visible,
    .slider-select:focus-visible,
    .slider-textarea:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    dialog.slider-dialog {
        inline-size: min(680px, calc(100vw - 1.5rem));
        max-block-size: min(90dvh, 840px);
        margin: auto;
        padding: 0;
        overflow: hidden;
        border: 1px solid rgba(16, 62, 24, 0.16);
        border-radius: 1.25rem;
        background: #ffffff;
        color: #132817;
        box-shadow: 0 28px 60px -18px rgba(6, 26, 10, 0.45);
    }

    dialog.slider-dialog--confirm {
        inline-size: min(440px, calc(100vw - 1.5rem));
    }

    dialog.slider-dialog::backdrop {
        background: rgba(7, 25, 11, 0.6);
        backdrop-filter: blur(4px);
    }

    html:has(dialog.slider-dialog[open]) {
        overflow: hidden;
    }

    .slider-dialog__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.3rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 100%);
        color: #ffffff;
    }

    .slider-dialog__title {
        margin: 0;
        color: #ffffff;
        font-size: 1.06rem;
        font-weight: 700;
    }

    .slider-dialog__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 40px;
        block-size: 40px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        cursor: pointer;
    }

    .slider-dialog__close:hover {
        background: rgba(255, 255, 255, 0.24);
    }

    .slider-dialog__body {
        padding: 1.2rem 1.3rem 1.25rem;
        overflow-y: auto;
        max-block-size: calc(min(90dvh, 840px) - 66px);
    }

    .slider-field {
        margin-block-end: 1rem;
    }

    .slider-field label {
        display: block;
        margin-block-end: 0.35rem;
        color: #213d27;
        font-size: 0.82rem;
        font-weight: 600;
    }

    .slider-input,
    .slider-select,
    .slider-textarea {
        inline-size: 100%;
        border: 1px solid rgba(16, 62, 24, 0.22);
        border-radius: 0.72rem;
        background: #ffffff;
        color: #112615;
        font-size: max(0.92rem, 1em);
    }

    .slider-input,
    .slider-select {
        min-block-size: 44px;
        padding: 0.56rem 0.85rem;
    }

    .slider-textarea {
        min-block-size: 100px;
        padding: 0.65rem 0.85rem;
        resize: vertical;
        line-height: 1.5;
    }

    .slider-file-input {
        inline-size: 100%;
        color: #36503b;
        font-size: 0.82rem;
    }

    .slider-field small {
        display: block;
        margin-block-start: 0.35rem;
        color: #647568;
        font-size: 0.76rem;
        line-height: 1.4;
    }

    .slider-upload-preview {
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
        font-size: 0.82rem;
        text-align: center;
    }

    .slider-upload-preview img,
    .slider-upload-preview video {
        display: block;
        inline-size: 100%;
        block-size: 100%;
        background: #102414;
        object-fit: contain;
    }

    .slider-dialog__foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.6rem;
        padding-block-start: 0.9rem;
        margin-block-start: 0.5rem;
        border-block-start: 1px solid rgba(16, 62, 24, 0.08);
    }

    .slider-preview-media {
        display: block;
        inline-size: 100%;
        max-block-size: 68dvh;
        border-radius: 0.85rem;
        background: #102414;
        object-fit: contain;
    }

    .slider-dialog [hidden] {
        display: none !important;
    }

    .slider-confirm-box {
        padding: 1.75rem 1.5rem 1.45rem;
        text-align: center;
    }

    .slider-confirm-icon {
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

    .slider-confirm-title {
        margin: 0 0 0.45rem;
        color: #112615;
        font-size: 1.22rem;
        font-weight: 700;
    }

    .slider-confirm-text {
        margin: 0 0 1.25rem;
        color: #4f6454;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .slider-confirm-actions,
    .slider-dialog__foot {
        display: flex;
        justify-content: flex-end;
        gap: 0.6rem;
    }

    .slider-confirm-actions {
        justify-content: center;
    }

    .slider-dialog-btn {
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border: 1px solid transparent;
        border-radius: 0.78rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
    }

    .slider-dialog-btn--cancel {
        border-color: rgba(100, 116, 139, 0.25);
        background: #f1f5f9;
        color: #334155;
    }

    .slider-dialog-btn--cancel:hover {
        background: #e2e8f0;
    }

    .slider-dialog-btn--save {
        background: #147a2d;
        color: #ffffff;
    }

    .slider-dialog-btn--save:hover {
        background: #0f5f22;
    }

    .slider-dialog-btn--delete {
        background: #dc2626;
        color: #ffffff;
    }

    .slider-dialog-btn--delete:hover {
        background: #b91c1c;
    }

    @media (max-width: 760px) {
        .slider-table,
        .slider-table thead,
        .slider-table tbody,
        .slider-table tr,
        .slider-table th,
        .slider-table td {
            display: block;
        }

        .slider-table thead {
            display: none;
        }

        .slider-table tbody {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 0.85rem;
        }

        .slider-table tbody tr {
            padding: 0.35rem 0;
            border: 1px solid rgba(16, 62, 24, 0.12);
            border-radius: 1rem;
            background: #ffffff;
        }

        .slider-table tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.55rem 0.9rem;
            border-block-end: 1px solid rgba(16, 62, 24, 0.06);
        }

        .slider-table tbody td[data-label]::before {
            content: attr(data-label);
            flex-shrink: 0;
            color: #56705b;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .slider-table tbody td.slider-col-content {
            display: block;
        }

        .slider-table tbody td.slider-col-content::before {
            display: block;
            margin-block-end: 0.3rem;
        }

        .slider-table tbody td.slider-empty {
            display: block;
        }

        .slider-table tbody td.slider-empty::before {
            display: none;
        }
    }

    @media (pointer: coarse) {
        .slider-icon-btn,
        .slider-dialog__close {
            inline-size: 44px;
            block-size: 44px;
        }
    }
</style>

<div class="slider-page">
    <section class="slider-head" aria-label="Encabezado del carrusel">
        <div>
            <h1 class="slider-head__title">Carrusel de Inicio</h1>
            <p class="slider-head__sub">Administra las imágenes y videos que se muestran en la página principal.</p>
        </div>
        <button
            type="button"
            id="slider-open-create-btn"
            class="slider-btn-create"
            command="show-modal"
            commandfor="slider-create-dialog"
        >
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            <span>Agregar contenido</span>
        </button>
    </section>

    <section class="slider-panel" aria-label="Elementos del carrusel de inicio">
        <div class="slider-toolbar">
            <search class="slider-search-box">
                <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <label for="slider-search-input" class="visually-hidden">Buscar elementos</label>
                <input id="slider-search-input" type="search" class="slider-search-input" placeholder="Buscar por título o texto..." autocomplete="off">
            </search>
            <label for="slider-type-filter" class="visually-hidden">Filtrar por tipo de archivo</label>
            <select id="slider-type-filter" class="slider-type-filter">
                <option value="">Todos los tipos</option>
                <option value="imagen">Imágenes</option>
                <option value="video">Videos</option>
            </select>
            <span id="slider-count" class="slider-count" aria-live="polite">
                {{ $slides->count() }} {{ $slides->count() === 1 ? 'elemento registrado' : 'elementos registrados' }}
            </span>
        </div>

        <div tabindex="0" role="region" aria-labelledby="slider-table-caption" class="slider-table-wrap">
            <table class="slider-table">
                <caption id="slider-table-caption" class="visually-hidden">Listado de elementos del carrusel de inicio</caption>
                <thead>
                    <tr>
                        <th scope="col">Tipo</th>
                        <th scope="col">Contenido</th>
                        <th scope="col">Archivo</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="slider-table-body">
                    @forelse($slides as $slide)
                        @php
                            $slideUrl = $slide->archivo ? asset($slide->archivo) : null;
                            $slideTitle = $slide->titulo ?: 'Slide #' . $slide->id;
                            $slidePayload = [
                                'id' => $slide->id,
                                'tipo' => $slide->tipo,
                                'titulo' => $slide->titulo,
                                'texto' => $slide->texto,
                                'archivo_url' => $slideUrl,
                                'update_url' => route('carrusel.update', $slide->id),
                            ];
                        @endphp
                        <tr
                            data-slide-row
                            data-slide-type="{{ $slide->tipo }}"
                            data-slide-search="{{ mb_strtolower($slideTitle . ' ' . ($slide->texto ?? '') . ' ' . $slide->tipo) }}"
                        >
                            <td data-label="Tipo">
                                <span class="slider-type slider-type--{{ $slide->tipo }}">
                                    @if($slide->tipo === 'imagen')
                                        <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="18" height="18" rx="3" />
                                            <circle cx="8.5" cy="8.5" r="1.5" />
                                            <polyline points="21 15 16 10 5 21" />
                                        </svg>
                                        <span>Imagen</span>
                                    @else
                                        <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="5" width="18" height="14" rx="3" />
                                            <polygon points="10 9 15 12 10 15 10 9" />
                                        </svg>
                                        <span>Video</span>
                                    @endif
                                </span>
                            </td>
                            <td data-label="Contenido" class="slider-col-content">
                                <div class="slider-content">
                                    <div class="slider-content__title">{{ $slide->titulo ?: 'Sin título' }}</div>
                                    <p class="slider-content__text">{{ $slide->texto ?: 'Sin texto descriptivo.' }}</p>
                                </div>
                            </td>
                            <td data-label="Archivo">
                                @if($slideUrl)
                                    <div class="slider-file">
                                        <button
                                            type="button"
                                            class="slider-preview-btn"
                                            data-preview-type="{{ $slide->tipo }}"
                                            data-preview-src="{{ $slideUrl }}"
                                            data-preview-title="{{ $slideTitle }}"
                                            aria-label="Previsualizar {{ strtolower($slide->tipo) }}: {{ $slideTitle }}"
                                        >
                                            @if($slide->tipo === 'imagen')
                                                <img src="{{ $slideUrl }}" alt="" loading="lazy">
                                            @else
                                                <video muted playsinline preload="metadata" aria-hidden="true">
                                                    <source src="{{ $slideUrl }}" type="video/mp4">
                                                </video>
                                            @endif
                                        </button>
                                        <span class="slider-file__name" title="{{ basename($slide->archivo) }}">{{ basename($slide->archivo) }}</span>
                                    </div>
                                @else
                                    <span class="text-muted">Archivo no disponible</span>
                                @endif
                            </td>
                            <td data-label="Acciones" class="text-end">
                                <div class="slider-actions">
                                    <button
                                        type="button"
                                        class="slider-icon-btn slider-icon-btn--edit"
                                        data-action="edit"
                                        data-slide-id="{{ $slide->id }}"
                                        data-slide='@json($slidePayload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Editar slide"
                                        aria-label="Editar {{ $slideTitle }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                        </svg>
                                    </button>
                                    <button
                                        type="button"
                                        class="slider-icon-btn slider-icon-btn--delete"
                                        data-action="delete"
                                        data-delete-url="{{ route('carrusel.destroy', $slide->id) }}"
                                        data-slide-title="{{ $slideTitle }}"
                                        title="Eliminar slide"
                                        aria-label="Eliminar {{ $slideTitle }}"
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
                            <td colspan="4" class="slider-empty">Todavía no hay contenido en el carrusel de inicio.</td>
                        </tr>
                    @endforelse
                    @if($slides->isNotEmpty())
                        <tr id="slider-no-results" hidden>
                            <td colspan="4" class="slider-empty">No se encontraron elementos con esos filtros.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </section>
</div>

<form id="slider-delete-form" method="POST" action="" class="d-none">
    @csrf
    @method('DELETE')
</form>

<dialog id="slider-create-dialog" class="slider-dialog" closedby="any" aria-labelledby="slider-create-title">
    <div class="slider-dialog__head">
        <h2 id="slider-create-title" class="slider-dialog__title">Agregar contenido al inicio</h2>
        <button type="button" class="slider-dialog__close" data-dialog-close="slider-create-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="18" x2="18" y2="6" />
            </svg>
        </button>
    </div>
    <div class="slider-dialog__body">
        @if($errors->any() && old('_modal') === 'create')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('carrusel.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_modal" value="create">
            <div class="slider-field">
                <label for="slider-create-type">Tipo de archivo</label>
                <select id="slider-create-type" name="tipo" class="slider-select" required>
                    <option value="imagen" @selected(old('_modal') === 'create' && old('tipo') === 'imagen')>Imagen</option>
                    <option value="video" @selected(old('_modal') === 'create' && old('tipo') === 'video')>Video</option>
                </select>
            </div>
            <div class="slider-field">
                <label for="slider-create-file">Archivo</label>
                <div id="slider-create-preview" class="slider-upload-preview">
                    <span>La vista previa aparecerá aquí</span>
                </div>
                <input id="slider-create-file" type="file" name="archivo" class="slider-file-input" accept="image/jpeg,image/png,video/mp4" required>
                <small>Imágenes JPG o PNG, o video MP4.</small>
            </div>
            <div class="slider-field">
                <label for="slider-create-title-input">Título (opcional)</label>
                <input
                    id="slider-create-title-input"
                    type="text"
                    name="titulo"
                    class="slider-input"
                    value="{{ old('_modal') === 'create' ? old('titulo') : '' }}"
                    placeholder="Escribe un título"
                >
            </div>
            <div class="slider-field">
                <label for="slider-create-text">Texto (opcional)</label>
                <textarea id="slider-create-text" name="texto" class="slider-textarea" placeholder="Agrega una descripción breve">{{ old('_modal') === 'create' ? old('texto') : '' }}</textarea>
            </div>
            <div class="slider-dialog__foot">
                <button type="button" class="slider-dialog-btn slider-dialog-btn--cancel" data-dialog-close="slider-create-dialog">Cancelar</button>
                <button type="submit" class="slider-dialog-btn slider-dialog-btn--save">Guardar contenido</button>
            </div>
        </form>
    </div>
</dialog>

<dialog id="slider-edit-dialog" class="slider-dialog" closedby="any" aria-labelledby="slider-edit-title">
    <div class="slider-dialog__head">
        <h2 id="slider-edit-title" class="slider-dialog__title">Editar contenido del inicio</h2>
        <button type="button" class="slider-dialog__close" data-dialog-close="slider-edit-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="18" x2="18" y2="6" />
            </svg>
        </button>
    </div>
    <div class="slider-dialog__body">
        @if($errors->any() && old('_modal') === 'edit')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <form
            id="slider-edit-form"
            method="POST"
            action="{{ old('_modal') === 'edit' && old('_slide_id') ? route('carrusel.update', old('_slide_id')) : '' }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')
            <input type="hidden" name="_modal" value="edit">
            <input type="hidden" name="_slide_id" value="{{ old('_slide_id') }}">
            <div class="slider-field">
                <label for="slider-edit-type">Tipo de archivo</label>
                <select id="slider-edit-type" name="tipo" class="slider-select" required>
                    <option value="imagen" @selected(old('_modal') === 'edit' && old('tipo') === 'imagen')>Imagen</option>
                    <option value="video" @selected(old('_modal') === 'edit' && old('tipo') === 'video')>Video</option>
                </select>
            </div>
            <div class="slider-field">
                <label for="slider-edit-file">Archivo</label>
                <div id="slider-edit-preview" class="slider-upload-preview">
                    <span>Archivo actual</span>
                </div>
                <input id="slider-edit-file" type="file" name="archivo" class="slider-file-input" accept="image/jpeg,image/png,video/mp4">
                <small id="slider-edit-file-hint">Opcional. Si no seleccionas otro archivo, se conserva el actual.</small>
            </div>
            <div class="slider-field">
                <label for="slider-edit-title-input">Título (opcional)</label>
                <input
                    id="slider-edit-title-input"
                    type="text"
                    name="titulo"
                    class="slider-input"
                    value="{{ old('_modal') === 'edit' ? old('titulo') : '' }}"
                >
            </div>
            <div class="slider-field">
                <label for="slider-edit-text">Texto (opcional)</label>
                <textarea id="slider-edit-text" name="texto" class="slider-textarea">{{ old('_modal') === 'edit' ? old('texto') : '' }}</textarea>
            </div>
            <div class="slider-dialog__foot">
                <button type="button" class="slider-dialog-btn slider-dialog-btn--cancel" data-dialog-close="slider-edit-dialog">Cancelar</button>
                <button type="submit" class="slider-dialog-btn slider-dialog-btn--save">Guardar cambios</button>
            </div>
        </form>
    </div>
</dialog>

<dialog id="slider-preview-dialog" class="slider-dialog" closedby="any" aria-labelledby="slider-preview-title">
    <div class="slider-dialog__head">
        <h2 id="slider-preview-title" class="slider-dialog__title">Vista previa</h2>
        <button type="button" class="slider-dialog__close" data-dialog-close="slider-preview-dialog" aria-label="Cerrar vista previa">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="18" x2="18" y2="6" />
            </svg>
        </button>
    </div>
    <div class="slider-dialog__body">
        <img id="slider-preview-image" class="slider-preview-media" src="" alt="" hidden>
        <video id="slider-preview-video" class="slider-preview-media" controls playsinline preload="metadata" hidden></video>
    </div>
</dialog>

<dialog id="slider-delete-dialog" class="slider-dialog slider-dialog--confirm" closedby="any" aria-labelledby="slider-delete-title">
    <div class="slider-confirm-box">
        <div class="slider-confirm-icon" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
        </div>
        <h2 id="slider-delete-title" class="slider-confirm-title">¿Eliminar este contenido?</h2>
        <p id="slider-delete-message" class="slider-confirm-text"></p>
        <div class="slider-confirm-actions">
            <button type="button" class="slider-dialog-btn slider-dialog-btn--cancel" data-dialog-close="slider-delete-dialog" autofocus>Cancelar</button>
            <button type="button" id="slider-delete-confirm" class="slider-dialog-btn slider-dialog-btn--delete">Sí, eliminar</button>
        </div>
    </div>
</dialog>

<script>
    (() => {
        const tableBody = document.getElementById('slider-table-body');
        const searchInput = document.getElementById('slider-search-input');
        const typeFilter = document.getElementById('slider-type-filter');
        const countLabel = document.getElementById('slider-count');
        const noResults = document.getElementById('slider-no-results');
        const createDialog = document.getElementById('slider-create-dialog');
        const openCreateButton = document.getElementById('slider-open-create-btn');
        const createType = document.getElementById('slider-create-type');
        const createFile = document.getElementById('slider-create-file');
        const createPreview = document.getElementById('slider-create-preview');
        const createTitle = document.getElementById('slider-create-title-input');
        const editDialog = document.getElementById('slider-edit-dialog');
        const editForm = document.getElementById('slider-edit-form');
        const editSlideId = editForm.querySelector('[name="_slide_id"]');
        const editType = document.getElementById('slider-edit-type');
        const editFile = document.getElementById('slider-edit-file');
        const editPreview = document.getElementById('slider-edit-preview');
        const editFileHint = document.getElementById('slider-edit-file-hint');
        const editTitle = document.getElementById('slider-edit-title-input');
        const editText = document.getElementById('slider-edit-text');
        const previewDialog = document.getElementById('slider-preview-dialog');
        const previewTitle = document.getElementById('slider-preview-title');
        const previewImage = document.getElementById('slider-preview-image');
        const previewVideo = document.getElementById('slider-preview-video');
        const deleteDialog = document.getElementById('slider-delete-dialog');
        const deleteMessage = document.getElementById('slider-delete-message');
        const deleteConfirm = document.getElementById('slider-delete-confirm');
        const deleteForm = document.getElementById('slider-delete-form');

        if (!tableBody || !searchInput || !typeFilter || !countLabel) return;

        const rows = Array.from(tableBody.querySelectorAll('tr[data-slide-row]'));
        const total = rows.length;
        let currentSlideType = '';
        let currentFileUrl = '';
        let createObjectUrl = null;
        let editObjectUrl = null;
        let pendingDeleteUrl = '';

        const fileAccept = type => type === 'video' ? 'video/mp4' : 'image/jpeg,image/png';

        const renderUploadPreview = (container, src, type, altText, emptyText) => {
            container.replaceChildren();
            if (!src) {
                const placeholder = document.createElement('span');
                placeholder.textContent = emptyText;
                container.appendChild(placeholder);
                return;
            }

            const media = document.createElement(type === 'video' ? 'video' : 'img');
            media.src = src;
            if (type === 'video') {
                media.controls = true;
                media.playsInline = true;
                media.preload = 'metadata';
            } else {
                media.alt = altText;
            }
            container.appendChild(media);
        };

        const setCurrentEditPreview = () => {
            if (editFile.files && editFile.files[0]) {
                if (editObjectUrl) URL.revokeObjectURL(editObjectUrl);
                editObjectUrl = URL.createObjectURL(editFile.files[0]);
                renderUploadPreview(editPreview, editObjectUrl, editType.value, editTitle.value, 'Selecciona un archivo');
            } else if (editType.value === currentSlideType) {
                renderUploadPreview(editPreview, currentFileUrl, currentSlideType, editTitle.value, 'Archivo actual del slide');
            } else {
                renderUploadPreview(editPreview, '', editType.value, editTitle.value, 'Selecciona un archivo nuevo para cambiar el tipo');
            }
        };

        const syncEditFileOptions = () => {
            const typeChanged = editType.value !== currentSlideType;
            editFile.accept = fileAccept(editType.value);
            editFile.required = typeChanged;
            editFileHint.textContent = typeChanged
                ? 'Debes seleccionar un archivo nuevo para cambiar el tipo.'
                : 'Opcional. Si no seleccionas otro archivo, se conserva el actual.';
            setCurrentEditPreview();
        };

        if (openCreateButton && !('commandForElement' in HTMLButtonElement.prototype)) {
            openCreateButton.addEventListener('click', () => createDialog.showModal());
        }

        createFile.accept = fileAccept(createType.value);
        createType.addEventListener('change', () => {
            createFile.accept = fileAccept(createType.value);
            if (createObjectUrl) {
                URL.revokeObjectURL(createObjectUrl);
                createObjectUrl = null;
            }
            createFile.value = '';
            renderUploadPreview(createPreview, '', createType.value, '', 'La vista previa aparecerá aquí');
        });

        createFile.addEventListener('change', () => {
            if (createObjectUrl) URL.revokeObjectURL(createObjectUrl);
            const file = createFile.files && createFile.files[0];
            createObjectUrl = file ? URL.createObjectURL(file) : null;
            renderUploadPreview(createPreview, createObjectUrl, createType.value, file ? file.name : '', 'La vista previa aparecerá aquí');
        });

        editType.addEventListener('change', syncEditFileOptions);
        editFile.addEventListener('change', setCurrentEditPreview);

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

        document.querySelectorAll('[data-dialog-close]').forEach(button => {
            button.addEventListener('click', () => {
                const dialog = document.getElementById(button.getAttribute('data-dialog-close'));
                if (dialog) dialog.close('cancel');
            });
        });

        previewDialog.addEventListener('close', () => {
            previewVideo.pause();
            previewVideo.removeAttribute('src');
            previewVideo.load();
            previewImage.removeAttribute('src');
        });

        [createDialog, editDialog].forEach(dialog => {
            dialog.addEventListener('close', () => {
                dialog.querySelectorAll('video').forEach(video => video.pause());
            });
        });

        deleteDialog.addEventListener('close', () => {
            pendingDeleteUrl = '';
            deleteConfirm.disabled = false;
        });

        tableBody.addEventListener('click', event => {
            const target = event.target instanceof Element ? event.target : null;
            if (!target) return;

            const previewButton = target.closest('button[data-preview-src]');
            if (previewButton) {
                const src = previewButton.dataset.previewSrc;
                previewTitle.textContent = previewButton.dataset.previewTitle || 'Vista previa';

                if (previewButton.dataset.previewType === 'imagen') {
                    previewVideo.hidden = true;
                    previewVideo.pause();
                    previewVideo.removeAttribute('src');
                    previewVideo.load();
                    previewImage.src = src;
                    previewImage.alt = previewTitle.textContent;
                    previewImage.hidden = false;
                } else {
                    previewImage.hidden = true;
                    previewImage.removeAttribute('src');
                    previewVideo.src = src;
                    previewVideo.hidden = false;
                    previewVideo.load();
                }

                previewDialog.showModal();
                return;
            }

            const editButton = target.closest('button[data-action="edit"]');
            if (editButton) {
                let slide;
                try {
                    slide = JSON.parse(editButton.getAttribute('data-slide') || 'null');
                } catch (error) {
                    console.error('No se pudo leer la información del slide seleccionado.', error);
                    return;
                }
                if (!slide) return;

                currentSlideType = slide.tipo;
                currentFileUrl = slide.archivo_url || '';
                editForm.action = slide.update_url;
                editSlideId.value = slide.id;
                editType.value = slide.tipo;
                editTitle.value = slide.titulo || '';
                editText.value = slide.texto || '';
                editFile.value = '';
                syncEditFileOptions();
                editDialog.showModal();
                editTitle.focus();
                return;
            }

            const deleteButton = target.closest('button[data-action="delete"]');
            if (!deleteButton) return;
            pendingDeleteUrl = deleteButton.dataset.deleteUrl || '';
            deleteMessage.textContent = `Se eliminará permanentemente "${deleteButton.dataset.slideTitle}". Esta acción no se puede deshacer.`;
            deleteDialog.showModal();
        });

        deleteConfirm.addEventListener('click', () => {
            if (!pendingDeleteUrl) return;
            deleteForm.action = pendingDeleteUrl;
            deleteConfirm.disabled = true;
            deleteForm.submit();
        });

        const applyFilters = () => {
            const query = searchInput.value.trim().toLocaleLowerCase();
            const selectedType = typeFilter.value;
            let visible = 0;

            rows.forEach(row => {
                const matchesQuery = row.dataset.slideSearch.includes(query);
                const matchesType = !selectedType || row.dataset.slideType === selectedType;
                row.hidden = !matchesQuery || !matchesType;
                if (!row.hidden) visible += 1;
            });

            if (noResults) noResults.hidden = visible > 0;
            countLabel.textContent = query || selectedType
                ? `${visible} de ${total} ${total === 1 ? 'slide' : 'slides'}`
                : `${total} ${total === 1 ? 'elemento registrado' : 'elementos registrados'}`;
        };

        searchInput.addEventListener('input', applyFilters);
        typeFilter.addEventListener('change', applyFilters);

        const failedModal = @json(old('_modal'));
        const failedSlideId = @json(old('_slide_id'));
        if (failedModal === 'create') {
            createDialog.showModal();
            createTitle.focus();
        }

        if (failedModal === 'edit') {
            const failedButton = Array.from(tableBody.querySelectorAll('button[data-action="edit"]'))
                .find(button => button.dataset.slideId === String(failedSlideId));
            if (failedButton) {
                const slide = JSON.parse(failedButton.getAttribute('data-slide'));
                currentSlideType = slide.tipo;
                currentFileUrl = slide.archivo_url || '';
                editForm.action = slide.update_url;
                editSlideId.value = slide.id;
                syncEditFileOptions();
                editDialog.showModal();
                editTitle.focus();
            }
        }
    })();
</script>
@endsection
