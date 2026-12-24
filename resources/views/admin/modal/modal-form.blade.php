@extends('layouts.admin')


@section('meta_description', 'Documentos para las politicas de la empresa numero uno en palmas de aceite bucarelia')
@section('titulo', 'Bucarelia-formulario-de-agregar-documentos')

@section('ContainerGlobal') <!-- Navbar personalizado -->
<div class="container">
    <h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #194509; 
    margin-top:100px; 
    margin-bottom:12px;">{{ isset($modal) ? 'Editar Modal' : 'Crear Modal' }}</h2>
    
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ isset($modal) ? route('modal.update', $modal->id) : route('modal.save') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($modal))
            @method('PUT')
        @endif
        
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $modal->titulo ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Texto</label>
            <textarea name="texto" class="form-control">{{ old('texto', $modal->texto ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Imagen o video</label>
            <input
                type="file"
                name="imagen"
                class="form-control"
                accept="image/jpeg,image/png,image/gif,video/mp4,video/webm,video/quicktime"
                {{ isset($modal) ? '' : 'required' }}
            >
            <small class="text-muted">Imágenes: máximo 2 MB. Videos MP4, WEBM o MOV: máximo 15 MB.</small>
            @if(isset($modal) && $modal->imagen)
                <div class="mt-2">
                    @if($modal->esVideo())
                        <video src="{{ asset('storage/' . $modal->imagen) }}" width="240" controls muted playsinline class="rounded shadow" aria-label="Video actual del modal"></video>
                    @else
                        <img src="{{ asset('storage/' . $modal->imagen) }}" width="150" class="rounded shadow" alt="Imagen actual del modal">
                    @endif
                </div>
            @endif
        </div>

        <button type="submit" class="btn modal-save-btn w-100">{{ isset($modal) ? 'Actualizar' : 'Guardar' }}</button><br><br>
        
        <a href="{{ url()->previous() }}" class="btn btn-secondary w-100">Atrás</a>
    </form>
</div>
<style>
     body{
    background-image: url('/storage/img/fondo_intra.jpg') !important;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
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

    .modal-save-btn {
        background: #146c2a;
        color: #ffffff !important;
        border-color: #146c2a;
    }

    .modal-save-btn:hover,
    .modal-save-btn:focus {
        background: #17612c;
        color: #ffffff !important;
        border-color: #17612c;
    }

    .modal-save-btn > span,
    .modal-save-btn svg {
        color: #ffffff !important;
        stroke: #ffffff;
        font-size: inherit;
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
