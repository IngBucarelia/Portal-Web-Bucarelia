@extends('layouts.plantilla')

@section('meta_description', 'Para mas comodidad, te damos la oportunidad que nos dejes tus datos y te contáctamos.')

@section('titulo', 'Bucarelia-formulario-de-contacto')

@section('ContainerGlobal')

<style>
@media (max-width: 768px) {

    .conten_img_portadas img {
        width: 100% !important;
        height: auto !important;
        object-fit: cover;
        margin: 0 auto !important;
        display: block;
    }

    h1 {
        font-size: 2.5rem !important;
        text-align: center !important;
        margin: 20px auto !important;
    }

    #forms {
        margin-top:-200px;
        margin-left: 0 !important;
        padding: 10px !important;
    }

    .accordion-button {
        font-size: 1rem !important;
        text-align: left !important;
        padding: 10px !important;
    }

    .accordion-body {
        padding: 10px !important;
    }

    .form-label, .form-control, textarea {
        font-size: 1rem !important;
    }

    #panelPoliticas {
        margin-left: 0 !important;
    }

    .button {
        font-size: 1rem !important;
        padding: 10px !important;
    }
}
</style>

<div class="conten_img_portadas">
    <div class="img_portada ">
        <div class="img_portada">
            <img src="{{ asset('storage/img/portada_contacto.jpg') }}" alt="Historia bucarelia">
        </div>
    
    </div>
</div>
<h1 style="text-align: center; 
             font-family: Tahoma  Black; 
             font-weight: bold; 
             font-size: 60px; 
             color: #26552d; margin-top:30px;
             "> Formulario de Contacto </h1>
    
    
    
    @if ($errors->any())
    <script>
        let errores = "";
        @foreach ($errors->all() as $error)
            errores += "{{ $error }}\n";
        @endforeach
        alert(errores);
    </script>
@endif

@if(session()->has('alerta_politicas'))
    <script>
        alert('{{ session('alerta_politicas') }}');
    </script>
@endif
<div class="container mt-5" style="align-content: center">
  <div class="accordion"  id="accordionPanels">
      <!-- Panel de Información -->
      <div class="accordion-item">
          <h2 class="accordion-header">
              <button style="color: #f8f9fa" class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelInfo">
                  Ingrese sus datos, Nosotros le Contactamos 
              </button>
          </h2>
          <div id="panelInfo" class="accordion-collapse collapse show" data-bs-parent="#accordionPanels">
              <div class="accordion-body">
                  <form style="margin-left: 200px" id="forms" action="{{ route('datosContacto') }}" method="post">
                      @csrf
                      <div class="mb-3">
                          <label for="name" class="form-label">Nombre:</label>
                          <input type="text" id="name" name="user_name" class="form-control" placeholder="Ingrese tu nombre">
                      </div>
                      <div class="mb-3">
                          <label for="correocontacto" class="form-label">Correo:</label>
                          <input type="email" id="correocontacto" name="correocontacto" class="form-control" placeholder="Ingrese un correo">
                      </div>
                      <div class="mb-3">
                          <label for="celularcontacto" class="form-label">Celular (Whatsapp):</label>
                          <input type="tel" id="celularcontacto" name="celularcontacto" class="form-control" placeholder="Ingrese un celular">
                      </div>
                      <div class="mb-3">
                          <label for="motivo" class="form-label">Motivo del contacto:</label>
                          <textarea id="motivo" name="motivo" class="form-control" rows="3" maxlength="300" placeholder="Resume el motivo para contactarte"></textarea>
                      </div>
                 
              </div>
          </div>
      </div>
      <!-- Panel de Políticas -->
      <div class="accordion-item">
          <h2 class="accordion-header" >
              <button style="color: #f8f9fa" class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#panelPoliticas">
                  Políticas de Tratamiento de Datos, Lea y Dé clic en el recuadro para aceptar Politicas
              </button>
          </h2>
          <div style="margin-left: 200px" id="panelPoliticas" class="accordion-collapse collapse" data-bs-parent="#accordionPanels">
              <div class="accordion-body">
                  <h3>Tratamiento de Datos</h3>
                  <p>En cumplimiento de la Ley 1581 de 2012 y el Decreto 1377 de 2013, Palmas Oleaginosas Bucarelia informa a los usuarios del sitio web (www.bucarelia.com.co) sobre las políticas de tratamiento de datos personales.</p>

                  <h4>1. Responsable del Tratamiento</h4>
                  <p><strong>Palmas Oleaginosas Bucarelia</strong></p>
                  <p><strong>Dirección:</strong> Calle 20 # 29 - 71 Barrio San Alonso</p>
                  <p><strong>Teléfono:</strong> +576598850</p>
                  <p><strong>Correo Electrónico:</strong> bucarelia@bucarelia.com.co</p>

                  <h4>2. Finalidad del Tratamiento</h4>
                  <p>Los datos personales recolectados a través del formulario de contacto serán utilizados para:</p>
                  <ul>
                      <li><strong>Atender su solicitud de contacto:</strong> Contactarlo para obtener información adicional, responder preguntas y brindar asistencia.</li>
                      <li><strong>Mejorar la calidad de nuestro servicio:</strong> Analizar solicitudes para identificar mejoras e implementar medidas correctivas.</li>
                      <li><strong>Cumplir con obligaciones legales:</strong> Atender requerimientos de las autoridades y cumplir con normas vigentes.</li>
                  </ul>

                  <h4>3. Datos Personales Recolectados</h4>
                  <p>Los datos personales que se recolectarán a través del formulario son:</p>
                  <ul>
                      <li>Nombre completo</li>
                      <li>Correo electrónico</li>
                      <li>Teléfono</li>
                      <li>Otros datos relevantes para la finalidad del tratamiento</li>
                  </ul>

                  <h4>4. Derechos de los Titulares de los Datos</h4>
                  <p>Los titulares de los datos personales tienen derecho a:</p>
                  <ul>
                      <li>Conocer, actualizar y rectificar sus datos personales.</li>
                      <li>Solicitar la supresión de sus datos personales.</li>
                      <li>Revocar la autorización otorgada para el tratamiento de sus datos personales.</li>
                      <li>Solicitar la portabilidad de sus datos personales.</li>
                      <li>Presentar quejas ante la Superintendencia de Industria y Comercio por el tratamiento de sus datos personales.</li>
                  </ul>

                  <h4>5. Mecanismos para Ejercer los Derechos</h4>
                  <p>Los titulares de los datos personales podrán ejercer sus derechos mediante los siguientes canales:</p>
                  <ul>
                      <li><strong>Correo Electrónico:</strong> bucarelia@bucarelia.com.co</li>
                      <li><strong>Teléfono:</strong> +576598850</li>
                      <li><strong>Dirección:</strong> Calle 20 # 29 - 71 Barrio San Alonso</li>
                  </ul>

                  <div class="mt-3">
                      <label class="form-check-label">
                          <input type="checkbox" id="politica_ch" name="politica_ch" class="form-check-input"> Acepto las políticas de tratamiento de datos.
                      </label>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <button class="button mt-3" type="submit" form="forms">ENVIAR DATOS</button>
</form>
@include('components.barra-de-contacto')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

      </div>
    </div>
    <br>
    <br>

    <style>
      body {
          background-color: #f8f9fa !important;
      }
      .container {
          max-width: 90% !important;
      }
      .accordion-button {
          font-weight: bold !important;
          font-size: 18px !important;
          background-color: #6e866e !important;
        
      }
      .form-control {
          width: 100% !important;
      }
      .text-red-500 {
          color: red !important;
          font-size: 14px !important;
      }
      .button {
          background: #026702 !important;
          color: white !important;
          border: none !important;
          padding: 10px 15px !important;
          font-size: 16px !important;
          cursor: pointer !important;
          border-radius: 5px !important;
          width: 100% !important;
          margin-top: 15px !important;
      }
      .button:hover {
          background: #4ef507 !important;
      }
  </style>

@endsection


