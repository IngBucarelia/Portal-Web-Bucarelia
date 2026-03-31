@extends('layouts.plantilla')

@section('ContainerGlobal')

<div class="container" style="margin-top:115px; max-width:900px; background-color:whitesmoke; border-radius:35px">
<style>
     body {
     background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}
    .form-container {
        max-width: 900px;
        margin: 30px auto;
        background: #ffffff;
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,.08);
        font-family: Arial, sans-serif;
    }

    .form-title {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #1f2937;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 10px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    label {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #374151;
    }

    input, textarea {
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color .2s, box-shadow .2s;
    }

    textarea {
        resize: vertical;
        min-height: 120px;
    }

    input:focus, textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.15);
    }

    .image-group {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .actions {
        margin-top: 30px;
        display: flex;
        justify-content: flex-end;
        gap: 15px;
    }

    .btn {
        padding: 10px 22px;
        font-size: 14px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-primary {
        background-color: #2563eb;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: #1d4ed8;
    }

    .btn-secondary {
        background-color: #e5e7eb;
        color: #374151;
    }

    .btn-secondary:hover {
        background-color: #d1d5db;
    }
</style>
<h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #224117;">➕ Crear Vacante</h2>

@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('vacantes.store') }}">
@csrf

<input type="text" name="titulo" class="form-control mb-3" placeholder="Título de la vacante">

<textarea name="descripcion" class="form-control mb-3" placeholder="Descripción general"></textarea>

<h5>📋 Requisitos</h5>

<textarea name="estudios" class="form-control mb-2" placeholder="Estudios realizados"></textarea>

<textarea name="conocimientos" class="form-control mb-2" placeholder="Conocimientos"></textarea>

<textarea name="destrezas" class="form-control mb-2" placeholder="Destrezas y habilidades"></textarea>

<textarea name="experiencia" class="form-control mb-2" placeholder="Experiencia"></textarea>

<textarea name="requisitos_adicionales" class="form-control mb-3" placeholder="Requisitos adicionales"></textarea>

<label>
<input type="checkbox" name="activa" checked>
 Vacante activa
</label>

<br><br>

<button class="btn btn-success">Guardar</button>
<a href="{{ route('vacantes.index') }}" class="btn btn-secondary">Cancelar</a><br><br>

</form>

</div>

@endsection