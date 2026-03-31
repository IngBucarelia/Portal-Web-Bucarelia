@extends('layouts.plantilla')

@section('ContainerGlobal')

<style>
body {
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}') !important;
    background-size: cover !important;
    background-position: center !important;
    background-repeat: no-repeat !important;
    background-attachment: fixed !important;
}
</style>

<div class="container py-5" style="background-color: rgba(255, 255, 255, 0.768); border-radius:35px">

<h1 class="text-center text-black mb-5">
    💼 Trabaje con Nosotros
</h1>

<h3 class="text-center text-black mb-5" style="text-alingn: center">Vacantes Ofrecidas Por la Empresa, !Unete y se Parte de la Familia Bucarelia!</h3>
<a href="{{ route('postulacion.consulta.form') }}" 
   class="btn btn-info mb-3">
    🔍 Consultar estado de mi postulación
</a>
<div class="row">

@foreach($vacantes as $v)
<div class="col-md-4 mb-4">

    <div class="card card-vacante p-3">

        <h5>{{ $v->titulo }}</h5>

        <p class="text-muted">
            {{ Str::limit($v->descripcion,100) }}
        </p>

        <details>
            <summary class="btn btn-outline-success btn-sm">
                Ver requisitos
            </summary>

            <div class="mt-2">
                <p><b>Estudios:</b> {{ $v->estudios }}</p>
                <p><b>Conocimientos:</b> {{ $v->conocimientos }}</p>
                <p><b>Destrezas:</b> {{ $v->destrezas }}</p>
                <p><b>Experiencia:</b> {{ $v->experiencia }}</p>
            </div>
        </details>

        <hr>

        <a href="{{ route('postular.create',$v->id) }}"
           class="btn btn-success w-100">
            ✍ Postularse
        </a>

    </div>

</div>
@endforeach

</div>
</div>

</body>
</html>