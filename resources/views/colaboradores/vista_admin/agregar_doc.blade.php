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
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<div class="container" style="margin-top:115px; background-color:rgba(249, 248, 246, 0.692); padding:20px; border-radius:30px;">

    <h3 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #193b0c; ">Agregar Nuevo Documento</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

<form action="{{ route('agregarDocumento') }}" method="POST" enctype="multipart/form-data">
@csrf


<div id="contenedor-documentos">

    {{-- DOCUMENTO BASE --}}
    <div class="documento-box" style="align-content: center">
        <h5>Por Favor Complete Toda la Información</h5>

        @if ($tipo !== 'politicas')
            <label>Nombre carpeta</label>
            <input type="text" name="documentos[0][carpeta]" class="form-control">
        @else
            <input type="hidden" name="documentos[0][carpeta]" value="Políticas">
        @endif

        <label class="mt-2">Título</label>
        <input type="text" name="documentos[0][titulo]" class="form-control" required>

        <label class="mt-2">Documento</label>
        <input type="file" name="documentos[0][archivo]" class="form-control" required>

        @if ($tipo == 'politicas')
            <label class="mt-2">Pantallazo</label>
            <input type="file" name="documentos[0][pantallazo]" class="form-control" required>
        @endif

        <label class="mt-2">Área</label>
        <select class="form-select" aria-label="Default select example" name="area_trabajo3" value="{{old('area_trabajo3')}}">
                <option value="0" selected disabled>Selecciona un área</option>
                <option value="Agronómico ing">Agronómico ing</option>
                <option value="Agronómico general">Agronómico general</option>
                <option value="Contabilidad">Contabilidad</option>
                <option value="Nomina y contratación">Nomina y contratación</option>
                <option value="Servicios generales">Servicios generales</option>
                <option value="Selección y formación">Selección y formación</option>
                <option value="Bienestar social">Bienestar social</option>
                <option value="Comunicaciones">Comunicaciones</option>
                <option value="SST">SST</option>
                <option value="Sistemas">Sistemas</option>
                <option value="Gestión Humana">Gestión Humana</option>
                <option value="Compra de Frutos">Compra de Frutos</option>
                <option value="Compra General">Compra General</option>
                <option value="Almacén">Almacén</option>
                <option value="Planta ing">Planta ing</option>
                <option value="Asistentes Planta">Asistentes Planta</option>
                <option value="todas">Todas las áreas</option>
              </select>
        <button type="button" class="btn btn-danger mt-3 btn-remove" style="display:none">
            Eliminar documento
        </button>
    </div>

</div>

<button type="button" class="btn btn-secondary mb-3" id="agregarDocumento">
    + Agregar otro documento
</button>

<button type="submit" class="btn btn-primary w-100">
    Guardar documentos
</button>

</form><br><br>
<a href="{{ route('eventos.home') }}" class="btn btn-secondary w-100">Terminar</a>
</div>

</div>
<script>
let index = 1;

document.getElementById('agregarDocumento').addEventListener('click', function () {

    const contenedor = document.getElementById('contenedor-documentos');
    const original = contenedor.children[0];
    const clon = original.cloneNode(true);

    clon.querySelectorAll('input, select').forEach(el => {
        el.value = '';
        el.name = el.name.replace('[0]', `[${index}]`);
    });

    clon.querySelector('.numero').innerText = index + 1;
    clon.querySelector('.btn-remove').style.display = 'block';

    clon.querySelector('.btn-remove').addEventListener('click', () => {
        clon.remove();
    });

    contenedor.appendChild(clon);
    index++;
});
</script>
@endsection