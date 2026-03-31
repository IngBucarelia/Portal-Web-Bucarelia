@extends('layouts.plantilla')
@section('ContainerGlobal')

<div class="container" style="margin-top:115px;">
    <h2>❌ Postulaciones Rechazadas</h2>

    @include('postulaciones._tabla')

</div>

@endsection