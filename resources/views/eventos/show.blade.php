@extends('layouts.plantilla')
@section('ContainerGlobal')
@php use Illuminate\Support\Facades\Storage; @endphp

<div class="container" style="margin-top: 115px;">
     <h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #143c05; 
    ">Listado Eventos Bucarelia</h2><br><br><h2>{{ $evento->titulo }}</h2>
<p>{{ $evento->descripcion }}</p>

@foreach(['imagen_1','imagen_2','imagen_3'] as $img)
    @if($evento->$img)
        <img src="{{ asset('storage/'.$evento->$img) }}"
             width="200"
             style="margin:10px"
             class="rounded shadow">
    @endif
@endforeach



<br><br>
<button type="button" onclick="history.back()" class="btn btn-secondary">
            Volver
        </button>
</div>
<style>
     body {
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

    .container{
        background-color: rgba(245, 245, 245, 0.804);
        border-radius: 35px;
        padding: 15px;
        align-content: center
    }
</style>
@endsection
