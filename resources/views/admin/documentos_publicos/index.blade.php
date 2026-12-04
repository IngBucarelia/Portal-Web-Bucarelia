@extends('layouts.admin')

@section('meta_description', 'Administración moderna de documentos públicos en PDF de Palmas Oleaginosas Bucarelia S.A.S.')

@section('titulo', 'Documentos Públicos')

@section('ContainerGlobal')
<style>
    .docpub-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .docpub-head {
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

    .docpub-head__title {
        margin: 0;
        font-size: clamp(1.25rem, 1.05rem + 0.75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .docpub-head__sub {
        margin: 0.22rem 0 0;
        font-size: 0.875rem;
        color: rgba(226, 246, 230, 0.86);
    }

    .docpub-head__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.6rem;
    }

    .docpub-btn-web {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        min-block-size: 44px;
        padding: 0.55rem 1.05rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        background: rgba(255, 255, 255, 0.08);
        color: #eaf7ed;
        font-size: 0.86rem;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 150ms ease, transform 150ms ease, color 150ms ease;
    }

    .docpub-btn-web:hover {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .docpub-btn-create {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.34);
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 150ms ease, transform 150ms ease;
    }

    .docpub-btn-create:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-1px);
    }

    .docpub-btn-web:focus-visible,
    .docpub-btn-create:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .docpub-panel {
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, 0.24);
        overflow: clip;
    }

    .docpub-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.15rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.08);
        background: rgba(244, 249, 245, 0.65);
    }

    .docpub-search-box {
        position: relative;
        flex: 1 1 260px;
        max-inline-size: 460px;
        display: flex;
        align-items: center;
    }

    .docpub-search-box svg {
        position: absolute;
        inset-inline-start: 0.85rem;
        color: #55705a;
        pointer-events: none;
    }

    .docpub-search-input {
        inline-size: 100%;
        min-block-size: 42px;
        padding: 0.48rem 0.9rem 0.48rem 2.45rem;
        border-radius: 0.78rem;
        border: 1px solid rgba(16, 62, 24, 0.18);
        background: #ffffff;
        color: #112615;
        font-size: max(0.88rem, 1em);
    }

    .docpub-search-input:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .docpub-count-pill {
        margin-inline-start: auto;
        font-size: 0.8rem;
        font-weight: 600;
        color: #4f6754;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .docpub-table-wrap {
        overflow: auto;
        max-inline-size: 100%;
        container: docpubtable / inline-size;
    }

    .docpub-table {
        inline-size: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .docpub-table thead th {
        position: sticky;
        inset-block-start: 0;
        z-index: 2;
        background: #f2f7f3;
        color: #2f4b35;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.8rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.12);
        white-space: nowrap;
    }

    .docpub-table tbody tr {
        transition: background-color 140ms ease;
    }

    .docpub-table tbody tr:hover {
        background: rgba(236, 248, 239, 0.55);
    }

    .docpub-table tbody td {
        padding: 0.9rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.07);
        vertical-align: middle;
        color: #18301d;
        font-size: 0.875rem;
    }

    .docpub-table tbody tr:last-child td {
        border-block-end: 0;
    }

    .docpub-item-cell {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        min-inline-size: 220px;
        max-inline-size: 380px;
    }

    .docpub-pdf-badge {
        inline-size: 46px;
        block-size: 46px;
        border-radius: 0.78rem;
        background: #fef2f2;
        border: 1px solid rgba(220, 38, 38, 0.18);
        color: #b91c1c;
        flex-shrink: 0;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1px;
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.04em;
    }

    .docpub-text-meta {
        min-inline-size: 0;
    }

    .docpub-title {
        font-weight: 700;
        font-size: 0.93rem;
        color: #102414;
        line-height: 1.32;
    }

    .docpub-filename {
        margin-top: 0.2rem;
        font-size: 0.76rem;
        color: #5b7260;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-inline-size: 300px;
    }

    .docpub-desc {
        margin: 0;
        color: #36503b;
        font-size: 0.855rem;
        line-height: 1.48;
        max-inline-size: 560px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .docpub-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.45rem;
    }

    .docpub-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 38px;
        block-size: 38px;
        border-radius: 0.72rem;
        border: 1px solid transparent;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 140ms ease, color 140ms ease, transform 140ms ease;
    }

    .docpub-icon-btn:hover {
        transform: translateY(-1px);
    }

    .docpub-icon-btn--view {
        background: #eaf5ed;
        border-color: rgba(17, 122, 44, 0.22);
        color: #0e6624;
    }

    .docpub-icon-btn--view:hover {
        background: #147a2d;
        color: #ffffff;
    }

    .docpub-icon-btn--edit {
        background: #fef9c3;
        border-color: rgba(202, 138, 4, 0.25);
        color: #854d0e;
    }

    .docpub-icon-btn--edit:hover {
        background: #ca8a04;
        color: #ffffff;
    }

    .docpub-icon-btn--del {
        background: #fef2f2;
        border-color: rgba(220, 38, 38, 0.18);
        color: #b91c1c;
    }

    .docpub-icon-btn--del:hover {
        background: #dc2626;
        color: #ffffff;
    }

    .docpub-icon-btn:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .docpub-empty-cell {
        text-align: center;
        padding: 2.5rem 1rem !important;
        color: #546e59;
    }

    @container docpubtable (width < 760px) {
        .docpub-table,
        .docpub-table thead,
        .docpub-table tbody,
        .docpub-table tr,
        .docpub-table th,
        .docpub-table td {
            display: block;
        }

        .docpub-table thead {
            display: none;
        }

        .docpub-table tbody {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 0.85rem;
        }

        .docpub-table tbody tr {
            border: 1px solid rgba(16, 62, 24, 0.12);
            border-radius: 1rem;
            background: #ffffff;
            padding: 0.35rem 0;
        }

        .docpub-table tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.6rem 0.9rem;
            border-block-end: 1px solid rgba(16, 62, 24, 0.06);
        }

        .docpub-table tbody td:last-child {
            border-block-end: 0;
        }

        .docpub-table tbody td[data-label]::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #56705b;
            flex-shrink: 0;
        }

        .docpub-table tbody td.docpub-col-main {
            display: block;
        }

        .docpub-table tbody td.docpub-col-main::before {
            display: block;
            margin-bottom: 0.35rem;
        }

        .docpub-item-cell {
            min-inline-size: 0;
            max-inline-size: none;
        }

        .docpub-desc {
            max-inline-size: none;
            text-align: start;
        }
    }

    /* Modales nativos <dialog> */
    dialog.docpub-dialog {
        margin: auto;
        padding: 0;
        border: 1px solid rgba(16, 62, 24, 0.16);
        border-radius: 1.25rem;
        inline-size: min(620px, calc(100vw - 1.5rem));
        max-block-size: min(90dvh, 800px);
        background: #ffffff;
        color: #132817;
        box-shadow: 0 28px 60px -18px rgba(6, 26, 10, 0.45);
        overflow: hidden;
    }

    dialog.docpub-dialog--confirm {
        inline-size: min(440px, calc(100vw - 1.5rem));
    }

    dialog.docpub-dialog::backdrop {
        background: rgba(7, 25, 11, 0.60);
        backdrop-filter: blur(4px);
    }

    html:has(dialog.docpub-dialog[open]) {
        overflow: hidden;
    }

    .docpub-dialog__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.3rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 100%);
        color: #ffffff;
    }

    .docpub-dialog__title {
        margin: 0;
        font-size: 1.06rem;
        font-weight: 700;
        color: #ffffff;
    }

    .docpub-dialog__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 36px;
        block-size: 36px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        cursor: pointer;
    }

    .docpub-dialog__close:hover {
        background: rgba(255, 255, 255, 0.24);
    }

    .docpub-dialog__close:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .docpub-dialog__body {
        padding: 1.2rem 1.3rem 1.25rem;
        overflow-y: auto;
        max-block-size: calc(min(90dvh, 800px) - 66px);
    }

    .docpub-field {
        margin-bottom: 1rem;
    }

    .docpub-field label {
        display: block;
        margin-bottom: 0.28rem;
        font-size: 0.83rem;
        font-weight: 600;
        color: #213d27;
    }

    .docpub-hint {
        display: block;
        margin-bottom: 0.35rem;
        font-size: 0.75rem;
        color: #5b7260;
    }

    .docpub-input,
    .docpub-textarea {
        inline-size: 100%;
        padding: 0.56rem 0.85rem;
        border-radius: 0.72rem;
        border: 1px solid rgba(16, 62, 24, 0.22);
        background: #ffffff;
        color: #112615;
        font-size: max(0.92rem, 1em);
    }

    .docpub-input {
        min-block-size: 44px;
    }

    .docpub-textarea {
        min-block-size: 112px;
        resize: vertical;
        line-height: 1.5;
    }

    .docpub-input:focus-visible,
    .docpub-textarea:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .docpub-upload-box {
        border: 1px dashed rgba(16, 62, 24, 0.26);
        border-radius: 0.9rem;
        padding: 0.85rem;
        background: #f9fcfa;
    }

    .docpub-file-meta {
        margin-top: 0.65rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.55rem 0.75rem;
        border-radius: 0.68rem;
        background: #eef6f0;
        border: 1px solid rgba(20, 122, 45, 0.16);
        font-size: 0.8rem;
        color: #183a20;
    }

    .docpub-file-meta[hidden] {
        display: none;
    }

    .docpub-file-link {
        color: #0e6624;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .docpub-file-link:hover {
        text-decoration: underline;
    }

    .docpub-dialog__foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.6rem;
        padding-top: 0.9rem;
        margin-top: 0.5rem;
        border-top: 1px solid rgba(16, 62, 24, 0.08);
    }

    .docpub-btn {
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 0.78rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid transparent;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .docpub-btn:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .docpub-btn--cancel {
        background: #f1f5f9;
        border-color: rgba(100, 116, 139, 0.25);
        color: #334155;
    }

    .docpub-btn--cancel:hover {
        background: #e2e8f0;
    }

    .docpub-btn--save {
        background: #147a2d;
        color: #ffffff;
    }

    .docpub-btn--save:hover {
        background: #0f5f22;
    }

    .docpub-btn--danger {
        background: #dc2626;
        color: #ffffff;
    }

    .docpub-btn--danger:hover {
        background: #b91c1c;
    }

    .docpub-swal-box {
        padding: 1.75rem 1.5rem 1.45rem;
        text-align: center;
    }

    .docpub-swal-icon {
        inline-size: 64px;
        block-size: 64px;
        margin: 0 auto 1rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fef2f2;
        border: 3px solid #fca5a5;
        color: #dc2626;
    }

    .docpub-swal-title {
        margin: 0 0 0.45rem;
        font-size: 1.18rem;
        font-weight: 700;
        color: #112615;
    }

    .docpub-swal-msg {
        margin: 0 0 1.25rem;
        font-size: 0.9rem;
        color: #4f6454;
    }

    @media (pointer: coarse) {
        .docpub-icon-btn {
            inline-size: 44px;
            block-size: 44px;
        }
    }
</style>

<div class="docpub-page">
    <section class="docpub-head" aria-label="Encabezado de documentos públicos">
        <div>
            <h1 class="docpub-head__title">Documentos Públicos</h1>
            <p class="docpub-head__sub">Gestiona los documentos institucionales en PDF publicados en el sitio web.</p>
        </div>

        <div class="docpub-head__actions">
            <a href="{{ route('documentos') }}" target="_blank" rel="noopener noreferrer" class="docpub-btn-web">
                <span>Ver en web</span>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                </svg>
            </a>

            <button
                type="button"
                id="docpub-open-create-btn"
                class="docpub-btn-create"
                command="show-modal"
                commandfor="docpub-create-dialog"
            >
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span>Nuevo documento</span>
            </button>
        </div>
    </section>

    <section class="docpub-panel">
        <search>
            <div class="docpub-toolbar">
                <div class="docpub-search-box">
                    <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <label for="docpub-search-input" class="visually-hidden">Buscar documento público</label>
                    <input
                        id="docpub-search-input"
                        type="search"
                        class="docpub-search-input"
                        placeholder="Buscar por título o descripción..."
                        autocomplete="off"
                    >
                </div>

                @php
                    $totalDocumentos = $documentos->count();
                @endphp

                <span id="docpub-count-label" class="docpub-count-pill" aria-live="polite" data-total="{{ $totalDocumentos }}">
                    {{ $totalDocumentos }} {{ $totalDocumentos === 1 ? 'documento registrado' : 'documentos registrados' }}
                </span>
            </div>
        </search>

        <div tabindex="0" role="region" aria-labelledby="docpub-table-caption" class="docpub-table-wrap">
            <table class="docpub-table">
                <caption id="docpub-table-caption" class="visually-hidden">Listado de documentos públicos en PDF registrados en el sistema</caption>
                <thead>
                    <tr>
                        <th scope="col">Documento</th>
                        <th scope="col">Descripción</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="docpub-table-body">
                    @forelse($documentos as $documento)
                        @php
                            $nombreArchivo = basename($documento->archivo ?? '');
                            $pdfUrl = $nombreArchivo !== ''
                                ? asset('storage/documentos_publicos/' . rawurlencode($nombreArchivo))
                                : '#';

                            $payload = [
                                'id' => $documento->id,
                                'titulo' => $documento->titulo,
                                'descripcion' => $documento->descripcion,
                                'archivo_nombre' => $nombreArchivo,
                                'pdf_url' => $pdfUrl,
                                'update_url' => route('documentos_publicos.update', $documento->id),
                                'delete_url' => route('documentos_publicos.destroy', $documento->id),
                            ];
                        @endphp
                        <tr
                            data-doc-row
                            data-doc-id="{{ $documento->id }}"
                            data-search-text="{{ mb_strtolower($documento->titulo . ' ' . $documento->descripcion) }}"
                        >
                            <td data-label="Documento" class="docpub-col-main">
                                <div class="docpub-item-cell">
                                    <span class="docpub-pdf-badge" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                            <polyline points="14 2 14 8 20 8" />
                                        </svg>
                                        <span>PDF</span>
                                    </span>
                                    <div class="docpub-text-meta">
                                        <div class="docpub-title">{{ $documento->titulo }}</div>
                                        @if($nombreArchivo !== '')
                                            <div class="docpub-filename" title="{{ $nombreArchivo }}">{{ $nombreArchivo }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td data-label="Descripción">
                                <p class="docpub-desc">{{ $documento->descripcion }}</p>
                            </td>
                            <td data-label="Acciones" class="text-end">
                                <div class="docpub-actions">
                                    <a
                                        href="{{ $pdfUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="docpub-icon-btn docpub-icon-btn--view"
                                        title="Ver PDF"
                                        aria-label="Ver PDF de {{ $documento->titulo }}"
                                    >
                                        <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </a>

                                    <button
                                        type="button"
                                        class="docpub-icon-btn docpub-icon-btn--edit"
                                        data-action="edit"
                                        data-doc='@json($payload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Editar documento"
                                        aria-label="Editar {{ $documento->titulo }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        class="docpub-icon-btn docpub-icon-btn--del"
                                        data-action="delete"
                                        data-doc='@json($payload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Eliminar documento"
                                        aria-label="Eliminar {{ $documento->titulo }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="docpub-empty-cell">
                                No hay documentos públicos registrados todavía. Usa el botón <strong>Nuevo documento</strong> para publicar el primero.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="docpub-empty-search" hidden>
                        <td colspan="3" class="docpub-empty-cell">
                            No se encontraron documentos que coincidan con tu búsqueda.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<form id="docpub-delete-form" method="POST" action="" class="d-none">
    @csrf
    @method('DELETE')
</form>

{{-- Modal: Crear documento público --}}
<dialog id="docpub-create-dialog" class="docpub-dialog" closedby="any" aria-labelledby="docpub-create-title">
    <div class="docpub-dialog__head">
        <h1 id="docpub-create-title" class="docpub-dialog__title">Nuevo documento público</h1>
        <button type="button" class="docpub-dialog__close" data-dialog-close="docpub-create-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="docpub-dialog__body">
        @if($errors->any() && old('_modal') === 'create')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('documentos_publicos.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="docpub-field">
                <label for="create-docpub-titulo">Título del documento</label>
                <span id="create-docpub-titulo-hint" class="docpub-hint">Máximo 255 caracteres.</span>
                <input
                    id="create-docpub-titulo"
                    type="text"
                    name="titulo"
                    maxlength="255"
                    class="docpub-input"
                    aria-describedby="create-docpub-titulo-hint"
                    value="{{ old('_modal') === 'create' ? old('titulo') : '' }}"
                    placeholder="Ej: Política de Comunicaciones"
                    required
                >
            </div>

            <div class="docpub-field">
                <label for="create-docpub-desc">Descripción</label>
                <span id="create-docpub-desc-hint" class="docpub-hint">Resumen claro del contenido o alcance del documento (máximo 5000 caracteres).</span>
                <textarea
                    id="create-docpub-desc"
                    name="descripcion"
                    maxlength="5000"
                    class="docpub-textarea"
                    aria-describedby="create-docpub-desc-hint"
                    placeholder="Describe brevemente el documento..."
                    required
                >{{ old('_modal') === 'create' ? old('descripcion') : '' }}</textarea>
            </div>

            <div class="docpub-field">
                <label for="create-docpub-archivo">Archivo PDF</label>
                <span id="create-docpub-archivo-hint" class="docpub-hint">Solo formato PDF, tamaño máximo 10 MB.</span>
                <div class="docpub-upload-box">
                    <input
                        id="create-docpub-archivo"
                        type="file"
                        name="archivo"
                        class="form-control"
                        accept="application/pdf,.pdf"
                        aria-describedby="create-docpub-archivo-hint"
                        required
                    >
                    <div id="create-docpub-file-meta" class="docpub-file-meta" hidden>
                        <span id="create-docpub-file-name"></span>
                    </div>
                </div>
            </div>

            <div class="docpub-dialog__foot">
                <button type="button" class="docpub-btn docpub-btn--cancel" data-dialog-close="docpub-create-dialog">Cancelar</button>
                <button type="submit" class="docpub-btn docpub-btn--save">Guardar documento</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Editar documento público --}}
<dialog id="docpub-edit-dialog" class="docpub-dialog" closedby="any" aria-labelledby="docpub-edit-title">
    <div class="docpub-dialog__head">
        <h1 id="docpub-edit-title" class="docpub-dialog__title">Editar documento público</h1>
        <button type="button" class="docpub-dialog__close" data-dialog-close="docpub-edit-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="docpub-dialog__body">
        @if($errors->any() && old('_modal') === 'edit')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form
            id="docpub-edit-form"
            method="POST"
            action="{{ old('_modal') === 'edit' && old('_doc_id') ? route('documentos_publicos.update', old('_doc_id')) : '' }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="docpub-field">
                <label for="edit-docpub-titulo">Título del documento</label>
                <span id="edit-docpub-titulo-hint" class="docpub-hint">Máximo 255 caracteres.</span>
                <input
                    id="edit-docpub-titulo"
                    type="text"
                    name="titulo"
                    maxlength="255"
                    class="docpub-input"
                    aria-describedby="edit-docpub-titulo-hint"
                    value="{{ old('_modal') === 'edit' ? old('titulo') : '' }}"
                    required
                >
            </div>

            <div class="docpub-field">
                <label for="edit-docpub-desc">Descripción</label>
                <span id="edit-docpub-desc-hint" class="docpub-hint">Máximo 5000 caracteres.</span>
                <textarea
                    id="edit-docpub-desc"
                    name="descripcion"
                    maxlength="5000"
                    class="docpub-textarea"
                    aria-describedby="edit-docpub-desc-hint"
                    required
                >{{ old('_modal') === 'edit' ? old('descripcion') : '' }}</textarea>
            </div>

            <div class="docpub-field">
                <label for="edit-docpub-archivo">Reemplazar archivo PDF (Opcional)</label>
                <span id="edit-docpub-archivo-hint" class="docpub-hint">Si no seleccionas un nuevo archivo, se conserva el PDF actual (máximo 10 MB).</span>
                <div class="docpub-upload-box">
                    <input
                        id="edit-docpub-archivo"
                        type="file"
                        name="archivo"
                        class="form-control"
                        accept="application/pdf,.pdf"
                        aria-describedby="edit-docpub-archivo-hint"
                    >
                    <div id="edit-docpub-current-meta" class="docpub-file-meta" hidden>
                        <span id="edit-docpub-current-name"></span>
                        <a id="edit-docpub-current-link" href="#" target="_blank" rel="noopener noreferrer" class="docpub-file-link">Abrir PDF actual</a>
                    </div>
                </div>
            </div>

            <div class="docpub-dialog__foot">
                <button type="button" class="docpub-btn docpub-btn--cancel" data-dialog-close="docpub-edit-dialog">Cancelar</button>
                <button type="submit" class="docpub-btn docpub-btn--save">Guardar cambios</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Confirmación de eliminación --}}
<dialog id="docpub-delete-dialog" class="docpub-dialog docpub-dialog--confirm" closedby="any" aria-labelledby="docpub-delete-title">
    <div class="docpub-swal-box">
        <div class="docpub-swal-icon" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6" />
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            </svg>
        </div>
        <h1 id="docpub-delete-title" class="docpub-swal-title">¿Eliminar documento?</h1>
        <p id="docpub-delete-msg" class="docpub-swal-msg"></p>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" class="docpub-btn docpub-btn--cancel" data-dialog-close="docpub-delete-dialog" autofocus>Cancelar</button>
            <button type="button" id="docpub-delete-accept" class="docpub-btn docpub-btn--danger">Sí, eliminar</button>
        </div>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('docpub-search-input');
        const countLabel = document.getElementById('docpub-count-label');
        const tableBody = document.getElementById('docpub-table-body');
        const docRows = Array.from(document.querySelectorAll('tr[data-doc-row]'));
        const emptySearchRow = document.getElementById('docpub-empty-search');
        const totalDocs = Number(countLabel?.getAttribute('data-total') || docRows.length);

        const createDialog = document.getElementById('docpub-create-dialog');
        const openCreateBtn = document.getElementById('docpub-open-create-btn');
        const createFileInput = document.getElementById('create-docpub-archivo');
        const createFileMeta = document.getElementById('create-docpub-file-meta');
        const createFileName = document.getElementById('create-docpub-file-name');

        const editDialog = document.getElementById('docpub-edit-dialog');
        const editForm = document.getElementById('docpub-edit-form');
        const editTitulo = document.getElementById('edit-docpub-titulo');
        const editDesc = document.getElementById('edit-docpub-desc');
        const editFileInput = document.getElementById('edit-docpub-archivo');
        const editCurrentMeta = document.getElementById('edit-docpub-current-meta');
        const editCurrentName = document.getElementById('edit-docpub-current-name');
        const editCurrentLink = document.getElementById('edit-docpub-current-link');

        const delDialog = document.getElementById('docpub-delete-dialog');
        const delMsg = document.getElementById('docpub-delete-msg');
        const delAccept = document.getElementById('docpub-delete-accept');
        const delForm = document.getElementById('docpub-delete-form');
        let pendingDeleteUrl = '';
        let currentDocPdf = { name: '', url: '' };

        const formatFileSize = (bytes) => {
            if (!bytes) return '';
            if (bytes < 1024 * 1024) return `${Math.max(1, Math.round(bytes / 1024))} KB`;
            return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
        };

        const updateCountText = (visibleCount, hasQuery) => {
            if (!countLabel) return;
            if (hasQuery) {
                countLabel.textContent = `${visibleCount} ${visibleCount === 1 ? 'resultado' : 'resultados'} de ${totalDocs}`;
            } else {
                countLabel.textContent = `${totalDocs} ${totalDocs === 1 ? 'documento registrado' : 'documentos registrados'}`;
            }
        };

        searchInput?.addEventListener('input', () => {
            const term = searchInput.value.trim().toLowerCase();
            let visible = 0;

            docRows.forEach((row) => {
                const text = row.getAttribute('data-search-text') || '';
                const matches = term === '' || text.includes(term);
                row.hidden = !matches;
                if (matches) visible += 1;
            });

            if (emptySearchRow) {
                emptySearchRow.hidden = !(term !== '' && visible === 0 && docRows.length > 0);
            }

            updateCountText(visible, term !== '');
        });

        // Light-dismiss fallback cuando closedby no está disponible
        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const outside = (e, dialog) => {
                const r = dialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
                let pressedOutside = false;
                dialog.addEventListener('pointerdown', (e) => { pressedOutside = outside(e, dialog); });
                dialog.addEventListener('pointerup', (e) => {
                    if (pressedOutside && outside(e, dialog)) dialog.close();
                });
            });
        }

        document.querySelectorAll('dialog.docpub-dialog').forEach((dialog) => {
            dialog.addEventListener('close', () => { dialog.returnValue = ''; });
        });

        if (openCreateBtn && createDialog && !('commandForElement' in HTMLButtonElement.prototype)) {
            openCreateBtn.addEventListener('click', () => createDialog.showModal());
        }

        document.querySelectorAll('[data-dialog-close]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = document.getElementById(btn.getAttribute('data-dialog-close'));
                if (target) target.close('cancel');
            });
        });

        createFileInput?.addEventListener('change', () => {
            const file = createFileInput.files?.[0];
            if (!file) {
                createFileMeta.hidden = true;
                createFileName.textContent = '';
                return;
            }
            createFileName.textContent = `Seleccionado: ${file.name} (${formatFileSize(file.size)})`;
            createFileMeta.hidden = false;
        });

        const showEditFileSummary = () => {
            const newFile = editFileInput?.files?.[0];
            if (newFile) {
                editCurrentName.textContent = `Nuevo PDF: ${newFile.name} (${formatFileSize(newFile.size)})`;
                editCurrentLink.hidden = true;
                editCurrentMeta.hidden = false;
                return;
            }
            if (currentDocPdf.name) {
                editCurrentName.textContent = `Actual: ${currentDocPdf.name}`;
                editCurrentLink.href = currentDocPdf.url || '#';
                editCurrentLink.hidden = !currentDocPdf.url || currentDocPdf.url === '#';
                editCurrentMeta.hidden = false;
            } else {
                editCurrentMeta.hidden = true;
            }
        };

        editFileInput?.addEventListener('change', showEditFileSummary);

        tableBody?.addEventListener('click', (event) => {
            const btn = event.target instanceof Element ? event.target.closest('button[data-action]') : null;
            if (!btn) return;

            let doc = null;
            try { doc = JSON.parse(btn.getAttribute('data-doc') || 'null'); } catch {}
            if (!doc) return;

            const action = btn.getAttribute('data-action');

            if (action === 'edit' && editDialog) {
                editForm.action = doc.update_url;
                editTitulo.value = doc.titulo || '';
                editDesc.value = doc.descripcion || '';
                if (editFileInput) editFileInput.value = '';
                currentDocPdf = {
                    name: doc.archivo_nombre || '',
                    url: doc.pdf_url || '#',
                };
                showEditFileSummary();
                editDialog.showModal();
                editTitulo.focus();
            } else if (action === 'delete' && delDialog) {
                pendingDeleteUrl = doc.delete_url;
                delMsg.textContent = `Se eliminará permanentemente "${doc.titulo}" y su archivo PDF asociado.`;
                delDialog.showModal();
            }
        });

        delAccept?.addEventListener('click', () => {
            if (!pendingDeleteUrl || !delForm) return;
            delForm.action = pendingDeleteUrl;
            delAccept.disabled = true;
            delForm.submit();
        });

        const failedModal = @json(old('_modal'));
        const failedDocId = @json(old('_doc_id'));
        if (failedModal === 'create' && createDialog) createDialog.showModal();
        if (failedModal === 'edit' && editDialog) {
            if (failedDocId) {
                const rowBtn = tableBody?.querySelector(`tr[data-doc-id="${CSS.escape(String(failedDocId))}"] button[data-action="edit"]`);
                if (rowBtn) {
                    try {
                        const rowDoc = JSON.parse(rowBtn.getAttribute('data-doc') || 'null');
                        if (rowDoc) {
                            currentDocPdf = {
                                name: rowDoc.archivo_nombre || '',
                                url: rowDoc.pdf_url || '#',
                            };
                            showEditFileSummary();
                        }
                    } catch {}
                }
            }
            editDialog.showModal();
        }
    });
</script>
@endsection
