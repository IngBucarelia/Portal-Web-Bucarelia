@extends('layouts.plantilla')



@section('titulo', 'FORMULARIO DE CONTACTO')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/p5.png') }}" class="d-block" alt="...">
    </div>
</div>

<div class="row">
  <div class="col-md-12">
    <form action="index.html" method="post">
      <h1> Contáctanos </h1>
      
      <fieldset>
        
        <legend><span class="number"></span>Ingresa tus datos</legend>
      
        <label for="name">Nombre:</label>
        <input type="text" id="name" name="user_name" placeholder="ingresa tu nombre">
      
        <label for="name">Correo:</label>
        <input type="text" id="name" name="user_name" placeholder="ingresa un correo">

        <label for="name">Descripcion:</label>
        <textarea id="exampleFormControlTextarea1" rows="3" placeholder="describe tu solicitud,queja o reclamo"></textarea>
      
       
        <label>Tipo de PQR</label>
        <input type="checkbox" id="development" value="interest_development" name="user_interest"><label class="light" for="development">Queja</label><br>
        <input type="checkbox" id="design" value="interest_design" name="user_interest"><label class="light" for="design">Reclamo</label><br>
        <input type="checkbox" id="business" value="interest_business" name="user_interest"><label class="light" for="business">Solicitud</label>
        
      </fieldset>
      
     
      <button type="submit">ENVIAR PQR</button>
      
     </form>
      </div>
    </div>

@endsection


