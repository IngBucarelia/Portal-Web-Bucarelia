@extends('layouts.admin')

@section('titulo', 'Documentos SGC')

@section('ContainerGlobal')
@php($puedeGestionar = auth()->user()->tienePermiso('sgc.manage'))
@php($esAdmin = (bool) auth()->user()->isAdmin())
@include('sgc.documentos._form-styles')

<style>
    .sgc-documents {
        max-width: 1440px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .sgc-documents__header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.45rem;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 1.2rem;
        background:
            radial-gradient(440px 170px at 88% 0%, rgba(134, 239, 172, .17), transparent 70%),
            linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #fff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, .5);
    }

    .sgc-documents__header-content {
        display: flex;
        align-items: center;
        gap: .9rem;
    }

    .sgc-documents__icon {
        display: grid;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 14px;
        background: rgba(255, 255, 255, .12);
        color: #dcfce7;
    }

    .sgc-documents__title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.25rem, 1.05rem + .7vw, 1.6rem);
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .sgc-documents__subtitle {
        margin: .22rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .86rem;
    }

    .sgc-documents__new,
    .sgc-documents__action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        min-height: 38px;
        padding: .5rem .75rem;
        border: 1px solid transparent;
        border-radius: .65rem;
        font: inherit;
        font-size: .8rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 140ms ease, border-color 140ms ease, color 140ms ease;
    }

    .sgc-documents__new {
        min-height: 40px;
        padding: .5rem .85rem;
        border-color: rgba(255, 255, 255, .28);
        border-radius: .72rem;
        background: rgba(255, 255, 255, .15);
        color: #fff;
        font-size: .82rem;
        transition: background-color 140ms ease, transform 140ms ease;
    }

    .sgc-documents__new:hover {
        transform: translateY(-1px);
        background: rgba(255, 255, 255, .25);
        color: #fff;
    }

    dialog.sgc-create-dialog {
        width: min(850px, calc(100vw - 1.5rem));
        max-height: calc(100dvh - 2rem);
        margin: auto;
        padding: 0;
        overflow: hidden;
        border: 1px solid #dce9df;
        border-radius: 1.1rem;
        background: #fff;
        color: #18301d;
        box-shadow: 0 28px 64px -20px rgba(5, 22, 9, .45);
    }

    dialog.sgc-create-dialog::backdrop {
        background: rgba(8, 24, 11, .56);
        backdrop-filter: blur(5px);
    }

    .sgc-create-dialog__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        background: linear-gradient(135deg, #0f3a18, #185c27);
        color: #fff;
    }

    .sgc-create-dialog__title {
        margin: 0;
        color: #fff;
        font-size: 1.08rem;
        font-weight: 700;
    }

    .sgc-create-dialog__close {
        display: inline-flex;
        width: 36px;
        height: 36px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: .65rem;
        background: rgba(255, 255, 255, .1);
        color: #fff;
        cursor: pointer;
    }

    .sgc-create-dialog__body {
        max-height: calc(100dvh - 7rem);
        overflow-y: auto;
        padding: 1.15rem 1.25rem;
    }

    .sgc-create-dialog__form {
        padding: 0;
        border: 0;
        border-radius: 0;
        box-shadow: none;
    }

    .sgc-scope-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .65rem;
    }

    .sgc-scope-option {
        display: flex;
        min-height: 78px;
        align-items: flex-start;
        gap: .65rem;
        padding: .8rem .9rem;
        border: 1px solid #dce9df;
        border-radius: .75rem;
        background: #f8fbf8;
        color: #23432b;
        cursor: pointer;
    }

    .sgc-scope-option input {
        width: 18px;
        height: 18px;
        margin: .1rem 0 0;
        accent-color: #17612c;
        flex: 0 0 auto;
    }

    .sgc-scope-option strong,
    .sgc-scope-option small {
        display: block;
    }

    .sgc-scope-option strong {
        font-size: .84rem;
    }

    .sgc-scope-option small {
        margin-top: .18rem;
        color: #68796d;
        font-size: .76rem;
        line-height: 1.4;
    }

    .sgc-create-dialog [hidden] {
        display: none !important;
    }

    .sgc-documents__toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
        padding: .85rem 1rem;
        border: 1px solid #e3ebe5;
        border-radius: .85rem;
        background: #fff;
    }

    .sgc-documents__search {
        width: min(100%, 440px);
        min-height: 42px;
        padding: .55rem .75rem;
        border: 1px solid #d2dfd5;
        border-radius: .65rem;
        color: #1b3020;
        font: inherit;
        font-size: .9rem;
    }

    .sgc-documents__search:focus {
        border-color: #3c8750;
        outline: 3px solid rgba(60, 135, 80, .14);
    }

    .sgc-documents__count {
        margin: 0;
        color: #68776b;
        font-size: .82rem;
    }

    .sgc-documents__panel {
        overflow: hidden;
        border: 1px solid #e2eae3;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 14px 28px -24px rgba(16, 48, 23, .35);
    }

    .sgc-documents__table-wrap {
        overflow-x: auto;
    }

    .sgc-documents__table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .sgc-documents__table th {
        padding: .85rem 1rem;
        border-bottom: 1px solid #e6ede7;
        background: #f7faf7;
        color: #647266;
        font-size: .69rem;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .sgc-documents__table td {
        padding: .9rem 1rem;
        border-bottom: 1px solid #edf1ed;
        color: #26382a;
        font-size: .86rem;
        vertical-align: middle;
    }

    .sgc-documents__table tbody tr:last-child td {
        border-bottom: 0;
    }

    .sgc-documents__table tr[hidden] {
        display: none !important;
    }

    .sgc-documents__table tbody tr:hover {
        background: #fbfdfb;
    }

    .sgc-documents__code {
        display: inline-flex;
        padding: .28rem .55rem;
        border-radius: .5rem;
        background: #f0f5f1;
        color: #31523a;
        font-size: .76rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .sgc-documents__name {
        display: block;
        color: #1d3823;
        font-weight: 700;
    }

    .sgc-documents__description {
        display: block;
        max-width: 520px;
        margin-top: .2rem;
        color: #718075;
        font-size: .78rem;
    }

    .sgc-documents__visibility {
        display: inline-flex;
        align-items: center;
        padding: .3rem .6rem;
        border-radius: 999px;
        background: #edf6ef;
        color: #246236;
        font-size: .73rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .sgc-documents__visibility--all {
        background: #e9f2ff;
        color: #28578b;
    }

    .sgc-documents__actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: .4rem;
    }

    .sgc-documents__action--download {
        border-color: #cfe5d4;
        background: #f1f8f2;
        color: #236137;
    }

    .sgc-documents__action--download:hover {
        background: #17612c;
        border-color: #17612c;
        color: #fff;
    }

    .sgc-documents__action--edit {
        border-color: #d7e3f4;
        background: #f2f6fc;
        color: #315b91;
    }

    .sgc-documents__action--edit:hover {
        background: #315b91;
        border-color: #315b91;
        color: #fff;
    }

    .sgc-documents__action--delete {
        border-color: #f1d8d8;
        background: #fff7f7;
        color: #a13d3d;
    }

    .sgc-documents__action--delete:hover {
        background: #b91c1c;
        border-color: #b91c1c;
        color: #fff;
    }

    .sgc-documents__empty {
        padding: 3rem 1.5rem !important;
        color: #526457 !important;
        text-align: center;
    }

    .sgc-documents__empty-title {
        margin: 0;
        color: #24422b;
        font-size: 1rem;
        font-weight: 700;
    }

    .sgc-documents__empty-text {
        margin: .35rem 0 0;
        font-size: .84rem;
    }

    dialog.sgc-delete-dialog {
        width: min(430px, calc(100vw - 1.5rem));
        margin: auto;
        padding: 0;
        border: 1px solid #e3e9e4;
        border-radius: 1rem;
        color: #18301d;
        box-shadow: 0 24px 60px -20px rgba(5, 22, 9, .45);
    }

    dialog.sgc-delete-dialog::backdrop {
        background: rgba(8, 24, 11, .55);
        backdrop-filter: blur(4px);
    }

    .sgc-delete-dialog__body {
        padding: 1.5rem;
        text-align: center;
    }

    .sgc-delete-dialog__title {
        margin: 0;
        color: #173c20;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .sgc-delete-dialog__text {
        margin: .55rem 0 1.2rem;
        color: #607365;
        font-size: .88rem;
        line-height: 1.5;
    }

    .sgc-delete-dialog__actions {
        display: flex;
        justify-content: center;
        gap: .55rem;
    }

    .sgc-delete-dialog__cancel,
    .sgc-delete-dialog__confirm {
        min-height: 40px;
        padding: .5rem .85rem;
        border: 1px solid transparent;
        border-radius: .65rem;
        font: inherit;
        font-size: .82rem;
        font-weight: 700;
        cursor: pointer;
    }

    .sgc-delete-dialog__cancel {
        border-color: #dce5de;
        background: #f5f7f5;
        color: #425348;
    }

    .sgc-delete-dialog__confirm {
        background: #b91c1c;
        color: #fff;
    }

    .sgc-delete-dialog__confirm:hover {
        background: #991b1b;
    }

    @media (max-width: 760px) {
        .sgc-documents__table thead {
            display: none;
        }

        .sgc-documents__table,
        .sgc-documents__table tbody,
        .sgc-documents__table tr,
        .sgc-documents__table td {
            display: block;
        }

        .sgc-documents__table tbody {
            padding: .75rem;
        }

        .sgc-documents__table tbody tr {
            margin-bottom: .75rem;
            border: 1px solid #e2eae3;
            border-radius: .85rem;
            background: #fff;
        }

        .sgc-documents__table tbody tr:last-child {
            margin-bottom: 0;
        }

        .sgc-documents__table td {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: .75rem;
            padding: .65rem .8rem;
        }

        .sgc-documents__table td[data-label]::before {
            content: attr(data-label);
            flex-shrink: 0;
            color: #607365;
            font-size: .68rem;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
        }

        .sgc-documents__actions {
            justify-content: flex-end;
        }
    }

    @media (max-width: 700px) {
        .sgc-documents__header {
            align-items: flex-start;
            padding: 1.05rem;
        }

        .sgc-documents__header-content {
            align-items: flex-start;
        }

        .sgc-documents__icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .sgc-documents__new {
            width: 100%;
        }

        .sgc-scope-options {
            grid-template-columns: 1fr;
        }
    }
</style>

<main class="sgc-documents">
    <header class="sgc-documents__header">
        <div class="sgc-documents__header-content">
            <span class="sgc-documents__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="8" y1="13" x2="16" y2="13" />
                    <line x1="8" y1="17" x2="16" y2="17" />
                </svg>
            </span>
            <div>
                <h1 class="sgc-documents__title">Documentos del SGC</h1>
                <p class="sgc-documents__subtitle">Consulta documentos transversales o asociados a tus procesos.</p>
            </div>
        </div>
        @if($puedeGestionar)
            <button type="button" class="sgc-documents__new" id="sgc-open-create-dialog">
                <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Cargar documento
            </button>
        @endif
    </header>

    <section class="sgc-documents__toolbar" aria-label="Buscar documentos">
        <label class="visually-hidden" for="sgc-document-search">Buscar por código, título o proceso</label>
        <input
            id="sgc-document-search"
            class="sgc-documents__search"
            type="search"
            placeholder="Buscar por código, título o proceso..."
            autocomplete="off"
        >
        <p class="sgc-documents__count" id="sgc-document-count" aria-live="polite">
            {{ $documentos->count() }} {{ $documentos->count() === 1 ? 'documento' : 'documentos' }}
        </p>
    </section>

    <section class="sgc-documents__panel" aria-label="Listado de documentos">
        @if($documentos->isNotEmpty())
            <div class="sgc-documents__table-wrap">
                <table class="sgc-documents__table">
                    <thead>
                        <tr>
                            <th scope="col">Código</th>
                            <th scope="col">Documento</th>
                            <th scope="col">Proceso</th>
                            <th scope="col">Visibilidad</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="sgc-document-rows">
                        @foreach($documentos as $documento)
                            <tr data-document-row>
                                <td data-label="Código">
                                    <span class="sgc-documents__code">{{ $documento->codigo }}</span>
                                </td>
                                <td data-label="Documento">
                                    <span class="sgc-documents__name">{{ $documento->titulo }}</span>
                                    @if($documento->descripcion)
                                        <span class="sgc-documents__description">{{ $documento->descripcion }}</span>
                                    @endif
                                </td>
                                <td data-label="Proceso">{{ $documento->proceso?->nombre ?? '—' }}</td>
                                <td data-label="Visibilidad">
                                    @if($documento->transversal)
                                        <span class="sgc-documents__visibility sgc-documents__visibility--all">Transversal · Todos</span>
                                    @else
                                        <span class="sgc-documents__visibility">Proceso asignado</span>
                                    @endif
                                </td>
                                <td data-label="Acciones">
                                    <div class="sgc-documents__actions">
                                        <a
                                            class="sgc-documents__action sgc-documents__action--download"
                                            href="{{ route('sgc.documentos.descargar', $documento) }}"
                                            title="Descargar documento"
                                        >
                                            <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                                <polyline points="7 10 12 15 17 10" />
                                                <line x1="12" y1="15" x2="12" y2="3" />
                                            </svg>
                                            Descargar
                                        </a>
                                        @if($esAdmin)
                                            <a
                                                class="sgc-documents__action sgc-documents__action--edit"
                                                href="{{ route('sgc.documentos.edit', $documento) }}"
                                                title="Editar documento"
                                            >
                                                <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 20h9" />
                                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z" />
                                                </svg>
                                                Editar
                                            </a>
                                            <button
                                                type="button"
                                                class="sgc-documents__action sgc-documents__action--delete"
                                                data-delete-document
                                                data-delete-url="{{ route('sgc.documentos.destroy', $documento) }}"
                                                data-document-title="{{ $documento->titulo }}"
                                            >
                                                <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <polyline points="3 6 5 6 21 6" />
                                                    <path d="M19 6l-1 14H6L5 6" />
                                                    <path d="M10 11v6M14 11v6" />
                                                    <path d="M9 6V4h6v2" />
                                                </svg>
                                                Eliminar
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr id="sgc-document-no-results" hidden>
                            <td colspan="5" class="sgc-documents__empty">
                                <p class="sgc-documents__empty-title">No encontramos documentos</p>
                                <p class="sgc-documents__empty-text">Prueba con otro código, título o proceso.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <div class="sgc-documents__empty">
                <p class="sgc-documents__empty-title">No hay documentos para mostrar</p>
                <p class="sgc-documents__empty-text">Los documentos de tus procesos y los transversales aparecerán aquí.</p>
            </div>
        @endif
    </section>
</main>

@if($puedeGestionar)
    <dialog id="sgc-create-dialog" class="sgc-create-dialog" aria-labelledby="sgc-create-title">
        <div class="sgc-create-dialog__header">
            <h2 class="sgc-create-dialog__title" id="sgc-create-title">Cargar documento del SGC</h2>
            <button type="button" class="sgc-create-dialog__close" data-close-create aria-label="Cerrar ventana">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>
        <div class="sgc-create-dialog__body">
            @if($errors->any() && old('_modal') === 'create')
                <div class="alert alert-danger" role="alert">
                    <strong>Revisa la información:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form
                class="sgc-form-card sgc-create-dialog__form"
                method="POST"
                action="{{ route('sgc.documentos.store') }}"
                enctype="multipart/form-data"
            >
                @csrf
                <input type="hidden" name="_modal" value="create">

                <div class="sgc-form-grid">
                    <fieldset class="sgc-form-field sgc-form-field--full border-0 p-0">
                        <legend class="sgc-form-label">¿Cómo debe compartirse este documento?</legend>
                        <div class="sgc-scope-options">
                            <label class="sgc-scope-option">
                                <input
                                    type="radio"
                                    name="transversal"
                                    value="1"
                                    required
                                    @checked((string) old('transversal') === '1')
                                >
                                <span>
                                    <strong>Transversal</strong>
                                    <small>Visible para todos los usuarios con acceso al SGC.</small>
                                </span>
                            </label>
                            <label class="sgc-scope-option">
                                <input
                                    type="radio"
                                    name="transversal"
                                    value="0"
                                    required
                                    @checked((string) old('transversal') === '0')
                                >
                                <span>
                                    <strong>De un proceso</strong>
                                    <small>Visible solo para usuarios asociados al proceso.</small>
                                </span>
                            </label>
                        </div>
                        @error('transversal')<span class="sgc-form-error">{{ $message }}</span>@enderror
                    </fieldset>

                    <div class="sgc-form-field sgc-form-field--full" id="sgc-create-process-field">
                        <label class="sgc-form-label" for="sgc-create-process">Proceso</label>
                        <select
                            class="sgc-form-control"
                            id="sgc-create-process"
                            name="proceso_id"
                            data-create-process
                            required
                        >
                            <option value="">Selecciona un proceso</option>
                            @foreach($procesos as $proceso)
                                <option value="{{ $proceso->id }}" @selected((string) old('proceso_id') === (string) $proceso->id)>
                                    {{ $proceso->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('proceso_id')<span class="sgc-form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="sgc-form-field">
                        <label class="sgc-form-label" for="sgc-create-code">Código</label>
                        <input
                            class="sgc-form-control"
                            id="sgc-create-code"
                            name="codigo"
                            type="text"
                            value="{{ old('_modal') === 'create' ? old('codigo') : '' }}"
                            placeholder="Ej. SGC-PR-001"
                            maxlength="255"
                            required
                        >
                        @error('codigo')<span class="sgc-form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="sgc-form-field">
                        <label class="sgc-form-label" for="sgc-create-title-input">Título</label>
                        <input
                            class="sgc-form-control"
                            id="sgc-create-title-input"
                            name="titulo"
                            type="text"
                            value="{{ old('_modal') === 'create' ? old('titulo') : '' }}"
                            placeholder="Nombre del documento"
                            maxlength="255"
                            required
                        >
                        @error('titulo')<span class="sgc-form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="sgc-form-field sgc-form-field--full">
                        <label class="sgc-form-label" for="sgc-create-description">Descripción (opcional)</label>
                        <textarea
                            class="sgc-form-control"
                            id="sgc-create-description"
                            name="descripcion"
                            rows="3"
                            placeholder="Agrega un resumen que ayude a identificar el documento."
                        >{{ old('_modal') === 'create' ? old('descripcion') : '' }}</textarea>
                        @error('descripcion')<span class="sgc-form-error">{{ $message }}</span>@enderror
                    </div>

                    <div class="sgc-form-field sgc-form-field--full">
                        <label class="sgc-form-label" for="sgc-create-file">Archivo adjunto</label>
                        <input
                            class="sgc-form-control"
                            id="sgc-create-file"
                            name="archivo"
                            type="file"
                            required
                        >
                        <p class="sgc-form-help">Se permiten documentos, hojas de cálculo, presentaciones, imágenes, videos y otros formatos. Tamaño máximo: 200 MB.</p>
                        @error('archivo')<span class="sgc-form-error">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="sgc-form-actions">
                    <button class="sgc-form-button sgc-form-button--cancel" type="button" data-close-create>Cancelar</button>
                    <button class="sgc-form-button sgc-form-button--primary" type="submit">Guardar documento</button>
                </div>
            </form>
        </div>
    </dialog>

    <dialog id="sgc-delete-dialog" class="sgc-delete-dialog" aria-labelledby="sgc-delete-title">
        <form id="sgc-delete-form" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="sgc-delete-dialog__body">
                <h2 class="sgc-delete-dialog__title" id="sgc-delete-title">¿Eliminar documento?</h2>
                <p class="sgc-delete-dialog__text">
                    Se eliminará <strong id="sgc-delete-document-name"></strong>. Esta acción no se puede deshacer.
                </p>
                <div class="sgc-delete-dialog__actions">
                    <button type="button" class="sgc-delete-dialog__cancel" data-close-delete>Cancelar</button>
                    <button type="submit" class="sgc-delete-dialog__confirm">Sí, eliminar</button>
                </div>
            </div>
        </form>
    </dialog>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const createDialog = document.getElementById('sgc-create-dialog');
    const openCreateButton = document.getElementById('sgc-open-create-dialog');
    const createProcessField = document.getElementById('sgc-create-process-field');
    const createProcessSelect = document.querySelector('[data-create-process]');
    const transversalOptions = Array.from(document.querySelectorAll('input[name="transversal"]'));

    if (createDialog && openCreateButton) {
        openCreateButton.addEventListener('click', function () {
            createDialog.showModal();
        });

        document.querySelectorAll('[data-close-create]').forEach(function (button) {
            button.addEventListener('click', function () {
                createDialog.close();
            });
        });

        const updateCreateProcessField = function () {
            const selectedOption = transversalOptions.find(function (option) {
                return option.checked;
            });
            const isTransversal = selectedOption && selectedOption.value === '1';

            if (createProcessField) createProcessField.hidden = Boolean(isTransversal);
            if (createProcessSelect) {
                createProcessSelect.disabled = Boolean(isTransversal);
                createProcessSelect.required = !isTransversal;
                if (isTransversal) createProcessSelect.value = '';
            }
        };

        transversalOptions.forEach(function (option) {
            option.addEventListener('change', updateCreateProcessField);
        });
        updateCreateProcessField();

        if (@json(old('_modal') === 'create')) {
            createDialog.showModal();
        }
    }

    const search = document.getElementById('sgc-document-search');
    const rows = Array.from(document.querySelectorAll('[data-document-row]'));
    const emptyRow = document.getElementById('sgc-document-no-results');
    const count = document.getElementById('sgc-document-count');

    if (search && rows.length) {
        search.addEventListener('input', function () {
            const term = this.value.trim().toLocaleLowerCase();
            let visible = 0;

            rows.forEach(function (row) {
                const matches = row.textContent.toLocaleLowerCase().includes(term);
                row.hidden = !matches;
                if (matches) visible++;
            });

            if (emptyRow) emptyRow.hidden = visible > 0;
            if (count) count.textContent = `${visible} ${visible === 1 ? 'documento' : 'documentos'}`;
        });
    }

    const deleteDialog = document.getElementById('sgc-delete-dialog');
    const deleteForm = document.getElementById('sgc-delete-form');
    const deleteName = document.getElementById('sgc-delete-document-name');

    document.addEventListener('click', function (event) {
        const deleteButton = event.target instanceof Element ? event.target.closest('[data-delete-document]') : null;
        if (deleteButton && deleteDialog && deleteForm && deleteName) {
            deleteForm.action = deleteButton.dataset.deleteUrl;
            deleteName.textContent = deleteButton.dataset.documentTitle || 'este documento';
            deleteDialog.showModal();
        }

        if (event.target instanceof Element && event.target.closest('[data-close-delete]') && deleteDialog) {
            deleteDialog.close();
        }
    });
});
</script>
@endsection
