@extends('layouts.plantilla')

@section('titulo', 'Cambiar estado de una cuenta')

@section('ContainerGlobal')
<div class="container py-5" style="margin-top: 100px; margin-bottom:-40px">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <h2 class="text-lg font-medium text-gray-900">
        {{ __('Cambiar estado de una cuenta') }}
    </h2>

    <p class="mt-1 text-sm text-gray-600 mb-4">
        {{ __('Una vez que la cuenta cambie su estado, el usuario podrá o no ingresar.') }}
    </p>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('inhabilitar') }}" class="p-4 bg-white rounded-lg shadow-md">
        @csrf


        <div class="mb-3">
            <label for="email2" class="form-label">{{ __('Correo del usuario') }}</label>
            <input
                id="email2"
                name="email2"
                type="text"
                class="form-control @error('email2') is-invalid @enderror"
                placeholder="Correo de la cuenta a inhabilitar"
            >
            @error('email2')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-end">
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary me-2">Cancelar</a>
            <button type="submit" class="btn btn-danger">Cambiar estado</button>
        </div>
    </form>
</div>
<script>
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

</script>
<style>
    body{
    background-image: url('/storage/img/fondo_intra.jpg') !important;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
  }
    .container {
        max-width: 600px;
        background: #f9f9f9;
    }
    .form-label {
        font-weight: bold;
    }
</style>
@endsection
