@extends('layouts.plantilla')



@section('ContainerGlobal')



<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">



<style>

/* ===============================

   FONDO HOME

================================ */

body.home-bg{

    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');

    background-size: cover;

    background-position: center;

    background-repeat: no-repeat;

    background-attachment: fixed;

    padding-bottom: 60px;

}



/* ===============================

   HERO TIPO CANVA

================================ */

.home-hero{

    background: linear-gradient(135deg, #0f6409, #328b25);

    border-radius: 28px;

    padding: 50px 30px;

    color: #fff;

    text-align: center;

    margin-bottom: 40px;

}



.home-hero h1{

    font-size: 38px;

    font-weight: 700;

    margin-bottom: 15px;

}



.home-hero p{

    font-size: 18px;

    opacity: .9;

}



/* ===============================

   BUSCADOR

================================ */

.home-search{

    max-width: 650px;

    margin: 30px auto 0;

}



.home-search input{

    height: 56px;

    border-radius: 30px;

    padding-left: 25px;

    font-size: 16px;

}



/* ===============================

   ACCIONES RÁPIDAS

================================ */

.quick-actions{

    display: grid;

    grid-template-columns: repeat(auto-fit, minmax(160px,1fr));

    gap: 20px;

    margin-bottom: 50px;

}



.quick-card{

    background:#fff;

    border-radius: 16px;

    padding: 20px;

    text-align: center;

    box-shadow: 0 8px 20px rgba(0,0,0,.08);

    transition:.25s;

    text-decoration:none;

    color:#333;

}



.quick-card:hover{

    transform: translateY(-5px);

    box-shadow: 0 15px 30px rgba(0,0,0,.12);

}



.quick-card i{

    font-size: 34px;

    color:#2575fc;

    margin-bottom: 10px;

}



/* ===============================

   SECCIONES

================================ */

.section-title{

    font-size: 22px;

    font-weight: 700;

    margin-bottom: 20px;

    color:#333;

}



.home-grid{

    display:grid;

    grid-template-columns: repeat(auto-fit,minmax(260px,1fr));

    gap:25px;

}



.home-card{

    background:#fefffe7a;

    border-radius:16px;

    padding:25px;

    box-shadow:0 8px 20px rgba(0,0,0,.08);

}



.home-card h4{

    font-size:18px;

    font-weight:700;

    margin-bottom:15px;

}



.home-card ul{

    list-style:none;

    padding:0;

    margin:0;

}



.home-card ul li{

    margin-bottom:10px;

}



.home-card ul li a{

    text-decoration:none;

    color:#555;

    font-weight:500;

}



.home-card ul li a:hover{

    color:#2575fc;

}

</style>



<script>

document.addEventListener('DOMContentLoaded',()=>{

    document.body.classList.add('home-bg');

});

</script>



<div class="container" style="margin-top:115px;background-color:rgba(251, 247, 241, 0.678); border-radius:35px;padding:30px">



    {{-- HERO --}}

    <div class="home-hero" style="background-color: rgb(5, 73, 5) !important">

        <h1>Intranet Corporativa Palmas Oleaginosas Bucarelia SAS</h1>

        <p>¿Qué deseas gestionar hoy?</p>

        



    </div>



    {{-- ACCIONES RÁPIDAS --}}

    <div class="quick-actions">

        <a href="{{ route('noticias') }}" class="quick-card">

            <i class="bi bi-newspaper"></i>

            <div>Noticias</div>

        </a>



        <a href="{{ route('boletines.index') }}" class="quick-card">

            <i class="bi bi-file-earmark-pdf"></i>

            <div>Boletines</div>

        </a>



        <a href="{{ route('eventos.index') }}" class="quick-card">

            <i class="bi bi-calendar-event"></i>

            <div>Eventos</div>

        </a>



        <a href="{{ route('consultaDoc') }}" class="quick-card">

            <i class="bi bi-folder2-open"></i>

            <div>Documentos</div>

        </a>



        <a href="{{ route('cumpleanos.index') }}" class="quick-card">

            <i class="bi bi-balloon"></i>

            <div>Cumpleaños</div>

        </a>

    </div>



    {{-- MODULOS --}}

    <div class="section-title">Módulos Administrativos</div>



    <div class="home-grid">



        <div class="home-card">

            <h4>📂 Documentos</h4>

            <ul><li><a href="{{ route('consultaDoc') }}">Ver documentos</a></li>

                @if(auth()->user()->isAdmin())

                <li><a href="{{ route('registrarDocumento','doc') }}">Agregar documentos</a></li>

                <li><a href="{{ route('registrarDocumento','politicas') }}">Agregar políticas</a></li>

                <li><a href="{{ route('admin.powerbi') }}">Power BI</a></li>

                 <li><a href="{{ route('circular.crear') }}">Circulares</a></li>

                @endif

            </ul>

        </div>



        <div class="home-card">

            <h4>📁 Sistema de Gestión de la Calidad</h4>

            <ul>



                <li>

                    <a href="{{ route('sgc.documentos.index') }}">

                        📄 Ver documentos SGC

                    </a>

                </li>

                @if(auth()->user()->isAdmin())

                    <li>

                        <a href="{{ route('sgc.documentos.create') }}">

                            ➕ Cargar documento SGC

                        </a>

                    </li>

                    <li>

                        <a href="{{ route('sgc.descargas.index') }}"

                        class="btn btn-outline-dark position-relative">

                            📥 Historial de descargas

                            @if($contadorDescargas > 0)

                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

                                    {{ $contadorDescargas }}

                                </span>

                            @endif

                        </a>

                    </li>

                    <li>

                        <a href="{{ route('procesos.index') }}">Administrar Procesos</a>

                    </li>

                    @endif





            </ul>

        </div>

        @if(auth()->user()->isAdmin())

        <div class="home-card">

            <h4>🌐 Admin Vistas Público</h4>

                <ul>

                    <li><a href="{{ route('productos.index') }}">Productos</a></li>

                    <li><a href="{{ route('modal.index') }}">Modales</a></li>

                    <li><a href="{{ route('carrusel.index') }}">Sliders</a></li>

                   

                    <li><a href="{{ route('responderPqrs') }}">PQRS</a></li>

                </ul>

        </div>

       

        <div class="home-card">

            <h4>👥 Usuarios</h4>

            <ul>

                <li><a href="{{ route('usuarios.index') }}">Listar</a></li>

                <li><a href="{{ route('usuarios.irinhabilitar') }}">Cambiar Estado a Usuario</a></li>

            </ul>

        </div>



        <div class="home-card">

                <h4>💼 Vacantes Admin</h4>

                <ul>

                    <li><a href="{{ route('vacantes.index') }}">Listado</a></li>

                    @if(auth()->user()->isAdmin())

                    <li><a href="{{ route('vacantes.create') }}">Registrar</a></li>

                    @endif

                     

                        

                    </li>

                </ul>

            </div>

         @endif

        <div class="home-card">

                <h4>🎂 Cumpleaños Admin</h4>

                <ul>

                    <li><a href="{{ route('cumpleanos.index') }}">Listado</a></li>

                    @if(auth()->user()->isAdmin())

                    <li><a href="{{ route('cumpleanos.create') }}">Registrar</a></li>

                    @endif

                    <li><a href="{{ route('cumpleanos.calendario') }}">Calendario</a></li>

                    

                </ul>

            </div>

        

     <div class="home-card">

    <h4>🏢 Reservas de Salas</h4>

        <ul>

            <li><a href="{{ route('reservas.index') }}">Ver reservas</a></li>

            <li><a href="{{ route('reservas.create') }}">Nueva reserva</a></li>

            <li>@if(in_array(auth()->user()->rol_id, [5]) or auth()->user()->is_admin == 1)

                <a href="{{ route('reservas.pendientes') }}" class="btn btn-warning">

                    📋 Reservas Pendientes

                </a>

            @endif

            </li>

            <li>@if(in_array(auth()->user()->rol_id, [10]) or auth()->user()->is_admin == 1)

               

                    <a href="{{ route('reservas.aprobadas') }}" class="btn btn-info">

                        🛠 Reservas Aprobadas

                    </a>

                @endif

            </li>

            @if(auth()->user()->isAdmin())

            <li><a href="{{ route('salas.index') }}">Administrar salas</a></li>

            <li><a href="{{ route('recursos.index') }}">Administrar recursos</a></li>

            @endif

        </ul>

    </div>



    <div class="home-card">

                <h4>📄 Boletines</h4>

                <ul>

                    <li><a href="{{ route('boletines.index') }}">Listado</a></li>

                     @if(auth()->user()->isAdmin())

                    <li><a href="{{ route('boletines.create') }}">Registrar</a></li>

                    @endif

                </ul>

            </div>

     <div class="home-card">       

    <h4><i class="bi bi-calendar-event"></i> Zona de Eventos</h4>

        <ul>

            <li><a href="{{ route('eventos.index') }}">Ver Eventos</a></li>

            @if(auth()->user()->isAdmin())

            <li><a href="{{ route('eventos.create') }}">Registrar Evento</a></li>

            @endif

            <li><a href="{{ route('eventos.calendario') }}">Ver Calendario</a></li>

            <li><a href="{{ route('eventos.feed') }}">Muro de Eventos</a></li>

            

        </ul>

    </div>

            @if(auth()->user()->isAdmin())

     <div class="home-card">

                <h4>📄 Zona de Roles de Usuario </h4>

                <ul>

                    <li>

                        <a href="{{ route('seguridad.roles.index') }}">

                            <i class="bi bi-shield-lock"></i> Asignación de Roles

                        </a>

                    </li>

                    <li>

                        <a href="{{ route('roles.index') }}">Administrar Roles</a>

                    </li>

                </ul>

            </div>

            @endif



            <div class="home-card">

                <h4>🎬 Zona Multimedia</h4>

                <ul>

                    <li>

                        <a href="{{ route('multimedias.index') }}">

                            <i class="bi bi-collection-play"></i> Biblioteca Multimedia

                        </a>

                    </li>

                    @if(auth()->user()->isAdmin())

                    <li>

                        <a href="{{ route('multimedias.create') }}">

                            <i class="bi bi-upload"></i> Cargar Video o Imagen

                        </a>

                    </li>

                    @endif



                    

                </ul>

            </div>

            





    </div><br><br>

    <div class="section-title">

            Zona de Calendarios 

    </div>

    <div class="quick-actions">

      



      



        <a href="{{ route('eventos.calendario') }}" class="quick-card">

            <i class="bi bi-calendar-event"></i>

            <div>Eventos</div>

        </a>



        



        <a href="{{ route('cumpleanos.calendario') }}" class="quick-card">

            <i class="bi bi-balloon"></i>

            <div>Cumpleaños</div>

        </a>

        <div class="home-card">

            <h4>🎂 Cumpleaños de Hoy</h4>



            @if($cumpleanosHoy->isNotEmpty())

                <ul>

                    @foreach($cumpleanosHoy as $c)

                        <li>

                            <strong>{{ $c->nombre }}</strong><br>

                            <small>{{ $c->cargo }} – {{ $c->area }}</small>

                        </li>

                    @endforeach

                </ul>

            @else

                <div class="text-muted">🎈 No hay cumpleaños hoy</div>

            @endif

        </div>

    </div>

    



</div>



@endsection