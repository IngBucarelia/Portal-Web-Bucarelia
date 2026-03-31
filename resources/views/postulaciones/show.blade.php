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
    max-width: 1000px;
    margin: 40px auto;
    background: rgba(255,255,255,0.95);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,.15);
}

.titulo-seccion {
    margin-top: 25px;
    font-weight: bold;
    color: #1b5e20;
    border-bottom: 2px solid #c8e6c9;
    padding-bottom: 5px;
}
</style>

<div class="container" style="margin-top:115px;">

<div class="form-container">

    <h2>📄 Detalle de Postulación</h2>

    {{-- BOTÓN VOLVER --}}
    <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">
        ⬅ Volver
    </a>

    {{-- DATOS PERSONALES --}}
    <h5 class="titulo-seccion">👤 Información Personal</h5>

    <div class="row">
        <div class="col-md-6"><b>Nombre:</b> {{ $postulacion->nombre }}</div>
        <div class="col-md-6"><b>Documento:</b> {{ $postulacion->documento }}</div>

        <div class="col-md-6"><b>Email:</b> {{ $postulacion->email }}</div>
        <div class="col-md-6"><b>WhatsApp:</b> {{ $postulacion->whatsapp }}</div>

        <div class="col-md-6"><b>Celular principal:</b> {{ $postulacion->celular_principal }}</div>
        <div class="col-md-6"><b>Celular adicional:</b> {{ $postulacion->celular_secundario }}</div>

        <div class="col-md-6"><b>Residencia:</b> {{ $postulacion->residencia }}</div>
        <div class="col-md-6"><b>Nacionalidad:</b> {{ $postulacion->nacionalidad }}</div>

        <div class="col-md-6"><b>Fecha nacimiento:</b> {{ $postulacion->fecha_nacimiento }}</div>
        <div class="col-md-6"><b>Edad:</b> {{ $postulacion->edad }}</div>
    </div>

    {{-- ESTUDIOS --}}
    <h5 class="titulo-seccion">🎓 Formación Académica</h5>

    <p><b>Nivel de estudio:</b> {{ $postulacion->nivel_estudio }}</p>

    {{-- REFERENCIA --}}
    <h5 class="titulo-seccion">📞 Referencia Personal</h5>

    <div class="row">
        <div class="col-md-4"><b>Nombre:</b> {{ $postulacion->referencia_nombre }}</div>
        <div class="col-md-4"><b>Teléfono:</b> {{ $postulacion->referencia_telefono }}</div>
        <div class="col-md-4"><b>Parentesco:</b> {{ $postulacion->referencia_parentesco }}</div>
    </div>

    {{-- OTROS --}}
    <h5 class="titulo-seccion">📌 Información Adicional</h5>

    <p><b>Familiares en la empresa:</b> {{ $postulacion->familiares_empresa }}</p>

    <p>
        <b>Cumple requisitos:</b>
        <span class="badge bg-info">{{ $postulacion->acepta_requisitos }}</span>
    </p>

    <p>
        <b>Acepta tratamiento de datos:</b>
        @if($postulacion->acepta_datos)
            <span class="badge bg-success">Sí</span>
        @else
            <span class="badge bg-danger">No</span>
        @endif
    </p>

    <p>
        <b>Estado actual:</b>
        <span class="badge bg-primary">{{ $postulacion->estado }}</span>
    </p>

    {{-- VACANTE --}}
    <h5 class="titulo-seccion">💼 Vacante</h5>

    <p>{{ $postulacion->vacante->titulo ?? '' }}</p>

    {{-- HOJA DE VIDA --}}
    <h5 class="titulo-seccion">📎 Hoja de Vida</h5>

    @if($postulacion->cv)
        <iframe 
            src="{{ asset('storage/'.$postulacion->cv) }}" 
            width="100%" 
            height="500px"
            style="border-radius:10px;">
        </iframe>

        <br><br>

        <a href="{{ asset('storage/'.$postulacion->cv) }}" 
        class="btn btn-dark mt-2" 
        download>
            ⬇ Descargar hoja de vida
        </a>
    @else
        <p class="text-muted">No adjuntó hoja de vida</p>
    @endif

    {{-- CAMBIO DE ESTADO --}}
    <h5 class="titulo-seccion">⚙ Gestión de Estado</h5>

    <form method="POST" action="{{ route('post.estado',$postulacion) }}">
        @csrf

        <div class="row">
            <div class="col-md-8">
                <select name="estado" class="form-control">
                    <option value="en_revision" {{ $postulacion->estado=='en_revision'?'selected':'' }}>En revisión</option>
                    <option value="en_proceso" {{ $postulacion->estado=='en_proceso'?'selected':'' }}>En proceso</option>
                    <option value="finalista" {{ $postulacion->estado=='finalista'?'selected':'' }}>Finalista</option>
                    <option value="aceptado" {{ $postulacion->estado=='aceptado'?'selected':'' }}>Aceptado</option>
                    <option value="rechazado" {{ $postulacion->estado=='rechazado'?'selected':'' }}>Rechazado</option>
                </select>
            </div>

            <div class="col-md-4">
                <button class="btn btn-success w-100">
                    ✔ Actualizar Estado
                </button>
            </div>
        </div>
    </form>

</div>
</div>

@endsection