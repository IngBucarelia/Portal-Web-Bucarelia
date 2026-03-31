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

.form-container {
    max-width: 900px;
    margin: 40px auto;
    background: rgba(255,255,255,0.9);
    padding: 25px;
    border-radius: 15px;
}
</style>

<div class="container" style="margin-top:115px;">
    <div class="card mb-4 shadow">

    <div class="card-body">

        <h4 class="text-success">{{ $vacante->titulo }}</h4>

        <hr>

        <p><b>Estudios:</b> {{ $vacante->estudios }}</p>
        <p><b>Conocimientos:</b> {{ $vacante->conocimientos }}</p>
        <p><b>Destrezas:</b> {{ $vacante->destrezas }}</p>
        <p><b>Experiencia:</b> {{ $vacante->experiencia }}</p>
        <p><b>Requisitos adicionales:</b> {{ $vacante->requisitos_adicionales }}</p>

    </div>

</div>

<div class="form-container">

<h3 class="text-center">📄 Postulación - {{ $vacante->titulo }}</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('postular.store') }}" enctype="multipart/form-data">
@csrf

<input type="hidden" name="vacante_id" value="{{ $vacante->id }}">

{{-- CONFIRMACIONES --}}
<div class="mb-3">
    <label>¿Cumple requisitos?</label>
    <select name="acepta_requisitos" class="form-control" required>
        <option value="">Seleccione</option>
        <option value="si">Sí</option>
        <option value="no">No</option>
    </select>
</div>

<div class="mb-3">
    <label>
        <input type="checkbox" name="acepta_datos" value="1" required>
        Acepto tratamiento de datos
    </label>
</div>

{{-- DATOS --}}
<div class="row">

<div class="col-md-6 mb-3">
    <input type="text" name="documento" class="form-control" placeholder="Documento" required>
</div>

<div class="col-md-6 mb-3">
    <input type="text" name="nombre" class="form-control" placeholder="Nombre completo" required>
</div>

<div class="col-md-6 mb-3">
    <input type="text" name="residencia" class="form-control" placeholder="Lugar residencia">
</div>

<div class="col-md-6 mb-3">
    <input type="date" name="fecha_nacimiento" class="form-control">
</div>

<div class="col-md-6 mb-3">
    <input type="text" name="nacionalidad" class="form-control" placeholder="Nacionalidad">
</div>

<div class="col-md-6 mb-3">
    <input type="number" name="edad" class="form-control" placeholder="Edad">
</div>

<div class="col-md-6 mb-3">
    <input type="email" name="email" class="form-control" placeholder="Correo" required>
</div>

<div class="col-md-6 mb-3">
    <input type="text" name="whatsapp" class="form-control" placeholder="WhatsApp">
</div>

<div class="col-md-6 mb-3">
    <input type="text" name="celular_principal" class="form-control" placeholder="Celular principal" required>
</div>

<div class="col-md-6 mb-3">
    <input type="text" name="celular_secundario" class="form-control" placeholder="Celular adicional">
</div>

</div>

{{-- ESTUDIOS --}}
<div class="mb-3">
<select name="nivel_estudio" class="form-control">
    <option value="">Nivel de estudios</option>
    <option>No se leer ni escribir</option>
    <option>Primaria</option>
    <option>Bachillerato Incompleto</option>
    <option>Bachiller</option>
    <option>Técnico</option>
    <option>Tecnólogo</option>
    <option>Profesional</option>
    <option>Especialista</option>
    <option>Magíster</option>
    <option>Doctorado</option>
</select>
</div>

{{-- REFERENCIA SEPARADA --}}
<div class="row">
    <div class="col-md-4 mb-3">
        <input type="text" name="referencia_nombre" class="form-control" placeholder="Nombre referencia">
    </div>

    <div class="col-md-4 mb-3">
        <input type="text" name="referencia_telefono" class="form-control" placeholder="Teléfono referencia">
    </div>

    <div class="col-md-4 mb-3">
        <input type="text" name="referencia_parentesco" class="form-control" placeholder="Parentesco">
    </div>
</div>

{{-- FAMILIARES --}}
<div class="mb-3">
<select name="familiares_empresa" class="form-control">
    <option value="">¿Tiene familiares en Bucarelia?</option>
    <option value="si">Sí</option>
    <option value="no">No</option>
</select>
</div>

{{-- CV --}}
<div class="mb-3">
    <label>Adjuntar hoja de vida (PDF)</label>
    <input type="file" name="cv" class="form-control" accept="application/pdf">
</div>

<button class="btn btn-success w-100">📩 Enviar Postulación</button>

</form>
Autorizo de manera previa, expresa e informada a Palmas Oleaginosas Bucarelia S.A.S. para tratar mis datos personales conforme a la Ley 1581 de 2012, el Decreto 1377 de 2013 y la Ley 2365 de 2024, con la finalidad de gestionar mi participación en procesos de selección, verificar la información suministrada y contactarme para oportunidades laborales. Declaro que conozco mis derechos como titular de la información y que puedo consultarlos en la Política de Tratamiento de Datos Personales de la compañía.

</div>
</div>

@endsection