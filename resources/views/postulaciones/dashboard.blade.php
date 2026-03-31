<h2>📊 Dashboard Postulaciones</h2>

<div class="row">
@foreach($data as $key => $valor)
    <div class="col-md-2">
        <div class="card p-3 text-center">
            <h5>{{ strtoupper($key) }}</h5>
            <h2>{{ $valor }}</h2>
        </div>
    </div>
@endforeach
</div>