<table class="table table-bordered">
<thead>
<tr>
    <th>Nombre</th>
    <th>Documento</th>
    <th>Email</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>
</thead>
<tbody>
@foreach($postulaciones as $p)
<tr>
    <td>{{ $p->nombre }}</td>
    <td>{{ $p->documento }}</td>
    <td>{{ $p->email }}</td>
    <td>{{ $p->estado }}</td>
    <td>
        <a href="{{ route('post.admin.show',$p) }}" class="btn btn-info btn-sm">Ver</a>
    </td>
</tr>
@endforeach
</tbody>
</table>