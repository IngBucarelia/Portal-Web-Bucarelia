@extends('layouts.plantilla')

@section('meta_description', 'Infórmate con nosotros en nuestra sección de noticias Bucarelia')
@section('titulo','Bucarelia-Noticias')

@section('ContainerGlobal')
@inject('user', 'App\Models\User')
@php
    use Carbon\Carbon;
    $mesActual = Carbon::now()->format('Y-m');
@endphp

<style>
    body{
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
  }
    /* Estilos base (Mobile First) */
    .conten_noticias {
        width: 95%;
        margin: 20px auto 0;
        padding: 10px;
        font-family: 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
        background-color: #26552d3b
    }
    
    .titulo-principal {
        text-align: center;
        font-family: Arial, sans-serif;
        font-weight: bold;
        color: #304e26;
        margin-bottom: 20px;
    }
    
    .btn-agregar {
        margin: 20px auto;
        display: block;
        width: fit-content;
    }
    
    .accordion-item {
        margin: 10px 0;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .accordion-button {
        font-weight: bold;
        color: #141514;
        background-color: #1e51107b;
    }
    
    .accordion-button:not(.collapsed) {
        background-color: #26552d !important;
        color: white !important;
    }
    
    .card {
        margin-bottom: 20px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
    }
    
    .card-header {
        background-color: #f8f9fa;
        padding: 15px;
    }
    
    .card-header h5 {
        margin: 0;
        font-weight: bold;
    }
    
    .carousel-inner img {
        height: 200px;
        object-fit: cover;
    }
    
    .card-body {
        padding: 15px;
    }
    
    .card-footer {
        background-color: #f8f9fa;
        padding: 15px;
        display: flex;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    /* Tablet (768px en adelante) */
    @media (min-width: 768px) {
        .conten_noticias {
            width: 90%;
            padding: 20px;
        }
        
        .titulo-principal {
            font-size: 3rem;
        }
        
        .card {
            margin-bottom: 25px;
        }
        
        .carousel-inner img {
            height: 250px;
        }
        
        .card-footer {
            gap: 15px;
        }
    }
    
    /* Pantallas medianas (992px en adelante) */
    @media (min-width: 992px) {
        .titulo-principal {
            font-size: 3.5rem;
            margin-bottom: 30px;
        }
        
        .card {
            margin-bottom: 30px;
        }
        
        .carousel-inner img {
            height: 300px;
        }
    }
    
    /* Pantallas grandes (1200px en adelante) */
    @media (min-width: 1200px) {
        .conten_noticias {
            max-width: 1200px;
        }
        
        .titulo-principal {
            font-size: 4rem;
        }
    }
    
    /* Ajustes para móviles pequeños (menos de 400px) */
    @media (max-width: 400px) {
        .titulo-principal {
            font-size: 2rem;
        }
        
        .card-footer {
            flex-direction: column;
            align-items: center;
        }
        
        .card-footer .btn {
            width: 100%;
            margin-bottom: 5px;
        }
    }
</style>

<div class="conten_noticias">
    <h1 class="titulo-principal" style="color:#dbf8d0">Noticias Bucarelia</h1>

    @if(Auth::user() && Auth::user()->is_admin)
    <center>
        <a class="btn btn-primary rounded-4 py-2 px-4 btn-agregar" href="{{ route('registrar_noticia') }}">
            Agregar nueva noticia
        </a>
    </center>
    @endif

    <div class="accordion" id="accordionNoticias">
        @foreach ($noticias as $mes => $noticiasMes)
            @php
                $mesNombre = Carbon::parse($mes . '-01')->translatedFormat('F Y');
                $isOpen = ($mes === $mesActual);
            @endphp

            <div class="accordion-item">
                <h2 class="accordion-header" id="heading{{ $mes }}">
                    <button class="accordion-button {{ $isOpen ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $mes }}" aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-controls="collapse{{ $mes }}">
                        {{ $mesNombre }}
                    </button>
                </h2>
                <div id="collapse{{ $mes }}" class="accordion-collapse collapse {{ $isOpen ? 'show' : '' }}" aria-labelledby="heading{{ $mes }}" data-bs-parent="#accordionNoticias">
                    <div class="accordion-body">
                        <div class="row">
                            @foreach ($noticiasMes as $noti)
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100">
                                        <div class="card-header text-center">
                                            <h5>{{ $noti->titulo }}</h5>
                                        </div>

                                        @php
                                            $imagenes = json_decode($noti->foto_noticia, true);
                                        @endphp

                                        @if(is_array($imagenes) && !empty($imagenes))
                                            <div id="carousel{{$noti->id}}" class="carousel slide" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    @foreach ($imagenes as $index => $foto)
                                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                            <img src="{{ asset('storage/' . $foto) }}" class="d-block w-100" alt="{{ $noti->titulo }}">
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button class="carousel-control-prev" type="button" data-bs-target="#carousel{{$noti->id}}" data-bs-slide="prev">
                                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Previous</span>
                                                </button>
                                                <button class="carousel-control-next" type="button" data-bs-target="#carousel{{$noti->id}}" data-bs-slide="next">
                                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                    <span class="visually-hidden">Next</span>
                                                </button>
                                            </div>
                                        @else
                                            <img src="{{ asset('storage/img/default.jpg') }}" class="d-block w-100" alt="Imagen no disponible">
                                        @endif

                                        <div class="card-body" style=" text-align: justify;">
                                            <p>{{ $noti->descripcion }}</p>
                                        </div>

                                        <div class="card-footer text-center">
                                            <a class="btn btn-success" href="{{ route('detalle_noticia', $noti->id) }}">Ver más</a>
                                            @if(Auth::user() && Auth::user()->is_admin)
                                                <a class="btn btn-danger" href="{{ route('eliminar_noticia', $noti->id) }}">Eliminar</a>
                                                <a class="btn btn-primary" href="{{ route('actualizar_noticia', $noti->id) }}">Actualizar</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @include('components.barra-de-contacto')

    @if (session()->has('alerta'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            alert('{{ session('alerta') }}');
        });
    </script>
    @endif

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Asegurar que solo el acordeón del mes actual esté abierto
            let acordeones = document.querySelectorAll('.accordion-collapse');
            
            acordeones.forEach(acordeon => {
                if (acordeon.id !== "collapse{{ $mesActual }}") {
                    let collapseInstance = new bootstrap.Collapse(acordeon, {
                        toggle: false
                    });
                    collapseInstance.hide();
                }
            });
            
            // Ajustar altura de las tarjetas para que coincidan en cada fila
            function ajustarAlturasTarjetas() {
                let filas = document.querySelectorAll('.accordion-body .row');
                
                filas.forEach(fila => {
                    let tarjetas = fila.querySelectorAll('.card');
                    let maxAltura = 0;
                    
                    tarjetas.forEach(tarjeta => {
                        tarjeta.style.height = 'auto'; // Resetear altura
                        if (tarjeta.offsetHeight > maxAltura) {
                            maxAltura = tarjeta.offsetHeight;
                        }
                    });
                    
                    tarjetas.forEach(tarjeta => {
                        tarjeta.style.height = maxAltura + 'px';
                    });
                });
            }
            
            // Ejecutar al cargar y cuando cambie el tamaño de la pantalla
            ajustarAlturasTarjetas();
            window.addEventListener('resize', ajustarAlturasTarjetas);
        });
    </script>
</div>

@endsection