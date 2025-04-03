@extends('layouts.plantilla')


@section('meta_description', 'Pensamos en ti, por eso tedamos la oportunidad de que puedas saber de nuestras vacantes')
@section('titulo', 'Bucarelia-vacantes')

@section('ContainerGlobal')



@inject('user', 'App\Models\User')




<div class="container" style="margin-top: 120px">
    
  
  <div class="table-responsive">
    <h1 id="titulo_vacantes" style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #194509; 
    text-shadow: -1px 0 #f6f3f3, 0 5px #e2daab, 1px 0 #e2daab, 0 -1px #f5f0f0;">Vacantes Bucarelia</h1>
    <table class="table table-bordered table-hover align-middle" id="table">
        <thead class="thead">
            <tr>
                <th scope="col">Vacante</th>
                <th scope="col">Cargo</th>
                <th scope="col">Estado de la vacante</th>
                <th scope="col">Convocatoria</th>
                <th scope="col">Detalles</th>
                @if(Auth::user() && Auth::user()->is_admin)
                <th scope="col">Actualizar vacante</th>
                <th scope="col">Eliminar vacante</th>
                 @endif
            </tr>
        </thead>
      <tbody>
          @foreach ($vacantes as $va)
          <tr>
              <th scope="row">{{$va->id}}</th>
              <td>{{$va->cargo}}</td>
              <td>{{$va->estado}}</td>
              <td>{{$va->convocatoria}}</td>
              <td>
                <button class="btn btn-primary mostrarModal" data-toggle="modal" data-target="#miModal{{$va->id}}">Detalle</button>
            </td>
              <!-- funcionalidad exclusiva para administrador de vacantes-->
              @if(Auth::user() && Auth::user()->is_admin)

             <td>
                <form action="{{route('actualizar_vacante',$va->id)}}" method="get">
                    <button class="btn btn-primary " type="submit" >Actualizar</button>
                </form>
            </td>
            <td>
              <form action="{{route('eliminar_vacante',$va->id)}}" method="post">
                @csrf
                  <button class="btn btn-danger " type="submit" >Eliminar</button>
              </form>
          </td>
        
              @endif
              
          </tr>
          <!-- Modal -->
          <div class="modal" tabindex="-1" id="miModal{{$va->id}}">
              <div class="modal-dialog">
                  <div class="modal-content">
                      <div class="modal-header">
                          <h5 class="modal-title">Detalle de la vacante</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                          <p style="text-align: justify;">{{$va->descripcion}}</p>
                        
                      </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                      </div>
                  </div>
              </div>
          </div>
          @endforeach
          @if(Auth::user() && Auth::user()->is_admin)
          <form action="{{route('registrar_vacante')}}" method="get">
            @csrf
              <button class="btn btn-primary " type="submit" >Agregar vacante</button>
          </form>
          @endif
        </tbody>
    </table>
    
        
  @if(session()->has('alerta'))
  <script>
      alert('{{ session('alerta') }}');
  </script>
@endif
</div>@include('components.barra-de-contacto')

</div>

<script defer>
  var botonesMostrarModal = document.querySelectorAll('.mostrarModal');

  botonesMostrarModal.forEach(function(boton) {
      boton.addEventListener('click', function() {
          var modalId = this.getAttribute('data-target');
          var modal = new bootstrap.Modal(document.querySelector(modalId));
          modal.show();
      });
  });
</script>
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
    .modal-backdrop {
    display: none !important;
}

</style>

@endsection