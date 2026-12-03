@extends('layouts.admin')
@section('ContainerGlobal')


<div class="container" style="margin-top: 115px;margin-bottom:-70px">
     <h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #dbf8d0; 
    ">Recursos Multimedia
 </h2>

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
        background: #ffffff;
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

    <h3>Recursos Multimedia</h3>
    @if(auth()->user()->tienePermiso('multimedia.manage'))
    <a href="{{ route('multimedias.create') }}" class="btn btn-primary mb-3">
    Subir recurso
    </a>
    @endif

            <input type="text" id="buscador" class="form-control mb-3"
            placeholder="Buscar recurso...">

            <table class="table table-bordered" id="tablaMultimedia">

                <thead>
                    <tr>
                        <th>Titulo</th>
                        <th>Tipo</th>
                        <th>Descargar</th>
                        <th>Descargas</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($multimedia as $m)

                    <tr>

                        <td>{{ $m->titulo }}</td>

                        <td>{{ $m->tipo }}</td>

                       

                        <td>

                        <a href="{{ route('multimedias.descargar',$m->id) }}"
                        class="btn btn-success btn-sm">

                        Descargar

                        </a>

                        </td>

                        <td>{{ $m->descargas }}</td>

                    </tr>

                    @endforeach

                </tbody>
            </table>
            
            <a href="{{ route('eventos.home') }}" class="btn btn-secondary">Terminar</a>
</div>
    </div>

<script>

document.getElementById('buscador').addEventListener('keyup', function(){

let texto = this.value.toLowerCase()

document.querySelectorAll('#tablaMultimedia tbody tr')
.forEach(fila => {

fila.style.display = fila.textContent
.toLowerCase().includes(texto) ? '' : 'none'

})

})

</script>

@endsection