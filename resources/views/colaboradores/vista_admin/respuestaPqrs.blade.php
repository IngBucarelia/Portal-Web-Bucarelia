@extends('layouts.admin')

@section('meta_description', 'Administración y respuesta de solicitudes PQRS')
@section('titulo', 'Gestión de PQRS')

@section('ContainerGlobal')
<style>
    .pqrs-admin {
        max-width: 1440px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .pqrs-admin__header {
        display: flex;
        align-items: center;
        gap: .9rem;
        padding: 1.25rem 1.45rem;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 1.2rem;
        background:
            radial-gradient(440px 170px at 88% 0%, rgba(134, 239, 172, .17), transparent 70%),
            linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #fff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, .5);
    }

    .pqrs-admin__icon {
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

    .pqrs-admin__title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.25rem, 1.05rem + .7vw, 1.6rem);
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .pqrs-admin__subtitle {
        margin: .22rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .86rem;
    }

    .pqrs-admin__toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
        padding: .85rem 1rem;
        border: 1px solid #e3ebe5;
        border-radius: .85rem;
        background: #fff;
    }

    .pqrs-admin__filters {
        display: flex;
        flex: 1;
        flex-wrap: wrap;
        gap: .65rem;
    }

    .pqrs-admin__search,
    .pqrs-admin__status-filter {
        min-height: 42px;
        padding: .55rem .75rem;
        border: 1px solid #d2dfd5;
        border-radius: .65rem;
        background: #fff;
        color: #1b3020;
        font: inherit;
        font-size: .9rem;
    }

    .pqrs-admin__search {
        width: min(100%, 440px);
    }

    .pqrs-admin__status-filter {
        min-width: 180px;
    }

    .pqrs-admin__search:focus,
    .pqrs-admin__status-filter:focus,
    .pqrs-answer__textarea:focus {
        border-color: #3c8750;
        outline: 3px solid rgba(60, 135, 80, .14);
    }

    .pqrs-admin__count {
        margin: 0;
        color: #68776b;
        font-size: .82rem;
        white-space: nowrap;
    }

    .pqrs-admin__panel {
        overflow: hidden;
        border: 1px solid #e2eae3;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 14px 28px -24px rgba(16, 48, 23, .35);
    }

    .pqrs-admin__table-wrap {
        overflow-x: auto;
    }

    .pqrs-admin__table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .pqrs-admin__table th {
        padding: .85rem 1rem;
        border-bottom: 1px solid #e6ede7;
        background: #f7faf7;
        color: #647266;
        font-size: .69rem;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .pqrs-admin__table td {
        padding: .9rem 1rem;
        border-bottom: 1px solid #edf1ed;
        color: #26382a;
        font-size: .86rem;
        vertical-align: middle;
    }

    .pqrs-admin__table tbody tr:last-child td {
        border-bottom: 0;
    }

    .pqrs-admin__table tr[hidden] {
        display: none !important;
    }

    .pqrs-admin__table tbody tr[data-pqrs-row]:hover {
        background: #fbfdfb;
    }

    .pqrs-admin__radicado {
        color: #1d3823;
        font-weight: 750;
        white-space: nowrap;
    }

    .pqrs-admin__secondary {
        display: block;
        margin-top: .2rem;
        color: #718075;
        font-size: .78rem;
    }

    .pqrs-admin__status {
        display: inline-flex;
        align-items: center;
        padding: .3rem .6rem;
        border-radius: 999px;
        background: #fff6e8;
        color: #895b13;
        font-size: .73rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .pqrs-admin__status--answered {
        background: #edf6ef;
        color: #246236;
    }

    .pqrs-admin__actions {
        display: flex;
        flex-wrap: wrap;
        gap: .4rem;
    }

    .pqrs-admin__action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .4rem;
        min-height: 36px;
        padding: .42rem .65rem;
        border: 1px solid #cfe5d4;
        border-radius: .6rem;
        background: #f1f8f2;
        color: #236137;
        font: inherit;
        font-size: .78rem;
        font-weight: 700;
        cursor: pointer;
        transition: background-color 140ms ease, color 140ms ease, border-color 140ms ease;
    }

    .pqrs-admin__action:hover {
        border-color: #17612c;
        background: #17612c;
        color: #fff;
    }

    .pqrs-admin__action--respond {
        border-color: #d7e3f4;
        background: #f2f6fc;
        color: #315b91;
    }

    .pqrs-admin__action--respond:hover {
        border-color: #315b91;
        background: #315b91;
        color: #fff;
    }

    .pqrs-admin__empty {
        padding: 3rem 1.5rem !important;
        color: #526457 !important;
        text-align: center;
    }

    .pqrs-admin__empty-title {
        margin: 0;
        color: #24422b;
        font-size: 1rem;
        font-weight: 700;
    }

    .pqrs-admin__empty-text {
        margin: .35rem 0 0;
        font-size: .84rem;
    }

    dialog.pqrs-dialog {
        width: min(760px, calc(100vw - 1.5rem));
        max-height: calc(100dvh - 2rem);
        margin: auto;
        padding: 0;
        overflow: hidden;
        border: 1px solid #dce9df;
        border-radius: 1rem;
        background: #fff;
        color: #18301d;
        box-shadow: 0 28px 64px -20px rgba(5, 22, 9, .45);
    }

    dialog.pqrs-dialog::backdrop {
        background: rgba(8, 24, 11, .56);
        backdrop-filter: blur(5px);
    }

    .pqrs-dialog__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        background: linear-gradient(135deg, #0f3a18, #185c27);
        color: #fff;
    }

    .pqrs-dialog__title {
        margin: 0;
        color: #fff;
        font-size: 1.08rem;
        font-weight: 700;
    }

    .pqrs-dialog__close {
        display: inline-flex;
        width: 36px;
        height: 36px;
        flex: 0 0 36px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: .65rem;
        background: rgba(255, 255, 255, .1);
        color: #fff;
        cursor: pointer;
    }

    .pqrs-dialog__body {
        max-height: calc(100dvh - 9rem);
        overflow-y: auto;
        padding: 1.2rem 1.25rem;
    }

    .pqrs-dialog__footer {
        display: flex;
        justify-content: flex-end;
        gap: .55rem;
        padding: .85rem 1.25rem;
        border-top: 1px solid #edf1ed;
        background: #fbfdfb;
    }

    .pqrs-dialog__button {
        min-height: 40px;
        padding: .5rem .85rem;
        border: 1px solid #dce5de;
        border-radius: .65rem;
        background: #f5f7f5;
        color: #425348;
        font: inherit;
        font-size: .84rem;
        font-weight: 700;
        cursor: pointer;
    }

    .pqrs-detail__grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .75rem;
        margin: 0 0 1rem;
    }

    .pqrs-detail__item {
        min-width: 0;
        padding: .8rem .9rem;
        border: 1px solid #e2eae3;
        border-radius: .75rem;
        background: #f8fbf8;
    }

    .pqrs-detail__item dt {
        margin-bottom: .25rem;
        color: #647266;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .pqrs-detail__item dd {
        margin: 0;
        color: #26382a;
        font-size: .88rem;
        overflow-wrap: anywhere;
    }

    .pqrs-detail__section-title {
        margin: 1.1rem 0 .45rem;
        color: #24422b;
        font-size: .9rem;
        font-weight: 750;
    }

    .pqrs-detail__description,
    .pqrs-detail__response {
        margin: 0;
        padding: .9rem 1rem;
        border: 1px solid #e2eae3;
        border-radius: .75rem;
        background: #fff;
        color: #344a39;
        font-size: .88rem;
        line-height: 1.55;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .pqrs-detail__response {
        border-color: #d8e8dc;
        background: #f6faf7;
    }

    .pqrs-detail__notice {
        padding: .85rem 1rem;
        border: 1px solid #f1e2bd;
        border-radius: .75rem;
        background: #fffaf0;
        color: #71551a;
        font-size: .84rem;
        line-height: 1.5;
    }

    .pqrs-answer__radicado {
        margin: 0 0 1rem;
        color: #607365;
        font-size: .88rem;
    }

    .pqrs-answer__label {
        display: block;
        margin-bottom: .4rem;
        color: #35523b;
        font-size: .8rem;
        font-weight: 700;
    }

    .pqrs-answer__textarea {
        width: 100%;
        min-height: 180px;
        padding: .7rem .8rem;
        border: 1px solid #d5e0d7;
        border-radius: .65rem;
        color: #1d2c20;
        font: inherit;
        font-size: .9rem;
        resize: vertical;
    }

    .pqrs-answer__error {
        display: block;
        margin-top: .35rem;
        color: #b91c1c;
        font-size: .78rem;
    }

    .pqrs-dialog__button--primary {
        border-color: #17612c;
        background: #17612c;
        color: #fff;
    }

    .pqrs-dialog__button--primary:hover {
        background: #104c21;
    }

    @media (max-width: 760px) {
        .pqrs-admin__header {
            align-items: flex-start;
            padding: 1.05rem;
        }

        .pqrs-admin__icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .pqrs-admin__filters {
            flex-direction: column;
        }

        .pqrs-admin__search,
        .pqrs-admin__status-filter {
            width: 100%;
        }

        .pqrs-admin__table-wrap {
            overflow: visible;
        }

        .pqrs-admin__table thead {
            display: none;
        }

        .pqrs-admin__table,
        .pqrs-admin__table tbody,
        .pqrs-admin__table tbody tr[data-pqrs-row] {
            display: block;
            width: 100%;
        }

        .pqrs-admin__table tbody tr[data-pqrs-row] {
            padding: .45rem .9rem;
            border-bottom: 1px solid #e6ede7;
        }

        .pqrs-admin__table td {
            display: grid;
            grid-template-columns: minmax(6.5rem, .45fr) minmax(0, 1fr);
            gap: .75rem;
            padding: .65rem 0;
            border-bottom: 1px solid #f0f3f0;
        }

        .pqrs-admin__table td:last-child {
            border-bottom: 0;
        }

        .pqrs-admin__table td::before {
            content: attr(data-label);
            color: #647266;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .pqrs-admin__actions {
            align-items: flex-start;
        }

        .pqrs-detail__grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<main class="pqrs-admin">
    <header class="pqrs-admin__header">
        <span class="pqrs-admin__icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a4 4 0 0 1-4 4H7l-4 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4z" />
                <line x1="8" y1="9" x2="16" y2="9" />
                <line x1="8" y1="13" x2="14" y2="13" />
            </svg>
        </span>
        <div>
            <h1 class="pqrs-admin__title">Gestión de PQRS</h1>
            <p class="pqrs-admin__subtitle">Consulta las solicitudes recibidas y registra sus respuestas.</p>
        </div>
    </header>

    @if(session('success') || session('alerta_respuesta_pqrs'))
        <div class="alert alert-success mb-0" role="status">
            {{ session('success') ?? session('alerta_respuesta_pqrs') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger mb-0" role="alert">
            Revisa la respuesta ingresada e inténtalo nuevamente.
        </div>
    @endif

    <section class="pqrs-admin__toolbar" aria-label="Filtros de PQRS">
        <div class="pqrs-admin__filters">
            <label class="visually-hidden" for="pqrs-search">Buscar por radicado, tipo o solicitante</label>
            <input
                type="search"
                id="pqrs-search"
                class="pqrs-admin__search"
                placeholder="Buscar por radicado, tipo o solicitante..."
                autocomplete="off"
            >
            <label class="visually-hidden" for="pqrs-status-filter">Filtrar por estado</label>
            <select id="pqrs-status-filter" class="pqrs-admin__status-filter">
                <option value="">Todos los estados</option>
                <option value="pendiente">Pendientes</option>
                <option value="respondida">Respondidas</option>
            </select>
        </div>
        <p class="pqrs-admin__count" id="pqrs-count" aria-live="polite">
            {{ $pqrs->count() }} {{ $pqrs->count() === 1 ? 'solicitud' : 'solicitudes' }}
        </p>
    </section>

    <section class="pqrs-admin__panel" aria-label="Listado de PQRS">
        @if($pqrs->isNotEmpty())
            <div class="pqrs-admin__table-wrap">
                <table class="pqrs-admin__table">
                    <thead>
                        <tr>
                            <th scope="col">Radicado</th>
                            <th scope="col">Tipo</th>
                            <th scope="col">Solicitante</th>
                            <th scope="col">Fecha</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pqrs as $pqr)
                            @php
                                $detalles = $pqr->datos ?? [];
                                $esAnonima = ($detalles['anonimo'] ?? null) === 'Anónimo';
                                $tipos = [];
                                foreach ([
                                    'peticion' => 'Petición',
                                    'quejareclamo' => 'Queja o reclamo',
                                    'reconocimiento' => 'Reconocimiento',
                                    'sugerencia' => 'Sugerencia',
                                ] as $campo => $etiqueta) {
                                    if (!empty($detalles[$campo]) && $detalles[$campo] !== '0') {
                                        $tipos[] = $etiqueta;
                                    }
                                }
                                $solicitante = $esAnonima ? 'Anónimo' : ($detalles['nombre'] ?? 'No informado');
                                $respondida = filled($pqr->respuesta);
                            @endphp
                            <tr data-pqrs-row data-pqrs-status="{{ $respondida ? 'respondida' : 'pendiente' }}">
                                <td data-label="Radicado">
                                    <span class="pqrs-admin__radicado">{{ $pqr->radicado }}</span>
                                </td>
                                <td data-label="Tipo">
                                    {{ $tipos ? implode(', ', $tipos) : 'Sin detalle' }}
                                </td>
                                <td data-label="Solicitante">
                                    <span>{{ $solicitante }}</span>
                                    @if(!$esAnonima && !empty($detalles['correorespuesta']))
                                        <span class="pqrs-admin__secondary">{{ $detalles['correorespuesta'] }}</span>
                                    @endif
                                </td>
                                <td data-label="Fecha">
                                    {{ $pqr->created_at?->format('d/m/Y') ?? '—' }}
                                    @if($pqr->created_at)
                                        <span class="pqrs-admin__secondary">{{ $pqr->created_at->format('H:i') }}</span>
                                    @endif
                                </td>
                                <td data-label="Estado">
                                    <span class="pqrs-admin__status {{ $respondida ? 'pqrs-admin__status--answered' : '' }}">
                                        {{ $respondida ? 'Respondida' : 'Pendiente' }}
                                    </span>
                                </td>
                                <td data-label="Acciones">
                                    <div class="pqrs-admin__actions">
                                        <button type="button" class="pqrs-admin__action" data-view-pqrs="{{ $pqr->id }}">
                                            Ver PQRS
                                        </button>
                                        @unless($respondida)
                                            <button
                                                type="button"
                                                class="pqrs-admin__action pqrs-admin__action--respond"
                                                data-answer-pqrs="{{ $pqr->radicado }}"
                                            >
                                                Responder
                                            </button>
                                        @endunless
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr id="pqrs-no-results" hidden>
                            <td colspan="6" class="pqrs-admin__empty">
                                <p class="pqrs-admin__empty-title">No encontramos PQRS</p>
                                <p class="pqrs-admin__empty-text">Ajusta el texto de búsqueda o el estado seleccionado.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <div class="pqrs-admin__empty">
                <p class="pqrs-admin__empty-title">Aún no hay PQRS registradas</p>
                <p class="pqrs-admin__empty-text">Las nuevas solicitudes aparecerán aquí.</p>
            </div>
        @endif
    </section>
</main>

@foreach($pqrs as $pqr)
    @php
        $detalles = $pqr->datos ?? [];
        $esAnonima = ($detalles['anonimo'] ?? null) === 'Anónimo';
        $tipos = [];
        foreach ([
            'peticion' => 'Petición',
            'quejareclamo' => 'Queja o reclamo',
            'reconocimiento' => 'Reconocimiento',
            'sugerencia' => 'Sugerencia',
        ] as $campo => $etiqueta) {
            if (!empty($detalles[$campo]) && $detalles[$campo] !== '0') {
                $tipos[] = $etiqueta;
            }
        }
        $tiposPersona = [];
        foreach ([
            'empleados' => 'Empleado',
            'contratista' => 'Contratista',
            'visitante' => 'Visitante',
            'comunidad' => 'Comunidad',
            'proveedor' => 'Proveedor',
            'conductor' => 'Conductor',
        ] as $campo => $etiqueta) {
            if (!empty($detalles[$campo]) && $detalles[$campo] !== '0') {
                $tiposPersona[] = $etiqueta;
            }
        }
        $medios = [];
        foreach ([
            'recepcion' => 'Dirección de recepción',
            'celular_ch' => 'Celular / WhatsApp',
            'correorespuesta_ch' => 'Correo',
        ] as $campo => $etiqueta) {
            if (!empty($detalles[$campo]) && $detalles[$campo] !== '0') {
                $medios[] = $etiqueta;
            }
        }
    @endphp
    <template id="pqrs-details-{{ $pqr->id }}">
        @if(empty($detalles))
            <p class="pqrs-detail__notice">El detalle de esta PQRS no está disponible porque fue recibida antes de que el sistema empezara a guardar esa información.</p>
        @else
            <dl class="pqrs-detail__grid">
                <div class="pqrs-detail__item">
                    <dt>Radicado</dt>
                    <dd>{{ $pqr->radicado }}</dd>
                </div>
                <div class="pqrs-detail__item">
                    <dt>Fecha de recepción</dt>
                    <dd>{{ $pqr->created_at?->format('d/m/Y H:i') ?? '—' }}</dd>
                </div>
                <div class="pqrs-detail__item">
                    <dt>Tipo de solicitud</dt>
                    <dd>{{ $tipos ? implode(', ', $tipos) : 'No informado' }}</dd>
                </div>
                <div class="pqrs-detail__item">
                    <dt>Solicitante</dt>
                    <dd>{{ $esAnonima ? 'Anónimo' : ($detalles['nombre'] ?? 'No informado') }}</dd>
                </div>
                <div class="pqrs-detail__item">
                    <dt>Tipo de persona</dt>
                    <dd>{{ $tiposPersona ? implode(', ', $tiposPersona) : 'No informado' }}</dd>
                </div>
                <div class="pqrs-detail__item">
                    <dt>Medio de respuesta</dt>
                    <dd>{{ $medios ? implode(', ', $medios) : 'No informado' }}</dd>
                </div>
                @if(!$esAnonima)
                    @foreach([
                        'celular' => 'Celular',
                        'correorespuesta' => 'Correo de respuesta',
                        'direccion' => 'Dirección de recepción',
                    ] as $campo => $etiqueta)
                        @if(!empty($detalles[$campo]))
                            <div class="pqrs-detail__item">
                                <dt>{{ $etiqueta }}</dt>
                                <dd>{{ $detalles[$campo] }}</dd>
                            </div>
                        @endif
                    @endforeach
                @endif
                @if(!empty($detalles['cual']))
                    <div class="pqrs-detail__item">
                        <dt>Otro tipo de persona</dt>
                        <dd>{{ $detalles['cual'] }}</dd>
                    </div>
                @endif
                @if($pqr->archivo)
                    <div class="pqrs-detail__item">
                        <dt>Archivo adjunto</dt>
                        <dd>{{ $pqr->archivo }}</dd>
                    </div>
                @endif
            </dl>

            <h3 class="pqrs-detail__section-title">Descripción de la solicitud</h3>
            <p class="pqrs-detail__description">{{ $detalles['descripcion'] ?? 'No se registró una descripción.' }}</p>
        @endif

        @if($pqr->respuesta)
            <h3 class="pqrs-detail__section-title">Respuesta registrada</h3>
            <p class="pqrs-detail__response">{{ $pqr->respuesta }}</p>
            @if($pqr->respondidoPor)
                <span class="pqrs-admin__secondary">Respondida por {{ $pqr->respondidoPor }}</span>
            @endif
        @endif
    </template>
@endforeach

<dialog id="pqrs-view-dialog" class="pqrs-dialog" aria-labelledby="pqrs-view-title">
    <div class="pqrs-dialog__header">
        <h2 class="pqrs-dialog__title" id="pqrs-view-title">Detalle de la PQRS</h2>
        <button type="button" class="pqrs-dialog__close" data-close-pqrs-dialog aria-label="Cerrar">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
    <div class="pqrs-dialog__body" id="pqrs-view-content"></div>
    <div class="pqrs-dialog__footer">
        <button type="button" class="pqrs-dialog__button" data-close-pqrs-dialog>Cerrar</button>
    </div>
</dialog>

<dialog id="pqrs-answer-dialog" class="pqrs-dialog" aria-labelledby="pqrs-answer-title">
    <form method="POST" action="{{ route('datosResponder') }}">
        @csrf
        <input type="hidden" name="_modal" value="responder">
        <input
            type="hidden"
            name="radicado"
            id="pqrs-answer-radicado"
            value="{{ old('_modal') === 'responder' ? old('radicado') : '' }}"
        >
        <div class="pqrs-dialog__header">
            <h2 class="pqrs-dialog__title" id="pqrs-answer-title">Responder PQRS</h2>
            <button type="button" class="pqrs-dialog__close" data-close-pqrs-dialog aria-label="Cerrar">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>
        <div class="pqrs-dialog__body">
            @error('radicado')
                <span class="pqrs-answer__error">{{ $message }}</span>
            @enderror
            <p class="pqrs-answer__radicado">Radicado: <strong id="pqrs-answer-radicado-label">{{ old('_modal') === 'responder' ? old('radicado') : '' }}</strong></p>
            <label class="pqrs-answer__label" for="pqrs-answer-text">Respuesta</label>
            <textarea
                class="pqrs-answer__textarea"
                id="pqrs-answer-text"
                name="respuesta"
                minlength="5"
                maxlength="300"
                required
                placeholder="Escribe la respuesta para esta solicitud..."
            >{{ old('_modal') === 'responder' ? old('respuesta') : '' }}</textarea>
            @error('respuesta')
                <span class="pqrs-answer__error">{{ $message }}</span>
            @enderror
        </div>
        <div class="pqrs-dialog__footer">
            <button type="button" class="pqrs-dialog__button" data-close-pqrs-dialog>Cancelar</button>
            <button type="submit" class="pqrs-dialog__button pqrs-dialog__button--primary">Guardar respuesta</button>
        </div>
    </form>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('pqrs-search');
    const statusFilter = document.getElementById('pqrs-status-filter');
    const rows = Array.from(document.querySelectorAll('[data-pqrs-row]'));
    const noResults = document.getElementById('pqrs-no-results');
    const count = document.getElementById('pqrs-count');
    const viewDialog = document.getElementById('pqrs-view-dialog');
    const viewContent = document.getElementById('pqrs-view-content');
    const answerDialog = document.getElementById('pqrs-answer-dialog');
    const answerRadicado = document.getElementById('pqrs-answer-radicado');
    const answerRadicadoLabel = document.getElementById('pqrs-answer-radicado-label');
    const answerText = document.getElementById('pqrs-answer-text');

    const filterRows = function () {
        const term = search ? search.value.trim().toLocaleLowerCase() : '';
        const status = statusFilter ? statusFilter.value : '';
        let visible = 0;

        rows.forEach(function (row) {
            const matchesText = row.textContent.toLocaleLowerCase().includes(term);
            const matchesStatus = !status || row.dataset.pqrsStatus === status;
            row.hidden = !(matchesText && matchesStatus);
            if (!row.hidden) visible++;
        });

        if (noResults) noResults.hidden = visible > 0;
        if (count) count.textContent = `${visible} ${visible === 1 ? 'solicitud' : 'solicitudes'}`;
    };

    if (search) search.addEventListener('input', filterRows);
    if (statusFilter) statusFilter.addEventListener('change', filterRows);

    document.addEventListener('click', function (event) {
        const target = event.target instanceof Element ? event.target : null;
        if (!target) return;

        const viewButton = target.closest('[data-view-pqrs]');
        if (viewButton && viewDialog && viewContent) {
            const template = document.getElementById(`pqrs-details-${viewButton.dataset.viewPqrs}`);
            if (template instanceof HTMLTemplateElement) {
                viewContent.replaceChildren(template.content.cloneNode(true));
                viewDialog.showModal();
            }
        }

        const answerButton = target.closest('[data-answer-pqrs]');
        if (answerButton && answerDialog && answerRadicado && answerRadicadoLabel && answerText) {
            answerRadicado.value = answerButton.dataset.answerPqrs || '';
            answerRadicadoLabel.textContent = answerRadicado.value;
            answerText.value = '';
            answerDialog.showModal();
            answerText.focus();
        }

        if (target.closest('[data-close-pqrs-dialog]')) {
            [viewDialog, answerDialog].forEach(function (dialog) {
                if (dialog && dialog.open) dialog.close();
            });
        }
    });

    if (@json(old('_modal') === 'responder') && answerDialog) {
        answerDialog.showModal();
        if (answerText) answerText.focus();
    }
});
</script>
@endsection
