@extends('layouts.plantilla')

@section('meta_description', 'Palmas oleaginosas bucarelia una de las empresas mas grande de puerto wilches en el desarrollo sostenible con el medio ambiente')

@section('titulo', 'Bucarelia-formulario-de-actualizar-noticia')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/noticias.png') }}" class="d-block" alt="portada de actualizar-noticia">
    </div>
</div>
@include('components.barra-de-contacto')

<div class="row">
  <div class="formulario_pqrs">
    <form id="forms" action="{{route('actualizado_noticia',$noticia->id)}}" method="post" enctype="multipart/form-data">
      @csrf
      <h1> Actualizar noticia </h1>
      <fieldset>
        <legend><span class="number"></span>Datos de la noticia</legend>
        <br>
        
       <label for="titulo_noticia">Titulo de la noticia</label>
        <input type="text" id="titulo_noticia" name="titulo_noticia" maxlength="50" value="{{$noticia->titulo}}" placeholder="Ingrese el titulo de la noticia">
       
        @error('titulo_noticia')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
         <br>
         <br>
         
        <label for="descripcion">Descripción breve</label>
        <textarea id="descripcion" name="descripcion" rows="3" maxlength="300"> @if (!old('descripcion')) {{$noticia->descripcion}} @endif{{old('descripcion')}}</textarea>
       
        @error('descripcion')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
      </fieldset>
     
      <div class="mb-3">
        <label>Imagen actual:</label>
            @if($noticia->foto_noticia)
                <img style="width: 200px; height:200px; object-fit: scale-down;"  src="{{ asset('storage/' . $noticia->foto_noticia) }}" alt="{{$noticia->titulo}}" > 
            @else
                <p>No hay imagen actual</p>
            @endif
         <br>
         <br>
       
        <label>Seleccione una nueva imagen:</label>
        <input id="input" class="form-control" type="file" name="foto_noticia[]" multiple>

      </div>

      <label for="text_noticia">Texto de la noticia</label>
        <textarea id="text_noticia" name="text_noticia" rows="5" maxlength="2800"> @if (!old('text_noticia')) {{$noticia->texto_noticia}} @endif{{old('text_noticia')}}</textarea>
     
        @error('text_noticia')
        <span class="text-red-500">{{ $message }}</span>
        @enderror


  <br>
  <br>
  
  
  <button class="button rounded-4 py -2 px-4" type="submit">ACTUALIZAR NOTICIA</button>
      
</form>
    
@if (session()->has('alerta'))
         <script>
         alert('{{session('alerta')}}');
         </script>
@endif

  </div>
</div>


@endsection