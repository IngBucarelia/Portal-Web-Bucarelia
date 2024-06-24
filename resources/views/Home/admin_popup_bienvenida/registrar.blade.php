@extends('layouts.plantilla')



@section('titulo', 'Bucarelia-FORMULARIO')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_colaboradores.png') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')

<div class="row">
<div class="formulario_pqrs">
     <form id="forms" action="{{route('eliminar_tarjeta')}}" method="get">
        @csrf
        <fieldset>
            <legend><span class="number"></span>Antes de agregar una tarjeta debes eliminar la que se encuentra</legend>
        </fieldset>
        <button class="btn btn-danger " type="submit" >Eliminar</button>
      </form>

    <form id="forms" action="{{route('agregarBienvenida')}}" method="post" enctype="multipart/form-data">
      @csrf
      <h1> Agregar Bienvenida </h1>
      <fieldset>
        <legend><span class="number"></span>Tarjeta de bienvenida</legend>
      </fieldset>
      
      
            <div class="mb-3">
                <label>Tarjeta de información </label>
                <input id="input" class="form-control" type="file" name="tarjeta" value="{{ old('tarjeta') }}">
                @error('tarjeta')
                 <span class="text-red-500">{{ $message }}</span>
                @enderror 
            </div>


  <br>
  <br>
  
  <button class="button" type="submit">Guardar</button>
  
  
</form>


@if (session()->has('alerta'))

<script>
  alert('{{session('alerta')}}');
  </script>
 @endif


  </div>
</div>


@endsection