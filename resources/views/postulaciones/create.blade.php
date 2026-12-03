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

<style>
    .form-label {
        font-weight: bold;
        color: #16370a; /* Verde oscuro Bucarelia */
        margin-bottom: 5px;
        display: block;
    }
    .form-control {
        border-radius: 10px;
        border: 1px solid #ced4da;
        padding: 10px;
    }
    .form-control:focus {
        border-color: #193b0c;
        box-shadow: 0 0 0 0.2rem rgba(25, 59, 12, 0.25);
    }
    .section-title {
        border-left: 5px solid #193b0c;
        padding-left: 10px;
        margin-top: 25px;
        margin-bottom: 15px;
        color: #193b0c;
        font-family: 'Arial Black', sans-serif;
    }
    .btn-bucarelia {
        background-color: #193b0c;
        color: white;
        font-weight: bold;
        border-radius: 12px;
        padding: 12px;
        transition: 0.3s;
    }
    .btn-bucarelia:hover {
        background-color: #2d5a1a;
        color: #fff;
        transform: translateY(-2px);
    }
</style>

<form method="POST" action="{{ route('postular.store') }}" enctype="multipart/form-data" class="p-4 shadow-sm rounded-4 bg-white">
    @csrf
    <input type="hidden" name="vacante_id" value="{{ $vacante->id }}">

    <h5 class="section-title"><i class="bi bi-shield-check"></i> Términos y Requisitos</h5>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">¿Cumple con los requisitos de la vacante?</label>
            <select name="acepta_requisitos" class="form-select" required>
                <option value="" selected disabled>Seleccione una opción</option>
                <option value="si">Sí, cumplo con todo</option>
                <option value="no">No cumplo con todo</option>
            </select>
        </div>
        <div class="col-md-6 mb-3 d-flex align-items-center">
            <div class="form-check mt-4">
                <input type="checkbox" class="form-check-input" id="acepta_datos" name="acepta_datos" value="1" required>
                <label class="form-check-label text-muted" for="acepta_datos" style="font-size: 0.9rem;">
                    Acepto el tratamiento de mis datos personales
                </label>
            </div>
        </div>
    </div>

    <h5 class="section-title"><i class="bi bi-person-badge"></i> Datos Personales</h5>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Documento de Identidad</label>
            <input type="text" name="documento" class="form-control" placeholder="Ej: 1098..." required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Nombre Completo</label>
            <input type="text" name="nombre" class="form-control" placeholder="Nombre y Apellidos" required>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Lugar de Residencia</label>
            <input type="text" name="residencia" class="form-control" placeholder="Ciudad / Barrio">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Fecha de Nacimiento</label>
            <input type="date" name="fecha_nacimiento" class="form-control">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Nacionalidad</label>
            <input type="text" name="nacionalidad" class="form-control" placeholder="Ej: Colombiana">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Edad</label>
            <input type="number" name="edad" class="form-control" placeholder="Años">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="email" class="form-control" placeholder="ejemplo@correo.com" required>
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">WhatsApp</label>
            <input type="text" name="whatsapp" class="form-control" placeholder="Número con código de área">
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Celular Principal</label>
            <input type="text" name="celular_principal" class="form-control" placeholder="Celular de contacto" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Celular Secundario</label>
            <input type="text" name="celular_secundario" class="form-control" placeholder="Opcional">
        </div>
    </div>

    <h5 class="section-title"><i class="bi bi-mortarboard"></i> Formación Académica</h5>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Nivel de Estudios Alcanzado</label>
            <select name="nivel_estudio" class="form-select">
                <option value="" selected disabled>Seleccione su nivel</option>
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

        <h5 class="section-title"><i class="bi bi-briefcase"></i> Experiencia Laboral</h5>
    <div class="mb-3">
        <label class="form-label">Detalle su experiencia laboral (Cargos, Empresas y Tiempo)</label>
        <textarea 
            name="experiencia_laboral" 
            class="form-control" 
            rows="5" 
            placeholder="Ej: Auxiliar de Campo en Finca La Esperanza (2 años). Labores: Recolección, control de plagas y fertilización..."
            style="resize: none;"
        ></textarea>
        <small class="text-muted">Describa brevemente sus últimos empleos y las funciones que realizaba.</small>
    </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">¿Tiene familiares en Bucarelia?</label>
            <select name="familiares_empresa" class="form-select">
                <option value="">Seleccione</option>
                <option value="si">Sí</option>
                <option value="no">No</option>
            </select>
        </div>
    </div>

    <h5 class="section-title"><i class="bi bi-telephone-outbound"></i> Referencia de Contacto</h5>
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Nombre de Referencia</label>
            <input type="text" name="referencia_nombre" class="form-control" placeholder="Nombre completo">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Teléfono</label>
            <input type="text" name="referencia_telefono" class="form-control" placeholder="Número de teléfono">
        </div>
        <div class="col-md-4 mb-3">
            <label class="form-label">Parentesco</label>
            <input type="text" name="referencia_parentesco" class="form-control" placeholder="Ej: Hermano, Amigo">
        </div>
    </div>

    <h5 class="section-title"><i class="bi bi-file-earmark-pdf"></i> Documentación</h5>
    <div class="mb-4">
        <label class="form-label">Adjuntar Hoja de Vida (Solo PDF)</label>
        <div class="input-group">
            <span class="input-group-text bg-success text-white"><i class="bi bi-file-earmark-arrow-up"></i></span>
            <input type="file" name="cv" class="form-control" accept="application/pdf">
        </div>
        <small class="text-muted">Asegúrese de que el archivo no supere los 2MB.</small>
    </div>

    <button type="submit" class="btn btn-bucarelia w-100 shadow">
        <i class="bi bi-send-check"></i> ENVIAR MI POSTULACIÓN
    </button>
</form>
Autorizo de manera previa, expresa e informada a Palmas Oleaginosas Bucarelia S.A.S. para tratar mis datos personales conforme a la Ley 1581 de 2012, el Decreto 1377 de 2013 y la Ley 2365 de 2024, con la finalidad de gestionar mi participación en procesos de selección, verificar la información suministrada y contactarme para oportunidades laborales. Declaro que conozco mis derechos como titular de la información y que puedo consultarlos en la Política de Tratamiento de Datos Personales de la compañía.

</div>
</div>

@endsection