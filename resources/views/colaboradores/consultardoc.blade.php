@extends('layouts.plantilla')



@section('titulo', 'Bucarelia-FORMATOS')

@section('ContainerGlobal')


<div class="conten_img_portadas">
    <div class="img_portada ">
        <img src="{{ asset('storage/img/portada_colaboradores.png') }}" class="d-block" alt="...">
    </div>
</div>
@include('components.barra-de-contacto')
@inject('user', 'App\Models\User')




<div class="container">
    
  
  <div class="table-responsive">
    <h1 id="titulo_vacantes">Formatos para descargar</h1>
    <table class="table" id="table">
        <thead class="thead">
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nombre del formato</th>
                <th scope="col">Descargar</th>
                @if (Auth::user()->is_admin )
                <th scope="col">Eliminar formato</th>
                @endif
            </tr>
        </thead>
      <tbody>
        @foreach ($doc as $do )
        @if (($do->area_del_documento == Auth::user()->area_de_trabajo) || $do->area_del_documento == 'todas')
          <tr>
              <th scope="row">{{$do->id}}</th>
              <td>{{$do->titulo}}</td>
              <td>
                <form action="{{route('descargar_formato',$do->id)}}" method="get">
                  @csrf
                    <button class="btn btn-primary " type="submit" >Descargar</button>
                </form>
            </td>
            @if (Auth::user()->is_admin )
            <td>
                <form action="{{route('eliminar_formato',$do->id)}}" method="get">
                  @csrf
                    <button class="btn btn-danger " type="submit" >Eliminar</button>
                </form>
            </td>
            @endif
          </tr>
        
          @endif
          @endforeach
      </tbody>
    </table>
    {{$doc->links()}}
  @if(session()->has('alerta'))
  <script>
      alert('{{ session('alerta') }}');
  </script>
@endif
</div>
</div>

@endsection