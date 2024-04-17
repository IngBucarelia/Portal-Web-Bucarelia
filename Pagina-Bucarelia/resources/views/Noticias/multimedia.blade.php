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
<center>

    <div class="tagembed-widget" style="width:100%;height:100%" data-widget-id="146375" view-url="https://widget.tagembed.com/146375"></div><script src="//widget.tagembed.com/embed.min.js" type="text/javascript"></script>
</center>

@endsection
