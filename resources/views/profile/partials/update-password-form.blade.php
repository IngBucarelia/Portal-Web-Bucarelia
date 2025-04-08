<section>
    <header>
        <h2>
            {{ __('Actualizar contraseña') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            {{ __('Asegúrese de que su cuenta utilice una contraseña larga y aleatoria para mantenerse segura.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="update_password_current_password" style="color:rgb(50, 50, 51)" :value="__('Contraseña actual')" />
            <x-text-input id="update_password_current_password" 
            name="current_password" 
            type="password" 
            class="mt-1 block w-full bg-white text-black border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300 focus:border-blue-500" 
            autocomplete="current-password" />
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password" style="color:rgb(50, 50, 51)" :value="__('nueva contraseña')" />
            <x-text-input id="update_password_password" 
            name="password" 
            type="password" 
            class="mt-1 block w-full bg-white text-black border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300 focus:border-blue-500" 
            autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" style="color:rgb(50, 50, 51)" :value="__('Confirmar contraseña')" />
            <x-text-input id="update_password_password_confirmation" 
            name="password_confirmation" 
            type="password" 
            class="mt-1 block w-full bg-white text-black border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-300 focus:border-blue-500" 
            autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button style="background-color: green">{{ __('Guardar cambios') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-gray-400"
                >{{ __('Se guardo con exito') }}</p>
            @endif
        </div>
    </form>
</section>
