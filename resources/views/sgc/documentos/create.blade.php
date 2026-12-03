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
    /* Estilo para que se note cuando los checks están bloqueados */
    .rol-check:disabled + span {
        color: #6c757d;
        text-decoration: line-through;
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<div class="container" style="margin-top:115px; background-color:rgba(249, 248, 246, 0.85); padding:30px; border-radius:30px; box-shadow: 0px 4px 15px rgba(0,0,0,0.2);">

    <h3 style="text-align: center; font-family: Arial Black; font-weight: bold; font-size: 50px; color: #193b0c; margin-bottom: 30px;">
        Cargar Documento SGC
    </h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
    <form method="POST" action="{{ route('sgc.documentos.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label class="form-label">Código:</label>
            <input type="text" name="codigo" class="form-control" placeholder="Ej: SGC-PR-001" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Título:</label>
            <input type="text" name="titulo" class="form-control" placeholder="Título del documento" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción:</label>
            <textarea name="descripcion" class="form-control" rows="3"></textarea>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Proceso Asociado:</label>
                <select name="proceso_id" id="proceso_id" class="form-control">
                    <option value="" selected>--- Ninguno / Transversal ---</option>
                    @foreach($procesos as $p)
                        <option value="{{ $p->id }}">{{ $p->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input type="checkbox" class="form-check-input" id="transversal" name="transversal">
                    <label class="form-check-label font-weight-bold" for="transversal">
                        <strong>¿Es Documento Transversal?</strong>
                    </label>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Archivo PDF:</label>
            <input type="file" name="archivo" class="form-control" accept="application/pdf" required>
        </div>

        <hr>
        <h5>Roles con acceso de lectura:</h5>
        <div class="row" id="roles-container">
            @foreach($roles as $r)
                <div class="col-md-3 mb-2">
                    <label>
                        <input type="checkbox" class="rol-check" name="roles[]" value="{{ $r->id }}">
                        <span>{{ $r->nombre }}</span>
                    </label>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success btn-lg px-5">
                <i class="bi bi-cloud-arrow-up"></i> Guardar Documento
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const checkTransversal = document.getElementById('transversal');
    const selectProceso = document.getElementById('proceso_id');
    const checkboxes = document.querySelectorAll('.rol-check');

    checkTransversal.addEventListener('change', function() {
        if (this.checked) {
            // Si es transversal: marcar todos y deshabilitar select
            checkboxes.forEach(cb => {
                cb.checked = true;
                cb.disabled = true;
            });
            selectProceso.value = "";
            selectProceso.disabled = true;
        } else {
            // Si no es transversal: desmarcar todos y habilitar select
            checkboxes.forEach(cb => {
                cb.checked = false;
                cb.disabled = false;
            });
            selectProceso.disabled = false;
        }
    });
});
</script>
@endsection