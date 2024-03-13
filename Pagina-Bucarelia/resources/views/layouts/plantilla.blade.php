<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" />
    
    

    <title> @yield('titulo')</title>
</head>
<body>

<!--inicio nav -->
@inject('user', 'App\Models\User')

<div class="contenlogo">
    <img src="{{ asset('storage/img/logo.png') }}" alt="logo">  
</div>
<nav class="nav-bar">

        <ul class="main-nav ">

         @if(!Auth::user())

            <li><a href="{{route('ini')}}">Inicio</a></li>
            <li><span>Nosotros</span>
                <ul>
                    <li> <a href="{{ route('his') }}">Historia</a></li>
                    <li><a href="{{ route('quienes_somos') }}">Quiénes Somos</a> </li>
                    <li> <a href="{{ route('equipo') }}">Nuestro Equipo</a></li>
                    <li> <a href="{{ route('p_corporativas') }}">Políticas Corporativas</a></li>
                </ul>
            </li>

            <li><span>Sostenibilidad</span>
                <ul>
                    <li> <a href="{{ route('ini-amb') }}">Iniciativas Ambientales</a></li>
                    <li> <a href="{{ route('his') }}">Certificaciones</a></li>
                    <li> <a href="{{ route('org') }}">Premios</a></li>
                    <li><a href="{{ route('ini') }}">Reconocimientos</a> </li>
                  
                </ul>
            </li>
            <li><span>Colaboradores</span>
                <ul>
               <!--     <li><a href="">Agronómicos</a> </li> -->
                    <li> <a href="{{ route('login') }}">Consultas a Documentos</a></li>
                   
                    
                </ul>
            </li>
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
                    <li> <a href="{{ route('org') }}">Multimedia</a></li>
                </ul>
            </li>

            <li><span>Contáctenos</span>
                <ul>
                    <li><a href="{{ route('formContacto') }}">Formulario de Contacto</a> </li>
                    <li> <a href="{{ route('org') }}">Trabaje con Nosotros</a></li>
                    <li> <a href="{{ route('his') }}">Documento Disponible al Público</a></li>
                   
                </ul>
            </li>


        @endif

        @if(Auth::user())
             
                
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
        
        <a href="#" class="nav__menu nav__menu--second">
            <img src="{{ asset('storage/img/icon_home.png') }}" class="nav__icon ">
        </a>
        
        <ul class="dropdown" id="menu">

            @if(Auth::user())
             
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
                            <a href="{{route('quienes_somos')}}" class="dropdown__anchor">Quiénes Somos</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="{{route('his')}}" class="dropdown__anchor">Historia</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="{{ route('equipo') }}" class="dropdown__anchor">Nuestro Equipo</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="{{ route('p_corporativas') }}" class="dropdown__anchor">Políticas Corporativas</a>
                        </li>

                    </ul>

                </div>
            </li>



            <li class="dropdown__list">
                <a href="#" class="dropdown__link">
                    <span class="dropdown__span">Sostenibilidad</span>
                    <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon">

                    <input type="checkbox" class="dropdown__check">
                </a>

                <div class="dropdown__content">

                    <ul class="dropdown__sub">

                        <li class="dropdown__li">
                            <a href="{{route('ini-amb')}}" class="dropdown__anchor">Iniciativas Ambientales</a>
                        </li>
                      
                        <li class="dropdown__li">
                            <a href="#" class="dropdown__anchor">Certificaciones</a>
                        </li>

                        <li class="dropdown__li">
                            <a href="#" class="dropdown__anchor">Premios</a>
                        </li>

                        <li class="dropdown__li">
                            <a href="#" class="dropdown__anchor">Reconocimientos</a>
                        </li>

                    </ul>

                </div>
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
                        <a href="#" class="dropdown__anchor">Multimedia</a>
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
                        <a href="#" class="dropdown__anchor">Trabaje con Nosotros</a>
                    </li>

                    <li class="dropdown__li">
                        <a href="#" class="dropdown__anchor">Documento al Público</a>
                    </li>
                    
                </ul>

            </div>
        </li>
         @endif
        </ul>
       
    </div>

</nav>
<!-- fin nav -->

<!--inicio iconos contactanos -->

       @if(!Auth::user())
       <div class="menu-lateral">
        <div class="opcion">
            <div class="icontelefono">
                <a href="tel:+576598850">
                    <img src="{{ asset('storage/img/icon_telefono.png') }}" alt="PHONE">
                </a>
            </div>
            <h2>+57 6076594785</h2>
        </div>
        <div class="opcion">
            <div>
                <a href="https://mail.google.com/mail/?view=cm&to=otonieltriana22@gmail.com" target="blank">
                    <img src="{{ asset('storage/img/icon_gmail.png') }}" alt="GMAIL">
                </a>
            </div>
            <h2>recepcion@bucarelia.com.co</h2>
        </div>
        <div class="opcion">
            <div class="iconhora">
                <a >
                    <img src="{{ asset('storage/img/icon_hora.png') }}" alt="HORARIO ATENION">
                </a>
            </div>
            <h2>LV 6am-3pm. S 6am-11am</h2>
        </div>
    </div>




<div class="menu">
    <input type="checkbox" id="check">
    <label for="check" class="boton">CONTACTOS</label>
    <div id="opciones">
        <a href="tel:+576598850">
            <img src="{{ asset('storage/img/icon_telefono.png') }}" alt="PHONE">
            <span>+576598850</span>
        </a>
        <a href="googlegmail://co?to=otonieltriana22@gmail.com">
            <img src="{{ asset('storage/img/icon_gmail.png') }}" alt="GMAIL">
            <span>bucarelia@bucarelia.com.co</span>
        </a>
        <a href="#">
            <img src="{{ asset('storage/img/icon_hora.png') }}" alt="HORARIO ATENCIÓN">
            <span>L-V 8am-5pm S 6am-11am</span>
        </a>
    </div>
</div>
<!-- fin iconos contactanos. -->
@endif
      @yield('ContainerGlobal')
      @if(!Auth::user())
      <a class="boton-whatsapp" href="https://wa.me/3125176655?text=Hola,%20estoy%20interesado%20en%20tu%20servicio" target="_blank">
        <img src="{{asset('storage/img/icon_whatsapp.png')}}" alt="WhatsApp">
        <p>
            ¿Necesitas ayuda?
           <br>
            <strong>Escríbenos</strong>
            
        </p>
        
      </a>
      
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
                        <a href="{{route('ini')}}">Noticias</a><br>
                        <a href="{{route('ini')}}">Gestión PQRS</a><br>
                        <a href="{{route('ini')}}">Contáctenos</a>
                   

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

      @endif
    
    </body>
</html>