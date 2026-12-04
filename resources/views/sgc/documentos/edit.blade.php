@extends('layouts.admin')

@section('titulo', 'Editar documento SGC')

@section('ContainerGlobal')
@include('sgc.documentos._form-styles')

<main class="sgc-form-page">
    <header class="sgc-form-header">
        <div>
            <h1 class="sgc-form-title">Editar documento</h1>
            <p class="sgc-form-subtitle">Actualiza el archivo, el proceso asociado o la visibilidad.</p>
        </div>
    </header>

    @if($errors->any())
        <div class="alert alert-danger mb-0" role="alert">
            <strong>Revisa la información:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        class="sgc-form-card"
        method="POST"
        action="{{ route('sgc.documentos.update', $documento) }}"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        <div class="sgc-form-grid">
            <div class="sgc-form-field">
                <label class="sgc-form-label" for="sgc-code">Código</label>
                <input
                    class="sgc-form-control"
                    id="sgc-code"
                    name="codigo"
                    type="text"
                    value="{{ old('codigo', $documento->codigo) }}"
                    maxlength="255"
                    required
                >
                @error('codigo')<span class="sgc-form-error">{{ $message }}</span>@enderror
            </div>

            <div class="sgc-form-field">
                <label class="sgc-form-label" for="sgc-title">Título</label>
                <input
                    class="sgc-form-control"
                    id="sgc-title"
                    name="titulo"
                    type="text"
                    value="{{ old('titulo', $documento->titulo) }}"
                    maxlength="255"
                    required
                >
                @error('titulo')<span class="sgc-form-error">{{ $message }}</span>@enderror
            </div>

            <div class="sgc-form-field sgc-form-field--full">
                <label class="sgc-form-label" for="sgc-process">Proceso</label>
                <select
                    class="sgc-form-control"
                    id="sgc-process"
                    name="proceso_id"
                    data-process-select
                    required
                >
                    <option value="">Selecciona un proceso</option>
                    @foreach($procesos as $proceso)
                        <option
                            value="{{ $proceso->id }}"
                            @selected((string) old('proceso_id', $documento->proceso_id) === (string) $proceso->id)
                        >
                            {{ $proceso->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('proceso_id')<span class="sgc-form-error">{{ $message }}</span>@enderror
            </div>

            <div class="sgc-form-field sgc-form-field--full">
                <label class="sgc-form-check" for="sgc-transversal">
                    <input type="hidden" name="transversal" value="0">
                    <input
                        id="sgc-transversal"
                        type="checkbox"
                        name="transversal"
                        value="1"
                        data-transversal-checkbox
                        @checked(old('transversal', $documento->transversal))
                    >
                    <span>
                        <strong>Documento transversal</strong>
                        <small>Al marcarlo, será visible para todos los usuarios que tengan acceso al módulo SGC.</small>
                    </span>
                </label>
            </div>

            <div class="sgc-form-field sgc-form-field--full">
                <label class="sgc-form-label" for="sgc-description">Descripción (opcional)</label>
                <textarea
                    class="sgc-form-control"
                    id="sgc-description"
                    name="descripcion"
                    rows="4"
                    placeholder="Agrega un resumen que ayude a identificar el documento."
                >{{ old('descripcion', $documento->descripcion) }}</textarea>
                @error('descripcion')<span class="sgc-form-error">{{ $message }}</span>@enderror
            </div>

            <div class="sgc-form-field sgc-form-field--full">
                <label class="sgc-form-label" for="sgc-file">Reemplazar archivo PDF (opcional)</label>
                <input
                    class="sgc-form-control"
                    id="sgc-file"
                    name="archivo"
                    type="file"
                    accept="application/pdf,.pdf"
                >
                <p class="sgc-form-help">Archivo actual: {{ basename($documento->archivo) }}. Deja vacío para conservarlo.</p>
                @error('archivo')<span class="sgc-form-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="sgc-form-actions">
            <a class="sgc-form-button sgc-form-button--cancel" href="{{ route('sgc.documentos.index') }}">Cancelar</a>
            <button class="sgc-form-button sgc-form-button--primary" type="submit">Guardar cambios</button>
        </div>
    </form>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const transversal = document.querySelector('[data-transversal-checkbox]');
    const process = document.querySelector('[data-process-select]');
    if (!transversal || !process) return;

    const updateProcessField = function () {
        process.disabled = transversal.checked;
        process.required = !transversal.checked;
        if (transversal.checked) process.value = '';
    };

    transversal.addEventListener('change', updateProcessField);
    updateProcessField();
});
</script>
@endsection
