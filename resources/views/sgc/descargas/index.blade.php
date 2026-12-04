@extends('layouts.admin')

@section('titulo', 'Historial de descargas | SGC')

@section('ContainerGlobal')
<style>
    .sgc-downloads {
        max-width: 1440px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .sgc-downloads__header {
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

    .sgc-downloads__icon {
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

    .sgc-downloads__title {
        margin: 0;
        color: #fff;
        font-size: clamp(1.25rem, 1.05rem + .7vw, 1.6rem);
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .sgc-downloads__subtitle {
        margin: .22rem 0 0;
        color: rgba(226, 246, 230, .86);
        font-size: .86rem;
    }

    .sgc-downloads__toolbar {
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

    .sgc-downloads__search-wrap {
        position: relative;
        width: min(100%, 440px);
    }

    .sgc-downloads__search-icon {
        position: absolute;
        top: 50%;
        left: .8rem;
        width: 17px;
        height: 17px;
        color: #708174;
        transform: translateY(-50%);
        pointer-events: none;
    }

    .sgc-downloads__search {
        width: 100%;
        min-height: 42px;
        padding: .55rem .75rem .55rem 2.45rem;
        border: 1px solid #d2dfd5;
        border-radius: .65rem;
        color: #1b3020;
        font: inherit;
        font-size: .9rem;
    }

    .sgc-downloads__search:focus {
        border-color: #3c8750;
        outline: 3px solid rgba(60, 135, 80, .14);
    }

    .sgc-downloads__count {
        margin: 0;
        color: #68776b;
        font-size: .82rem;
    }

    .sgc-downloads__panel {
        overflow: hidden;
        border: 1px solid #e2eae3;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 14px 28px -24px rgba(16, 48, 23, .35);
    }

    .sgc-downloads__table-wrap {
        overflow-x: auto;
    }

    .sgc-downloads__table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .sgc-downloads__table th {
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

    .sgc-downloads__table td {
        padding: .9rem 1rem;
        border-bottom: 1px solid #edf1ed;
        color: #26382a;
        font-size: .86rem;
        vertical-align: middle;
    }

    .sgc-downloads__table tbody tr:last-child td {
        border-bottom: 0;
    }

    .sgc-downloads__table tr[hidden] {
        display: none !important;
    }

    .sgc-downloads__table tbody tr[data-download-row]:hover {
        background: #fbfdfb;
    }

    .sgc-downloads__document-code {
        display: inline-flex;
        margin-bottom: .3rem;
        padding: .25rem .5rem;
        border-radius: .5rem;
        background: #f0f5f1;
        color: #31523a;
        font-size: .73rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .sgc-downloads__document-title {
        display: block;
        color: #1d3823;
        font-weight: 700;
    }

    .sgc-downloads__user-name {
        display: block;
        color: #26382a;
        font-weight: 700;
    }

    .sgc-downloads__user-email,
    .sgc-downloads__date-time {
        display: block;
        margin-top: .18rem;
        color: #718075;
        font-size: .78rem;
    }

    .sgc-downloads__date {
        color: #31523a;
        font-weight: 600;
        white-space: nowrap;
    }

    .sgc-downloads__empty {
        padding: 3rem 1.5rem !important;
        color: #526457 !important;
        text-align: center;
    }

    .sgc-downloads__empty-title {
        margin: 0;
        color: #24422b;
        font-size: 1rem;
        font-weight: 700;
    }

    .sgc-downloads__empty-text {
        margin: .35rem 0 0;
        font-size: .84rem;
    }

    @media (max-width: 700px) {
        .sgc-downloads__header {
            align-items: flex-start;
            padding: 1.05rem;
        }

        .sgc-downloads__icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
        }

        .sgc-downloads__toolbar {
            align-items: stretch;
        }

        .sgc-downloads__search-wrap {
            width: 100%;
        }

        .sgc-downloads__table-wrap {
            overflow: visible;
        }

        .sgc-downloads__table thead {
            display: none;
        }

        .sgc-downloads__table,
        .sgc-downloads__table tbody,
        .sgc-downloads__table tbody tr[data-download-row] {
            display: block;
            width: 100%;
        }

        .sgc-downloads__table tbody tr[data-download-row] {
            padding: .45rem .9rem;
            border-bottom: 1px solid #e6ede7;
        }

        .sgc-downloads__table tbody tr[data-download-row]:last-of-type {
            border-bottom: 0;
        }

        .sgc-downloads__table td {
            display: grid;
            grid-template-columns: minmax(6.5rem, .45fr) minmax(0, 1fr);
            gap: .75rem;
            padding: .65rem 0;
            border-bottom: 1px solid #f0f3f0;
        }

        .sgc-downloads__table td:last-child {
            border-bottom: 0;
        }

        .sgc-downloads__table td::before {
            content: attr(data-label);
            color: #647266;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .sgc-downloads__empty {
            display: block !important;
            padding: 2rem 1rem !important;
        }
    }
</style>

<main class="sgc-downloads">
    <header class="sgc-downloads__header">
        <span class="sgc-downloads__icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="7 10 12 15 17 10" />
                <line x1="12" y1="15" x2="12" y2="3" />
            </svg>
        </span>
        <div>
            <h1 class="sgc-downloads__title">Historial de descargas</h1>
            <p class="sgc-downloads__subtitle">Consulta quién descargó documentos del Sistema de Gestión de Calidad y cuándo.</p>
        </div>
    </header>

    <section class="sgc-downloads__toolbar" aria-label="Buscar en el historial">
        <div class="sgc-downloads__search-wrap">
            <label class="visually-hidden" for="sgc-download-search">Buscar por documento, usuario o fecha</label>
            <svg class="sgc-downloads__search-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
            <input
                type="search"
                id="sgc-download-search"
                class="sgc-downloads__search"
                placeholder="Buscar documento, usuario o fecha..."
                autocomplete="off"
            >
        </div>
        <p class="sgc-downloads__count" id="sgc-download-count" aria-live="polite">
            {{ $descargas->count() }} {{ $descargas->count() === 1 ? 'descarga' : 'descargas' }}
        </p>
    </section>

    <section class="sgc-downloads__panel" aria-label="Registro de descargas">
        @if($descargas->isNotEmpty())
            <div class="sgc-downloads__table-wrap">
                <table class="sgc-downloads__table">
                    <thead>
                        <tr>
                            <th scope="col">Documento</th>
                            <th scope="col">Usuario</th>
                            <th scope="col">Fecha de descarga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($descargas as $descarga)
                            @php($fechaDescarga = \Illuminate\Support\Carbon::parse($descarga->fecha_descarga))
                            <tr data-download-row>
                                <td data-label="Documento">
                                    <span class="sgc-downloads__document-code">{{ $descarga->documento?->codigo ?? '—' }}</span>
                                    <strong class="sgc-downloads__document-title">{{ $descarga->documento?->titulo ?? 'Documento no disponible' }}</strong>
                                </td>
                                <td data-label="Usuario">
                                    <span class="sgc-downloads__user-name">{{ $descarga->user?->name ?? 'Usuario no disponible' }}</span>
                                    @if($descarga->user?->email)
                                        <span class="sgc-downloads__user-email">{{ $descarga->user->email }}</span>
                                    @endif
                                </td>
                                <td data-label="Fecha">
                                    <time class="sgc-downloads__date" datetime="{{ $fechaDescarga->toIso8601String() }}">
                                        {{ $fechaDescarga->format('d/m/Y') }}
                                    </time>
                                    <span class="sgc-downloads__date-time">{{ $fechaDescarga->format('H:i') }}</span>
                                </td>
                            </tr>
                        @endforeach
                        <tr id="sgc-download-no-results" hidden>
                            <td colspan="3" class="sgc-downloads__empty">
                                <p class="sgc-downloads__empty-title">No encontramos descargas</p>
                                <p class="sgc-downloads__empty-text">Prueba con otro documento, usuario o fecha.</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @else
            <div class="sgc-downloads__empty">
                <p class="sgc-downloads__empty-title">Aún no hay descargas registradas</p>
                <p class="sgc-downloads__empty-text">Cuando se descarguen documentos del SGC, aparecerán aquí.</p>
            </div>
        @endif
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const search = document.getElementById('sgc-download-search');
    const rows = Array.from(document.querySelectorAll('[data-download-row]'));
    const emptyRow = document.getElementById('sgc-download-no-results');
    const count = document.getElementById('sgc-download-count');

    if (!search || !rows.length) return;

    search.addEventListener('input', function () {
        const term = this.value.trim().toLocaleLowerCase();
        let visible = 0;

        rows.forEach(function (row) {
            const matches = row.textContent.toLocaleLowerCase().includes(term);
            row.hidden = !matches;
            if (matches) visible++;
        });

        if (emptyRow) emptyRow.hidden = visible > 0;
        if (count) count.textContent = `${visible} ${visible === 1 ? 'descarga' : 'descargas'}`;
    });
});
</script>
@endsection
