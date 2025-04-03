@extends('layouts.plantilla')

@section('meta_description', 'La compa�0�9ia de palmas de aceite bucarelia les da la bienvenida')

@section('titulo', 'Bucarelia-formulario-de-agregar-bienvenida')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_colaboradores.jpg') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')

<div class="row">
<div class="formulario_pqrs ">
    
  <form id="forms" action="{{ route('agregarBienvenida') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <h1>Agregar Bienvenida</h1>
    <div class="mb-3">
        <label>Tarjeta de información</label>
        <input id="input" class="form-control" type="file" name="tarjeta" required>
        @error('tarjeta')
            <span class="text-danger">{{ $message }}</span>
        @enderror 
    </div>

    <div class="mb-3">
        <label for="tarjeta_url" class="form-label">URL asociada a la imagen</label>
        <input class="form-control" type="url" name="tarjeta_url" required>
        @error('tarjeta_url')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button class="button rounded-4 py-2 px-4" type="submit">Guardar</button>
</form>



  <br>
  <br>
  
  
  
  
</form>


@if (session()->has('alerta'))

<script>
  alert('{{session('alerta')}}');
  </script>
 @endif


  </div>
</div>


@endsection