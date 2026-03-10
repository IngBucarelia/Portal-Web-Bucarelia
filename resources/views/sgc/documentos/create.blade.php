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
    color: #193b0c; ">Cargar Documento SGC</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    
        <form method="POST" action="{{ route('sgc.documentos.store') }}" enctype="multipart/form-data">
        @csrf
            <input type="text"
       name="codigo"
       class="form-control mb-2"
       placeholder="Código del documento (ej: SGC-PR-001)"
       required>

        <input
            type="text"
            name="titulo"
            class="form-control"
            placeholder="Título del documento"
            required
        >

        <textarea name="descripcion" id="" cols="30" rows="10"></textarea>


        <select name="proceso_id" class="form-control">
            <option value="">Transversal</option>
            @foreach($procesos as $p)
                <option value="{{ $p->id }}">{{ $p->nombre }}</option>
            @endforeach
        </select>

        <label>
            <input type="checkbox" id="transversal" name="transversal"> Documento Transversal
        </label>

        <input type="file" name="archivo" class="form-control">

       <br><br><h5>Roles permitidos</h5><br>

        <div class="row" style="margin-top:-5px">
            @foreach($roles as $r)
                <div class="col-md-3">
                    <label>
                        <input type="checkbox" class="rol-check" name="roles[]" value="{{ $r->id }}">
                        {{ $r->nombre }}
                    </label>
                </div>
            @endforeach
        </div><br>

        <button class="btn btn-success">Guardar</button>
        </form>
<script>
document.getElementById('transversal').addEventListener('change', function() {

    let roles = document.querySelectorAll('.rol-check');

    roles.forEach(function(rol){
        rol.checked = document.getElementById('transversal').checked;
    });

});
</script>
    </div>
@endsection