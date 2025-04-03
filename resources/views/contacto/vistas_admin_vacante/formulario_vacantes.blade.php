@extends('layouts.plantilla')


@section('meta_description', 'Estamos comprometidos con el desarrollo de nuestra regi��n, por ello desarrollamos mas empleos para la comunidad')
@section('titulo', 'Bucarelia-formulario de agregar vacante')

@section('ContainerGlobal')


@include('components.barra-de-contacto')

<div class="row">
    <div class="formulario_pqrs" style="margin-top: -180px">

      <form id="forms" action="{{route('vacante')}}" method="post">
    
        @csrf
        <h1> Registrar vacante </h1>
        <fieldset>
          
          <legend><span class="number"></span>Datos de la vacante</legend>
          <label id="cargo" for="nombre">Cargo</label>
          <input type="text" name="cargo" value="{{old('cargo')}}" placeholder="cargo de la vacante">
          @error('cargo')
          <span class="text-red-500">{{ $message }}</span>
          @enderror
       
  
          <div class="block mt-4">

            <select class="form-select" aria-label="Default select example" name="estado_va" required autocomplete="estado_va">
                
                <option value="0" selected disabled>Estado</option>
                <option value="Vigente">Vigente</option>
                <option value="Cerrada">Cerrada</option>
               
            </select>
    
            @error('estado_va')
            <span class="text-red-500">{{ $message }}</span>
            @enderror

        </div>

        <div class="block mt-4">

            <select class="form-select" name="convocatoria_va" required autocomplete="convocatoria_va">
                
                <option value="0" selected disabled>Convocatoria</option>
                <option value="Externa">Externa</option>
                <option value="Interna">Interna</option>
               
            </select>
    
            @error('convocatoria_va')
            <span class="text-red-500">{{ $message }}</span>
            @enderror

        </div>
    
        <label for="descripcion">Descripción:</label>
        <textarea id="descripcion" name="descripcion" rows="3" maxlength="500">@if(!old('descripcion'))Por favor, describe brevemente el detalle de la vacante. @endif {{ old('descripcion') }}

        </textarea>
        
          @error('descripcion')
          <span class="text-red-500">{{ $message }}</span>
          @enderror
        </fieldset>
       
       
  
  
    <br>
    <br>
    
    <button class="button" type="submit">Guardar datos</button>
        
  </form>
</div>
  
@if (session()->has('alerta'))

         <script>
         alert('{{session('alerta')}}');
         </script>
@endif
</div>

   
@endsection