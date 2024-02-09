@extends('layouts.plantilla')



@section('titulo','INICIO')

@section('ContainerGlobal')
<div class="contenlogo">
    <img class="logovueltas" src="{{ asset('storage/img/p3.jpg') }}" alt=""> 
   
</div>
<div class="conbody">


    <nav class="nav-bar">
        <div class="container">
            <input type="checkbox" id="drop-down-cbox"/>
            <label for="drop-down-cbox">
                <span></span>
            <span></span>
            <span></span>
        </label>
        <ul class="main-nav small-caps">
            <li><a href="#">INICIO</a></li>
            <li><span>NOSOTROS</span>
                <ul>
                <li><a href="{{route('nostros')}}">Quienes somos</a> </li>
              <li> <a href="{{route('org')}}">ORGANIGRAMA</a></li>
              <li>  <a href="{{route('his')}}">HISTORIA</a></li>
                </ul>
            </li>

            <li><span>List of Work</span>
                <ul>
                    <li><a href="#">Codepen</a></li>
                    <li><a href="">Behance</a></li>
                    <li><a href="#">Github</a></li>
                </ul>
            </li>
            <li><span>Contacto</span>
                <ul>
                    <li><a href="#">Codepen</a></li>
                    <li><a href="">Behance</a></li>
                    <li><a href="#">Github</a></li>
                </ul>
            </li>
            <li><span>Contacto</span>
                <ul>
                    <li><a href="#">Codepen</a></li>
                    <li><a href="">Behance</a></li>
                    <li><a href="#">Github</a></li>
                </ul>
            </li>

            <li><span>Contacto</span>
                <ul>
                    <li><a href="#">Codepen</a></li>
                    <li><a href="">Behance</a></li>
                    <li><a href="#">Github</a></li>
                </ul>
            </li>

            <li><span>Contacto</span>
                <ul>
                    <li><a href="#">Codepen</a></li>
                    <li><a href="">Behance</a></li>
                    <li><a href="#">Github</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

</div>



<div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
<div class="carousel-inner">
  <div class="carousel-item active" data-bs-interval="1000">
    <img src="{{ asset('storage/img/p5.jpg') }}" class="d-block w-100" alt="...">
  </div>
  <div class="carousel-item" data-bs-interval="1000">
    <img src="{{ asset('storage/img/p4.jpg') }}" class="d-block w-100" alt="...">
  </div>
  <div class="carousel-item">
    <img src="{{ asset('storage/img/p3.jpg') }}" class="d-block w-100" alt="...">
  </div>
</div>
<button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
  <span class="visually-hidden">Previous</span>
</button>
<button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
  <span class="carousel-control-next-icon" aria-hidden="true"></span>
  <span class="visually-hidden">Next</span>
</button>
</div>
<h1>hola</h1>
<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolore quod illum fugit, quae dolorem hic autem culpa minus iste molestias rem, laborum quia doloremque eos, voluptates accusantium ea quaerat nostrum.</p>
<div class="menu-lateral">

    <div class="icontelefono">
        <a href="#">
            <img  src="{{ asset('storage/img/icon_telefono.PNG') }}" alt="PHONE">
        </a>
    </div>
    <h2>+57 6076594785</h2>
    <div class="icongmail">
        <a href="#">
            <img  src="{{ asset('storage/img/icon_gmail.PNG') }}" alt="GMAIL">
        </a>
    </div>
    <h2>recepcion@bucarelia.com.co</h2>
    <div class="iconhora">
        <a href="#">
            <img  src="{{ asset('storage/img/icon_hora.PNG') }}" alt="HORARIO ATENION">
         
        </a>
    </div>
    <H2>  LV 6:00-3P S 6:00-11:00</H2>


 
</div>

@endsection