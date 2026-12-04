@extends('layouts.admin')

@section('meta_description', 'Administración moderna de noticias corporativas de Palmas Oleaginosas Bucarelia S.A.S.')

@section('titulo', 'Administrar Noticias')

@section('ContainerGlobal')
<style>
    .noti-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .noti-head {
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

    .noti-head__title {
        margin: 0;
        font-size: clamp(1.25rem, 1.05rem + 0.75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .noti-head__sub {
        margin: 0.22rem 0 0;
        font-size: 0.875rem;
        color: rgba(226, 246, 230, 0.86);
    }

    .noti-head__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.6rem;
    }

    .noti-btn-web {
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

    .noti-btn-web:hover {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .noti-btn-create {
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

    .noti-btn-create:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-1px);
    }

    .noti-btn-web:focus-visible,
    .noti-btn-create:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .noti-panel {
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, 0.24);
        overflow: clip;
    }

    .noti-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.15rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.08);
        background: rgba(244, 249, 245, 0.65);
    }

    .noti-search-form {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.55rem;
        flex: 1 1 320px;
    }

    .noti-search-box {
        position: relative;
        flex: 1 1 240px;
        display: flex;
        align-items: center;
    }

    .noti-search-box svg {
        position: absolute;
        inset-inline-start: 0.85rem;
        color: #55705a;
        pointer-events: none;
    }

    .noti-search-input,
    .noti-select {
        min-block-size: 42px;
        border-radius: 0.78rem;
        border: 1px solid rgba(16, 62, 24, 0.18);
        background: #ffffff;
        color: #112615;
        font-size: max(0.88rem, 1em);
    }

    .noti-search-input {
        inline-size: 100%;
        padding: 0.48rem 0.9rem 0.48rem 2.45rem;
    }

    .noti-select {
        padding: 0.45rem 0.85rem;
        min-inline-size: 138px;
        cursor: pointer;
    }

    .noti-search-input:focus-visible,
    .noti-select:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .noti-filter-btn {
        min-block-size: 42px;
        padding: 0.45rem 1rem;
        border-radius: 0.78rem;
        border: 1px solid rgba(20, 122, 45, 0.24);
        background: #eaf5ed;
        color: #0e6624;
        font-size: 0.84rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .noti-filter-btn:hover {
        background: #147a2d;
        color: #ffffff;
    }

    .noti-filter-btn--clear {
        background: #f1f5f9;
        border-color: rgba(100, 116, 139, 0.22);
        color: #475569;
    }

    .noti-filter-btn--clear:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .noti-count-pill {
        margin-inline-start: auto;
        font-size: 0.8rem;
        font-weight: 600;
        color: #4f6754;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .noti-table-wrap {
        overflow: auto;
        max-inline-size: 100%;
        container: notitable / inline-size;
    }

    .noti-table {
        inline-size: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .noti-table thead th {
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

    .noti-table tbody tr {
        transition: background-color 140ms ease;
    }

    .noti-table tbody tr:hover {
        background: rgba(236, 248, 239, 0.55);
    }

    .noti-table tbody td {
        padding: 0.85rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.07);
        vertical-align: middle;
        color: #18301d;
        font-size: 0.875rem;
    }

    .noti-table tbody tr:last-child td {
        border-block-end: 0;
    }

    .noti-item-cell {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        min-inline-size: 240px;
        max-inline-size: 560px;
    }

    .noti-thumb {
        position: relative;
        inline-size: 56px;
        block-size: 56px;
        border-radius: 0.78rem;
        overflow: hidden;
        background: #e8f5eb;
        border: 1px solid rgba(16, 62, 24, 0.12);
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #15803d;
    }

    .noti-thumb img {
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        display: block;
    }

    .noti-text-meta {
        min-inline-size: 0;
    }

    .noti-title {
        font-weight: 700;
        font-size: 0.93rem;
        color: #102414;
        line-height: 1.3;
    }

    .noti-excerpt {
        margin-top: 0.22rem;
        font-size: 0.8rem;
        line-height: 1.42;
        color: #556c59;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        overflow: hidden;
    }

    .noti-date-text {
        font-size: 0.83rem;
        font-weight: 600;
        color: #35503b;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .noti-photos-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.24rem 0.65rem;
        border-radius: 999px;
        background: #edf5ef;
        color: #146326;
        border: 1px solid rgba(20, 99, 38, 0.14);
        font-size: 0.77rem;
        font-weight: 600;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .noti-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.45rem;
    }

    .noti-icon-btn {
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

    .noti-icon-btn:hover {
        transform: translateY(-1px);
    }

    .noti-icon-btn--view {
        background: #eaf5ed;
        border-color: rgba(17, 122, 44, 0.22);
        color: #0e6624;
    }

    .noti-icon-btn--view:hover {
        background: #147a2d;
        color: #ffffff;
    }

    .noti-icon-btn--edit {
        background: #fef9c3;
        border-color: rgba(202, 138, 4, 0.25);
        color: #854d0e;
    }

    .noti-icon-btn--edit:hover {
        background: #ca8a04;
        color: #ffffff;
    }

    .noti-icon-btn--del {
        background: #fef2f2;
        border-color: rgba(220, 38, 38, 0.18);
        color: #b91c1c;
    }

    .noti-icon-btn--del:hover {
        background: #dc2626;
        color: #ffffff;
    }

    .noti-icon-btn:focus-visible,
    .noti-filter-btn:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .noti-pagination {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.85rem 1.15rem;
        border-block-start: 1px solid rgba(16, 62, 24, 0.08);
        background: rgba(244, 249, 245, 0.45);
    }

    .noti-pagination nav > div.d-sm-flex > div:first-child {
        display: none !important;
    }

    .noti-pagination nav {
        width: auto;
    }

    .noti-pagination .pagination {
        margin: 0;
    }

    .noti-pagination .page-link {
        color: #146326;
        border-color: rgba(16, 62, 24, 0.15);
    }

    .noti-pagination .page-item.active .page-link {
        background-color: #147a2d;
        border-color: #147a2d;
        color: #ffffff;
    }

    @container notitable (width < 760px) {
        .noti-table,
        .noti-table thead,
        .noti-table tbody,
        .noti-table tr,
        .noti-table th,
        .noti-table td {
            display: block;
        }

        .noti-table thead {
            display: none;
        }

        .noti-table tbody {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 0.85rem;
        }

        .noti-table tbody tr {
            border: 1px solid rgba(16, 62, 24, 0.12);
            border-radius: 1rem;
            background: #ffffff;
            padding: 0.35rem 0;
        }

        .noti-table tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.55rem 0.9rem;
            border-block-end: 1px solid rgba(16, 62, 24, 0.06);
        }

        .noti-table tbody td[data-label]::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #56705b;
            flex-shrink: 0;
        }

        .noti-table tbody td.noti-col-main {
            display: block;
        }

        .noti-table tbody td.noti-col-main::before {
            display: block;
            margin-bottom: 0.35rem;
        }

        .noti-item-cell {
            min-inline-size: 0;
        }
    }

    /* Modales nativos <dialog> */
    dialog.noti-dialog {
        margin: auto;
        padding: 0;
        border: 1px solid rgba(16, 62, 24, 0.16);
        border-radius: 1.25rem;
        inline-size: min(680px, calc(100vw - 1.5rem));
        max-block-size: min(90dvh, 840px);
        background: #ffffff;
        color: #132817;
        box-shadow: 0 28px 60px -18px rgba(6, 26, 10, 0.45);
        overflow: hidden;
    }

    dialog.noti-dialog--view {
        inline-size: min(740px, calc(100vw - 1.5rem));
    }

    dialog.noti-dialog--confirm {
        inline-size: min(440px, calc(100vw - 1.5rem));
    }

    dialog.noti-dialog::backdrop {
        background: rgba(7, 25, 11, 0.60);
        backdrop-filter: blur(4px);
    }

    html:has(dialog.noti-dialog[open]) {
        overflow: hidden;
    }

    .noti-dialog__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.3rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 100%);
        color: #ffffff;
    }

    .noti-dialog__title {
        margin: 0;
        font-size: 1.06rem;
        font-weight: 700;
        color: #ffffff;
    }

    .noti-dialog__close {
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

    .noti-dialog__close:hover {
        background: rgba(255, 255, 255, 0.24);
    }

    .noti-dialog__body {
        padding: 1.2rem 1.3rem 1.25rem;
        overflow-y: auto;
        max-block-size: calc(min(90dvh, 840px) - 66px);
    }

    .noti-field {
        margin-bottom: 1rem;
    }

    .noti-field label {
        display: block;
        margin-bottom: 0.28rem;
        font-size: 0.83rem;
        font-weight: 600;
        color: #213d27;
    }

    .noti-hint {
        display: block;
        margin-bottom: 0.35rem;
        font-size: 0.75rem;
        color: #5b7260;
    }

    .noti-input,
    .noti-textarea {
        inline-size: 100%;
        padding: 0.56rem 0.85rem;
        border-radius: 0.72rem;
        border: 1px solid rgba(16, 62, 24, 0.22);
        background: #ffffff;
        color: #112615;
        font-size: max(0.92rem, 1em);
    }

    .noti-input {
        min-block-size: 44px;
    }

    .noti-textarea {
        min-block-size: 92px;
        resize: vertical;
        line-height: 1.5;
    }

    .noti-textarea--lg {
        min-block-size: 140px;
    }

    .noti-input:focus-visible,
    .noti-textarea:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .noti-upload-box {
        border: 1px dashed rgba(16, 62, 24, 0.26);
        border-radius: 0.9rem;
        padding: 0.85rem;
        background: #f9fcfa;
    }

    .noti-preview-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(96px, 1fr));
        gap: 0.55rem;
        margin-top: 0.7rem;
    }

    .noti-preview-item {
        aspect-ratio: 4 / 3;
        border-radius: 0.6rem;
        overflow: hidden;
        border: 1px solid rgba(16, 62, 24, 0.14);
        background: #ffffff;
    }

    .noti-preview-item img {
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        display: block;
    }

    .noti-dialog__foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.6rem;
        padding-top: 0.9rem;
        margin-top: 0.5rem;
        border-top: 1px solid rgba(16, 62, 24, 0.08);
    }

    .noti-btn {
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

    .noti-btn--cancel {
        background: #f1f5f9;
        border-color: rgba(100, 116, 139, 0.25);
        color: #334155;
    }

    .noti-btn--cancel:hover {
        background: #e2e8f0;
    }

    .noti-btn--save {
        background: #147a2d;
        color: #ffffff;
    }

    .noti-btn--save:hover {
        background: #0f5f22;
    }

    .noti-btn--danger {
        background: #dc2626;
        color: #ffffff;
    }

    .noti-btn--danger:hover {
        background: #b91c1c;
    }

    /* Vista detalle en modal */
    .noti-view-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem 1rem;
        font-size: 0.8rem;
        color: #4f6754;
        margin-bottom: 0.9rem;
    }

    .noti-view-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 0.65rem;
        margin-bottom: 1rem;
    }

    .noti-view-gallery img {
        inline-size: 100%;
        aspect-ratio: 16 / 10;
        object-fit: cover;
        border-radius: 0.75rem;
        border: 1px solid rgba(16, 62, 24, 0.12);
    }

    .noti-view-lead {
        margin: 0 0 0.75rem;
        padding: 0.78rem 1rem;
        border-radius: 0.78rem;
        background: #f2f8f3;
        border-inline-start: 3px solid #15803d;
        font-size: 0.92rem;
        font-weight: 500;
        color: #16371d;
    }

    .noti-view-body {
        margin: 0;
        font-size: 0.92rem;
        line-height: 1.65;
        color: #213d27;
        white-space: pre-line;
    }

    .noti-swal-box {
        padding: 1.75rem 1.5rem 1.45rem;
        text-align: center;
    }

    .noti-swal-icon {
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

    .noti-swal-title {
        margin: 0 0 0.45rem;
        font-size: 1.18rem;
        font-weight: 700;
        color: #112615;
    }

    .noti-swal-msg {
        margin: 0 0 1.25rem;
        font-size: 0.9rem;
        color: #4f6454;
    }

    @media (pointer: coarse) {
        .noti-icon-btn {
            inline-size: 44px;
            block-size: 44px;
        }
    }
</style>

<div class="noti-page">
    <section class="noti-head" aria-label="Encabezado de noticias">
        <div>
            <h1 class="noti-head__title">Noticias</h1>
            <p class="noti-head__sub">Gestiona las noticias institucionales y publícalas directamente en el sitio web.</p>
        </div>

        <div class="noti-head__actions">
            <a href="{{ route('noticias') }}" target="_blank" rel="noopener noreferrer" class="noti-btn-web">
                <span>Ver en web</span>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                </svg>
            </a>

            <button
                type="button"
                id="noti-open-create-btn"
                class="noti-btn-create"
                command="show-modal"
                commandfor="noti-create-dialog"
            >
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span>Nueva noticia</span>
            </button>
        </div>
    </section>

    @php
        $hasActiveFilter = $search !== '' || $mes !== null || $anio !== null;
    @endphp

    <section class="noti-panel">
        <search>
            <div class="noti-toolbar">
                <form method="GET" action="{{ route('admin.noticias.index') }}" class="noti-search-form">
                    <div class="noti-search-box">
                        <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        <label for="noti-search-input" class="visually-hidden">Buscar noticia</label>
                        <input
                            id="noti-search-input"
                            type="search"
                            name="search"
                            value="{{ $search }}"
                            class="noti-search-input"
                            placeholder="Buscar por título, resumen o texto..."
                            autocomplete="off"
                        >
                    </div>

                    <label for="noti-filter-mes" class="visually-hidden">Filtrar por mes</label>
                    <select id="noti-filter-mes" name="mes" class="noti-select" aria-label="Filtrar por mes">
                        <option value="">Todos los meses</option>
                        @foreach($meses as $numMes => $nombreMes)
                            <option value="{{ $numMes }}" @selected((int) $mes === $numMes)>{{ $nombreMes }}</option>
                        @endforeach
                    </select>

                    <label for="noti-filter-anio" class="visually-hidden">Filtrar por año</label>
                    <select id="noti-filter-anio" name="anio" class="noti-select" aria-label="Filtrar por año">
                        <option value="">Todos los años</option>
                        @foreach($aniosDisponibles as $anioItem)
                            <option value="{{ $anioItem }}" @selected((int) $anio === $anioItem)>{{ $anioItem }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="noti-filter-btn">Filtrar</button>
                    @if($hasActiveFilter)
                        <a href="{{ route('admin.noticias.index') }}" class="noti-filter-btn noti-filter-btn--clear">Limpiar</a>
                    @endif
                </form>

                <span id="noti-count-label" class="noti-count-pill" aria-live="polite">
                    @if($hasActiveFilter)
                        {{ $noticias->total() }} {{ $noticias->total() === 1 ? 'resultado' : 'resultados' }} de {{ $totalNoticias }}
                    @else
                        {{ $totalNoticias }} {{ $totalNoticias === 1 ? 'noticia registrada' : 'noticias registradas' }}
                    @endif
                </span>
            </div>
        </search>

        <div tabindex="0" role="region" aria-labelledby="noti-table-caption" class="noti-table-wrap">
            <table class="noti-table">
                <caption id="noti-table-caption" class="visually-hidden">Listado de noticias registradas en el sistema</caption>
                <thead>
                    <tr>
                        <th scope="col">Noticia</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Imágenes</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="noti-table-body">
                    @forelse($noticias as $noti)
                        @php
                            $rutasImgs = array_values(array_filter(
                                $noti->imagenesLista(),
                                fn (string $ruta): bool => is_file(public_path('storage/' . ltrim($ruta, '/')))
                            ));
                            $urlsImgs = array_map(function ($ruta) {
                                return asset('storage/' . ltrim($ruta, '/'));
                            }, $rutasImgs);
                            $portadaUrl = $urlsImgs[0] ?? null;
                            $fechaTexto = $noti->created_at ? $noti->created_at->format('d/m/Y') : '—';

                            $payload = [
                                'id' => $noti->id,
                                'titulo' => $noti->titulo,
                                'descripcion' => $noti->descripcion,
                                'texto_noticia' => $noti->texto_noticia,
                                'creado_por' => $noti->creado_por,
                                'fecha' => $fechaTexto,
                                'imagenes' => $urlsImgs,
                                'public_url' => route('detalle_noticia', $noti->id),
                                'update_url' => route('admin.noticias.update', $noti->id),
                                'delete_url' => route('admin.noticias.destroy', $noti->id),
                            ];
                        @endphp
                        <tr data-noti-id="{{ $noti->id }}">
                            <td data-label="Noticia" class="noti-col-main">
                                <div class="noti-item-cell">
                                    <span class="noti-thumb" aria-hidden="true">
                                        @if($portadaUrl)
                                            <img src="{{ $portadaUrl }}" alt="" loading="lazy">
                                        @else
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2" />
                                                <path d="M18 14h-8" />
                                                <path d="M15 18h-5" />
                                                <path d="M10 6h8v4h-8V6Z" />
                                            </svg>
                                        @endif
                                    </span>
                                    <div class="noti-text-meta">
                                        <div class="noti-title">{{ $noti->titulo }}</div>
                                        <div class="noti-excerpt">{{ $noti->descripcion }}</div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Fecha">
                                <span class="noti-date-text">{{ $fechaTexto }}</span>
                            </td>
                            <td data-label="Imágenes">
                                <span class="noti-photos-badge">
                                    {{ count($urlsImgs) }} {{ count($urlsImgs) === 1 ? 'foto' : 'fotos' }}
                                </span>
                            </td>
                            <td data-label="Acciones" class="text-end">
                                <div class="noti-actions">
                                    <button
                                        type="button"
                                        class="noti-icon-btn noti-icon-btn--view"
                                        data-action="view"
                                        data-noticia='@json($payload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Ver noticia"
                                        aria-label="Ver {{ $noti->titulo }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        class="noti-icon-btn noti-icon-btn--edit"
                                        data-action="edit"
                                        data-noticia='@json($payload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Editar noticia"
                                        aria-label="Editar {{ $noti->titulo }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        class="noti-icon-btn noti-icon-btn--del"
                                        data-action="delete"
                                        data-noticia='@json($payload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Eliminar noticia"
                                        aria-label="Eliminar {{ $noti->titulo }}"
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
                            <td colspan="4" class="text-center py-4 text-muted">
                                {{ $hasActiveFilter ? 'No se encontraron noticias para los filtros aplicados.' : 'Aún no hay noticias registradas.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($noticias->hasPages())
            <div class="noti-pagination">
                <span class="small text-muted">
                    Mostrando {{ $noticias->firstItem() }}–{{ $noticias->lastItem() }} de {{ $noticias->total() }}
                </span>
                {{ $noticias->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </section>
</div>

<form id="noti-delete-form" method="POST" action="" class="d-none">
    @csrf
    @method('DELETE')
</form>

{{-- Modal: Ver noticia --}}
<dialog id="noti-view-dialog" class="noti-dialog noti-dialog--view" closedby="any" aria-labelledby="noti-view-title">
    <div class="noti-dialog__head">
        <h1 id="noti-view-title" class="noti-dialog__title">Detalle de noticia</h1>
        <button type="button" class="noti-dialog__close" data-dialog-close="noti-view-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="noti-dialog__body">
        <div class="noti-view-meta">
            <span id="view-noti-fecha"></span>
            <span id="view-noti-autor"></span>
        </div>

        <div id="view-noti-gallery" class="noti-view-gallery" hidden></div>

        <p id="view-noti-desc" class="noti-view-lead"></p>
        <p id="view-noti-body" class="noti-view-body"></p>

        <div class="noti-dialog__foot">
            <a id="view-noti-public-link" href="#" target="_blank" rel="noopener noreferrer" class="noti-btn noti-btn--save">
                <span>Abrir en web</span>
                <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                </svg>
            </a>
            <button type="button" class="noti-btn noti-btn--cancel" data-dialog-close="noti-view-dialog">Cerrar</button>
        </div>
    </div>
</dialog>

{{-- Modal: Crear noticia --}}
<dialog id="noti-create-dialog" class="noti-dialog" closedby="any" aria-labelledby="noti-create-title">
    <div class="noti-dialog__head">
        <h1 id="noti-create-title" class="noti-dialog__title">Crear nueva noticia</h1>
        <button type="button" class="noti-dialog__close" data-dialog-close="noti-create-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="noti-dialog__body">
        @if($errors->any() && old('_modal') === 'create')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.noticias.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="noti-field">
                <label for="create-noti-titulo">Título de la noticia</label>
                <span id="create-titulo-hint" class="noti-hint">Máximo 180 caracteres.</span>
                <input
                    id="create-noti-titulo"
                    type="text"
                    name="titulo_noticia"
                    maxlength="180"
                    class="noti-input"
                    aria-describedby="create-titulo-hint"
                    value="{{ old('_modal') === 'create' ? old('titulo_noticia') : '' }}"
                    placeholder="Ej: Jornada de siembra sostenible en Bucarelia"
                    required
                >
            </div>

            <div class="noti-field">
                <label for="create-noti-desc">Descripción breve</label>
                <span id="create-desc-hint" class="noti-hint">Resumen corto visible en las tarjetas (máximo 255 caracteres).</span>
                <textarea
                    id="create-noti-desc"
                    name="descripcion"
                    maxlength="255"
                    class="noti-textarea"
                    aria-describedby="create-desc-hint"
                    placeholder="Resume brevemente la noticia..."
                    required
                >{{ old('_modal') === 'create' ? old('descripcion') : '' }}</textarea>
            </div>

            <div class="noti-field">
                <label for="create-noti-fotos">Imágenes (Máximo 5)</label>
                <span id="create-fotos-hint" class="noti-hint">Formatos JPG, PNG, WebP o GIF (hasta 4 MB por imagen).</span>
                <div class="noti-upload-box">
                    <input
                        id="create-noti-fotos"
                        type="file"
                        name="foto_noticia[]"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp,image/gif"
                        aria-describedby="create-fotos-hint"
                        data-preview-grid="create-noti-previews"
                        multiple
                        required
                    >
                    <div id="create-noti-previews" class="noti-preview-grid" hidden></div>
                </div>
            </div>

            <div class="noti-field">
                <label for="create-noti-texto">Contenido de la noticia</label>
                <textarea
                    id="create-noti-texto"
                    name="text_noticia"
                    maxlength="10000"
                    class="noti-textarea noti-textarea--lg"
                    placeholder="Escribe el desarrollo completo de la noticia..."
                    required
                >{{ old('_modal') === 'create' ? old('text_noticia') : '' }}</textarea>
            </div>

            <div class="noti-dialog__foot">
                <button type="button" class="noti-btn noti-btn--cancel" data-dialog-close="noti-create-dialog">Cancelar</button>
                <button type="submit" class="noti-btn noti-btn--save">Publicar noticia</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Editar noticia --}}
<dialog id="noti-edit-dialog" class="noti-dialog" closedby="any" aria-labelledby="noti-edit-title">
    <div class="noti-dialog__head">
        <h1 id="noti-edit-title" class="noti-dialog__title">Editar noticia</h1>
        <button type="button" class="noti-dialog__close" data-dialog-close="noti-edit-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="noti-dialog__body">
        @if($errors->any() && old('_modal') === 'edit')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form
            id="noti-edit-form"
            method="POST"
            action="{{ old('_modal') === 'edit' && old('_noticia_id') ? route('admin.noticias.update', old('_noticia_id')) : '' }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="noti-field">
                <label for="edit-noti-titulo">Título de la noticia</label>
                <span id="edit-titulo-hint" class="noti-hint">Máximo 180 caracteres.</span>
                <input
                    id="edit-noti-titulo"
                    type="text"
                    name="titulo_noticia"
                    maxlength="180"
                    class="noti-input"
                    aria-describedby="edit-titulo-hint"
                    value="{{ old('_modal') === 'edit' ? old('titulo_noticia') : '' }}"
                    required
                >
            </div>

            <div class="noti-field">
                <label for="edit-noti-desc">Descripción breve</label>
                <span id="edit-desc-hint" class="noti-hint">Máximo 255 caracteres.</span>
                <textarea
                    id="edit-noti-desc"
                    name="descripcion"
                    maxlength="255"
                    class="noti-textarea"
                    aria-describedby="edit-desc-hint"
                    required
                >{{ old('_modal') === 'edit' ? old('descripcion') : '' }}</textarea>
            </div>

            <div class="noti-field">
                <label for="edit-noti-fotos">Reemplazar imágenes (Opcional, máximo 5)</label>
                <span id="edit-fotos-hint" class="noti-hint">Si no seleccionas archivos nuevos, se conservan las imágenes actuales.</span>
                <div class="noti-upload-box">
                    <input
                        id="edit-noti-fotos"
                        type="file"
                        name="foto_noticia[]"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp,image/gif"
                        aria-describedby="edit-fotos-hint"
                        data-preview-grid="edit-noti-previews"
                        multiple
                    >
                    <div id="edit-noti-previews" class="noti-preview-grid" hidden></div>
                </div>
            </div>

            <div class="noti-field">
                <label for="edit-noti-texto">Contenido de la noticia</label>
                <textarea
                    id="edit-noti-texto"
                    name="text_noticia"
                    maxlength="10000"
                    class="noti-textarea noti-textarea--lg"
                    required
                >{{ old('_modal') === 'edit' ? old('text_noticia') : '' }}</textarea>
            </div>

            <div class="noti-dialog__foot">
                <button type="button" class="noti-btn noti-btn--cancel" data-dialog-close="noti-edit-dialog">Cancelar</button>
                <button type="submit" class="noti-btn noti-btn--save">Guardar cambios</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Confirmación de eliminación --}}
<dialog id="noti-delete-dialog" class="noti-dialog noti-dialog--confirm" closedby="any" aria-labelledby="noti-delete-title">
    <div class="noti-swal-box">
        <div class="noti-swal-icon" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6" />
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            </svg>
        </div>
        <h1 id="noti-delete-title" class="noti-swal-title">¿Eliminar noticia?</h1>
        <p id="noti-delete-msg" class="noti-swal-msg"></p>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" class="noti-btn noti-btn--cancel" data-dialog-close="noti-delete-dialog" autofocus>Cancelar</button>
            <button type="button" id="noti-delete-accept" class="noti-btn noti-btn--danger">Sí, eliminar</button>
        </div>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tableBody = document.getElementById('noti-table-body');
        const createDialog = document.getElementById('noti-create-dialog');
        const openCreateBtn = document.getElementById('noti-open-create-btn');

        const viewDialog = document.getElementById('noti-view-dialog');
        const viewTitle = document.getElementById('noti-view-title');
        const viewFecha = document.getElementById('view-noti-fecha');
        const viewAutor = document.getElementById('view-noti-autor');
        const viewGallery = document.getElementById('view-noti-gallery');
        const viewDesc = document.getElementById('view-noti-desc');
        const viewBody = document.getElementById('view-noti-body');
        const viewPublicLink = document.getElementById('view-noti-public-link');

        const editDialog = document.getElementById('noti-edit-dialog');
        const editForm = document.getElementById('noti-edit-form');
        const editTitulo = document.getElementById('edit-noti-titulo');
        const editDesc = document.getElementById('edit-noti-desc');
        const editTexto = document.getElementById('edit-noti-texto');
        const editFotosInput = document.getElementById('edit-noti-fotos');

        const delDialog = document.getElementById('noti-delete-dialog');
        const delMsg = document.getElementById('noti-delete-msg');
        const delAccept = document.getElementById('noti-delete-accept');
        const delForm = document.getElementById('noti-delete-form');
        let pendingDeleteUrl = '';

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

        document.querySelectorAll('dialog.noti-dialog').forEach((dialog) => {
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

        const renderThumbs = (containerId, urls) => {
            const box = document.getElementById(containerId);
            if (!box) return;
            box.textContent = '';
            if (!urls || !urls.length) {
                box.hidden = true;
                return;
            }
            urls.forEach((src, i) => {
                const wrap = document.createElement('div');
                wrap.className = 'noti-preview-item';
                const img = document.createElement('img');
                img.src = src;
                img.alt = `Imagen ${i + 1}`;
                wrap.appendChild(img);
                box.appendChild(wrap);
            });
            box.hidden = false;
        };

        document.querySelectorAll('input[type="file"][data-preview-grid]').forEach((input) => {
            input.addEventListener('change', () => {
                const gridId = input.getAttribute('data-preview-grid');
                const files = Array.from(input.files || []);
                if (files.length > 5) {
                    alert('Solo puedes seleccionar un máximo de 5 imágenes por noticia.');
                    input.value = '';
                    renderThumbs(gridId, []);
                    return;
                }
                const urls = files.map((file) => URL.createObjectURL(file));
                renderThumbs(gridId, urls);
            });
        });

        tableBody?.addEventListener('click', (event) => {
            const btn = event.target instanceof Element ? event.target.closest('button[data-action]') : null;
            if (!btn) return;

            let noticia = null;
            try { noticia = JSON.parse(btn.getAttribute('data-noticia') || 'null'); } catch {}
            if (!noticia) return;

            const action = btn.getAttribute('data-action');

            if (action === 'view' && viewDialog) {
                viewTitle.textContent = noticia.titulo || 'Detalle de noticia';
                viewFecha.textContent = noticia.fecha ? `Publicado: ${noticia.fecha}` : '';
                viewAutor.textContent = noticia.creado_por ? `Autor: ${noticia.creado_por}` : '';
                viewDesc.textContent = noticia.descripcion || '';
                viewBody.textContent = noticia.texto_noticia || '';
                viewPublicLink.href = noticia.public_url || '#';

                viewGallery.textContent = '';
                const imgs = Array.isArray(noticia.imagenes) ? noticia.imagenes : [];
                if (imgs.length) {
                    imgs.forEach((src, idx) => {
                        const img = document.createElement('img');
                        img.src = src;
                        img.alt = `${noticia.titulo} - imagen ${idx + 1}`;
                        img.loading = 'lazy';
                        viewGallery.appendChild(img);
                    });
                    viewGallery.hidden = false;
                } else {
                    viewGallery.hidden = true;
                }

                viewDialog.showModal();
            } else if (action === 'edit' && editDialog) {
                editForm.action = noticia.update_url;
                editTitulo.value = noticia.titulo || '';
                editDesc.value = noticia.descripcion || '';
                editTexto.value = noticia.texto_noticia || '';
                if (editFotosInput) editFotosInput.value = '';
                renderThumbs('edit-noti-previews', Array.isArray(noticia.imagenes) ? noticia.imagenes : []);
                editDialog.showModal();
                editTitulo.focus();
            } else if (action === 'delete' && delDialog) {
                pendingDeleteUrl = noticia.delete_url;
                delMsg.textContent = `Se eliminará permanentemente la noticia "${noticia.titulo}" y sus imágenes asociadas.`;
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
        const failedNotiId = @json(old('_noticia_id'));
        if (failedModal === 'create' && createDialog) createDialog.showModal();
        if (failedModal === 'edit' && editDialog) {
            if (failedNotiId) {
                const rowBtn = tableBody?.querySelector(`tr[data-noti-id="${CSS.escape(String(failedNotiId))}"] button[data-action="edit"]`);
                if (rowBtn) {
                    try {
                        const rowNoti = JSON.parse(rowBtn.getAttribute('data-noticia') || 'null');
                        if (rowNoti && Array.isArray(rowNoti.imagenes)) {
                            renderThumbs('edit-noti-previews', rowNoti.imagenes);
                        }
                    } catch {}
                }
            }
            editDialog.showModal();
        }
    });
</script>
@endsection
