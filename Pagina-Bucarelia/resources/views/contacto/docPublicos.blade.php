@extends('layouts.plantilla')



@section('titulo', 'DOCUMENTOS PUBLICOS')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_doc_publico.jpg') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')
<div class="conten_P_corporativas">
    <br>
    <br>
    <br>
    <br>
    
    <h1>Documentos al publico</h1>
    <div class="cards-container">
        <div class="card1" onmouseover="mostrarIcono(this)" onmouseout="ocultarIcono(this)">
            <h3>documento1</h3>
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
            <h3>documento2</h3>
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
            <h3>documento3</h3>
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
            <h3>documento4</h3>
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
            <h3>documento5</h3>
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
            <h3>documento6</h3>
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
            <h3>documento7</h3>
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