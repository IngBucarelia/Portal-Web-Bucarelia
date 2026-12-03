@extends('layouts.admin')

@section('ContainerGlobal')

<div class="container" style="margin-top:115px; background-color:rgba(247, 244, 240, 0.692); padding:20px; border-radius:30px;">
    <h2>📄 Boletines Mensuales</h2>
    @if(auth()->user()->tienePermiso('eventos.manage'))
    <a href="{{ route('boletines.create') }}" class="btn btn-success mb-3">
        ➕ Nuevo Boletín
    </a>
    @endif

    <table class="table  table-striped">
        <thead>
            <tr>
                <th>Título</th>
                <th>Descripción</th>
                <th>Mes</th>
                <th>Año</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($boletines as $b)
                <tr>
                    <td>{{ $b->titulo }}</td>
                    <td>{{$b->descripcion}}</td>
                    <td>{{ $b->mes }}</td>
                    <td>{{ $b->anio }}</td>
                    
                    <td>
                        {{-- DESCARGAR --}}
                        <a href="{{ route('boletines.descargar', $b) }}"
                        class="btn btn-success btn-sm">
                            ⬇️ Descargar PDF
                        </a>

                        {{-- VER --}}
                       <a href="{{ asset('storage/'.$b->archivo_pdf) }}"
   target="_blank"
   class="btn btn-primary">
    📄 Ver PDF
</a>
                        @if(auth()->user()->tienePermiso('eventos.manage'))
                        {{-- EDITAR --}}
                        <a href="{{ route('boletines.edit', $b) }}"
                        class="btn btn-warning btn-sm">
                            ✏ Editar
                        </a>

                        {{-- ELIMINAR --}}
                        <form action="{{ route('boletines.destroy', $b) }}"
                            method="POST"
                            style="display:inline-block"
                            onsubmit="return confirm('¿Eliminar boletín?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                🗑 Eliminar
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="4">No hay boletines registrados</td>
                </tr>
            @endforelse
        </tbody>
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
    #f1be5e;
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

@endsection