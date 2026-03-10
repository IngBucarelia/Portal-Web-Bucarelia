@extends('layouts.plantilla')

@section('ContainerGlobal')
<style>
      body {
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    }
</style>
<div class="container" style="margin-top:120px; max-width:900px">

    <h2 style="
        text-align:center;
        font-family:Arial Black;
        font-size:45px;
        color:#194509;
        margin-bottom:30px
    ">
        ✏️ Editar Cumpleaños
    </h2>

    <form method="POST" action="{{ route('cumpleanos.update', $cumpleano->id) }}">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>Documento</label>
                <input type="text" name="documento" class="form-control"
                       value="{{ old('documento', $cumpleano->documento) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control"
                       value="{{ old('nombre', $cumpleano->nombre) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Cargo</label>
                <input type="text" name="cargo" class="form-control"
                       value="{{ old('cargo', $cumpleano->cargo) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Área</label>
                <input type="text" name="area" class="form-control"
                       value="{{ old('area', $cumpleano->area) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Fecha de nacimiento</label>
                <input type="date" name="fecha_nacimiento" class="form-control"
                       value="{{ old('fecha_nacimiento', $cumpleano->fecha_nacimiento) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Activo</label>
                <select name="activo" class="form-control">
                    <option value="1" {{ $cumpleano->activo ? 'selected' : '' }}>Sí</option>
                    <option value="0" {{ !$cumpleano->activo ? 'selected' : '' }}>No</option>
                </select>
            </div>

        </div>

        <div class="text-end mt-4">
            <a href="{{ route('cumpleanos.index') }}" class="btn btn-secondary">
                Cancelar
            </a>
            <button type="submit" class="btn btn-success">
                Guardar cambios
            </button>
        </div>

    </form>

</div>

@endsection