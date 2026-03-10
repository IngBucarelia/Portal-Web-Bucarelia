@extends('layouts.plantilla')

@section('ContainerGlobal')

<div class="calendar-page">

   <div class="container" style="margin-top: 115px;">
     <h2 style="text-align: center; 
    font-family: Arial Black; 
    font-weight: bold; 
    font-size: 60px; 
    color: #dbf8d0; 
    ">Calendario Eventos Bucarelia</h2><br><br>

        <div id="calendar"></div>

        <br>
        <button type="button" onclick="history.back()" class="btn btn-secondary">
            Volver
        </button>
    </div>

</div>
<style>
    .calendar-page {
    min-height: 100vh;
    background-image:url('{{ asset('storage/img/fondo_intra.jpg') }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    background-attachment: fixed;
    padding-bottom: 50px;
}


/* Hace visible el calendario */
.fc-daygrid-day-frame {
    background: rgba(25, 121, 26, 0.536);
}

/* Texto visible */
.fc-daygrid-day-number,
.fc-col-header-cell-cushion,
.fc-toolbar-title {
    color: #dfdede !important;
    font-weight: bold;
}

</style>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'dayGridMonth',
        events: [
            @foreach($eventos as $evento)
            {
                title: '{{ $evento->titulo }}',
                start: '{{ $evento->fecha_inicio }}',
                end: '{{ $evento->fecha_fin }}',
                url: '{{ route("eventos.show",$evento) }}'
            },
            @endforeach
        ]
    });
    calendar.render();
});
</script>
@endsection
