@extends('layouts.plantilla')

@section('meta_description', 'Inf��rmate con nosotros en nuestra secci��n de noticias Bucarelia')
@section('titulo','Bucarelia-Noticias')

@section('ContainerGlobal')
@inject('user', 'App\Models\User')
@php
    use Carbon\Carbon;
    $mesActual = Carbon::now()->format('Y-m');
@endphp



<div class="conten_noticias" style="margin-top: -20px">
    <h1 style="text-align: center; 
    font-family: Arial rgb(193, 246, 21); 
    font-weight: bold; 
    font-size: 60px; 
    color: #304e26; 
   ">Noticias Bucarelia</h1>

    @if(Auth::user() && Auth::user()->is_admin)
    <center>
        <a class="btn btn-primary rounded-4 py-2 px-4" href="{{ route('registrar_noticia') }}">
            Agregar nueva noticia
        </a>
    </center>
    @endif

    <div class="accordion" id="accordionNoticias">
        @foreach ($noticias as $mes => $noticiasMes)
            @php
                $mesNombre = Carbon::parse($mes . '-01')->translatedFormat('F Y'); // Nombre del mes en espa�0�9ol
                $isOpen = ($mes === $mesActual); // Verdadero si es el mes actual
            @endphp

            <div class="accordion-item" style="margin-left: 20px;margin-left: 40px" >
                <h2 class="accordion-header" id="heading{{ $mes }}">
                    <button  style="text-align: center; 
                    font-family: Arial rgb(209, 228, 7); 
                    font-weight: bold; 
                    font-size: 20px; 
                    color: #141514; 
                    " class="accordion-button {{ $isOpen ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $mes }}" aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-controls="collapse{{ $mes }}">
                        {{ $mesNombre }}
                    </button>
                </h2>
                <div style="margin-top:-130px " id="collapse{{ $mes }}" class="accordion-collapse collapse {{ $isOpen ? 'show' : '' }}" aria-labelledby="heading{{ $mes }}" data-bs-parent="#accordionNoticias">
                    <div class="accordion-body">
                        <div class="row">
                            @foreach ($noticiasMes as $noti)
                                <div class="col-md-4 mb-4">
                                    <div class="card">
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
                                                            <img src="{{ asset('storage/' . $foto) }}" class="d-block w-100" style="height: 250px; object-fit: cover;" alt="{{ $noti->titulo }}">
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
                                            <img src="{{ asset('storage/img/default.jpg') }}" class="d-block w-100" style="height: 250px; object-fit: cover;" alt="Imagen no disponible">
                                        @endif

                                        <div class="card-body">
                                            <p>{{ $noti->descripcion }}</p>
                                        </div>

                                        <div class="card-footer text-center">
                                            <a class="btn btn-success" href="{{ route('detalle_noticia', $noti->id) }}">Ver mas</a>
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
        @include('components.barra-de-contacto')

    </div>

    @if (session()->has('alerta'))
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            alert('{{ session('alerta') }}');
        });
    </script>
    @endif

    <script>
         document.addEventListener("DOMContentLoaded", function () {
        let acordeones = document.querySelectorAll('.accordion-collapse');

        // Asegurar que solo el primer acorde��n o el del mes actual est�� abierto
        let abierto = false;
        acordeones.forEach((acordeon, index) => {
            if (index === 0 || acordeon.id === "collapse{{ $mesActual }}") {
                acordeon.classList.add("show");
                abierto = true;
            } else {
                acordeon.classList.remove("show");
            }
        });

        // Agregar evento para cerrar los dem��s acordeones cuando se abre uno nuevo
        acordeones.forEach(acordeon => {
            acordeon.addEventListener("shown.bs.collapse", function () {
                acordeones.forEach(c => {
                    if (c !== acordeon) {
                        let collapseInstance = bootstrap.Collapse.getInstance(c);
                        if (collapseInstance) {
                            collapseInstance.hide();
                        }
                    }
                });
            });
        });
        
        document.addEventListener("DOMContentLoaded", function () {
    let acordeonButtons = document.querySelectorAll(".accordion-button");
    
    acordeonButtons.forEach(button => {
        button.addEventListener("click", function () {
            let target = document.querySelector(this.getAttribute("data-bs-target"));
            if (target.classList.contains("show")) {
                let collapseInstance = bootstrap.Collapse.getInstance(target);
                collapseInstance.hide();
            }
        });
    });

    // Ajustar la altura de todas las tarjetas al mayor tama�0�9o encontrado
    let tarjetas = document.querySelectorAll(".card");
    let maxAltura = 0;

    tarjetas.forEach(tarjeta => {
        let altura = tarjeta.offsetHeight;
        if (altura > maxAltura) {
            maxAltura = altura;
        }
    });

    tarjetas.forEach(tarjeta => {
        tarjeta.style.minHeight = maxAltura + "px";
    });
});

    });
    </script>
    <style>
        .accordion-button:not(.collapsed) {
    background-color: #26552d !important; /* Color de fondo verde */
    color: white !important; /* Color del texto en blanco para contraste */
    border-color: green !important; /* Borde del mismo color */
}

    </style>
</div>

@endsection
