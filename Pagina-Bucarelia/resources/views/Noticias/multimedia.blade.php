@extends('layouts.plantilla')



@section('titulo','Multimedia')

@section('ContainerGlobal')
<div class="conten_img_portadas">
    <div class="conten_img_portadas">
        <div class="img_portada ">
            <img src="{{ asset('storage/img/portada_multimedia.png') }}" class="d-block" alt="...">
        </div>
    </div>
</div>
@include('components.barra-de-contacto')
<br>
<br>
<br>
<br>
<h1>Videos de facebook</h1>
    <div class="container1">
        <div class="card1">
  {{--  @if (is_array($video['video_url']) && count($video['video_url']) > 0)
            @foreach ($video['video_url'] as $vd)
                    <video autoplay muted>
                        <source src="{{$vd }}" type="video/mp4">
                    </video>
            @endforeach

     @else
            <p>no hay videos</p>
     @endif
--}}
<video autoplay muted>
    <source src="{{ asset('storage/img/portada.mp4') }}" type="video/mp4">
</video>
    </div>
    </div>


@endsection