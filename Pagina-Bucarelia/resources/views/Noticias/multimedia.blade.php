@extends('layouts.plantilla')



@section('titulo','Multimedia')

@section('ContainerGlobal')

    <h1>videos de facebook</h1>
    <br>
    <br>
    <br>
    <br>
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