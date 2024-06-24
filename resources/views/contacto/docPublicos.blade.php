@extends('layouts.plantilla')



@section('titulo', 'Bucarelia-DOCUMENTOS PUBLICOS')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_doc_publico.jpg') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')
<div class="conten_P_corporativas">
   
    <h1>Documentos al publico</h1>
    <div class="cards-container">
        @foreach ($doc as $do )
            
        @if ($do->area_del_documento == 'Documentos Publicos')
        <div class="card1" onmouseover="mostrarIcono(this)" onmouseout="ocultarIcono(this)">
            <h3>{{$do->titulo}}</h3>
            <div class="face front">
    
                <a href="{{ route('verpdf',$do->nombre_doc)}}">
                    <img src="{{ asset('storage/'.$do->pantallazo) }}" alt="Tratamiento de datos">
                    <div class="overlay" style="display: none;">
                        <i class="fas fa-plus"></i> 
                    </div>
                </a>
                
            </div>
        </div>
        @endif
        @endforeach
        
        <script>
            function mostrarIcono(elemento) {
                var overlay = elemento.querySelector('.overlay');
                overlay.style.display = 'flex'; // Mostrar el overlay con flexbox
            }
        
            function ocultarIcono(elemento) {
                var overlay = elemento.querySelector('.overlay');
                overlay.style.display = 'none'; // Ocultar el overlay
            }
        </script>
        
        
    </div>

</div>

@endsection