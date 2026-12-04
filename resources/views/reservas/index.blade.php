@extends('layouts.admin')

@section('titulo', 'Reservas de salas')

@section('ContainerGlobal')
@php
    $estadosReserva = [
        'pendiente' => 'Pendiente',
        'aprobada' => 'Aprobada',
        'rechazada' => 'Rechazada',
        'rechazado' => 'Rechazada',
        'atendida' => 'Atendida',
        'cancelada' => 'Cancelada',
        'en_curso' => 'En curso',
        'finalizada' => 'Finalizada',
    ];

    $clasesEstado = [
        'pendiente' => 'reservation-status--pending',
        'aprobada' => 'reservation-status--approved',
        'rechazada' => 'reservation-status--rejected',
        'rechazado' => 'reservation-status--rejected',
        'atendida' => 'reservation-status--done',
        'cancelada' => 'reservation-status--rejected',
        'en_curso' => 'reservation-status--approved',
        'finalizada' => 'reservation-status--done',
    ];
@endphp

<style>
    .reservation-page {
        max-inline-size: 1440px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .reservation-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.45rem;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 1.2rem;
        background:
            radial-gradient(440px 170px at 88% 0%, rgba(134, 239, 172, .17), transparent 70%),
            linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #fff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, .5);
    }

    .reservation-head__content {
        display: flex;
        align-items: center;
        gap: .9rem;
    }

    .reservation-head__icon {
        display: grid;
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        place-items: center;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 14px;
        background: rgba(255, 255, 255, .12);
        color: #dcfce7;
    }

    .reservation-head__title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.25rem, 1.05rem + .7vw, 1.6rem);
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .reservation-head__subtitle {
        margin: .22rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .86rem;
    }

    .reservation-btn {
        display: inline-flex;
        min-height: 40px;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        padding: .5rem .85rem;
        border: 1px solid transparent;
        border-radius: .72rem;
        font: inherit;
        font-size: .82rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 140ms ease, transform 140ms ease;
    }

    .reservation-btn:hover {
        transform: translateY(-1px);
    }

    .reservation-btn--new {
        border-color: rgba(255, 255, 255, .28);
        background: rgba(255, 255, 255, .15);
        color: #fff;
    }

    .reservation-btn--new:hover {
        background: rgba(255, 255, 255, .25);
        color: #fff;
    }

    .reservation-btn--cancel {
        border-color: rgba(100, 116, 139, .2);
        background: #f1f5f9;
        color: #475569;
    }

    .reservation-btn--cancel:hover {
        background: #e2e8f0;
        color: #1e293b;
    }

    .reservation-btn--save,
    .reservation-btn--approve {
        background: #147a2d;
        color: #fff;
    }

    .reservation-btn--save:hover,
    .reservation-btn--approve:hover {
        background: #0f5f22;
        color: #fff;
    }

    .reservation-btn--attend {
        background: #e8f2eb;
        color: #175825;
    }

    .reservation-btn--attend:hover {
        background: #d7eadb;
        color: #0f3a18;
    }

    .reservation-btn:focus-visible,
    .reservation-dialog :is(button, input, textarea, select):focus-visible,
    .reservation-filters :is(input, select, button):focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .reservation-alert {
        margin: 0;
        border-radius: .8rem;
    }

    .reservation-filters,
    .reservation-table-panel {
        border: 1px solid rgba(16, 62, 24, .1);
        border-radius: 1rem;
        background: rgba(255, 255, 255, .97);
        box-shadow: 0 12px 28px -24px rgba(8, 36, 14, .3);
    }

    .reservation-filters {
        display: grid;
        grid-template-columns: minmax(200px, 1.6fr) repeat(3, minmax(145px, 1fr)) repeat(2, minmax(135px, .8fr));
        gap: .75rem;
        padding: 1rem;
    }

    .reservation-filter label {
        display: block;
        margin-bottom: .35rem;
        color: #435b49;
        font-size: .74rem;
        font-weight: 700;
    }

    .reservation-filter input,
    .reservation-filter select {
        width: 100%;
        min-height: 40px;
        padding: .48rem .6rem;
        border: 1px solid #d3ded5;
        border-radius: .65rem;
        background: #fff;
        color: #203326;
        font: inherit;
        font-size: .8rem;
    }

    .reservation-filter__reset {
        align-self: end;
        min-height: 40px;
        border: 1px solid #d3ded5;
        border-radius: .65rem;
        background: #f5f8f5;
        color: #45604b;
        font: inherit;
        font-size: .8rem;
        font-weight: 700;
        cursor: pointer;
    }

    .reservation-filter__reset:hover {
        background: #eaf2eb;
    }

    .reservation-results {
        margin: 0;
        padding: 0 .2rem;
        color: #647568;
        font-size: .78rem;
    }

    .reservation-table-panel {
        overflow: hidden;
    }

    .reservation-table-scroll {
        overflow-x: auto;
    }

    .reservation-table {
        width: 100%;
        min-width: 1080px;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .reservation-table th {
        padding: .8rem .75rem;
        background: #f2f7f3;
        color: #38533e;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .035em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .reservation-table td {
        padding: .8rem .75rem;
        border-top: 1px solid rgba(16, 62, 24, .08);
        color: #344a39;
        font-size: .82rem;
        vertical-align: middle;
    }

    .reservation-table tbody tr:hover {
        background: #f8fbf8;
    }

    .reservation-main {
        color: #173a1f;
        font-weight: 700;
    }

    .reservation-sub {
        display: block;
        margin-top: .18rem;
        color: #718075;
        font-size: .73rem;
        font-weight: 400;
    }

    .reservation-status {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .28rem .6rem;
        border-radius: 999px;
        font-size: .72rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .reservation-status::before {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .reservation-status--pending {
        background: #fff5d9;
        color: #946200;
    }

    .reservation-status--approved {
        background: #e9f1ff;
        color: #315b9b;
    }

    .reservation-status--rejected {
        background: #fff0ef;
        color: #a53d3d;
    }

    .reservation-status--done {
        background: #e8f5eb;
        color: #24733a;
    }

    .reservation-status--neutral {
        background: #f1f4f1;
        color: #56665a;
    }

    .reservation-resources {
        display: flex;
        flex-wrap: wrap;
        gap: .25rem;
        margin-top: .3rem;
    }

    .reservation-resource {
        padding: .16rem .42rem;
        border-radius: .4rem;
        background: #f1f5f2;
        color: #53665a;
        font-size: .68rem;
    }

    .reservation-actions {
        display: flex;
        min-width: 190px;
        flex-direction: column;
        align-items: flex-start;
        gap: .38rem;
    }

    .reservation-actions__buttons {
        display: flex;
        flex-wrap: wrap;
        gap: .35rem;
    }

    .reservation-action {
        display: inline-flex;
        min-height: 32px;
        align-items: center;
        justify-content: center;
        padding: .32rem .55rem;
        border: 1px solid #d8e4da;
        border-radius: .58rem;
        background: #fff;
        color: #36543e;
        font: inherit;
        font-size: .73rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .reservation-action:hover {
        background: #f3f8f4;
        color: #174b24;
    }

    .reservation-dialog.reservation-detail-dialog {
        width: min(760px, calc(100vw - 2rem));
    }

    .reservation-dialog__body.reservation-detail__body {
        display: block;
    }

    .reservation-detail__top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
        margin-bottom: 1rem;
    }

    .reservation-detail__number {
        color: #718075;
        font-size: .78rem;
        font-weight: 700;
    }

    .reservation-detail__grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .65rem;
    }

    .reservation-detail__item {
        min-width: 0;
        padding: .8rem .9rem;
        border: 1px solid #e6ede7;
        border-radius: .75rem;
        background: #fbfdfb;
    }

    .reservation-detail__item--full {
        grid-column: 1 / -1;
    }

    .reservation-detail__label {
        display: block;
        margin-bottom: .28rem;
        color: #718075;
        font-size: .69rem;
        font-weight: 800;
        letter-spacing: .045em;
        text-transform: uppercase;
    }

    .reservation-detail__value {
        display: block;
        color: #233b29;
        font-size: .87rem;
        font-weight: 600;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }

    .reservation-detail__resources {
        display: flex;
        flex-wrap: wrap;
        gap: .35rem;
    }

    .reservation-detail__resource {
        padding: .25rem .55rem;
        border-radius: .5rem;
        background: #edf5ee;
        color: #355a3d;
        font-size: .76rem;
        font-weight: 600;
    }

    .reservation-detail__attention {
        margin-top: .75rem;
        padding: .9rem;
        border: 1px solid #dcebdd;
        border-radius: .75rem;
        background: #f2f8f2;
    }

    .reservation-detail__attention-title {
        margin: 0 0 .65rem;
        color: #1d5b2b;
        font-size: .86rem;
        font-weight: 800;
    }

    .reservation-detail__empty {
        margin: 0;
        color: #738075;
        font-size: .82rem;
    }

    .reservation-action.reservation-btn--approve {
        border-color: #147a2d;
        background: #147a2d;
        color: #fff;
    }

    .reservation-action.reservation-btn--approve:hover {
        border-color: #0f5f22;
        background: #0f5f22;
        color: #fff;
    }

    .reservation-action.reservation-btn--attend {
        border-color: #d6e8da;
        background: #e8f2eb;
        color: #175825;
    }

    .reservation-action.reservation-btn--attend:hover {
        border-color: #bfd9c5;
        background: #d7eadb;
        color: #0f3a18;
    }

    .reservation-attend-form {
        display: flex;
        width: 100%;
        gap: .3rem;
    }

    .reservation-attend-form input {
        min-width: 0;
        flex: 1;
        padding: .35rem .45rem;
        border: 1px solid #d8e4da;
        border-radius: .55rem;
        font: inherit;
        font-size: .7rem;
    }

    .reservation-empty {
        padding: 2.4rem 1rem;
        color: #6a796d;
        text-align: center;
    }

    .reservation-empty strong {
        display: block;
        margin-bottom: .25rem;
        color: #23402b;
        font-size: .95rem;
    }

    .reservation-dialog {
        width: min(660px, calc(100vw - 2rem));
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

    .reservation-dialog::backdrop {
        background: rgba(12, 27, 16, .58);
        backdrop-filter: blur(3px);
    }

    .reservation-dialog__header,
    .reservation-dialog__footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.1rem 1.3rem;
    }

    .reservation-dialog__header {
        border-bottom: 1px solid #e8eee9;
    }

    .reservation-dialog__eyebrow {
        margin: 0 0 .2rem;
        color: #59715e;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
    }

    .reservation-dialog__title {
        margin: 0;
        color: #173a1f;
        font-size: 1.18rem;
        font-weight: 700;
    }

    .reservation-dialog__close {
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

    .reservation-dialog__body {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        padding: 1.2rem 1.3rem;
    }

    .reservation-dialog__field--full {
        grid-column: 1 / -1;
    }

    .reservation-dialog__field label {
        display: block;
        margin-bottom: .4rem;
        color: #334b38;
        font-size: .84rem;
        font-weight: 700;
    }

    .reservation-dialog__field input,
    .reservation-dialog__field select,
    .reservation-dialog__field textarea {
        width: 100%;
        min-height: 42px;
        padding: .58rem .7rem;
        border: 1px solid #cdd9cf;
        border-radius: .7rem;
        background: #fff;
        color: #1d2b20;
        font: inherit;
        font-size: .88rem;
    }

    .reservation-dialog__field textarea {
        min-height: 82px;
        resize: vertical;
    }

    .reservation-resource-options {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .45rem .8rem;
    }

    .reservation-resource-option {
        display: flex;
        align-items: center;
        gap: .45rem;
        color: #44594a;
        font-size: .82rem;
    }

    .reservation-resource-option input {
        width: 16px;
        min-height: 16px;
        accent-color: #147a2d;
    }

    .reservation-dialog__footer {
        justify-content: flex-end;
        border-top: 1px solid #e8eee9;
    }

    @media (max-width: 1100px) {
        .reservation-filters {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .reservation-head {
            align-items: flex-start;
            padding: 1.05rem;
        }

        .reservation-head__content {
            align-items: flex-start;
        }

        .reservation-head__icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .reservation-btn--new {
            width: 100%;
        }

        .reservation-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .reservation-filter--search {
            grid-column: 1 / -1;
        }

        .reservation-dialog__header,
        .reservation-dialog__body,
        .reservation-dialog__footer {
            padding-right: 1rem;
            padding-left: 1rem;
        }
    }

    @media (max-width: 480px) {
        .reservation-filters,
        .reservation-dialog__body,
        .reservation-resource-options {
            grid-template-columns: 1fr;
        }

        .reservation-detail__grid {
            grid-template-columns: 1fr;
        }

        .reservation-filter--search,
        .reservation-dialog__field--full,
        .reservation-detail__item--full {
            grid-column: auto;
        }
    }
</style>

<main class="reservation-page">
    <header class="reservation-head">
        <div class="reservation-head__content">
            <span class="reservation-head__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="17" rx="2" />
                    <line x1="16" y1="2" x2="16" y2="6" />
                    <line x1="8" y1="2" x2="8" y2="6" />
                    <line x1="3" y1="10" x2="21" y2="10" />
                </svg>
            </span>
            <div>
                <h1 class="reservation-head__title">Reservas de salas</h1>
                <p class="reservation-head__subtitle">Consulta solicitudes, horarios y recursos en un solo lugar.</p>
            </div>
        </div>

        @if(auth()->user()->tienePermiso('reservas.view'))
            <button type="button" class="reservation-btn reservation-btn--new" id="open-reservation-modal">
                <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                Nueva reserva
            </button>
        @endif
    </header>

    <div class="reservation-filters" role="search" aria-label="Filtrar reservas">
        <div class="reservation-filter reservation-filter--search">
            <label for="reservation-search">Buscar</label>
            <input id="reservation-search" type="search" placeholder="Sala, solicitante, motivo, recurso o encargado">
        </div>
        <div class="reservation-filter">
            <label for="reservation-status">Estado</label>
            <select id="reservation-status">
                <option value="">Todos los estados</option>
                @foreach($estadosReserva as $estado => $nombreEstado)
                    <option value="{{ $estado }}">{{ $nombreEstado }}</option>
                @endforeach
            </select>
        </div>
        <div class="reservation-filter">
            <label for="reservation-room">Sala</label>
            <select id="reservation-room">
                <option value="">Todas las salas</option>
                @foreach($salas as $sala)
                    <option value="{{ $sala->id }}">{{ $sala->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="reservation-filter">
            <label for="reservation-resource">Recurso</label>
            <select id="reservation-resource">
                <option value="">Todos los recursos</option>
                @foreach($recursos as $recurso)
                    <option value="{{ $recurso->id }}">{{ $recurso->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="reservation-filter">
            <label for="reservation-date-from">Desde</label>
            <input id="reservation-date-from" type="date">
        </div>
        <div class="reservation-filter">
            <label for="reservation-date-to">Hasta</label>
            <input id="reservation-date-to" type="date">
        </div>
        <button type="button" class="reservation-filter__reset" id="clear-reservation-filters">Limpiar filtros</button>
    </div>

    <p class="reservation-results" id="reservation-results" aria-live="polite">
        {{ $reservas->count() }} {{ $reservas->count() === 1 ? 'reserva' : 'reservas' }}
    </p>

    @if($reservas->isNotEmpty())
        <section class="reservation-table-panel" aria-label="Listado de reservas">
            <div class="reservation-table-scroll">
                <table class="reservation-table">
                    <thead>
                        <tr>
                            <th scope="col">Sala</th>
                            <th scope="col">Fecha y horario</th>
                            <th scope="col">Solicitante</th>
                            <th scope="col">Solicitud y recursos</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Atendido por</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="reservation-rows">
                        @foreach($reservas as $reserva)
                            @php
                                $salaNombre = optional($reserva->sala)->nombre ?? 'Sala no disponible';
                                $solicitante = optional($reserva->user)->name ?? 'Usuario no disponible';
                                $atendedor = optional($reserva->atendidoPor)->name;
                                $estadoKey = $reserva->atendida ? 'atendida' : strtolower((string) $reserva->estado);
                                $estadoLabel = $estadosReserva[$estadoKey] ?? ucfirst(str_replace('_', ' ', $estadoKey));
                                $estadoClass = $clasesEstado[$estadoKey] ?? 'reservation-status--neutral';
                                $resourceIds = $reserva->recursos->pluck('id')->implode(',');
                                $searchText = mb_strtolower(trim(implode(' ', array_filter([
                                    $salaNombre,
                                    $solicitante,
                                    $reserva->motivo,
                                    $reserva->recursos->pluck('nombre')->implode(' '),
                                    $atendedor,
                                ]))));
                                $detailData = [
                                    'id' => $reserva->id,
                                    'room' => $salaNombre,
                                    'location' => optional($reserva->sala)->ubicacion ?: 'No especificada',
                                    'capacity' => optional($reserva->sala)->capacidad
                                        ? optional($reserva->sala)->capacidad . ' personas'
                                        : 'No especificada',
                                    'date' => \Carbon\Carbon::parse($reserva->fecha)->format('d/m/Y'),
                                    'start' => substr((string) $reserva->hora_inicio, 0, 5),
                                    'end' => substr((string) $reserva->hora_fin, 0, 5),
                                    'status' => $estadoLabel,
                                    'statusClass' => $estadoClass,
                                    'applicant' => $solicitante,
                                    'reason' => filled($reserva->motivo) ? $reserva->motivo : 'Sin motivo indicado',
                                    'resources' => $reserva->recursos->pluck('nombre')->values(),
                                    'attended' => (bool) $reserva->atendida,
                                    'attendedBy' => $atendedor ?: '—',
                                    'observations' => $reserva->observaciones_atencion ?: 'Sin observaciones',
                                ];
                            @endphp
                            <tr
                                data-reservation-row
                                data-search-text="{{ $searchText }}"
                                data-status="{{ $estadoKey }}"
                                data-room="{{ $reserva->sala_id }}"
                                data-resources="{{ $resourceIds }}"
                                data-date="{{ \Carbon\Carbon::parse($reserva->fecha)->format('Y-m-d') }}"
                            >
                                <td>
                                    <span class="reservation-main">{{ $salaNombre }}</span>
                                    @if(filled(optional($reserva->sala)->ubicacion))
                                        <span class="reservation-sub">{{ $reserva->sala->ubicacion }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="reservation-main">{{ \Carbon\Carbon::parse($reserva->fecha)->format('d/m/Y') }}</span>
                                    <span class="reservation-sub">{{ substr((string) $reserva->hora_inicio, 0, 5) }} – {{ substr((string) $reserva->hora_fin, 0, 5) }}</span>
                                </td>
                                <td>{{ $solicitante }}</td>
                                <td>
                                    {{ filled($reserva->motivo) ? $reserva->motivo : 'Sin motivo indicado' }}
                                    @if($reserva->recursos->isNotEmpty())
                                        <span class="reservation-resources">
                                            @foreach($reserva->recursos as $recurso)
                                                <span class="reservation-resource">{{ $recurso->nombre }}</span>
                                            @endforeach
                                        </span>
                                    @else
                                        <span class="reservation-sub">Sin recursos solicitados</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="reservation-status {{ $estadoClass }}">{{ $estadoLabel }}</span>
                                </td>
                                <td>{{ $atendedor ?: '—' }}</td>
                                <td>
                                    <div class="reservation-actions">
                                        <div class="reservation-actions__buttons">
                                            <button type="button" class="reservation-action" data-reservation-details='@json($detailData)'>Ver detalle</button>
                                            @if($estadoKey === 'pendiente' && auth()->user()->tienePermiso('reservas.approve'))
                                                <form method="POST" action="{{ route('reservas.aprobar', $reserva) }}">
                                                    @csrf
                                                    <button type="submit" class="reservation-action reservation-btn--approve">Aprobar</button>
                                                </form>
                                            @endif
                                        </div>

                                        @if($estadoKey === 'aprobada' && auth()->user()->tienePermiso('reservas.attend'))
                                            <form method="POST" action="{{ route('reservas.atender', $reserva) }}" class="reservation-attend-form">
                                                @csrf
                                                <input type="text" name="observaciones_atencion" aria-label="Observaciones de atención" placeholder="Observaciones (opcional)">
                                                <button type="submit" class="reservation-action reservation-btn--attend">Atender</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr id="reservation-no-results" hidden>
                            <td colspan="7" class="reservation-empty">
                                <strong>No hay coincidencias</strong>
                                Ajusta los filtros para ver otras reservas.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    @else
        <div class="reservation-table-panel reservation-empty">
            <strong>No hay reservas registradas</strong>
            Las nuevas solicitudes aparecerán aquí.
        </div>
    @endif
</main>

<dialog id="reservation-detail-dialog" class="reservation-dialog reservation-detail-dialog" aria-labelledby="reservation-detail-title">
    <div class="reservation-dialog__header">
        <div>
            <p class="reservation-dialog__eyebrow">Información de la solicitud</p>
            <h2 class="reservation-dialog__title" id="reservation-detail-title">Detalle de reserva</h2>
        </div>
        <button type="button" class="reservation-dialog__close" data-close-reservation-detail aria-label="Cerrar detalle">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
    <div class="reservation-dialog__body reservation-detail__body">
        <div class="reservation-detail__top">
            <span class="reservation-detail__number" id="reservation-detail-number"></span>
            <span class="reservation-status reservation-status--neutral" id="reservation-detail-status"></span>
        </div>

        <div class="reservation-detail__grid">
            <div class="reservation-detail__item">
                <span class="reservation-detail__label">Sala</span>
                <span class="reservation-detail__value" id="reservation-detail-room"></span>
            </div>
            <div class="reservation-detail__item">
                <span class="reservation-detail__label">Ubicación</span>
                <span class="reservation-detail__value" id="reservation-detail-location"></span>
            </div>
            <div class="reservation-detail__item">
                <span class="reservation-detail__label">Capacidad</span>
                <span class="reservation-detail__value" id="reservation-detail-capacity"></span>
            </div>
            <div class="reservation-detail__item">
                <span class="reservation-detail__label">Fecha y horario</span>
                <span class="reservation-detail__value" id="reservation-detail-schedule"></span>
            </div>
            <div class="reservation-detail__item reservation-detail__item--full">
                <span class="reservation-detail__label">Solicitante</span>
                <span class="reservation-detail__value" id="reservation-detail-applicant"></span>
            </div>
            <div class="reservation-detail__item reservation-detail__item--full">
                <span class="reservation-detail__label">Motivo</span>
                <span class="reservation-detail__value" id="reservation-detail-reason"></span>
            </div>
            <div class="reservation-detail__item reservation-detail__item--full">
                <span class="reservation-detail__label">Recursos solicitados</span>
                <div class="reservation-detail__resources" id="reservation-detail-resources"></div>
            </div>
        </div>

        <section class="reservation-detail__attention" id="reservation-detail-attention" hidden>
            <h3 class="reservation-detail__attention-title">Atención de la reserva</h3>
            <div class="reservation-detail__grid">
                <div class="reservation-detail__item">
                    <span class="reservation-detail__label">Atendida por</span>
                    <span class="reservation-detail__value" id="reservation-detail-attended-by"></span>
                </div>
                <div class="reservation-detail__item">
                    <span class="reservation-detail__label">Observaciones</span>
                    <span class="reservation-detail__value" id="reservation-detail-observations"></span>
                </div>
            </div>
        </section>
        <p class="reservation-detail__empty" id="reservation-detail-not-attended">Esta reserva aún no ha sido atendida.</p>
    </div>
    <div class="reservation-dialog__footer">
        <button type="button" class="reservation-btn reservation-btn--cancel" data-close-reservation-detail>Cerrar</button>
    </div>
</dialog>

@if(auth()->user()->tienePermiso('reservas.view'))
    <dialog id="reservation-dialog" class="reservation-dialog" aria-labelledby="reservation-dialog-title">
        <form method="POST" action="{{ route('reservas.store') }}">
            @csrf
            <div class="reservation-dialog__header">
                <div>
                    <p class="reservation-dialog__eyebrow">Reservas de salas</p>
                    <h2 class="reservation-dialog__title" id="reservation-dialog-title">Nueva reserva</h2>
                </div>
                <button type="button" class="reservation-dialog__close" data-close-reservation-dialog aria-label="Cerrar ventana">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>

            <div class="reservation-dialog__body">
                @if($errors->any())
                    <div class="alert alert-danger reservation-alert reservation-dialog__field--full" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="reservation-dialog__field reservation-dialog__field--full">
                    <label for="reservation-room-id">Sala</label>
                    <select id="reservation-room-id" name="sala_id" required>
                        <option value="">Selecciona una sala</option>
                        @foreach($salasDisponibles as $sala)
                            <option value="{{ $sala->id }}" @selected((string) old('sala_id') === (string) $sala->id)>
                                {{ $sala->nombre }}{{ filled($sala->ubicacion) ? ' · ' . $sala->ubicacion : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="reservation-dialog__field">
                    <label for="reservation-date">Fecha</label>
                    <input id="reservation-date" type="date" name="fecha" value="{{ old('fecha') }}" required>
                </div>

                <div class="reservation-dialog__field">
                    <label for="reservation-start">Hora de inicio</label>
                    <input id="reservation-start" type="time" name="hora_inicio" value="{{ old('hora_inicio') }}" required>
                </div>

                <div class="reservation-dialog__field">
                    <label for="reservation-end">Hora de finalización</label>
                    <input id="reservation-end" type="time" name="hora_fin" value="{{ old('hora_fin') }}" required>
                </div>

                <div class="reservation-dialog__field reservation-dialog__field--full">
                    <label for="reservation-reason">Motivo (opcional)</label>
                    <textarea id="reservation-reason" name="motivo">{{ old('motivo') }}</textarea>
                </div>

                <div class="reservation-dialog__field reservation-dialog__field--full">
                    <label>Recursos adicionales (opcional)</label>
                    @if($recursos->isNotEmpty())
                        <div class="reservation-resource-options">
                            @foreach($recursos as $recurso)
                                <label class="reservation-resource-option">
                                    <input type="checkbox" name="recursos[]" value="{{ $recurso->id }}" @checked(in_array($recurso->id, old('recursos', [])))>
                                    <span>{{ $recurso->nombre }}</span>
                                </label>
                            @endforeach
                        </div>
                    @else
                        <span class="reservation-sub">No hay recursos disponibles para solicitar.</span>
                    @endif
                </div>
            </div>

            <div class="reservation-dialog__footer">
                <button type="button" class="reservation-btn reservation-btn--cancel" data-close-reservation-dialog>Cancelar</button>
                <button type="submit" class="reservation-btn reservation-btn--save">Enviar solicitud</button>
            </div>
        </form>
    </dialog>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('reservation-search');
    const statusSelect = document.getElementById('reservation-status');
    const roomSelect = document.getElementById('reservation-room');
    const resourceSelect = document.getElementById('reservation-resource');
    const dateFromInput = document.getElementById('reservation-date-from');
    const dateToInput = document.getElementById('reservation-date-to');
    const clearFiltersButton = document.getElementById('clear-reservation-filters');
    const resultsLabel = document.getElementById('reservation-results');
    const rows = Array.from(document.querySelectorAll('[data-reservation-row]'));
    const noResults = document.getElementById('reservation-no-results');

    const applyFilters = () => {
        const search = (searchInput?.value || '').trim().toLowerCase();
        const status = statusSelect?.value || '';
        const room = roomSelect?.value || '';
        const resource = resourceSelect?.value || '';
        const dateFrom = dateFromInput?.value || '';
        const dateTo = dateToInput?.value || '';
        let visibleCount = 0;

        rows.forEach((row) => {
            const rowText = (row.dataset.searchText || '').toLowerCase();
            const rowDate = row.dataset.date || '';
            const rowResources = (row.dataset.resources || '').split(',');
            const visible = (!search || rowText.includes(search))
                && (!status || row.dataset.status === status)
                && (!room || row.dataset.room === room)
                && (!resource || rowResources.includes(resource))
                && (!dateFrom || rowDate >= dateFrom)
                && (!dateTo || rowDate <= dateTo);

            row.hidden = !visible;
            if (visible) visibleCount += 1;
        });

        if (noResults) noResults.hidden = visibleCount > 0;
        if (resultsLabel) {
            resultsLabel.textContent = `${visibleCount} ${visibleCount === 1 ? 'reserva visible' : 'reservas visibles'}`;
        }
    };

    [searchInput, statusSelect, roomSelect, resourceSelect, dateFromInput, dateToInput].forEach((input) => {
        input?.addEventListener('input', applyFilters);
        input?.addEventListener('change', applyFilters);
    });

    clearFiltersButton?.addEventListener('click', function () {
        [searchInput, statusSelect, roomSelect, resourceSelect, dateFromInput, dateToInput].forEach((input) => {
            if (input) input.value = '';
        });
        applyFilters();
    });

    applyFilters();

    const detailDialog = document.getElementById('reservation-detail-dialog');
    const detailStatus = document.getElementById('reservation-detail-status');
    const detailResources = document.getElementById('reservation-detail-resources');
    const detailAttention = document.getElementById('reservation-detail-attention');
    const detailNotAttended = document.getElementById('reservation-detail-not-attended');

    document.querySelectorAll('[data-reservation-details]').forEach((button) => {
        button.addEventListener('click', function () {
            const details = JSON.parse(button.dataset.reservationDetails);

            document.getElementById('reservation-detail-number').textContent = `Reserva #${details.id}`;
            document.getElementById('reservation-detail-room').textContent = details.room;
            document.getElementById('reservation-detail-location').textContent = details.location;
            document.getElementById('reservation-detail-capacity').textContent = details.capacity;
            document.getElementById('reservation-detail-schedule').textContent = `${details.date} · ${details.start}–${details.end}`;
            document.getElementById('reservation-detail-applicant').textContent = details.applicant;
            document.getElementById('reservation-detail-reason').textContent = details.reason;
            detailStatus.textContent = details.status;
            detailStatus.className = `reservation-status ${details.statusClass}`;

            while (detailResources.firstChild) detailResources.removeChild(detailResources.firstChild);
            if (details.resources.length) {
                details.resources.forEach((resourceName) => {
                    const tag = document.createElement('span');
                    tag.className = 'reservation-detail__resource';
                    tag.textContent = resourceName;
                    detailResources.appendChild(tag);
                });
            } else {
                detailResources.textContent = 'No se solicitaron recursos.';
            }

            detailAttention.hidden = !details.attended;
            detailNotAttended.hidden = details.attended;
            if (details.attended) {
                document.getElementById('reservation-detail-attended-by').textContent = details.attendedBy;
                document.getElementById('reservation-detail-observations').textContent = details.observations;
            }

            detailDialog.showModal();
        });
    });

    document.querySelectorAll('[data-close-reservation-detail]').forEach((button) => {
        button.addEventListener('click', function () {
            detailDialog.close();
        });
    });

    detailDialog?.addEventListener('click', function (event) {
        if (event.target === detailDialog) detailDialog.close();
    });

    const dialog = document.getElementById('reservation-dialog');
    const openButton = document.getElementById('open-reservation-modal');

    openButton?.addEventListener('click', function () {
        dialog.showModal();
    });

    document.querySelectorAll('[data-close-reservation-dialog]').forEach((button) => {
        button.addEventListener('click', function () {
            dialog.close();
        });
    });

    dialog?.addEventListener('click', function (event) {
        if (event.target === dialog) dialog.close();
    });

    @if($errors->any())
        dialog?.showModal();
    @endif
});
</script>
@endsection
