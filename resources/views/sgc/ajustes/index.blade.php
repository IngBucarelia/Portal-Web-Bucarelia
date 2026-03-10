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
    color: #193b0c; ">📑 Solicitudes de Ajustes a Documentos SGC</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif


<table class="table table-bordered">
    <thead class="table-success">
        <tr>
            <th>Documento</th>
            <th>Solicitante</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ajustes as $a)
        <tr>
            <td>{{ $a->documento->titulo }}</td>
            <td>{{ $a->user->name }}</td>
            <td>
                <span class="badge bg-info">{{ $a->estado }}</span>
            </td>
            <td>
                <a href="{{ route('sgc.ajustes.show',$a) }}"
                   class="btn btn-sm btn-primary">
                    Ver / Atender
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</div>
@endsection