@extends('layouts.plantilla')



@section('titulo', 'FORMULARIO DE CONTACTO')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/p5.png') }}" class="d-block" alt="...">
    </div>
</div>

<div class="row">
  <div class="formulario_contactanos">
    <form id="forms" action="index.html" method="post">
      <h1> Contáctanos </h1>
      
      <fieldset>
        
        <legend><span class="number"></span>Ingresa tus datos</legend>
      
        <label for="name">Nombre:</label>
        <input type="text" id="name" name="user_name" placeholder="ingresa tu nombre">
      
        <label for="name">Correo:</label>
        <input type="text" id="name" name="user_name" placeholder="ingresa un correo">

        <label for="name">Celular (Whatsapp):</label>
        <input type="text" id="name" name="user_name" placeholder="ingresa un correo">

        
  
       
      </fieldset>
      
     
      <button type="submit">ENVIAR DATOS</button>
      
     </form>
      </div>
    </div>

@endsection


