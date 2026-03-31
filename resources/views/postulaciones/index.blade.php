<h2>📂 {{ $estado }}</h2>

<form method="GET" class="row mb-3">

    <div class="col">
        <input type="text" name="search" class="form-control" placeholder="Buscar...">
    </div>

    <div class="col">
        <input type="date" name="desde" class="form-control">
    </div>

    <div class="col">
        <input type="date" name="hasta" class="form-control">
    </div>

    <div class="col">
        <button class="btn btn-primary">Filtrar</button>
    </div>

</form>

<table class="table table-bordered">
    <thead>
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