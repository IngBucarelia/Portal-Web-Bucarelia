@extends('layouts.plantilla')

@section('ContainerGlobal')
<div class="container mt-4">
    <h1 class="text-center" style="background-color: #e4eee0b0">
        <h1 style="margin-top: 120px;text-align: center; 
        font-family: Tahoma  Black; 
        font-weight: bold; 
        font-size: 70px; 
        color: #185504; 
        text-shadow: -1px 0 #f6f3f3, 0 5px #e2daab, 1px 0 #e2daab, 0 -1px #f5f0f0;">Documentos al Público</h1>
        <meta charset="UTF-8">

<h3>A continuaci&oacute;n encontrar&aacute; un listado de los Documentos P&uacute;blicos</h3><br>
    
    <div class="accordion" id="documentosAccordion">
        @foreach ($documentos as $index => $documento)
            <div class="accordion-item">
               <h2 class="accordion-header" id="heading{{ $index }}" style="background-color: #185504; color: white;">
    <button class="accordion-button text-white" type="button" data-bs-toggle="collapse" 
        data-bs-target="#collapse{{ $index }}" aria-expanded="true" 
        aria-controls="collapse{{ $index }}" style="background: #004d00; color: white;">
        <h4>{{ $documento->titulo }}</h4>
    </button>
</h2>

                <div id="collapse{{ $index }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $index }}" data-bs-parent="#documentosAccordion">
                    <div class="accordion-body">
                        <p>{{ $documento->descripcion }}</p>
                        <!-- Previsualización del PDF -->
                        <iframe src="{{ asset($documento->archivo) }}" width="100%" height="400px"></iframe>
                        <!-- Botón para descargar -->
                        <a href="{{ asset($documento->archivo) }}" class="btn btn-primary mt-2" download>Descargar PDF</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>



<style>
    body {
        background-color: #e8f5e9; /* Fondo verde claro */
        font-family: 'Arial', sans-serif;
    }

    .container {
        max-width: 900px;
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        margin-top: 30px;
        margin-bottom: 30px;
    }

    h1 {
        color: white; /* Verde oscuro */
        font-weight: bold;
    }

    .list-group-item {
        background: #f1f8e9;
        border-radius: 5px;
        margin-bottom: 10px;
        padding: 20px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .btn-primary {
        background: #1ee51e;
        border: none;
    }

    .btn-success {
        background: #43a047;
        border: none;
    }
</style>
@endsection
