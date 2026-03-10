@extends('layouts.plantilla')
@section('ContainerGlobal')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- jQuery (obligatorio) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<div class="container" style="margin-top: 115px;margin-bottom:-40px">
     <h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #dbf8d0; 
    ">Asignar Rol a Usuario en Intranet </h2>

<style>
     body {
    background-image: url('/storage/img/fondo_intra.jpg');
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

    
</style>
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-container">

    <form method="POST" action="{{ route('seguridad.roles.store') }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Usuario</label>
        <select name="user_id" class="form-control select2" required>
            <option value="">Buscar usuario...</option>
            @foreach($usuarios as $u)
                <option value="{{ $u->id }}">
                    {{ $u->name }} — {{ $u->email }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Rol</label>
        <select name="rol_id" class="form-control select2" required>
            <option value="">Seleccione rol...</option>
            @foreach($roles as $r)
                <option value="{{ $r->id }}">
                    {{ $r->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary">
        Asignar Rol
    </button>
</form>
</div>
</div>
<script>
$(document).ready(function () {
    $('.select2').select2({
        placeholder: 'Seleccione una opción',
        allowClear: true,
        width: '100'
    });
});
</script>
@endsection