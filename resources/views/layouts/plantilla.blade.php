<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
<noscript><link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet"></noscript>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
<link href="{{ asset('css/estilos.css') }}" rel="stylesheet" media="screen">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous">
  <meta name="description" content="@yield('meta_description')">
  <meta name="csrf-token" content="{{ csrf_token() }}">
   <link rel="icon" type="image/png" href="{{ asset('storage/img/logo.png') }}" alt="icon titulo">
   <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">




    <title> @yield('titulo')</title>
</head>
<body>

<!--inicio nav -->
@inject('user', 'App\Models\User')

@yield('content')


<nav class="nav-bar">
    <div class="contenlogo">

        <a href="{{route('ini')}}"><img src="{{ asset('storage/img/logo.png') }}" alt="logo"></a>

    </div>


    <ul class="main-nav ">

         @if(!Auth::user())

            <li><a href="{{route('ini')}}">Inicio</a></li>
            <li><span>Nosotros</span>
                <ul>
                    <li> <a href="{{ route('historia') }}">Historia</a></li>
                    <li><a href="{{ route('quienes_somos') }}">Quiénes Somos</a> </li>
                 <!--   <li> <a href="{{ route('equipo') }}">Nuestro Equipo</a></li> -->
                    <li> <a href="{{ route('p_corporativas') }}">Políticas Corporativas</a></li>

                </ul>
            </li>

            <li> <li><a href="{{ route('productos.productoslist') }}">Productos</a>

            </li>

            <li><a href="{{ route('ini-amb') }}">Sostenibilidad</a>
           <!--     <ul>
                    <li> <a href="{{ route('ini-amb') }}">Iniciativas Ambientales</a></li>
                    <li> <a href="{{ route('historia') }}">Certificaciones</a></li>
                    <li> <a href="{{ route('org') }}">Premios</a></li>
                    <li><a href="{{ route('ini') }}">Reconocimientos</a> </li>

                </ul> -->
            </li>


                <li>
                    <span>Colaboradores</span>
                    <ul>

                     <li>

                         <a href="{{ route('login') }}">Consulta Intranet</a></li>
                    </li>

                    <li>

                        <a href="https://applloreda.siesacloud.com" target="blank">Siesa</a>
                    </li>
                    <!--     <li><a href="">Agronómicos</a> </li> -->
                    </ul>



            <li><span>Gestión PQRS</span>
                <ul>
                    <li><a href="{{ route('formpqrs') }}">Formulario de PQRS</a> </li>
                    <li> <a href="{{route('consultaPqrs')}}">Consultar PQRS</a></li>
                    <li> <a href="{{ route('atencionCliente') }}">Política de Atención al Cliente</a></li>
                    <li> <a href="{{ route('gestionPqrs') }}">Proceso de Gestión PQRS</a></li>
                </ul>
            </li>

            <li><span>Noticias</span>
                <ul>
                    <li><a href="{{ route('noticias') }}">Últimas Noticias</a> </li>
                    <li> <a href="{{ route('multimedia') }}">Multimedia</a></li>
                </ul>
            </li>

            <li><span>Contáctenos</span>
                <ul>
                    <li><a href="{{ route('formContacto') }}">Formulario de Contacto</a> </li>
                    <li><a href="{{ route('documentos') }}">Documentos al Público</a></li>

                </ul>
            </li>
            <li><a href="{{ route('trabajeConNosotros') }}" ">Trabaje con Nosotros</a></li>


        @endif

        @if(Auth::user())
        <div class="hidden space-x-8 sm:-my-px sm:ms-10 m-2 sm:flex">
            <li><x-nav-link :href="route('consultaDoc')" :active="request()->routeIs('consultaDoc')">
                {{ __('Inicio') }}
            </x-nav-link></li>
        </div>
        
        @if(Auth::user()->area_de_trabajo == 'Agronómico ing' || Auth::user()->is_admin)
        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
            <x-nav-link href="{{ $powerbi->url ?? '#' }}" target="blank">
                {{ __('Power BI') }}
            </x-nav-link>
        </div>
    @endif
        @if(Auth::user()->is_admin)
        <!--

            <div class="hidden space-x-8 sm:-my-px sm:ms-10 m-2 sm:flex">
            <x-nav-link :href="route('circular.crear')" :active="request()->routeIs('circular.crear')">
                {{ __('circular') }}
            </x-nav-link>
        </div>
        <div class="hidden space-x-8 sm:-my-px sm:ms-10 m-2 sm:flex">
            <x-nav-link :href="route('responderPqrs')" :active="request()->routeIs('responderPqrs')">
                {{ __('PQRS') }}
            </x-nav-link>
        </div>
        <div class="hidden space-x-8 sm:-my-px sm:ms-10 m-2 sm:flex">
            <x-nav-link :href="route('trabajeConNosotros')" :active="request()->routeIs('trabajeConNosotros')">
                {{ __('Vacantes') }}
            </x-nav-link>
        </div>
        <div class="hidden space-x-8 sm:-my-px sm:ms-10 m-2 sm:flex">
            <x-nav-link :href="route('noticias')" :active="request()->routeIs('noticias')">
                {{ __('Noticias') }}
            </x-nav-link>
            <x-dropdown-link :href="route('carrusel.index')" :active="request()->routeIs('carrusel.index')">
                {{ __('Sliders') }}
            </x-dropdown-link>
            <x-dropdown-link :href="route('modal.index')" :active="request()->routeIs('modal.index')">
                {{ __('Modals') }} 
            </x-dropdown-link>
            <x-dropdown-link :href="route('productos.index')" :active="request()->routeIs('productos.index')">
                {{ __('Productos') }} 
            </x-dropdown-link>
            <x-dropdown-link :href="route('productos.index')" :active="request()->routeIs('productos.index')">
                {{ __('Docs') }} 
            </x-dropdown-link>

        -->

        <li><span>Noticias</span>
            <ul>
                <li><a href="{{ route('noticias') }}">Últimas Noticias</a> </li>
                <li> <a href="{{ route('multimedia') }}">Multimedia</a></li>
            </ul>
        </li>
            <li><span>Admin Documentos</span>
                <ul>
                    <li><a href="{{ route('circular.crear') }}">Circular</a> </li>
                    <li> <a href="{{route('responderPqrs')}}"> PQRS</a></li>
                    <li> <a href="{{ route('trabajeConNosotros') }}">Vacantes</a></li>
                    <li> <a href="{{ route('documentos_publicos.index') }}">Documentos Publicos</a></li>
                    <li> <a href="{{ route('admin.powerbi') }}">Crear url Power BI</a></li>
                </ul>
            </li>

            

            <li><span>Admin Vistas Publico</span>
                <ul>
                    <li><a href="{{ route('productos.index') }}">Productos</a> </li>
                    <li> <a href="{{ route('modal.index') }}">Modales</a></li>
                    <li> <a href="{{ route('carrusel.index') }}">Sliders</a></li>

                </ul>
            </li>
            <li><span>Admin Usuarios</span>
                <ul>
                    <li><a href="{{ route('usuarios.index') }}">Listar Usuarios</a> </li>
                    <li>
                        <a href="{{ route('usuarios.irinhabilitar') }}" class="btn btn-warning">
                            Cambiar estado de usuario
                        </a>
                    </li>
                  
                </ul>
            </li>

            
        </div>
        
        @endif


            <form method="POST" action="{{ route('logout') }}">
                @csrf

               <li> <x-dropdown-link :href="route('logout')"
                        onclick="event.preventDefault();
                                    this.closest('form').submit();">
                    {{ __('Cerrar Sesión') }}
                </x-dropdown-link></li>
            </form>



            <li><x-dropdown-link :href="route('profile.edit')">
                {{ __('Perfil') }}
            </x-dropdown-link></li>

            @endif

        </ul>



</nav>

<nav class="nav">
    <div class="nav__container">
    <div class="contenlogo">
        <img src="{{ asset('storage/img/logo.png') }}" alt="logo">
    </div>



        <a href="#menu" class="nav__menu">
            <img src="{{ asset('storage/img/icon_home.png') }}" class="nav__icon" alt="icon home">
        </a>

        <a href="#" class="nav__menu nav__menu--second">
            <img src="{{ asset('storage/img/icon_home.png') }}" class="nav__icon " alt="icon home">
        </a>

        <ul class="dropdown" id="menu">

            @if(Auth::user())

            @if(Auth::user()->area_de_trabajo == 'Agronómico ing')

                <x-dropdown-link href="https://app.powerbi.com/view?r=eyJrIjoiNzc4YTI4NzgtYTZjYy00ZWRmLWEwODItNzNjOGIzYTQ0YjljIiwidCI6IjU5NzljYmU4LTM0MTctNDdiZi1hNjM0LTlkMjVjN2YyNGYzMiIsImMiOjR9&pageName=ReportSection6dfc38c61227ae1fb88a" target="blank" >
                    {{ __('Power BI') }}
                </x-dropdown-link>
                

            @endif

            @if(Auth::user()->is_admin)
                <x-dropdown-link :href="route('consultaDoc')" :active="request()->routeIs('consultaDoc')">
                    {{ __('Inicio') }}
                </x-dropdown-link>
                <x-dropdown-link :href="route('circular.crear')" :active="request()->routeIs('circular.crear')">
                    {{ __('Agregar circular') }}
                </x-dropdown-link>
                <x-dropdown-link :href="route('responderPqrs')" :active="request()->routeIs('responderPqrs')">
                    {{ __('PQRS') }}
                </x-dropdown-link>
                <x-dropdown-link :href="route('trabajeConNosotros')" :active="request()->routeIs('trabajeConNosotros')">
                    {{ __('Vacantes') }}
                </x-dropdown-link>
                <x-dropdown-link :href="route('noticias')" :active="request()->routeIs('noticias')">
                    {{ __('Noticias') }}
                </x-dropdown-link>
                {{-- ✅ Agregar enlace para el administrador de sliders --}}
                <x-dropdown-link :href="route('carrusel.index')" :active="request()->routeIs('carrusel.index')">
                    {{ __('Sliders') }}
                </x-dropdown-link>
            @endif






            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <x-dropdown-link :href="route('logout')"
                        onclick="event.preventDefault();
                                    this.closest('form').submit();">
                    {{ __('Cerrar Sesión') }}
                </x-dropdown-link>

            </form>


            <x-dropdown-link :href="route('profile.edit')">
                {{ __('Perfil') }}
            </x-dropdown-link>
            @endif

            @if (!auth::user())
            <li class="dropdown__list">
                <a href="{{ route('ini') }}" class="dropdown__link">
                    <span class="dropdown__span">Inicio</span>
                </a>
            </li>



            <li class="dropdown__list">
                <a href="#" class="dropdown__link">
                    <span class="dropdown__span">Nosotros</span>
                    <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon" alt="icon flecha">

                    <input type="checkbox" class="dropdown__check">
                </a>

                <div class="dropdown__content">

                    <ul class="dropdown__sub">

                        <li class="dropdown__li">
                            <a href="{{route('historia')}}" class="dropdown__anchor">Historia</a>
                        </li>

                        <li class="dropdown__li">
                            <a href="{{route('quienes_somos')}}" class="dropdown__anchor">Quiénes Somos</a>
                        </li>
                   <!--     <li class="dropdown__li">
                            <a href="{{ route('equipo') }}" class="dropdown__anchor">Nuestro Equipo</a>
                        </li> -->
                        <li class="dropdown__li">
                            <a href="{{ route('p_corporativas') }}" class="dropdown__anchor">Políticas Corporativas</a>
                        </li>

                    </ul>

                </div>
            </li>

            <li class="dropdown__list">
                <a href="#" class="dropdown__link">
                    <span class="dropdown__span">Productos</span>
                    <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon" alt="icon flecha">

                    <input type="checkbox" class="dropdown__check">
                </a>

                <div class="dropdown__content">

                    <ul class="dropdown__sub">

                        <li class="dropdown__li">
                            <a href="{{ route('racimo') }}" class="dropdown__anchor">Racimo de fruta fresca</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="{{ route('aceitegrudo') }}" class="dropdown__anchor">Aceite crudo</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="{{ route('aceitepalmiste') }}" class="dropdown__anchor">Aceite palmiste</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="{{ route('cascarilla') }}" class="dropdown__anchor">Cascarilla</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="{{ route('torta') }}" class="dropdown__anchor">Torta palmiste</a>
                        </li>

                    </ul>

                </div>
            </li>



            <li class="dropdown__list">
                <a href="#" class="dropdown__link">
                    <a href="{{route('ini-amb')}}" class="dropdown__anchor">Sostenibilidad</a>

                </a>


            </li>

            <li class="dropdown__list">
                <a href="#" class="dropdown__link">
                    <span class="dropdown__span">Colaboradores</span>
                    <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon" alt="icon flecha">

                    <input type="checkbox" class="dropdown__check">
                </a>

                <div class="dropdown__content">

                    <ul class="dropdown__sub">
                   <!--
                     <li class="dropdown__li">
                            <a href="" class="dropdown__anchor">Agronómico</a>
                        </li>
                    -->
                        <li class="dropdown__li">
                            <a href="{{ route('login') }}" class="dropdown__anchor">Consulta Intranet</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="https://applloreda.siesacloud.com" target="black" class="dropdown__anchor">Siesa</a>
                        </li>

                    </ul>

                </div>
            </li>


            <li class="dropdown__list">
              <a href="#" class="dropdown__link">
                  <span class="dropdown__span"> Gestión PQRS</span>
                  <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon" alt="icon flecha">

                  <input type="checkbox" class="dropdown__check">
              </a>

              <div class="dropdown__content">

                  <ul class="dropdown__sub">
                      <li class="dropdown__li">
                          <a href="{{route('formpqrs')}}" class="dropdown__anchor">Formulario de PQRS</a>
                      </li>
                      <li class="dropdown__li">
                        <a href="{{route('consultaPqrs')}}" class="dropdown__anchor">Consultar PQRS</a>
                    </li>
                      <li class="dropdown__li">
                          <a href="{{route('atencionCliente')}}" class="dropdown__anchor">Política de Atención al Cliente</a>
                      </li>

                      <li class="dropdown__li">
                          <a href="{{route('gestionPqrs')}}" class="dropdown__anchor">Proceso de Gestión PQRS</a>
                      </li>

                  </ul>

              </div>
          </li>

          <li class="dropdown__list">
            <a href="#" class="dropdown__link">
                <span class="dropdown__span">Noticias</span>
                <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon" alt="icon flecha">

                <input type="checkbox" class="dropdown__check">
            </a>

            <div class="dropdown__content">

                <ul class="dropdown__sub">
                    <li class="dropdown__li">
                        <a href="{{route('noticias')}}" class="dropdown__anchor">últimas Noticias</a>
                    </li>
                    <li class="dropdown__li">
                        <a href="{{route('multimedia')}}" class="dropdown__anchor">Multimedia</a>
                    </li>

                </ul>

            </div>
        </li>

          <li class="dropdown__list">
            <a href="#" class="dropdown__link">
                <span class="dropdown__span">Contáctenos</span>
                <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon" alt="icon flecha">

                <input type="checkbox" class="dropdown__check">
            </a>

            <div class="dropdown__content">

                <ul class="dropdown__sub">
                    <li class="dropdown__li">
                        <a href="{{route('formContacto')}}" class="dropdown__anchor">Formulario De Contacto</a>
                    </li>
                    <li class="dropdown__li">
                        <a href="{{route('trabajeConNosotros')}}" class="dropdown__anchor">Trabaje con Nosotros</a>
                    </li>

                    <li class="dropdown__li">
                        <a href="{{route('docPublicos')}}" class="dropdown__anchor">Documentosess al Público</a>
                    </li>

                </ul>

            </div>
        </li>
         @endif
        </ul>

    </div>

</nav>
<!-- fin nav -->

      @yield('ContainerGlobal')
      @if (session('alerta'))
      <div class="alert alert-success alert-dismissible fade show mt-3 mx-4" role="alert">
          {{ session('alerta') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
      </div>
  @endif
  
  




      @if(!Auth::user())
      <a class="boton-whatsapp" href="https://wa.me/+573228927397?text=Hola,%20estoy%20interesado(a)%20en:" target="_blank">
        <img src="{{asset('storage/img/icon_whatsapp.png')}}" alt="WhatsApp" alt="icon whatsapp">
        <p>
            ¿Necesitas ayuda?
           <br>
            <strong>Escríbenos</strong>

        </p>

      </a>
      @endif
    <div class="waves-container" >
        <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
            viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
            <defs>
                <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
            </defs>
            <g class="parallax">
                <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(160, 82, 45, 0.15)" />  <!-- Café muy tenue -->
                <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(154, 205, 50, 0.12)" /> <!-- Verde lima casi invisible -->
                <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(124, 252, 0, 0.10)" /> <!-- Verde césped ultra suave -->
                <use xlink:href="#gentle-wave" x="48" y="7" fill="rgba(50, 205, 50, 0.08)" />  <!-- Verde brillante casi imperceptible -->
            </g>
        </svg>
    </div>
      <footer>
          <div class="cards-container" style="margin-top: 100px !important">

            <div class="face"  >
                <h1 class="footer-title" >Acerca de Nosotros</h1>
                <p  class="p-footer">
                    Impulsamos prácticas sostenibles en todas nuestras operaciones,
                     comprometidos con el bienestar de las comunidades locales y con el medio ambiente.

                </p>

              </div>

              <div class="face">
                  <h1 class="footer-title">  Contáctanos</h1>
                  <p class="p-footer">
                   <strong> Sede Administrativa</strong>
                    Calle 20 # 29 - 71 Barrio San Alonso
                    Bucaramanga; Santander
                    <strong>Plantación y Planta Extractora</strong>
                    Corregimiento El Pedral
                    Puerto Wilches, Santander

                  </p>

                </div>

                <div class="face">
                    <h1 class="footer-title">Enlaces Rápidos</h1>

                        <a href="{{route('ini')}}" class="p-footer">*   INICIO</a><br>
                        <a href="{{route('noticias')}}" class="p-footer">*   Noticias</a><br>
                        <a href="{{route('formpqrs')}}" class="p-footer">*   Gestión PQRS</a><br>
                        <a href="{{route('formContacto')}}" class="p-footer">*   Contáctenos</a>

                </div>

                <div class="face">
                    <h1 class="footer-title">Síguenos en redes sociales</h1>

                  <div class="conten_icon_redes">

                        <a class="boton-redes" href="https://www.facebook.com/BucareliaOficial?mibextid=LQQJ4d" target="_blank">
                            <img src="{{asset('storage/img/facebook.png')}}" alt="FACEBOOK">
                        </a>
                        <a class="boton-redes" href="https://www.instagram.com/bucareliaoficial?igsh=MXZqMzZmaDJzYXJidw%3D%3D&utm_source=qr" target="_blank">
                            <img src="{{asset('storage/img/instagram.png')}}" alt="INSTAGRAM">
                        </a>

                        <a class="boton-redes" href="https://www.linkedin.com/" target="_blank">
                            <img src="{{asset('storage/img/linkedin.png')}}" alt="LINKEDIN">
                        </a>
                  </div>
                </div>

        </div>
    </footer>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous" defer></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    <script async src="https://connect.facebook.net/es_LA/sdk.js#xfbml=true&version=v19.0&appId=TU_ID_DE_APP" defer></script>
    <style>
        .face {
            background-color: #25552dc3; border-radius:40px; margin-top:20px;width: 320px;
        }
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
    const menuItems = document.querySelectorAll(".main-nav > li");

    menuItems.forEach(item => {
        let submenu = item.querySelector("ul");

        if (submenu) {
            item.addEventListener("click", function (e) {
                e.stopPropagation(); // Evita que el evento suba y cierre el menú
                this.classList.toggle("active");

                // Cerrar otros submenús si están abiertos
                menuItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove("active");
                    }
                });
            });
        }
    });

    // Cerrar los submenús si se hace click fuera del menú
    document.addEventListener("click", function (e) {
        menuItems.forEach(item => {
            item.classList.remove("active");
        });
    });
});

    </script>
    </body>
</html>
