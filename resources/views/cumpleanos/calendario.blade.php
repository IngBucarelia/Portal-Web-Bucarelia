@extends('layouts.admin')

@section('titulo', 'Calendario de cumpleaños')

@section('ContainerGlobal')
<style>
    .birthday-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }

    .birthday-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.3rem 1.5rem;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 1.25rem;
        background:
            radial-gradient(440px 170px at 88% 0%, rgba(251, 191, 36, .18), transparent 70%),
            linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #fff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, .55);
    }

    .birthday-head__content {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .birthday-head__icon {
        display: grid;
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 14px;
        background: rgba(255, 255, 255, .12);
        color: #fef3c7;
    }

    .birthday-head__title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.25rem, 1.05rem + .75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .birthday-head__subtitle {
        margin: .25rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .88rem;
    }

    .birthday-btn {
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

    .birthday-btn:hover {
        transform: translateY(-1px);
    }

    .birthday-btn--new {
        border-color: rgba(255, 255, 255, .28);
        background: rgba(255, 255, 255, .15);
        color: #fff;
    }

    .birthday-btn--new:hover {
        background: rgba(255, 255, 255, .25);
        color: #fff;
    }

    .birthday-btn--cancel {
        border-color: rgba(100, 116, 139, .2);
        background: #f1f5f9;
        color: #475569;
    }

    .birthday-btn--cancel:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .birthday-btn--save {
        background: #147a2d;
        color: #fff;
    }

    .birthday-btn--save:hover {
        background: #0f5f22;
        color: #fff;
    }

    .birthday-btn:focus-visible,
    .birthday-dialog :is(button, input):focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .birthday-alert {
        margin: 0;
        border-radius: .85rem;
    }

    .birthday-summary {
        display: flex;
        align-items: center;
        gap: .8rem;
        padding: .9rem 1.1rem;
        border: 1px solid rgba(16, 62, 24, .1);
        border-radius: 1rem;
        background: rgba(255, 255, 255, .95);
        color: #4f6754;
        box-shadow: 0 12px 28px -24px rgba(8, 36, 14, .3);
    }

    .birthday-summary__icon {
        display: grid;
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        place-items: center;
        border-radius: .72rem;
        background: #fff8e6;
        color: #a56a0a;
    }

    .birthday-summary__count {
        color: #173a1f;
        font-size: .95rem;
        font-weight: 700;
    }

    .birthday-summary__label {
        display: block;
        margin-top: .08rem;
        color: #68786d;
        font-size: .78rem;
    }

    .birthday-calendar-panel {
        padding: .55rem;
        border: 1px solid rgba(16, 62, 24, .11);
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, .97);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, .24);
    }

    #birthday-calendar {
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

    #birthday-calendar .fc-toolbar {
        gap: .8rem;
        flex-wrap: wrap;
        padding: .7rem .65rem 1rem;
    }

    #birthday-calendar .fc-toolbar-title {
        color: #173a1f;
        font-size: clamp(1.1rem, 1rem + .5vw, 1.45rem);
        font-weight: 700;
        text-transform: capitalize;
    }

    #birthday-calendar .fc-button {
        min-height: 36px;
        border-radius: .62rem;
        box-shadow: none;
        font-size: .8rem;
        font-weight: 600;
    }

    #birthday-calendar .fc-button:focus {
        box-shadow: 0 0 0 .18rem rgba(21, 128, 61, .2);
    }

    #birthday-calendar .fc-col-header-cell {
        background: #f2f7f3;
    }

    #birthday-calendar .fc-col-header-cell-cushion {
        padding: .62rem .25rem;
        color: #38533e;
        font-size: .74rem;
        font-weight: 700;
        text-decoration: none;
        text-transform: uppercase;
    }

    #birthday-calendar .fc-daygrid-day-number {
        padding: .5rem .55rem;
        color: #425b48;
        font-size: .82rem;
        text-decoration: none;
    }

    #birthday-calendar .fc-day-today .fc-daygrid-day-number {
        color: #0e6624;
        font-weight: 800;
    }

    #birthday-calendar .fc-daygrid-event {
        margin: 2px 4px;
        padding: 2px 4px;
        border-radius: 5px;
        font-size: .76rem;
        font-weight: 600;
    }

    #birthday-calendar .fc-list {
        border-color: rgba(16, 62, 24, .1);
        border-radius: .75rem;
        overflow: hidden;
    }

    .birthday-dialog {
        width: min(600px, calc(100vw - 2rem));
        max-height: min(90vh, 780px);
        margin: auto;
        padding: 0;
        overflow: auto;
        border: 1px solid #dce5dd;
        border-radius: 1.15rem;
        background: #fff;
        color: #1d2b20;
        box-shadow: 0 24px 70px rgba(11, 34, 17, .24);
    }

    .birthday-dialog::backdrop {
        background: rgba(12, 27, 16, .58);
        backdrop-filter: blur(3px);
    }

    .birthday-dialog__header,
    .birthday-dialog__footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.15rem 1.35rem;
    }

    .birthday-dialog__header {
        border-bottom: 1px solid #e8eee9;
    }

    .birthday-dialog__eyebrow {
        margin: 0 0 .2rem;
        color: #59715e;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .birthday-dialog__title {
        margin: 0;
        color: #173a1f;
        font-size: 1.2rem;
        font-weight: 700;
    }

    .birthday-dialog__close {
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

    .birthday-dialog__body {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        padding: 1.25rem 1.35rem;
    }

    .birthday-dialog__field--full {
        grid-column: 1 / -1;
    }

    .birthday-dialog__field label {
        display: block;
        margin-bottom: .4rem;
        color: #334b38;
        font-size: .86rem;
        font-weight: 700;
    }

    .birthday-dialog__field input {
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

    .birthday-dialog__footer {
        justify-content: flex-end;
        border-top: 1px solid #e8eee9;
    }

    @media (max-width: 700px) {
        .birthday-page {
            gap: 1rem;
        }

        .birthday-head {
            align-items: flex-start;
            padding: 1.05rem;
        }

        .birthday-head__content {
            align-items: flex-start;
        }

        .birthday-head__icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .birthday-btn--new {
            width: 100%;
        }

        #birthday-calendar {
            min-height: 560px;
            padding: 0;
        }

        #birthday-calendar .fc-toolbar {
            justify-content: center;
        }

        #birthday-calendar .fc-toolbar-chunk {
            display: flex;
            justify-content: center;
        }

        #birthday-calendar .fc-toolbar-title {
            font-size: 1.05rem;
        }

        #birthday-calendar .fc-button {
            padding: .32rem .48rem;
            font-size: .72rem;
        }

        .birthday-dialog__header,
        .birthday-dialog__body,
        .birthday-dialog__footer {
            padding-right: 1rem;
            padding-left: 1rem;
        }
    }

    @media (max-width: 480px) {
        .birthday-dialog__body {
            grid-template-columns: 1fr;
        }

        .birthday-dialog__field--full {
            grid-column: auto;
        }

        #birthday-calendar .fc-toolbar {
            display: grid;
            grid-template-columns: 1fr;
            text-align: center;
        }

        #birthday-calendar .fc-toolbar-chunk {
            justify-content: center;
        }
    }
</style>

<main class="birthday-page">
    <header class="birthday-head">
        <div class="birthday-head__content">
            <span class="birthday-head__icon" aria-hidden="true">
                <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8" />
                    <path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1" />
                    <path d="M2 21h20" />
                    <path d="M7 8v3" />
                    <path d="M12 8v3" />
                    <path d="M17 8v3" />
                </svg>
            </span>
            <div>
                <h1 class="birthday-head__title">Calendario de cumpleaños</h1>
                <p class="birthday-head__subtitle">Consulta las fechas especiales de nuestros colaboradores.</p>
            </div>
        </div>

        @if(auth()->user()->tienePermiso('cumpleanos.manage'))
            <button type="button" class="birthday-btn birthday-btn--new" id="abrir-modal-cumpleanos">
                <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Nuevo cumpleaños
            </button>
        @endif
    </header>

    @if(session('success'))
        <div class="alert alert-success birthday-alert" role="status">{{ session('success') }}</div>
    @endif

    <div class="birthday-summary">
        <span class="birthday-summary__icon" aria-hidden="true">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="17" rx="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
            </svg>
        </span>
        <span>
            <span class="birthday-summary__count" id="birthday-count" aria-live="polite">Cargando cumpleaños...</span>
            <span class="birthday-summary__label">Celebraciones registradas en el calendario</span>
        </span>
    </div>

    <section class="birthday-calendar-panel" aria-label="Calendario de cumpleaños">
        <div id="birthday-calendar"></div>
    </section>
</main>

<dialog id="modal-cumpleanos" class="birthday-dialog" aria-labelledby="modal-cumpleanos-title">
    <form method="POST" action="{{ route('cumpleanos.store') }}" id="form-cumpleanos">
        @csrf
        <div class="birthday-dialog__header">
            <div>
                <p class="birthday-dialog__eyebrow">Calendario de cumpleaños</p>
                <h2 class="birthday-dialog__title" id="modal-cumpleanos-title">Registrar cumpleaños</h2>
            </div>
            <button type="button" class="birthday-dialog__close" data-close-birthday-modal aria-label="Cerrar ventana">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>

        <div class="birthday-dialog__body">
            @if ($errors->any())
                <div class="alert alert-danger birthday-alert birthday-dialog__field--full" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="birthday-dialog__field">
                <label for="cumpleanos-documento">Documento</label>
                <input id="cumpleanos-documento" type="text" name="documento" value="{{ old('documento') }}" required>
            </div>

            <div class="birthday-dialog__field">
                <label for="cumpleanos-nombre">Nombre completo</label>
                <input id="cumpleanos-nombre" type="text" name="nombre" value="{{ old('nombre') }}" required>
            </div>

            <div class="birthday-dialog__field">
                <label for="cumpleanos-cargo">Cargo</label>
                <input id="cumpleanos-cargo" type="text" name="cargo" value="{{ old('cargo') }}" required>
            </div>

            <div class="birthday-dialog__field">
                <label for="cumpleanos-area">Área</label>
                <input id="cumpleanos-area" type="text" name="area" value="{{ old('area') }}" required>
            </div>

            <div class="birthday-dialog__field birthday-dialog__field--full">
                <label for="cumpleanos-fecha">Fecha de nacimiento</label>
                <input id="cumpleanos-fecha" type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" required>
            </div>
        </div>

        <div class="birthday-dialog__footer">
            <button type="button" class="birthday-btn birthday-btn--cancel" data-close-birthday-modal>Cancelar</button>
            <button type="submit" class="birthday-btn birthday-btn--save">Guardar cumpleaños</button>
        </div>
    </form>
</dialog>

<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const calendarElement = document.getElementById('birthday-calendar');
    const calendarCount = document.getElementById('birthday-count');
    const calendar = new FullCalendar.Calendar(calendarElement, {
        initialView: 'dayGridMonth',
        locale: 'es',
        height: 'auto',
        events: @json(route('cumpleanos.calendario.data')),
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
        eventsSet: function (events) {
            const count = events.length;
            calendarCount.textContent = `${count} ${count === 1 ? 'cumpleaños registrado' : 'cumpleaños registrados'}`;
        },
        eventSourceFailure: function () {
            calendarCount.textContent = 'No se pudieron cargar los cumpleaños.';
        },
    });

    calendar.render();

    const dialog = document.getElementById('modal-cumpleanos');
    const openButton = document.getElementById('abrir-modal-cumpleanos');

    openButton?.addEventListener('click', function () {
        dialog.showModal();
    });

    document.querySelectorAll('[data-close-birthday-modal]').forEach(function (button) {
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
