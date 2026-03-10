@extends('layouts.plantilla')


@section('meta_description', 'Al conocer nuestra empresa, sabras que es la mejor en el campo de la estracci√≥n de aceite de palma africana')
@section('titulo','Bucarelia-qui√©nes somos')

@section('ContainerGlobal')

<style>
    /* Tablet (768px en adelante) */
    @media (max-width: 768px) {
        .img_portada img {
        width: 100%;
        height: 300px;
        object-fit: contain;
        margin-bottom:-150px;
    }
    }
</style>


<div class="conten_img_portadas">
    <div class="img_portada ">
      

        <img src="{{ asset('storage/img/portada_somos.jpg') }}" class="d-block" alt="Nosotros">
        
    </div>
</div>


 <div class="conten_info_fila">
    <div class="fila">
         <div class="imagen">
            <img src="{{ asset('storage/img/mision.png') }}" alt="Misi®Æn" />
        </div>
        <div class="texto" style=" text-align: justify;">
            <h1 style="margin-top:50px; color:green;font-weight: bold;">Nuestra Misi&oacute;n</h1>
            <h3 >Producimos y transformamos palma de aceite con excelencia, responsabilidad y compromiso con la sostenibilidad, entregando productos de alta calidad y servicios t&eacute;cnicos especializados al sector agroindustrial. Promovemos el desarrollo agr&iacute;cola responsable mediante pr&aacute;cticas innovadoras y una gesti&oacute;n &eacute;tica, generando valor para nuestros clientes, colaboradores, comunidades y el entorno.</h3>
        </div>
       
    </div>

    <div class="fila fila-invertida">
         <div class="imagen">
            <img src="{{ asset('storage/img/vision.png') }}" alt="Visi®Æn" />
        </div>
        <div class="texto" style=" text-align: justify;">
            <h1 style="margin-top:50px; color:green;font-weight: bold;">Nuestra Visi&oacute;n</h1>
            <h3>Ser en 2030 una empresa referente del sector palmero colombiano por su eficiencia operativa, innovaci&oacute;n sostenible y contribuci&oacute;n significativa al desarrollo rural y ambiental del pa&iacute;s.</h3>
        </div><br><br><br>
       
    </div>

    <div class="fila">
        <div class="imagen">
            <img src="{{ asset('storage/img/valores.png') }}" alt="Valores" />
        </div>
        <div class="texto" style=" text-align: justify;">
            <h1 style="margin-top:50px; color:green;font-weight: bold;">Valores Corporativos</h1>
            <h3>>> Compromiso</h3><br>
            <h3>>> Excelencia</h3><br>
            <h3>>> Transparencia</h3><br>
            <h3>>> Respeto</h3><br>
            <h3>>> Confiabilidad</h3><br>
            <h3>>> Sinerg&iacutea</h3><br>
            <h3>>> Competitividad</h3><br>
        </div>
        
    </div>
</div>
@include('components.barra-de-contacto')

<style>
    .fila {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin: 40px 0;
    padding: 0 5vw;
    gap: 30px;
}

.fila-invertida {
    flex-direction: row-reverse;
}

.fila .texto {
    flex: 1;
}

.fila .texto h2 {
    font-size: 2em;
    margin-bottom: 10px;
    color: #1b4f22;
}

.fila .texto p {
    font-size: 1.1em;
    line-height: 1.5;
    color: #444;
}

.fila .imagen {
    flex: 1;
    text-align: center;
}

.fila .imagen img {
    width: 100%;
    max-width: 500px;
    height: auto;
    object-fit: cover;
    border-radius: 10px;
}

/* Responsive para m®Ævil */
@media (max-width: 768px) {
    .fila, .fila-invertida {
        flex-direction: column !important;
        text-align: center;
    }

    .fila .texto, .fila .imagen {
        width: 100%;
    }
}

</style>


@endsection