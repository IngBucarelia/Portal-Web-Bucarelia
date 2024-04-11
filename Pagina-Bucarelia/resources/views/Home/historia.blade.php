@extends('layouts.plantilla')



@section('titulo','HISTORIA')

@section('ContainerGlobal')
<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_his.png') }}" alt="Historia bucarelia">
    
    </div>
</div>

@include('components.barra-de-contacto')
<div class="conten_historia">
    <div class="columna">
        <h1>Hacemos</h1>
        <h1>Palmicultura Sostenible</h1>
        <p>En Palmas Oleaginosas Bucarelia, abrazamos la palmicultura sostenible con 
            estándares de calidad superiores. Protegemos nuestro entorno, promovemos el
             progreso de nuestras comunidades y creamos un ambiente de crecimiento para nuestros colaboradores. Juntos,
             avanzamos hacia un futuro más brillante y sostenible.</p>
    </div>
    <div class="columna">
        <div class="conten_img_historia">
            <img src="{{ asset('storage/img/his2.jpg') }}" alt="Historia bucarelia">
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
            <img src="{{ asset('storage/img/his1.jpg') }}" alt="Historia bucarelia">
        </div>
    </div>
</div>

<h1 class="h1_his">Imagenes antiguas</h1>
<div class="banner_contenido">
    <figure class="icon-cards">
        <div class="icon-cards__content">
          <div class="icon-cards__item d-flex align-items-center justify-content-center"><span class="h1">
            <img src="{{ asset('storage/img/img_historia1.jpg') }}" alt="img1">    
        </span></div>
          <div class="icon-cards__item d-flex align-items-center justify-content-center"><span class="h1">
            <img src="{{ asset('storage/img/img_historia2.jpg') }}" alt="img5">    
        </span></div>
        
        <div class="icon-cards__item d-flex align-items-center justify-content-center"><span class="h1">
            <img src="{{ asset('storage/img/img_historia3.jpg') }}" alt="img4">    
        </span></div>

        <div class="icon-cards__item d-flex align-items-center justify-content-center"><span class="h1">
            <img src="{{ asset('storage/img/img_historia4.jpg') }}" alt="img4">    
        </span></div>
        
        </div>
      </figure>
      
</div>

<div class="conten_actualidad">
    <div class="conten_inicios">
         <h1>En la actualidad</h1> 

         
        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Neque, ad amet cum accusantium
            optio enim dolorum sit quasi iure reprehenderit
            saepe aut ducimus aliquam et atque! Repellat necessitatibus porro placeat! Lorem ipsum
            dolor sit amet consectetur adipisicing elit. Minima enim nostrum facilis laborum, inventore culpa sapiente
            soluta praesentium non doloribus ab laudantium impedit atque aperiam ex eos voluptatum sit ut? 
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Esse ab quidem excepturi nesciunt eaque
            voluptates corporis, dolorum asperiores molestiae 
            quibusdam illum, praesentium laborum inventore, dolorem explicabo possimus. Aut, velit earum. Lorem ipsum
            dolor sit amet consectetur adipisicing elit. Omnis quidem exercitationem recusandae voluptatum doloribus.
            Commodi deleniti
            libero beatae laboriosam. At dolorum explicabo voluptatibus id iste possimus nam omnis, saepe magni!</p>

    
            <div class="conten_img_usos">
    
                <img src="{{ asset('storage/img/img_usos_productos/1.png') }}" class="d-block" alt="...">
                <img src="{{ asset('storage/img/img_usos_productos/2.png') }}" class="d-block" alt="...">
                <img src="{{ asset('storage/img/img_usos_productos/3.png') }}" class="d-block" alt="...">
                <img src="{{ asset('storage/img/img_usos_productos/4.png') }}" class="d-block" alt="...">
                <img src="{{ asset('storage/img/img_usos_productos/5.png') }}" class="d-block" alt="...">
              
            
            </div>
    </div>
</div>




@endsection