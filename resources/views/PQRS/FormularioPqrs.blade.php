@extends('layouts.plantilla')

@section('meta_description', 'Ahora tienes más opciones para que puedas dejar tu PQRS por ello te traemos el formulario de pqrs')
@section('titulo', 'Bucarelia-formulario-de-pqrs')

@section('ContainerGlobal')
<style>
    .pqrs-form-page {
        --pqrs-green: #17612c;
        --pqrs-green-soft: #edf6ef;
        --pqrs-border: #dce8df;
        --pqrs-text: #26382a;
        --pqrs-muted: #68776b;
        width: 100%;
        max-width: none;
        margin: 0 auto 3rem;
        padding: 0;
        color: var(--pqrs-text);
        font-family: inherit;
    }

    .pqrs-form-page *,
    .pqrs-form-page *::before,
    .pqrs-form-page *::after {
        box-sizing: border-box;
    }

    .pqrs-form-page .conten_img_portadas {
        width: 100%;
        margin: 0;
    }

    .pqrs-form-page .img_portada {
        width: 100%;
        height: auto;
        max-height: none;
        margin: 0;
    }

    .pqrs-form-page .img_portada img {
        display: block;
        width: 100%;
        height: auto;
        max-height: none;
        object-fit: fill;
        border-radius: 0;
    }

    .pqrs-form-page .formulario_pqrs {
        display: block;
        width: 100%;
        margin: 0;
        padding: 2.5rem 1rem 0;
    }

    .pqrs-form__back {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        margin: 0 0 1rem;
        color: var(--pqrs-green);
        font-size: .88rem;
        font-weight: 700;
        text-decoration: none;
    }

    .pqrs-form__back:hover {
        color: #104c21;
        text-decoration: underline;
    }

    .pqrs-form-page #forms.pqrs-form {
        width: 100%;
        max-width: 900px;
        margin: 0 auto;
        padding: clamp(1rem, 3vw, 1.5rem);
        border: 1px solid var(--pqrs-border);
        border-radius: 1.1rem;
        background: #fff;
        box-shadow: 0 18px 42px -30px rgba(16, 48, 23, .42);
    }

    .pqrs-form__alert {
        margin: 0 0 1rem;
        padding: .85rem 1rem;
        border: 1px solid #d5e8d9;
        border-radius: .75rem;
        background: #f1f8f2;
        color: #215b31;
        font-size: .88rem;
        line-height: 1.5;
    }

    .pqrs-form__alert--error {
        border-color: #f0d2d2;
        background: #fff5f5;
        color: #9f2d2d;
    }

    .pqrs-form__alert ul {
        margin: .4rem 0 0;
        padding-left: 1.2rem;
    }

    .pqrs-form .accordion {
        display: grid;
        gap: .75rem;
        --bs-accordion-border-color: var(--pqrs-border);
        --bs-accordion-border-radius: .85rem;
        --bs-accordion-inner-border-radius: .8rem;
        --bs-accordion-btn-focus-box-shadow: 0 0 0 .2rem rgba(23, 97, 44, .12);
        --bs-accordion-active-color: #174b25;
        --bs-accordion-active-bg: #f4faf5;
    }

    .pqrs-form .accordion-item {
        overflow: hidden;
        border: 1px solid var(--pqrs-border);
        border-radius: .85rem;
        background: #fff;
    }

    .pqrs-form .accordion-button {
        min-height: 58px;
        gap: .75rem;
        padding: .9rem 1rem;
        color: #23432b;
        font-family: inherit;
        font-size: .96rem;
        font-weight: 700;
        box-shadow: none;
    }

    .pqrs-form .accordion-button:not(.collapsed) {
        box-shadow: inset 0 -1px 0 var(--pqrs-border);
    }

    .pqrs-form .accordion-button::before {
        content: attr(data-step);
        display: grid;
        width: 30px;
        height: 30px;
        flex: 0 0 30px;
        place-items: center;
        border-radius: 50%;
        background: var(--pqrs-green);
        color: #fff;
        font-size: .78rem;
        font-weight: 700;
    }

    .pqrs-form .accordion-button::after {
        margin-left: auto;
    }

    .pqrs-form .accordion-body {
        padding: clamp(.9rem, 2.5vw, 1.35rem);
    }

    .pqrs-form fieldset {
        min-width: 0;
        margin: 0 0 1.35rem;
        padding: 0;
        border: 0;
    }

    .pqrs-form fieldset:last-child {
        margin-bottom: 0;
    }

    .pqrs-form legend {
        width: 100%;
        margin: 0 0 .7rem;
        color: #35523b;
        font-size: .86rem;
        font-weight: 700;
    }

    .pqrs-choice-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(165px, 1fr));
        gap: .55rem;
    }

    .pqrs-form label.pqrs-choice {
        display: flex;
        min-height: 48px;
        align-items: center;
        gap: .55rem;
        margin: 0;
        padding: .65rem .75rem;
        border: 1px solid #e0e9e2;
        border-radius: .7rem;
        background: #fbfdfb;
        color: #344a39;
        cursor: pointer;
        font-size: .84rem;
        transition: border-color 140ms ease, background-color 140ms ease;
    }

    .pqrs-form label.pqrs-choice:hover {
        border-color: #b7d4be;
        background: #f3f9f4;
    }

    .pqrs-form label.pqrs-choice:has(input[type="checkbox"]:checked) {
        border-color: #81b58d;
        background: var(--pqrs-green-soft);
        color: #174b25;
    }

    .pqrs-form label.pqrs-choice input[type="checkbox"] {
        width: 17px;
        height: 17px;
        flex: 0 0 17px;
        margin: 0;
        accent-color: var(--pqrs-green);
    }

    .pqrs-form input[type="text"],
    .pqrs-form input[type="email"],
    .pqrs-form input[type="tel"],
    .pqrs-form input[type="file"],
    .pqrs-form textarea {
        width: 100%;
        min-height: 44px;
        margin: .35rem 0 0;
        padding: .65rem .75rem;
        border: 1px solid #d5e0d7;
        border-radius: .65rem;
        outline: none;
        background: #fff;
        color: #1d2c20;
        box-shadow: none;
        font: inherit;
        font-size: .9rem;
    }

    .pqrs-form input[type="file"] {
        min-height: 48px;
        padding: .55rem;
        background: #fbfdfb;
    }

    .pqrs-form textarea {
        min-height: 132px;
        resize: vertical;
    }

    .pqrs-form input:focus,
    .pqrs-form textarea:focus {
        border-color: #3c8750;
        outline: 3px solid rgba(60, 135, 80, .14);
    }

    .pqrs-form input[type="hidden"] {
        display: none;
    }

    .pqrs-form__field {
        min-width: 0;
        margin-bottom: .85rem;
    }

    .pqrs-form__field:last-child {
        margin-bottom: 0;
    }

    .pqrs-form__hint {
        display: block;
        margin-top: .35rem;
        color: var(--pqrs-muted);
        font-size: .78rem;
        line-height: 1.45;
    }

    .pqrs-form__field > label,
    .pqrs-form label.pqrs-form__label {
        display: block;
        margin: 0 0 .25rem;
        color: #35523b;
        font-size: .8rem;
        font-weight: 700;
    }

    .pqrs-form__fields {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .2rem 1rem;
    }

    .pqrs-form__error {
        display: block;
        margin-top: .3rem;
        color: #b91c1c;
        font-size: .78rem;
    }

    .pqrs-form__policy {
        max-height: 340px;
        overflow-y: auto;
        margin-top: 1.25rem;
        padding: 1rem;
        border: 1px solid var(--pqrs-border);
        border-radius: .8rem;
        background: #f8fbf8;
        color: #46564a;
        font-size: .84rem;
        line-height: 1.6;
    }

    .pqrs-form__policy h2 {
        margin: .2rem 0 .7rem;
        color: #21472c;
        font-size: 1rem;
        font-weight: 700;
    }

    .pqrs-form__policy h3 {
        margin: .9rem 0 .35rem;
        color: #31523a;
        font-size: .86rem;
        font-weight: 700;
    }

    .pqrs-form__policy ul {
        padding-left: 1.2rem;
    }

    .pqrs-form__consent {
        display: flex;
        align-items: flex-start;
        gap: .6rem;
        margin-top: 1rem;
        padding: .85rem .95rem;
        border: 1px solid #dce9df;
        border-radius: .75rem;
        background: #fff;
        color: #344a39;
        font-size: .88rem;
    }

    .pqrs-form__consent input[type="checkbox"] {
        width: 18px;
        height: 18px;
        flex: 0 0 18px;
        margin: .1rem 0 0;
        accent-color: var(--pqrs-green);
    }

    .pqrs-form__submit {
        display: flex;
        justify-content: flex-end;
        padding-top: 1.1rem;
    }

    .pqrs-form__submit .button {
        display: inline-flex;
        width: auto !important;
        min-width: 190px;
        min-height: 46px;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        margin: 0;
        padding: .65rem 1.15rem;
        border: 1px solid #17612c;
        border-radius: .7rem;
        background: #17612c;
        color: #fff;
        font: inherit;
        font-size: .9rem;
        font-weight: 700;
        box-shadow: 0 8px 18px -12px rgba(15, 58, 24, .8);
        transition: transform 140ms ease, background-color 140ms ease;
    }

    .pqrs-form__submit .button span {
        display: inline-block !important;
        position: relative;
        z-index: 1;
        color: #fff !important;
        -webkit-text-fill-color: #fff;
        font-size: .95rem;
        line-height: 1.2;
        opacity: 1;
        text-shadow: none;
        visibility: visible;
    }

    .pqrs-form__submit .button svg {
        flex: 0 0 auto;
        color: #fff;
    }

    .pqrs-form__submit .button:hover {
        transform: translateY(-1px);
        background: #104c21;
    }

    .pqrs-form__submit .button:disabled {
        opacity: .7;
        cursor: wait;
        transform: none;
    }

    .pqrs-form-page .menu-lateral {
        display: grid !important;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        align-items: stretch;
        gap: .75rem;
        width: min(900px, 100%);
        height: auto;
        margin: 1.5rem auto 2rem;
        padding: .85rem;
        transform: none;
        border: 1px solid var(--pqrs-border);
        border-radius: 1rem;
        background: #fff;
        color: var(--pqrs-text);
        box-shadow: 0 14px 28px -24px rgba(16, 48, 23, .35);
    }

    .pqrs-form-page .menu-lateral .opcion {
        display: flex;
        min-width: 0;
        align-items: center;
        gap: .75rem;
        padding: .75rem;
        border: 1px solid #e8efe9;
        border-radius: .75rem;
        background: #fbfdfb;
        text-align: left;
    }

    .pqrs-form-page .menu-lateral .opcion > div {
        display: grid;
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        place-items: center;
        border: 1px solid #dce9df;
        border-radius: .7rem;
        background: var(--pqrs-green-soft);
    }

    .pqrs-form-page .menu-lateral .opcion > div img {
        width: 24px;
        height: 24px;
        object-fit: contain;
    }

    .pqrs-form-page .menu-lateral .opcion h2 {
        min-width: 0;
        margin: 0;
        color: #35523b;
        font-size: .78rem;
        font-weight: 700;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }

    .pqrs-form-page .menu {
        display: none !important;
    }

    @media (max-width: 640px) {
        .pqrs-form-page .formulario_pqrs {
            padding: 2rem .75rem 0;
        }

        .pqrs-form-page #forms.pqrs-form {
            padding: .8rem;
            border-radius: .85rem;
        }

        .pqrs-form .accordion-body {
            padding: .85rem;
        }

        .pqrs-choice-grid,
        .pqrs-form__fields {
            grid-template-columns: 1fr;
        }

        .pqrs-form__submit .button {
            width: 100% !important;
        }

        .pqrs-form-page .menu-lateral {
            grid-template-columns: 1fr;
            gap: .5rem;
            padding: .7rem;
        }
    }
</style>

<main class="pqrs-form-page">
    <div class="conten_img_portadas">
        <div class="img_portada">
            <x-section-banner-image name="portada_pqrs.jpg" alt="Formulario de PQRS Bucarelia" class="d-block" />
        </div>
    </div>

    <div class="formulario_pqrs">
        <form id="forms" class="pqrs-form" action="{{ route('datapqrs') }}" method="post" enctype="multipart/form-data">
            @csrf
            <a class="pqrs-form__back" href="{{ route('pqrs') }}">
                <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                Volver a opciones PQRS
            </a>
            @if(session('alerta'))
                <div class="pqrs-form__alert" role="status">{{ session('alerta') }}</div>
            @endif
            @if(session('alerta_politica'))
                <div class="pqrs-form__alert pqrs-form__alert--error" role="alert">{{ session('alerta_politica') }}</div>
            @endif
            @if($errors->any())
                <div class="pqrs-form__alert pqrs-form__alert--error" role="alert">
                    <strong>Revisa estos datos antes de continuar:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Primer Acordeón: Tipo de PQRS y Medio de Respuesta -->
            <div class="accordion" id="accordionPQRS">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-step="1" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Tipo de solicitud y medio de respuesta
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionPQRS">
                        <div class="accordion-body">
                            <fieldset>
                                <legend>¿Qué tipo de solicitud deseas presentar?</legend>
                                <div class="pqrs-choice-grid">
                                    <label class="pqrs-choice" for="peticion"><input type="hidden" name="peticion" value="0"><input type="checkbox" id="peticion" name="peticion" value="Petición" {{ old('peticion') == 'Petición' ? 'checked' : '' }}> Petición</label>
                                    <label class="pqrs-choice" for="quejareclamo"><input type="hidden" name="quejareclamo" value="0"><input type="checkbox" id="quejareclamo" name="quejareclamo" value="Queja reclamo" {{ old('quejareclamo') == 'Queja reclamo' ? 'checked' : '' }}> Queja o reclamo</label>
                                    <label class="pqrs-choice" for="reconocimiento"><input type="hidden" name="reconocimiento" value="0"><input type="checkbox" id="reconocimiento" name="reconocimiento" value="Reconocimiento" {{ old('reconocimiento') == 'Reconocimiento' ? 'checked' : '' }}> Reconocimiento</label>
                                    <label class="pqrs-choice" for="sugerencia"><input type="hidden" name="sugerencia" value="0"><input type="checkbox" id="sugerencia" name="sugerencia" value="Sugerencia" {{ old('sugerencia') == 'Sugerencia' ? 'checked' : '' }}> Sugerencia</label>
                                </div>
                                @error('peticion')<span class="pqrs-form__error">{{ $message }}</span>@enderror
                            </fieldset>

                            <fieldset>
                                <legend>¿Cómo deseas presentar tu solicitud?</legend>
                                <label class="pqrs-choice" for="anonimo">
                                    <input type="hidden" name="anonimo" value="0">
                                    <input type="checkbox" id="anonimo" name="anonimo" value="Anónimo" {{ old('anonimo') == 'Anónimo' ? 'checked' : '' }}>
                                    Presentar de forma anónima
                                </label>
                                <p class="pqrs-form__hint">Si eliges esta opción, no guardaremos tus datos personales de contacto.</p>
                            </fieldset>

                            <fieldset>
                                <legend>¿Con cuál grupo te identificas?</legend>
                                <div class="pqrs-choice-grid">
                                    <label class="pqrs-choice" for="empleados"><input type="hidden" name="empleados" value="0"><input type="checkbox" id="empleados" name="empleados" value="Empleado" {{ old('empleados') == 'Empleado' ? 'checked' : '' }}> Empleado</label>
                                    <label class="pqrs-choice" for="contratista"><input type="hidden" name="contratista" value="0"><input type="checkbox" id="contratista" name="contratista" value="Contratista" {{ old('contratista') == 'Contratista' ? 'checked' : '' }}> Contratista</label>
                                    <label class="pqrs-choice" for="visitante"><input type="hidden" name="visitante" value="0"><input type="checkbox" id="visitante" name="visitante" value="Visitante" {{ old('visitante') == 'Visitante' ? 'checked' : '' }}> Visitante</label>
                                    <label class="pqrs-choice" for="comunidad"><input type="hidden" name="comunidad" value="0"><input type="checkbox" id="comunidad" name="comunidad" value="Comunidad" {{ old('comunidad') == 'Comunidad' ? 'checked' : '' }}> Comunidad</label>
                                    <label class="pqrs-choice" for="proveedor"><input type="hidden" name="proveedor" value="0"><input type="checkbox" id="proveedor" name="proveedor" value="Proveedor" {{ old('proveedor') == 'Proveedor' ? 'checked' : '' }}> Proveedor</label>
                                    <label class="pqrs-choice" for="conductor"><input type="hidden" name="conductor" value="0"><input type="checkbox" id="conductor" name="conductor" value="Conductor" {{ old('conductor') == 'Conductor' ? 'checked' : '' }}> Conductor</label>
                                </div>
                                <div class="pqrs-form__field">
                                    <label for="cual">Otro grupo (opcional)</label>
                                    <input type="text" id="cual" name="cual" value="{{ old('cual') }}" placeholder="Especifica cuál">
                                </div>
                                @error('empleados')<span class="pqrs-form__error">{{ $message }}</span>@enderror
                            </fieldset>

                            <fieldset id="pqrs-response-method-fieldset">
                                <legend>¿Por qué medio deseas recibir la respuesta?</legend>
                                <div class="pqrs-choice-grid">
                                    <label class="pqrs-choice" for="recepcion"><input type="hidden" name="recepcion" value="0"><input type="checkbox" id="recepcion" name="recepcion" value="Recepción" {{ old('recepcion') == 'Recepción' ? 'checked' : '' }}> Dirección de recepción</label>
                                    <label class="pqrs-choice" for="celular_ch"><input type="hidden" name="celular_ch" value="0"><input type="checkbox" id="celular_ch" name="celular_ch" value="Celular" {{ old('celular_ch') == 'Celular' ? 'checked' : '' }}> Celular / WhatsApp</label>
                                    <label class="pqrs-choice" for="correorespuesta_ch"><input type="hidden" name="correorespuesta_ch" value="0"><input type="checkbox" id="correorespuesta_ch" name="correorespuesta_ch" value="Correo" {{ old('correorespuesta_ch') == 'Correo' ? 'checked' : '' }}> Correo electrónico</label>
                                </div>
                                @error('recepcion')<span class="pqrs-form__error">{{ $message }}</span>@enderror
                            </fieldset>
                        </div>
                    </div>
                </div>

                <!-- Segundo Acordeón: Información Personal -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-step="2" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Datos de contacto
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionPQRS">
                        <div class="accordion-body pqrs-form__fields">
                            <div class="pqrs-form__field" id="pqrs-name-field">
                                <label for="nombre">Nombre completo</label>
                                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ingresa tu nombre">
                                @error('nombre')<span class="pqrs-form__error">{{ $message }}</span>@enderror
                            </div>
                            <div class="pqrs-form__field" id="pqrs-cellphone-field">
                                <label for="celular">Celular</label>
                                <input type="tel" id="celular" name="celular" value="{{ old('celular') }}" maxlength="10" inputmode="numeric" placeholder="Número de 10 dígitos">
                                @error('celular')<span class="pqrs-form__error">{{ $message }}</span>@enderror
                            </div>
                            <div class="pqrs-form__field" id="pqrs-email-field">
                                <label for="correorespuesta">Correo electrónico</label>
                                <input type="email" id="correorespuesta" name="correorespuesta" value="{{ old('correorespuesta') }}" placeholder="correo@ejemplo.com">
                                @error('correorespuesta')<span class="pqrs-form__error">{{ $message }}</span>@enderror
                            </div>
                            <div class="pqrs-form__field" id="pqrs-address-field">
                                <label for="direccion">Dirección de recepción</label>
                                <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}" placeholder="Dirección donde recibir la respuesta">
                                @error('direccion')<span class="pqrs-form__error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tercer Acordeón: Documentos y Descripción -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-step="3" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Descripción y consentimiento
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionPQRS">
                        <div class="accordion-body">
                            <div class="pqrs-form__field">
                                <label for="descripcion">Cuéntanos qué ocurrió</label>
                                <textarea id="descripcion" name="descripcion" rows="4" maxlength="300" placeholder="Resume el motivo de tu solicitud y manifiesta claramente los hechos.">{{ old('descripcion') }}</textarea>
                                <span class="pqrs-form__hint">Máximo 300 caracteres.</span>
                                @error('descripcion')<span class="pqrs-form__error">{{ $message }}</span>@enderror
                            </div>
                            <div class="pqrs-form__field">
                                <label for="archivo_pqrs">Adjuntar evidencia (opcional)</label>
                                <input class="form-control" id="archivo_pqrs" type="file" name="archivo_pqrs">
                            </div>
                            <div class="pqrs-form__policy">
                                <h2>Tratamiento de datos personales</h2>
                                <p>En cumplimiento de la Ley 1581 de 2012 y el Decreto 1377 de 2013, <strong>Palmas Oleaginosas Bucarelia</strong> informa sobre las políticas de tratamiento de datos personales.</p>
                            
                                <!-- Sección 1: Responsable del tratamiento -->
                                <section class="seccion">
                                    <h3>1. Responsable del tratamiento</h3>
                                    <li><strong>Nombre:</strong> Palmas Oleaginosas Bucarelia</li>
                                    <li><strong>Dirección:</strong> Calle 20 # 29 - 71, Barrio San Alonso</li>
                                    <li><strong>Teléfono:</strong> +576598850</li>
                                    <li><strong>Correo electrónico:</strong> bucarelia@bucarelia.com.co</li><br>
                                </section>
                            
                                <!-- Sección 2: Finalidad del tratamiento -->
                                <section class="seccion">
                                    <h3>2. Finalidad del tratamiento</h3>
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
                                    <h3>3. Datos personales recolectados</h3>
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
                                    <h3>4. Derechos de los titulares de los datos</h3>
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
                                    <h3>5. Mecanismos para ejercer los derechos</h3>
                                    <li>Los titulares de los datos personales podrán ejercer sus derechos mediante los siguientes canales:</li>
                                    <ul>
                                        <li><strong>Correo electrónico:</strong> bucarelia@bucarelia.com.co</li>
                                        <li><strong>Teléfono:</strong> +576598850</li>
                                        <li><strong>Dirección:</strong> Calle 20 # 29 - 71, Barrio San Alonso</li>
                                    </ul>
                                </section>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <label class="pqrs-form__consent" for="politica_ch">
                <input type="hidden" name="politica_ch" value="0">
                <input type="checkbox" id="politica_ch" name="politica_ch" value="1" required {{ old('politica_ch') == '1' ? 'checked' : '' }}>
                <span>Acepto el tratamiento de mis datos personales de acuerdo con esta política.</span>
            </label>
            @error('politica_ch')<span class="pqrs-form__error">{{ $message }}</span>@enderror

            <!-- Botón de Enviar -->
            <div class="pqrs-form__submit">
                <button class="button" type="submit">
                    <span>Enviar PQRS</span>
                    <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="22" y1="2" x2="11" y2="13" />
                        <polygon points="22 2 15 22 11 13 2 9 22 2" />
                    </svg>
                </button>
            </div>
        </form>
        @include('components.barra-de-contacto')
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('forms');
    const anonymous = document.getElementById('anonimo');
    const responseMethods = document.getElementById('pqrs-response-method-fieldset');
    const nameField = document.getElementById('pqrs-name-field');
    const cellphoneField = document.getElementById('pqrs-cellphone-field');
    const emailField = document.getElementById('pqrs-email-field');
    const addressField = document.getElementById('pqrs-address-field');
    const cellphoneChoice = document.getElementById('celular_ch');
    const emailChoice = document.getElementById('correorespuesta_ch');
    const addressChoice = document.getElementById('recepcion');
    const submitButton = form ? form.querySelector('button[type="submit"]') : null;

    const setFieldVisible = function (field, visible) {
        if (!field) return;
        field.hidden = !visible;
        field.querySelectorAll('input').forEach(function (input) {
            input.disabled = !visible;
        });
    };

    const updateConditionalFields = function () {
        const isAnonymous = Boolean(anonymous && anonymous.checked);
        setFieldVisible(nameField, !isAnonymous);

        if (responseMethods) {
            responseMethods.hidden = isAnonymous;
            responseMethods.querySelectorAll('input[type="checkbox"]').forEach(function (input) {
                input.disabled = isAnonymous;
            });
        }

        setFieldVisible(cellphoneField, !isAnonymous && Boolean(cellphoneChoice && cellphoneChoice.checked));
        setFieldVisible(emailField, !isAnonymous && Boolean(emailChoice && emailChoice.checked));
        setFieldVisible(addressField, !isAnonymous && Boolean(addressChoice && addressChoice.checked));
    };

    [anonymous, cellphoneChoice, emailChoice, addressChoice].forEach(function (checkbox) {
        if (checkbox) checkbox.addEventListener('change', updateConditionalFields);
    });

    updateConditionalFields();

    if (form && submitButton) {
        form.addEventListener('submit', function () {
            submitButton.disabled = true;
            submitButton.querySelector('span').textContent = 'Enviando...';
        });
    }

    @if($errors->has('nombre') || $errors->has('celular') || $errors->has('correorespuesta') || $errors->has('direccion'))
        const contactCollapse = document.getElementById('collapseTwo');
        if (contactCollapse && window.bootstrap) {
            bootstrap.Collapse.getOrCreateInstance(contactCollapse).show();
        }
    @elseif($errors->has('descripcion') || $errors->has('politica_ch') || session('alerta_politica'))
        const detailsCollapse = document.getElementById('collapseThree');
        if (detailsCollapse && window.bootstrap) {
            bootstrap.Collapse.getOrCreateInstance(detailsCollapse).show();
        }
    @endif
});
</script>

@endsection