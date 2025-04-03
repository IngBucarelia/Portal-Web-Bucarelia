@extends('layouts.plantilla')


@section('meta_description', 'Documentos para las politicas de la empresa numero uno en palmas de aceite bucarelia')
@section('titulo', 'Bucarelia-formulario-de-agregar-documentos')

@section('ContainerGlobal') 


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_colaboradores.jpg') }}" class="d-block" alt="portada de agregar documentos">
    </div>
</div>
@include('components.barra-de-contacto')

<div class="row">
  <div class="formulario_pqrs">
    <form id="forms" action="{{route('agregarDocumento')}}" method="post" enctype="multipart/form-data">
      @csrf
      <h1> Agregar documento </h1>
      <fieldset>
        <legend><span class="number"></span>@if ($tipo == 'politicas') Insertar documento @else Documento 1 @endif </legend>
      </fieldset>
      @if ($tipo !== 'politicas')
      <label >Nombre carpeta</label>
      <input type="text" name="carpeta1" value="{{ old('carpeta1') }}" placeholder="ingrese el nombre de la carpeta">
     @else
     <input type="hidden" name="carpeta" value="Políticas">
      @endif
      <label >Titulo</label>
        <input type="text" name="titulo1" value="{{ old('titulo1') }}" placeholder="ingrese un titulo para el documento">

        @error('titulo1')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>

      <div class="mb-3">
        <label>Seleccione un documento</label>
        <input class="form-control" type="file" name="doc1" value="{{old('doc1')}}">
      </div>
      @if ($tipo == 'politicas')
            <div class="mb-3">
            <label>ingresa pantallazo del documento</label>
            <input class="form-control" id="input" type="file" name="pantallazo" value="{{old('pantallazo')}}" required>
            </div>

           <select class="form-select" aria-label="Default select example" name="area_trabajo1" value="{{old('area_trabajo1')}}">
            <option value="0" selected disabled>¿Para qué vista?</option>
            <option value="Politicas">Políticas</option>
            <option value="Documentos Públicos">Documentos al Público</option>
        </select>
       @else
       <div class="block mt-4">

        <select class="form-select" aria-label="Default select example" name="area_trabajo1" value="{{old('area_trabajo1')}}">
            <option value="0" selected disabled>Selecciona un área</option>
            <option value="Agronómico ing">Agronómico ing</option>
            <option value="Agronómico general">Agronómico general</option>
            <option value="Contabilidad">Contabilidad</option>
            <option value="Nomina y contratación">Nomina y contratación</option>
            <option value="Servicios generales">Servicios generales</option>
            <option value="Selección y formación">Selección y formación</option>
            <option value="Bienestar social">Bienestar social</option>
            <option value="Comunicaciones">Comunicaciones</option>
            <option value="SST">SST</option>
            <option value="Sistemas">Sistemas</option>
            <option value="Gestión Humana">Gestión Humana</option>
            <option value="Compra de Frutos">Compra de Frutos</option>
            <option value="Compra General">Compra General</option>
            <option value="Almacén">Almacén</option>
            <option value="Planta ing">Planta ing</option>
            <option value="Asistentes Planta">Asistentes Planta</option>
            <option value="todas">Todas las áreas</option>
        </select>

        @error('area_trabajo1')
        <span class="text-red-500">{{ $message }}</span>
        @enderror

    </div>

    <fieldset>
      <legend><span class="number"></span>Documento 2</legend>
    </fieldset>
    <label >Nombre carpeta</label>
    <input type="text" name="carpeta2" value="{{ old('carpeta2') }}" placeholder="ingrese el nombre de la carpeta">

       <label >Titulo</label>
        <input type="text" name="titulo2" value="{{ old('titulo2') }}" placeholder="ingrese un titulo para el documento">

        @error('titulo2')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>
            <div class="mb-3">
                <label>Seleccione un documento</label>
                <input class="form-control" type="file" name="doc2" value="{{old('doc2')}}">
            </div>

            <div class="block mt-4">

              <select class="form-select" aria-label="Default select example" name="area_trabajo2" value="{{old('area_trabajo2')}}">
                <option value="0" selected disabled>Selecciona un área</option>
                <option value="Agronómico ing">Agronómico ing</option>
                <option value="Agronómico general">Agronómico general</option>
                <option value="Contabilidad">Contabilidad</option>
                <option value="Nomina y contratación">Nomina y contratación</option>
                <option value="Servicios generales">Servicios generales</option>
                <option value="Selección y formación">Selección y formación</option>
                <option value="Bienestar social">Bienestar social</option>
                <option value="Comunicaciones">Comunicaciones</option>
                <option value="SST">SST</option>
                <option value="Sistemas">Sistemas</option>
                <option value="Gestión Humana">Gestión Humana</option>
                <option value="Compra de Frutos">Compra de Frutos</option>
                <option value="Compra General">Compra General</option>
                <option value="Almacén">Almacén</option>
                <option value="Planta ing">Planta ing</option>
                <option value="Asistentes Planta">Asistentes Planta</option>>
                <option value="todas">Todas las áreas</option>
              </select>

              @error('area_trabajo2')
              <span class="text-red-500">{{ $message }}</span>
              @enderror
          </div>
          <br>
          <br>

          <fieldset>
            <legend><span class="number"></span>Documento 3</legend>
          </fieldset>
          <label >Nombre carpeta</label>
          <input type="text" name="carpeta3" value="{{ old('carpeta3') }}" placeholder="ingrese el nombre de la carpeta">

            <label >Titulo</label>
        <input type="text" name="titulo3" value="{{ old('titulo3') }}" placeholder="ingrese un titulo para el documento">

        @error('titulo3')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>
            <div class="mb-3">
                <label>Seleccione un documento</label>
                <input class="form-control" type="file" name="doc3">
            </div>

            <div class="block mt-4">

              <select class="form-select" aria-label="Default select example" name="area_trabajo3" value="{{old('area_trabajo3')}}">
                <option value="0" selected disabled>Selecciona un área</option>
                <option value="Agronómico ing">Agronómico ing</option>
                <option value="Agronómico general">Agronómico general</option>
                <option value="Contabilidad">Contabilidad</option>
                <option value="Nomina y contratación">Nomina y contratación</option>
                <option value="Servicios generales">Servicios generales</option>
                <option value="Selección y formación">Selección y formación</option>
                <option value="Bienestar social">Bienestar social</option>
                <option value="Comunicaciones">Comunicaciones</option>
                <option value="SST">SST</option>
                <option value="Sistemas">Sistemas</option>
                <option value="Gestión Humana">Gestión Humana</option>
                <option value="Compra de Frutos">Compra de Frutos</option>
                <option value="Compra General">Compra General</option>
                <option value="Almacén">Almacén</option>
                <option value="Planta ing">Planta ing</option>
                <option value="Asistentes Planta">Asistentes Planta</option>
                <option value="todas">Todas las áreas</option>
              </select>

              @error('area_trabajo3')
              <span class="text-red-500">{{ $message }}</span>
              @enderror

          </div>
          <br>
          <br>

          <fieldset>
            <legend><span class="number"></span>Documento 4</legend>
          </fieldset>
          <label >Nombre carpeta</label>
          <input type="text" name="carpeta4" value="{{ old('carpeta4') }}" placeholder="ingrese el nombre de la carpeta">

            <label >Titulo</label>
        <input type="text" name="titulo4" value="{{ old('titulo4') }}" placeholder="ingrese un titulo para el documento">

        @error('titulo4')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>
            <div class="mb-3">
                <label>Seleccione un documento</label>
                <input class="form-control" type="file" name="doc4">
            </div>

            <div class="block mt-4">

              <select class="form-select" aria-label="Default select example" name="area_trabajo4" value="{{old('area_trabajo4')}}">
                <option value="0" selected disabled>Selecciona un área</option>
            <option value="Agronómico ing">Agronómico ing</option>
            <option value="Agronómico general">Agronómico general</option>
            <option value="Contabilidad">Contabilidad</option>
            <option value="Nomina y contratación">Nomina y contratación</option>
            <option value="Servicios generales">Servicios generales</option>
            <option value="Selección y formación">Selección y formación</option>
            <option value="Bienestar social">Bienestar social</option>
            <option value="Comunicaciones">Comunicaciones</option>
            <option value="SST">SST</option>
            <option value="Sistemas">Sistemas</option>
            <option value="Gestión Humana">Gestión Humana</option>
            <option value="Compra de Frutos">Compra de Frutos</option>
            <option value="Compra General">Compra General</option>
            <option value="Almacén">Almacén</option>
            <option value="Planta ing">Planta ing</option>
            <option value="Asistentes Planta">Asistentes Planta</option>
            <option value="todas">Todas las áreas</option>
              </select>

              @error('area_trabajo4')
              <span class="text-red-500">{{ $message }}</span>
              @enderror

          </div>
          <br>
          <br>

          <fieldset>
            <legend><span class="number"></span>Documento 5</legend>
          </fieldset>
          <label >Nombre carpeta</label>
          <input type="text" name="carpeta5" value="{{ old('carpeta5') }}" placeholder="ingrese el nombre de la carpeta">

        <label >Titulo</label>
        <input type="text" name="titulo5" value="{{ old('titulo5') }}" placeholder="ingrese un titulo para el documento">

        @error('titulo5')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>
            <div class="mb-3">
                <label>Seleccione un documento</label>
                <input class="form-control" type="file" name="doc5">
            </div>



      <div class="block mt-4">

        <select class="form-select" aria-label="Default select example" name="area_trabajo5" value="{{old('area_trabajo5')}}">

            <option value="0" selected disabled>Selecciona un área</option>
            <option value="Agronómico ing">Agronómico ing</option>
            <option value="Agronómico general">Agronómico general</option>
            <option value="Contabilidad">Contabilidad</option>
            <option value="Nomina y contratación">Nomina y contratación</option>
            <option value="Servicios generales">Servicios generales</option>
            <option value="Selección y formación">Selección y formación</option>
            <option value="Bienestar social">Bienestar social</option>
            <option value="Comunicaciones">Comunicaciones</option>
            <option value="SST">SST</option>
            <option value="Sistemas">Sistemas</option>
            <option value="Gestión Humana">Gestión Humana</option>
            <option value="Compra de Frutos">Compra de Frutos</option>
            <option value="Compra General">Compra General</option>
            <option value="Almacén">Almacén</option>
            <option value="Planta ing">Planta ing</option>
            <option value="Asistentes Planta">Asistentes Planta</option>
            <option value="todas">Todas las áreas</option>

          </select>

          @error('area_trabajo5')
          <span class="text-red-500">{{ $message }}</span>
          @enderror

        </div>
        @endif


  <br>
  <br>

  <button class="button" type="submit">Guardar</button>


</form>


@if (session()->has('alerta_doc'))

<script>
  alert('{{session('alerta_doc')}}');
  </script>
 @endif


  </div>
</div>


@endsection
