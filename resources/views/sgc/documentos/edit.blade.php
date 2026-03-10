@extends('layouts.plantilla')

@section('ContainerGlobal')
<div class="container mt-5">

<h3 class="mb-4">✏ Editar Documento SGC</h3>

<form method="POST"
      action="{{ route('documentos.update', $documento) }}"
      enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="form-label">Código</label>
    <input type="text"
           name="codigo"
           value="{{ $documento->codigo }}"
           class="form-control"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Título</label>
    <input type="text"
           name="titulo"
           value="{{ $documento->titulo }}"
           class="form-control"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Proceso</label>
    <select name="proceso_id" class="form-control">
        <option value="">Transversal</option>
        @foreach($procesos as $p)
            <option value="{{ $p->id }}"
                {{ $documento->proceso_id == $p->id ? 'selected' : '' }}>
                {{ $p->nombre }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Archivo PDF (opcional)</label>
    <input type="file" name="archivo" class="form-control">
    <small class="text-muted">
        Actual: {{ basename($documento->archivo) }}
    </small>
</div>

<div class="mb-3">
    <label class="form-label">Roles con acceso</label>
    <div class="row">
        @foreach($roles as $r)
            <div class="col-md-4">
                <label>
                    <input type="checkbox"
                           name="roles[]"
                           value="{{ $r->id }}"
                           {{ $documento->roles->contains($r->id) ? 'checked' : '' }}>
                    {{ $r->nombre }}
                </label>
            </div>
        @endforeach
    </div>
</div>

<div class="mt-4">
    <button class="btn btn-success">💾 Guardar cambios</button>
    <a href="{{ route('documentos.index') }}"
       class="btn btn-secondary">
        Cancelar
    </a>
</div>

</form>

</div>
@endsection