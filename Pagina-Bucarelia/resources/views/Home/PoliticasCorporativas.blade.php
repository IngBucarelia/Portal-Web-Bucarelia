@extends('layouts.plantilla')



@section('titulo', 'POLÍTICAS')

@section('ContainerGlobal')
<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_his.png') }}" alt="Historia bucarelia">
    
    </div>
</div>


<div class="conten_P_corporativas">
    <div class="cards-container">
        <div class="card1" onmouseover="mostrarIcono(this)" onmouseout="ocultarIcono(this)">
            <h3>Tratamiento de datos</h3>
            <div class="face front">
                <a href="{{ route('verpdf', ['nombre' => 'TratamientoDatos.pdf']) }}">
                    <img src="{{ asset('storage/img/img_politicas/img_tratamiento_datos.png') }}" alt="Tratamiento de datos">
                    <div class="overlay" style="display: none;">
                        <i class="fas fa-plus"></i> 
                    </div>
                </a>
                
            </div>
        </div>
        
        <div class="card1" onmouseover="mostrarIcono(this)" onmouseout="ocultarIcono(this)">
            <h3>Confiablilidad</h3>
            <div class="face front">
                <a href="{{ route('verpdf', ['nombre' => 'politica.pdf']) }}">
                    <img src="{{ asset('storage/img/img_politicas/img_confiabilidad.png') }}" alt="Confiabilidad">
                    <div class="overlay" style="display: none;">
                        <i class="fas fa-plus"></i> 
                    </div>
                </a>
            </div>
        </div>
        
        <div class="card1" onmouseover="mostrarIcono(this)" onmouseout="ocultarIcono(this)">
            <h3>Tratamiento de datos</h3>
            <div class="face front">
                <a href="{{ route('verpdf', ['nombre' => 'TratamientoDatos.pdf']) }}">
                    <img src="{{ asset('storage/img/img_politicas/img_tratamiento_datos.png') }}" alt="Tratamiento de datos">
                    <div class="overlay" style="display: none;">
                        <i class="fas fa-plus"></i> 
                    </div>
                </a>
                
            </div>
        </div>
        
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