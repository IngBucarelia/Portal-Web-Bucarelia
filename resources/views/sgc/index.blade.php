@extends('layouts.plantilla')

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
@if(auth()->user()->isAdmin())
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
<table class="table table-hover table-bordered">
<thead class="table-success">
<tr>
    <th>Código</th>
    <th>Documento</th>
    <th>Acciones</th>
   @if(auth()->user()->isAdmin()) <th>Solicitudes de Ajuste</th>@endif
</tr>
</thead>
<tbody id="tablaDocumentos" >

@foreach($documentos as $d)
<tr>
    <td>{{ $d->codigo }}</td>
    <td>{{ $d->titulo }}</td>
    <td>

        {{-- DESCARGAR --}}
        <a href="{{ route('sgc.documentos.descargar',$d) }}"
            class="btn btn-sm btn-success">
                ⬇ Descargar
            </a>

        {{-- SOLICITAR AJUSTE --}}
        <button class="btn btn-sm btn-warning"
            data-bs-toggle="modal"
            data-bs-target="#ajuste{{$d->id}}">
            ✏ Solicitar ajuste
        </button>

        {{-- ACCIONES ADMIN --}}
        @if(auth()->user()->isAdmin())
            <a href="{{ route('documentos.edit', $d) }}"
               class="btn btn-sm btn-primary">
                ✏ Editar
            </a>

            <form method="POST"
                  action="{{ route('documentos.destroy', $d) }}"
                  style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger"
                        onclick="return confirm('¿Eliminar documento?')">
                    🗑 Eliminar
                </button>
            </form>
       

    </td>
    <td>
        <a href="{{ route('sgc.ajustes.documentos.solicitudes', $d) }}"
            class="btn btn-sm btn-info">
                📑 Solicitudes
                @if($d->solicitudes_pendientes > 0)
                    <span class="badge bg-danger">
                        {{ $d->solicitudes_pendientes }}
                    </span>
                @endif
            </a>
    </td>
     @endif
</tr>

{{-- MODAL SOLICITUD DE AJUSTE --}}
<div class="modal fade" id="ajuste{{$d->id}}">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('sgc.ajustes.store') }}">
            @csrf
            <input type="hidden" name="documento_id" value="{{ $d->id }}">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Solicitud de Ajuste</h5>
                </div>
                <div class="modal-body">
                    <textarea name="comentario"
                              class="form-control"
                              required></textarea>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Enviar</button>
                </div>
            </div>
        </form>
    </div>
</div>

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

        let texto = fila.innerText.toLowerCase();

        if(texto.includes(filtro)){
            fila.style.display = "";
        }else{
            fila.style.display = "none";
        }

    });

});
</script>
@endsection