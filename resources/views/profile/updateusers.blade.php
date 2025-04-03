@extends('layouts.plantilla')

@section('meta_description', 'Administrar usuarios en la plataforma')

@section('titulo', 'Administración de Usuarios')

@section('ContainerGlobal')

    <div class="container ">
        <div class="row align-items-stretch justify-content-center no gutters rounded-4 py -2 px-4">
            <div class="col-md-6 ">
                <div class="card border border-5 border-green rounded">
                    <div class="form h-100 contact-wrap p-5">
                        <h1>Actualizar usaurio</h1>
                    </div>
                    <div class="card-body">
                        <form class="mb-5" action="{{route('profile.users_edit', $user->id)}}" method="POST">
                            @method('put')
                            @csrf
                            <div class="col-md-7s form-group mb-3">
                                <label for="" >Nombre</label>
                                <input type="text" class="block mt-1 w-full" value="{{ $user->name }}" name="name">
                            </div>
                            <div class="col-md-7s form-group mb-3">
                                <label for="" class="">Email</label>
                                <input type="text" class="block mt-1 w-full" value="{{ $user->email }}" name="email">
                            </div>
                            <div class="form-group">
                                <label for="">Área</label>
                                <select class="form-select" aria-label="Default select example" name="area_trabajo" required autocomplete="area_trabajo">
                                    <option value="0" selected disabled>Selecciona un área</option>
                                    <option value="Agronómico ing" {{ $user->area_de_trabajo == 'Agronómico ing' ? 'selected' : '' }}>Agronómico ing</option>
                                    <option value="Agronómico general" {{ $user->area_de_trabajo == 'Agronómico general' ? 'selected' : '' }}>Agronómico general</option>
                                    <option value="Contabilidad" {{ $user->area_de_trabajo == 'Contabilidad' ? 'selected' : '' }}>Contabilidad</option>
                                    <option value="Nomina y contratación" {{ $user->area_de_trabajo == 'Nomina y Contabilidad' ? 'selected' : '' }}>Nomina y contratación</option>
                                    <option value="Servicios generales" {{ $user->area_de_trabajo == 'Servicios generales' ? 'selected' : '' }}>Servicios generales</option>
                                    <option value="Selección y formación" {{ $user->area_de_trabajo == 'Selección y  formación' ? 'selected' : '' }}>Selección y formación</option>
                                    <option value="Bienestar social" {{ $user->area_de_trabajo == 'Bienestar social' ? 'selected' : '' }}>Bienestar social</option>
                                    <option value="Comunicaciones" {{ $user->area_de_trabajo == 'Comunicaciones' ? 'selected' : '' }}>Comunicaciones</option>
                                    <option value="SST" {{ $user->area_de_trabajo == 'SST' ? 'selected' : '' }}>SST</option>
                                    <option value="Sistemas" {{ $user->area_de_trabajo == 'Sistemas' ? 'selected' : '' }}>Sistemas</option>
                                    <option value="Gestión Humana" {{ $user->area_de_trabajo == 'Gestión Humana' ? 'selected' : '' }}>Gestión Humana</option>
                                    <option value="Compra de Frutos" {{ $user->area_de_trabajo == 'Compra de Frutos' ? 'selected' : '' }}>Compra de Frutos</option>
                                    <option value="Compra General" {{ $user->area_de_trabajo == 'Compra General' ? 'selected' : '' }}>Compra General</option>
                                    <option value="Almacén" {{ $user->area_de_trabajo == 'Almacén' ? 'selected' : '' }}>Almacén</option>
                                    <option value="Planta ing" {{ $user->area_de_trabajo == 'Planta ing' ? 'selected' : '' }}>Planta ing</option>
                                    <option value="Asistentes Planta" {{ $user->area_de_trabajo == 'Asistentes Planta' ? 'selected' : '' }}>Asistentes Planta</option>
                                </select>
                    
                                <x-input-error :messages="$errors->get('area_trabajo')" class="mt-2" />
                    
                            </div>
                            <br>
                            <button type="submit" class="btn  btn-primary rounded-4 py -2 px-4 ">Guardar</button>
                            <a href="{{route("profile.users")}}" class="btn btn-danger rounded-4 py -2 px-4">Cancelar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endsection