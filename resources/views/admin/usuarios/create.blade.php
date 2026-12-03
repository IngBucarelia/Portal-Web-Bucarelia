@extends('layouts.admin')

@section('meta_description', 'Registrar Usuario')

@section('titulo', 'Registrar Usuario')

@section('ContainerGlobal')
<div class="container py-4" style="max-width: 640px;">
    <div class="bg-white p-4 p-md-5 rounded-4 shadow-sm border">
        <div class="text-center mb-4">
            <h1 class="h3 fw-bold text-success mb-0">Registrar Usuario</h1>
        </div>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label class="fw-semibold text-dark" for="name" :value="__('Name')" />
                <x-text-input id="name" class="form-control mt-1" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email Address -->
            <div class="mt-3">
                <x-input-label class="fw-semibold text-dark" for="email" :value="__('Email')" />
                <x-text-input id="email" class="form-control mt-1" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-3">
                <x-input-label class="fw-semibold text-dark" for="password" :value="__('Password')" />
                <x-text-input id="password" class="form-control mt-1" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-3">
                <x-input-label class="fw-semibold text-dark" for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="form-control mt-1" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <div class="mt-3">
                <label for="rol_id" class="form-label fw-semibold text-dark">Rol</label>
                <select id="rol_id" name="rol_id" class="form-select" required>
                    <option value="">Seleccione un rol</option>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->id }}">{{ $rol->nombre }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('area_trabajo')" class="mt-2" />
            </div>

            <div class="form-check mt-3">
                <input type="hidden" name="tipo_rol" value="0">
                <input id="tipo_rol" type="checkbox" class="form-check-input" name="tipo_rol">
                <label for="tipo_rol" class="form-check-label fw-semibold text-dark">{{ __('¿Administrador?') }}</label>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                <button type="submit" class="btn btn-success">
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </div>
</div>

<style>

    body {

        background-color: #e8f5e9; /* Fondo verde claro */

        font-family: 'Arial', sans-serif;

    }



    .container {

        max-width: 1200px;

        background: white;

        padding: 20px;

        border-radius: 10px;

        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);

        margin-top: 30px;

        margin-bottom: -30px

    }



    h2 {

        color: #2e7d32; /* Verde oscuro */

        text-align: center;

        font-weight: bold;

    }



    .btn-agregar {

        background: #66bb6a; /* Verde más claro */

        color: white;

        font-weight: bold;

        border: none;

        padding: 10px 15px;

        border-radius: 5px;

        transition: 0.3s;

    }



    .btn-agregar:hover {

        background: #388e3c; /* Verde más fuerte */

    }



    .table {

        background: #f1f8e9; /* Fondo de la tabla */

        text-align: center;

        border-radius: 10px;

        overflow: hidden;

    }



    .table th {

        background: #66bb6a;

        color: white;

        font-size: 16px;

    }



    .table td {

        vertical-align: middle;

    }



    .img-thumbnail, .video-thumbnail {

        border-radius: 5px;

        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);

    }



    .btn-danger {

        background: #e53935;

        border: none;

        font-weight: bold;

    }



    .btn-danger:hover {

        background: #b71c1c;

    }



    .text-muted {

        font-size: 16px;

        font-weight: bold;

    }

</style>



@endsection

