@extends('layouts.plantilla')



@section('ContainerGlobal')



<div class="container" style="margin-top: 115px;">

     <h2 style="text-align: center; 

    font-family: Arial Black; 

    font-weight: bold; 

    font-size: 60px; 

    color: #dbf8d0; 

    ">Detalle de Reserva Sala - {{$reserva->sala->nombre}} </h2>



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

        background: rgba(247, 247, 247, 0.69);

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





<div class="container mt-5" style="margin-top:115px">



    <div class="card card-detalle-reserva" style="border-radius: 30px; padding: 35px; margin-bottom: -180px !important">

        <div class="card-header">

            📋 Detalle de la Reserva

        </div>



        <div class="card-body">



            {{-- DATOS GENERALES --}}

            <h5 class="seccion-titulo" style="margin-bottom: -100px !important">Información General</h5>



            <div class="row">

                <div class="col-md-6">

                    <p><strong>Sala:</strong> {{ $reserva->sala->nombre }}</p>

                    <p><strong>Ubicación:</strong> {{ $reserva->sala->ubicacion }}</p>

                    <p><strong>Capacidad:</strong> {{ $reserva->sala->capacidad }}</p>

                </div>



                <div class="col-md-6">

                    <p><strong>Fecha:</strong> {{ $reserva->fecha }}</p>

                    <p><strong>Hora Inicio:</strong>

                        {{ $reserva->hora_inicio }}

                    </p>

                    <p><strong>Hora Fin:</strong>

                        {{ $reserva->hora_fin }}

                    </p>

                    <p><strong>Estado:</strong>

                        <span class="badge 

                            {{ $reserva->estado === 'pendiente' ? 'bg-warning text-dark' : '' }}

                            {{ $reserva->estado === 'en_curso' ? 'bg-primary' : '' }}

                            {{ $reserva->estado === 'finalizada' ? 'bg-success' : '' }}

                        ">

                            {{ ucfirst($reserva->estado) }}

                        </span>

                    </p>

                </div>

            </div>



            <hr>



            {{-- USUARIO --}}

            <h5 class="seccion-titulo">Solicitante</h5>

            <p><strong>Usuario:</strong> {{ $reserva->user->name }}</p>



            <hr>



            {{-- RECURSOS --}}

            <h5 class="seccion-titulo">Recursos Solicitados</h5>



            @if($reserva->recursos->isNotEmpty())

                <ul>

                    @foreach($reserva->recursos as $recurso)

                        <li>🧰 {{ $recurso->nombre }}</li>

                    @endforeach

                </ul>

            @else

                <p class="text-muted">No se solicitaron recursos</p>

            @endif



            <hr>



            {{-- MOTIVO --}}

            <h5 class="seccion-titulo">Motivo de la Reserva</h5>

            <p>{{ $reserva->motivo ?? '—' }}</p>



            <hr>



            {{-- ATENCIÓN --}}

            <h5 class="seccion-titulo">Atención de la Reserva</h5>



            @if($reserva->atendida)

                <p><strong>Atendida por:</strong>

                    {{ $reserva->atendidoPor->name ?? '—' }}

                </p>



                <p><strong>Observaciones:</strong></p>

                <div class="observaciones-box">

                    {{ $reserva->observaciones_atencion ?? 'Sin observaciones' }}

                </div>

            @else

                <p class="text-muted">

                    Esta reserva aún no ha sido atendida.

                </p>

            @endif



        </div>



        <div class="card-footer text-end">

            <a href="{{ url()->previous() }}" class="btn btn-secondary">Volver</a>

        </div>

    </div>



</div>

</div>



{{-- ESTILOS --}}

<style>

.card-detalle-reserva{

    border-radius: 15px;

    box-shadow: 0 10px 25px rgba(0,0,0,.1);

    border: none;

}



.card-detalle-reserva .card-header{

    background: linear-gradient(135deg,#1b5e20,#2e7d32);

    color: #fff;

    font-size: 18px;

    font-weight: 700;

}



.seccion-titulo{

    color: #1b5e20;

    font-weight: 700;

    margin-bottom: 15px;

}



.observaciones-box{

    background: #e8f5e9;

    padding: 15px;

    border-radius: 8px;

    border-left: 5px solid #2e7d32;

}

</style>



@endsection