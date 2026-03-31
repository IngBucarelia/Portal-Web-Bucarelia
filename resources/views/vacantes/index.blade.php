@extends('layouts.plantilla')

@section('ContainerGlobal')

<div class="container" style="margin-top:115px; background:rgba(255,255,255,.9); padding:20px; border-radius:20px;">

    <h2 style="text-align: center; font-family: Arial Black; font-size: 50px; color:#193b0c;">
        💼 Trabaje con Nosotros
    </h2>

    @if(auth()->user()->is_admin)
        <a href="{{ route('vacantes.create') }}" class="btn btn-primary mb-3">
            ➕ Crear Vacante
        </a>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th>Título</th>
                    <th>Requisitos</th>
                    <th>Postulados</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @foreach($vacantes as $v)
                <tr>
                    <td>
                        <strong>{{ $v->titulo }}</strong>
                    </td>

                    {{-- REQUISITOS COLAPSABLE --}}
                    <td>
                        <details>
                            <summary class="btn btn-sm btn-outline-success">
                                Ver requisitos
                            </summary>

                            <div class="mt-2 text-start">
                                <p><b>Estudios:</b> {{ $v->estudios }}</p>
                                <p><b>Conocimientos:</b> {{ $v->conocimientos }}</p>
                                <p><b>Destrezas:</b> {{ $v->destrezas }}</p>
                                <p><b>Experiencia:</b> {{ $v->experiencia }}</p>
                                <p><b>Adicional:</b> {{ $v->requisitos_adicionales }}</p>
                            </div>
                        </details>
                    </td>

                    {{-- CANTIDAD DE POSTULADOS --}}
                    <td class="text-center">
                        <span class="badge bg-primary" style="font-size:16px;">
                            {{ $v->postulaciones_count }}
                        </span>
                    </td>

                    {{-- ACCIONES --}}
                    <td class="text-center">

                        {{-- POSTULARSE 
                        <a href="{{ route('postular.create', $v->id) }}"
                           class="btn btn-success btn-sm mb-1">
                            ✍ Postularse
                        </a> --}}

                        {{-- GESTIONAR (SOLO SI HAY POSTULADOS) --}}
                        @if($v->postulaciones_count > 0 && auth()->user()->is_admin)
                            <br>
                            <a href="{{ route('vacantes.postulaciones', $v->id) }}"
                                class="btn btn-warning btn-sm">
                                    ⚙ Gestionar postulaciones
                                </a>
                        @endif

                    </td>
                    <td>
                        {{-- DESACTIVAR --}}
                        @if(auth()->user()->is_admin && $v->estado == 'activa')

                        <form action="{{ route('vacantes.desactivar',$v->id) }}" method="POST" style="display:inline;">
                            @csrf

                            <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Seguro que deseas desactivar esta vacante?')">
                                ❌ Desactivar
                            </button>
                        </form>

                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

{{-- FONDO --}}
<style>
body {
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}
</style>

@endsection