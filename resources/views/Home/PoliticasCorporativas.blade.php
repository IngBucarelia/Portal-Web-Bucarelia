@extends('layouts.plantilla')

@section('meta_description', 'Pensamos en nuestra gente, por ello nuestras políticas están pensadas en nuestros colaboradores y público objetivo')
@section('titulo', 'Bucarelia - Políticas Corporativas')

@section('ContainerGlobal')


<style>
    /* Tablet (768px en adelante) */
    @media (max-width: 768px) {
        .img_portada img {
        width: 100%;
        height: 300px;
        object-fit: contain;
        margin-bottom:-150px;
    }
    }
</style>
<div class="conten_img_portadas">
    <div class="img_portada">
       
            <img src="{{ asset('storage/img/portada_politicas.jpg') }}" class="d-block" alt="politicas corporativas">
        
    </div>
</div>

<div class="conten_P_corporativas">
    <div class="accordion custom-accordion" id="accordionPoliticas">
        @foreach ($doc as $key => $do)
            @if ($do->area_del_documento == 'Politicas')
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading{{ $key }}">
                    <button class="accordion-button collapsed custom-accordion-button" type="button" 
                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $key }}" 
                        aria-expanded="false" aria-controls="collapse{{ $key }}">
                        {{ $do->titulo }}
                    </button>
                </h2>
                <div id="collapse{{ $key }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $key }}" data-bs-parent="#accordionPoliticas">
                    <div class="accordion-body custom-accordion-body">
                        <iframe src="{{ route('verpdf', $do->nombre_doc) }}" width="100%" height="500px"></iframe>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    </div>
</div>@include('components.barra-de-contacto')


<style>
/* Estilos personalizados para el acordeón */
.custom-accordion {
    margin: 20px auto;
    max-width: 800px;
    border-radius: 10px;
    background: #c9e3b9; /* Verde oscuro sólido */
    padding: 15px;
}

/* Estilo del título de cada acordeón */
.custom-accordion-button {
    font-size: 22px;
    font-weight: bold;
    text-align: center;
    background: #004d00; /* Verde oscuro sólido */
    color: #fff;
    transition: all 0.3s ease;
}

/* Hover en los títulos */
.custom-accordion-button:hover {
    background: rgba(255, 255, 0, 0.5); /* Amarillo translúcido */
    color: #000;
}

/* Bordes redondeados en los ítems del acordeón */
.accordion-item {
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 10px;
    border: none;
}

/* Fondo del contenido del acordeón */
.custom-accordion-body {
    background: rgba(255, 255, 255, 0.8); /* Blanco translúcido */
    border-radius: 10px;
    padding: 20px;
}
</style>

@endsection
