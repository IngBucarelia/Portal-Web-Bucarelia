@extends('layouts.plantilla')
@section('ContainerGlobal')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<div class="container" style="margin-top:115px; background-color:rgba(255, 255, 255, 0.692); padding:20px; border-radius:30px;margin-bottom:-40px">
     <h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #1e480f; 
    ">📥 Historial de Descargas – SGC</h2><br><br>


    <input
    type="text"
    id="buscadorDescargas"
    class="form-control mb-3"
    placeholder="🔍 Buscar por documento, usuario o fecha..."
    >

    <table class="table table-bordered table-hover" id="tablaDescargas">
        <thead class="table-dark">
            <tr>
                <th>Documento</th>
                <th>Usuario</th>
                <th>Fecha descarga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($descargas as $d)
            <tr>
                <td>
                    {{ $d->documento->codigo }} – {{ $d->documento->titulo }}
                </td>
                <td>
                    {{ $d->user->name }} <br>
                    <small class="text-muted">{{ $d->user->email }}</small>
                </td>
                <td>
                    {{ $d->created_at->format('d/m/Y H:i') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <a href="{{ route('eventos.home') }}" class="btn btn-secondary">Terminar</a>

</div>

<style>
     body {
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
}

    .container{
        background-color: rgba(245, 245, 245, 0.804);
        border-radius: 35px;
        padding: 15px;
        align-content: center
    }
</style>
<script>
document.getElementById('buscadorDescargas').addEventListener('keyup', function () {
    const texto = this.value.toLowerCase();
    const filas = document.querySelectorAll('#tablaDescargas tbody tr');

    filas.forEach(fila => {
        const contenido = fila.textContent.toLowerCase();
        fila.style.display = contenido.includes(texto) ? '' : 'none';
    });
});
</script>
@endsection