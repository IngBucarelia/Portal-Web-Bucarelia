@extends('layouts.plantilla')



@section('titulo','Bucarelia-Nosotros')

@section('ContainerGlobal')
@inject('user', 'App\Models\User')

<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/noticias.png') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')

<div class="conten_noticias">

    <h1>Noticias Bucarelia</h1>
    @if(Auth::user() && Auth::user()->is_admin)
    <center>
       
     <a class="btn btn-primary" href="{{route('registrar_noticia')}}">
        Agregar nueva noticia
    </a>
           
    </center>
    @endif
    <div class="container1">
    @foreach ($noticias as $noti )
    <div class="tarjeta">
        <div class="titulo"><h2>{{$noti->titulo}}</h2></div>
        <div class="cuerpo">
            <img src="{{ asset('storage/'.$noti->foto_noticia) }}" alt="{{$noti->titulo}}">
        </div>
           <div class="parrafo">

               <p>{{$noti->descripcion}}</p>
           </div>
            
        <div class="pie">
            <a class="btn btn-success" href="{{route('detalle_noticia',$noti->id)}}">Ver mas</a>
            @if(Auth::user() && Auth::user()->is_admin)
            <a class="btn btn-danger" href="{{route('eliminar_noticia',$noti->id)}}">Eliminar</a>
            <a class="btn btn-primary" href="{{route('actualizar_noticia',$noti->id)}}">Actualizar</a>
            @endif
        </div>
        </div>


        
   
   
    @endforeach
    @if(($noticias->isEmpty()) &&(Auth::user() && Auth::user()->is_admin))
    <div class="face face2">
        <div class="content">
            <a class="m-1" href="{{route('registrar_noticia')}}">Agregar noticia</a>
        </div>
    </div>
    @endif

</div>

@if (session()->has('alerta'))
<script>
    alert('{{ session('alerta') }}');
</script>
@endif


</div>

@endsection