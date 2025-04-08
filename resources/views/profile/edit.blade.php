<x-app-layout style="margin-top: 400px">
    @extends('layouts.plantilla')
    <x-slot  name="header">
      
        
        
   

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
            @inject('user', 'App\Models\User') 
            @if (Auth::user()->is_admin && Auth::user()->area_de_trabajo == 'Sistemas')

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.inhabilitar-user')
                </div>
            </div>
           
            @if (session()->has('alerta'))

            <script>
                alert('{{session('alerta')}}')
            </script>

            @endif
            @endif

           <!--





                 <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                    <div class="max-w-xl">

                    </div>
                </div>


            -->


        </div>
    </div>
</x-slot>
   
</x-app-layout>
