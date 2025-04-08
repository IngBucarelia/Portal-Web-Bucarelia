<x-guest-layout>
    <style>
 body {
                background-image: url('{{ asset('storage/img/palmiste.jpg') }}') !important;
                background-size: cover;
                background-repeat: no-repeat;
                background-position: center;
            }
input, button, select, textarea {
    background-color: white !important;
    color: black !important;
    border: 1px solid #ccc !important;
}

a {
    color: blue !important;
}

a:hover {
    color: darkblue !important;
}

    </style>
    <div class="text-center mb-4">
    <h1 style="color: white; font-size: 2rem; font-weight: bold; text-shadow: 1px 1px 2px #000;">Ingrese al Sistema</h1>
</div>

    <!-- Logo -->
    <div class="text-center">
        <img src="{{ asset('storage/img/logo.png') }}" alt="logo" style="width: 250px; height: auto;display: block; margin: 0 auto;">
    </div>
    
    <br><br>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Correo institucional')" style="color:withe;font-size:22px"/>
            <x-text-input id="email" class="block mt-1 w-full bg-white text-black border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300 focus:border-blue-500" 
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-600" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Contraseña')" style="color:withe;font-size:22px" />
            <x-text-input id="password" class="block mt-1 w-full bg-white text-black border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300 focus:border-blue-500"
                type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-600" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded bg-white border-gray-300 text-indigo-600 shadow-sm focus:ring focus:ring-blue-300 focus:border-blue-500" name="remember">
                <span class="ms-2 text-sm text-gray-700" style="font-size:16px">{{ __('Acordar contraseña') }} </span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" style="color: white !important; text-decoration: underline; font-size: 0.875rem;">
                {{ __('Olvidó su contraseña?') }}
            </a>
            
            @endif

            <x-primary-button class="ms-3 bg-blue-600 text-white hover:bg-blue-700">
                {{ __('Iniciar sesión') }}
            </x-primary-button>
        </div>
    </form>
    <a href="{{ route('ini') }}"  style="font-optical-sizing: 32px; color:aliceblue !important">Cancelar</a>


    @if(session('alerta'))
    <br>
    <div class="alert alert-danger text-red-600">
        {{ session('alerta') }}
    </div>
    <br>
    @endif
</x-guest-layout>
