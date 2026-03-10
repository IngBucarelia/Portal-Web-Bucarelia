@extends('layouts.plantilla')

@section('titulo', 'Editar Evento')

@section('ContainerGlobal')

<div class="container" style="background-color: whitesmoke;border-radius:35px;padding:15px;">
{{-- ALERTAS --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>⚠️ Errores encontrados:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>✅ Éxito:</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

    <h2 class="text-center fw-bold mb-4">Editar Evento</h2>

    <form action="{{ route('eventos.update', $evento->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- TÍTULO --}}
        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text"
                   name="titulo"
                   class="form-control"
                   value="{{ old('titulo', $evento->titulo) }}"
                   required>
        </div>

        {{-- DESCRIPCIÓN --}}
        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion"
                      class="form-control"
                      rows="4">{{ old('descripcion', $evento->descripcion) }}</textarea>
        </div>

        {{-- IMÁGENES --}}
        @foreach(['imagen_1','imagen_2','imagen_3'] as $img)
            <div class="mb-4">
                <label class="form-label">{{ strtoupper(str_replace('_',' ',$img)) }}</label>
                <input type="file" name="{{ $img }}" class="form-control">

                @if($evento->$img)
                    <div class="mt-2">
                        <img src="{{ url('storage/'.$evento->$img) }}"
                             width="200"
                             class="rounded shadow">
                    </div>
                @endif
            </div>
        @endforeach

        <button type="submit" class="btn btn-success w-100">
            Actualizar Evento
        </button>

        <br><br>

        <a href="{{ route('eventos.index') }}"
           class="btn btn-secondary w-100">
            Cancelar
        </a>

    </form>
</div>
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
