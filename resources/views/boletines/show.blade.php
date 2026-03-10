@extends('layouts.plantilla')

@section('ContainerGlobal')

<div class="boletin-show-bg">

    <div class="container"
        style="
        margin-top:115px;
        background-color:rgba(255,255,255,0.85);
        padding:30px;
        border-radius:30px;
        ">

        <h2 class="text-center mb-3">{{ $boletin->titulo }}</h2>

        <p class="text-center">
            <strong>Periodo:</strong>
            {{ str_pad($boletin->mes, 2, '0', STR_PAD_LEFT) }}/{{ $boletin->anio }}
        </p>

        @if($boletin->descripcion)
            <p class="mt-3">{{ $boletin->descripcion }}</p>
        @endif

        <hr>

        {{-- VISOR PDF --}}
        <div style="height:700px;">
            <iframe
                src="{{ asset('storage/'.$boletin->archivo_pdf) }}"
                width="100%"
                height="700"
                style="border:1px solid #ccc; border-radius:15px;">
            </iframe>
        </div>

        <div class="mt-4 text-center">
            

            <a href="{{ route('boletines.index') }}"
               class="btn btn-secondary ms-2">
                Volver
            </a>
        </div>

    </div>

</div>

<style>
.boletin-show-bg {
    min-height: 100vh;
    background-image: url('{{ asset("storage/img/fondo_intra.jpg") }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    padding-bottom: 60px;
}
</style>

@endsection