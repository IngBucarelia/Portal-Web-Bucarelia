@extends('layouts.plantilla')


@section('meta_description', 'Pensamos en ti por ello, ya puedes visualizar nuestras noticias mas relebantes relacionadas con bucarelia')
@section('titulo', 'Bucarelia-formulario-de-agregar-noticia')

@section('ContainerGlobal')
@include('components.barra-de-contacto')

<div class="row">
  <div class="formulario_pqrs" style="margin-top: 120px !important">
    <form id="forms" action="{{route('crear_noticia')}}" method="post" enctype="multipart/form-data">
      @csrf
      <h1 style="text-align: center; 
      font-family: Arial Black; 
      font-weight: bold; 
      font-size: 40px; 
      color: #195304; 
      text-shadow: -1px 0 #000, 0 1px #000, 1px 0 #000, 0 -1px #000;"> Crear noticia </h1>
      <fieldset>
        <legend><span class="number"></span>Datos de la noticia</legend>
        <br>
        
       <label for="titulo_noticia">Titulo de la noticia</label>
        <input type="text" id="titulo_noticia" name="titulo_noticia" maxlength="50" value="{{old('titulo_noticia')}}" placeholder="Ingrese el titulo de la noticia">
       
        @error('titulo_noticia')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
         <br>
         <br>
         
        <label for="descripcion">Descripción breve</label>
        <textarea id="descripcion" name="descripcion" placeholder="Resume brevemente la noticia" rows="3" maxlength="150"> </textarea>
       
        @error('descripcion')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
      </fieldset>
     
      <div class="mb-3">
        <label >Seleccione una imagen</label>
        <input class="form-control" type="file" name="foto_noticia[]" multiple >
        
      </div>

      <label for="text_noticia">Texto de la noticia</label>
        <textarea id="text_noticia" name="text_noticia" rows="3" maxlength="2800"> @if (!old('text_noticia'))Escribe la noticia de la noticia @endif{{old('text_noticia')}}</textarea>

        @error('text_noticia')
        <span class="text-red-500">{{ $message }}</span>
        @enderror


  <br>
  <br>
  
  
  <button class="button" type="submit">CREAR NOTICIA</button>
      
</form>

   
@if (session()->has('alerta'))

         <script>
         alert('{{session('alerta')}}');
         </script>
 @endif


  </div>
</div>


@endsection