@extends('layouts.plantilla')

@section('ContainerGlobal')
<div class="container mt-5" style="margin-top:115px; max-width:600px">

    <h3 class="mb-4">➕ Crear Recurso</h3>

    {{-- ERRORES --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('recursos.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nombre del recurso</label>
            <input
                type="text"
                name="nombre"
                class="form-control"
                placeholder="Ej: Video Beam, Sonido, Computador"
                required>
        </div>

        <button class="btn btn-success">Guardar</button>
        <a href="{{ route('recursos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>

</div>
@endsection