@extends('layouts.plantilla')



@section('titulo', 'FORMULARIO')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/p5.png') }}" class="d-block" alt="...">
    </div>
</div>

<div class="row">

  <div class=formulario_pqrs">
    <form id="forms" action="index.html" method="post">
      <h1> Formulario De PQRS </h1>
      <fieldset>

        <legend><span class="number"></span>Tipo de PQRS</legend>
        <br>

        
        <input type="checkbox" id="development" value="interest_development" name="user_interest"><label class="light" for="development">Petición</label>
        <input type="checkbox" id="design" value="interest_design" name="user_interest"><label class="light" for="design">Quejas o Reclamo</label>
        <input type="checkbox" id="business" value="interest_business" name="user_interest"><label class="light" for="business">Reconocimiento</label>
        <input type="checkbox" id="business" value="interest_business" name="user_interest"><label class="light" for="business">Sugerencia</label> <br>
        <br>
        
        <legend><span class="number"></span>Marque la casilla si su PQRS es anonima</legend>
        
        <br>
        <input type="checkbox" id="anonimo" value="anonimo" name="anonimo"><label class="light" for="anonimo">PQRS anonima.</label>
        <br>
        <br>
        <legend><span class="number"></span>Marque la casilla si usted es:</legend>
        <input type="checkbox" id="anonimo" value="anonimo" name="anonimo"><label class="light" for="anonimo">Empleado.</label>
        <input type="checkbox" id="anonimo" value="anonimo" name="anonimo"><label class="light" for="anonimo">Contratista.</label>
        <input type="checkbox" id="anonimo" value="anonimo" name="anonimo"><label class="light" for="anonimo">Visitante.</label>
        <input type="checkbox" id="anonimo" value="anonimo" name="anonimo"><label class="light" for="anonimo">Comunidad.</label>
        <input type="checkbox" id="anonimo" value="anonimo" name="anonimo"><label class="light" for="anonimo">Proveedor.</label>
        <input type="checkbox" id="anonimo" value="anonimo" name="anonimo"><label class="light" for="anonimo">Conductor.</label><br>
        <label class="light" for="anonimo">Otro ¿Cuál?.</label>
        <input type="text" id="anonimo" name="cual" placeholder="Escribe aqui cuál eres"><br>
        <legend><span class="number"></span>A través de qué medio desea recibir la respuesta</legend>
        <input type="checkbox" id="escrito"  name="escrito"><label class="light" for="anonimo">Escrito Oficio.</label>
        <input type="checkbox" id="anonimo"  name="anonimo"><label class="light" for="anonimo">Publicación Cartelera.</label>
        <input type="checkbox" id="anonimo"  name="anonimo"><label class="light" for="anonimo">Dirección Recepción.</label>
        <input type="checkbox" id="anonimo"  name="anonimo"><label class="light" for="anonimo">Plantación.</label>
        <input type="checkbox" id="anonimo"  name="anonimo"><label class="light" for="anonimo">Extractora.</label>
        <label class="light" for="anonimo">Celular(Whatsapp).</label>
        <input type="checkbox" id="celular" value="Ingrese su celular" name="celular">
        <label class="light" for="anonimo">Telefono.</label>
        <input type="checkbox" id="telefono" value="Ingrese su telefono" name="telefono">
        <label class="light" for="anonimo">Correo.</label>
        <input type="checkbox" id="correorespuesta" value="correo de respuesta" name="correorespuesta">
        <label for="name">Nombre:</label>
        <input type="text" id="name" name="user_name" placeholder="ingresa tu nombre">
      
        <label for="name">Celular:</label>
        <input type="text" id="celular" name="celular" placeholder="ingresa un celular donde llegue tu respuesta">
        <label for="name">Telefono:</label>
        <input type="text" id="telefono" name="telefono" placeholder="ingresa un telefono donde llegue tu respuesta">
        <label for="name">Correo:</label>
        <input type="text" id="name" name="correorespuesta" placeholder="ingresa un correo donde llegue tu respuesta">
        <label for="name">Descripción:</label>
        <textarea id="exampleFormControlTextarea1" rows="3" placeholder="Resume brevemente el motivo de su PQRS manifestando claramente los hechos"></textarea>
        
      </fieldset>
      
     
      <button type="submit">ENVIAR PQRS</button>
      
    </form>
  </div>
</div>
  
  
  @endsection


