@extends('layouts.plantilla')

@section('ContainerGlobal')
<div class="container">
    <h1 class="text-center"   style="margin-top: 20px;text-align: center; 
    font-family: Tahoma  Black; 
    font-weight: bold; 
    font-size: 50px; 
    color: #09812b; 
    text-shadow: -1px 0 #f6f3f3, 0 5px #e2daab, 1px 0 #e2daab, 0 -1px #f5f0f0;">Editar Registro de Documento</h1>

    <form action="{{ route('documentos.update', $documentoPublico->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" value="{{ $documentoPublico->titulo }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3" required>{{ $documentoPublico->descripcion }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Archivo PDF (Opcional, solo si deseas reemplazar)</label>
            <input type="file" name="archivo" class="form-control" accept=".pdf">
            
            <!-- Vista en miniatura del PDF -->
            <p><strong>Archivo actual:</strong> <a href="{{ asset($documentoPublico->archivo) }}" target="_blank">Ver PDF</a></p>
            <iframe src="{{ asset($documentoPublico->archivo) }}" width="100" height="120"></iframe>
        </div>

        <button type="submit" class="btn btn-success mb-3 w-100">Actualizar Documento</button><br><br>
        <a href="{{ route('documentos_publicos.index') }}" class="btn btn-secondary w-100">Cancelar</a>
    </form>
</div>



<style>
    body {
        background-color: #e8f5e9; /* Fondo verde claro */
        font-family: 'Arial', sans-serif;
    }

    .container {
        max-width: 1200px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        margin-top: 30px;
        margin-bottom: -30px
    }

    h2 {
        color: #2e7d32; /* Verde oscuro */
        text-align: center;
        font-weight: bold;
    }

    .btn-agregar {
        background: #66bb6a; /* Verde más claro */
        color: white;
        font-weight: bold;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        transition: 0.3s;
    }

    .btn-agregar:hover {
        background: #388e3c; /* Verde más fuerte */
    }

    .table {
        background: #f1f8e9; /* Fondo de la tabla */
        text-align: center;
        border-radius: 10px;
        overflow: hidden;
    }

    .table th {
        background: #66bb6a;
        color: white;
        font-size: 16px;
    }

    .table td {
        vertical-align: middle;
    }

    .img-thumbnail, .video-thumbnail {
        border-radius: 5px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .btn-danger {
        background: #e53935;
        border: none;
        font-weight: bold;
    }

    .btn-danger:hover {
        background: #b71c1c;
    }

    .text-muted {
        font-size: 16px;
        font-weight: bold;
    }
</style>
@endsection
