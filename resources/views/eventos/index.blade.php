@extends('layouts.admin')
@section('ContainerGlobal')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<div class="container" style="margin-top:115px; background-color:rgba(255, 255, 255, 0.692); padding:20px; border-radius:30px;">
     <h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #1e480f; 
    ">Listado Eventos Bucarelia</h2><br><br>
@if(auth()->user()->tienePermiso('eventos.manage'))<button><a style="color: rgb(245, 248, 245)" href="{{ route('eventos.create') }}">Nuevo Evento</a></button>@endif
<button><a style="color: rgb(245, 248, 245)" href="{{ route('eventos.calendario') }}">Ver Calendario</a></button>
<button><a style="color: rgb(245, 248, 245)" href="{{ route('eventos.feed') }}">Ver Muro </a></button><br><br>

<table class="table table-bordered table-hover align-middle">
    <tr>
        <th>Título</th>
        <th>Fecha</th>
        <th>Acciones</th>
    </tr>
    @foreach($eventos as $evento)
    <tr>
          <td>{{ $evento->titulo }}</td>
          <td>{{ $evento->fecha_inicio }}</td>
          <td class="text-center">

      {{-- VER --}}
      <a href="{{ route('eventos.show', $evento->id) }}"
        class="btn btn-info btn-sm btn-animated">
          <i class="bi bi-eye"></i>
      </a>

      {{-- EDITAR --}}
      @if(auth()->user()->tienePermiso('eventos.manage'))
      <a href="{{ route('eventos.edit', $evento->id) }}"
        class="btn btn-warning btn-sm btn-animated">
          <i class="bi bi-pencil-square"></i>
      </a>

      {{-- ELIMINAR --}}
      <form action="{{ route('eventos.destroy', $evento->id) }}"
            method="POST"
            style="display:inline;">
          @csrf
          @method('DELETE')
          <button type="submit"
                  class="btn btn-danger btn-sm btn-animated"
                  onclick="return confirm('¿Seguro que deseas eliminar este evento?')">
              <i class="bi bi-trash"></i>
          </button>
      </form>
        @endif
  </td>

    </tr>
    @endforeach
</table>
<a href="{{ route('eventos.home') }}" class="btn btn-secondary w-100">Terminar</a>
</div>
<style>
  body{
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
  }
    button {
  --c: #1b1a1a !important;
 /* text color */
  background: linear-gradient(90deg, #0000 33%, #fff5, #0000 67%) var(--_p,100%)/300% no-repeat,
    #085d21;
 /* background color */
  border: none;
  transform: perspective(500px) rotateY(calc(20deg*var(--_i,-1)));
  
  outline-offset: .1em;
  transition: 0.3s;
}

button:hover,
button:focus-visible {
  --_p: 0%;
  --_i: 1;
}

button:active {
  text-shadow: none;
  color: var(--c);
  box-shadow: inset 0 0 9e9q #0005;
  transition: 0s;
}

button {
  font-family: system-ui, sans-serif;
  font-weight: bold;
  font-size: 2rem;
  margin: 0;
  cursor: pointer;
  padding: .1em .3em;
}
<style>
.btn-animated {
    transition: all 0.25s ease;
    transform: scale(1);
}

.btn-animated:hover {
    transform: scale(1.15);
    box-shadow: 0 4px 10px rgba(0,0,0,0.25);
}
</style>

</style>
@endsection