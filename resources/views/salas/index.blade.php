@extends('layouts.admin')

@section('titulo', 'Administrar salas')

@section('ContainerGlobal')
<style>
    .space-page {
        max-width: 1440px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .space-head {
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

    .space-head__eyebrow {
        display: block;
        margin-bottom: .28rem;
        color: rgba(226, 246, 230, .75);
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .space-head__title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.35rem, 1.1rem + .8vw, 1.75rem);
        font-weight: 700;
        letter-spacing: -.025em;
    }

    .space-head__description {
        margin: .3rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .88rem;
    }

    .space-button {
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

    .space-button:hover {
        transform: translateY(-1px);
    }

    .space-button--new {
        border-color: rgba(255, 255, 255, .28);
        background: rgba(255, 255, 255, .15);
        color: #fff;
    }

    .space-button--new:hover {
        background: rgba(255, 255, 255, .25);
        color: #fff;
    }

    .space-button--edit {
        border-color: #dce8df;
        background: #fff;
        color: #31523a;
    }

    .space-button--edit:hover {
        background: #f0f7f1;
        color: #174b24;
    }

    .space-button--delete {
        border-color: #f1d8d8;
        background: #fff;
        color: #a13d3d;
    }

    .space-button--delete:hover {
        background: #fff4f4;
        color: #842e2e;
    }

    .space-toolbar {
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

    .space-search {
        display: grid;
        gap: .35rem;
        width: min(100%, 380px);
    }

    .space-search label,
    .space-field label {
        color: #35523b;
        font-size: .76rem;
        font-weight: 700;
    }

    .space-search input,
    .space-field input {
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

    .space-search input:focus,
    .space-field input:focus {
        border-color: #3c8750;
        outline: 3px solid rgba(60, 135, 80, .14);
    }

    .space-count {
        margin: 0 0 .1rem;
        color: #68776b;
        font-size: .82rem;
    }

    .space-panel {
        overflow: hidden;
        border: 1px solid #e2eae3;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 14px 28px -24px rgba(16, 48, 23, .35);
    }

    .space-table-wrap {
        overflow-x: auto;
    }

    .space-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .space-table th {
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

    .space-table td {
        padding: .9rem 1rem;
        border-bottom: 1px solid #edf1ed;
        color: #26382a;
        font-size: .86rem;
        vertical-align: middle;
    }

    .space-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .space-table tbody tr:hover {
        background: #fbfdfb;
    }

    .space-name {
        font-weight: 700;
        color: #1d3823;
    }

    .space-subtext {
        display: block;
        margin-top: .18rem;
        color: #79867b;
        font-size: .76rem;
    }

    .space-status {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .3rem .58rem;
        border-radius: 999px;
        font-size: .73rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .space-status::before {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .space-status--active {
        background: #e8f4eb;
        color: #246236;
    }

    .space-status--inactive {
        background: #f2f3f2;
        color: #68716a;
    }

    .space-actions {
        display: flex;
        align-items: center;
        gap: .4rem;
        white-space: nowrap;
    }

    .space-actions form {
        margin: 0;
    }

    .space-actions .space-button {
        min-height: 34px;
        padding: .4rem .65rem;
        font-size: .76rem;
    }

    .space-empty {
        padding: 3rem 1.5rem;
        text-align: center;
    }

    .space-empty__title {
        margin: 0;
        color: #29432f;
        font-size: 1rem;
        font-weight: 700;
    }

    .space-empty__text {
        margin: .4rem 0 0;
        color: #738075;
        font-size: .85rem;
    }

    .space-empty-filter {
        display: none;
    }

    .space-dialog {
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

    .space-dialog::backdrop {
        background: rgba(12, 31, 16, .55);
        backdrop-filter: blur(3px);
    }

    .space-dialog__header {
        display: flex;
        align-items: start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.4rem;
        border-bottom: 1px solid #e6eee7;
    }

    .space-dialog__title {
        margin: 0;
        color: #1d3823;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .space-dialog__description {
        margin: .28rem 0 0;
        color: #718074;
        font-size: .82rem;
    }

    .space-dialog__close {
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

    .space-dialog__body {
        display: grid;
        gap: 1rem;
        padding: 1.25rem 1.4rem;
    }

    .space-fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .9rem;
    }

    .space-field {
        display: grid;
        align-content: start;
        gap: .38rem;
    }

    .space-field--full {
        grid-column: 1 / -1;
    }

    .space-field input[type="color"] {
        min-height: 42px;
        padding: .25rem;
        cursor: pointer;
    }

    .space-check {
        display: flex;
        align-items: center;
        gap: .55rem;
        color: #35523b;
        font-size: .84rem;
        font-weight: 600;
    }

    .space-check input {
        width: 17px;
        height: 17px;
        accent-color: #26713a;
    }

    .space-error {
        margin: 0;
        padding: .75rem .85rem;
        border: 1px solid #f0d0d0;
        border-radius: .7rem;
        background: #fff5f5;
        color: #8c3333;
        font-size: .82rem;
    }

    .space-error ul {
        margin: 0;
        padding-left: 1.1rem;
    }

    .space-field__error {
        color: #a13d3d;
        font-size: .75rem;
    }

    .space-dialog__footer {
        display: flex;
        justify-content: flex-end;
        gap: .55rem;
        padding: .95rem 1.4rem 1.2rem;
        border-top: 1px solid #e6eee7;
    }

    .space-button--cancel {
        border-color: #e1e8e2;
        background: #f6f8f6;
        color: #59665b;
    }

    .space-button--save {
        background: #17612c;
        color: #fff;
    }

    .space-button--save:hover {
        background: #104c21;
        color: #fff;
    }

    .space-button:focus-visible,
    .space-dialog :is(input, button):focus-visible {
        outline: 2px solid #28763b;
        outline-offset: 2px;
    }

    .space-confirm-dialog {
        width: min(440px, calc(100% - 1.5rem));
        padding: 0;
        border: 1px solid #e4e9e5;
        border-radius: 1rem;
        background: #fff;
        color: #1e3022;
        box-shadow: 0 28px 80px rgba(7, 30, 12, .3);
    }

    .space-confirm-dialog::backdrop {
        background: rgba(8, 24, 11, .56);
        backdrop-filter: blur(6px);
    }

    .space-confirm {
        padding: 1.75rem 1.5rem 1.45rem;
        text-align: center;
    }

    .space-confirm__icon {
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

    .space-confirm__title {
        margin: 0 0 .45rem;
        color: #112615;
        font-size: 1.22rem;
        font-weight: 700;
    }

    .space-confirm__message {
        margin: 0 0 1.25rem;
        color: #4f6454;
        font-size: .9rem;
        line-height: 1.5;
    }

    .space-confirm__actions {
        display: flex;
        justify-content: center;
        gap: .7rem;
    }

    .space-confirm__accept {
        border-color: #dc2626;
        background: #dc2626;
        color: #fff;
    }

    .space-confirm__accept:hover {
        border-color: #b91c1c;
        background: #b91c1c;
        color: #fff;
    }

    @media (max-width: 640px) {
        .space-head {
            padding: 1.1rem;
        }

        .space-fields {
            grid-template-columns: 1fr;
        }

        .space-field--full {
            grid-column: auto;
        }

        .space-dialog__header,
        .space-dialog__body,
        .space-dialog__footer {
            padding-inline: 1rem;
        }
    }
</style>

<main class="space-page">
    <header class="space-head">
        <div>
            <span class="space-head__eyebrow">Reservas · Administración</span>
            <h1 class="space-head__title">Salas</h1>
            <p class="space-head__description">Administra los espacios disponibles para las reservas.</p>
        </div>
        <button type="button" class="space-button space-button--new" id="open-sala-dialog">
            <span aria-hidden="true">＋</span>
            Nueva sala
        </button>
    </header>

    <div class="space-toolbar">
        <div class="space-search">
            <label for="sala-search">Buscar sala</label>
            <input id="sala-search" type="search" placeholder="Nombre o ubicación">
        </div>
        <p class="space-count" id="sala-count" aria-live="polite">
            {{ $salas->count() }} {{ $salas->count() === 1 ? 'sala registrada' : 'salas registradas' }}
        </p>
    </div>

    <section class="space-panel" aria-label="Listado de salas">
        @if($salas->isNotEmpty())
            <div class="space-table-wrap">
                <table class="space-table">
                    <thead>
                        <tr>
                            <th scope="col">Sala</th>
                            <th scope="col">Ubicación</th>
                            <th scope="col">Capacidad</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="sala-rows">
                        @foreach($salas as $sala)
                            <tr data-sala-row data-search="{{ $sala->nombre }} {{ $sala->ubicacion }} {{ $sala->capacidad }}">
                                <td>
                                    <span class="space-name">{{ $sala->nombre }}</span>
                                    <span class="space-subtext">Sala #{{ $sala->id }}</span>
                                </td>
                                <td>{{ $sala->ubicacion ?: 'Sin ubicación' }}</td>
                                <td>{{ $sala->capacidad ? $sala->capacidad . ' personas' : 'No especificada' }}</td>
                                <td>
                                    @if($sala->activo)
                                        <span class="space-status space-status--active">Activa</span>
                                    @else
                                        <span class="space-status space-status--inactive">Inactiva</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="space-actions">
                                        <button
                                            type="button"
                                            class="space-button space-button--edit"
                                            data-edit-sala="{{ $sala->id }}"
                                            data-update-url="{{ route('salas.update', $sala) }}"
                                            data-name="{{ $sala->nombre }}"
                                            data-location="{{ $sala->ubicacion }}"
                                            data-capacity="{{ $sala->capacidad }}"
                                            data-color="{{ $sala->color ?: '#0d6efd' }}"
                                            data-active="{{ $sala->activo ? '1' : '0' }}"
                                        >Editar</button>
                                        <form action="{{ route('salas.destroy', $sala) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="space-button space-button--delete" data-confirm-sala-delete>Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="space-empty-filter" id="sala-no-results">
                            <td colspan="5" class="space-empty">
                                <p class="space-empty__title">No encontramos salas</p>
                                <p class="space-empty__text">Prueba con otro nombre o ubicación.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <div class="space-empty">
                <p class="space-empty__title">Aún no hay salas registradas</p>
                <p class="space-empty__text">Agrega una sala para habilitarla en las reservas.</p>
            </div>
        @endif
    </section>
</main>

<dialog class="space-dialog" id="sala-dialog" aria-labelledby="sala-dialog-title">
    <div class="space-dialog__header">
        <div>
            <h2 class="space-dialog__title" id="sala-dialog-title">Nueva sala</h2>
            <p class="space-dialog__description">Completa los datos del espacio que quieres registrar.</p>
        </div>
        <button type="button" class="space-dialog__close" data-close-sala-dialog aria-label="Cerrar">×</button>
    </div>

    <form method="POST" action="{{ route('salas.store') }}">
        @csrf
        <div class="space-dialog__body">
            @if($errors->any())
                <div class="space-error" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-fields">
                <div class="space-field space-field--full">
                    <label for="sala-nombre">Nombre</label>
                    <input id="sala-nombre" type="text" name="nombre" value="{{ old('nombre') }}" maxlength="255" required>
                    @error('nombre')<span class="space-field__error">{{ $message }}</span>@enderror
                </div>
                <div class="space-field">
                    <label for="sala-ubicacion">Ubicación</label>
                    <input id="sala-ubicacion" type="text" name="ubicacion" value="{{ old('ubicacion') }}" maxlength="255" placeholder="Ej. Edificio principal">
                    @error('ubicacion')<span class="space-field__error">{{ $message }}</span>@enderror
                </div>
                <div class="space-field">
                    <label for="sala-capacidad">Capacidad</label>
                    <input id="sala-capacidad" type="number" name="capacidad" value="{{ old('capacidad') }}" min="1" step="1" placeholder="Ej. 20">
                    @error('capacidad')<span class="space-field__error">{{ $message }}</span>@enderror
                </div>
                <div class="space-field">
                    <label for="sala-color">Color de referencia</label>
                    <input id="sala-color" type="color" name="color" value="{{ old('color', '#0d6efd') }}">
                    @error('color')<span class="space-field__error">{{ $message }}</span>@enderror
                </div>
                <div class="space-field">
                    <label>Disponibilidad</label>
                    <label class="space-check">
                        <input type="hidden" name="activo" value="0">
                        <input type="checkbox" name="activo" value="1" @checked(old('activo', true))>
                        Sala activa
                    </label>
                    @error('activo')<span class="space-field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
        <div class="space-dialog__footer">
            <button type="button" class="space-button space-button--cancel" data-close-sala-dialog>Cancelar</button>
            <button type="submit" class="space-button space-button--save">Guardar sala</button>
        </div>
    </form>
</dialog>

<dialog class="space-dialog" id="sala-edit-dialog" aria-labelledby="sala-edit-dialog-title">
    <div class="space-dialog__header">
        <div>
            <h2 class="space-dialog__title" id="sala-edit-dialog-title">Editar sala</h2>
            <p class="space-dialog__description">Actualiza los datos y la disponibilidad de este espacio.</p>
        </div>
        <button type="button" class="space-dialog__close" data-close-sala-edit-dialog aria-label="Cerrar">×</button>
    </div>

    <form id="sala-edit-form" method="POST" action="{{ route('salas.index') }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="editing_sala_id" id="editing-sala-id">
        <div class="space-dialog__body">
            @if($errors->any() && old('editing_sala_id'))
                <div class="space-error" role="alert">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-fields">
                <div class="space-field space-field--full">
                    <label for="edit-sala-nombre">Nombre</label>
                    <input id="edit-sala-nombre" type="text" name="nombre" maxlength="255" required>
                    @error('nombre')<span class="space-field__error">{{ $message }}</span>@enderror
                </div>
                <div class="space-field">
                    <label for="edit-sala-ubicacion">Ubicación</label>
                    <input id="edit-sala-ubicacion" type="text" name="ubicacion" maxlength="255">
                    @error('ubicacion')<span class="space-field__error">{{ $message }}</span>@enderror
                </div>
                <div class="space-field">
                    <label for="edit-sala-capacidad">Capacidad</label>
                    <input id="edit-sala-capacidad" type="number" name="capacidad" min="1" step="1">
                    @error('capacidad')<span class="space-field__error">{{ $message }}</span>@enderror
                </div>
                <div class="space-field">
                    <label for="edit-sala-color">Color de referencia</label>
                    <input id="edit-sala-color" type="color" name="color" value="#0d6efd" required>
                    @error('color')<span class="space-field__error">{{ $message }}</span>@enderror
                </div>
                <div class="space-field">
                    <label>Disponibilidad</label>
                    <label class="space-check">
                        <input type="hidden" name="activo" value="0">
                        <input type="checkbox" name="activo" value="1" id="edit-sala-activo">
                        Sala activa
                    </label>
                    @error('activo')<span class="space-field__error">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>
        <div class="space-dialog__footer">
            <button type="button" class="space-button space-button--cancel" data-close-sala-edit-dialog>Cancelar</button>
            <button type="submit" class="space-button space-button--save">Guardar cambios</button>
        </div>
    </form>
</dialog>

<dialog class="space-confirm-dialog" id="sala-delete-dialog" aria-labelledby="sala-delete-title">
    <div class="space-confirm">
        <div class="space-confirm__icon" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
        </div>
        <h2 class="space-confirm__title" id="sala-delete-title">¿Eliminar sala?</h2>
        <p class="space-confirm__message" id="sala-delete-message"></p>
        <div class="space-confirm__actions">
            <button type="button" class="space-button space-button--cancel" data-close-sala-delete>Cancelar</button>
            <button type="button" class="space-button space-confirm__accept" id="confirm-sala-delete">Sí, eliminar</button>
        </div>
    </div>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dialog = document.getElementById('sala-dialog');
    const openButton = document.getElementById('open-sala-dialog');
    const editDialog = document.getElementById('sala-edit-dialog');
    const editForm = document.getElementById('sala-edit-form');
    const editName = document.getElementById('edit-sala-nombre');
    const editLocation = document.getElementById('edit-sala-ubicacion');
    const editCapacity = document.getElementById('edit-sala-capacidad');
    const editColor = document.getElementById('edit-sala-color');
    const editActive = document.getElementById('edit-sala-activo');
    const editId = document.getElementById('editing-sala-id');
    const deleteDialog = document.getElementById('sala-delete-dialog');
    const deleteMessage = document.getElementById('sala-delete-message');
    const deleteAccept = document.getElementById('confirm-sala-delete');
    const searchInput = document.getElementById('sala-search');
    const countLabel = document.getElementById('sala-count');
    const rows = Array.from(document.querySelectorAll('[data-sala-row]'));
    const noResults = document.getElementById('sala-no-results');
    let pendingDeleteForm = null;

    const openEditDialog = function (button, values) {
        const oldValues = values || {};
        const value = function (key, fallback) {
            return Object.prototype.hasOwnProperty.call(oldValues, key) ? (oldValues[key] ?? '') : fallback;
        };

        editForm.action = button.dataset.updateUrl;
        editId.value = button.dataset.editSala;
        editName.value = value('nombre', button.dataset.name);
        editLocation.value = value('ubicacion', button.dataset.location || '');
        editCapacity.value = value('capacidad', button.dataset.capacity || '');
        editColor.value = value('color', button.dataset.color || '#0d6efd') || '#0d6efd';
        editActive.checked = String(value('activo', button.dataset.active || '0')) === '1';
        editDialog.showModal();
        editName.focus();
    };

    openButton?.addEventListener('click', function () {
        dialog.showModal();
    });

    document.querySelectorAll('[data-close-sala-dialog], [data-close-sala-edit-dialog]').forEach(function (button) {
        button.addEventListener('click', function () {
            const target = button.hasAttribute('data-close-sala-edit-dialog') ? editDialog : dialog;
            target.close();
        });
    });

    [dialog, editDialog, deleteDialog].forEach(function (currentDialog) {
        currentDialog?.addEventListener('click', function (event) {
            if (event.target === currentDialog) currentDialog.close();
        });
    });

    document.querySelectorAll('[data-edit-sala]').forEach(function (button) {
        button.addEventListener('click', function () {
            openEditDialog(button);
        });
    });

    document.querySelectorAll('[data-confirm-sala-delete]').forEach(function (button) {
        button.addEventListener('click', function () {
            pendingDeleteForm = button.closest('form');
            const salaName = button.closest('[data-sala-row]')?.querySelector('.space-name')?.textContent.trim() || 'esta sala';
            deleteMessage.textContent = `Se eliminará "${salaName}". Esta acción no se puede deshacer.`;
            deleteDialog.showModal();
        });
    });

    document.querySelectorAll('[data-close-sala-delete]').forEach(function (button) {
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
            countLabel.textContent = `${visibleCount} ${visibleCount === 1 ? 'sala visible' : 'salas visibles'}`;
        }
    };

    searchInput?.addEventListener('input', applySearch);

    @if($errors->any() && old('editing_sala_id'))
        const failedSalaButton = Array.from(document.querySelectorAll('[data-edit-sala]'))
            .find(function (button) { return button.dataset.editSala === String(@json(old('editing_sala_id'))); });
        if (failedSalaButton) {
            openEditDialog(failedSalaButton, @json(old()));
        } else {
            dialog?.showModal();
        }
    @elseif($errors->any())
        dialog?.showModal();
    @endif
});
</script>
@endsection
