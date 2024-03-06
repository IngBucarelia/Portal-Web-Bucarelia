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
      
     
      <button type="submit">ENVIAR DATOS</button>
      
     </form>
     @if(session()->has('alertacontacto'))
        <script>
            alert('{{ session('alertacontacto') }}');
        </script>
    @endif
      </div>
    </div>

@endsection


