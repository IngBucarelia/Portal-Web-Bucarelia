@extends('layouts.plantilla')
@section('ContainerGlobal')


<div class="container" style="margin-top: 115px;">
     <h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #dbf8d0; 
    ">Listado de Reservas </h2>

<style>
     body {
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}
    .form-container {
        max-width: 900px;
        margin: 30px auto;
        background: rgba(247, 247, 247, 0.69);
        padding: 25px 30px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,.08);
        font-family: Arial, sans-serif;
    }

    .form-title {
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #1f2937;
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 10px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    label {
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 6px;
        color: #374151;
    }

    input, textarea {
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color .2s, box-shadow .2s;
    }

    textarea {
        resize: vertical;
        min-height: 120px;
    }

    input:focus, textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.15);
    }

    .image-group {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .actions {
        margin-top: 30px;
        display: flex;
        justify-content: flex-end;
        gap: 15px;
    }

    .btn {
        padding: 10px 22px;
        font-size: 14px;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-primary {
        background-color: #2563eb;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: #1d4ed8;
    }

    .btn-secondary {
        background-color: #e5e7eb;
        color: #374151;
    }

    .btn-secondary:hover {
        background-color: #d1d5db;
    }
</style>
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-container">


<div class="container mt-5" style="margin-top:115px; max-width:700px">
    <h3>📅 Reservas de Salas</h3>

    <a href="{{ route('reservas.create') }}" class="btn btn-success mb-3">
        ➕ Nueva Reserva
    </a>

    {{-- BUSCADOR --}}
<div class="mb-3">
    <input type="text"
           id="buscadorReservas"
           class="form-control buscador-reservas"
           placeholder="🔍 Buscar por sala, usuario, fecha o estado...">
</div>

<div class="table-responsive">
<table class="table table-bordered table-reservas">
    <thead>
        <tr>
            <th>Sala</th>
            <th>Fecha</th>
            <th>Horario</th>
            <th>Usuario</th>
            <th>Estado</th>
            <th>Acción</th>
            <th>Atendido por</th>
            <th>Ver Detalle</th>
        </tr>
    </thead>
    <tbody id="tablaReservas">
        @foreach($reservas as $r)
        <tr>
            <td>{{ $r->sala->nombre }}</td>
            <td>{{ $r->fecha }}</td>
            <td>{{ $r->hora_inicio }} - {{ $r->hora_fin }}</td>
            <td>{{ $r->user->name }}</td>

            {{-- ESTADO --}}
            <td>
                @if($r->estado === 'pendiente')
                    <span class="badge bg-warning text-dark">Pendiente</span>
                @elseif($r->estado === 'en_curso')
                    <span class="badge bg-primary">En curso</span>
                @elseif($r->estado === 'finalizada')
                    <span class="badge bg-success">Finalizada</span>
                @else
                    <span class="badge bg-secondary">{{ $r->estado }}</span>
                @endif
            </td>
            

            {{-- ACCIONES --}}
            <td>
                @if($r->estado === 'pendiente' && !$r->atendida)
                    <a href="{{ route('reservas.atender', $r) }}"
                       class="btn btn-sm btn-atender">
                        🛠 Atender
                    </a>
                @endif

                @if($r->atendida)
                    <span class="badge bg-success">Atendida</span>
                @endif
            </td>

            {{-- ATENDIDO POR --}}
            <td>
                @if($r->atendida)
                    {{ $r->atendidoPor->name ?? '—' }}
                @else
                    <span class="text-muted">Aún no atendida</span>
                @endif
            </td>
            <td>
                <a href="{{ route('reservas.show', $r) }}"
                class="btn btn-sm btn-outline-success">
                👁 Ver
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<a href="{{ route('eventos.home') }}" class="btn btn-secondary w-100">Terminar</a>
</div>

{{-- ESTILOS --}}
<style>
/* ===== BUSCADOR ===== */
.buscador-reservas{
    border-radius: 8px;
    border: 2px solid #1b5e20;
    padding: 10px;
    font-weight: 500;
}

/* ===== TABLA ===== */
.table-reservas{
    background: #ffffff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 20px rgba(0,0,0,.08);
}

.table-reservas thead{
    background: linear-gradient(135deg, #1b5e20, #2e7d32);
    color: #fff;
}

.table-reservas thead th{
    text-align: center;
    vertical-align: middle;
    font-weight: 700;
}

.table-reservas tbody td{
    vertical-align: middle;
    text-align: center;
}

.table-reservas tbody tr{
    transition: background .2s ease;
}

.table-reservas tbody tr:hover{
    background: #e8f5e9;
}

/* ===== BOTÓN ATENDER ===== */
.btn-atender{
    background: #2e7d32;
    color: #fff;
    border-radius: 20px;
    padding: 4px 12px;
    font-weight: 600;
    border: none;
}

.btn-atender:hover{
    background: #1b5e20;
    color: #fff;
}
</style>

{{-- BUSCADOR PREDICTIVO --}}
<script>
document.getElementById('buscadorReservas').addEventListener('keyup', function () {
    let filtro = this.value.toLowerCase();
    let filas = document.querySelectorAll('#tablaReservas tr');

    filas.forEach(function (fila) {
        let textoFila = fila.innerText.toLowerCase();
        fila.style.display = textoFila.includes(filtro) ? '' : 'none';
    });
});
</script>
</div>
</div>

</div>
@endsection

