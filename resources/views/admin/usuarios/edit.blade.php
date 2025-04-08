@extends('layouts.plantilla')

@section('titulo', 'Editar Usuario')

@section('ContainerGlobal')


<div class="container py-4" style="max-width: 600px;margin-top:200px">
    <div class="text-center mb-4">
        <h1 style="color: #2e7d32; font-size: 2rem; font-weight: bold;">Editar Usuario</h1>
    </div>
    
   
    <form method="POST" action="{{ route('usuarios.update', $usuario->id) }}">
        @csrf
        @method('PUT')

        <!-- Nombre -->
        <div>
            <x-input-label class="text-dark fs-5" for="name" :value="__('Nombre')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" value="{{ old('name', $usuario->name) }}" required  />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label class="text-dark fs-5 " for="email" :value="__('Email')"/>
            <x-text-input id="email" class="block mt-3 w-full"  style="width: 100%; border:none; heigth:80px"  type="email" name="email" value="{{ old('email', $usuario->email) }}" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Área de trabajo -->
        <div class="mt-4">
            <x-input-label class="text-dark fs-5" for="area_trabajo" :value="__('Área de Trabajo')" />
            <select class="form-select w-full mt-1" name="area_de_trabajo" id="area_trabajo" required>
                <option value="0" disabled>Selecciona un área</option>
                @php
                    $areas = [
                        "Agronómico ing", "Agronómico general", "Contabilidad", "Nomina y contratación",
                        "Servicios generales", "Selección y formación", "Bienestar social", "Comunicaciones",
                        "SST", "Sistemas", "Gestión Humana", "Compra de Frutos", "Compra General",
                        "Almacén", "Planta ing", "Asistentes Planta"
                    ];
                @endphp
                @foreach($areas as $area)
                    <option value="{{ $area }}" {{ old('area_trabajo', $usuario->area_de_trabajo) == $area ? 'selected' : '' }}>{{ $area }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('area_trabajo')" class="mt-2" />
        </div>

        <!-- ¿Administrador? -->
        <div class="block mt-4">
            <label for="tipo_rol" class="inline-flex items-center">
                <input type="hidden" name="tipo_rol" value="0">
                <input id="tipo_rol" type="checkbox"
                       class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                       name="tipo_rol"
                       {{ old('tipo_rol', $usuario->is_admin) ? 'checked' : '' }}>
                <span class="ms-2 text-dark fs-5">¿Administrador?</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary me-3">Cancelar</a>

            <x-primary-button style="background-color: #2e7d32">
                {{ __('Actualizar') }}
            </x-primary-button>
        </div>
    </form>
</div>

<style>
    body {
        background-color: #f0fdf4;
        font-family: 'Arial', sans-serif;
    }

    .container {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        margin-top: 30px;
    }

    .btn {
        padding: 10px 20px;
        font-weight: bold;
        border-radius: 5px;
        transition: 0.3s;
    }

    .btn-secondary {
        background: #9e9e9e;
        color: white;
    }

    .btn-secondary:hover {
        background: #616161;
    }

    .text-dark {
        color: #2e7d32;
    }

    .fs-5 {
        font-size: 1.1rem;
    }
</style>
@endsection
