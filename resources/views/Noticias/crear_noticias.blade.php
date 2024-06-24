@extends('layouts.plantilla')



@section('titulo', 'Bucarelia-FORMULARIO')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/noticias.png') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')

<div class="row">
  <div class="formulario_pqrs">
    <form id="forms" action="{{route('crear_noticia')}}" method="post" enctype="multipart/form-data">
      @csrf
      <h1> Crear noticia </h1>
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
        <textarea id="descripcion" name="descripcion" rows="3" maxlength="150"> @if (!old('descripcion'))Resume brevemente la noticia @endif{{old('descripcion')}}</textarea>
       
        @error('descripcion')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
      </fieldset>
     
      <div class="mb-3">
        <label>Seleccione una imagen</label>
        <input class="form-control" type="file" name="foto_noticia">
        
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