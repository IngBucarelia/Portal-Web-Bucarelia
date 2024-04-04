@extends('layouts.plantilla')



@section('titulo', 'POLÍTICAS')

@section('ContainerGlobal')
<div class="conten_img_portadas">
    <div class="img_portada ">
        <video autoplay muted>
            <source src="{{ asset('storage/img/portada_politicas.mp4') }}" type="video/mp4">
           
        </video>
    </div>
</div>
@include('components.barra-de-contacto')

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
            <h3>Sostenibilidad</h3>
            <div class="face front">
                <a href="{{ route('verpdf', ['nombre' => 'Politica_Sostenibilidad.pdf']) }}">
                    <img src="{{ asset('storage/img/img_politicas/img_sostenibilidad.png') }}" alt="Tratamiento de datos">
                    <div class="overlay" style="display: none;">
                        <i class="fas fa-plus"></i> 
                    </div>
                </a>
                
            </div>
        </div>
       

        <div class="card1" onmouseover="mostrarIcono(this)" onmouseout="ocultarIcono(this)">
            <h3>Seguridad vial</h3>
            <div class="face front">
                <a href="{{ route('verpdf', ['nombre' => 'SeguridadVial.pdf']) }}">
                    <img src="{{ asset('storage/img/img_politicas/img_SeguridadVial.png') }}" alt="Seguridad vial">
                    <div class="overlay" style="display: none;">
                        <i class="fas fa-plus"></i> 
                    </div>
                </a>
                
            </div>
        </div>

        <div class="card1" onmouseover="mostrarIcono(this)" onmouseout="ocultarIcono(this)">
            <h3>SST</h3>
            <div class="face front">
                <a href="{{ route('verpdf', ['nombre' => 'sst.pdf']) }}">
                    <img src="{{ asset('storage/img/img_politicas/img_sst.png') }}" alt="Salud en el trabajo">
                    <div class="overlay" style="display: none;">
                        <i class="fas fa-plus"></i> 
                    </div>
                </a>
                
            </div>
        </div>

        <div class="card1" onmouseover="mostrarIcono(this)" onmouseout="ocultarIcono(this)">
            <h3>No Consumo Drogas y Alcohol</h3>
            <div class="face front">
                <a href="{{ route('verpdf', ['nombre' => 'DrogaAlcohol.pdf']) }}">
                    <img src="{{ asset('storage/img/img_politicas/img_drogaAlcohol.png') }}" alt="Drogas y Alcohol">
                    <div class="overlay" style="display: none;">
                        <i class="fas fa-plus"></i> 
                    </div>
                </a>
                
            </div>
        </div>

        <div class="card1" onmouseover="mostrarIcono(this)" onmouseout="ocultarIcono(this)">
            <h3>No Al Consumo De Tabaco y Cigarrillo</h3>
            <div class="face front">
                <a href="{{ route('verpdf', ['nombre' => 'TabacoCigarrillo.pdf']) }}">
                    <img src="{{ asset('storage/img/img_politicas/img_tabaco.png') }}" alt="Tabaco y cigarrillo">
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