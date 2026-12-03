@extends('layouts.admin')

@section('titulo', 'Dashboard Postulaciones')

@section('ContainerGlobal')
<div class="container py-2">
    <h2 class="mb-4 fw-bold text-success">Dashboard Postulaciones</h2>

    <div class="row g-3">
    @foreach($data as $key => $valor)
        <div class="col-md-2 col-6">
            <div class="card p-3 text-center shadow-sm border-0 rounded-4">
                <h5 class="text-muted fs-6">{{ strtoupper($key) }}</h5>
                <h2 class="fw-bold text-success mb-0">{{ $valor }}</h2>
            </div>
        </div>
    @endforeach
    </div>
</div>
@endsection