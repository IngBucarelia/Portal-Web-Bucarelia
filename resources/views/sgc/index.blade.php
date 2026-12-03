@extends('layouts.admin')



@section('ContainerGlobal')

<style>

     body {

        background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');

        background-size: cover;

        background-position: center;

        background-repeat: no-repeat;

        background-attachment: fixed;

    }

</style>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<div class="container" style="margin-top:115px; background-color:rgba(249, 248, 246, 0.692); padding:20px; border-radius:30px;">



    <h3 style="text-align: center; 

    font-family: Arial Black; 

    font-weight: bold; 

    font-size: 60px; 

    color: #193b0c; ">📁 Sistema de Gestión de la Calidad</h3>



    @if(session('success'))

        <div class="alert alert-success">{{ session('success') }}</div>

    @endif

@if(auth()->user()->tienePermiso('sgc.manage'))

<a href="{{ route('sgc.documentos.create') }}">

                            ➕ Cargar documento SGC

                        </a><br><br>

    @endif

    

    <div class="row mb-3">

        <div class="col-md-6 offset-md-3">

            <input type="text"

                   id="buscarDocumento"

                   class="form-control form-control-lg"

                   placeholder="🔎 Buscar documento SGC...">

        </div>

    </div>

<table class="table table-hover table-bordered shadow-sm bg-white">

    <thead class="table-success">

        <tr class="text-center">

            <th>Titulo</th>

            <th>Documento</th>

            <th>Proceso</th> {{-- NUEVO --}}

            <th>Transversal</th> {{-- NUEVO --}}

            <th>Acciones</th>

            @if(auth()->user()->tienePermiso('sgc.manage')) 

                <th>Solicitudes de Ajuste</th>

            @endif

        </tr>

    </thead>

    <tbody id="tablaDocumentos">

        @foreach($documentos as $d)

        <tr>

            <td class="fw-bold">{{ $d->codigo }}</td>

            <td>

                <strong>{{ $d->titulo }}</strong><br>

                <small class="text-muted">{{ $d->descripcion }}</small> {{-- DESCRIPCIÓN AQUÍ ABAJO --}}

            </td>

            

            {{-- NOMBRE DEL PROCESO --}}

            <td>{{ $d->proceso->nombre ?? 'Sin Proceso' }}</td>

            

            {{-- TRANSVERSAL SI/NO --}}

            <td class="text-center">

                @if($d->transversal == 1)

                    <span class="badge bg-success">SÍ</span>

                @else

                    <span class="badge bg-secondary">NO</span>

                @endif

            </td>



            <td>

                <div class="d-flex gap-1">

                    {{-- DESCARGAR --}}

                    <a href="{{ route('sgc.documentos.descargar',$d) }}" class="btn btn-sm btn-success">

                        <i class="bi bi-download"></i>

                    </a>



                    {{-- SOLICITAR AJUSTE --}}

                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#ajuste{{$d->id}}">

                        <i class="bi bi-pencil-square"></i> Ajuste

                    </button>



                    {{-- ACCIONES ADMIN --}}

                    @if(auth()->user()->tienePermiso('sgc.manage'))

                        <a href="{{ route('documentos.edit', $d) }}" class="btn btn-sm btn-primary">

                            <i class="bi bi-pencil"></i>

                        </a>



                        <form method="POST" action="{{route('sgc.documentos.destroy', $d) }}" style="display:inline">

                            @csrf

                            @method('DELETE')

                            <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar documento?')">

                                <i class="bi bi-trash"></i>

                            </button>

                        </form>

                    @endif

                </div>

            </td>



            @if(auth()->user()->tienePermiso('sgc.manage'))

            <td class="text-center">

                <a href="{{ route('sgc.ajustes.documentos.solicitudes', $d) }}" class="btn btn-sm btn-info w-100">

                    <i class="bi bi-chat-left-text"></i>

                    @if($d->solicitudes_pendientes > 0)

                        <span class="badge bg-danger">

                            {{ $d->solicitudes_pendientes }}

                        </span>

                    @endif

                </a>

            </td>

            @endif

        </tr>



        {{-- EL MODAL SE MANTIENE IGUAL... --}}

        @endforeach

    </tbody>

</table>

<a href="{{ route('eventos.home') }}" class="btn btn-secondary w-100">Terminar</a>

</div>



<script>

document.getElementById('buscarDocumento').addEventListener('keyup', function(){

    let filtro = this.value.toLowerCase();

    let filas = document.querySelectorAll("#tablaDocumentos tr");



    filas.forEach(function(fila){

        // Solo buscamos en las celdas de Código y Documento (columnas 0 y 1)

        let codigo = fila.cells[0] ? fila.cells[0].textContent.toLowerCase() : "";

        let titulo = fila.cells[1] ? fila.cells[1].textContent.toLowerCase() : "";



        if(codigo.includes(filtro) || titulo.includes(filtro)){

            fila.style.display = "";

        } else {

            fila.style.display = "none";

        }

    });

});

</script>

@endsection