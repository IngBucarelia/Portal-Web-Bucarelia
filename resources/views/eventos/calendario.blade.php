@extends('layouts.admin')

@section('titulo', 'Calendario de eventos')

@section('ContainerGlobal')
<style>
    .events-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }

    .events-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.3rem 1.5rem;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 1.25rem;
        background:
            radial-gradient(440px 170px at 88% 0%, rgba(134, 239, 172, .17), transparent 70%),
            linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #fff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, .55);
    }

    .events-head__content {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .events-head__icon {
        display: grid;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 14px;
        background: rgba(255, 255, 255, .12);
        color: #dcfce7;
    }

    .events-head__title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.25rem, 1.05rem + .75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .events-head__subtitle {
        margin: .25rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .88rem;
    }

    .events-btn {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .55rem 1rem;
        border: 1px solid transparent;
        border-radius: .78rem;
        font: inherit;
        font-size: .86rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 140ms ease, transform 140ms ease;
    }

    .events-btn:hover {
        transform: translateY(-1px);
    }

    .events-btn--new {
        border-color: rgba(255, 255, 255, .28);
        background: rgba(255, 255, 255, .15);
        color: #fff;
    }

    .events-btn--new:hover {
        background: rgba(255, 255, 255, .25);
        color: #fff;
    }

    .events-btn--cancel {
        border-color: rgba(100, 116, 139, .2);
        background: #f1f5f9;
        color: #475569;
    }

    .events-btn--cancel:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .events-btn--save {
        background: #147a2d;
        color: #fff;
    }

    .events-btn--save:hover {
        background: #0f5f22;
        color: #fff;
    }

    .events-btn:focus-visible,
    .event-dialog :is(button, input, textarea):focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .events-alert {
        margin: 0;
        border-radius: .85rem;
    }

    .events-calendar-panel {
        padding: .55rem;
        border: 1px solid rgba(16, 62, 24, .11);
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, .97);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, .24);
    }

    #events-calendar {
        min-height: 620px;
        padding: .35rem;
        color: #18301d;
        --fc-border-color: rgba(16, 62, 24, .1);
        --fc-page-bg-color: transparent;
        --fc-neutral-bg-color: #f5f8f5;
        --fc-today-bg-color: rgba(234, 245, 237, .72);
        --fc-event-bg-color: #1d6530;
        --fc-event-border-color: #1d6530;
        --fc-event-text-color: #fff;
        --fc-button-bg-color: #1d6530;
        --fc-button-border-color: #1d6530;
        --fc-button-hover-bg-color: #164c25;
        --fc-button-hover-border-color: #164c25;
        --fc-button-active-bg-color: #123d1f;
        --fc-button-active-border-color: #123d1f;
    }

    #events-calendar .fc-toolbar {
        gap: .8rem;
        flex-wrap: wrap;
        padding: .7rem .65rem 1rem;
    }

    #events-calendar .fc-toolbar-title {
        color: #173a1f;
        font-size: clamp(1.1rem, 1rem + .5vw, 1.45rem);
        font-weight: 700;
        text-transform: capitalize;
    }

    #events-calendar .fc-button {
        min-height: 36px;
        border-radius: .62rem;
        box-shadow: none;
        font-size: .8rem;
        font-weight: 600;
    }

    #events-calendar .fc-button:focus {
        box-shadow: 0 0 0 .18rem rgba(21, 128, 61, .2);
    }

    #events-calendar .fc-col-header-cell {
        background: #f2f7f3;
    }

    #events-calendar .fc-col-header-cell-cushion {
        padding: .62rem .25rem;
        color: #38533e;
        font-size: .74rem;
        font-weight: 700;
        text-decoration: none;
        text-transform: uppercase;
    }

    #events-calendar .fc-daygrid-day-number {
        padding: .5rem .55rem;
        color: #425b48;
        font-size: .82rem;
        text-decoration: none;
    }

    #events-calendar .fc-day-today .fc-daygrid-day-number {
        color: #0e6624;
        font-weight: 800;
    }

    #events-calendar .fc-daygrid-event {
        margin: 2px 4px;
        padding: 2px 4px;
        border-radius: 5px;
        font-size: .76rem;
        font-weight: 600;
    }

    #events-calendar .fc-list {
        border-color: rgba(16, 62, 24, .1);
        border-radius: .75rem;
        overflow: hidden;
    }

    .event-dialog {
        width: min(680px, calc(100vw - 2rem));
        max-height: min(90vh, 820px);
        margin: auto;
        padding: 0;
        overflow: auto;
        border: 1px solid #dce5dd;
        border-radius: 1.15rem;
        background: #fff;
        color: #1d2b20;
        box-shadow: 0 24px 70px rgba(11, 34, 17, .24);
    }

    .event-dialog::backdrop {
        background: rgba(12, 27, 16, .58);
        backdrop-filter: blur(3px);
    }

    .event-dialog__header,
    .event-dialog__footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.15rem 1.35rem;
    }

    .event-dialog__header {
        border-bottom: 1px solid #e8eee9;
    }

    .event-dialog__eyebrow {
        margin: 0 0 .2rem;
        color: #59715e;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .event-dialog__title {
        margin: 0;
        color: #173a1f;
        font-size: 1.2rem;
        font-weight: 700;
    }

    .event-dialog__close {
        display: inline-grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border: 0;
        border-radius: 10px;
        background: #f1f5f2;
        color: #425b48;
        cursor: pointer;
    }

    .event-dialog__body {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        padding: 1.25rem 1.35rem;
    }

    .event-dialog__field--full {
        grid-column: 1 / -1;
    }

    .event-dialog__field label {
        display: block;
        margin-bottom: .4rem;
        color: #334b38;
        font-size: .86rem;
        font-weight: 700;
    }

    .event-dialog__field input,
    .event-dialog__field textarea {
        width: 100%;
        min-height: 42px;
        padding: .6rem .72rem;
        border: 1px solid #cdd9cf;
        border-radius: .72rem;
        background: #fff;
        color: #1d2b20;
        font: inherit;
        font-size: .9rem;
    }

    .event-dialog__field textarea {
        min-height: 105px;
        resize: vertical;
    }

    .event-dialog__images {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: .55rem;
    }

    .event-dialog__images input {
        min-width: 0;
        padding: .5rem;
        font-size: .78rem;
    }

    .event-dialog__hint {
        margin: .35rem 0 0;
        color: #68786d;
        font-size: .76rem;
    }

    .event-dialog__footer {
        justify-content: flex-end;
        border-top: 1px solid #e8eee9;
    }

    @media (max-width: 700px) {
        .events-page {
            gap: 1rem;
        }

        .events-head {
            align-items: flex-start;
            padding: 1.05rem;
        }

        .events-head__content {
            align-items: flex-start;
        }

        .events-head__icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .events-btn--new {
            width: 100%;
        }

        #events-calendar {
            min-height: 560px;
            padding: 0;
        }

        #events-calendar .fc-toolbar {
            justify-content: center;
        }

        #events-calendar .fc-toolbar-chunk {
            display: flex;
            justify-content: center;
        }

        #events-calendar .fc-toolbar-title {
            font-size: 1.05rem;
        }

        #events-calendar .fc-button {
            padding: .32rem .48rem;
            font-size: .72rem;
        }

        .event-dialog__header,
        .event-dialog__body,
        .event-dialog__footer {
            padding-right: 1rem;
            padding-left: 1rem;
        }
    }

    @media (max-width: 480px) {
        .event-dialog__body {
            grid-template-columns: 1fr;
        }

        .event-dialog__images {
            grid-template-columns: 1fr;
        }

        .event-dialog__field--full {
            grid-column: auto;
        }

        #events-calendar .fc-toolbar {
            display: grid;
            grid-template-columns: 1fr;
            text-align: center;
        }

        #events-calendar .fc-toolbar-chunk {
            justify-content: center;
        }
    }
</style>

<main class="events-page">
    <header class="events-head">
        <div class="events-head__content">
            <span class="events-head__icon" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="17" rx="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
            </span>
            <div>
                <h1 class="events-head__title">Calendario de eventos</h1>
                <p class="events-head__subtitle">Organiza y consulta las actividades de Bucarelia.</p>
            </div>
        </div>

        @if(auth()->user()->tienePermiso('eventos.manage'))
            <button type="button" class="events-btn events-btn--new" id="abrir-modal-evento">
                <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Nuevo evento
            </button>
        @endif
    </header>

    @if(session('success'))
        <div class="alert alert-success events-alert" role="status">{{ session('success') }}</div>
    @endif

    <section class="events-calendar-panel" aria-label="Calendario de eventos">
        <div id="events-calendar"></div>
    </section>
</main>

<dialog id="modal-evento" class="event-dialog" aria-labelledby="modal-evento-title">
    <form method="POST" action="{{ route('eventos.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="event-dialog__header">
            <div>
                <p class="event-dialog__eyebrow">Calendario de eventos</p>
                <h2 class="event-dialog__title" id="modal-evento-title">Registrar evento</h2>
            </div>
            <button type="button" class="event-dialog__close" data-close-event-modal aria-label="Cerrar ventana">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>

        <div class="event-dialog__body">
            @if ($errors->any())
                <div class="alert alert-danger events-alert event-dialog__field--full" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="event-dialog__field event-dialog__field--full">
                <label for="evento-titulo">Título del evento</label>
                <input id="evento-titulo" type="text" name="titulo" maxlength="255" value="{{ old('titulo') }}" required>
            </div>

            <div class="event-dialog__field event-dialog__field--full">
                <label for="evento-descripcion">Descripción (opcional)</label>
                <textarea id="evento-descripcion" name="descripcion">{{ old('descripcion') }}</textarea>
            </div>

            <div class="event-dialog__field">
                <label for="evento-fecha-inicio">Fecha de inicio</label>
                <input id="evento-fecha-inicio" type="date" name="fecha_inicio" value="{{ old('fecha_inicio') }}" required>
            </div>

            <div class="event-dialog__field">
                <label for="evento-fecha-fin">Fecha de finalización (opcional)</label>
                <input id="evento-fecha-fin" type="date" name="fecha_fin" value="{{ old('fecha_fin') }}">
            </div>

            <div class="event-dialog__field event-dialog__field--full">
                <label for="evento-imagen-1">Imágenes del evento (opcional, máximo 3)</label>
                <div class="event-dialog__images">
                    <input id="evento-imagen-1" type="file" name="imagen_1" accept="image/jpeg,image/png,image/webp">
                    <input type="file" name="imagen_2" aria-label="Segunda imagen del evento" accept="image/jpeg,image/png,image/webp">
                    <input type="file" name="imagen_3" aria-label="Tercera imagen del evento" accept="image/jpeg,image/png,image/webp">
                </div>
                <p class="event-dialog__hint">JPG, PNG o WEBP. Máximo 2 MB por imagen.</p>
            </div>
        </div>

        <div class="event-dialog__footer">
            <button type="button" class="events-btn events-btn--cancel" data-close-event-modal>Cancelar</button>
            <button type="submit" class="events-btn events-btn--save">Guardar evento</button>
        </div>
    </form>
</dialog>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarElement = document.getElementById('events-calendar');
    const calendar = new FullCalendar.Calendar(calendarElement, {
        initialView: 'dayGridMonth',
        locale: 'es',
        height: 'auto',
        events: @json($eventosCalendario),
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,listMonth',
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            list: 'Agenda',
        },
    });

    calendar.render();

    const dialog = document.getElementById('modal-evento');
    const openButton = document.getElementById('abrir-modal-evento');

    openButton?.addEventListener('click', function () {
        dialog.showModal();
    });

    document.querySelectorAll('[data-close-event-modal]').forEach(function (button) {
        button.addEventListener('click', function () {
            dialog.close();
        });
    });

    dialog?.addEventListener('click', function (event) {
        if (event.target === dialog) dialog.close();
    });

    @if ($errors->any())
        dialog.showModal();
    @endif
});
</script>
@endsection
