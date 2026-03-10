@extends('layouts.plantilla')


@section('meta_description', 'Hemos echo historia a lo largo de los años haciendo desarrollo sostenible en palmas Olaginosas Bucarelia')
@section('titulo','Bucarelia-historia')

@section('ContainerGlobal')
<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_his.jpg') }}" alt="Historia bucarelia">

    </div>
</div>

<div class="conten_historia"><br><br>
    <div class="columna" style="margin-top: -50px !important">
        <h1 style="margin-top: -30px;text-align: center; 
        font-family: Tahoma  Black; 
        font-weight: bold; 
        font-size: 60px; 
        color: #26552d; 
        ">Hacemos</h1>
        <h1 style="margin-top: -30px;text-align: center; 
        font-family: Tahoma  Black; 
        font-weight: bold; 
        font-size: 60px; 
        color: #26552d; 
        ">Palmicultura Sostenible</h1>
        <p>En Palmas Oleaginosas Bucarelia, abrazamos la palmicultura sostenible con
            estándares de calidad superiores. Protegemos nuestro entorno, promovemos el
             progreso de nuestras comunidades y creamos un ambiente de crecimiento para nuestros colaboradores. Juntos,
             avanzamos hacia un futuro más brillante y sostenible.</p>
    </div>
    <div class="columna">
        <div class="conten_img_historia">
            <img src="{{ asset('storage/img/his2.webp') }}" alt="Historia bucarelia">
            <p><strong>Historia bucarelia</strong> Bienvenidos a Palmas Oleaginosas Bucarelia,
                 una empresa con una historia arraigada en el corazón del Magdalena Medio.
                  Desde nuestra fundación el 7 de noviembre de 1960,
                   hemos cultivado un legado de compromiso y excelencia en la industria.
                    Con 4.768 hectáreas distribuidas en un solo núcleo y varios predios,
                     nuestras plantaciones y planta extractora se sitúan estratégicamente en la zona central,
                      a 20 km de Puerto Wilches, 35 km de Barrancabermeja, 142 km de Bucaramanga,
                       744 km de Cali, 636 km de Barranquilla y 474 km de Bogotá. Rodeados por el río Magdalena al oeste y el río Sogamoso al sur,
                 estamos ubicados a 47 km de la Troncal de la Paz.</p>
        </div>
    </div>
    <div class="columna">
        <div class="conten_img_historia">
            <p><strong>La empresa Bucarelia</strong> A lo largo de nuestra trayectoria, hemos enfrentado desafíos, incluida la enfermedad de pudrición de cogollo PC que golpeó a las plantaciones en el Magdalena Medio desde 2008.
                 Sin embargo, gracias al ingenio y la dedicación de nuestros colaboradores, hemos superado la adversidad. Hemos implementado nuevas estrategias, establecido relaciones comerciales sólidas y reavivado procesos de siembra para asegurar la continuidad de nuestra producción.
                  Actualmente, contamos con aproximadamente 170 proveedores de fruto, ubicados en diversas áreas,
                   y seguimos fortaleciendo nuestras relaciones comerciales para contribuir al desarrollo económico regional.</p>
            <img src="{{ asset('storage/img/his1.webp') }}" alt="Historia bucarelia">
        </div>
    </div>
</div><br><br><br><br>

<h1 class="h1_his" style="text-align: center; 
font-family: Tahoma  Black; 
font-weight: bold; 
font-size: 60px; 
color: #26552d; 
">Imagenes antiguas</h1>
<div class="banner_contenido">
    <figure class="icon-cards">
        <div class="icon-cards__content">
          <div class="icon-cards__item d-flex align-items-center justify-content-center"><span class="h1">
            <img src="{{ asset('storage/img/img_historia1.jpg') }}" alt="img1" loading="lazy">
        </span></div>
          <div class="icon-cards__item d-flex align-items-center justify-content-center"><span class="h1">
            <img src="{{ asset('storage/img/img_historia2.jpg') }}" alt="img5" loading="lazy">
        </span></div>

        <div class="icon-cards__item d-flex align-items-center justify-content-center"><span class="h1">
            <img src="{{ asset('storage/img/img_historia3.jpg') }}" alt="img4" loading="lazy">
        </span></div>

        <div class="icon-cards__item d-flex align-items-center justify-content-center"><span class="h1">
            <img src="{{ asset('storage/img/img_historia4.jpg') }}" alt="img4" loading="lazy">
        </span></div>

        </div>
      </figure>

</div>

<div class="conten_actualidad">
    <div class="conten_inicios">
         <h1 style="text-align: center; 
         font-family: Tahoma  Black; 
         font-weight: bold; 
         font-size: 60px; 
         color: #26552d; 
         margin-top:220px">En la actualidad</h1>


        <p style=" width: 1690px !important; max-width:1500px !important; text-align: justify;">En BUCARELIA, estamos comprometidos con la renovación constante de nuestras siembras.
             Apostamos por un cultivo sostenible y renovado que garantiza la calidad desde la semilla 
             hasta la cosecha.
            
             <br>
              Utilizamos exclusivamente semillas de calidad certificada y operamos un 
             vivero especializado donde cada planta es cuidadosamente monitoreada bajo los más altos 
             estándares de calidad.
             
             <br>
            Nos esforzamos por fomentar el conocimiento y asegurar un ambiente de trabajo seguro 
            en nuestras plantaciones.
            
            <br>
             Esto nos permite contar con un equipo de trabajadores comprometidos
             con el desarrollo integral de nuestra región y la sostenibilidad a largo plazo de nuestras
              operaciones.</p><br><br>


            <div class="conten_img_usos">

                <img src="{{ asset('storage/img/img_usos_productos/1.png') }}" class="d-block" alt="usos" loading="lazy">
                <img src="{{ asset('storage/img/img_usos_productos/2.png') }}" class="d-block" alt="usos" loading="lazy">
                <img src="{{ asset('storage/img/img_usos_productos/3.png') }}" class="d-block" alt="usos" loading="lazy">
                <img src="{{ asset('storage/img/img_usos_productos/4.png') }}" class="d-block" alt="usos" loading="lazy">
               


            </div>
    </div>@include('components.barra-de-contacto')

</div>
<style>
    /* Tablet (768px en adelante) */
    @media (max-width: 768px) {
        .img_portada img {
        width: 100%;
        height: 300px;
        object-fit: contain;
        margin-left:30px;
        margin-bottom:-150px;
    }
    }
</style>



@endsection
