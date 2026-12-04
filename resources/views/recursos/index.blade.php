@extends('layouts.admin')

@section('titulo', 'Administrar recursos')

@section('ContainerGlobal')
<style>
    .resource-page {
        max-width: 1440px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .resource-head {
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

    .resource-head__eyebrow {
        display: block;
        margin-bottom: .28rem;
        color: rgba(226, 246, 230, .75);
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .resource-head__title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.35rem, 1.1rem + .8vw, 1.75rem);
        font-weight: 700;
        letter-spacing: -.025em;
    }

    .resource-head__description {
        margin: .3rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .88rem;
    }

    .resource-button {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        padding: .55rem .9rem;
        border: 1px solid transparent;
        border-radius: .72rem;
        font: inherit;
        font-size: .84rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 140ms ease, transform 140ms ease, border-color 140ms ease;
    }

    .resource-button:hover {
        transform: translateY(-1px);
    }

    .resource-button--new {
        border-color: rgba(255, 255, 255, .28);
        background: rgba(255, 255, 255, .15);
        color: #fff;
    }

    .resource-button--new:hover {
        background: rgba(255, 255, 255, .25);
        color: #fff;
    }

    .resource-button--delete {
        min-height: 34px;
        padding: .4rem .65rem;
        border-color: #f1d8d8;
        background: #fff;
        color: #a13d3d;
        font-size: .76rem;
    }

    .resource-button--delete:hover {
        background: #fff4f4;
        color: #842e2e;
    }

    .resource-button--edit {
        min-height: 34px;
        padding: .4rem .65rem;
        border-color: #dce8df;
        background: #fff;
        color: #31523a;
        font-size: .76rem;
    }

    .resource-button--edit:hover {
        background: #f0f7f1;
        color: #174b24;
    }

    .resource-toolbar {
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

    .resource-search {
        display: grid;
        gap: .35rem;
        width: min(100%, 380px);
    }

    .resource-search label {
        color: #35523b;
        font-size: .76rem;
        font-weight: 700;
    }

    .resource-search input,
    .resource-field input {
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

    .resource-search input:focus,
    .resource-field input:focus {
        border-color: #3c8750;
        outline: 3px solid rgba(60, 135, 80, .14);
    }

    .resource-count {
        margin: 0 0 .1rem;
        color: #68776b;
        font-size: .82rem;
    }

    .resource-panel {
        overflow: hidden;
        border: 1px solid #e2eae3;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 14px 28px -24px rgba(16, 48, 23, .35);
    }

    .resource-table-wrap {
        overflow-x: auto;
    }

    .resource-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .resource-table th {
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

    .resource-table td {
        padding: .9rem 1rem;
        border-bottom: 1px solid #edf1ed;
        color: #26382a;
        font-size: .86rem;
        vertical-align: middle;
    }

    .resource-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .resource-table tbody tr:hover {
        background: #fbfdfb;
    }

    .resource-name {
        display: flex;
        align-items: center;
        gap: .7rem;
        color: #1d3823;
        font-weight: 700;
    }

    .resource-name__icon {
        display: grid;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        place-items: center;
        border: 1px solid #deebe0;
        border-radius: .72rem;
        background: #eff7f0;
        color: #266438;
    }

    .resource-actions {
        text-align: right;
    }

    .resource-actions__buttons {
        display: flex;
        justify-content: flex-end;
        gap: .4rem;
    }

    .resource-actions form {
        display: inline-block;
        margin: 0;
    }

    .resource-empty {
        padding: 3rem 1.5rem;
        text-align: center;
    }

    .resource-empty__title {
        margin: 0;
        color: #29432f;
        font-size: 1rem;
        font-weight: 700;
    }

    .resource-empty__text {
        margin: .4rem 0 0;
        color: #738075;
        font-size: .85rem;
    }

    .resource-empty-filter {
        display: none;
    }

    .resource-dialog {
        width: min(500px, calc(100% - 1.5rem));
        max-height: min(90vh, 700px);
        padding: 0;
        overflow: auto;
        border: 1px solid #dce7de;
        border-radius: 1rem;
        background: #fff;
        color: #1e3022;
        box-shadow: 0 28px 80px rgba(7, 30, 12, .3);
    }

    .resource-dialog::backdrop {
        background: rgba(12, 31, 16, .55);
        backdrop-filter: blur(3px);
    }

    .resource-dialog__header {
        display: flex;
        align-items: start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.4rem;
        border-bottom: 1px solid #e6eee7;
    }

    .resource-dialog__title {
        margin: 0;
        color: #1d3823;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .resource-dialog__description {
        margin: .28rem 0 0;
        color: #718074;
        font-size: .82rem;
    }

    .resource-dialog__close {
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

    .resource-dialog__body {
        padding: 1.25rem 1.4rem;
    }

    .resource-field {
        display: grid;
        gap: .4rem;
    }

    .resource-field label {
        color: #35523b;
        font-size: .76rem;
        font-weight: 700;
    }

    .resource-error {
        margin-bottom: 1rem;
        padding: .75rem .85rem;
        border: 1px solid #f0d0d0;
        border-radius: .7rem;
        background: #fff5f5;
        color: #8c3333;
        font-size: .82rem;
    }

    .resource-dialog__footer {
        display: flex;
        justify-content: flex-end;
        gap: .55rem;
        padding: .95rem 1.4rem 1.2rem;
        border-top: 1px solid #e6eee7;
    }

    .resource-button--cancel {
        border-color: #e1e8e2;
        background: #f6f8f6;
        color: #59665b;
    }

    .resource-button--save {
        background: #17612c;
        color: #fff;
    }

    .resource-button--save:hover {
        background: #104c21;
        color: #fff;
    }

    .resource-button:focus-visible,
    .resource-dialog :is(input, button):focus-visible {
        outline: 2px solid #28763b;
        outline-offset: 2px;
    }

    .resource-confirm-dialog {
        width: min(440px, calc(100% - 1.5rem));
        padding: 0;
        border: 1px solid #e4e9e5;
        border-radius: 1rem;
        background: #fff;
        color: #1e3022;
        box-shadow: 0 28px 80px rgba(7, 30, 12, .3);
    }

    .resource-confirm-dialog::backdrop {
        background: rgba(8, 24, 11, .56);
        backdrop-filter: blur(6px);
    }

    .resource-confirm {
        padding: 1.75rem 1.5rem 1.45rem;
        text-align: center;
    }

    .resource-confirm__icon {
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

    .resource-confirm__title {
        margin: 0 0 .45rem;
        color: #112615;
        font-size: 1.22rem;
        font-weight: 700;
    }

    .resource-confirm__message {
        margin: 0 0 1.25rem;
        color: #4f6454;
        font-size: .9rem;
        line-height: 1.5;
    }

    .resource-confirm__actions {
        display: flex;
        justify-content: center;
        gap: .7rem;
    }

    .resource-confirm__accept {
        border-color: #dc2626;
        background: #dc2626;
        color: #fff;
    }

    .resource-confirm__accept:hover {
        border-color: #b91c1c;
        background: #b91c1c;
        color: #fff;
    }

    @media (max-width: 640px) {
        .resource-head {
            padding: 1.1rem;
        }

        .resource-dialog__header,
        .resource-dialog__body,
        .resource-dialog__footer {
            padding-inline: 1rem;
        }
    }
</style>

<main class="resource-page">
    <header class="resource-head">
        <div>
            <span class="resource-head__eyebrow">Reservas · Administración</span>
            <h1 class="resource-head__title">Recursos</h1>
            <p class="resource-head__description">Organiza los equipos y elementos que se pueden solicitar en una reserva.</p>
        </div>
        <button type="button" class="resource-button resource-button--new" id="open-resource-dialog">
            <span aria-hidden="true">＋</span>
            Nuevo recurso
        </button>
    </header>

    <div class="resource-toolbar">
        <div class="resource-search">
            <label for="resource-search">Buscar recurso</label>
            <input id="resource-search" type="search" placeholder="Nombre del recurso">
        </div>
        <p class="resource-count" id="resource-count" aria-live="polite">
            {{ $recursos->count() }} {{ $recursos->count() === 1 ? 'recurso registrado' : 'recursos registrados' }}
        </p>
    </div>

    <section class="resource-panel" aria-label="Listado de recursos">
        @if($recursos->isNotEmpty())
            <div class="resource-table-wrap">
                <table class="resource-table">
                    <thead>
                        <tr>
                            <th scope="col">Recurso</th>
                            <th scope="col">Identificador</th>
                            <th scope="col" class="resource-actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recursos as $recurso)
                            <tr data-resource-row data-search="{{ $recurso->nombre }}">
                                <td>
                                    <span class="resource-name">
                                        <span class="resource-name__icon" aria-hidden="true">
                                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="3" y="4" width="18" height="13" rx="2" />
                                                <path d="M8 21h8M12 17v4" />
                                            </svg>
                                        </span>
                                        {{ $recurso->nombre }}
                                    </span>
                                </td>
                                <td>#{{ $recurso->id }}</td>
                                <td class="resource-actions">
                                    <div class="resource-actions__buttons">
                                        <button
                                            type="button"
                                            class="resource-button resource-button--edit"
                                            data-edit-resource="{{ $recurso->id }}"
                                            data-update-url="{{ route('recursos.update', $recurso) }}"
                                            data-name="{{ $recurso->nombre }}"
                                        >Editar</button>
                                        <form method="POST" action="{{ route('recursos.destroy', $recurso) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="resource-button resource-button--delete" data-confirm-resource-delete>Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="resource-empty-filter" id="resource-no-results">
                            <td colspan="3" class="resource-empty">
                                <p class="resource-empty__title">No encontramos recursos</p>
                                <p class="resource-empty__text">Prueba con otro nombre.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <div class="resource-empty">
                <p class="resource-empty__title">Aún no hay recursos registrados</p>
                <p class="resource-empty__text">Agrega equipos o elementos para incluirlos en las reservas.</p>
            </div>
        @endif
    </section>
</main>

<dialog class="resource-dialog" id="resource-dialog" aria-labelledby="resource-dialog-title">
    <div class="resource-dialog__header">
        <div>
            <h2 class="resource-dialog__title" id="resource-dialog-title">Nuevo recurso</h2>
            <p class="resource-dialog__description">Registra un elemento disponible para las reservas.</p>
        </div>
        <button type="button" class="resource-dialog__close" data-close-resource-dialog aria-label="Cerrar">×</button>
    </div>

    <form method="POST" action="{{ route('recursos.store') }}">
        @csrf
        <div class="resource-dialog__body">
            @if($errors->any())
                <div class="resource-error" role="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <div class="resource-field">
                <label for="resource-name">Nombre del recurso</label>
                <input id="resource-name" type="text" name="nombre" value="{{ old('nombre') }}" maxlength="255" placeholder="Ej. Video beam, sonido o computador" required>
                @error('nombre')<span class="resource-error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="resource-dialog__footer">
            <button type="button" class="resource-button resource-button--cancel" data-close-resource-dialog>Cancelar</button>
            <button type="submit" class="resource-button resource-button--save">Guardar recurso</button>
        </div>
    </form>
</dialog>

<dialog class="resource-dialog" id="resource-edit-dialog" aria-labelledby="resource-edit-dialog-title">
    <div class="resource-dialog__header">
        <div>
            <h2 class="resource-dialog__title" id="resource-edit-dialog-title">Editar recurso</h2>
            <p class="resource-dialog__description">Actualiza el nombre de este elemento disponible.</p>
        </div>
        <button type="button" class="resource-dialog__close" data-close-resource-edit-dialog aria-label="Cerrar">×</button>
    </div>

    <form id="resource-edit-form" method="POST" action="{{ route('recursos.index') }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="editing_recurso_id" id="editing-recurso-id">
        <div class="resource-dialog__body">
            @if($errors->any() && old('editing_recurso_id'))
                <div class="resource-error" role="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            <div class="resource-field">
                <label for="edit-resource-name">Nombre del recurso</label>
                <input id="edit-resource-name" type="text" name="nombre" maxlength="255" required>
                @error('nombre')<span class="resource-error">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="resource-dialog__footer">
            <button type="button" class="resource-button resource-button--cancel" data-close-resource-edit-dialog>Cancelar</button>
            <button type="submit" class="resource-button resource-button--save">Guardar cambios</button>
        </div>
    </form>
</dialog>

<dialog class="resource-confirm-dialog" id="resource-delete-dialog" aria-labelledby="resource-delete-title">
    <div class="resource-confirm">
        <div class="resource-confirm__icon" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
        </div>
        <h2 class="resource-confirm__title" id="resource-delete-title">¿Eliminar recurso?</h2>
        <p class="resource-confirm__message" id="resource-delete-message"></p>
        <div class="resource-confirm__actions">
            <button type="button" class="resource-button resource-button--cancel" data-close-resource-delete>Cancelar</button>
            <button type="button" class="resource-button resource-confirm__accept" id="confirm-resource-delete">Sí, eliminar</button>
        </div>
    </div>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dialog = document.getElementById('resource-dialog');
    const openButton = document.getElementById('open-resource-dialog');
    const editDialog = document.getElementById('resource-edit-dialog');
    const editForm = document.getElementById('resource-edit-form');
    const editId = document.getElementById('editing-recurso-id');
    const editName = document.getElementById('edit-resource-name');
    const deleteDialog = document.getElementById('resource-delete-dialog');
    const deleteMessage = document.getElementById('resource-delete-message');
    const deleteAccept = document.getElementById('confirm-resource-delete');
    const searchInput = document.getElementById('resource-search');
    const countLabel = document.getElementById('resource-count');
    const rows = Array.from(document.querySelectorAll('[data-resource-row]'));
    const noResults = document.getElementById('resource-no-results');
    let pendingDeleteForm = null;

    const openEditDialog = function (button, oldValues) {
        editForm.action = button.dataset.updateUrl;
        editId.value = button.dataset.editResource;
        editName.value = oldValues && Object.prototype.hasOwnProperty.call(oldValues, 'nombre')
            ? oldValues.nombre || ''
            : button.dataset.name;
        editDialog.showModal();
        editName.focus();
    };

    openButton?.addEventListener('click', function () {
        dialog.showModal();
    });

    document.querySelectorAll('[data-close-resource-dialog], [data-close-resource-edit-dialog]').forEach(function (button) {
        button.addEventListener('click', function () {
            const target = button.hasAttribute('data-close-resource-edit-dialog') ? editDialog : dialog;
            target.close();
        });
    });

    [dialog, editDialog, deleteDialog].forEach(function (currentDialog) {
        currentDialog?.addEventListener('click', function (event) {
            if (event.target === currentDialog) currentDialog.close();
        });
    });

    document.querySelectorAll('[data-edit-resource]').forEach(function (button) {
        button.addEventListener('click', function () {
            openEditDialog(button);
        });
    });

    document.querySelectorAll('[data-confirm-resource-delete]').forEach(function (button) {
        button.addEventListener('click', function () {
            pendingDeleteForm = button.closest('form');
            const resourceName = button.closest('[data-resource-row]')?.querySelector('.resource-name')?.textContent.trim() || 'este recurso';
            deleteMessage.textContent = `Se eliminará "${resourceName}". Esta acción no se puede deshacer.`;
            deleteDialog.showModal();
        });
    });

    document.querySelectorAll('[data-close-resource-delete]').forEach(function (button) {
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

    const applySearch = function () {
        const query = (searchInput?.value || '').trim().toLowerCase();
        let visibleCount = 0;

        rows.forEach(function (row) {
            const visible = (row.dataset.search || '').toLowerCase().includes(query);
            row.hidden = !visible;
            if (visible) visibleCount += 1;
        });

        if (noResults) noResults.style.display = rows.length > 0 && visibleCount === 0 ? 'table-row' : 'none';
        if (countLabel) {
            countLabel.textContent = `${visibleCount} ${visibleCount === 1 ? 'recurso visible' : 'recursos visibles'}`;
        }
    };

    searchInput?.addEventListener('input', applySearch);

    @if($errors->any() && old('editing_recurso_id'))
        const failedResourceButton = Array.from(document.querySelectorAll('[data-edit-resource]'))
            .find(function (button) { return button.dataset.editResource === String(@json(old('editing_recurso_id'))); });
        if (failedResourceButton) {
            openEditDialog(failedResourceButton, @json(old()));
        } else {
            dialog?.showModal();
        }
    @elseif($errors->any())
        dialog?.showModal();
    @endif
});
</script>
@endsection
