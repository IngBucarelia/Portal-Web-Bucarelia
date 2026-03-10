@extends('layouts.plantilla')

@section('meta_description', 'Ahora tienes más opciones para que puedas dejar tu PQRS por ello te traemos el formulario de pqrs')
@section('titulo', 'Bucarelia-formulario-de-pqrs')

@section('ContainerGlobal')

<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_pqrs.jpg') }}" class="d-block" alt="portada de pqrs">
    </div>
</div>

<div class="row">
    <div class="formulario_pqrs" style="margin-top: -140px;">
        <form id="forms" action="{{ route('datapqrs') }}" method="post" enctype="multipart/form-data">
            @csrf
            <h1>Formulario De PQRS</h1>

            <!-- Primer Acordeón: Tipo de PQRS y Medio de Respuesta -->
            <div class="accordion" id="accordionPQRS">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Tipo de PQRS y Medio de Respuesta
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionPQRS">
                        <div class="accordion-body">
                            <fieldset>
                                <legend><span class="number"></span>Tipo de PQRS</legend>
                                <br>
                                <label class="light" for="peticion">Petición</label>
                                <input type="hidden" name="peticion" value="0">
                                <input type="checkbox" id="peticion" name="peticion" value="Petición" {{ old('peticion') == 'Petición' ? 'checked' : '' }}>

                                <label class="light" for="quejareclamo">Quejas o Reclamo</label>
                                <input type="hidden" name="quejareclamo" value="0">
                                <input type="checkbox" id="quejareclamo" name="quejareclamo" value="Queja reclamo" {{ old('quejareclamo') == 'Queja reclamo' ? 'checked' : '' }}>

                                <label class="light" for="reconocimiento">Reconocimiento</label>
                                <input type="hidden" name="reconocimiento" value="0">
                                <input type="checkbox" id="reconocimiento" name="reconocimiento" value="Reconocimiento" {{ old('reconocimiento') == 'Reconocimiento' ? 'checked' : '' }}>

                                <label class="light" for="sugerencia">Sugerencia</label>
                                <input type="hidden" name="sugerencia" value="0">
                                <input type="checkbox" id="sugerencia" name="sugerencia" value="Sugerencia" {{ old('sugerencia') == 'Sugerencia' ? 'checked' : '' }}>
                                <br>
                                @error('peticion')
                                <span class="text-red-500">{{ $message }}</span>
                                @enderror
                                <br>

                                <br>
                                <legend><span class="number"></span>Marque la casilla si su PQRS es anónima</legend>
                                <br>
                                <input type="hidden" name="anonimo" value="0">
                                <label class="light" for="anonimo">PQRS anónima.</label>
                                <input type="checkbox" id="anonimo" name="anonimo" value="Anónimo" {{ old('anonimo') == 'Anónimo' ? 'checked' : '' }} onchange="mostrarCampos()">

                                <br>
                                @error('anonimo')
                                <span class="text-red-500">{{ $message }}</span>
                                @enderror
                                <br>

                                <legend><span class="number"></span>Marque la casilla si usted es:</legend>
                                <label class="light" for="empleados">Empleados.</label>
                                <input type="hidden" name="empleados" value="0">
                                <input type="checkbox" id="empleados" name="empleados" value="Empleado" {{ old('empleados') == 'Empleado' ? 'checked' : '' }}>

                                <label class="light" for="contratista">Contratista.</label>
                                <input type="hidden" name="contratista" value="0">
                                <input type="checkbox" id="contratista" name="contratista" value="Contratista" {{ old('contratista') == 'Contratista' ? 'checked' : '' }}>

                                <label class="light" for="visitante">Visitante.</label>
                                <input type="hidden" name="visitante" value="0">
                                <input type="checkbox" id="visitante" name="visitante" value="Visitante" {{ old('visitante') == 'Visitante' ? 'checked' : '' }}>

                                <label class="light" for="comunidad">Comunidad.</label>
                                <input type="hidden" name="comunidad" value="0">
                                <input type="checkbox" id="comunidad" name="comunidad" value="Comunidad" {{ old('comunidad') == 'Comunidad' ? 'checked' : '' }}>

                                <label class="light" for="proveedor">Proveedor.</label>
                                <input type="hidden" name="proveedor" value="0">
                                <input type="checkbox" id="proveedor" name="proveedor" value="Proveedor" {{ old('proveedor') == 'Proveedor' ? 'checked' : '' }}>

                                <label class="light" for="conductor">Conductor.</label>
                                <input type="hidden" name="conductor" value="0">
                                <input type="checkbox" id="conductor" name="conductor" value="Conductor" {{ old('conductor') == 'Conductor' ? 'checked' : '' }}>

                                <br>
                                <label class="light" for="otro">Otro ¿Cuál?.</label>
                                <input type="text" id="cual" name="cual" value="{{ old('cual') }}" placeholder="Escribe aquí cuál eres">

                                @error('empleados')
                                <span class="text-red-500">{{ $message }}</span>
                                @enderror
                                <br>
                                <br>
                                <legend><span class="number"></span>A través de qué medio desea recibir la respuesta</legend>

                                <label class="light" for="recepcion">Dirección Recepción.</label>
                                <input type="hidden" name="recepcion" value="0">
                                <input type="checkbox" id="recepcion" name="recepcion" value="Recepción" {{ old('recepcion') == 'Recepción' ? 'checked' : '' }} onchange="mostrarCamposEscrito()">

                                <label class="light" for="celular_ch">Celular(Whatsapp).</label>
                                <input type="hidden" name="celular_ch" value="0">
                                <input type="checkbox" id="celular_ch" placeholder="Ingrese su celular" name="celular_ch" value="Celular" {{ old('celular_ch') == 'Celular' ? 'checked' : '' }} onchange="mostrarCamposEscrito()">
                                <br>

                                <label class="light" for="correo_ch">Correo.</label>
                                <input type="hidden" name="correorespuesta_ch" value="0">
                                <input type="checkbox" id="correorespuesta_ch" placeholder="correo de respuesta" name="correorespuesta_ch" value="Correo" {{ old('correorespuesta_ch') == 'Correo' ? 'checked' : '' }} onchange="mostrarCamposEscrito()">
                                <br>

                                @error('recepcion')
                                <span class="text-red-500">{{ $message }}</span>
                                @enderror
                                <br>
                                <br>
                            </fieldset>
                        </div>
                    </div>
                </div>

                <!-- Segundo Acordeón: Información Personal -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Información Personal
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionPQRS">
                        <div class="accordion-body">
                            <label id="nombreLabel" for="nombre">Nombre:</label>
                            <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ingresa tu nombre">

                            @error('nombre')
                            <span class="text-red-500">{{ $message }}</span>
                            @enderror
                            <br>
                            <br>
                            <label id="celularLabel" for="celular">Celular:</label>
                            <input type="text" id="celular" name="celular" value="{{ old('celular') }}" maxlength="10" placeholder="Ingresa un celular donde llegue tu respuesta">

                            @error('celular')
                            <span class="text-red-500">{{ $message }}</span>
                            @enderror
                            <br>
                            <br>

                            <label id="correoLabel" for="correo">Correo:</label>
                            <input type="text" id="correo" name="correorespuesta" value="{{ old('correorespuesta') }}" placeholder="Ingresa un correo donde llegue tu respuesta">

                            @error('correorespuesta')
                            <span class="text-red-500">{{ $message }}</span>
                            @enderror
                            <br>
                            <br>
                            <label id="direccion_label" for="direccion">Dirección recepción:</label>
                            <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" placeholder="Ingrese una dirección donde llegue tu respuesta">
                            <br>
                            @error('direccion')
                            <span class="text-red-500">{{ $message }}</span>
                            @enderror
                            <br>
                            <br>
                        </div>
                    </div>
                </div>

                <!-- Tercer Acordeón: Documentos y Descripción -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Documentos y Descripción
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionPQRS">
                        <div class="accordion-body">
                            <label for="descripcion">Descripción:</label>
                            <textarea id="descripcion" name="descripcion" rows="3" maxlength="300">@if (!old('descripcion'))Resume brevemente el motivo de su PQRS manifestando claramente los hechos @endif{{ old('descripcion') }}</textarea>

                            @error('descripcion')
                            <span class="text-red-500">{{ $message }}</span>
                            @enderror
                            <br>
                            <br>

                            <div class="mb-3">
                                <label class="form-label">Adjuntar evidencia</label>
                                <input class="form-control" type="file" name="archivo_pqrs">
                            </div>
                            <br>
                            <br>
                            <style>
                                .titulo-seccion {
    font-size: 1.8rem; /* Ajusta el tamaño según sea necesario */
    font-weight: bold;
    color: #185504; /* Verde oscuro */
    margin-bottom: 10px;
}
                            </style>
                            <div class="conten_actualidad">
                              <div class="conten_inicios" style="margin-top:-50px">
                                <h1 style="margin-top:-20px">Tratamiento de datos</h1>
                                <li>En cumplimiento de la Ley 1581 de 2012 y el Decreto 1377 de 2013, por medio del presente documento, <strong>Palmas Oleaginosas Bucarelia</strong> informa a los usuarios del sitio web www.bucarelia.com.co sobre las políticas de tratamiento de datos personales.</li>
                            
                                <!-- Sección 1: Responsable del tratamiento -->
                                <section class="seccion">
                                    <h2 class="titulo-seccion" >1. Responsable del tratamiento:</h2>
                                    <li><strong>Nombre:</strong> Palmas Oleaginosas Bucarelia</li>
                                    <li><strong>Dirección:</strong> Calle 20 # 29 - 71, Barrio San Alonso</li>
                                    <li><strong>Teléfono:</strong> +576598850</li>
                                    <li><strong>Correo electrónico:</strong> bucarelia@bucarelia.com.co</li><br>
                                </section>
                            
                                <!-- Sección 2: Finalidad del tratamiento -->
                                <section class="seccion">
                                    <h2 class="titulo-seccion">2. Finalidad del tratamiento:</h2>
                                    <li>Los datos personales recolectados a través del formulario serán utilizados para:</li>
                                    <ul>
                                        <li>Gestionar su petición, queja, reclamo o sugerencia.</li>
                                        <li>Contactarlo para obtener información adicional.</li>
                                        <li>Investigar y resolver su solicitud.</li>
                                        <li>Informarle sobre el estado de su solicitud.</li>
                                        <li>Brindar una respuesta oportuna y efectiva a su PQRS.</li>
                                        <li>Mejorar la calidad de nuestros servicios.</li>
                                        <li>Cumplir con obligaciones legales.</li>
                                    </ul>
                                </section>
                            
                                <!-- Sección 3: Datos personales recolectados -->
                                <section class="seccion">
                                    <h2 class="titulo-seccion">3. Datos personales recolectados:</h2>
                                    <li>Los datos personales que se recolectarán a través del formulario son:</li>
                                    <ul>
                                        <li>Nombre completo</li>
                                        <li>Correo electrónico</li>
                                        <li>Teléfono</li>
                                        <li>Otros datos relevantes para la finalidad del tratamiento</li>
                                    </ul>
                                </section>
                            
                                <!-- Sección 4: Derechos de los titulares de los datos -->
                                <section class="seccion">
                                    <h2 class="titulo-seccion">4. Derechos de los titulares de los datos:</h2>
                                    <li>Los titulares de los datos personales tienen derecho a:</li>
                                    <ul>
                                        <li>Conocer, actualizar y rectificar sus datos personales.</li>
                                        <li>Solicitar la supresión de sus datos personales.</li>
                                        <li>Revocar la autorización otorgada para el tratamiento de sus datos personales.</li>
                                        <li>Solicitar la portabilidad de sus datos personales.</li>
                                        <li>Presentar quejas ante la Superintendencia de Industria y Comercio por el tratamiento de sus datos personales.</li>
                                    </ul>
                                </section>
                            
                                <!-- Sección 5: Mecanismos para ejercer los derechos -->
                                <section class="seccion">
                                    <h2 class="titulo-seccion">5. Mecanismos para ejercer los derechos:</h2>
                                    <li>Los titulares de los datos personales podrán ejercer sus derechos mediante los siguientes canales:</li>
                                    <ul>
                                        <li><strong>Correo electrónico:</strong> bucarelia@bucarelia.com.co</li>
                                        <li><strong>Teléfono:</strong> +576598850</li>
                                        <li><strong>Dirección:</strong> Calle 20 # 29 - 71, Barrio San Alonso</li>
                                    </ul>
                                    <div class="aceptacion">
                                        <label class="light">
                                            <input type="hidden" name="politica_ch" value="0">
                                            <input type="checkbox" id="politica_ch" name="politica_ch"> Acepto.
                                        </label>
                                        @error('politica_ch')
                                            <span class="text-red-500">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </section>
                            </div>

                                  </section>
                          
                                  <!-- Checkbox de aceptación -->
                                  
                              </div>
                          </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Botón de Enviar -->
            <button class="button" style="width:200px !important;text-align: center; display: block;
    margin: 20px auto;" type="submit">ENVIAR PQRS</button>
        </form><br><br>
        @include('components.barra-de-contacto')


        @if(session()->has('alerta'))
        <script>
            alert('{{ session('alerta') }}');
        </script>
        @endif
        @if(session()->has('alerta_politica'))
        <script>
            alert('{{ session('alerta_politica') }}');
        </script>
        @endif
    </div>
</div>

<script>
function mostrarCampos() {
    var anonimoCheckbox = document.getElementById('anonimo');
    var nombreInput = document.getElementById('nombre');
    var nombreLabel = document.getElementById('nombreLabel');

    if (anonimoCheckbox.checked) {
        nombreInput.style.display = 'none';
        nombreLabel.style.display = 'none';
    } else {
        nombreInput.style.display = 'block';
        nombreLabel.style.display = 'block';
    }
}

function mostrarCamposEscrito() {
    var recepcionCheckbox = document.getElementById('recepcion');
    var celularCheckbox = document.getElementById('celular_ch');
    var correoCheckbox = document.getElementById('correorespuesta_ch');
    var correoLabel = document.getElementById('correoLabel');
    var correoInput = document.querySelector('input[name="correorespuesta"]');
    var celularLabel = document.getElementById('celularLabel');
    var celularInput = document.getElementById('celular');
    var direccion_label = document.getElementById('direccion_label');
    var direccionInput = document.getElementById('direccion');

    // Mostrar u ocultar campos según las selecciones
    if (recepcionCheckbox.checked) {
        direccion_label.style.display = 'block';
        direccionInput.style.display = 'block';
    } else {
        direccion_label.style.display = 'none';
        direccionInput.style.display = 'none';
    }

    if (celularCheckbox.checked) {
        celularLabel.style.display = 'block';
        celularInput.style.display = 'block';
    } else {
        celularLabel.style.display = 'none';
        celularInput.style.display = 'none';
    }

    if (correoCheckbox.checked) {
        correoLabel.style.display = 'block';
        correoInput.style.display = 'block';
    } else {
        correoLabel.style.display = 'none';
        correoInput.style.display = 'none';
    }
}
</script>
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
/* Aquí van los estilos */
.aceptacion {
    margin-top: 30px;
    padding: 15px;
    background-color: #ecf0f1;
    border-radius: 8px;
    border: 1px solid #bdc3c7;
}

</style>

@endsection