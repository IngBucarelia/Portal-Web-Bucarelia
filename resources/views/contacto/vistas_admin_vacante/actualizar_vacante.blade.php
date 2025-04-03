@extends('layouts.plantilla')


@section('meta_description', 'Contamos con vacantes para nuestras necesidades y con el fin de generar empleo en nuestra regi®Æn de puerto wilches')
@section('titulo', 'Bucarelia-actualizar-vacante')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/img_portada_vacante.png') }}" class="d-block" alt="portada de actualizar vacante">
    </div>
</div>
@include('components.barra-de-contacto')

<div class="row">
    <div class="formulario_pqrs">

      <form id="forms" action="{{route('actualiza_datos_vacante',$va->id)}}" method="post">
    
        @csrf
        <h1> Actualizar vacante </h1>
        <fieldset>
          
          <legend><span class="number"></span>Datos de la vacante</legend>
          <label id="cargo" for="cargo">Cargo</label>
          <input type="text" name="cargo" value="{{$va->cargo}}" placeholder="{{$va->cargo}}">
         
         

            <select class="form-select" aria-label="{{$va->estado}}" name="estado_va">
                
                <option value="{{$va->estado}}" selected>{{$va->estado}}</option>
                @if ($va->estado == 'Vigente')
                <option value="Cerrada">Cerrada</option>
                @else
                <option value="Vigente">Vigente</option>

                @endif
               
            </select>
    

            <select class="form-select" aria-label="{{$va->convocatoria}}" name="convocatoria_va" required autocomplete="{{$va->convocatoria}}">
                
                <option value="{{$va->convocatoria}}">{{$va->convocatoria}}</option>
                @if ($va->convocatoria == 'Externa')
                    <option value="Interna">Interna</option>

                @else
                   <option value="Externa">Externa</option>
                @endif
               
            </select>
    

    
           <label>Descripci√≥n:</label>
            <textarea name="descripcion" rows="3" maxlength="500">{{ old('descripcion', $va->descripcion) }}</textarea>
             <br>
             <br>
            <button class="button" type="submit">Guardar datos</button>
        </fieldset>
    
        
  </form>
</div>
  
@if (session()->has('alerta_actualizado'))

         <script>
         alert('{{session('alerta_actualizado')}}');
         </script>
 @endif

</div>
   
@endsection