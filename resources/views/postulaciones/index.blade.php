@extends('layouts.admin')

@section('meta_description', 'Consulta y filtra las postulaciones recibidas por estado, fecha, nombre o cédula.')
@section('titulo', 'Postulaciones')

@section('ContainerGlobal')
<style>
    .post-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .post-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.45rem;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 1.25rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #fff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, .55);
    }

    .post-head h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(1.25rem, 1.05rem + .75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .post-head p {
        margin: .22rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .875rem;
    }

    .post-count {
        padding: .55rem .85rem;
        border: 1px solid rgba(255, 255, 255, .24);
        border-radius: 999px;
        background: rgba(255, 255, 255, .12);
        color: #fff;
        font-size: .82rem;
        font-weight: 650;
        white-space: nowrap;
    }

    .post-panel {
        overflow: clip;
        border: 1px solid rgba(16, 62, 24, .11);
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, .96);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, .24);
    }

    .post-toolbar {
        display: grid;
        grid-template-columns: minmax(210px, 1.5fr) repeat(3, minmax(145px, 1fr)) auto auto;
        align-items: end;
        gap: .75rem;
        padding: 1rem 1.15rem;
        border-block-end: 1px solid rgba(16, 62, 24, .08);
        background: rgba(244, 249, 245, .65);
    }

    .post-filter {
        display: grid;
        gap: .35rem;
        min-width: 0;
    }

    .post-filter label {
        color: #3e5843;
        font-size: .76rem;
        font-weight: 700;
    }

    .post-input,
    .post-select {
        width: 100%;
        min-height: 42px;
        padding: .48rem .7rem;
        border: 1px solid rgba(16, 62, 24, .18);
        border-radius: .72rem;
        background: #fff;
        color: #112615;
        font-size: max(.88rem, 1em);
    }

    .post-input:focus-visible,
    .post-select:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .post-filter-actions {
        display: flex;
        align-items: end;
        gap: .5rem;
    }

    .post-filter-btn,
    .post-clear-btn {
        display: inline-flex;
        min-height: 42px;
        align-items: center;
        justify-content: center;
        padding: .5rem .85rem;
        border-radius: .72rem;
        font-size: .85rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
    }

    .post-filter-btn {
        border: 1px solid #1d6530;
        background: #1d6530;
        color: #fff;
    }

    .post-filter-btn:hover {
        background: #164c25;
        color: #fff;
    }

    .post-clear-btn {
        border: 1px solid #c9d8cc;
        background: #fff;
        color: #38533e;
    }

    .post-clear-btn:hover {
        background: #f0f6f1;
        color: #20462a;
    }

    .post-table-wrap {
        max-inline-size: 100%;
        overflow: auto;
        container: posttable / inline-size;
    }

    .post-table {
        width: 100%;
        margin: 0;
        border-collapse: separate;
        border-spacing: 0;
    }

    .post-table thead th {
        position: sticky;
        inset-block-start: 0;
        z-index: 2;
        padding: .8rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, .12);
        background: #f2f7f3;
        color: #2f4b35;
        font-size: .74rem;
        font-weight: 700;
        letter-spacing: .05em;
        text-align: start;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .post-table tbody tr {
        transition: background-color 140ms ease;
    }

    .post-table tbody tr:hover {
        background: rgba(236, 248, 239, .55);
    }

    .post-table tbody td {
        padding: .85rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, .07);
        color: #18301d;
        font-size: .875rem;
        vertical-align: middle;
    }

    .post-table tbody tr:last-child td {
        border-block-end: 0;
    }

    .post-person {
        display: grid;
        gap: .2rem;
        min-width: 180px;
    }

    .post-person__name {
        color: #18301d;
        font-weight: 700;
    }

    .post-person__document {
        color: #65756a;
        font-size: .79rem;
        font-variant-numeric: tabular-nums;
    }

    .post-status {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .34rem .65rem;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: .77rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .post-status::before {
        width: .43rem;
        height: .43rem;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .post-status--pendiente { border-color: #f2dfad; background: #fff8e6; color: #865e08; }
    .post-status--revision { border-color: #c9d9f6; background: #eff5ff; color: #315a9a; }
    .post-status--proceso { border-color: #c8dff0; background: #eef8ff; color: #28668c; }
    .post-status--finalista { border-color: #ddcff0; background: #f7f1ff; color: #69469a; }
    .post-status--aceptado { border-color: #b8dfc0; background: #effaf1; color: #236331; }
    .post-status--rechazado { border-color: #f0c7c4; background: #fff2f1; color: #9c3933; }
    .post-status--cubierta { border-color: #d3d9d4; background: #f1f3f1; color: #58665b; }
    .post-status--other { border-color: #d9e3da; background: #f5f8f5; color: #48594b; }

    .post-view-btn {
        display: inline-flex;
        min-width: 66px;
        min-height: 36px;
        align-items: center;
        justify-content: center;
        padding: .4rem .7rem;
        border: 1px solid #c7dfcc;
        border-radius: .65rem;
        background: #f2f9f3;
        color: #20582d;
        font-size: .82rem;
        font-weight: 700;
        text-decoration: none;
    }

    .post-view-btn:hover {
        border-color: #85b790;
        background: #e7f4e9;
        color: #164923;
    }

    .post-empty {
        padding: 2.5rem 1rem !important;
        color: #647469 !important;
        text-align: center;
    }

    .post-pagination {
        padding: .85rem 1.15rem;
        border-block-start: 1px solid rgba(16, 62, 24, .08);
        background: #fff;
    }

    .post-pagination nav p {
        margin-block-end: .5rem;
        color: #66776a;
        font-size: .82rem;
    }

    .post-pagination nav > div:first-child {
        display: none;
    }

    .post-pagination nav > div:last-child {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
    }

    .post-pagination nav span,
    .post-pagination nav a {
        color: #285d34;
        font-size: .84rem;
    }

    @media (max-width: 1050px) {
        .post-toolbar {
            grid-template-columns: repeat(3, minmax(150px, 1fr));
        }
    }

    @container posttable (max-width: 760px) {
        .post-table,
        .post-table tbody,
        .post-table tr,
        .post-table td {
            display: block;
            width: 100%;
        }

        .post-table thead {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            clip-path: inset(50%);
        }

        .post-table tbody {
            display: grid;
            gap: .75rem;
            padding: .75rem;
        }

        .post-table tbody tr {
            overflow: hidden;
            border: 1px solid rgba(16, 62, 24, .12);
            border-radius: .85rem;
            background: #fff;
        }

        .post-table tbody td {
            display: grid;
            grid-template-columns: minmax(100px, .7fr) minmax(0, 1.5fr);
            gap: .75rem;
            align-items: center;
            padding: .68rem .8rem;
            border-block-end: 1px solid rgba(16, 62, 24, .07);
            text-align: start !important;
        }

        .post-table tbody td::before {
            color: #56705b;
            content: attr(data-label);
            font-size: .7rem;
            font-weight: 750;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .post-table tbody td:last-child {
            border-block-end: 0;
        }

        .post-table tbody td.post-empty {
            display: block;
            border: 0;
        }

        .post-table tbody td.post-empty::before {
            content: none;
        }
    }

    @media (max-width: 640px) {
        .post-head {
            padding: 1rem;
        }

        .post-toolbar {
            grid-template-columns: 1fr 1fr;
            padding: .85rem;
        }

        .post-filter--search {
            grid-column: 1 / -1;
        }

        .post-filter-actions {
            grid-column: 1 / -1;
        }

        .post-filter-actions > * {
            flex: 1;
        }

        .post-count {
            white-space: normal;
        }
    }
</style>

<main class="post-page">
    <header class="post-head">
        <div>
            <h1>Postulaciones</h1>
            <p>Consulta y filtra las postulaciones recibidas para las vacantes.</p>
        </div>
        <span class="post-count">
            {{ $postulaciones->total() }} {{ $postulaciones->total() === 1 ? 'postulación' : 'postulaciones' }}
        </span>
    </header>

    <section class="post-panel" aria-label="Listado de postulaciones">
        <form method="GET" action="{{ route('postulaciones.index') }}" class="post-toolbar">
            <div class="post-filter post-filter--search">
                <label for="post-search">Nombre o cédula</label>
                <input
                    id="post-search"
                    class="post-input"
                    type="search"
                    name="search"
                    value="{{ $filtros['search'] ?? '' }}"
                    placeholder="Escribe nombre o número de cédula"
                    autocomplete="off"
                >
            </div>

            <div class="post-filter">
                <label for="post-status">Estado</label>
                <select id="post-status" class="post-select" name="estado">
                    <option value="">Todos los estados</option>
                    @foreach($estados as $estado)
                        @php
                            $estadoLabels = [
                                'pendiente' => 'Pendiente',
                                'en_revision' => 'En revisión',
                                'en_proceso' => 'En proceso',
                                'finalista' => 'Finalista',
                                'aceptado' => 'Aceptado',
                                'rechazado' => 'Rechazado',
                                'Vacante Cubierta' => 'Vacante cubierta',
                            ];
                        @endphp
                        <option value="{{ $estado }}" @selected(($filtros['estado'] ?? '') === $estado)>
                            {{ $estadoLabels[$estado] ?? $estado }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="post-filter">
                <label for="post-date-from">Desde</label>
                <input
                    id="post-date-from"
                    class="post-input"
                    type="date"
                    name="desde"
                    value="{{ $filtros['desde'] ?? '' }}"
                >
            </div>

            <div class="post-filter">
                <label for="post-date-to">Hasta</label>
                <input
                    id="post-date-to"
                    class="post-input"
                    type="date"
                    name="hasta"
                    value="{{ $filtros['hasta'] ?? '' }}"
                >
            </div>

            <div class="post-filter-actions">
                <button class="post-filter-btn" type="submit">Filtrar</button>
                <a class="post-clear-btn" href="{{ route('postulaciones.index') }}">Limpiar</a>
            </div>
        </form>

        @if($errors->any())
            <div class="alert alert-danger m-3 mb-0" role="alert">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div tabindex="0" role="region" aria-labelledby="post-table-caption" class="post-table-wrap">
            <table class="post-table">
                <caption id="post-table-caption" class="visually-hidden">Postulaciones recibidas</caption>
                <thead>
                    <tr>
                        <th scope="col">Postulante</th>
                        <th scope="col">Vacante</th>
                        <th scope="col">Recibida</th>
                        <th scope="col">Estado</th>
                        <th scope="col" class="text-end">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($postulaciones as $postulacion)
                        @php
                            $status = (string) $postulacion->estado;
                            $statusClass = match ($status) {
                                'pendiente' => 'pendiente',
                                'en_revision' => 'revision',
                                'en_proceso' => 'proceso',
                                'finalista' => 'finalista',
                                'aceptado' => 'aceptado',
                                'rechazado' => 'rechazado',
                                'Vacante Cubierta' => 'cubierta',
                                default => 'other',
                            };
                            $statusLabel = [
                                'pendiente' => 'Pendiente',
                                'en_revision' => 'En revisión',
                                'en_proceso' => 'En proceso',
                                'finalista' => 'Finalista',
                                'aceptado' => 'Aceptado',
                                'rechazado' => 'Rechazado',
                                'Vacante Cubierta' => 'Vacante cubierta',
                            ][$status] ?? ucfirst(str_replace('_', ' ', $status));
                        @endphp
                        <tr>
                            <td data-label="Postulante">
                                <div class="post-person">
                                    <span class="post-person__name">{{ $postulacion->nombre }}</span>
                                    <span class="post-person__document">Cédula: {{ $postulacion->documento }}</span>
                                </div>
                            </td>
                            <td data-label="Vacante">{{ $postulacion->vacante->titulo ?? 'Vacante no disponible' }}</td>
                            <td data-label="Recibida">
                                {{ $postulacion->created_at ? $postulacion->created_at->format('d/m/Y H:i') : '—' }}
                            </td>
                            <td data-label="Estado">
                                <span class="post-status post-status--{{ $statusClass }}">{{ $statusLabel }}</span>
                            </td>
                            <td data-label="Acción" class="text-end">
                                <a href="{{ route('post.show', $postulacion) }}" class="post-view-btn">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="post-empty">
                                No hay postulaciones que coincidan con los filtros seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($postulaciones->hasPages())
            <div class="post-pagination">
                {{ $postulaciones->links() }}
            </div>
        @endif
    </section>
</main>
@endsection
