@extends('layouts.plantilla')

@section('meta_description', 'Administración de Modales')
@section('titulo', 'Administrar Modales')

@section('ContainerGlobal')
<div class="text-center mb-4">
    <h1 style="color: white; font-size: 2rem; font-weight: bold; text-shadow: 1px 1px 2px #000;margin-botton:-299px !important">Regustrar Usuario</h1>
</div>

    <!-- Logo -->
    <div class="text-center">
        <img style="width: 250px; height: auto;display: block; margin: 0 auto;" src="{{ asset('storage/img/logo.png') }}" alt="logo">
    </div>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label style="color:withe;font-size:22px" for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label style="color:withe;font-size:22px" for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label style="color:withe;font-size:22px" for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label style="color:withe;font-size:22px" for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="block mt-4">

            <select class="form-select" aria-label="Default select example" name="area_trabajo" required autocomplete="area_trabajo">

                <option value="0" selected disabled>Selecciona un área</option>
                <option value="Agronómico ing">Agronómico ing</option>
                <option value="Agronómico general">Agronómico general</option>
                <option value="Contabilidad">Contabilidad</option>
                <option value="Nomina y contratación">Nomina y contratación</option>
                <option value="Servicios generales">Servicios generales</option>
                <option value="Selección y formación">Selección y formación</option>
                <option value="Bienestar social">Bienestar social</option>
                <option value="Comunicaciones">Comunicaciones</option>
                <option value="SST">SST</option>
                <option value="Sistemas">Sistemas</option>
                <option value="Gestión Humana">Gestión Humana</option>
                <option value="Compra de Frutos">Compra de Frutos</option>
                <option value="Compra General">Compra General</option>
                <option value="Almacén">Almacén</option>
                <option value="Planta ing">Planta ing</option>
                <option value="Asistentes Planta">Asistentes Planta</option>
            </select>

            <x-input-error :messages="$errors->get('area_trabajo')" class="mt-2" />

        </div>

        <div class="block mt-4">
            <label for="tipo_rol" class="inline-flex items-center">
                <input type="hidden" name="tipo_rol" value="0">
                <input id="tipo_rol" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="tipo_rol">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400" style="color:withe;font-size:22px">{{ __('¿Administrador?') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
    <a href="{{ route('profile.edit') }}" class="btn " style="font-optical-sizing: 32px">Cancelar</a>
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
