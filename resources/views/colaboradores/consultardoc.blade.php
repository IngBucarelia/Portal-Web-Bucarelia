@extends('layouts.admin')

@section('meta_description', 'Consulta y administración de documentos, políticas y circulares internas.')
@section('titulo', 'Documentos')

@section('ContainerGlobal')
@php
    $canManageDocs = auth()->user()?->tienePermiso('documentos.manage') ?? false;
    $areasDocumento = [
        'Agronómico ing',
        'Agronómico general',
        'Contabilidad',
        'Nomina y contratación',
        'Servicios generales',
        'Selección y formación',
        'Bienestar social',
        'Comunicaciones',
        'SST',
        'Sistemas',
        'Gestión Humana',
        'Compra de Frutos',
        'Compra General',
        'Almacén',
        'Planta ing',
        'Asistentes Planta',
        'todas',
    ];
@endphp

<style>
    .docs-page {
        max-width: 1360px;
        margin: 0 auto;
        display: grid;
        gap: 1.25rem;
        padding: 1.25rem;
    }

    .docs-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.5rem;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 1.25rem;
        color: #fff;
        background: linear-gradient(130deg, #0d3216, #17612c 68%, #0c2b13);
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, .55);
    }

    .docs-header h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.45rem, 1.15rem + 1vw, 2rem);
        font-weight: 700;
        letter-spacing: -.025em;
    }

    .docs-header p {
        margin: .35rem 0 0;
        color: rgba(255, 255, 255, .8);
    }

    .docs-create-actions {
        display: flex;
        flex-wrap: wrap;
        gap: .6rem;
    }

    .docs-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        min-height: 42px;
        padding: .6rem .95rem;
        border: 1px solid #146c2a;
        border-radius: .75rem;
        background: #146c2a;
        color: #fff !important;
        font: inherit;
        font-size: .9rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background-color .15s ease, transform .15s ease;
    }

    .docs-btn-primary:hover,
    .docs-btn-primary:focus-visible {
        border-color: #17612c;
        background: #17612c;
        color: #fff !important;
        transform: translateY(-1px);
    }

    .docs-btn-primary > span {
        color: #ffffff !important;
        font-size: inherit;
    }

    .docs-btn-primary > svg {
        color: #ffffff !important;
        flex: 0 0 auto;
    }

    .docs-btn-primary:focus-visible,
    .docs-search input:focus-visible,
    .docs-dialog input:focus-visible,
    .docs-dialog select:focus-visible {
        outline: 2px solid #70b77d;
        outline-offset: 2px;
    }

    .docs-alert {
        padding: .9rem 1rem;
        border: 1px solid #a7d8b0;
        border-radius: .8rem;
        background: #effaf1;
        color: #155724;
    }

    .docs-panel {
        overflow: hidden;
        border: 1px solid rgba(16, 62, 24, .1);
        border-radius: 1.15rem;
        background: #fff;
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, .24);
    }

    .docs-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .8rem;
        padding: 1rem 1.15rem;
        border-bottom: 1px solid rgba(16, 62, 24, .08);
        background: #f7faf7;
    }

    .docs-toolbar h2 {
        margin: 0;
        color: #17381e;
        font-size: 1rem;
        font-weight: 700;
    }

    .docs-search {
        display: flex;
        flex: 1 1 280px;
        justify-content: flex-end;
        gap: .5rem;
        max-width: 490px;
    }

    .docs-search input {
        width: 100%;
        min-height: 42px;
        padding: .55rem .8rem;
        border: 1px solid rgba(16, 62, 24, .18);
        border-radius: .7rem;
        color: #122616;
        background: #fff;
    }

    .docs-table-wrap {
        overflow-x: auto;
    }

    .docs-table {
        width: 100%;
        min-width: 820px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .docs-table th {
        padding: .85rem 1rem;
        border-bottom: 1px solid rgba(16, 62, 24, .12);
        background: #f2f7f3;
        color: #38533d;
        font-size: .74rem;
        font-weight: 700;
        letter-spacing: .045em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .docs-table td {
        padding: .95rem 1rem;
        border-bottom: 1px solid rgba(16, 62, 24, .07);
        color: #203b26;
        vertical-align: middle;
    }

    .docs-table tbody tr:hover {
        background: #f8fcf8;
    }

    .docs-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .docs-title {
        display: block;
        color: #132d19;
        font-weight: 700;
    }

    .docs-file-name {
        display: block;
        max-width: 310px;
        overflow: hidden;
        margin-top: .2rem;
        color: #617665;
        font-size: .78rem;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .docs-type {
        display: inline-flex;
        align-items: center;
        padding: .3rem .6rem;
        border-radius: 999px;
        font-size: .78rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .docs-type--documento {
        background: #eaf2ff;
        color: #244f8e;
    }

    .docs-type--politica {
        background: #f2edff;
        color: #5e3d8e;
    }

    .docs-type--circular {
        background: #fff4df;
        color: #80540a;
    }

    .docs-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: .42rem;
    }

    .vac-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 38px;
        block-size: 38px;
        flex: 0 0 38px;
        border: 1px solid transparent;
        border-radius: .72rem;
        background: #fff;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 140ms ease, color 140ms ease, transform 140ms ease;
    }

    .vac-icon-btn:hover {
        transform: translateY(-1px);
    }

    .vac-icon-btn--view {
        border-color: rgba(17, 122, 44, .22);
        background: #eaf5ed;
        color: #0e6624;
    }

    .vac-icon-btn--view:hover {
        background: #147a2d;
        color: #ffffff;
    }

    .vac-icon-btn--edit {
        border-color: rgba(202, 138, 4, .25);
        background: #fef9c3;
        color: #854d0e;
    }

    .vac-icon-btn--edit:hover {
        background: #ca8a04;
        color: #ffffff;
    }

    .docs-icon-btn--delete {
        border-color: rgba(220, 38, 38, .2);
        background: #fef2f2;
        color: #b91c1c;
    }

    .docs-icon-btn--delete:hover {
        background: #dc2626;
        color: #ffffff;
    }

    .vac-icon-btn:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .docs-empty {
        padding: 3rem 1rem !important;
        color: #5e7462 !important;
        text-align: center;
    }

    .docs-pagination {
        display: flex;
        justify-content: center;
        padding: 1rem;
        border-top: 1px solid rgba(16, 62, 24, .07);
    }

    dialog.docs-dialog {
        width: min(620px, calc(100vw - 1.25rem));
        max-height: min(90dvh, 820px);
        margin: auto;
        padding: 0;
        overflow: auto;
        border: 1px solid rgba(16, 62, 24, .16);
        border-radius: 1.1rem;
        background: #fff;
        color: #172d1c;
        box-shadow: 0 28px 60px -18px rgba(6, 26, 10, .45);
    }

    dialog.docs-dialog::backdrop {
        background: rgba(7, 25, 11, .62);
        backdrop-filter: blur(3px);
    }

    .docs-dialog-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        color: #fff;
        background: linear-gradient(130deg, #0d3216, #17612c);
    }

    .docs-dialog-head h2 {
        margin: 0;
        color: #fff;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .docs-dialog-close {
        display: inline-grid;
        width: 36px;
        height: 36px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .3);
        border-radius: .65rem;
        background: transparent;
        color: #fff;
        font-size: 1.35rem;
        cursor: pointer;
    }

    .docs-dialog-body {
        display: grid;
        gap: 1rem;
        padding: 1.25rem;
    }

    .docs-field {
        display: grid;
        gap: .4rem;
    }

    .docs-field label {
        color: #25432c;
        font-size: .9rem;
        font-weight: 700;
    }

    .docs-field input,
    .docs-field select {
        width: 100%;
        min-height: 44px;
        padding: .6rem .75rem;
        border: 1px solid rgba(16, 62, 24, .2);
        border-radius: .65rem;
        background: #fff;
        color: #122616;
    }

    .docs-field input[type="file"] {
        padding: .45rem;
    }

    .docs-help {
        margin: 0;
        color: #5d7462;
        font-size: .8rem;
        line-height: 1.45;
    }

    .docs-dialog-actions {
        display: flex;
        justify-content: flex-end;
        gap: .6rem;
        padding-top: .35rem;
    }

    .docs-cancel {
        min-height: 42px;
        padding: .55rem .9rem;
        border: 1px solid #cbd5ce;
        border-radius: .7rem;
        background: #fff;
        color: #314b37;
        font: inherit;
        font-weight: 600;
        cursor: pointer;
    }

    @media (max-width: 680px) {
        .docs-page {
            padding: .75rem;
        }

        .docs-header {
            align-items: stretch;
            padding: 1.15rem;
        }

        .docs-create-actions {
            display: grid;
            grid-template-columns: 1fr;
        }

        .docs-create-actions .docs-btn-primary {
            width: 100%;
        }

        .docs-toolbar {
            align-items: stretch;
        }

        .docs-search {
            max-width: none;
        }
    }
</style>

<main class="docs-page">
    <header class="docs-header">
        <div>
            <h1>Documentos</h1>
            <p>Consulta, organiza y administra documentos, políticas y circulares.</p>
        </div>
        @if($canManageDocs)
            <div class="docs-create-actions" aria-label="Crear contenido">
                <button class="docs-btn-primary" type="button" data-open-dialog="modal-documento">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Nuevo documento</span>
                </button>
                <button class="docs-btn-primary" type="button" data-open-dialog="modal-politica">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 3 4 7v5c0 5 3.4 8 8 9 4.6-1 8-4 8-9V7l-8-4Z" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                    <span>Nueva política</span>
                </button>
                <button class="docs-btn-primary" type="button" data-open-dialog="modal-circular">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 5h16v14H4zM8 9h8M8 13h8M8 17h5" />
                    </svg>
                    <span>Nueva circular</span>
                </button>
            </div>
        @endif
    </header>

    @if(session('success'))
        <div class="docs-alert" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="docs-alert" role="alert">
            <strong>No se pudo guardar la información.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="docs-panel" aria-labelledby="docs-table-title">
        <div class="docs-toolbar">
            <h2 id="docs-table-title">Documentos y publicaciones</h2>
            <form class="docs-search" method="GET" action="{{ route('consultaDoc') }}">
                <label class="visually-hidden" for="buscar-documento">Buscar documentos</label>
                <input id="buscar-documento" type="search" name="buscar" value="{{ request('buscar') }}"
                       placeholder="Buscar por nombre, categoría o área">
                <button class="docs-btn-primary" type="submit"><span>Buscar</span></button>
            </form>
        </div>

        <div class="docs-table-wrap">
            <table class="docs-table">
                <thead>
                    <tr>
                        <th scope="col">Tipo</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Categoría / área</th>
                        <th scope="col">Fecha</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        @php
                            $typeClass = match($item->tipo) {
                                'Política' => 'politica',
                                'Circular' => 'circular',
                                default => 'documento',
                            };
                            $itemActions = [
                                'id' => $item->id,
                                'tipo' => $item->tipo,
                                'titulo' => $item->titulo,
                                'categoria' => $item->categoria,
                                'area' => $item->area,
                                'update_url' => $item->tipo === 'Circular'
                                    ? route('circular.update', $item->id)
                                    : route('updateDocumentos'),
                                'delete_url' => $item->tipo === 'Circular'
                                    ? route('circular.destroy', $item->id)
                                    : route('eliminar_formato', $item->id),
                            ];
                        @endphp
                        <tr>
                            <td><span class="docs-type docs-type--{{ $typeClass }}">{{ $item->tipo }}</span></td>
                            <td>
                                <span class="docs-title">{{ $item->titulo }}</span>
                                <span class="docs-file-name">{{ $item->archivo_nombre ?: 'Archivo no disponible' }}</span>
                            </td>
                            <td>
                                <span class="docs-title">{{ $item->categoria ?: 'Sin categoría' }}</span>
                                <span class="docs-file-name">{{ $item->area }}</span>
                            </td>
                            <td>{{ optional($item->fecha)->format('d/m/Y') ?? '—' }}</td>
                            <td>
                                <div class="docs-actions">
                                @if($item->archivo_url)
                                <a class="vac-icon-btn vac-icon-btn--view" href="{{ $item->archivo_url }}" target="_blank"
                                   rel="noopener noreferrer" title="Ver archivo" aria-label="Ver {{ $item->titulo }}">
                                    <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </a>
                                @endif
                                @if($canManageDocs)
                                    <button class="vac-icon-btn vac-icon-btn--edit" type="button"
                                            data-edit-item='@json($itemActions, JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_TAG | JSON_HEX_QUOT)'
                                            title="Actualizar" aria-label="Actualizar {{ $item->titulo }}">
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </button>
                                    <button class="vac-icon-btn docs-icon-btn--delete" type="button"
                                            data-delete-url="{{ $itemActions['delete_url'] }}"
                                            data-delete-title="{{ $item->titulo }}"
                                            title="Eliminar" aria-label="Eliminar {{ $item->titulo }}">
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        </svg>
                                    </button>
                                @endif
                                @if(!$item->archivo_url)
                                    <span class="docs-file-name">Archivo no disponible</span>
                                @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="docs-empty" colspan="5">No hay documentos ni circulares para mostrar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($items->hasPages())
            <div class="docs-pagination">{{ $items->links('pagination::bootstrap-5') }}</div>
        @endif
    </section>
</main>

@if($canManageDocs)
    <dialog class="docs-dialog" id="modal-documento" aria-labelledby="modal-documento-title">
        <div class="docs-dialog-head">
            <h2 id="modal-documento-title">Nuevo documento</h2>
            <button class="docs-dialog-close" type="button" data-close-dialog aria-label="Cerrar">×</button>
        </div>
        <form action="{{ route('agregarDocumento') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="tipo" value="documento">
            <input type="hidden" name="_modal" value="documento">
            <div class="docs-dialog-body">
                <div class="docs-field">
                    <label for="documento-titulo">Nombre del documento</label>
                    <input id="documento-titulo" name="documentos[0][titulo]" value="{{ old('documentos.0.titulo') }}"
                           maxlength="200" required>
                </div>
                <div class="docs-field">
                    <label for="documento-carpeta">Categoría o carpeta</label>
                    <input id="documento-carpeta" name="documentos[0][carpeta]" value="{{ old('documentos.0.carpeta') }}"
                           maxlength="200" placeholder="Ej. Formatos">
                </div>
                <div class="docs-field">
                    <label for="documento-area">Área responsable</label>
                    <select id="documento-area" name="documentos[0][area]" required>
                        <option value="">Selecciona un área</option>
                        @foreach($areasDocumento as $area)
                            <option value="{{ $area }}" @selected(old('documentos.0.area') === $area)>
                                {{ $area === 'todas' ? 'Todas las áreas' : $area }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="docs-field">
                    <label for="documento-archivo">Archivo del documento</label>
                    <input id="documento-archivo" type="file" name="documentos[0][archivo]" accept=".pdf,application/pdf" required>
                    <p class="docs-help">Solo PDF. Tamaño máximo: 20 MB.</p>
                </div>
                <div class="docs-dialog-actions">
                    <button class="docs-cancel" type="button" data-close-dialog>Cancelar</button>
                    <button class="docs-btn-primary" type="submit"><span>Guardar documento</span></button>
                </div>
            </div>
        </form>
    </dialog>

    <dialog class="docs-dialog" id="modal-politica" aria-labelledby="modal-politica-title">
        <div class="docs-dialog-head">
            <h2 id="modal-politica-title">Nueva política</h2>
            <button class="docs-dialog-close" type="button" data-close-dialog aria-label="Cerrar">×</button>
        </div>
        <form action="{{ route('agregarDocumento') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="tipo" value="politica">
            <input type="hidden" name="_modal" value="politica">
            <input type="hidden" name="documentos[0][carpeta]" value="Políticas">
            <div class="docs-dialog-body">
                <div class="docs-field">
                    <label for="politica-titulo">Nombre de la política</label>
                    <input id="politica-titulo" name="documentos[0][titulo]" value="{{ old('documentos.0.titulo') }}"
                           maxlength="200" required>
                </div>
                <div class="docs-field">
                    <label for="politica-area">Área responsable</label>
                    <select id="politica-area" name="documentos[0][area]" required>
                        <option value="">Selecciona un área</option>
                        @foreach($areasDocumento as $area)
                            <option value="{{ $area }}" @selected(old('documentos.0.area') === $area)>
                                {{ $area === 'todas' ? 'Todas las áreas' : $area }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="docs-field">
                    <label for="politica-archivo">Archivo de la política</label>
                    <input id="politica-archivo" type="file" name="documentos[0][archivo]" accept=".pdf,application/pdf" required>
                    <p class="docs-help">Solo PDF. Tamaño máximo: 20 MB.</p>
                </div>
                <div class="docs-field">
                    <label for="politica-imagen">Imagen representativa</label>
                    <input id="politica-imagen" type="file" name="documentos[0][pantallazo]"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                    <p class="docs-help">JPG, PNG o WEBP. Tamaño máximo: 5 MB.</p>
                </div>
                <div class="docs-dialog-actions">
                    <button class="docs-cancel" type="button" data-close-dialog>Cancelar</button>
                    <button class="docs-btn-primary" type="submit"><span>Guardar política</span></button>
                </div>
            </div>
        </form>
    </dialog>

    <dialog class="docs-dialog" id="modal-circular" aria-labelledby="modal-circular-title">
        <div class="docs-dialog-head">
            <h2 id="modal-circular-title">Nueva circular</h2>
            <button class="docs-dialog-close" type="button" data-close-dialog aria-label="Cerrar">×</button>
        </div>
        <form action="{{ route('circular.agregar') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_modal" value="circular">
            <div class="docs-dialog-body">
                <div class="docs-field">
                    <label for="circular-tema">Tema de la circular</label>
                    <input id="circular-tema" name="tema" value="{{ old('tema') }}" maxlength="255" required>
                </div>
                <div class="docs-field">
                    <label for="circular-archivo">Archivo de la circular</label>
                    <input id="circular-archivo" type="file" name="documento" accept=".pdf,application/pdf" required>
                    <p class="docs-help">Solo PDF. Tamaño máximo: 20 MB.</p>
                </div>
                <div class="docs-dialog-actions">
                    <button class="docs-cancel" type="button" data-close-dialog>Cancelar</button>
                    <button class="docs-btn-primary" type="submit"><span>Guardar circular</span></button>
                </div>
            </div>
        </form>
    </dialog>

    <dialog class="docs-dialog" id="modal-editar-documento" aria-labelledby="modal-editar-documento-title">
        <div class="docs-dialog-head">
            <h2 id="modal-editar-documento-title">Actualizar documento</h2>
            <button class="docs-dialog-close" type="button" data-close-dialog aria-label="Cerrar">×</button>
        </div>
        <form id="form-editar-documento" action="{{ route('updateDocumentos') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input id="editar-documento-id" type="hidden" name="id">
            <div class="docs-dialog-body">
                <div id="editar-documento-error" class="docs-alert" role="alert" hidden></div>
                <div class="docs-field">
                    <label for="editar-documento-titulo">Nombre</label>
                    <input id="editar-documento-titulo" name="titulo" maxlength="200" required>
                </div>
                <div class="docs-field">
                    <label for="editar-documento-categoria">Categoría o carpeta</label>
                    <input id="editar-documento-categoria" name="carpeta" maxlength="200" required>
                </div>
                <div class="docs-field">
                    <label for="editar-documento-area">Área responsable</label>
                    <input id="editar-documento-area" name="area" maxlength="120" required>
                </div>
                <div class="docs-field">
                    <label for="editar-documento-archivo">Reemplazar archivo (opcional)</label>
                    <input id="editar-documento-archivo" type="file" name="nuevo_documento" accept=".pdf,application/pdf">
                    <p class="docs-help">Si seleccionas un archivo, debe ser PDF y no superar los 20 MB.</p>
                </div>
                <div class="docs-dialog-actions">
                    <button class="docs-cancel" type="button" data-close-dialog>Cancelar</button>
                    <button class="docs-btn-primary" type="submit"><span>Guardar cambios</span></button>
                </div>
            </div>
        </form>
    </dialog>

    <dialog class="docs-dialog" id="modal-editar-circular" aria-labelledby="modal-editar-circular-title">
        <div class="docs-dialog-head">
            <h2 id="modal-editar-circular-title">Actualizar circular</h2>
            <button class="docs-dialog-close" type="button" data-close-dialog aria-label="Cerrar">×</button>
        </div>
        <form id="form-editar-circular" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="docs-dialog-body">
                <div id="editar-circular-error" class="docs-alert" role="alert" hidden></div>
                <div class="docs-field">
                    <label for="editar-circular-tema">Tema de la circular</label>
                    <input id="editar-circular-tema" name="tema" maxlength="255" required>
                </div>
                <div class="docs-field">
                    <label for="editar-circular-archivo">Reemplazar archivo (opcional)</label>
                    <input id="editar-circular-archivo" type="file" name="documento" accept=".pdf,application/pdf">
                    <p class="docs-help">Si seleccionas un archivo, debe ser PDF y no superar los 20 MB.</p>
                </div>
                <div class="docs-dialog-actions">
                    <button class="docs-cancel" type="button" data-close-dialog>Cancelar</button>
                    <button class="docs-btn-primary" type="submit"><span>Guardar cambios</span></button>
                </div>
            </div>
        </form>
    </dialog>
@endif

<script>
    (() => {
        const openButtons = document.querySelectorAll('[data-open-dialog]');
        const closeButtons = document.querySelectorAll('[data-close-dialog]');

        openButtons.forEach((button) => {
            button.addEventListener('click', () => {
                document.getElementById(button.dataset.openDialog)?.showModal();
            });
        });

        closeButtons.forEach((button) => {
            button.addEventListener('click', () => button.closest('dialog')?.close());
        });

        document.querySelectorAll('.docs-dialog').forEach((dialog) => {
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) dialog.close();
            });
        });

        document.addEventListener('click', (event) => {
            const button = event.target instanceof Element
                ? event.target.closest('button[data-edit-item]')
                : null;
            if (!button) return;

            const item = JSON.parse(button.dataset.editItem || '{}');
            if (item.tipo === 'Circular') {
                const form = document.getElementById('form-editar-circular');
                form.action = item.update_url;
                document.getElementById('editar-circular-tema').value = item.titulo || '';
                document.getElementById('editar-circular-archivo').value = '';
                document.getElementById('editar-circular-error').hidden = true;
                document.getElementById('modal-editar-circular').showModal();
                return;
            }

            const categoryInput = document.getElementById('editar-documento-categoria');
            categoryInput.value = item.categoria || '';
            categoryInput.readOnly = item.tipo === 'Política';
            document.getElementById('editar-documento-id').value = item.id;
            document.getElementById('editar-documento-titulo').value = item.titulo || '';
            document.getElementById('editar-documento-area').value = item.area || '';
            document.getElementById('editar-documento-archivo').value = '';
            document.getElementById('editar-documento-error').hidden = true;
            document.getElementById('modal-editar-documento').showModal();
        });

        const submitEditForm = (formId, errorId) => {
            const form = document.getElementById(formId);
            const errorBox = document.getElementById(errorId);
            if (!form || !errorBox) return;

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                errorBox.hidden = true;

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: new FormData(form),
                    });
                    const result = await response.json().catch(() => ({}));
                    if (!response.ok || result.success === false) {
                        const validationMessage = result.errors
                            ? Object.values(result.errors).flat().join(' ')
                            : '';
                        throw new Error(validationMessage || result.message || 'No se pudieron guardar los cambios.');
                    }

                    window.location.reload();
                } catch (error) {
                    errorBox.textContent = error.message;
                    errorBox.hidden = false;
                }
            });
        };

        submitEditForm('form-editar-documento', 'editar-documento-error');
        submitEditForm('form-editar-circular', 'editar-circular-error');

        document.addEventListener('click', async (event) => {
            const button = event.target instanceof Element
                ? event.target.closest('button[data-delete-url]')
                : null;
            if (!button) return;
            if (!window.confirm(`¿Eliminar "${button.dataset.deleteTitle}"? Esta acción no se puede deshacer.`)) return;

            try {
                const response = await fetch(button.dataset.deleteUrl, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                });
                const result = await response.json().catch(() => ({}));
                if (!response.ok || (result.success !== true && result.alerta !== true)) {
                    throw new Error(result.message || 'No se pudo eliminar el registro.');
                }

                window.location.reload();
            } catch (error) {
                window.alert(error.message);
            }
        });

        @if($errors->any() || request()->filled('modal'))
            const modalAfterValidation = @json(old('_modal', request('modal')));
            const modalByType = { documento: 'modal-documento', politica: 'modal-politica', circular: 'modal-circular' };
            const modalId = modalByType[modalAfterValidation];
            if (modalId) document.getElementById(modalId)?.showModal();
        @endif
    })();
</script>
@endsection
