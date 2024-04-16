<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Información de token') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __("Actualice el token de facebook.") }}
        </p>
    </header>

    <form method="post" action="{{ route('token_fb') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="token_fb"/>
            <x-text-input id="token_fb" name="token_fb" type="text" class="mt-1 block w-full" required autofocus autocomplete="token_fb" />
        </div>



        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Guardar Cambio') }}</x-primary-button>

        </div>
        @if (session()->has('alerta'))

        <script>
            alert('{{session('alerta')}}')
            </script>

        @endif
</form>
</section>
