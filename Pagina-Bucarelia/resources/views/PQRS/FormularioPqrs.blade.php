@extends('layouts.plantilla')



@section('titulo', 'FORMULARIO')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/p5.png') }}" class="d-block" alt="...">
    </div>
</div>

<div class="row">
  <div class="formulario_pqrs">
    <form id="forms" action="{{route('datapqrs')}}" method="post">
      @csrf
      <h1> Formulario De PQRS </h1>
      <fieldset>
        <legend><span class="number"></span>Tipo de PQRS</legend>
        <br>
        <label class="light" for="peticion">Petición</label>
        <input type="hidden" name="peticion" value="0">
        <input type="checkbox" id="peticion" name="peticion" value="Peticion" {{ old('peticion') == 'Peticion' ? 'checked' : '' }}>
        
        <label class="light" for="quejareclamo">Quejas o Reclamo</label>
        <input type="hidden" name="quejareclamo" value="0">
        <input type="checkbox" id="quejareclamo" name="quejareclamo" value="Queja reclamo" {{ old('quejareclamo') == 'Queja reclamo' ? 'checked' : '' }}>
     
        <label class="light" for="reconocimiento">Reconocimiento</label>
        <input type="hidden" name="reconocimiento" value="0">
        <input type="checkbox" id="reconocimiento"  name="reconocimiento" value="Reconocimiento" {{ old('reconocimiento') == 'Reconocimiento' ? 'checked' : '' }}>
    
        <label class="light" for="sugerencia">Sugerencia</label>
        <input type="hidden" name="sugerencia" value="0">
        <input type="checkbox" id="sugerencia"  name="sugerencia" value="Sugerencia" {{ old('sugerencia') == 'Sugerencia' ? 'checked' : '' }}>
        <br>
        @error('peticion')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>




        
        <br>
        <legend><span class="number"></span>Marque la casilla si su PQRS es anonima</legend>
        <br>
        <input type="hidden" name="anonimo" value="0">
        <label class="light" for="anonimo">PQRS anonima.</label>
        <input type="checkbox" id="anonimo" name="anonimo" value="Anonimo" {{ old('anonimo') == 'Anonimo' ? 'checked' : '' }} onchange="mostrarCampos()">

        <br>
        @error('anonimo')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>
        


        <legend><span class="number"></span>Marque la casilla si usted es:</legend>
        <label class="light" for="empleados">Empleados.</label>
        <input type="hidden" name="empleados" value="0">
        <input type="checkbox" id="empleados" name="empleados" value="Empleado" {{ old('empleados') == 'Empleado' ? 'checked' : '' }}>

        <label class="light" for="contratista">Contratista.</label>
        <input type="hidden" name="contratista" value="0">
        <input type="checkbox" id="contratista" name="contratista" value="Contratista" {{ old('contratista') == 'Contratista' ? 'checked' : '' }}>
       
        <label class="light" for="visitante">Visitante.</label>
        <input type="hidden" name="visitante" value="0">
        <input type="checkbox" id="visitante" name="visitante" value="Visitante" {{ old('visitante') == 'Visitante' ? 'checked' : '' }}>
       
        
        <label class="light" for="comunidad">Comunidad.</label>
        <input type="hidden" name="comunidad" value="0">
        <input type="checkbox" id="comunidad" name="comunidad" value="Comunidad" {{ old('comunidad') == 'Comunidad' ? 'checked' : '' }}>
     
        <label class="light" for="proveedor">Proveedor.</label>
        <input type="hidden" name="proveedor" value="0">
        <input type="checkbox" id="proveedor" name="proveedor" value="Proveedor" {{ old('proveedor') == 'Proveedor' ? 'checked' : '' }}>
        
        <label class="light" for="conductor">Conductor.</label>
        <input type="hidden" name="conductor" value="0">
        <input type="checkbox" id="conductor" name="conductor" value="Conductor" {{ old('conductor') == 'Conductor' ? 'checked' : '' }}>
        
        <br>
        <label class="light" for="otro">Otro ¿Cuál?.</label>
        <input type="text" id="cual" name="cual" value="{{old('cual')}}" placeholder="Escribe aqui cuál eres">
       
        @error('empleados')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>
        <br>
        <legend><span class="number"></span>A través de qué medio desea recibir la respuesta</legend>

        <label class="light" for="escrito">Escrito Oficio.</label>
        <input type="hidden" name="escrito" value="0">
        <input type="checkbox" id="escrito"  name="escrito" value="Escrito" {{ old('escrito') == 'Escrito' ? 'checked' : '' }} onchange="mostrarCamposEscrito()">
        

        <label class="light" for="cartelera">Publicación Cartelera.</label>
        <input type="hidden" name="cartelera" value="0">
        <input type="checkbox" id="cartelera"  name="cartelera" value="Cartelera" {{ old('cartelera') == 'Cartelera' ? 'checked' : '' }} onchange="mostrarCamposEscrito()">
       

        <label class="light" for="recepcion">Dirección Recepción.</label>
        <input type="hidden" name="recepcion" value="0">
        <input type="checkbox" id="recepcion"  name="recepcion" value="Recepción" {{ old('recepcion') == 'Recepción' ? 'checked' : '' }} onchange="mostrarCamposEscrito()">
      

        <label class="light" for="plantacion">Plantación.</label>
        <input type="hidden" name="plantacion" value="0">
        <input type="checkbox" id="plantacion"  name="plantacion" value="Plantación" {{ old('plantacion') == 'Plantación' ? 'checked' : '' }} onchange="mostrarCamposEscrito()">
      

        <label class="light" for="extractora">Extractora.</label>
        <input type="hidden" name="extractora" value="0">
        <input type="checkbox" id="extractora"  name="extractora" value="Extractora" {{ old('extractora') == 'Extractora' ? 'checked' : '' }} onchange="mostrarCamposEscrito()">
  
        <label class="light" for="celular_ch">Celular(Whatsapp).</label>
        <input type="hidden" name="celular_ch" value="0">
        <input type="checkbox" id="celular_ch" placeholder="Ingrese su celular" name="celular_ch" value="Celular" {{ old('celular_ch') == 'Celular' ? 'checked' : '' }} onchange="mostrarCamposEscrito()">
        <br>
        <label class="light" for="telefono_ch">Telefono.</label>
        <input type="hidden" name="telefono_ch" value="0">
        <input type="checkbox" id="telefono_ch" placeholder="Ingrese su telefono" name="telefono_ch" value="Telefono" {{ old('telefono_ch') == 'Telefono' ? 'checked' : '' }} onchange="mostrarCamposEscrito()">
  
        <label class="light" for="correo_ch">Correo.</label>
        <input type="hidden" name="correorespuesta_ch" value="0">
        <input type="checkbox" id="correorespuesta_ch" placeholder="correo de respuesta" name="correorespuesta_ch" value="Correo" {{ old('correorespuesta_ch') == 'Correo' ? 'checked' : '' }} onchange="mostrarCamposEscrito()">
         <br>
        @error('escrito')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
         <br>
         <br>
        <label id="nombreLabel" for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="{{old('nombre')}}" placeholder="ingresa tu nombre">
     
        @error('nombre')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>
        <br>
        <label id="celularLabel" for="celular">Celular:</label>
        <input type="text" id="celular" name="celular" value="{{old('celular')}}" maxlength="10" placeholder="ingresa un celular donde llegue tu respuesta">
      
        @error('celular')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>
        <br>

        <label id="telefonoLabel" for="telefono">Telefono:</label>
        <input type="text" id="telefono" name="telefono" value="{{old('telefono')}}" maxlength="10" placeholder="ingresa un telefono donde llegue tu respuesta">
     
        @error('telefono')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
       <br>
       <br>

        <label id="correoLabel" for="correo">Correo:</label>
        <input type="text" id="correo" name="correorespuesta" value="{{old('correorespuesta')}}" placeholder="ingresa un correo donde llegue tu respuesta">
       
        @error('correorespuesta')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
         <br>
         <br>
         
        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" rows="3" maxlength="300" placeholder="Resume brevemente el motivo de su PQRS manifestando claramente los hechos"> {{old('descripcion')}}</textarea>
        <!-- Agrega el mensaje de error para el campo 'descripcion' -->
        @error('descripcion')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
      </fieldset>
     
      <button type="submit">ENVIAR PQRS</button>
      
    </form>
    @if(session()->has('alerta'))
    <script>
        alert('{{ session('alerta') }}');
    </script>
@endif

  </div>
</div>

<script>


function mostrarCampos() {
    var anonimoCheckbox = document.getElementById('anonimo');
    var nombreInput = document.getElementById('nombre');
    var nombreLabel = document.getElementById('nombreLabel');

    if (anonimoCheckbox.checked) {
        nombreInput.style.display = 'none'; // Ocultar campo de nombre si "anonimo" está marcado
        nombreLabel.style.display = 'none'; // Ocultar label de nombre si "anonimo" está marcado
    } else {
        nombreInput.style.display = 'block'; // Mostrar campo de nombre si "anonimo" no está marcado
        nombreLabel.style.display = 'block'; // Mostrar label de nombre si "anonimo" no está marcado
    }
}

function mostrarCamposEscrito() {
    var escritoCheckbox = document.getElementById('escrito');
    var carteleraCheckbox = document.getElementById('cartelera');
    var recepcionCheckbox = document.getElementById('recepcion');
    var plantacionCheckbox = document.getElementById('plantacion');
    var extractoraCheckbox = document.getElementById('extractora');
    var celularCheckbox = document.getElementById('celular_ch');
    var telefonoCheckbox = document.getElementById('telefono_ch');
    var correoCheckbox = document.getElementById('correorespuesta_ch');
    var correoLabel = document.getElementById('correoLabel');
    var correoInput = document.querySelector('input[name="correorespuesta"]');
    var celularLabel = document.getElementById('celularLabel');
    var celularInput = document.getElementById('celular');
    var telefonoLabel = document.getElementById('telefonoLabel');
    var telefonoInput = document.getElementById('telefono');

    if (escritoCheckbox.checked || carteleraCheckbox.checked || recepcionCheckbox.checked || plantacionCheckbox.checked || extractoraCheckbox.checked) {
        // Si alguno de los checkboxes está marcado, ocultar campos de correo, celular y teléfono
        correoLabel.style.display = 'none';
        correoInput.style.display = 'none';
        celularLabel.style.display = 'none';
        celularInput.style.display = 'none';
        telefonoLabel.style.display = 'none';
        telefonoInput.style.display = 'none';
    }else if(celularCheckbox.checked){
      telefonoLabel.style.display = 'none';
        telefonoInput.style.display = 'none';
        correoLabel.style.display = 'none';
        correoInput.style.display = 'none';

    }else if(telefonoCheckbox.checked){
      correoLabel.style.display = 'none';
        correoInput.style.display = 'none';
        celularLabel.style.display = 'none';
        celularInput.style.display = 'none';

    }else if(correoCheckbox.checked){
        celularLabel.style.display = 'none';
        celularInput.style.display = 'none';
        telefonoLabel.style.display = 'none';
        telefonoInput.style.display = 'none';

    } else {
        // Si ninguno de los checkboxes está marcado, mostrar campos de correo, celular y teléfono
        correoLabel.style.display = 'block';
        correoInput.style.display = 'block';
        celularLabel.style.display = 'block';
        celularInput.style.display = 'block';
        telefonoLabel.style.display = 'block';
        telefonoInput.style.display = 'block';
    }
}
</script>

  
  @endsection


