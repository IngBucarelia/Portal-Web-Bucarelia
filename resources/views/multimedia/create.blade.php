@extends('layouts.plantilla')
@section('ContainerGlobal')


    <div class="container" style="margin-top: 115px;margin-bottom:-70px">
        <h2 style="text-align: center; 
        font-family: Arial Black; 
        font-weight: bold; 
        font-size: 60px; 
        color: #dbf8d0; 
        ">Crear Nuevo Recursos Multimedia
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

    <h3>Subir recurso multimedia</h3><br>
<ul class="mb-0">
            <li><strong>Formatos permitidos:</strong> Videos (MP4, MOV, AVI) e Im&aacute;genes (JPG, PNG).</li>
            <li><strong>Tama&ntilde;o m&aacute;ximo:</strong> 500 MB por archivo.</li>
            <li><strong>Recomendaci&oacute;n:</strong> Si el video es muy pesado, debes tener una conexi&oacute;n estable a internet.</li>
        </ul><br>
        <form method="POST"
    action="{{ route('multimedias.store') }}"
    enctype="multipart/form-data"
    id="formMultimedia">

    @csrf

    {{-- Área de Alertas --}}
    <div id="alertContainer"></div>

    <div class="mb-3">
        <label>T&iacute;tulo</label>
        <input type="text" name="titulo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Descripci&oacute;n</label>
        <textarea name="descripcion" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Archivo (Video o Imagen)</label>
        <input type="file" name="archivo" class="form-control" required id="inputArchivo">
        <small class="text-muted">M&aacute;ximo 500MB</small>
    </div>

    <button type="submit" class="btn btn-primary" id="btnGuardar">
        <span id="btnText">Guardar</span>
        <span id="btnLoader" style="display: none;">
            <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
            Subiendo archivo...
        </span>
    </button>
</form>
<div class="modal fade" id="modalCarga" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-5">
            <div class="spinner-border text-primary mx-auto mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
            <h4 class="fw-bold">Subiendo archivo...</h4>
            <p class="text-muted">Por favor, no cierre la ventana ni recargue la p&aacutegina. Esto puede tardar varios minutos dependiendo del tamaño del video.</p>
        </div>
    </div>
</div>

<script>
document.getElementById('formMultimedia').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('inputArchivo');
    
    if (fileInput.files.length > 0) {
        const fileSize = fileInput.files[0].size / 1024 / 1024; // MB
        
        // Validación en JS para no intentar subir algo de más de 500MB
        if (fileSize > 500) {
            e.preventDefault();
            alert("El archivo es demasiado pesado (" + fileSize.toFixed(2) + "MB). El límite es 500MB.");
            return;
        }

        // Si todo está bien, mostramos el modal de Bootstrap
        var myModal = new bootstrap.Modal(document.getElementById('modalCarga'));
        myModal.show();
    }
});
</script>
<script>
document.getElementById('formMultimedia').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('inputArchivo');
    const btnGuardar = document.getElementById('btnGuardar');
    const btnText = document.getElementById('btnText');
    const btnLoader = document.getElementById('btnLoader');
    const alertContainer = document.getElementById('alertContainer');

    // Validar tamaño en el cliente antes de subir (50MB)
    if (fileInput.files.length > 0) {
        const fileSize = fileInput.files[0].size / 1024 / 1024; // en MB
        if (fileSize > 500) {
            e.preventDefault();
            alertContainer.innerHTML = `
                <div class="alert alert-danger alert-dismissible fade show">
                    <strong>¡Error!</strong> El archivo pesa ${fileSize.toFixed(2)}MB. El límite es 50MB.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>`;
            return;
        }
    }

    // Mostrar Loader
    btnGuardar.disabled = true;
    btnText.style.display = 'none';
    btnLoader.style.display = 'inline-block';
});
</script><br><br>
        <a href="{{ route('multimedias.index') }}" class="btn btn-secondary">Volver</a>
    </div>
    
    </div>

@endsection