<x-guest-layout>
    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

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
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('¿Administrador?') }}</span>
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
</x-guest-layout>
