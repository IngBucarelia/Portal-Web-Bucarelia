<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
        <link rel="icon" type="image/png" href="{{ asset('storage/img/logo.png') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    

    <title> @yield('titulo')</title>
</head>
<body>

<!--inicio nav -->
@inject('user', 'App\Models\User')




<nav class="nav-bar">
    <div class="contenlogo">
        
        <img src="{{ asset('storage/img/logo.png') }}" alt="logo">  
        
    </div>      
    
    
    <ul class="main-nav ">
    
         @if(!Auth::user())

            <li><a href="{{route('ini')}}">Inicio</a></li>
            <li><span>Nosotros</span>
                <ul>
                    <li> <a href="{{ route('his') }}">Historia</a></li>
                    <li><a href="{{ route('quienes_somos') }}">Quiénes Somos</a> </li>
                 <!--   <li> <a href="{{ route('equipo') }}">Nuestro Equipo</a></li> -->
                    <li> <a href="{{ route('p_corporativas') }}">Políticas Corporativas</a></li>
                    
                </ul>
            </li>

            <li> <span>Productos</span>
                <ul>
                    <li><a href="{{ route('racimo') }}">Racimo de Fruta Fresca</a> </li>
                    <li> <a href="{{ route('aceitegrudo') }}">Aceite Crudo de Palma</a></li>
                    <li> <a href="{{ route('aceitepalmiste') }}">Aceite de Palmiste</a></li>
                    <li> <a href="{{ route('cascarilla') }}">Cascarilla</a></li>
                    <li> <a href="{{ route('torta') }}">Torta de Palmiste</a></li>
                   
                </ul>

            </li>
            
            <li><a href="{{ route('ini-amb') }}">Sostenibilidad</a>
           <!--     <ul>
                    <li> <a href="{{ route('ini-amb') }}">Iniciativas Ambientales</a></li>
                    <li> <a href="{{ route('his') }}">Certificaciones</a></li>
                    <li> <a href="{{ route('org') }}">Premios</a></li>
                    <li><a href="{{ route('ini') }}">Reconocimientos</a> </li>
                  
                </ul> -->
            </li>

            
                <li> 
                    <span>Colaboradores</span>
                    <ul>

                     <li>

                         <a href="{{ route('login') }}">Consulta a documentos</a></li>
                    </li>  
                    
                    <li>

                        <a href="https://applloreda.siesacloud.com" target="blank">Siesa</a></li>
                    </li>
                    <!--     <li><a href="">Agronómicos</a> </li> -->
                    </ul>

                
               
            <li><span>Gestión PQRS</span>
                <ul>
                    <li><a href="{{ route('formpqrs') }}">Formulario de PQRS</a> </li>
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
                    <li> <a href="{{ route('trabajeConNosotros') }}">Trabaje con Nosotros</a></li>
                    <li> <a href="{{ route('docPublicos') }}">Documentos al Público</a></li>
                   
                </ul>
            </li>


        @endif

        @if(Auth::user())
        @if(Auth::user()->area_de_trabajo == 'Agronómico')
        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
            <x-nav-link href="https://app.powerbi.com/view?r=eyJrIjoiYTIyYzA0YWEtOTk2NS00ZmNjLTk1NTUtZjdlNmE2MDFjYTk3IiwidCI6IjU5NzljYmU4LTM0MTctNDdiZi1hNjM0LTlkMjVjN2YyNGYzMiIsImMiOjR9" target="blank" >
                {{ __('Power BI') }}
            </x-nav-link>
        </div>
        @endif
        @if(Auth::user()->is_admin && (Auth::user()->area_de_trabajo == 'Gestión Humana' ||
         Auth::user()->area_de_trabajo == 'Sistemas'))
        <div class="hidden space-x-8 sm:-my-px sm:ms-10 m-2 sm:flex">
            <x-nav-link :href="route('trabajeConNosotros')" :active="request()->routeIs('trabajeConNosotros')">
                {{ __('Vacantes') }}
            </x-nav-link>
        </div>
        <div class="hidden space-x-8 sm:-my-px sm:ms-10 m-2 sm:flex">
            <x-nav-link :href="route('noticias')" :active="request()->routeIs('noticias')">
                {{ __('Noticias') }}
            </x-nav-link>
        </div>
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
        
        </ul>
  
       
        
</nav>

<nav class="nav">
    <div class="nav__container">
    <div class="contenlogo">
        <img src="{{ asset('storage/img/logo.png') }}" alt="logo">  
    </div>


        
        
        
        <a href="#menu" class="nav__menu">
            <img src="{{ asset('storage/img/icon_home.png') }}" class="nav__icon">
        </a>
        
        <a class="nav__menu nav__menu--second">
            <img src="{{ asset('storage/img/icon_home.png') }}" class="nav__icon ">
        </a>
        
        <ul class="dropdown" id="menu">

            @if(Auth::user())

            @if(Auth::user()->area_de_trabajo == 'Agronómico')
           
                <x-dropdown-link href="https://app.powerbi.com/view?r=eyJrIjoiYTIyYzA0YWEtOTk2NS00ZmNjLTk1NTUtZjdlNmE2MDFjYTk3IiwidCI6IjU5NzljYmU4LTM0MTctNDdiZi1hNjM0LTlkMjVjN2YyNGYzMiIsImMiOjR9" target="blank" >
                    {{ __('Power BI') }}
                </x-dropdown-link>
          
            @endif
            
            @if(Auth::user()->is_admin && (Auth::user()->area_de_trabajo == 'Gestión Humana' ||
             Auth::user()->area_de_trabajo == 'Sistemas'))
         
                <x-dropdown-link :href="route('trabajeConNosotros')" :active="request()->routeIs('trabajeConNosotros')">
                    {{ __('Vacantes') }}
                </x-dropdown-link>
           
          
                <x-dropdown-link :href="route('noticias')" :active="request()->routeIs('noticias')">
                    {{ __('Noticias') }}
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
                    <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon">
                    
                    <input type="checkbox" class="dropdown__check">
                </a>

                <div class="dropdown__content">
                    
                    <ul class="dropdown__sub">
                        
                        <li class="dropdown__li">
                            <a href="{{route('his')}}" class="dropdown__anchor">Historia</a>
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
                    <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon">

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
                    <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon">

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
                            <a href="{{ route('login') }}" class="dropdown__anchor">Consulta a Documento</a>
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
                  <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon">

                  <input type="checkbox" class="dropdown__check">
              </a>

              <div class="dropdown__content">

                  <ul class="dropdown__sub">
                      <li class="dropdown__li">
                          <a href="{{route('formpqrs')}}" class="dropdown__anchor">Formulario de PQRS</a>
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
                <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon">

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
                <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon">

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
                        <a href="{{route('docPublicos')}}" class="dropdown__anchor">Documentos al Público</a>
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
      @if(!Auth::user())
      <a class="boton-whatsapp" href="https://wa.me/3228927397?text=Hola,%20estoy%20interesado(a)%20en:" target="_blank">
        <img src="{{asset('storage/img/icon_whatsapp.png')}}" alt="WhatsApp">
        <p>
            ¿Necesitas ayuda?
           <br>
            <strong>Escríbenos</strong>
            
        </p>
        
      </a>
      @endif
      
      <footer>
          <div class="cards-container">

            <div class="face front">
                <h1>Acerca de Nosotros</h1>
                <p>
                    Impulsamos prácticas sostenibles en todas nuestras operaciones,
                     comprometidos con el bienestar de las comunidades locales y con el medio ambiente.

                </p>
                
              </div>
              
              
              <div class="face front">
                  <h1>Contáctanos</h1>
                  <p>
                   <strong> Sede Administrativa</strong>
                    Calle 20 # 29 - 71 Barrio San Alonso
                    Bucaramanga; Santander
                    <strong>Plantación y Planta Extractora</strong>
                    Corregimiento El Pedral
                    Puerto Wilches, Santander

                  </p>
                  
                </div>
    
            
              
    
            
                <div class="face">
                    <h1>Enlaces Rápidos</h1>
                  
                        <a href="{{route('ini')}}">INICIO</a><br>
                        <a href="{{route('noticias')}}">Noticias</a><br>
                        <a href="{{route('formpqrs')}}">Gestión PQRS</a><br>
                        <a href="{{route('formContacto')}}">Contáctenos</a>
                   

                </div>
            

                <div class="face front">
                    <h1>Síguenos en redes sociales</h1>
                    

                        <a class="boton-redes" href="https://www.facebook.com/tupagina" target="_blank">
                            <img src="{{asset('storage/img/facebook.png')}}" alt="FACEBOOK">
                        </a>
                        <a class="boton-redes" href="https://www.instagram.com/tupagina" target="_blank">
                            <img src="{{asset('storage/img/instagram.png')}}" alt="INSTAGRAM">
                        </a>
                        
                        <a class="boton-redes" href="https://www.instagram.com/tupagina" target="_blank">
                            <img src="{{asset('storage/img/linkedin.png')}}" alt="LINKEDING">
                        </a>
                        
                </div>
    
              
        
        </div>
    </footer>

    
    </body>
</html>