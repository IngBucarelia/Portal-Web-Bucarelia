@extends('layouts.admin')

@section('meta_description', 'Administración del catálogo de productos mostrados en el sitio web público de Bucarelia.')

@section('titulo', 'Administrar Productos')

@section('ContainerGlobal')
<style>
    .prod-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .prod-head {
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

    .prod-head__title {
        margin: 0;
        font-size: clamp(1.25rem, 1.05rem + 0.75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .prod-head__sub {
        margin: 0.22rem 0 0;
        font-size: 0.875rem;
        color: rgba(226, 246, 230, 0.86);
    }

    .prod-btn-create {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 150ms ease, transform 150ms ease;
    }

    .prod-btn-create:hover {
        background: rgba(255, 255, 255, 0.26);
        transform: translateY(-1px);
    }

    .prod-panel {
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, 0.24);
        overflow: clip;
    }

    .prod-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.15rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.08);
        background: rgba(244, 249, 245, 0.65);
    }

    .prod-search-box {
        position: relative;
        flex: 1 1 260px;
        display: flex;
        align-items: center;
    }

    .prod-search-box svg {
        position: absolute;
        inset-inline-start: 0.85rem;
        color: #55705a;
        pointer-events: none;
    }

    .prod-search-input {
        inline-size: 100%;
        min-block-size: 42px;
        padding: 0.48rem 0.9rem 0.48rem 2.45rem;
        border-radius: 0.78rem;
        border: 1px solid rgba(16, 62, 24, 0.18);
        background: #ffffff;
        color: #112615;
        font-size: max(0.9rem, 1em);
    }

    .prod-search-input:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .prod-count-pill {
        margin-inline-start: auto;
        font-size: 0.8rem;
        font-weight: 600;
        color: #4f6754;
        white-space: nowrap;
    }

    .prod-table-wrap {
        overflow: auto;
        max-inline-size: 100%;
        container: prodtable / inline-size;
    }

    .prod-table {
        inline-size: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .prod-table thead th {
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

    .prod-table tbody tr {
        transition: background-color 140ms ease;
    }

    .prod-table tbody tr:hover {
        background: rgba(236, 248, 239, 0.55);
    }

    .prod-table tbody td {
        padding: 0.88rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.07);
        vertical-align: middle;
        color: #18301d;
        font-size: 0.875rem;
    }

    .prod-table tbody tr:last-child td {
        border-block-end: 0;
    }

    .prod-id-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-inline-size: 38px;
        padding: 0.24rem 0.62rem;
        border-radius: 999px;
        background: #edf5ef;
        color: #146326;
        border: 1px solid rgba(20, 99, 38, 0.15);
        font-size: 0.78rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .prod-info {
        max-inline-size: 420px;
    }

    .prod-title {
        font-weight: 700;
        font-size: 0.94rem;
        color: #102414;
        line-height: 1.3;
    }

    .prod-desc {
        margin-top: 0.25rem;
        font-size: 0.8rem;
        line-height: 1.45;
        color: #556c59;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
    }

    .prod-thumbs {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
    }

    .prod-thumb-btn {
        appearance: none;
        padding: 0;
        border: 1px solid rgba(16, 62, 24, 0.14);
        border-radius: 0.65rem;
        inline-size: 56px;
        block-size: 56px;
        overflow: hidden;
        background: #f2f7f3;
        cursor: zoom-in;
        flex-shrink: 0;
        transition: transform 140ms ease, border-color 140ms ease, box-shadow 140ms ease;
    }

    .prod-thumb-btn:hover {
        transform: translateY(-1px) scale(1.04);
        border-color: #15803d;
        box-shadow: 0 8px 16px -10px rgba(10, 42, 16, 0.45);
    }

    .prod-thumb-btn img {
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        display: block;
    }

    .prod-thumb-empty {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 56px;
        block-size: 56px;
        border-radius: 0.65rem;
        background: #f1f5f9;
        border: 1px dashed rgba(100, 116, 139, 0.35);
        color: #94a3b8;
        font-size: 0.7rem;
    }

    .prod-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.45rem;
    }

    .prod-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 38px;
        block-size: 38px;
        border-radius: 0.72rem;
        border: 1px solid transparent;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 140ms ease, color 140ms ease, transform 140ms ease;
    }

    .prod-icon-btn:hover {
        transform: translateY(-1px);
    }

    .prod-icon-btn--view {
        background: #eaf5ed;
        border-color: rgba(17, 122, 44, 0.22);
        color: #0e6624;
    }

    .prod-icon-btn--view:hover {
        background: #147a2d;
        color: #ffffff;
    }

    .prod-icon-btn--edit {
        background: #fef9c3;
        border-color: rgba(202, 138, 4, 0.25);
        color: #854d0e;
    }

    .prod-icon-btn--edit:hover {
        background: #ca8a04;
        color: #ffffff;
    }

    .prod-icon-btn--del {
        background: #fef2f2;
        border-color: rgba(220, 38, 38, 0.18);
        color: #b91c1c;
    }

    .prod-icon-btn--del:hover {
        background: #dc2626;
        color: #ffffff;
    }

    .prod-icon-btn:focus-visible,
    .prod-thumb-btn:focus-visible,
    .prod-btn-create:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    @container prodtable (width < 760px) {
        .prod-table,
        .prod-table thead,
        .prod-table tbody,
        .prod-table tr,
        .prod-table th,
        .prod-table td {
            display: block;
        }

        .prod-table thead {
            display: none;
        }

        .prod-table tbody {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 0.85rem;
        }

        .prod-table tbody tr {
            border: 1px solid rgba(16, 62, 24, 0.12);
            border-radius: 1rem;
            background: #ffffff;
            padding: 0.35rem 0;
        }

        .prod-table tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.55rem 0.9rem;
            border-block-end: 1px solid rgba(16, 62, 24, 0.06);
        }

        .prod-table tbody td[data-label]::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #56705b;
            flex-shrink: 0;
        }

        .prod-table tbody td.prod-col-info {
            display: block;
        }

        .prod-table tbody td.prod-col-info::before {
            display: block;
            margin-bottom: 0.3rem;
        }
    }

    /* Modales nativos <dialog> */
    dialog.prod-dialog {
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

    dialog.prod-dialog--confirm {
        inline-size: min(440px, calc(100vw - 1.5rem));
    }

    dialog.prod-dialog--preview {
        inline-size: min(760px, calc(100vw - 1.5rem));
    }

    dialog.prod-dialog::backdrop {
        background: rgba(7, 25, 11, 0.60);
        backdrop-filter: blur(4px);
    }

    html:has(dialog.prod-dialog[open]) {
        overflow: hidden;
    }

    .prod-dialog__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.3rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 100%);
        color: #ffffff;
    }

    .prod-dialog__title {
        margin: 0;
        font-size: 1.06rem;
        font-weight: 700;
        color: #ffffff;
    }

    .prod-dialog__close {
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

    .prod-dialog__close:hover {
        background: rgba(255, 255, 255, 0.24);
    }

    .prod-dialog__body {
        padding: 1.2rem 1.3rem 1.25rem;
        overflow-y: auto;
        max-block-size: calc(min(90dvh, 840px) - 66px);
    }

    .prod-field {
        margin-bottom: 1rem;
    }

    .prod-field label {
        display: block;
        margin-bottom: 0.35rem;
        font-size: 0.82rem;
        font-weight: 600;
        color: #213d27;
    }

    .prod-input,
    .prod-textarea {
        inline-size: 100%;
        padding: 0.56rem 0.85rem;
        border-radius: 0.72rem;
        border: 1px solid rgba(16, 62, 24, 0.22);
        background: #ffffff;
        color: #112615;
        font-size: max(0.92rem, 1em);
    }

    .prod-input {
        min-block-size: 44px;
    }

    .prod-textarea {
        min-block-size: 112px;
        resize: vertical;
        line-height: 1.5;
    }

    .prod-input:focus-visible,
    .prod-textarea:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .prod-img-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
        gap: 0.85rem;
        margin-bottom: 1rem;
    }

    .prod-upload-card {
        border: 1px solid rgba(16, 62, 24, 0.14);
        border-radius: 0.9rem;
        padding: 0.75rem;
        background: #f9fcfa;
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }

    .prod-upload-card__title {
        font-size: 0.78rem;
        font-weight: 700;
        color: #154d22;
    }

    .prod-upload-preview {
        inline-size: 100%;
        aspect-ratio: 4 / 3;
        border-radius: 0.65rem;
        border: 1px dashed rgba(16, 62, 24, 0.22);
        background: #ffffff;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b8470;
        font-size: 0.76rem;
        text-align: center;
    }

    .prod-upload-preview img {
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
        display: block;
    }

    .prod-file-input {
        inline-size: 100%;
        font-size: 0.76rem;
        color: #36503b;
    }

    .prod-dialog__foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.6rem;
        padding-top: 0.9rem;
        margin-top: 0.5rem;
        border-top: 1px solid rgba(16, 62, 24, 0.08);
    }

    .prod-btn {
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 0.78rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid transparent;
    }

    .prod-btn--cancel {
        background: #f1f5f9;
        border-color: rgba(100, 116, 139, 0.25);
        color: #334155;
    }

    .prod-btn--cancel:hover {
        background: #e2e8f0;
    }

    .prod-btn--save {
        background: #147a2d;
        color: #ffffff;
    }

    .prod-btn--save:hover {
        background: #0f5f22;
    }

    .prod-btn--danger {
        background: #dc2626;
        color: #ffffff;
    }

    .prod-btn--danger:hover {
        background: #b91c1c;
    }

    .prod-swal-box {
        padding: 1.75rem 1.5rem 1.45rem;
        text-align: center;
    }

    .prod-swal-icon {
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

    .prod-swal-title {
        margin: 0 0 0.45rem;
        font-size: 1.18rem;
        font-weight: 700;
        color: #112615;
    }

    .prod-swal-msg {
        margin: 0 0 1.25rem;
        font-size: 0.9rem;
        color: #4f6454;
    }

    .prod-lightbox-img {
        inline-size: 100%;
        max-block-size: 65dvh;
        object-fit: contain;
        border-radius: 0.85rem;
        background: #f4f7f5;
    }

    @media (pointer: coarse) {
        .prod-icon-btn {
            inline-size: 44px;
            block-size: 44px;
        }
    }
</style>

<div class="prod-page">
    <section class="prod-head" aria-label="Encabezado de productos">
        <div>
            <h1 class="prod-head__title">Administrar Productos</h1>
            <p class="prod-head__sub">Gestiona los productos, descripciones y galerías visibles en el portal público.</p>
        </div>

        <button
            type="button"
            id="prod-open-create-btn"
            class="prod-btn-create"
            command="show-modal"
            commandfor="prod-create-dialog"
        >
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            <span>Nuevo producto</span>
        </button>
    </section>

    <section class="prod-panel">
        <search>
            <div class="prod-toolbar">
                <div class="prod-search-box">
                    <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <label for="prod-search-input" class="visually-hidden">Buscar producto</label>
                    <input
                        id="prod-search-input"
                        type="search"
                        class="prod-search-input"
                        placeholder="Filtrar productos por título o descripción..."
                        autocomplete="off"
                    >
                </div>

                <span id="prod-count-label" class="prod-count-pill" aria-live="polite">
                    {{ $productos->count() }} {{ $productos->count() === 1 ? 'producto registrado' : 'productos registrados' }}
                </span>
            </div>
        </search>

        <div tabindex="0" role="region" aria-labelledby="prod-table-caption" class="prod-table-wrap">
            <table class="prod-table">
                <caption id="prod-table-caption" class="visually-hidden">Listado de productos del sitio web</caption>
                <thead>
                    <tr>
                        <th scope="col">Consecutivo</th>
                        <th scope="col">Producto</th>
                        <th scope="col">Galería (3 imágenes)</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="prod-table-body">
                    @forelse($productos as $producto)
                        @php
                            $imgUrls = [];
                            foreach (['imagen1', 'imagen2', 'imagen3'] as $slot) {
                                $val = $producto->{$slot};
                                $imgUrls[$slot] = $val ? asset('storage/productos/' . basename($val)) : null;
                            }

                            $prodPayload = [
                                'id' => $producto->id,
                                'titulo' => $producto->titulo,
                                'descripcion' => $producto->descripcion,
                                'imagenes' => $imgUrls,
                                'update_url' => route('productos.update', $producto->id),
                                'delete_url' => route('productos.destroy', $producto->id),
                            ];
                        @endphp
                        <tr data-prod-id="{{ $producto->id }}" data-prod-search="{{ mb_strtolower($producto->titulo . ' ' . $producto->descripcion) }}">
                            <td data-label="Consecutivo">
                                <span class="prod-id-badge">#{{ $producto->id }}</span>
                            </td>
                            <td data-label="Producto" class="prod-col-info">
                                <div class="prod-info">
                                    <div class="prod-title">{{ $producto->titulo }}</div>
                                    <div class="prod-desc" title="{{ $producto->descripcion }}">{{ $producto->descripcion }}</div>
                                </div>
                            </td>
                            <td data-label="Galería">
                                <div class="prod-thumbs">
                                    @foreach(['imagen1' => 'Imagen 1', 'imagen2' => 'Imagen 2', 'imagen3' => 'Imagen 3'] as $slot => $label)
                                        @if($imgUrls[$slot])
                                            <button
                                                type="button"
                                                class="prod-thumb-btn"
                                                data-preview-src="{{ $imgUrls[$slot] }}"
                                                data-preview-title="{{ $producto->titulo }} · {{ $label }}"
                                                aria-label="Ampliar {{ $label }} de {{ $producto->titulo }}"
                                            >
                                                <img src="{{ $imgUrls[$slot] }}" alt="{{ $producto->titulo }} {{ $label }}" loading="lazy">
                                            </button>
                                        @else
                                            <span class="prod-thumb-empty">Sin foto</span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td data-label="Acciones" class="text-end">
                                <div class="prod-actions">
                                    <a
                                        href="{{ route('producto.detalle', $producto->id) }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="prod-icon-btn prod-icon-btn--view"
                                        title="Ver ficha en el sitio web"
                                        aria-label="Ver {{ $producto->titulo }} en el sitio web"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </a>

                                    <button
                                        type="button"
                                        class="prod-icon-btn prod-icon-btn--edit"
                                        data-action="edit"
                                        data-producto='@json($prodPayload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Editar producto"
                                        aria-label="Editar {{ $producto->titulo }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        class="prod-icon-btn prod-icon-btn--del"
                                        data-action="delete"
                                        data-producto='@json($prodPayload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Eliminar producto"
                                        aria-label="Eliminar {{ $producto->titulo }}"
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
                            <td colspan="4" class="text-center py-4 text-muted">No hay productos registrados todavía.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

<form id="prod-delete-form" method="POST" action="" class="d-none">
    @csrf
    @method('DELETE')
</form>

{{-- Modal: Crear nuevo producto --}}
<dialog id="prod-create-dialog" class="prod-dialog" closedby="any" aria-labelledby="prod-create-title">
    <div class="prod-dialog__head">
        <h2 id="prod-create-title" class="prod-dialog__title">Crear nuevo producto</h2>
        <button type="button" class="prod-dialog__close" data-dialog-close="prod-create-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="prod-dialog__body">
        @if($errors->any() && old('_modal') === 'create')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('productos.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="prod-field">
                <label for="create-prod-titulo">Título del producto</label>
                <input
                    id="create-prod-titulo"
                    type="text"
                    name="titulo"
                    class="prod-input"
                    value="{{ old('_modal') === 'create' ? old('titulo') : '' }}"
                    placeholder="Ej: Aceite crudo de palma"
                    required
                >
            </div>

            <div class="prod-field">
                <label for="create-prod-desc">Descripción</label>
                <textarea
                    id="create-prod-desc"
                    name="descripcion"
                    class="prod-textarea"
                    placeholder="Describe características técnicas, extracción y usos del producto..."
                    required
                >{{ old('_modal') === 'create' ? old('descripcion') : '' }}</textarea>
            </div>

            <div class="prod-img-grid">
                @foreach(['imagen1' => 'Imagen 1 (Principal)', 'imagen2' => 'Imagen 2', 'imagen3' => 'Imagen 3'] as $slot => $label)
                    <div class="prod-upload-card">
                        <label for="create-{{ $slot }}" class="prod-upload-card__title mb-0">{{ $label }}</label>
                        <div class="prod-upload-preview" id="create-preview-{{ $slot }}">
                            <span>Sin imagen seleccionada</span>
                        </div>
                        <input
                            id="create-{{ $slot }}"
                            type="file"
                            name="{{ $slot }}"
                            class="prod-file-input"
                            accept="image/jpeg,image/png,image/webp"
                            data-preview-target="create-preview-{{ $slot }}"
                            required
                        >
                    </div>
                @endforeach
            </div>

            <div class="prod-dialog__foot">
                <button type="button" class="prod-btn prod-btn--cancel" data-dialog-close="prod-create-dialog">Cancelar</button>
                <button type="submit" class="prod-btn prod-btn--save">Guardar producto</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Editar producto --}}
<dialog id="prod-edit-dialog" class="prod-dialog" closedby="any" aria-labelledby="prod-edit-title">
    <div class="prod-dialog__head">
        <h2 id="prod-edit-title" class="prod-dialog__title">Editar producto</h2>
        <button type="button" class="prod-dialog__close" data-dialog-close="prod-edit-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="prod-dialog__body">
        @if($errors->any() && old('_modal') === 'edit')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form
            id="prod-edit-form"
            method="POST"
            action="{{ old('_modal') === 'edit' && old('_producto_id') ? route('productos.update', old('_producto_id')) : '' }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')
            <div class="prod-field">
                <label for="edit-prod-titulo">Título del producto</label>
                <input
                    id="edit-prod-titulo"
                    type="text"
                    name="titulo"
                    class="prod-input"
                    value="{{ old('_modal') === 'edit' ? old('titulo') : '' }}"
                    required
                >
            </div>

            <div class="prod-field">
                <label for="edit-prod-desc">Descripción</label>
                <textarea
                    id="edit-prod-desc"
                    name="descripcion"
                    class="prod-textarea"
                    required
                >{{ old('_modal') === 'edit' ? old('descripcion') : '' }}</textarea>
            </div>

            <div class="prod-img-grid">
                @foreach(['imagen1' => 'Imagen 1 (Principal)', 'imagen2' => 'Imagen 2', 'imagen3' => 'Imagen 3'] as $slot => $label)
                    <div class="prod-upload-card">
                        <label for="edit-{{ $slot }}" class="prod-upload-card__title mb-0">{{ $label }}</label>
                        <div class="prod-upload-preview" id="edit-preview-{{ $slot }}">
                            <span>Sin imagen</span>
                        </div>
                        <input
                            id="edit-{{ $slot }}"
                            type="file"
                            name="{{ $slot }}"
                            class="prod-file-input"
                            accept="image/jpeg,image/png,image/webp"
                            data-preview-target="edit-preview-{{ $slot }}"
                        >
                    </div>
                @endforeach
            </div>

            <div class="prod-dialog__foot">
                <button type="button" class="prod-btn prod-btn--cancel" data-dialog-close="prod-edit-dialog">Cancelar</button>
                <button type="submit" class="prod-btn prod-btn--save">Guardar cambios</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Previsualización ampliada de imagen --}}
<dialog id="prod-preview-dialog" class="prod-dialog prod-dialog--preview" closedby="any" aria-labelledby="prod-preview-title">
    <div class="prod-dialog__head">
        <h2 id="prod-preview-title" class="prod-dialog__title">Vista previa</h2>
        <button type="button" class="prod-dialog__close" data-dialog-close="prod-preview-dialog" aria-label="Cerrar vista previa">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
    <div class="prod-dialog__body text-center">
        <img id="prod-lightbox-img" class="prod-lightbox-img" src="" alt="Vista previa del producto">
    </div>
</dialog>

{{-- Modal: Confirmación de eliminación --}}
<dialog id="prod-delete-dialog" class="prod-dialog prod-dialog--confirm" closedby="any" aria-labelledby="prod-delete-title">
    <div class="prod-swal-box">
        <div class="prod-swal-icon" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6" />
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            </svg>
        </div>
        <h2 id="prod-delete-title" class="prod-swal-title">¿Eliminar producto?</h2>
        <p id="prod-delete-msg" class="prod-swal-msg"></p>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" class="prod-btn prod-btn--cancel" data-dialog-close="prod-delete-dialog" autofocus>Cancelar</button>
            <button type="button" id="prod-delete-accept" class="prod-btn prod-btn--danger">Sí, eliminar</button>
        </div>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tableBody = document.getElementById('prod-table-body');
        const searchInput = document.getElementById('prod-search-input');
        const countLabel = document.getElementById('prod-count-label');

        const createDialog = document.getElementById('prod-create-dialog');
        const openCreateBtn = document.getElementById('prod-open-create-btn');

        const editDialog = document.getElementById('prod-edit-dialog');
        const editForm = document.getElementById('prod-edit-form');
        const editTitulo = document.getElementById('edit-prod-titulo');
        const editDesc = document.getElementById('edit-prod-desc');

        const previewDialog = document.getElementById('prod-preview-dialog');
        const previewTitle = document.getElementById('prod-preview-title');
        const previewImg = document.getElementById('prod-lightbox-img');

        const delDialog = document.getElementById('prod-delete-dialog');
        const delMsg = document.getElementById('prod-delete-msg');
        const delAccept = document.getElementById('prod-delete-accept');
        const delForm = document.getElementById('prod-delete-form');
        let pendingDeleteUrl = '';

        // Light-dismiss fallback cuando closedby no existe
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

        document.querySelectorAll('dialog.prod-dialog').forEach((dialog) => {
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

        const renderPreviewBox = (boxId, src, altText) => {
            const box = document.getElementById(boxId);
            if (!box) return;
            box.textContent = '';
            if (src) {
                const img = document.createElement('img');
                img.src = src;
                img.alt = altText || 'Vista previa';
                box.appendChild(img);
            } else {
                const span = document.createElement('span');
                span.textContent = 'Sin imagen';
                box.appendChild(span);
            }
        };

        document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
            input.addEventListener('change', () => {
                const targetId = input.getAttribute('data-preview-target');
                const file = input.files && input.files[0];
                if (!file || !targetId) return;
                const objectUrl = URL.createObjectURL(file);
                renderPreviewBox(targetId, objectUrl, file.name);
            });
        });

        // Acciones de tabla y vista previa ampliada
        tableBody?.addEventListener('click', (event) => {
            const target = event.target instanceof Element ? event.target : null;
            if (!target) return;

            const thumbBtn = target.closest('button[data-preview-src]');
            if (thumbBtn && previewDialog && previewImg) {
                previewImg.src = thumbBtn.getAttribute('data-preview-src') || '';
                previewTitle.textContent = thumbBtn.getAttribute('data-preview-title') || 'Vista previa';
                previewDialog.showModal();
                return;
            }

            const btn = target.closest('button[data-action]');
            if (!btn) return;

            let producto = null;
            try { producto = JSON.parse(btn.getAttribute('data-producto') || 'null'); } catch {}
            if (!producto) return;

            const action = btn.getAttribute('data-action');

            if (action === 'edit' && editDialog) {
                editForm.action = producto.update_url;
                editTitulo.value = producto.titulo || '';
                editDesc.value = producto.descripcion || '';

                ['imagen1', 'imagen2', 'imagen3'].forEach((slot) => {
                    const inputEl = document.getElementById(`edit-${slot}`);
                    if (inputEl) inputEl.value = '';
                    const url = producto.imagenes ? producto.imagenes[slot] : null;
                    renderPreviewBox(`edit-preview-${slot}`, url, `${producto.titulo} ${slot}`);
                });

                editDialog.showModal();
                editTitulo.focus();
            } else if (action === 'delete' && delDialog) {
                pendingDeleteUrl = producto.delete_url;
                delMsg.textContent = `Se eliminará permanentemente "${producto.titulo}" y sus imágenes asociadas.`;
                delDialog.showModal();
            }
        });

        delAccept?.addEventListener('click', () => {
            if (!pendingDeleteUrl || !delForm) return;
            delForm.action = pendingDeleteUrl;
            delAccept.disabled = true;
            delForm.submit();
        });

        // Filtro instantáneo de productos
        if (searchInput && tableBody) {
            const rows = Array.from(tableBody.querySelectorAll('tr[data-prod-search]'));
            searchInput.addEventListener('input', () => {
                const q = searchInput.value.trim().toLowerCase();
                let visible = 0;
                rows.forEach((row) => {
                    const match = !q || (row.getAttribute('data-prod-search') || '').includes(q);
                    row.hidden = !match;
                    if (match) visible += 1;
                });
                if (countLabel) {
                    countLabel.textContent = q
                        ? `${visible} de ${rows.length} productos`
                        : `${rows.length} ${rows.length === 1 ? 'producto registrado' : 'productos registrados'}`;
                }
            });
        }

        const failedModal = @json(old('_modal'));
        const failedProdId = @json(old('_producto_id'));
        if (failedModal === 'create' && createDialog) createDialog.showModal();
        if (failedModal === 'edit' && editDialog) {
            if (failedProdId) {
                const rowBtn = tableBody?.querySelector(`tr[data-prod-id="${CSS.escape(String(failedProdId))}"] button[data-action="edit"]`);
                if (rowBtn) {
                    try {
                        const rowProd = JSON.parse(rowBtn.getAttribute('data-producto') || 'null');
                        if (rowProd && rowProd.imagenes) {
                            ['imagen1', 'imagen2', 'imagen3'].forEach((slot) => {
                                renderPreviewBox(`edit-preview-${slot}`, rowProd.imagenes[slot], `${rowProd.titulo} ${slot}`);
                            });
                        }
                    } catch {}
                }
            }
            editDialog.showModal();
        }
    });
</script>
@endsection
