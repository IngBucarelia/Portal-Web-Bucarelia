@extends('layouts.admin')

@section('meta_description', 'Administración moderna de vacantes laborales y talento humano de Palmas Oleaginosas Bucarelia S.A.S.')

@section('titulo', 'Listado de Vacantes')

@section('ContainerGlobal')
<style>
    .vac-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .vac-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.25rem 1.45rem;
        border-radius: 1.25rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 60%, #0c3114 100%);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, 0.55);
    }

    .vac-head__title {
        margin: 0;
        font-size: clamp(1.25rem, 1.05rem + 0.75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .vac-head__sub {
        margin: 0.22rem 0 0;
        font-size: 0.875rem;
        color: rgba(226, 246, 230, 0.86);
    }

    .vac-head__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.6rem;
    }

    .vac-btn-web {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        min-block-size: 44px;
        padding: 0.55rem 1.05rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        background: rgba(255, 255, 255, 0.08);
        color: #eaf7ed;
        font-size: 0.86rem;
        font-weight: 600;
        text-decoration: none;
        transition: background-color 150ms ease, transform 150ms ease, color 150ms ease;
    }

    .vac-btn-web:hover {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
        transform: translateY(-1px);
    }

    .vac-btn-create {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.34);
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 150ms ease, transform 150ms ease;
    }

    .vac-btn-create:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-1px);
    }

    .vac-btn-web:focus-visible,
    .vac-btn-create:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .vac-panel {
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, 0.24);
        overflow: clip;
    }

    .vac-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.15rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.08);
        background: rgba(244, 249, 245, 0.65);
    }

    .vac-search-box {
        position: relative;
        flex: 1 1 260px;
        max-inline-size: 440px;
        display: flex;
        align-items: center;
    }

    .vac-search-box svg {
        position: absolute;
        inset-inline-start: 0.85rem;
        color: #55705a;
        pointer-events: none;
    }

    .vac-search-input,
    .vac-select {
        min-block-size: 42px;
        border-radius: 0.78rem;
        border: 1px solid rgba(16, 62, 24, 0.18);
        background: #ffffff;
        color: #112615;
        font-size: max(0.88rem, 1em);
    }

    .vac-search-input {
        inline-size: 100%;
        padding: 0.48rem 0.9rem 0.48rem 2.45rem;
    }

    .vac-select {
        padding: 0.45rem 0.85rem;
        min-inline-size: 165px;
        cursor: pointer;
    }

    .vac-search-input:focus-visible,
    .vac-select:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .vac-count-pill {
        margin-inline-start: auto;
        font-size: 0.8rem;
        font-weight: 600;
        color: #4f6754;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .vac-table-wrap {
        overflow: auto;
        max-inline-size: 100%;
        container: vactable / inline-size;
    }

    .vac-table {
        inline-size: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .vac-table thead th {
        position: sticky;
        inset-block-start: 0;
        z-index: 2;
        background: #f2f7f3;
        color: #2f4b35;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.8rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.12);
        white-space: nowrap;
    }

    .vac-table tbody tr {
        transition: background-color 140ms ease;
    }

    .vac-table tbody tr:hover {
        background: rgba(236, 248, 239, 0.55);
    }

    .vac-table tbody tr[hidden] {
        display: none;
    }

    .vac-table tbody td {
        padding: 0.9rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.07);
        vertical-align: middle;
        color: #18301d;
        font-size: 0.875rem;
    }

    .vac-table tbody tr:last-child td {
        border-block-end: 0;
    }

    .vac-item-cell {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        min-inline-size: 240px;
        max-inline-size: 520px;
    }

    .vac-badge-icon {
        inline-size: 46px;
        block-size: 46px;
        border-radius: 0.78rem;
        overflow: hidden;
        background: #eaf5ed;
        border: 1px solid rgba(20, 122, 45, 0.2);
        color: #145c23;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .vac-badge-icon img {
        inline-size: 100%;
        block-size: 100%;
        object-fit: cover;
    }

    .vac-image-hint {
        margin: 0.35rem 0 0;
        color: #65796a;
        font-size: 0.78rem;
    }

    .vac-image-preview {
        max-inline-size: 360px;
        margin-top: 0.65rem;
        overflow: hidden;
        border: 1px solid rgba(16, 62, 24, 0.12);
        border-radius: 0.75rem;
        background: #f3f7f3;
    }

    .vac-image-preview[hidden] {
        display: none;
    }

    .vac-image-preview img {
        display: block;
        inline-size: 100%;
        max-block-size: 190px;
        object-fit: cover;
    }

    .vac-text-meta {
        min-inline-size: 0;
    }

    .vac-title {
        font-weight: 700;
        font-size: 0.94rem;
        color: #102414;
        line-height: 1.32;
    }

    .vac-excerpt {
        margin-top: 0.2rem;
        font-size: 0.8rem;
        color: #56705b;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .vac-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        padding: 0.26rem 0.7rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .vac-status-pill__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
    }

    .vac-status-pill--active {
        background: #eaf5ed;
        color: #0e6624;
        border: 1px solid rgba(20, 122, 45, 0.22);
    }

    .vac-status-pill--active .vac-status-pill__dot {
        background: #16a34a;
    }

    .vac-status-pill--inactive {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid rgba(100, 116, 139, 0.22);
    }

    .vac-status-pill--inactive .vac-status-pill__dot {
        background: #94a3b8;
    }

    .vac-posts-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        padding: 0.3rem 0.72rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        font-family: inherit;
        text-decoration: none;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color 140ms ease, transform 140ms ease;
    }

    .vac-posts-pill--has {
        background: #eff6ff;
        color: #1d4ed8;
        border: 1px solid rgba(37, 99, 235, 0.22);
    }

    .vac-posts-pill--has:hover {
        background: #1d4ed8;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .vac-posts-pill--empty {
        background: #f8fafc;
        color: #64748b;
        border: 1px solid rgba(148, 163, 184, 0.24);
    }

    .vac-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.42rem;
    }

    .vac-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 38px;
        block-size: 38px;
        border-radius: 0.72rem;
        border: 1px solid transparent;
        cursor: pointer;
        text-decoration: none;
        transition: background-color 140ms ease, color 140ms ease, transform 140ms ease;
    }

    .vac-icon-btn:hover {
        transform: translateY(-1px);
    }

    .vac-icon-btn--view {
        background: #eaf5ed;
        border-color: rgba(17, 122, 44, 0.22);
        color: #0e6624;
    }

    .vac-icon-btn--view:hover {
        background: #147a2d;
        color: #ffffff;
    }

    .vac-icon-btn--posts {
        background: #eff6ff;
        border-color: rgba(37, 99, 235, 0.22);
        color: #1d4ed8;
    }

    .vac-icon-btn--posts:hover {
        background: #1d4ed8;
        color: #ffffff;
    }

    .vac-icon-btn--edit {
        background: #fef9c3;
        border-color: rgba(202, 138, 4, 0.25);
        color: #854d0e;
    }

    .vac-icon-btn--edit:hover {
        background: #ca8a04;
        color: #ffffff;
    }

    .vac-icon-btn--pause {
        background: #ffedd5;
        border-color: rgba(234, 88, 12, 0.24);
        color: #c2410c;
    }

    .vac-icon-btn--pause:hover {
        background: #ea580c;
        color: #ffffff;
    }

    .vac-icon-btn--activate {
        background: #ecfdf5;
        border-color: rgba(5, 150, 105, 0.24);
        color: #047857;
    }

    .vac-icon-btn--activate:hover {
        background: #059669;
        color: #ffffff;
    }

    .vac-icon-btn:focus-visible,
    .vac-posts-pill:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .vac-empty-cell {
        text-align: center;
        padding: 2.5rem 1rem !important;
        color: #546e59;
    }

    @container vactable (width < 780px) {
        .vac-table,
        .vac-table thead,
        .vac-table tbody,
        .vac-table tr,
        .vac-table th,
        .vac-table td {
            display: block;
        }

        .vac-table thead {
            display: none;
        }

        .vac-table tbody {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 0.85rem;
        }

        .vac-table tbody tr {
            border: 1px solid rgba(16, 62, 24, 0.12);
            border-radius: 1rem;
            background: #ffffff;
            padding: 0.35rem 0;
        }

        .vac-table tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.6rem 0.9rem;
            border-block-end: 1px solid rgba(16, 62, 24, 0.06);
        }

        .vac-table tbody td:last-child {
            border-block-end: 0;
        }

        .vac-table tbody td[data-label]::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #56705b;
            flex-shrink: 0;
        }

        .vac-table tbody td.vac-col-main {
            display: block;
        }

        .vac-table tbody td.vac-col-main::before {
            display: block;
            margin-bottom: 0.35rem;
        }

        .vac-item-cell {
            min-inline-size: 0;
            max-inline-size: none;
        }
    }

    /* Modales nativos <dialog> */
    dialog.vac-dialog {
        margin: auto;
        padding: 0;
        border: 1px solid rgba(16, 62, 24, 0.16);
        border-radius: 1.25rem;
        inline-size: min(740px, calc(100vw - 1.5rem));
        max-block-size: min(90dvh, 860px);
        background: #ffffff;
        color: #132817;
        box-shadow: 0 28px 60px -18px rgba(6, 26, 10, 0.45);
        overflow: hidden;
    }

    dialog.vac-dialog--confirm {
        inline-size: min(440px, calc(100vw - 1.5rem));
    }

    dialog.vac-dialog--posts {
        inline-size: min(920px, calc(100vw - 1.5rem));
    }

    dialog.vac-dialog:modal {
        overscroll-behavior: contain;
    }

    dialog.vac-dialog::backdrop {
        background: rgba(7, 25, 11, 0.60);
        backdrop-filter: blur(4px);
        overflow: hidden;
        overscroll-behavior: contain;
    }

    .vac-dialog__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.3rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 100%);
        color: #ffffff;
    }

    .vac-dialog__title {
        margin: 0;
        font-size: 1.06rem;
        font-weight: 700;
        color: #ffffff;
    }

    .vac-dialog__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 36px;
        block-size: 36px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.24);
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        cursor: pointer;
    }

    .vac-dialog__close:hover {
        background: rgba(255, 255, 255, 0.24);
    }

    .vac-dialog__close:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .vac-dialog__body {
        padding: 1.2rem 1.3rem 1.25rem;
        overflow-y: auto;
        max-block-size: calc(min(90dvh, 860px) - 66px);
    }

    .vac-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.9rem 1rem;
    }

    .vac-field {
        display: flex;
        flex-direction: column;
        gap: 0.26rem;
    }

    .vac-field--full {
        grid-column: 1 / -1;
    }

    .vac-field label {
        font-size: 0.83rem;
        font-weight: 600;
        color: #213d27;
    }

    .vac-hint {
        font-size: 0.74rem;
        color: #5b7260;
    }

    .vac-input,
    .vac-textarea {
        inline-size: 100%;
        padding: 0.56rem 0.85rem;
        border-radius: 0.72rem;
        border: 1px solid rgba(16, 62, 24, 0.22);
        background: #ffffff;
        color: #112615;
        font: inherit;
        font-size: max(0.92rem, 1em);
    }

    .vac-input {
        min-block-size: 44px;
    }

    .vac-textarea {
        min-block-size: 90px;
        resize: vertical;
        line-height: 1.48;
    }

    .vac-input:focus-visible,
    .vac-textarea:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .vac-check-row {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.55rem 0.85rem;
        border-radius: 0.78rem;
        background: #f4f9f5;
        border: 1px solid rgba(16, 62, 24, 0.14);
        cursor: pointer;
        inline-size: fit-content;
    }

    .vac-check-row input[type="checkbox"] {
        inline-size: 18px;
        block-size: 18px;
        accent-color: #147a2d;
        cursor: pointer;
    }

    .vac-check-row label {
        margin: 0;
        font-size: 0.86rem;
        font-weight: 600;
        color: #18351e;
        cursor: pointer;
    }

    .vac-view-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        margin-bottom: 1rem;
        padding-bottom: 0.8rem;
        border-bottom: 1px solid rgba(16, 62, 24, 0.09);
    }

    .vac-view-lead {
        margin: 0 0 1rem;
        padding: 0.82rem 1rem;
        border-radius: 0.82rem;
        background: #f2f8f3;
        border-inline-start: 3px solid #15803d;
        font-size: 0.9rem;
        line-height: 1.55;
        color: #16371d;
        white-space: pre-line;
    }

    .vac-posts-modal__intro {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: .65rem;
        margin-bottom: .85rem;
    }

    .vac-posts-modal__vacancy {
        margin: 0;
        color: #173a1f;
        font-size: 1rem;
        font-weight: 700;
    }

    .vac-posts-modal__total {
        padding: .35rem .65rem;
        border: 1px solid rgba(37, 99, 235, .18);
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: .78rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .vac-posts-modal__search {
        display: flex;
        gap: .55rem;
        margin-bottom: .85rem;
    }

    .vac-posts-modal__search input {
        flex: 1;
        min-width: 0;
        min-height: 42px;
        padding: .5rem .75rem;
        border: 1px solid rgba(16, 62, 24, .18);
        border-radius: .72rem;
        color: #132817;
        font: inherit;
        font-size: .9rem;
    }

    .vac-posts-modal__search input:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .vac-posts-modal__search button {
        min-height: 42px;
        padding: .5rem .85rem;
        border: 1px solid #1d6530;
        border-radius: .72rem;
        background: #1d6530;
        color: #fff;
        font-size: .84rem;
        font-weight: 700;
        cursor: pointer;
    }

    .vac-posts-modal__search button:hover {
        background: #164c25;
    }

    .vac-posts-modal__table-wrap {
        overflow-x: auto;
        border: 1px solid rgba(16, 62, 24, .1);
        border-radius: .82rem;
    }

    .vac-posts-modal__table {
        width: 100%;
        border-collapse: collapse;
        font-size: .84rem;
    }

    .vac-posts-modal__table th {
        padding: .7rem .8rem;
        background: #f2f7f3;
        color: #38533e;
        font-size: .7rem;
        font-weight: 750;
        letter-spacing: .04em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .vac-posts-modal__table td {
        padding: .72rem .8rem;
        border-top: 1px solid rgba(16, 62, 24, .07);
        color: #23392a;
        vertical-align: middle;
    }

    .vac-posts-modal__table tbody tr:hover {
        background: #f8fbf8;
    }

    .vac-posts-modal__person {
        display: grid;
        gap: .16rem;
        min-width: 150px;
    }

    .vac-posts-modal__name {
        color: #173a1f;
        font-weight: 700;
    }

    .vac-posts-modal__muted {
        color: #68786d;
        font-size: .77rem;
        overflow-wrap: anywhere;
    }

    .vac-posts-modal__status {
        display: inline-flex;
        align-items: center;
        padding: .3rem .55rem;
        border: 1px solid transparent;
        border-radius: 999px;
        font-size: .73rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .vac-posts-modal__status--pending { border-color: #f2dfad; background: #fff8e6; color: #865e08; }
    .vac-posts-modal__status--review { border-color: #c9d9f6; background: #eff5ff; color: #315a9a; }
    .vac-posts-modal__status--process { border-color: #c8dff0; background: #eef8ff; color: #28668c; }
    .vac-posts-modal__status--finalist { border-color: #ddcff0; background: #f7f1ff; color: #69469a; }
    .vac-posts-modal__status--accepted { border-color: #b8dfc0; background: #effaf1; color: #236331; }
    .vac-posts-modal__status--rejected { border-color: #f0c7c4; background: #fff2f1; color: #9c3933; }
    .vac-posts-modal__status--covered { border-color: #d3d9d4; background: #f1f3f1; color: #58665b; }
    .vac-posts-modal__status--other { border-color: #d9e3da; background: #f5f8f5; color: #48594b; }

    .vac-posts-modal__view {
        display: inline-flex;
        min-height: 34px;
        align-items: center;
        justify-content: center;
        padding: .35rem .65rem;
        border: 1px solid #c7dfcc;
        border-radius: .62rem;
        background: #f2f9f3;
        color: #20582d;
        font-size: .8rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .vac-posts-modal__view:hover {
        background: #e7f4e9;
        color: #164923;
    }

    .vac-posts-modal__message {
        padding: 2rem 1rem;
        color: #627268;
        font-size: .9rem;
        text-align: center;
    }

    .vac-posts-modal__message--error {
        color: #9c3933;
    }

    .vac-posts-modal__pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .7rem;
        margin-top: .8rem;
        color: #627268;
        font-size: .8rem;
    }

    .vac-posts-modal__page-btn {
        min-height: 36px;
        padding: .35rem .7rem;
        border: 1px solid #cfddd1;
        border-radius: .62rem;
        background: #fff;
        color: #285d34;
        font: inherit;
        font-weight: 700;
        cursor: pointer;
    }

    .vac-posts-modal__page-btn:disabled {
        opacity: .48;
        cursor: not-allowed;
    }

    .vac-posts-modal__page-btn:focus-visible,
    .vac-posts-modal__view:focus-visible,
    .vac-posts-modal__search button:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .vac-view-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.8rem;
    }

    .vac-req-box {
        padding: 0.8rem 0.95rem;
        border-radius: 0.85rem;
        background: #f9fcfa;
        border: 1px solid rgba(16, 62, 24, 0.1);
    }

    .vac-req-box--full {
        grid-column: 1 / -1;
    }

    .vac-req-box__label {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #4f6b55;
        margin-bottom: 0.28rem;
    }

    .vac-req-box__text {
        margin: 0;
        font-size: 0.88rem;
        line-height: 1.5;
        color: #1a3320;
        white-space: pre-line;
    }

    .vac-dialog__foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.6rem;
        padding-top: 0.9rem;
        margin-top: 0.9rem;
        border-top: 1px solid rgba(16, 62, 24, 0.08);
    }

    .vac-btn {
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 0.78rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid transparent;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .vac-btn:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .vac-btn--cancel {
        background: #f1f5f9;
        border-color: rgba(100, 116, 139, 0.25);
        color: #334155;
    }

    .vac-btn--cancel:hover {
        background: #e2e8f0;
    }

    .vac-btn--save {
        background: #147a2d;
        color: #ffffff;
    }

    .vac-btn--save:hover {
        background: #0f5f22;
    }

    .vac-btn--warning {
        background: #ea580c;
        color: #ffffff;
    }

    .vac-btn--warning:hover {
        background: #c2410c;
    }

    .vac-swal-box {
        padding: 1.75rem 1.5rem 1.45rem;
        text-align: center;
    }

    .vac-swal-icon {
        inline-size: 64px;
        block-size: 64px;
        margin: 0 auto 1rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .vac-swal-icon--warning {
        background: #fff7ed;
        border: 3px solid #fdba74;
        color: #ea580c;
    }

    .vac-swal-icon--success {
        background: #ecfdf5;
        border: 3px solid #6ee7b7;
        color: #059669;
    }

    .vac-swal-title {
        margin: 0 0 0.45rem;
        font-size: 1.18rem;
        font-weight: 700;
        color: #112615;
    }

    .vac-swal-msg {
        margin: 0 0 1.25rem;
        font-size: 0.9rem;
        color: #4f6454;
    }

    @media (max-width: 640px) {
        .vac-form-grid,
        .vac-view-grid {
            grid-template-columns: 1fr;
        }

        .vac-posts-modal__table th:nth-child(3),
        .vac-posts-modal__table td:nth-child(3) {
            display: none;
        }

        .vac-posts-modal__search button {
            flex: 0 0 auto;
        }
    }

    @media (pointer: coarse) {
        .vac-icon-btn {
            inline-size: 44px;
            block-size: 44px;
        }
    }
</style>

<div class="vac-page">
    <section class="vac-head" aria-label="Encabezado de vacantes">
        <div>
            <h1 class="vac-head__title">Vacantes y Talento</h1>
            <p class="vac-head__sub">Administra las convocatorias vigentes, los requisitos del perfil y las postulaciones recibidas.</p>
        </div>

        <div class="vac-head__actions">
            <a href="{{ route('vacantes.public') }}" target="_blank" rel="noopener noreferrer" class="vac-btn-web">
                <span>Ver en web</span>
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                </svg>
            </a>

            <button
                type="button"
                id="vac-open-create-btn"
                class="vac-btn-create"
                command="show-modal"
                commandfor="vac-create-dialog"
            >
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19" />
                    <line x1="5" y1="12" x2="19" y2="12" />
                </svg>
                <span>Nueva vacante</span>
            </button>
        </div>
    </section>

    <section class="vac-panel">
        <search>
            <div class="vac-toolbar">
                <div class="vac-search-box">
                    <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <label for="vac-search-input" class="visually-hidden">Buscar vacante</label>
                    <input
                        id="vac-search-input"
                        type="search"
                        class="vac-search-input"
                        placeholder="Buscar por cargo, estudios o requisitos..."
                        autocomplete="off"
                    >
                </div>

                <label for="vac-status-filter" class="visually-hidden">Filtrar por estado</label>
                <select id="vac-status-filter" class="vac-select" aria-label="Filtrar vacantes por estado">
                    <option value="">Todos los estados</option>
                    <option value="activa">Solo activas</option>
                    <option value="inactiva">Solo inactivas</option>
                </select>

                @php
                    $totalVacantes = $vacantes->count();
                @endphp

                <span id="vac-count-label" class="vac-count-pill" aria-live="polite" data-total="{{ $totalVacantes }}">
                    {{ $totalVacantes }} {{ $totalVacantes === 1 ? 'vacante registrada' : 'vacantes registradas' }}
                </span>
            </div>
        </search>

        <div tabindex="0" role="region" aria-labelledby="vac-table-caption" class="vac-table-wrap">
            <table class="vac-table">
                <caption id="vac-table-caption" class="visually-hidden">Listado de vacantes registradas en el sistema</caption>
                <thead>
                    <tr>
                        <th scope="col">Vacante</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Postulados</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="vac-table-body">
                    @forelse($vacantes as $vacante)
                        @php
                            $esActiva = ($vacante->estado ?? 'activa') === 'activa';
                            $estadoKey = $esActiva ? 'activa' : 'inactiva';
                            $searchContent = mb_strtolower(
                                $vacante->titulo . ' '
                                . $vacante->descripcion . ' '
                                . $vacante->estudios . ' '
                                . $vacante->conocimientos . ' '
                                . $vacante->destrezas . ' '
                                . $vacante->experiencia . ' '
                                . $vacante->requisitos_adicionales
                            );

                            $payload = [
                                'id' => $vacante->id,
                                'titulo' => $vacante->titulo,
                                'descripcion' => $vacante->descripcion,
                                'imagen_url' => $vacante->imagen ? asset('storage/' . $vacante->imagen) : null,
                                'estudios' => $vacante->estudios,
                                'conocimientos' => $vacante->conocimientos,
                                'destrezas' => $vacante->destrezas,
                                'experiencia' => $vacante->experiencia,
                                'requisitos_adicionales' => $vacante->requisitos_adicionales,
                                'activa' => $esActiva,
                                'postulaciones_count' => (int) $vacante->postulaciones_count,
                                'postulaciones_url' => route('vacantes.postulaciones.modal', $vacante->id),
                                'update_url' => route('vacantes.update', $vacante->id),
                                'deactivate_url' => route('vacantes.desactivar', $vacante->id),
                                'activate_url' => route('vacantes.activar', $vacante->id),
                            ];
                        @endphp

                        <tr
                            data-vac-row
                            data-vac-id="{{ $vacante->id }}"
                            data-status="{{ $estadoKey }}"
                            data-search-text="{{ $searchContent }}"
                        >
                            <td data-label="Vacante" class="vac-col-main">
                                <div class="vac-item-cell">
                                    <span class="vac-badge-icon" aria-hidden="true">
                                        @if($vacante->imagen)
                                            <img src="{{ asset('storage/' . $vacante->imagen) }}" alt="" loading="lazy">
                                        @else
                                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                                            </svg>
                                        @endif
                                    </span>
                                    <div class="vac-text-meta">
                                        <div class="vac-title">{{ $vacante->titulo }}</div>
                                        @if(filled($vacante->descripcion))
                                            <div class="vac-excerpt">{{ $vacante->descripcion }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td data-label="Estado">
                                <span class="vac-status-pill {{ $esActiva ? 'vac-status-pill--active' : 'vac-status-pill--inactive' }}">
                                    <span class="vac-status-pill__dot" aria-hidden="true"></span>
                                    <span>{{ $esActiva ? 'Activa' : 'Inactiva' }}</span>
                                </span>
                            </td>

                            <td data-label="Postulados">
                                @if($vacante->postulaciones_count > 0)
                                    <button
                                        type="button"
                                        class="vac-posts-pill vac-posts-pill--has"
                                        data-open-posts
                                        data-posts-url="{{ route('vacantes.postulaciones.modal', $vacante->id) }}"
                                        title="Gestionar postulaciones de {{ $vacante->titulo }}"
                                    >
                                        <span>{{ $vacante->postulaciones_count }}</span>
                                        <span>{{ $vacante->postulaciones_count === 1 ? 'postulado' : 'postulados' }}</span>
                                    </button>
                                @else
                                    <span class="vac-posts-pill vac-posts-pill--empty">0 postulados</span>
                                @endif
                            </td>

                            <td data-label="Acciones" class="text-end">
                                <div class="vac-actions">
                                    <button
                                        type="button"
                                        class="vac-icon-btn vac-icon-btn--view"
                                        data-action="view"
                                        data-vacante='@json($payload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Ver requisitos y detalle"
                                        aria-label="Ver requisitos de {{ $vacante->titulo }}"
                                    >
                                        <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>

                                    @if($vacante->postulaciones_count > 0)
                                        <button
                                            type="button"
                                            class="vac-icon-btn vac-icon-btn--posts"
                                            data-open-posts
                                            data-posts-url="{{ route('vacantes.postulaciones.modal', $vacante->id) }}"
                                            title="Gestionar postulaciones"
                                            aria-label="Gestionar postulaciones de {{ $vacante->titulo }}"
                                        >
                                            <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                                <circle cx="9" cy="7" r="4" />
                                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            </svg>
                                        </button>
                                    @endif

                                    <button
                                        type="button"
                                        class="vac-icon-btn vac-icon-btn--edit"
                                        data-action="edit"
                                        data-vacante='@json($payload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                        title="Editar vacante"
                                        aria-label="Editar {{ $vacante->titulo }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </button>

                                    @if($esActiva)
                                        <button
                                            type="button"
                                            class="vac-icon-btn vac-icon-btn--pause"
                                            data-action="deactivate"
                                            data-vacante='@json($payload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                            title="Desactivar vacante"
                                            aria-label="Desactivar {{ $vacante->titulo }}"
                                        >
                                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <line x1="10" y1="15" x2="10" y2="9" />
                                                <line x1="14" y1="15" x2="14" y2="9" />
                                            </svg>
                                        </button>
                                    @else
                                        <button
                                            type="button"
                                            class="vac-icon-btn vac-icon-btn--activate"
                                            data-action="activate"
                                            data-vacante='@json($payload, JSON_HEX_APOS | JSON_HEX_AMP)'
                                            title="Reactivar vacante"
                                            aria-label="Reactivar {{ $vacante->titulo }}"
                                        >
                                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="vac-empty-cell">
                                No hay vacantes registradas todavía. Usa el botón <strong>Nueva vacante</strong> para publicar la primera.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="vac-empty-search" hidden>
                        <td colspan="4" class="vac-empty-cell">
                            No se encontraron vacantes que coincidan con el filtro aplicado.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<form id="vac-confirm-form" method="POST" action="" class="d-none">
    @csrf
</form>

{{-- Modal: Ver requisitos y detalle de vacante --}}
<dialog id="vac-view-dialog" class="vac-dialog" closedby="any" aria-labelledby="vac-view-title">
    <div class="vac-dialog__head">
        <h1 id="vac-view-title" class="vac-dialog__title">Detalle de vacante</h1>
        <button type="button" class="vac-dialog__close" data-dialog-close="vac-view-dialog" aria-label="Cerrar ventana" autofocus>
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="vac-dialog__body">
        <div class="vac-view-top">
            <span id="view-vac-status" class="vac-status-pill"></span>
            <span id="view-vac-posts" class="vac-posts-pill vac-posts-pill--empty"></span>
        </div>

        <p id="view-vac-desc" class="vac-view-lead"></p>

        <div class="vac-view-grid">
            <div class="vac-req-box">
                <div class="vac-req-box__label">Estudios realizados</div>
                <p id="view-vac-estudios" class="vac-req-box__text"></p>
            </div>

            <div class="vac-req-box">
                <div class="vac-req-box__label">Experiencia</div>
                <p id="view-vac-experiencia" class="vac-req-box__text"></p>
            </div>

            <div class="vac-req-box">
                <div class="vac-req-box__label">Conocimientos</div>
                <p id="view-vac-conocimientos" class="vac-req-box__text"></p>
            </div>

            <div class="vac-req-box">
                <div class="vac-req-box__label">Destrezas y habilidades</div>
                <p id="view-vac-destrezas" class="vac-req-box__text"></p>
            </div>

            <div id="view-vac-adicional-wrap" class="vac-req-box vac-req-box--full" hidden>
                <div class="vac-req-box__label">Requisitos adicionales</div>
                <p id="view-vac-adicional" class="vac-req-box__text"></p>
            </div>
        </div>

        <div class="vac-dialog__foot">
            <button id="view-vac-posts-link" type="button" class="vac-btn vac-btn--save" hidden>Gestionar postulaciones</button>
            <button type="button" class="vac-btn vac-btn--cancel" data-dialog-close="vac-view-dialog">Cerrar</button>
        </div>
    </div>
</dialog>

{{-- Modal: Postulaciones recibidas por vacante --}}
<dialog id="vac-posts-dialog" class="vac-dialog vac-dialog--posts" closedby="any" aria-labelledby="vac-posts-title">
    <div class="vac-dialog__head">
        <h1 id="vac-posts-title" class="vac-dialog__title">Postulaciones recibidas</h1>
        <button type="button" class="vac-dialog__close" data-dialog-close="vac-posts-dialog" aria-label="Cerrar ventana" autofocus>
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="vac-dialog__body">
        <div class="vac-posts-modal__intro">
            <p id="vac-posts-vacancy" class="vac-posts-modal__vacancy"></p>
            <span id="vac-posts-total" class="vac-posts-modal__total"></span>
        </div>

        <form id="vac-posts-search-form" class="vac-posts-modal__search" role="search">
            <label for="vac-posts-search" class="visually-hidden">Buscar postulante por nombre, documento o correo</label>
            <input id="vac-posts-search" type="search" placeholder="Buscar por nombre, cédula o correo" autocomplete="off">
            <button type="submit">Buscar</button>
        </form>

        <div id="vac-posts-loading" class="vac-posts-modal__message" role="status" hidden>Cargando postulaciones...</div>
        <div id="vac-posts-error" class="vac-posts-modal__message vac-posts-modal__message--error" role="alert" hidden></div>
        <div id="vac-posts-empty" class="vac-posts-modal__message" hidden>No hay postulaciones para esta vacante.</div>

        <div id="vac-posts-content" class="vac-posts-modal__table-wrap" hidden>
            <table class="vac-posts-modal__table">
                <caption class="visually-hidden">Postulaciones de la vacante seleccionada</caption>
                <thead>
                    <tr>
                        <th scope="col">Postulante</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Recibida</th>
                        <th scope="col">Acción</th>
                    </tr>
                </thead>
                <tbody id="vac-posts-table-body"></tbody>
            </table>
        </div>

        <div id="vac-posts-pagination" class="vac-posts-modal__pagination" hidden>
            <button type="button" id="vac-posts-previous" class="vac-posts-modal__page-btn">Anterior</button>
            <span id="vac-posts-page-info" aria-live="polite"></span>
            <button type="button" id="vac-posts-next" class="vac-posts-modal__page-btn">Siguiente</button>
        </div>
    </div>
</dialog>

{{-- Modal: Crear nueva vacante --}}
<dialog id="vac-create-dialog" class="vac-dialog" closedby="any" aria-labelledby="vac-create-title">
    <div class="vac-dialog__head">
        <h1 id="vac-create-title" class="vac-dialog__title">Crear nueva vacante</h1>
        <button type="button" class="vac-dialog__close" data-dialog-close="vac-create-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="vac-dialog__body">
        @if($errors->any() && old('_modal') === 'create')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('vacantes.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="vac-form-grid">
                <div class="vac-field vac-field--full">
                    <label for="create-vac-titulo">Título de la vacante</label>
                    <input
                        id="create-vac-titulo"
                        type="text"
                        name="titulo"
                        maxlength="255"
                        class="vac-input"
                        value="{{ old('_modal') === 'create' ? old('titulo') : '' }}"
                        placeholder="Ej: Auxiliar de Mantenimiento"
                        required
                    >
                </div>

                <div class="vac-field vac-field--full">
                    <label for="create-vac-desc">Descripción general</label>
                    <textarea
                        id="create-vac-desc"
                        name="descripcion"
                        maxlength="5000"
                        class="vac-textarea"
                        placeholder="Resume el propósito principal del cargo..."
                        required
                    >{{ old('_modal') === 'create' ? old('descripcion') : '' }}</textarea>
                </div>

                <div class="vac-field">
                    <label for="create-vac-estudios">Estudios realizados</label>
                    <textarea
                        id="create-vac-estudios"
                        name="estudios"
                        maxlength="3000"
                        class="vac-textarea"
                        placeholder="Nivel académico o formación requerida..."
                        required
                    >{{ old('_modal') === 'create' ? old('estudios') : '' }}</textarea>
                </div>

                <div class="vac-field">
                    <label for="create-vac-experiencia">Experiencia</label>
                    <textarea
                        id="create-vac-experiencia"
                        name="experiencia"
                        maxlength="3000"
                        class="vac-textarea"
                        placeholder="Tiempo o áreas de experiencia previa..."
                        required
                    >{{ old('_modal') === 'create' ? old('experiencia') : '' }}</textarea>
                </div>

                <div class="vac-field">
                    <label for="create-vac-conocimientos">Conocimientos</label>
                    <textarea
                        id="create-vac-conocimientos"
                        name="conocimientos"
                        maxlength="3000"
                        class="vac-textarea"
                        placeholder="Conocimientos técnicos o específicos..."
                        required
                    >{{ old('_modal') === 'create' ? old('conocimientos') : '' }}</textarea>
                </div>

                <div class="vac-field">
                    <label for="create-vac-destrezas">Destrezas y habilidades</label>
                    <textarea
                        id="create-vac-destrezas"
                        name="destrezas"
                        maxlength="3000"
                        class="vac-textarea"
                        placeholder="Competencias clave del perfil..."
                        required
                    >{{ old('_modal') === 'create' ? old('destrezas') : '' }}</textarea>
                </div>

                <div class="vac-field vac-field--full">
                    <label for="create-vac-adicional">Requisitos adicionales (Opcional)</label>
                    <textarea
                        id="create-vac-adicional"
                        name="requisitos_adicionales"
                        maxlength="3000"
                        class="vac-textarea"
                        placeholder="Licencias, disponibilidad u observaciones adicionales..."
                    >{{ old('_modal') === 'create' ? old('requisitos_adicionales') : '' }}</textarea>
                </div>

                <div class="vac-field vac-field--full">
                    <label for="create-vac-imagen">Imagen de la vacante (Opcional)</label>
                    <input
                        id="create-vac-imagen"
                        type="file"
                        name="imagen"
                        class="vac-input"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >
                    <p class="vac-image-hint">Formatos JPG, PNG o WEBP. Máximo 5 MB.</p>
                    <div id="create-vac-image-preview" class="vac-image-preview" hidden></div>
                </div>

                <div class="vac-field vac-field--full">
                    <div class="vac-check-row">
                        <input
                            id="create-vac-activa"
                            type="checkbox"
                            name="activa"
                            value="1"
                            @checked(old('_modal') === 'create' ? (bool) old('activa') : true)
                        >
                        <label for="create-vac-activa">Publicar vacante como activa en el sitio web</label>
                    </div>
                </div>
            </div>

            <div class="vac-dialog__foot">
                <button type="button" class="vac-btn vac-btn--cancel" data-dialog-close="vac-create-dialog">Cancelar</button>
                <button type="submit" class="vac-btn vac-btn--save">Guardar vacante</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Editar vacante --}}
<dialog id="vac-edit-dialog" class="vac-dialog" closedby="any" aria-labelledby="vac-edit-title">
    <div class="vac-dialog__head">
        <h1 id="vac-edit-title" class="vac-dialog__title">Editar vacante</h1>
        <button type="button" class="vac-dialog__close" data-dialog-close="vac-edit-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="vac-dialog__body">
        @if($errors->any() && old('_modal') === 'edit')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form
            id="vac-edit-form"
            method="POST"
            action="{{ old('_modal') === 'edit' && old('_vacante_id') ? route('vacantes.update', old('_vacante_id')) : '' }}"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            <div class="vac-form-grid">
                <div class="vac-field vac-field--full">
                    <label for="edit-vac-titulo">Título de la vacante</label>
                    <input
                        id="edit-vac-titulo"
                        type="text"
                        name="titulo"
                        maxlength="255"
                        class="vac-input"
                        value="{{ old('_modal') === 'edit' ? old('titulo') : '' }}"
                        required
                    >
                </div>

                <div class="vac-field vac-field--full">
                    <label for="edit-vac-desc">Descripción general</label>
                    <textarea
                        id="edit-vac-desc"
                        name="descripcion"
                        maxlength="5000"
                        class="vac-textarea"
                        required
                    >{{ old('_modal') === 'edit' ? old('descripcion') : '' }}</textarea>
                </div>

                <div class="vac-field">
                    <label for="edit-vac-estudios">Estudios realizados</label>
                    <textarea
                        id="edit-vac-estudios"
                        name="estudios"
                        maxlength="3000"
                        class="vac-textarea"
                        required
                    >{{ old('_modal') === 'edit' ? old('estudios') : '' }}</textarea>
                </div>

                <div class="vac-field">
                    <label for="edit-vac-experiencia">Experiencia</label>
                    <textarea
                        id="edit-vac-experiencia"
                        name="experiencia"
                        maxlength="3000"
                        class="vac-textarea"
                        required
                    >{{ old('_modal') === 'edit' ? old('experiencia') : '' }}</textarea>
                </div>

                <div class="vac-field">
                    <label for="edit-vac-conocimientos">Conocimientos</label>
                    <textarea
                        id="edit-vac-conocimientos"
                        name="conocimientos"
                        maxlength="3000"
                        class="vac-textarea"
                        required
                    >{{ old('_modal') === 'edit' ? old('conocimientos') : '' }}</textarea>
                </div>

                <div class="vac-field">
                    <label for="edit-vac-destrezas">Destrezas y habilidades</label>
                    <textarea
                        id="edit-vac-destrezas"
                        name="destrezas"
                        maxlength="3000"
                        class="vac-textarea"
                        required
                    >{{ old('_modal') === 'edit' ? old('destrezas') : '' }}</textarea>
                </div>

                <div class="vac-field vac-field--full">
                    <label for="edit-vac-adicional">Requisitos adicionales (Opcional)</label>
                    <textarea
                        id="edit-vac-adicional"
                        name="requisitos_adicionales"
                        maxlength="3000"
                        class="vac-textarea"
                    >{{ old('_modal') === 'edit' ? old('requisitos_adicionales') : '' }}</textarea>
                </div>

                <div class="vac-field vac-field--full">
                    <label for="edit-vac-imagen">Imagen de la vacante (Opcional)</label>
                    <input
                        id="edit-vac-imagen"
                        type="file"
                        name="imagen"
                        class="vac-input"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >
                    <p class="vac-image-hint">Formatos JPG, PNG o WEBP. Máximo 5 MB. Si no eliges otra imagen, se conservará la actual.</p>
                    <div id="edit-vac-image-preview" class="vac-image-preview" hidden></div>
                </div>

                <div class="vac-field vac-field--full">
                    <div class="vac-check-row">
                        <input
                            id="edit-vac-activa"
                            type="checkbox"
                            name="activa"
                            value="1"
                            @checked(old('_modal') === 'edit' ? (bool) old('activa') : false)
                        >
                        <label for="edit-vac-activa">Vacante activa y visible para postulantes</label>
                    </div>
                </div>
            </div>

            <div class="vac-dialog__foot">
                <button type="button" class="vac-btn vac-btn--cancel" data-dialog-close="vac-edit-dialog">Cancelar</button>
                <button type="submit" class="vac-btn vac-btn--save">Guardar cambios</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Confirmación de cambio de estado (Desactivar / Activar) --}}
<dialog id="vac-confirm-dialog" class="vac-dialog vac-dialog--confirm" closedby="any" aria-labelledby="vac-confirm-title">
    <div class="vac-swal-box">
        <div id="vac-confirm-icon" class="vac-swal-icon vac-swal-icon--warning" aria-hidden="true"></div>
        <h1 id="vac-confirm-title" class="vac-swal-title">Confirmar acción</h1>
        <p id="vac-confirm-msg" class="vac-swal-msg"></p>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" class="vac-btn vac-btn--cancel" data-dialog-close="vac-confirm-dialog" autofocus>Cancelar</button>
            <button type="button" id="vac-confirm-accept" class="vac-btn vac-btn--warning">Confirmar</button>
        </div>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('vac-search-input');
        const statusSelect = document.getElementById('vac-status-filter');
        const countLabel = document.getElementById('vac-count-label');
        const tableBody = document.getElementById('vac-table-body');
        const rows = Array.from(document.querySelectorAll('tr[data-vac-row]'));
        const emptySearchRow = document.getElementById('vac-empty-search');
        const totalVacantes = Number(countLabel?.getAttribute('data-total') || rows.length);

        const createDialog = document.getElementById('vac-create-dialog');
        const openCreateBtn = document.getElementById('vac-open-create-btn');

        const viewDialog = document.getElementById('vac-view-dialog');
        const viewTitle = document.getElementById('vac-view-title');
        const viewStatus = document.getElementById('view-vac-status');
        const viewPosts = document.getElementById('view-vac-posts');
        const viewDesc = document.getElementById('view-vac-desc');
        const viewEstudios = document.getElementById('view-vac-estudios');
        const viewExperiencia = document.getElementById('view-vac-experiencia');
        const viewConocimientos = document.getElementById('view-vac-conocimientos');
        const viewDestrezas = document.getElementById('view-vac-destrezas');
        const viewAdicionalWrap = document.getElementById('view-vac-adicional-wrap');
        const viewAdicional = document.getElementById('view-vac-adicional');
        const viewPostsLink = document.getElementById('view-vac-posts-link');

        const postsDialog = document.getElementById('vac-posts-dialog');
        const postsVacancy = document.getElementById('vac-posts-vacancy');
        const postsTotal = document.getElementById('vac-posts-total');
        const postsSearchForm = document.getElementById('vac-posts-search-form');
        const postsSearchInput = document.getElementById('vac-posts-search');
        const postsLoading = document.getElementById('vac-posts-loading');
        const postsError = document.getElementById('vac-posts-error');
        const postsEmpty = document.getElementById('vac-posts-empty');
        const postsContent = document.getElementById('vac-posts-content');
        const postsTableBody = document.getElementById('vac-posts-table-body');
        const postsPagination = document.getElementById('vac-posts-pagination');
        const postsPageInfo = document.getElementById('vac-posts-page-info');
        const postsPrevious = document.getElementById('vac-posts-previous');
        const postsNext = document.getElementById('vac-posts-next');
        let postsRequestId = 0;

        const editDialog = document.getElementById('vac-edit-dialog');
        const editForm = document.getElementById('vac-edit-form');
        const editTitulo = document.getElementById('edit-vac-titulo');
        const editDesc = document.getElementById('edit-vac-desc');
        const editEstudios = document.getElementById('edit-vac-estudios');
        const editExperiencia = document.getElementById('edit-vac-experiencia');
        const editConocimientos = document.getElementById('edit-vac-conocimientos');
        const editDestrezas = document.getElementById('edit-vac-destrezas');
        const editAdicional = document.getElementById('edit-vac-adicional');
        const editActiva = document.getElementById('edit-vac-activa');
        const createImageInput = document.getElementById('create-vac-imagen');
        const createImagePreview = document.getElementById('create-vac-image-preview');
        const editImageInput = document.getElementById('edit-vac-imagen');
        const editImagePreview = document.getElementById('edit-vac-image-preview');
        const imagePreviewUrls = new WeakMap();

        const renderImagePreview = (input, preview, fallbackUrl = null) => {
            const previousUrl = imagePreviewUrls.get(input);
            if (previousUrl) URL.revokeObjectURL(previousUrl);

            const file = input.files && input.files[0];
            const imageUrl = file ? URL.createObjectURL(file) : fallbackUrl;

            if (!imageUrl) {
                preview.replaceChildren();
                preview.hidden = true;
                return;
            }

            if (file) imagePreviewUrls.set(input, imageUrl);
            else imagePreviewUrls.delete(input);

            const image = document.createElement('img');
            image.src = imageUrl;
            image.alt = 'Vista previa de la imagen de la vacante';
            preview.replaceChildren(image);
            preview.hidden = false;
        };

        createImageInput?.addEventListener('change', () => {
            renderImagePreview(createImageInput, createImagePreview);
        });

        editImageInput?.addEventListener('change', () => {
            renderImagePreview(editImageInput, editImagePreview);
        });

        const confirmDialog = document.getElementById('vac-confirm-dialog');
        const confirmIcon = document.getElementById('vac-confirm-icon');
        const confirmTitle = document.getElementById('vac-confirm-title');
        const confirmMsg = document.getElementById('vac-confirm-msg');
        const confirmAccept = document.getElementById('vac-confirm-accept');
        const confirmForm = document.getElementById('vac-confirm-form');
        let pendingUrl = '';

        const applyFilters = () => {
            const term = (searchInput?.value || '').trim().toLowerCase();
            const status = statusSelect?.value || '';
            const hasFilter = term !== '' || status !== '';
            let visible = 0;

            rows.forEach((row) => {
                const text = row.getAttribute('data-search-text') || '';
                const rowStatus = row.getAttribute('data-status') || '';
                const matchesText = term === '' || text.includes(term);
                const matchesStatus = status === '' || rowStatus === status;
                const show = matchesText && matchesStatus;

                row.hidden = !show;
                if (show) visible += 1;
            });

            if (emptySearchRow) {
                emptySearchRow.hidden = !(hasFilter && visible === 0 && rows.length > 0);
            }

            if (countLabel) {
                if (hasFilter) {
                    countLabel.textContent = `${visible} ${visible === 1 ? 'resultado' : 'resultados'} de ${totalVacantes}`;
                } else {
                    countLabel.textContent = `${totalVacantes} ${totalVacantes === 1 ? 'vacante registrada' : 'vacantes registradas'}`;
                }
            }
        };

        searchInput?.addEventListener('input', applyFilters);
        statusSelect?.addEventListener('change', applyFilters);

        // Light-dismiss fallback cuando closedby no está disponible
        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const outside = (e, dialog) => {
                const r = dialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
                let pressedOutside = false;
                dialog.addEventListener('pointerdown', (e) => { pressedOutside = outside(e, dialog); });
                dialog.addEventListener('pointerup', (e) => {
                    if (pressedOutside && outside(e, dialog)) dialog.close();
                });
            });
        }

        document.querySelectorAll('dialog.vac-dialog').forEach((dialog) => {
            dialog.addEventListener('close', () => { dialog.returnValue = ''; });
        });

        if (openCreateBtn && createDialog && !('commandForElement' in HTMLButtonElement.prototype)) {
            openCreateBtn.addEventListener('click', () => createDialog.showModal());
        }

        document.querySelectorAll('[data-dialog-close]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = document.getElementById(btn.getAttribute('data-dialog-close'));
                if (target) target.close('cancel');
            });
        });

        const iconSvgs = {
            warning: '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="10" y1="15" x2="10" y2="9"/><line x1="14" y1="15" x2="14" y2="9"/></svg>',
            success: '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
        };

        const openConfirm = ({ tone, title, message, acceptLabel, btnClass, url }) => {
            confirmIcon.className = `vac-swal-icon vac-swal-icon--${tone}`;
            confirmIcon.innerHTML = iconSvgs[tone];
            confirmTitle.textContent = title;
            confirmMsg.textContent = message;
            confirmAccept.className = `vac-btn ${btnClass}`;
            confirmAccept.textContent = acceptLabel;
            confirmAccept.disabled = false;
            pendingUrl = url;
            confirmDialog.showModal();
        };

        const loadPostulaciones = async (endpoint, page = 1, search = '') => {
            if (!postsDialog || !endpoint) return;

            const requestId = ++postsRequestId;
            postsDialog.dataset.endpoint = endpoint;
            postsSearchInput.value = search;
            postsVacancy.textContent = 'Postulaciones';
            postsTotal.textContent = '';
            postsLoading.hidden = false;
            postsError.hidden = true;
            postsEmpty.hidden = true;
            postsContent.hidden = true;
            postsPagination.hidden = true;
            postsTableBody.replaceChildren();

            if (!postsDialog.open) postsDialog.showModal();

            try {
                const url = new URL(endpoint, window.location.origin);
                url.searchParams.set('page', String(page));
                if (search.trim()) url.searchParams.set('search', search.trim());

                const response = await fetch(url.toString(), {
                    headers: { Accept: 'application/json' },
                });
                if (!response.ok) {
                    throw new Error(`No se pudieron cargar las postulaciones (HTTP ${response.status}).`);
                }

                const data = await response.json();
                if (requestId !== postsRequestId) return;

                postsVacancy.textContent = data.vacante || 'Postulaciones';
                postsTotal.textContent = `${data.pagination.total} ${data.pagination.total === 1 ? 'postulación' : 'postulaciones'}`;

                if (data.postulaciones.length === 0) {
                    postsEmpty.hidden = false;
                } else {
                    data.postulaciones.forEach((postulacion) => {
                        const row = document.createElement('tr');

                        const personCell = document.createElement('td');
                        const person = document.createElement('div');
                        person.className = 'vac-posts-modal__person';
                        const name = document.createElement('span');
                        name.className = 'vac-posts-modal__name';
                        name.textContent = postulacion.nombre || 'Nombre no disponible';
                        const documentNumber = document.createElement('span');
                        documentNumber.className = 'vac-posts-modal__muted';
                        documentNumber.textContent = `Cédula: ${postulacion.documento || 'No registra'}`;
                        const email = document.createElement('span');
                        email.className = 'vac-posts-modal__muted';
                        email.textContent = postulacion.email || 'Correo no registrado';
                        person.append(name, documentNumber, email);
                        personCell.append(person);

                        const statusCell = document.createElement('td');
                        const status = document.createElement('span');
                        status.className = `vac-posts-modal__status vac-posts-modal__status--${postulacion.estado_clase || 'other'}`;
                        status.textContent = postulacion.estado || 'Sin estado';
                        statusCell.append(status);

                        const dateCell = document.createElement('td');
                        dateCell.textContent = postulacion.recibida || '—';

                        const actionCell = document.createElement('td');
                        const viewLink = document.createElement('a');
                        viewLink.className = 'vac-posts-modal__view';
                        viewLink.href = postulacion.url;
                        viewLink.textContent = 'Ver';
                        actionCell.append(viewLink);

                        row.append(personCell, statusCell, dateCell, actionCell);
                        postsTableBody.append(row);
                    });

                    postsContent.hidden = false;
                }

                if (data.pagination.last_page > 1) {
                    postsPagination.hidden = false;
                    postsPageInfo.textContent = `${data.pagination.from}–${data.pagination.to} de ${data.pagination.total}`;
                    postsPrevious.disabled = data.pagination.current_page <= 1;
                    postsNext.disabled = data.pagination.current_page >= data.pagination.last_page;
                    postsDialog.dataset.page = String(data.pagination.current_page);
                    postsDialog.dataset.lastPage = String(data.pagination.last_page);
                }
            } catch (error) {
                if (requestId !== postsRequestId) return;
                console.error('Error al cargar postulaciones de vacante:', error);
                postsError.textContent = error instanceof Error
                    ? error.message
                    : 'Ocurrió un error inesperado al cargar las postulaciones.';
                postsError.hidden = false;
            } finally {
                if (requestId === postsRequestId) postsLoading.hidden = true;
            }
        };

        postsSearchForm?.addEventListener('submit', (event) => {
            event.preventDefault();
            loadPostulaciones(
                postsDialog?.dataset.endpoint || '',
                1,
                postsSearchInput?.value || ''
            );
        });

        viewPostsLink?.addEventListener('click', () => {
            const endpoint = viewPostsLink.dataset.postsUrl || '';
            if (viewDialog?.open) viewDialog.close();
            loadPostulaciones(endpoint);
        });

        postsPrevious?.addEventListener('click', () => {
            const page = Number(postsDialog?.dataset.page || 1);
            loadPostulaciones(postsDialog?.dataset.endpoint || '', page - 1, postsSearchInput?.value || '');
        });

        postsNext?.addEventListener('click', () => {
            const page = Number(postsDialog?.dataset.page || 1);
            loadPostulaciones(postsDialog?.dataset.endpoint || '', page + 1, postsSearchInput?.value || '');
        });

        tableBody?.addEventListener('click', async (event) => {
            const postsButton = event.target instanceof Element
                ? event.target.closest('button[data-open-posts]')
                : null;
            if (postsButton) {
                await loadPostulaciones(postsButton.getAttribute('data-posts-url') || '');
                return;
            }

            const btn = event.target instanceof Element ? event.target.closest('button[data-action]') : null;
            if (!btn) return;

            let vac = null;
            try { vac = JSON.parse(btn.getAttribute('data-vacante') || 'null'); } catch {}
            if (!vac) return;

            const action = btn.getAttribute('data-action');

            if (action === 'view' && viewDialog) {
                viewTitle.textContent = vac.titulo || 'Detalle de vacante';
                viewStatus.className = `vac-status-pill ${vac.activa ? 'vac-status-pill--active' : 'vac-status-pill--inactive'}`;
                viewStatus.textContent = vac.activa ? 'Estado: Activa' : 'Estado: Inactiva';

                const count = Number(vac.postulaciones_count || 0);
                viewPosts.className = `vac-posts-pill ${count > 0 ? 'vac-posts-pill--has' : 'vac-posts-pill--empty'}`;
                viewPosts.textContent = `${count} ${count === 1 ? 'postulado' : 'postulados'}`;

                viewDesc.textContent = vac.descripcion || 'Sin descripción registrada.';
                viewEstudios.textContent = vac.estudios || 'No especificado.';
                viewExperiencia.textContent = vac.experiencia || 'No especificado.';
                viewConocimientos.textContent = vac.conocimientos || 'No especificado.';
                viewDestrezas.textContent = vac.destrezas || 'No especificado.';

                if (vac.requisitos_adicionales && String(vac.requisitos_adicionales).trim() !== '') {
                    viewAdicional.textContent = vac.requisitos_adicionales;
                    viewAdicionalWrap.hidden = false;
                } else {
                    viewAdicional.textContent = '';
                    viewAdicionalWrap.hidden = true;
                }

                if (count > 0 && vac.postulaciones_url) {
                    viewPostsLink.dataset.postsUrl = vac.postulaciones_url;
                    viewPostsLink.hidden = false;
                } else {
                    delete viewPostsLink.dataset.postsUrl;
                    viewPostsLink.hidden = true;
                }

                viewDialog.showModal();
            } else if (action === 'edit' && editDialog) {
                editForm.action = vac.update_url;
                editImageInput.value = '';
                renderImagePreview(editImageInput, editImagePreview, vac.imagen_url || null);
                editTitulo.value = vac.titulo || '';
                editDesc.value = vac.descripcion || '';
                editEstudios.value = vac.estudios || '';
                editExperiencia.value = vac.experiencia || '';
                editConocimientos.value = vac.conocimientos || '';
                editDestrezas.value = vac.destrezas || '';
                editAdicional.value = vac.requisitos_adicionales || '';
                if (editActiva) editActiva.checked = Boolean(vac.activa);
                editDialog.showModal();
                editTitulo.focus();
            } else if (action === 'deactivate' && confirmDialog) {
                openConfirm({
                    tone: 'warning',
                    title: '¿Desactivar vacante?',
                    message: `"${vac.titulo}" dejará de mostrarse en el portal público de Trabaje con Nosotros, conservando su historial de postulaciones.`,
                    acceptLabel: 'Sí, desactivar',
                    btnClass: 'vac-btn--warning',
                    url: vac.deactivate_url,
                });
            } else if (action === 'activate' && confirmDialog) {
                openConfirm({
                    tone: 'success',
                    title: '¿Reactivar vacante?',
                    message: `"${vac.titulo}" volverá a estar visible y disponible para recibir postulaciones en el sitio web.`,
                    acceptLabel: 'Sí, reactivar',
                    btnClass: 'vac-btn--save',
                    url: vac.activate_url,
                });
            }
        });

        confirmAccept?.addEventListener('click', () => {
            if (!pendingUrl || !confirmForm) return;
            confirmForm.action = pendingUrl;
            confirmAccept.disabled = true;
            confirmForm.submit();
        });

        const failedModal = @json(old('_modal'));
        if (failedModal === 'create' && createDialog) createDialog.showModal();
        if (failedModal === 'edit' && editDialog) editDialog.showModal();
    });
</script>
@endsection
