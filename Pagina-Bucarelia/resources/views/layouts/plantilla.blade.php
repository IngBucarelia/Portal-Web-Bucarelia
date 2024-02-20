<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">

    <title> @yield('titulo')</title>
</head>
<body>

<!--inicio nav -->
    
</div>
<nav class="nav">

    <div class="nav__container">



        <a href="#menu" class="nav__menu">
            <img src="{{ asset('storage/img/icon_home.png') }}" class="nav__icon">
        </a>

        <a href="#" class="nav__menu nav__menu--second">
            <img src="{{ asset('storage/img/icon_home.png') }}" class="nav__icon ">
        </a>

        <ul class="dropdown" id="menu">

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
                            <a href="{{route('quienes_somos')}}" class="dropdown__anchor">Quienes somos</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="" class="dropdown__anchor">Historia</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="{{ route('equipo') }}" class="dropdown__anchor">Nuestro Equipo</a>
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
                            <a href="#" class="dropdown__anchor">Politicas de sostenibilidad</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="#" class="dropdown__anchor">Iniciativas ambientales</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="#" class="dropdown__anchor">Certificaciones</a>
                        </li>

                        <li class="dropdown__li">
                            <a href="#" class="dropdown__anchor">Premios y Reconocimientos</a>
                        </li>

                    </ul>

                </div>
            </li>

            <li class="dropdown__list">
                <a href="#" class="dropdown__link">
                    <span class="dropdown__span">Trabaje Con Nosotros</span>
                    <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon">

                    <input type="checkbox" class="dropdown__check">
                </a>

                <div class="dropdown__content">

                    <ul class="dropdown__sub">
                        <li class="dropdown__li">
                            <a href="#" class="dropdown__anchor">Vacantes Disponibles</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="#" class="dropdown__anchor">Procesos De Seleccion</a>
                        </li>

                        <li class="dropdown__li">
                            <a href="#" class="dropdown__anchor">Benificios Laborales</a>
                        </li>
                        <li class="dropdown__li">
                            <a href="#" class="dropdown__anchor">Cultura Corporativa</a>
                        </li>


                    </ul>

                </div>
            </li>


            <li class="dropdown__list">
              <a href="#" class="dropdown__link">
                  <span class="dropdown__span">Gestion PQRS</span>
                  <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon">

                  <input type="checkbox" class="dropdown__check">
              </a>

              <div class="dropdown__content">

                  <ul class="dropdown__sub">
                      <li class="dropdown__li">
                          <a href="#" class="dropdown__anchor">Crear PQRS</a>
                      </li>
                      <li class="dropdown__li">
                          <a href="#" class="dropdown__anchor">Politica de Atencion a Clientes</a>
                      </li>

                      <li class="dropdown__li">
                          <a href="#" class="dropdown__anchor">Seguimiento De Solicitudes</a>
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
                        <a href="#" class="dropdown__anchor">Ultimas Noticias</a>
                    </li>
                    <li class="dropdown__li">
                        <a href="#" class="dropdown__anchor">Comunicados De Prensa</a>
                    </li>
                    
                </ul>

            </div>
        </li>

          <li class="dropdown__list">
            <a href="#" class="dropdown__link">
                <span class="dropdown__span">Contactanos</span>
                <img src="{{ asset('storage/img/icon_flecha_abajo.png') }}" class="dropdown__icon">

                <input type="checkbox" class="dropdown__check">
            </a>

            <div class="dropdown__content">

                <ul class="dropdown__sub">
                    <li class="dropdown__li">
                        <a href="#" class="dropdown__anchor">Formulario De Contacto</a>
                    </li>
                    <li class="dropdown__li">
                        <a href="#" class="dropdown__anchor">Ubicacion y Mapa</a>
                    </li>

                    <li class="dropdown__li">
                        <a href="#" class="dropdown__anchor">Horarios De Atencion</a>
                    </li>
                    
                </ul>

            </div>
        </li>

        </ul>

    </div>

</nav>

<div class="contenlogo">
    <img src="{{ asset('storage/img/LOGO.png') }}" alt="logo">
    
</div>
<nav class="nav-bar">
    
        <ul class="main-nav ">

            <li><a href="{{route('ini')}}">Inicio</a></li>
            <li><span>Nosotros</span>
                <ul>
                    <li> <a href="{{ route('his') }}">Historia</a></li>
                    <li><a href="{{ route('quienes_somos') }}">Quienes somos</a> </li>
                    <li> <a href="{{ route('equipo') }}">Nuestro equipo</a></li>
                </ul>
            </li>

            <li><span>Sostenibilidad</span>
                <ul>
                    <li> <a href="{{ route('org') }}">Iniciativas</a></li>
                    <li> <a href="{{ route('his') }}">Certificaciones</a></li>
                    <li><a href="{{ route('ini') }}">Politicas</a> </li>
                    <li> <a href="{{ route('org') }}">Premios</a></li>
                    <li><a href="{{ route('ini') }}">Reconocimientos</a> </li>
                  
                </ul>
            </li>
            <li><span>Trabaje con nosotros</span>
                <ul>
                    <li><a href="{{ route('ini') }}">Quienes somos</a> </li>
                    <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                    <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                </ul>
            </li>
            <li><span>Gestion PQRS</span>
                <ul>
                    <li><a href="{{ route('ini') }}">Quienes somos</a> </li>
                    <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                    <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                </ul>
            </li>

            <li><span>Noticias</span>
                <ul>
                    <li><a href="{{ route('ini') }}">Quienes somos</a> </li>
                    <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                    <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                </ul>
            </li>

            <li><span>Contactenos</span>
                <ul>
                    <li><a href="{{ route('ini') }}">Quienes somos</a> </li>
                    <li> <a href="{{ route('org') }}">Organigrama</a></li>
                    <li> <a href="{{ route('his') }}">Historia</a></li>
                    <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                    <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                    <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                    <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                </ul>
            </li>

            <li><span>Agronomico</span>
                <ul>
                    <li><a href="{{ route('ini') }}">Quienes somos</a> </li>
                    <li> <a href="{{ route('org') }}">Organigrama</a></li>
                    <li> <a href="{{ route('his') }}">Historia</a></li>
                    <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                    <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                    <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                    <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                </ul>
            </li>

        </ul>
    
</nav>
<!-- fin nav -->

<!--inicio iconos contactanos -->

    <div class="menu-lateral">
        <div class="opcion">
            <div class="icontelefono">
                <a href="#">
                    <img src="{{ asset('storage/img/icon_telefono.png') }}" alt="PHONE">
                </a>
            </div>
            <h2>+57 6076594785</h2>
        </div>
        <div class="opcion">
            <div>
                <a href="#">
                    <img src="{{ asset('storage/img/icon_gmail.png') }}" alt="GMAIL">
                </a>
            </div>
            <h2>recepcion@bucarelia.com.co</h2>
        </div>
        <div class="opcion">
            <div class="iconhora">
                <a href="#">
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
        <a href="#">
            <img src="{{ asset('storage/img/icon_telefono.png') }}" alt="PHONE">
            <span>+576598850</span>
        </a>
        <a href="#">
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

      @yield('ContainerGlobal')
      <a class="boton-whatsapp" href="https://wa.me/3125176655?text=Hola,%20estoy%20interesado%20en%20tu%20servicio" target="_blank">
        <img src="{{asset('storage/img/icon_whatsapp.png')}}" alt="WhatsApp">
    </a>
      <footer>
        <div class="cards-container">

            
                <div class="face front">
                    <h1>Contáctanos</h1>
                    <p>bucarelia@bucarelia.com.co</p>
                    <p>cel. (+57 313 254 8669)</p>
                </div>
    
            
                <div class="face front">
                    <h1>Siguenos en nuestras redes sociales</h1>
                    <p>Instagram: BucareliaOficial</p>
                    <p>Facebook:BucareliaOficial</p>
                </div>
            
    
            
                <div class="face">
                    <h1>Direccion</h1>
                    <p>Calle 20 # 29-71 - san alonso bucaramanga</p>
                    <p>Corregimiento el pedral Pto wilches</p>
                </div>
            
    
    
        </div>
    </footer>
    </body>
</html>