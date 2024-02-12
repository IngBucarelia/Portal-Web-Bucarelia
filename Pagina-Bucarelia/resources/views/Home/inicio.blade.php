@extends('layouts.plantilla')



@section('titulo', 'INICIO')

@section('ContainerGlobal')

    <div class="contenlogo">
        <img class="logovueltas" src="{{ asset('storage/img/logos.png') }}" alt="">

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
                                <a href="#" class="dropdown__anchor">Quienes somos</a>
                            </li>
                            <li class="dropdown__li">
                                <a href="#" class="dropdown__anchor">Organigrama</a>
                            </li>
                            <li class="dropdown__li">
                                <a href="{{ route('his') }}" class="dropdown__anchor">Historia</a>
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






    <nav class="nav-bar">
        <div class="container">
            <ul class="main-nav ">
                <li><a href="#">Inicio</a></li>
                <li><span>Nosotros</span>
                    <ul>
                        <li><a href="{{ route('nostros') }}">Quienes somos</a> </li>
                        <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                        <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                    </ul>
                </li>

                <li><span>Sostenibilidad</span>
                    <ul>
                        <li><a href="{{ route('nostros') }}">Quienes somos</a> </li>
                        <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                        <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                    </ul>
                </li>
                <li><span>Trabaje con nosotros</span>
                    <ul>
                        <li><a href="{{ route('nostros') }}">Quienes somos</a> </li>
                        <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                        <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                    </ul>
                </li>
                <li><span>Gestion PQRS</span>
                    <ul>
                        <li><a href="{{ route('nostros') }}">Quienes somos</a> </li>
                        <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                        <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                    </ul>
                </li>

                <li><span>Noticias</span>
                    <ul>
                        <li><a href="{{ route('nostros') }}">Quienes somos</a> </li>
                        <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                        <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                    </ul>
                </li>

                <li><span>Contactenos</span>
                    <ul>
                        <li><a href="{{ route('nostros') }}">Quienes somos</a> </li>
                        <li> <a href="{{ route('org') }}">Organigrama</a></li>
                        <li> <a href="{{ route('his') }}">Historia</a></li>
                        <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                        <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                        <li> <a href="{{ route('org') }}">ORGANIGRAMA</a></li>
                        <li> <a href="{{ route('his') }}">HISTORIA</a></li>
                    </ul>
                </li>

            </ul>
        </div>
    </nav>



    <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item " data-bs-interval="1000">
                <img src="{{ asset('storage/img/p5.jpg') }}" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item " data-bs-interval="1000">
                <img src="{{ asset('storage/img/p4.webp') }}" class="d-block w-100" alt="...">
            </div>
            <div class="carousel-item active" data-bs-interval="1000">
                <img src="{{ asset('storage/img/p3.jpg') }}" class="d-block w-100 " alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>


    <h1>hola</h1>
    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolore quod illum fugit, quae dolorem hic autem culpa minus
        iste molestias rem, laborum quia doloremque eos, voluptates accusantium ea quaerat nostrum.</p>
    <div class="menu-lateral">

        <div class="icontelefono">
            <a href="#">
                <img src="{{ asset('storage/img/icon_telefono.png') }}" alt="PHONE">
            </a>
        </div>
        <h2>+57 6076594785</h2>
        <div>
            <a href="#">
                <img src="{{ asset('storage/img/icon_gmail.png') }}" alt="GMAIL">
            </a>
        </div>
        <h2>recepcion@bucarelia.com.co</h2>
        <div class="iconhora">
            <a href="#">
                <img src="{{ asset('storage/img/icon_hora.png') }}" alt="HORARIO ATENION">

            </a>
        </div>
        <H2> LV 6:00-3P S 6:00-11:00</H2>

    </div>

    <div class="menu">
        <input type="checkbox" id="check">
        <label for="check" class="boton">CONTACTOS</label>
        <div id="opciones">
            <a href="#"> <img src="{{ asset('storage/img/icon_telefono.png') }}" alt="PHONE"></a>
            <a href="#"> <img src="{{ asset('storage/img/icon_gmail.png') }}" alt="GMAIL"></a>
            <a href="#"> <img src="{{ asset('storage/img/icon_hora.png') }}" alt="HORARIO ATENION"></a>
        </div>
    </div>



    <footer>
        <p>
            Lorem ipsum dolor, sit amet consectetur adipisicing elit. Consequuntur molestiae non facere totam, iusto ex quas
            consectetur, aliquid quis reprehenderit enim, qui deleniti neque quae sapiente. Quibusdam laudantium asperiores
            eum.123
        </p>
    </footer>
@endsection
