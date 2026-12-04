@extends('layouts.admin')

@section('titulo', 'Administrar procesos')

@section('ContainerGlobal')
<style>
    .process-page {
        max-width: 1440px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .process-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        padding: 1.35rem 1.5rem;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 1.2rem;
        background:
            radial-gradient(440px 170px at 88% 0%, rgba(134, 239, 172, .17), transparent 70%),
            linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #fff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, .5);
    }

    .process-head__eyebrow {
        display: block;
        margin-bottom: .28rem;
        color: rgba(226, 246, 230, .75);
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .process-head__title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.35rem, 1.1rem + .8vw, 1.75rem);
        font-weight: 700;
        letter-spacing: -.025em;
    }

    .process-head__description {
        margin: .3rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .88rem;
    }

    .process-button {
        display: inline-flex;
        min-height: 38px;
        align-items: center;
        justify-content: center;
        gap: .4rem;
        padding: .5rem .8rem;
        border: 1px solid transparent;
        border-radius: .68rem;
        font: inherit;
        font-size: .8rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 140ms ease, transform 140ms ease;
    }

    .process-button:hover {
        transform: translateY(-1px);
    }

    .process-button--new {
        min-height: 40px;
        padding: .55rem .9rem;
        border-color: rgba(255, 255, 255, .28);
        background: rgba(255, 255, 255, .15);
        color: #fff;
    }

    .process-button--new:hover {
        background: rgba(255, 255, 255, .25);
        color: #fff;
    }

    .process-button--edit,
    .process-button--cancel {
        border-color: #dce8df;
        background: #fff;
        color: #31523a;
    }

    .process-button--edit:hover,
    .process-button--cancel:hover {
        background: #f0f7f1;
        color: #174b24;
    }

    .process-button--delete,
    .process-button--danger {
        border-color: #f1d8d8;
        background: #fff;
        color: #a13d3d;
    }

    .process-button--delete:hover,
    .process-button--danger:hover {
        border-color: #b91c1c;
        background: #b91c1c;
        color: #fff;
    }

    .process-button--save {
        background: #17612c;
        color: #fff;
    }

    .process-button--save:hover {
        background: #104c21;
        color: #fff;
    }

    .process-toolbar {
        display: flex;
        align-items: end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .8rem 1rem;
        padding: .9rem 1rem;
        border: 1px solid #e5ece6;
        border-radius: .9rem;
        background: #fff;
    }

    .process-search {
        display: grid;
        gap: .35rem;
        width: min(100%, 420px);
    }

    .process-search label,
    .process-field label {
        color: #35523b;
        font-size: .76rem;
        font-weight: 700;
    }

    .process-search input,
    .process-field input {
        width: 100%;
        min-height: 42px;
        padding: .62rem .75rem;
        border: 1px solid #d5e0d7;
        border-radius: .65rem;
        background: #fff;
        color: #1d2c20;
        font: inherit;
        font-size: .88rem;
    }

    .process-search input:focus,
    .process-field input:focus {
        border-color: #3c8750;
        outline: 3px solid rgba(60, 135, 80, .14);
    }

    .process-count {
        margin: 0 0 .1rem;
        color: #68776b;
        font-size: .82rem;
    }

    .process-panel {
        overflow: hidden;
        border: 1px solid #e2eae3;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 14px 28px -24px rgba(16, 48, 23, .35);
    }

    .process-table-wrap {
        overflow-x: auto;
    }

    .process-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .process-table th {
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

    .process-table td {
        padding: .9rem 1rem;
        border-bottom: 1px solid #edf1ed;
        color: #26382a;
        font-size: .86rem;
        vertical-align: middle;
    }

    .process-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .process-table tbody tr:hover {
        background: #fbfdfb;
    }

    .process-name {
        color: #1d3823;
        font-weight: 700;
    }

    .process-status {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .3rem .58rem;
        border-radius: 999px;
        font-size: .73rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .process-status::before {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .process-status--active {
        background: #e8f4eb;
        color: #246236;
    }

    .process-status--inactive {
        background: #f2f3f2;
        color: #68716a;
    }

    .process-actions {
        display: flex;
        align-items: center;
        gap: .4rem;
        white-space: nowrap;
    }

    .process-actions form {
        margin: 0;
    }

    .process-actions .process-button {
        min-height: 34px;
        padding: .4rem .65rem;
        font-size: .76rem;
    }

    .process-empty-filter {
        display: none;
    }

    .process-empty {
        padding: 3rem 1.5rem;
        text-align: center;
    }

    .process-empty__title {
        margin: 0;
        color: #29432f;
        font-size: 1rem;
        font-weight: 700;
    }

    .process-empty__text {
        margin: .4rem 0 0;
        color: #738075;
        font-size: .85rem;
    }

    .process-dialog {
        width: min(560px, calc(100% - 1.5rem));
        max-height: min(90vh, 760px);
        padding: 0;
        overflow: auto;
        border: 1px solid #dce7de;
        border-radius: 1rem;
        background: #fff;
        color: #1e3022;
        box-shadow: 0 28px 80px rgba(7, 30, 12, .3);
    }

    .process-dialog::backdrop,
    .process-confirm-dialog::backdrop {
        background: rgba(12, 31, 16, .55);
        backdrop-filter: blur(4px);
    }

    .process-dialog__header {
        display: flex;
        align-items: start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.2rem 1.35rem;
        border-bottom: 1px solid #e6eee7;
    }

    .process-dialog__title {
        margin: 0;
        color: #1d3823;
        font-size: 1.12rem;
        font-weight: 700;
    }

    .process-dialog__description {
        margin: .28rem 0 0;
        color: #718074;
        font-size: .82rem;
    }

    .process-dialog__close {
        display: grid;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        place-items: center;
        border: 1px solid #e1e9e2;
        border-radius: .65rem;
        background: #f8faf8;
        color: #4b5c4e;
        font-size: 1.15rem;
        cursor: pointer;
    }

    .process-dialog__body {
        display: grid;
        gap: .9rem;
        padding: 1.25rem 1.35rem;
    }

    .process-field {
        display: grid;
        gap: .38rem;
    }

    .process-error {
        margin: 0;
        padding: .75rem .85rem;
        border: 1px solid #f0d0d0;
        border-radius: .7rem;
        background: #fff5f5;
        color: #8c3333;
        font-size: .82rem;
    }

    .process-error ul {
        margin: 0;
        padding-left: 1.1rem;
    }

    .process-dialog__footer {
        display: flex;
        justify-content: flex-end;
        gap: .55rem;
        padding: .95rem 1.35rem 1.15rem;
        border-top: 1px solid #e6eee7;
    }

    .process-confirm-dialog {
        width: min(440px, calc(100% - 1.5rem));
        padding: 0;
        border: 1px solid #e4e9e5;
        border-radius: 1rem;
        background: #fff;
        color: #1e3022;
        box-shadow: 0 28px 80px rgba(7, 30, 12, .3);
    }

    .process-confirm {
        padding: 1.75rem 1.5rem 1.45rem;
        text-align: center;
    }

    .process-confirm__icon {
        display: flex;
        width: 68px;
        height: 68px;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        border: 3px solid #fca5a5;
        border-radius: 50%;
        background: #fef2f2;
        color: #dc2626;
    }

    .process-confirm__title {
        margin: 0 0 .45rem;
        color: #112615;
        font-size: 1.22rem;
        font-weight: 700;
    }

    .process-confirm__message {
        margin: 0 0 1.25rem;
        color: #4f6454;
        font-size: .9rem;
        line-height: 1.5;
    }

    .process-confirm__actions {
        display: flex;
        justify-content: center;
        gap: .7rem;
    }

    .process-button:focus-visible,
    .process-dialog :is(input, textarea, button):focus-visible {
        outline: 2px solid #28763b;
        outline-offset: 2px;
    }

    @media (max-width: 640px) {
        .process-head {
            padding: 1.1rem;
        }

        .process-dialog__header,
        .process-dialog__body,
        .process-dialog__footer {
            padding-inline: 1rem;
        }
    }
</style>

<main class="process-page">
    <header class="process-head">
        <div>
            <span class="process-head__eyebrow">Administración · Usuarios y roles</span>
            <h1 class="process-head__title">Procesos</h1>
            <p class="process-head__description">Organiza los procesos disponibles para clasificar documentos del SGC.</p>
        </div>
        <button type="button" class="process-button process-button--new" id="open-process-create">
            <span aria-hidden="true">＋</span>
            Nuevo proceso
        </button>
    </header>

    <div class="process-toolbar">
        <div class="process-search">
            <label for="process-search">Buscar proceso</label>
            <input id="process-search" type="search" placeholder="Nombre del proceso">
        </div>
        <p class="process-count" id="process-count" aria-live="polite">
            {{ $procesos->count() }} {{ $procesos->count() === 1 ? 'proceso registrado' : 'procesos registrados' }}
        </p>
    </div>

    <section class="process-panel" aria-label="Listado de procesos">
        @if($procesos->isNotEmpty())
            <div class="process-table-wrap">
                <table class="process-table">
                    <thead>
                        <tr>
                            <th scope="col">Proceso</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($procesos as $proceso)
                            <tr data-process-row data-search="{{ $proceso->nombre }}">
                                <td>
                                    <span class="process-name">{{ $proceso->nombre }}</span>
                                </td>
                                <td>
                                    @if($proceso->activo)
                                        <span class="process-status process-status--active">Activo</span>
                                    @else
                                        <span class="process-status process-status--inactive">Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="process-actions">
                                        <button
                                            type="button"
                                            class="process-button process-button--edit"
                                            data-edit-process="{{ $proceso->id }}"
                                            data-update-url="{{ route('procesos.update', $proceso) }}"
                                            data-name="{{ $proceso->nombre }}"
                                        >Editar</button>
                                        <form method="POST" action="{{ route('procesos.destroy', $proceso) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="process-button process-button--delete" data-confirm-process-delete>Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="process-empty-filter" id="process-no-results">
                            <td colspan="3" class="process-empty">
                                <p class="process-empty__title">No encontramos procesos</p>
                                <p class="process-empty__text">Prueba con otro nombre.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <div class="process-empty">
                <p class="process-empty__title">Aún no hay procesos registrados</p>
                <p class="process-empty__text">Agrega un proceso para organizar los documentos del SGC.</p>
            </div>
        @endif
    </section>
</main>

<dialog class="process-dialog" id="process-create-dialog" aria-labelledby="process-create-title">
    <div class="process-dialog__header">
        <div>
            <h2 class="process-dialog__title" id="process-create-title">Nuevo proceso</h2>
            <p class="process-dialog__description">Registra un proceso para clasificar la documentación.</p>
        </div>
        <button type="button" class="process-dialog__close" data-close-process-create aria-label="Cerrar">×</button>
    </div>
    <form method="POST" action="{{ route('procesos.store') }}">
        @csrf
        <div class="process-dialog__body">
            @if($errors->any() && !old('editing_proceso_id'))
                <div class="process-error" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="process-field">
                <label for="process-create-name">Nombre</label>
                <input id="process-create-name" name="nombre" type="text" value="{{ old('nombre') }}" maxlength="255" required>
                @error('nombre')<span class="process-error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="process-dialog__footer">
            <button type="button" class="process-button process-button--cancel" data-close-process-create>Cancelar</button>
            <button type="submit" class="process-button process-button--save">Guardar proceso</button>
        </div>
    </form>
</dialog>

<dialog class="process-dialog" id="process-edit-dialog" aria-labelledby="process-edit-title">
    <div class="process-dialog__header">
        <div>
            <h2 class="process-dialog__title" id="process-edit-title">Editar proceso</h2>
            <p class="process-dialog__description">Actualiza el nombre del proceso.</p>
        </div>
        <button type="button" class="process-dialog__close" data-close-process-edit aria-label="Cerrar">×</button>
    </div>
    <form id="process-edit-form" method="POST" action="{{ route('procesos.index') }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="editing_proceso_id" id="editing-process-id">
        <div class="process-dialog__body">
            @if($errors->any() && old('editing_proceso_id'))
                <div class="process-error" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="process-field">
                <label for="process-edit-name">Nombre</label>
                <input id="process-edit-name" name="nombre" type="text" maxlength="255" required>
                @error('nombre')<span class="process-error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="process-dialog__footer">
            <button type="button" class="process-button process-button--cancel" data-close-process-edit>Cancelar</button>
            <button type="submit" class="process-button process-button--save">Guardar cambios</button>
        </div>
    </form>
</dialog>

<dialog class="process-confirm-dialog" id="process-delete-dialog" aria-labelledby="process-delete-title">
    <div class="process-confirm">
        <div class="process-confirm__icon" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
        </div>
        <h2 class="process-confirm__title" id="process-delete-title">¿Eliminar proceso?</h2>
        <p class="process-confirm__message" id="process-delete-message"></p>
        <div class="process-confirm__actions">
            <button type="button" class="process-button process-button--cancel" data-close-process-delete>Cancelar</button>
            <button type="button" class="process-button process-button--danger" id="confirm-process-delete">Sí, eliminar</button>
        </div>
    </div>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const createDialog = document.getElementById('process-create-dialog');
    const editDialog = document.getElementById('process-edit-dialog');
    const deleteDialog = document.getElementById('process-delete-dialog');
    const searchInput = document.getElementById('process-search');
    const countLabel = document.getElementById('process-count');
    const rows = Array.from(document.querySelectorAll('[data-process-row]'));
    const noResults = document.getElementById('process-no-results');
    const editForm = document.getElementById('process-edit-form');
    const editId = document.getElementById('editing-process-id');
    const editName = document.getElementById('process-edit-name');
    const deleteMessage = document.getElementById('process-delete-message');
    const deleteAccept = document.getElementById('confirm-process-delete');
    let pendingDeleteForm = null;

    const openEditDialog = function (button, oldValues) {
        const values = oldValues || {};
        const value = function (key, fallback) {
            return Object.prototype.hasOwnProperty.call(values, key) ? (values[key] ?? '') : fallback;
        };

        editForm.action = button.dataset.updateUrl;
        editId.value = button.dataset.editProcess;
        editName.value = value('nombre', button.dataset.name);
        editDialog.showModal();
        editName.focus();
    };

    document.getElementById('open-process-create')?.addEventListener('click', function () {
        createDialog.showModal();
    });

    document.querySelectorAll('[data-close-process-create], [data-close-process-edit]').forEach(function (button) {
        button.addEventListener('click', function () {
            const target = button.hasAttribute('data-close-process-edit') ? editDialog : createDialog;
            target.close();
        });
    });

    [createDialog, editDialog, deleteDialog].forEach(function (dialog) {
        dialog?.addEventListener('click', function (event) {
            if (event.target === dialog) dialog.close();
        });
    });

    document.querySelectorAll('[data-edit-process]').forEach(function (button) {
        button.addEventListener('click', function () {
            openEditDialog(button);
        });
    });

    document.querySelectorAll('[data-confirm-process-delete]').forEach(function (button) {
        button.addEventListener('click', function () {
            pendingDeleteForm = button.closest('form');
            const name = button.closest('[data-process-row]')?.querySelector('.process-name')?.textContent.trim() || 'este proceso';
            deleteMessage.textContent = `Se eliminará "${name}". Esta acción no se puede deshacer.`;
            deleteDialog.showModal();
        });
    });

    document.querySelectorAll('[data-close-process-delete]').forEach(function (button) {
        button.addEventListener('click', function () {
            pendingDeleteForm = null;
            deleteDialog.close();
        });
    });

    deleteAccept?.addEventListener('click', function () {
        if (!pendingDeleteForm) return;
        deleteAccept.disabled = true;
        pendingDeleteForm.submit();
    });

    deleteDialog?.addEventListener('close', function () {
        pendingDeleteForm = null;
        deleteAccept.disabled = false;
    });

    searchInput?.addEventListener('input', function () {
        const query = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        rows.forEach(function (row) {
            const visible = (row.dataset.search || '').toLowerCase().includes(query);
            row.hidden = !visible;
            if (visible) visibleCount += 1;
        });

        if (noResults) noResults.style.display = rows.length > 0 && visibleCount === 0 ? 'table-row' : 'none';
        if (countLabel) {
            countLabel.textContent = `${visibleCount} ${visibleCount === 1 ? 'proceso visible' : 'procesos visibles'}`;
        }
    });

    @if($errors->any() && old('editing_proceso_id'))
        const failedProcessButton = Array.from(document.querySelectorAll('[data-edit-process]'))
            .find(function (button) { return button.dataset.editProcess === String(@json(old('editing_proceso_id'))); });
        if (failedProcessButton) {
            openEditDialog(failedProcessButton, @json(old()));
        } else {
            createDialog.showModal();
        }
    @elseif($errors->any())
        createDialog.showModal();
    @endif
});
</script>
@endsection
