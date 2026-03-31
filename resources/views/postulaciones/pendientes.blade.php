@extends('layouts.plantilla')
@section('ContainerGlobal')
<div class="container" style="margin-top:115px;background-color:rgba(251, 247, 241, 0.678); border-radius:35px;padding:30px">

<h2>Postulaciones Pendientes</h2>
</div>
@include('postulaciones._tabla')

@endsection