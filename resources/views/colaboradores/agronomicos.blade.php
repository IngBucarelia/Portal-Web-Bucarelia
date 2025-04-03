@extends('layouts.plantilla')

@section('meta_description', 'Nuestros trabajadores agronomos son los mejores de palmas de aciete que bucarelia puede tener')

@section('titulo', 'Bucarelia-documentos-agron®Æmicos')

@section('ContainerGlobal')
<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_colaboradores.png') }}" alt="portada de colaboradores">
    </div>
</div>
@include('components.barra-de-contacto')

<div class="conten_P_corporativas">
    <div class="cards-container">
        @foreach ($doc as $do )
            
        @if ($do->area_del_documento == 'Agron√≥mico')
        <div class="card1" onmouseover="mostrarIcono(this)" onmouseout="ocultarIcono(this)">
            <h3>{{$do->titulo}}</h3>
            <div class="face front">
    
                <a href="{{ route('verpdf',$do->nombre_doc)}}">
                    <img src="{{ asset('storage/'.$do->pantallazo) }}" alt="pantallazos de tratamiento de datos">
                    <div class="overlay" style="display: none;">
                        <i class="fas fa-plus"></i> 
                    </div>
                </a>
                
            </div>
        </div>
        @endif
        @endforeach
        
        <script defer>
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