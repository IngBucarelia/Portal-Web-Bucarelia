<x-guest-layout>
    <div class="text-center mb-4">
    <h1 style="color: white; font-size: 2rem; font-weight: bold; text-shadow: 1px 1px 2px #000;margin-botton:-299px !important">Registrar Usuario</h1>
</div>
@if(session('alerta'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        ✅ {{ session('alerta') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
    <!-- Logo -->
    <div class="text-center">
        <img style="width: 250px; height: auto;display: block; margin: 0 auto;" src="{{ asset('storage/img/logo.png') }}" alt="logo">
    </div>
    <form method="POST" action="{{ route('usuarios.store') }}">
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

            <select name="rol_id" class="form-select" required>
    <option value="">Seleccione un rol</option> @foreach($roles as $rol)
        <option value="{{ $rol->id }}">
            {{ $rol->nombre }}
        </option>
    @endforeach
</select>

            <x-input-error :messages="$errors->get('area_trabajo')" class="mt-2" />

        </div>

        <div class="block mt-4">
        <label for="is_admin" class="inline-flex items-center">
            <input type="hidden" name="is_admin" value="0">
            <input id="is_admin" type="checkbox" class="rounded ..." name="is_admin" value="1">
            <span class="ms-2 text-sm" style="color:white;font-size:22px">{{ __('¿Administrador?') }}</span>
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
</x-guest-layout>
