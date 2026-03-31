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
<div class="container" style="margin-top:115px; background:white; padding:20px; border-radius:20px;">

    <h3>📄 Postulaciones - {{ $vacante->titulo }}</h3>

    <a href="{{ route('vacantes.index') }}" class="btn btn-secondary mb-3">
        ⬅ Volver
    </a>

    <table class="table table-bordered table-hover">
        <thead class="table-success">
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Documento</th>
                <th>Email</th>
                <th>Estado</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>
            @foreach($vacante->postulaciones as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->nombre }}</td>
                <td>{{ $p->documento }}</td>
                <td>{{ $p->email }}</td>

                <td>
                    <span class="badge bg-info">
                        {{ $p->estado }}
                    </span>
                </td>

                <td>
                    <a href="{{ route('post.admin.show',$p->id) }}"
                       class="btn btn-sm btn-primary">
                        👁 Ver / Gestionar
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection