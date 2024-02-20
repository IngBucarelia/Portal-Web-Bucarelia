@extends('layouts.plantilla')



@section('titulo','Nosotros')

@section('ContainerGlobal')

<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/noticias.png') }}" class="d-block" alt="...">
    </div>
</div>

<div class="conten_noticias">

    <h1>Noticias Bucarelia</h1>

<div class="container1">
    <div class="card">
        <div class="face face1">
            <div class="content">
                <img src="{{asset('storage/img/palmiste.jpg')}}" alt="Palmiste">
                <h3>noticia1</h3>
            </div>
        </div>
        <div class="face face2">
            <div class="content">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quas cum cumque minus iste veritatis provident at.</p>
                    <a href="#">Ver mas</a>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="face face1">
            <div class="content">
                <img src="{{asset('storage/img/palmiste.jpg')}}" alt="Palmiste">
                <h3>noticia2</h3>
            </div>
        </div>
        <div class="face face2">
            <div class="content">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quas cum cumque minus iste veritatis provident at.</p>
                    <a href="#">Ver mas</a>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="face face1">
            <div class="content">
                <img src="{{asset('storage/img/palmiste.jpg')}}" alt="Palmiste">
                <h3>noticia3</h3>
            </div>
        </div>
        <div class="face face2">
            <div class="content">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quas cum cumque minus iste veritatis provident at.</p>
                    <a href="#">Ver mas</a>
            </div>
        </div>
    </div>
</div>
</div>


@endsection