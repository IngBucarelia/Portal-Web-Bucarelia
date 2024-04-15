<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            {{ __('Cambiar estado de una cuenta') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Una vez que la cuenta cambie su estado, el usuario podra o no ingresar') }}
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >{{ __('Cambiar estado') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('inhabilitar') }}" class="p-6">
            @csrf
            
            <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                {{ __('¿Estás seguro de que quieres cambiar el estado de la cuenta?') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                {{ __('Una vez que la cuenta cambie su estado, el usuario podra o no ingresar') }}
            </p>

            <div class="mt-6">
                <x-input-label for="email2" value="{{ __('email2') }}" class="sr-only" />

                <x-text-input
                    id="email2"
                    name="email2"
                    type="email2"
                    class="mt-1 block w-3/4"
                    placeholder="{{ __('Correo de la cuenta a inhabilitar') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('email2')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-secondary-button>

                <x-danger-button class="ms-3">
                    {{ __('Cambiar estado') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
