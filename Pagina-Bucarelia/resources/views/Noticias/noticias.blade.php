@extends('layouts.plantilla')



@section('titulo','Nosotros')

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

<div class="container1">
    @foreach ($noticias as $noti )
        
    <div class="card">
        <div class="face face1">
            <div class="content">
                <img src="{{ asset('storage/'.$noti->foto_noticia) }}" alt="{{$noti->titulo}}">

                <h3>{{$noti->titulo}}</h3>
            </div>
        </div>
        <div class="face face2">
            <div class="content">
                <p>{{$noti->descripcion}}</p>
                <a href="{{route('detalle_noticia',$noti->id)}}">Ver mas</a>
                @if(Auth::user() && Auth::user()->is_admin)
                <a href="{{route('eliminar_noticia',$noti->id)}}">Eliminar</a>
                <a href="{{route('actualizar_noticia',$noti->id)}}">Actualizar</a>
                <a class="m-1" href="{{route('registrar_noticia')}}">Agregar noticia</a>
                @endif
            </div>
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