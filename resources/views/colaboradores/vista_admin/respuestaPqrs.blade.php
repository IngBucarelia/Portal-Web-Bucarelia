@extends('layouts.plantilla')

@section('meta_description', 'La Empresa que piensa en ti, bucarelia responde tu pqrs')
@section('titulo','Bucarelia-responder-pqrs')
@section('ContainerGlobal')



@include('components.barra-de-contacto')

<div class="row">
    <div class="formulario_pqrs" style="margin-top: -65px">
        <form id="forms" action="{{ route('datosResponder') }}" method="post">
            @csrf
            <h1 style="text-align: center; 
            font-family: Arial Black; 
            font-weight: bold; 
            font-size: 40px; 
            color: #194509; 
            ">Respuesta PQRS por medio del radicado</h1>
            <fieldset>
                <legend><span class="number"></span>Responder PQRS</legend>
            </fieldset>

            <div class="block mt-4">
                <label for="searchRadicado">Buscar radicado:</label>
                <input type="text" id="searchRadicado" class="form-control" placeholder="Escribe para buscar...">

                <label for="radicado">Selecciona un Radicado</label>
                <select class="form-select" name="radicado" id="radicado">
                    <option value="0" selected disabled>Selecciona un Radicado</option>
                    @foreach ($radicados as $rad)     
                        <option value="{{ $rad->radicado }}">{{ $rad->radicado }}</option>
                    @endforeach
                </select>

                @error('radicado')
                <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>

            <label for="respuesta">Respuesta al radicado:</label>
            <textarea id="respuesta" name="respuesta" rows="3" maxlength="300" placeholder="Escribe la respuesta que se le dará al radicado">{{ old('respuesta') }}</textarea>

            @error('respuesta')
            <span class="text-red-500">{{ $message }}</span>
            @enderror


            @error('respuesta')
            <span class="text-red-500">{{ $message }}</span>
            @enderror

            <br><br>
            <button class="button" type="submit">Guardar</button>
        </form>

        @if (session()->has('alerta_respuesta_pqrs'))
            <script>
                alert('{{ session('alerta_respuesta_pqrs') }}');
            </script>
        @endif
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const searchInput = document.getElementById("searchRadicado");
        const select = document.getElementById("radicado");

        searchInput.addEventListener("input", function() {
            const filter = searchInput.value.toLowerCase();
            for (const option of select.options) {
                if (option.value === "0") continue; // Omitimos la opción predeterminada
                const text = option.text.toLowerCase();
                option.style.display = text.includes(filter) ? "" : "none";
            }
        });
    });
</script>
<style>
     body{
    background-image: url('/storage/img/fondo_intra.jpg') !important;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
  }
</style>
@endsection
