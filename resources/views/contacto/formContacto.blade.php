@extends('layouts.plantilla')



@section('titulo', 'Bucarelia-FORMULARIO DE CONTACTO')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
      <video autoplay muted >
        <source src="{{ asset('storage/img/portada_contacto.mp4') }}" type="video/mp4">
       
    </video>
    </div>
</div>
@include('components.barra-de-contacto')
<div class="row">
  <div class="formulario_contactanos">
    <div class="conten_img_contacto">
      <img src="{{ asset('storage/img/img_form_contactos.png') }}" class="d-block" alt="...">

    </div>
    <form id="forms" action="{{route('datosContacto')}}" method="post">
      @csrf
      <h1> Contáctanos </h1>
      
      <fieldset>
        
        <legend><span class="number"></span>Ingresa tus datos</legend>
      
        <label for="name">Nombre:</label>
        <input type="text" id="name" name="user_name" value="{{ old('user_name') }}" placeholder="ingrese tu nombre">
        @error('user_name')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>
      
        <label for="correocontacto">Correo:</label>
        <input type="text" id="correocontacto" name="correocontacto" value="{{ old('correocontacto') }}" placeholder="ingrese un correo">

        @error('correocontacto')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>

        <label for="celularcontacto">Celular (Whatsapp):</label>
        <input type="text" id="celularcontacto" name="celularcontacto" value="{{ old('celularcontacto') }}" placeholder="ingrese un celular">
        <br>
        @error('celularcontacto')
        <span class="text-red-500">{{ $message }}</span>
        @enderror
        <br>
  
       
      </fieldset>
      
     
      <div class="conten_actualidad">
        <div class="conten_inicios">
            <h1>Tratamiento de datos</h1> 
    
            
           <p>    <p>En cumplimiento de la Ley 1581 de 2012 y el Decreto 1377 de 2013, por medio del presente documento, (Palmas Oleaginosas Bucarelia ) informa a los usuarios del sitio web (www.bucarelia.com.co) sobre las políticas de tratamiento de datos personales.

            <strong>1. Responsable del tratamiento:</strong>
            
            (Palmas oleaginosas Bucarelia)
            
            (Dirección: Calle 20 # 29 - 71 Barrio San Alonso)
            
            (Teléfono: +576598850)
            
            (Correo electrónico: bucarelia@bucarelia.com.co)
            
          <strong>  2. Finalidad del tratamiento:</strong>
            
            Los datos personales recolectados a través del formulario de contacto serán utilizados para:
    
            Atender su solicitud de contacto:

Contactarlo para obtener información adicional.
Responder a sus preguntas o comentarios.
Brindar la información o asistencia que solicita.
Mejorar la calidad de nuestro servicio:

Analizar las solicitudes de contacto recibidas para identificar áreas de mejora.
Implementar medidas correctivas para prevenir futuros inconvenientes.
Brindar un mejor servicio a nuestros clientes.
Cumplir con obligaciones legales:

Atender los requerimientos de las autoridades competentes.
Dar cumplimiento a las normas y leyes vigentes.
            
            (Tramitar )
            <strong>3. Datos personales recolectados:</STrong>
            
            Los datos personales que se recolectarán a través del formulario son:
            
            (Nombre completo)
            (Correo electrónico)
            (Teléfono)
            (Otros datos relevantes para la finalidad del tratamiento)
            <strong>4. Derechos de los titulares de los datos:</STrong>
            
            Los titulares de los datos personales tienen derecho a:
            
            Conocer, actualizar y rectificar sus datos personales.
            Solicitar la supresión de sus datos personales.
            Revocar la autorización otorgada para el tratamiento de sus datos personales.
            Solicitar la portabilidad de sus datos personales.
            Presentar quejas ante la Superintendencia de Industria y Comercio por el tratamiento de sus datos personales.
          <strong>  5. Mecanismos para ejercer los derechos:</strong>
            
            Los titulares de los datos personales podrán ejercer sus derechos mediante los siguientes canales:
            
            (bucarelia@bucarelia.com.co)
            (+576598850)
            (Calle 20 # 29 - 71 Barrio San Alonso)
             <br>
             <br>
             <label class="light">Acepto.</label>
             <input type="hidden" name="politica_ch" value="0">
            <input type="checkbox" id="politica_ch" name="politica_ch" >
    
            </p>
    
            @error('politica_ch')
            <span class="text-red-500">{{ $message }}</span>
            @enderror
           
       </div>
       
      </div>
      <button class="button" type="submit">ENVIAR DATOS</button>
          
    </form>
     @if(session()->has('alertacontacto'))
        <script>
            alert('{{ session('alertacontacto') }}');
        </script>
    @endif
    @if(session()->has('alerta_politicas'))
        <script>
            alert('{{ session('alerta_politicas') }}');
        </script>
    @endif
      </div>
    </div>
    <br>
    <br>

@endsection


