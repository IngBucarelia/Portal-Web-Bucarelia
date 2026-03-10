@extends('layouts.plantilla')

@section('ContainerGlobal')

<div class="solo-boletin-bg">

    <div class="container mt-5"
        style="margin-top:115px !important;
        background-color:rgba(251, 249, 248, 0.69);
        padding:20px;
        border-radius:30px;">

        <h2 class="mb-4">📄 Cargar Boletín Mensual</h2>

        <form action="{{ route('boletines.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Título</label>
                <input type="text" name="titulo" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Descripción</label>
                <textarea name="descripcion" class="form-control" rows="4"></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mes</label>
                    <input type="number" name="mes" class="form-control" min="1" max="12" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Año</label>
                    <input type="number" name="anio" class="form-control" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Boletín (PDF)</label>
                <input type="file" name="archivo_pdf" class="form-control" accept="application/pdf" required>
            </div>

            <button class="btn btn-success">Guardar Boletín</button>
            <a href="{{ route('boletines.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

</div>

<style>
.solo-boletin-bg {
    min-height: 100vh;
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    padding-bottom: 60px;
}
</style>

@endsection