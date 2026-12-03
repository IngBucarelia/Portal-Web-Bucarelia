@extends('layouts.plantilla')

@section('ContainerGlobal')

<style>
    body {
        background-image: url('{{ asset('storage/img/fondo_intra.jpg') }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    .form-container {
        max-width: 1200px;
        margin: 40px auto;
        background: rgba(255, 255, 255, 0.98);
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }

    .titulo-seccion {
        margin-top: 25px;
        font-weight: bold;
        color: #1b5e20;
        border-bottom: 2px solid #c8e6c9;
        padding-bottom: 5px;
        margin-bottom: 15px;
        text-transform: uppercase;
        font-size: 1.1rem;
    }

    .info-box {
        background: #f1f8e9;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 10px;
        border: 1px solid #dcedc8;
    }

    .label-custom {
        font-weight: bold;
        color: #33691e;
        display: block;
        font-size: 0.85rem;
    }

    .value-custom {
        font-size: 1rem;
        color: #000;
    }

    .cv-container {
        border: 2px solid #1b5e20;
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
    }
</style>

<div class="container" style="margin-top:115px; margin-bottom: 50px;">
    <div class="form-container">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>📄 Detalle de Postulación: <span style="font-size: 45px" class="text-success">{{ $postulacion->nombre }}</span></h2>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Volver a la lista
            </a>
        </div>

        <div class="row">
            {{-- IZQUIERDA: TODA LA INFORMACIÓN --}}
            <div class="col-md-5">
                
                <h5 class="titulo-seccion">👤 Información Personal</h5>
                <div class="info-box">
                    <div class="row">
                        <div class="col-6 mb-2">
                            <span class="label-custom">Documento:</span>
                            <span class="value-custom">{{ $postulacion->documento }}</span>
                        </div>
                        <div class="col-6 mb-2">
                            <span class="label-custom">Nacionalidad:</span>
                            <span class="value-custom">{{ $postulacion->nacionalidad }}</span>
                        </div>
                        <div class="col-6 mb-2">
                            <span class="label-custom">Fecha Nacimiento:</span>
                            <span class="value-custom">{{ $postulacion->fecha_nacimiento }}</span>
                        </div>
                        <div class="col-6 mb-2">
                            <span class="label-custom">Edad:</span>
                            <span class="value-custom">{{ $postulacion->edad }} años</span>
                        </div>
                        <div class="col-12 mb-2">
                            <span class="label-custom">Lugar de Residencia:</span>
                            <span class="value-custom">{{ $postulacion->residencia }}</span>
                        </div>
                    </div>
                </div>

                <h5 class="titulo-seccion">📞 Contacto</h5>
                <div class="info-box">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <span class="label-custom">Email:</span>
                            <span class="value-custom">{{ $postulacion->email }}</span>
                        </div>
                        <div class="col-6 mb-2">
                            <span class="label-custom">WhatsApp:</span>
                            <span class="value-custom">{{ $postulacion->whatsapp }}</span>
                        </div>
                        <div class="col-6 mb-2">
                            <span class="label-custom">Celular Principal:</span>
                            <span class="value-custom">{{ $postulacion->celular_principal }}</span>
                        </div>
                        <div class="col-12">
                            <span class="label-custom">Celular Adicional:</span>
                            <span class="value-custom">{{ $postulacion->celular_secundario ?: 'No registra' }}</span>
                        </div>
                    </div>
                </div>

                <h5 class="titulo-seccion">🎓 Formación y Empresa</h5>
                <div class="info-box">
                    <p><b>Nivel de estudio:</b> {{ $postulacion->nivel_estudio }}</p>
                    <p><b>Familiares en Bucarelia:</b> {{ strtoupper($postulacion->familiares_empresa) }}</p>
                </div>

                <h5 class="titulo-seccion">💼 Experiencia Laboral</h5>
                <div class="info-box bg-white border">
                    <p style="white-space: pre-line;">{{ $postulacion->experiencia_laboral ?: 'No detalló experiencia en el cuadro de texto.' }}</p>
                </div>

                <h5 class="titulo-seccion">📞 Referencia Personal</h5>
                <div class="info-box">
                    <p><b>Nombre:</b> {{ $postulacion->referencia_nombre }}</p>
                    <p><b>Teléfono:</b> {{ $postulacion->referencia_telefono }}</p>
                    <p><b>Parentesco:</b> {{ $postulacion->referencia_parentesco }}</p>
                </div>

                <h5 class="titulo-seccion">📌 Requisitos y Datos</h5>
                <div class="info-box">
                    <p><b>Cumple requisitos:</b> <span class="badge {{ $postulacion->acepta_requisitos == 'si' ? 'bg-success' : 'bg-danger' }}">{{ strtoupper($postulacion->acepta_requisitos) }}</span></p>
                    <p><b>Acepta tratamiento de datos:</b> {{ $postulacion->acepta_datos ? 'SÍ' : 'NO' }}</p>
                </div>
            </div>

            {{-- DERECHA: PDF Y GESTIÓN --}}
            <div class="col-md-7">
                <h5 class="titulo-seccion">📋 Vacante Aplicada: {{ $postulacion->vacante->titulo ?? 'N/A' }}</h5>
                
                <div class="card mb-4 shadow-sm">
                    <div class="card-body bg-light">
                        <label class="fw-bold mb-2">Gestión de Estado Actual:</label>
                        <form method="POST" action="{{ route('post.estado', $postulacion->id) }}">
                            @csrf
                            <div class="input-group">
                                <select name="estado" class="form-control">
                                    <option value="pendiente" {{ $postulacion->estado=='pendiente'?'selected':'' }}>Pendiente</option>
                                    <option value="en_revision" {{ $postulacion->estado=='en_revision'?'selected':'' }}>En revisión</option>
                                    <option value="en_proceso" {{ $postulacion->estado=='en_proceso'?'selected':'' }}>En proceso</option>
                                    <option value="finalista" {{ $postulacion->estado=='finalista'?'selected':'' }}>Finalista</option>
                                    <option value="aceptado" {{ $postulacion->estado=='aceptado'?'selected':'' }}>Aceptado</option>
                                    <option value="rechazado" {{ $postulacion->estado=='rechazado'?'selected':'' }}>Descartado</option>
                                    <option value="Vacante Cubierta" {{ $postulacion->estado=='Vacante Cubierta'?'selected':'' }}>Vacante Cubierta</option>
                                </select>
                                <button class="btn btn-success" type="submit">Actualizar</button>
                            </div>
                        </form>
                    </div>
                </div>

                <h5 class="titulo-seccion">📎 Hoja de Vida (PDF)</h5>
                <div class="cv-container">
                    @if($postulacion->cv)
                        <iframe 
    src="{{ asset('storage/cv/'.$postulacion->cv) }}" 
    width="100%" 
    height="800px"
    style="border:none;">
</iframe>
                        <div class="p-2 text-center bg-dark">
                            <a href="{{ asset('storage/cv/'.$postulacion->cv) }}" class="btn btn-sm btn-light" download>
                                <i class="bi bi-download"></i> Descargar Archivo Original
                            </a>
                        </div>
                    @else
                        <div class="text-center p-5">
                            <i class="bi bi-file-earmark-x text-muted" style="font-size: 3rem;"></i>
                            <p>No se cargó ninguna hoja de vida.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>

@endsection