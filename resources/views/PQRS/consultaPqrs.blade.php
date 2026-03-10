@extends('layouts.plantilla')

@section('meta_description',
    'Con nosotros no tienes que preocuparte, Bucarelia te facilita todo consulta las PQRS en la
    web.')

@section('titulo', 'Bucarelia-Consulta-pqrs')

@section('ContainerGlobal')
<style>
    @media (max-width: 768px) {
     .img_portada img {
        width: 100%;
        height: 300px;
        object-fit: contain;
        margin-bottom:-150px;
    }
    .contenedor {
        display: flex;
        flex-direction: column;
        align-items: center; /* Opcional: centra horizontalmente los elementos */
        width: 100%;
    }

    .contenedor > div {
        width: 100%; /* Hace que cada div hijo ocupe todo el ancho disponible */
        margin-bottom: 10px; /* Espacio entre elementos */
    }
}
</style>
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_pqrs.jpg') }}" class="d-block" alt="portada de pqrs">
    </div>
    <div class="row" style="margin-top: 10px">
        <div class="formulario_pqrs">
            <form id="forms" action="">
                <h1>Consulta de PQRS</h1>
                <input class="form-control" type="search" name="radicado" id="radicado" placeholder="Ingrese su radicado">
                <br>
                <input class="btn btn-success" type="submit" value="Buscar">
            </form>
        </div>


        <h1 id="respuesta-title" style="display: none; text-center">Respuesta de PQRS</h1>
        <p id="respuesta-content"
            style="display: none; max-width: 700px; margin: 0 auto; padding: 0 10px; text-align: justify;"> </p>


    </div>
    @include('components.barra-de-contacto')

    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
    <script>
        $(document).ready(function() {
            $('#forms').on('submit', function(event) {
                event.preventDefault();
                

                var radicado = $('#radicado').val();

                $.ajax({
                    url: '/datos-radicado',
                    method: 'GET',
                    data: {
                        radicado: radicado
                    },
                    success: function(data) {
                        if (!data.respuesta) {
                            alert(
                            'No Se ha dado respuesta a la PQRS del radicado que ingreso.');
                        } else {

                            $('.formulario_pqrs').hide();
                            $('#respuesta-title').show();
                            console.log('resppuesta: ' + data.respuesta);
                            $('#respuesta-content').show().text(data.respuesta);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error al obtener la respuesta de PQRS:', error);
                        alert(
                            'Hubo un error al consultar la PQRS ya que no existe el radicado. Por favor, inténtelo de nuevo.');
                    }
                });
            });
        });
    </script>
@endsection
