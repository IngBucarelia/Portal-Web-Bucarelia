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
<div class="solo-boletin-bg">

    <div class="container mt-5"
        style="margin-top:115px !important;
        background-color:rgba(251, 249, 248, 0.69);
        padding:20px;
        border-radius:30px;">

        <h2 class="mb-4">📄 Editar Boletín Mensual</h2>

    <form action="{{ route('boletines.update', $boletin) }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf
    @method('PUT')

        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control"
                   value="{{ $boletin->titulo }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="4">{{ $boletin->descripcion }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Mes</label>
                <input type="number" name="mes" class="form-control"
                       min="1" max="12" value="{{ $boletin->mes }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Año</label>
                <input type="number" name="anio" class="form-control"
                       value="{{ $boletin->anio }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Reemplazar PDF (opcional)</label>
            <input type="file" name="archivo_pdf" class="form-control" accept="application/pdf">
        </div>

        <p class="text-muted">
            PDF actual:
            <a href="{{ route('boletines.descargar', $boletin) }}" target="_blank">
                Descargar
            </a>
        </p>

        <button class="btn btn-primary">Actualizar</button>
        <a href="{{ route('boletines.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection