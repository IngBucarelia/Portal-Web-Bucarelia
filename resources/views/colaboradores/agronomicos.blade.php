@extends('layouts.plantilla')



@section('titulo', 'Bucarelia-POLÍTICAS')

@section('ContainerGlobal')
<div class="conten_img_portadas">
    <div class="img_portada ">
        <video autoplay muted>
            <source src="{{ asset('storage/img/portada_colaboradores.png') }}" type="video/mp4">
           
        </video>
    </div>
</div>
@include('components.barra-de-contacto')

<div class="conten_P_corporativas">
    <div class="cards-container">
        @foreach ($doc as $do )
            
        @if ($do->area_del_documento == 'Agronómico')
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