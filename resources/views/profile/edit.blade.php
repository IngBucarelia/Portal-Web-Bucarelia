@extends('layouts.admin')

@section('titulo', 'Mi Perfil')

@section('ContainerGlobal')
    <div class="py-4">
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow-sm border rounded-4">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow-sm border rounded-4">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
            @if (Auth::user()->is_admin && Auth::user()->area_de_trabajo == 'Sistemas')
            <div class="p-4 sm:p-8 bg-white shadow-sm border rounded-4">
                <div class="max-w-xl">
                    @include('profile.partials.inhabilitar-user')
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection
