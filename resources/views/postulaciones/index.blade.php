@extends('layouts.admin')

@section('titulo', 'Postulaciones - ' . $estado)

@section('ContainerGlobal')
<div class="container bg-white p-4 rounded-4 shadow-sm">
    <h2 class="mb-3 fw-bold text-success">{{ $estado }}</h2>

    <form method="GET" class="row g-2 mb-3">

        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Buscar...">
        </div>

        <div class="col-md-3">
            <input type="date" name="desde" class="form-control">
        </div>

        <div class="col-md-3">
            <input type="date" name="hasta" class="form-control">
        </div>

        <div class="col-md-2">
            <button class="btn btn-success w-100">Filtrar</button>
        </div>

    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0">
            <thead class="table-success">
                <tr>
                    <th>Documento</th>
                    <th>Nombre</th>
                    <th>Vacante</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>
                @foreach($postulaciones as $p)
                <tr>
                    <td>{{ $p->documento }}</td>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->vacante->titulo ?? '' }}</td>
                    <td>{{ $p->estado }}</td>
                    <td>
                        <a href="{{ route('post.show',$p) }}" class="btn btn-info btn-sm">
                            Ver
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection