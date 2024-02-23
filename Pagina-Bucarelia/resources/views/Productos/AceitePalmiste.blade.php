@extends('layouts.plantilla')



@section('titulo', 'ACEITE PALMISTE')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/nuestroequipo.jpeg') }}" class="d-block" alt="...">
    </div>
</div>

<div class="conten_ac_palmiste">
    <div class="conten_texto_ac_palmiste">
        <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Provident recusandae,
             nam rem, saepe quam quidem
             temporibus suscipit totam fugiat quas cumque, 
             ut rerum voluptate in sunt explicabo? Corporis, odit magnam.</p>
             <h1>Usos Del Aceite Palmiste</h1>
             <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Ea quo incidunt adipisci ut id placeat
                 odit molestiae aspernatur cum, magnam nisi? Odit, suscipit! Ducimus non repellendus, velit veniam
                  nihil voluptas. Lorem ipsum, dolor sit amet consectetur adipisicing elit. Incidunt quia exercitationem quaerat, esse expedita reprehenderit a provident,
                   corrupti eius facilis minima vel mollitia deserunt tempore consequatur sequi distinctio illo perspiciatis.</p>

    </div>

    <div class="conten_img_text_ac_palmiste">
        <img src="{{ asset('storage/img/aceitepalmiste.png') }}" class="d-block" alt="...">

    </div>

</div>

<div class="conten_img_usos">
    <img src="{{ asset('storage/img/nuestroequipo.jpeg') }}" class="d-block" alt="...">
    <img src="{{ asset('storage/img/nuestroequipo.jpeg') }}" class="d-block" alt="...">
    <img src="{{ asset('storage/img/nuestroequipo.jpeg') }}" class="d-block" alt="...">
    <img src="{{ asset('storage/img/nuestroequipo.jpeg') }}" class="d-block" alt="...">

</div>


@endsection