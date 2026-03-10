@extends('layouts.plantilla')
@section('ContainerGlobal')
<div class="container">

    <h1 class="text-center" style="text-align: left; 
font-family: Arial Black; 
font-weight: bold; 
font-size: 50px; 
color: #146606;margin-top:120px !important">Actualizar URL de Power BI</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.powerbi.update') }}" method="POST">
        @csrf
        @method('POST')
        
        <div class="mb-3">
            <label for="url" class="form-label">Ingrese la Nueva URL de Power BI, Para Actualizar el link a POwer BI</label>
            <input type="url" name="url" class="form-control" value="{{ $powerbi->url ?? '' }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar URL</button>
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
<!-- esto es una prueba que se subio con exito el 3-04-25 -->
@endsection
