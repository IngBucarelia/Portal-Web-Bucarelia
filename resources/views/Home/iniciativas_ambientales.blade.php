@extends('layouts.plantilla')

@section('meta_description', 'Trabajamos de la mano con el medio ambiente construyendo ambiente sostenible en la región de Puerto Wilches')

@section('titulo','Bucarelia-iniciativas-ambientales')

@section('ContainerGlobal')
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
<div class="conten_img_portadas">
    <div class="img_portada">
        <img src="{{ asset('storage/img/portada_iniciativas_amb.jpg') }}" alt="Historia bucarelia">
    </div>
</div>

<div class="conten_ambientales">
    <div class="contenedores">
        <div class="conten_inf">
            <div class="icon_amb">
                <img src="{{ asset('storage/img/agua.jpg') }}"   style="width: 390px;
                max-width: 900px !important;
                height: 400px;
                margin-top: 80px;
                object-fit: fill;margin-right: 20px !important;" class="d-block" alt="Gestion Agua ">
            </div>
            <div class="conten_inf_amb" style="margin-top:67px !important"><br>
                <h2>Gestión del Agua</h2>
                <p class="texto-corto">
                    Estamos comprometidos con la protección y conservación del recurso hídrico. Participamos en proyectos como "Bosques para el Agua" y la red ABC en colaboración con la DWA.
                </p>
                <p class="texto-completo">
                    A través de estos proyectos, buscamos preservar este recurso vital mediante la reforestación con especies nativas de la zona y la implementación de estrategias para prevenir la contaminación.
                    <br><br>
                    El segundo proyecto en el que participamos es la red ABC (Agua, Biodiversidad y Clima), en colaboración con la DWA (Autoridad del Agua en Holanda), corporaciones ambientales y otras entidades. Esta red trabaja de manera conjunta en el proceso "InspiraAgua", que tiene como objetivo principal la protección del recurso hídrico y la gestión sostenible del agua.
                    <br><br>
                    A través de nuestra participación en estos proyectos, reafirmamos nuestro compromiso con la preservación del agua, reconociendo su importancia vital para el medio ambiente y la comunidad en general.
                </p>
                <button class="leer-mas">Leer más</button>
            </div>
        </div>

        <div class="conten_inf">
            <div class="icon_amb">
                <img src="{{ asset('storage/img/residuos.jpg') }}"  style="width: 390px;
                max-width: 900px !important;
                height: 400px;
                margin-top: 80px;
                object-fit: fill;" class="d-block" alt="Residuos Splidos">
            </div>
            <div class="conten_inf_amb">
                <h2>Gestión de residuos sólidos</h2>
                <p class="texto-corto">
                    Implementamos acciones para reducir plásticos, proporcionando porta-comidas reutilizables y apoyando recicladores locales.
                </p>
                <p class="texto-completo">
                    Además, estamos comprometidos con el apoyo a los recicladores informales de la zona, facilitándoles la recolección de botellas limpias y secas. También nos hemos involucrado en la recolección de tapas para apoyar a niños con cáncer.
                    <br><br>
                    Con el fin de promover una cultura de reducción y reciclaje, llevamos a cabo campañas de formación dirigidas a nuestros colaboradores. Estas iniciativas tienen como objetivo mejorar la separación en la fuente y reducir la cantidad de residuos generados.
                    <br><br>
                    Mediante estas acciones, reafirmamos nuestro compromiso con la gestión sostenible de los residuos sólidos y trabajamos día a día para mejorar nuestro impacto ambiental.
                </p>
                <button class="leer-mas">Leer más</button>
            </div>
        </div>

        <div class="conten_inf">
            <div class="icon_amb">
                <img src="{{ asset('storage/img/diversidad.jpg') }}" style="width: 390px;
    max-width: 900px !important;
    height: 400px;
    margin-top: 80px;
    object-fit: fill;" class="d-block" alt="Biodiversidad">
            </div>
            <div class="conten_inf_amb">
                <h2>Gestión de la biodiversidad</h2>
                <p class="texto-corto">
                    Realizamos estudios de Altos Valores de Conservación para proteger ecosistemas clave y promovemos el rescate de fauna en peligro.
                </p>
                <p class="texto-completo">
                    Adelantamos importantes estudios de Altos Valores de Conservación (AVC), los cuales nos han permitido identificar y delimitar nuestras zonas de alto valor de conservación. Estas áreas son protegidas de manera activa por la compañía, garantizando la preservación de su riqueza natural.
                    <br><br>
                    Además, llevamos a cabo actividades de avistamiento y registro de fauna en estas zonas, contribuyendo al monitoreo y conservación de la biodiversidad local. En un esfuerzo por proteger y preservar la vida silvestre, hemos participado en el rescate de animales en peligro.
                    <br><br>
                    Estas acciones reflejan nuestro compromiso con la protección y conservación del medio ambiente y la biodiversidad.
                </p>
                <button class="leer-mas">Leer más</button>
            </div>
        </div>
    </div>
</div>@include('components.barra-de-contacto')


<style>
    .contenedores {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        align-items: flex-start;
        margin-top:-300px !important;
        

    }

    .conten_inf {
    flex: 1;
    min-width: 300px;
    max-width: 30%;
    background: #f9f9f9;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    text-align: center;
    overflow: hidden;
    transition: all 0.3s ease-in-out;
    min-height: 150px; /* Altura mínima para que no se vea demasiado pequeño */
    margin-top:210px;
}

    .icon_amb img {
        width: 100px;
        margin-top:120px;
    }

    .texto-completo {
        display: none;
        transition: all 0.3s ease-in-out;
    }

    .leer-mas {
        background-color: #0a8f368b;
        color: white;
        border: none;
        padding: 8px 15px;
        margin-top: 10px;
        cursor: pointer;
        border-radius: 5px;
        display: block;
        width: 100px;
        margin: auto;
    }

    .leer-mas:hover {
        background-color: #0056b3;
    }
    
    @media (max-width: 768px) {
    .contenedores {
        flex-direction: column;
        align-items: center;
        margin-top: 0 !important;
    }

    .conten_inf {
        max-width: 100%;
        margin-top: -50px;
    }

    .icon_amb img {
        width: 100%;
        height: auto;
        margin-top: 20px;
        object-fit: contain;
        margin-left:-40px;
    }

    .img_portada img {
        width: 100%;
        height: 150px;
        object-fit: cover;
    }
}

</style>

<script>
    document.querySelectorAll('.leer-mas').forEach(button => {
        button.addEventListener('click', function () {
            let parent = this.parentElement;
            let fullText = parent.querySelector('.texto-completo');

            if (fullText.style.display === 'none' || fullText.style.display === '') {
                fullText.style.display = 'block';
                parent.parentElement.style.height = 'auto'; // Ajuste dinámico
                this.innerText = 'Leer menos';
            } else {
                fullText.style.display = 'none';
                parent.parentElement.style.height = 'auto'; // Se mantiene el ajuste
                this.innerText = 'Leer más';
            }
        });
    });
</script>

@endsection
