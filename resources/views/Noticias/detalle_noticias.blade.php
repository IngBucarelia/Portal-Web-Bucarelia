@extends('layouts.plantilla')


@section('titulo','Bucarelia-DETALLE NOTICIA')

@section('ContainerGlobal')

<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/noticias.png') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')

<div class="row">
  <h1 id="h1_detalle_noticia" >{{$noticia->titulo}}</h1>
  <div class="detalle_noticia">
    <div class="img_detalle_noticia">
      <img src="{{ asset('storage/'.$noticia->foto_noticia) }}" class="d-block" alt="...">
    </div>
     <p>
       {{$noticia->texto_noticia}}
     </p>
  </div>
</div>

 



@endsection