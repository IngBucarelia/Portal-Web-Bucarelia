@extends('layouts.plantilla')

@section('meta_description', 'Nuestras circulares potencia en información a nuestros colaboradores')
@section('titulo','Bucarelia-formulario-circular')
@section('ContainerGlobal')


@include('components.barra-de-contacto')
<style>
    body{
    background-image: url('/storage/img/fondo_intra.jpg') !important;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
  }
</style>
<div class="row">
    
    <div class="formulario_pqrs" style="margin-top: 20px">
        <h1 style="text-align: center; 
        font-family: Arial Black; 
        font-weight: bold; 
        font-size: 60px; 
        color: #dbf8d0; 
        ">Agregar Circular</h1>
        <form id="forms" action="{{ route('circular.agregar') }}" method="post" enctype="multipart/form-data">
            @csrf
           
          

            <div class="mb-3">
                <label for="tema">Tema de la circular</label>
                <input id="tema" class="form-control" type="text" name="tema" value="{{ old('tema') }}">
                @error('tema')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="documento">Documento de la circular</label>
                <input id="documento" class="form-control" type="file" name="documento" value="{{ old('documento') }}">
                @error('documento')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <br>
            <br>

            <button class="button" type="submit">Guardar</button>
        </form>

        @if (session()->has('alerta_circular'))
            <script>
                alert('{{ session('alerta_circular') }}');
            </script>
        @endif
    </div>
</div>

@endsection
