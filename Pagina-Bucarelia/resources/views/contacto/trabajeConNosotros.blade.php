@extends('layouts.plantilla')



@section('titulo', 'VACANTES')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/img_portada_vacante.png') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')
@inject('user', 'App\Models\User')




<div class="container">
    
  
  <div class="table-responsive">
    <h1 id="titulo_vacantes">Vacantes Bucarelia</h1>
    <table class="table" id="table">
        <thead class="thead">
            <tr>
                <th scope="col">Vacante</th>
                <th scope="col">Cargo</th>
                <th scope="col">Estado de la vacante</th>
                <th scope="col">Convocatoria</th>
                <th scope="col">Detalles</th>
                @if(Auth::user() && Auth::user()->is_admin)
                <th scope="col">Agregar vacante</th>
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
                <form action="{{route('registrar_vacante')}}" method="get">
                  @csrf
                    <button class="btn btn-primary " type="submit" >Agregar</button>
                </form>
            </td>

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
        </tbody>
    </table>
    @if (optional(Auth::user())->is_admin && (optional(Auth::user())->area_de_trabajo == 'Gestión Humana' || optional(Auth::user())->area_de_trabajo == 'Sistemas'))
          @if ($vacantes->count()<1)
              
          <form action="{{route('registrar_vacante')}}" method="get">
            @csrf
            <center>
                <br>
                <br>
                <button class="btn btn-primary " type="submit" >Agregar</button>
            </center>
        </form>
        @endif
        @endif
  @if(session()->has('alerta'))
  <script>
      alert('{{ session('alerta') }}');
  </script>
@endif
</div>
</div>

<script>
  var botonesMostrarModal = document.querySelectorAll('.mostrarModal');

  botonesMostrarModal.forEach(function(boton) {
      boton.addEventListener('click', function() {
          var modalId = this.getAttribute('data-target');
          var modal = new bootstrap.Modal(document.querySelector(modalId));
          modal.show();
      });
  });
</script>


@endsection