@extends('layouts.admin')

@section('meta_description', 'Administración moderna de usuarios, roles y acceso al sistema.')

@section('titulo', 'Gestión de Usuarios')

@section('ContainerGlobal')
<style>
    .usr-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* Cabecera superior */
    .usr-head {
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

    .usr-head__title {
        margin: 0;
        font-size: clamp(1.25rem, 1.05rem + 0.75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .usr-head__sub {
        margin: 0.22rem 0 0;
        font-size: 0.875rem;
        color: rgba(226, 246, 230, 0.86);
    }

    .usr-btn-create {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: rgba(255, 255, 255, 0.16);
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 150ms ease, transform 150ms ease;
    }

    .usr-btn-create:hover {
        background: rgba(255, 255, 255, 0.26);
        transform: translateY(-1px);
    }

    /* Tarjetas métricas */
    .usr-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
        gap: 0.85rem;
    }

    .usr-stat {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.9rem 1.1rem;
        border-radius: 1rem;
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid rgba(16, 62, 24, 0.10);
        box-shadow: 0 8px 20px -16px rgba(10, 42, 16, 0.22);
    }

    .usr-stat__label {
        display: block;
        font-size: 0.76rem;
        font-weight: 600;
        color: #556c59;
    }

    .usr-stat__val {
        display: block;
        margin-top: 0.12rem;
        font-size: 1.4rem;
        font-weight: 800;
        line-height: 1.1;
        color: #112615;
        font-variant-numeric: tabular-nums;
    }

    .usr-stat__icon {
        inline-size: 40px;
        block-size: 40px;
        border-radius: 0.78rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .usr-stat__icon--total { background: #e8f5eb; color: #126b27; }
    .usr-stat__icon--active { background: #dcfce7; color: #15803d; }
    .usr-stat__icon--inactive { background: #fee2e2; color: #b91c1c; }
    .usr-stat__icon--admin { background: #fef3c7; color: #a16207; }

    /* Panel principal de tabla */
    .usr-panel {
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, 0.24);
        overflow: clip;
    }

    .usr-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.15rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.08);
        background: rgba(244, 249, 245, 0.65);
    }

    .usr-search-box {
        position: relative;
        flex: 1 1 250px;
        display: flex;
        align-items: center;
    }

    .usr-search-box svg {
        position: absolute;
        inset-inline-start: 0.85rem;
        color: #55705a;
        pointer-events: none;
    }

    .usr-search-input {
        inline-size: 100%;
        min-block-size: 42px;
        padding: 0.48rem 0.9rem 0.48rem 2.45rem;
        border-radius: 0.78rem;
        border: 1px solid rgba(16, 62, 24, 0.18);
        background: #ffffff;
        color: #112615;
        font-size: max(0.9rem, 1em);
    }

    .usr-search-input:focus-visible,
    .usr-filter-select:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .usr-filter-select {
        min-block-size: 42px;
        padding: 0.45rem 2rem 0.45rem 0.85rem;
        border-radius: 0.78rem;
        border: 1px solid rgba(16, 62, 24, 0.18);
        background-color: #ffffff;
        color: #142a18;
        font-size: 0.875rem;
        font-weight: 500;
        flex: 0 1 190px;
    }

    .usr-count-pill {
        margin-inline-start: auto;
        font-size: 0.8rem;
        font-weight: 600;
        color: #4f6754;
        white-space: nowrap;
    }

    /* Tabla responsiva moderna (responsive-table) */
    .usr-table-wrap {
        overflow: auto;
        max-inline-size: 100%;
        container: usrtable / inline-size;
    }

    .usr-table {
        inline-size: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .usr-table thead th {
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

    .usr-table tbody tr {
        transition: background-color 140ms ease;
    }

    .usr-table tbody tr:hover {
        background: rgba(236, 248, 239, 0.55);
    }

    .usr-table tbody td {
        padding: 0.8rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.07);
        vertical-align: middle;
        color: #18301d;
        font-size: 0.875rem;
    }

    .usr-table tbody tr:last-child td {
        border-block-end: 0;
    }

    .usr-identity {
        display: flex;
        align-items: center;
        gap: 0.72rem;
        min-inline-size: 0;
    }

    .usr-avatar {
        inline-size: 36px;
        block-size: 36px;
        border-radius: 0.7rem;
        background: linear-gradient(135deg, #1b8c38, #0f5620);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .usr-avatar--inactive {
        background: linear-gradient(135deg, #94a3b8, #64748b);
    }

    .usr-name {
        font-weight: 600;
        color: #102414;
        line-height: 1.25;
    }

    .usr-self-tag {
        display: inline-flex;
        align-items: center;
        margin-inline-start: 0.35rem;
        padding: 0.1rem 0.45rem;
        border-radius: 999px;
        background: #e0f2fe;
        color: #0369a1;
        font-size: 0.68rem;
        font-weight: 700;
    }

    .usr-email {
        color: #4b6150;
        font-size: 0.84rem;
    }

    .usr-role-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.24rem 0.65rem;
        border-radius: 999px;
        background: #edf6ef;
        border: 1px solid rgba(17, 122, 44, 0.16);
        color: #145323;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .usr-access-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.22rem 0.6rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .usr-access-pill--admin {
        background: #fef3c7;
        color: #92400e;
        border: 1px solid rgba(217, 119, 6, 0.22);
    }

    .usr-access-pill--std {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid rgba(100, 116, 139, 0.16);
    }

    .usr-state-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.24rem 0.68rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .usr-state-dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .usr-state-pill--active {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid rgba(22, 163, 74, 0.22);
    }

    .usr-state-pill--active .usr-state-dot {
        background: #16a34a;
    }

    .usr-state-pill--inactive {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid rgba(220, 38, 38, 0.2);
    }

    .usr-state-pill--inactive .usr-state-dot {
        background: #dc2626;
    }

    /* Botones de acción únicamente con iconos */
    .usr-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.45rem;
    }

    .usr-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 38px;
        block-size: 38px;
        border-radius: 0.72rem;
        border: 1px solid transparent;
        background: #f3f6f4;
        color: #1d3b23;
        cursor: pointer;
        transition: background-color 140ms ease, color 140ms ease, border-color 140ms ease, transform 140ms ease;
    }

    .usr-icon-btn:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .usr-icon-btn--edit {
        background: #eaf5ed;
        border-color: rgba(17, 122, 44, 0.18);
        color: #0e6624;
    }

    .usr-icon-btn--edit:hover {
        background: #15803d;
        border-color: #15803d;
        color: #ffffff;
    }

    .usr-icon-btn--deactivate {
        background: #fef2f2;
        border-color: rgba(220, 38, 38, 0.18);
        color: #b91c1c;
    }

    .usr-icon-btn--deactivate:hover:not(:disabled) {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }

    .usr-icon-btn--activate {
        background: #ecfdf5;
        border-color: rgba(16, 185, 129, 0.25);
        color: #047857;
    }

    .usr-icon-btn--activate:hover:not(:disabled) {
        background: #059669;
        border-color: #059669;
        color: #ffffff;
    }

    .usr-icon-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    .usr-icon-btn:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .usr-pagination {
        padding: 0.9rem 1.15rem;
        border-block-start: 1px solid rgba(16, 62, 24, 0.08);
        display: flex;
        justify-content: center;
    }

    .usr-pagination .pagination {
        margin: 0;
        gap: 0.25rem;
    }

    .usr-pagination .page-link {
        border-radius: 0.6rem;
        color: #155e28;
        border-color: rgba(16, 62, 24, 0.14);
    }

    .usr-pagination .page-item.active .page-link {
        background-color: #147a2d;
        border-color: #147a2d;
        color: #ffffff;
    }

    .usr-empty {
        padding: 2.5rem 1rem !important;
        text-align: center;
        color: #556b59 !important;
    }

    /* Adaptación móvil / tarjeta apilada mediante @container */
    @container usrtable (width < 760px) {
        .usr-table,
        .usr-table thead,
        .usr-table tbody,
        .usr-table tr,
        .usr-table th,
        .usr-table td {
            display: block;
        }

        .usr-table thead {
            display: none;
        }

        .usr-table tbody {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 0.85rem;
        }

        .usr-table tbody tr {
            border: 1px solid rgba(16, 62, 24, 0.12);
            border-radius: 1rem;
            background: #ffffff;
            padding: 0.35rem 0;
            box-shadow: 0 4px 12px -10px rgba(8, 36, 14, 0.2);
        }

        .usr-table tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.52rem 0.9rem;
            border-block-end: 1px solid rgba(16, 62, 24, 0.06);
        }

        .usr-table tbody td[data-label]::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #56705b;
            flex-shrink: 0;
        }

        .usr-table tbody td.usr-col-identity::before {
            display: none;
        }
    }

    /* Modales nativos <dialog> (modern-web-guidance: dialog + forms) */
    dialog.usr-dialog {
        margin: auto;
        padding: 0;
        inline-size: min(520px, calc(100vw - 1.5rem));
        max-block-size: calc(100dvh - 2rem);
        border: 1px solid rgba(16, 62, 24, 0.16);
        border-radius: 1.35rem;
        background: #ffffff;
        color: #132817;
        box-shadow: 0 28px 64px -20px rgba(5, 22, 9, 0.45);
        overflow: hidden;
    }

    dialog.usr-dialog--confirm {
        inline-size: min(430px, calc(100vw - 1.5rem));
    }

    dialog.usr-dialog--wide {
        inline-size: min(820px, calc(100vw - 1.5rem));
    }

    .usr-icon-btn--perm {
        background: #eef2ff;
        border-color: rgba(55, 48, 163, 0.18);
        color: #3730a3;
    }

    .usr-icon-btn--perm:hover {
        background: #3730a3;
        border-color: #3730a3;
        color: #ffffff;
    }

    .usr-icon-btn--process {
        background: #eff6ff;
        border-color: rgba(37, 99, 235, 0.18);
        color: #1d4ed8;
    }

    .usr-icon-btn--process:hover {
        background: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
    }

    .usr-override-badge {
        display: inline-flex;
        align-items: center;
        margin-inline-start: 0.35rem;
        padding: 0.1rem 0.45rem;
        border-radius: 999px;
        background: #ede9fe;
        color: #5b21b6;
        font-size: 0.67rem;
        font-weight: 700;
    }

    .usr-perm-banner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        padding: 0.72rem 0.9rem;
        margin-block-end: 0.9rem;
        border-radius: 0.85rem;
        background: #f4f8f5;
        border: 1px solid rgba(16, 62, 24, 0.10);
        font-size: 0.82rem;
        color: #18341e;
    }

    .usr-perm-reset-btn {
        padding: 0.32rem 0.75rem;
        border-radius: 999px;
        border: 1px solid rgba(16, 62, 24, 0.22);
        background: #ffffff;
        color: #145323;
        font-size: 0.76rem;
        font-weight: 600;
        cursor: pointer;
    }

    .usr-perm-reset-btn:hover {
        background: #e8f5eb;
    }

    .usr-perm-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 0.8rem;
    }

    .usr-process-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 0.55rem;
    }

    .usr-process-option {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        padding: 0.72rem 0.8rem;
        border: 1px solid rgba(16, 62, 24, 0.12);
        border-radius: 0.75rem;
        background: #fbfdfb;
        color: #18301d;
        font-size: 0.82rem;
        line-height: 1.35;
        cursor: pointer;
    }

    .usr-process-option input {
        inline-size: 18px;
        block-size: 18px;
        margin: 0.05rem 0 0;
        accent-color: #15803d;
        flex: 0 0 auto;
    }

    .usr-perm-group {
        padding: 0.8rem 0.9rem;
        border-radius: 0.95rem;
        border: 1px solid rgba(16, 62, 24, 0.11);
        background: #fbfdfb;
    }

    .usr-perm-group__title {
        margin: 0 0 0.55rem;
        padding-bottom: 0.4rem;
        border-bottom: 1px solid rgba(16, 62, 24, 0.08);
        font-size: 0.82rem;
        font-weight: 700;
        color: #0e4c1d;
    }

    .usr-perm-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        padding: 0.4rem 0;
        border-bottom: 1px solid rgba(16, 62, 24, 0.05);
    }

    .usr-perm-row:last-child {
        border-bottom: 0;
    }

    .usr-perm-info {
        min-inline-size: 0;
    }

    .usr-perm-name {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #132817;
        line-height: 1.25;
    }

    .usr-perm-rol-tag {
        display: inline-block;
        font-size: 0.69rem;
        font-weight: 600;
        margin-top: 0.12rem;
        color: #4f6853;
    }

    .usr-perm-select {
        min-block-size: 34px;
        padding: 0.25rem 0.55rem;
        border-radius: 0.6rem;
        border: 1px solid rgba(16, 62, 24, 0.20);
        background: #ffffff;
        color: #122816;
        font-size: 0.77rem;
        font-weight: 600;
        flex-shrink: 0;
    }

    dialog.usr-dialog:modal {
        overscroll-behavior: contain;
    }

    dialog.usr-dialog::backdrop {
        background: rgba(8, 24, 11, 0.56);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        overflow: hidden;
        overscroll-behavior: contain;
    }

    .usr-dialog__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.05rem 1.35rem;
        background: linear-gradient(135deg, #0f3a18, #185c27);
        color: #ffffff;
    }

    .usr-dialog__title {
        margin: 0;
        font-size: 1.08rem;
        font-weight: 700;
        color: #ffffff;
    }

    .usr-dialog__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 36px;
        block-size: 36px;
        border-radius: 0.65rem;
        border: 1px solid rgba(255, 255, 255, 0.22);
        background: rgba(255, 255, 255, 0.10);
        color: #ffffff;
        cursor: pointer;
    }

    .usr-dialog__close:hover {
        background: rgba(255, 255, 255, 0.22);
    }

    .usr-dialog__body {
        padding: 1.25rem 1.35rem;
        overflow-y: auto;
        max-block-size: calc(100dvh - 10rem);
    }

    .usr-field {
        display: flex;
        flex-direction: column;
        gap: 0.32rem;
        margin-block-end: 1rem;
    }

    .usr-label {
        font-size: 0.84rem;
        font-weight: 600;
        color: #1a3320;
    }

    .usr-input,
    .usr-select {
        inline-size: 100%;
        min-block-size: 44px;
        padding: 0.55rem 0.85rem;
        border-radius: 0.72rem;
        border: 1px solid #9bb0a0;
        background: #ffffff;
        color: #102414;
        font-size: max(0.92rem, 1em);
    }

    .usr-input:user-invalid,
    .usr-select:user-invalid,
    .usr-input[aria-invalid="true"],
    .usr-select[aria-invalid="true"] {
        border-color: #dc2626;
    }

    .usr-input:focus-visible,
    .usr-select:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .usr-pass-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .usr-pass-wrap .usr-input {
        padding-inline-end: 2.9rem;
    }

    .usr-pass-toggle {
        position: absolute;
        inset-inline-end: 0.35rem;
        inline-size: 38px;
        block-size: 38px;
        border: 0;
        border-radius: 0.55rem;
        background: transparent;
        color: #4f6754;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .usr-pass-toggle:hover {
        background: #eef5f0;
        color: #123c1b;
    }

    .usr-hint {
        font-size: 0.76rem;
        color: #5a715e;
    }

    .usr-switches {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem 1.25rem;
        padding: 0.75rem 0.9rem;
        border-radius: 0.85rem;
        background: #f5f9f6;
        border: 1px solid rgba(16, 62, 24, 0.10);
        margin-block-end: 1rem;
    }

    .usr-check {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 600;
        color: #17301b;
    }

    .usr-check input[type="checkbox"] {
        inline-size: 18px;
        block-size: 18px;
        accent-color: #15803d;
    }

    .usr-dialog__foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.6rem;
        padding-top: 0.5rem;
    }

    .usr-btn {
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 0.78rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid transparent;
        transition: background-color 140ms ease, transform 140ms ease;
    }

    .usr-btn--cancel {
        background: #f1f5f9;
        border-color: rgba(100, 116, 139, 0.25);
        color: #334155;
    }

    .usr-btn--cancel:hover {
        background: #e2e8f0;
    }

    .usr-btn--save {
        background: #147a2d;
        color: #ffffff;
    }

    .usr-btn--save:hover {
        background: #0f5f22;
    }

    .usr-btn--danger {
        background: #dc2626;
        color: #ffffff;
    }

    .usr-btn--danger:hover {
        background: #b91c1c;
    }

    /* SweetAlert-style confirmation dialog */
    .usr-swal-box {
        padding: 1.75rem 1.5rem 1.45rem;
        text-align: center;
    }

    .usr-swal-icon {
        inline-size: 68px;
        block-size: 68px;
        margin: 0 auto 1rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 3px solid;
    }

    .usr-swal-icon--warn {
        background: #fef2f2;
        border-color: #fca5a5;
        color: #dc2626;
    }

    .usr-swal-icon--ok {
        background: #ecfdf5;
        border-color: #86efac;
        color: #15803d;
    }

    .usr-swal-title {
        margin: 0 0 0.45rem;
        font-size: 1.22rem;
        font-weight: 700;
        color: #112615;
    }

    .usr-swal-msg {
        margin: 0 0 1.25rem;
        font-size: 0.9rem;
        line-height: 1.5;
        color: #4f6454;
    }

    .usr-swal-actions {
        display: flex;
        justify-content: center;
        gap: 0.7rem;
    }

    @media (pointer: coarse) {
        .usr-icon-btn {
            inline-size: 44px;
            block-size: 44px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .usr-btn-create,
        .usr-table tbody tr,
        .usr-icon-btn,
        .usr-btn {
            transition: none;
        }
    }
</style>

<div class="usr-page">
    <section class="usr-head" aria-label="Encabezado de usuarios">
        <div>
            <h1 class="usr-head__title">Gestión de Usuarios</h1>
            <p class="usr-head__sub">Administra cuentas, roles asignados y estado de acceso al portal.</p>
        </div>

        <button
            type="button"
            id="usr-open-create-btn"
            class="usr-btn-create"
            command="show-modal"
            commandfor="usr-create-dialog"
        >
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="8.5" cy="7" r="4" />
                <line x1="20" y1="8" x2="20" y2="14" />
                <line x1="23" y1="11" x2="17" y2="11" />
            </svg>
            <span>Nuevo usuario</span>
        </button>
    </section>

    <section class="usr-stats" aria-label="Resumen de usuarios">
        <div class="usr-stat">
            <div>
                <span class="usr-stat__label">Total registrados</span>
                <strong class="usr-stat__val">{{ $stats['total'] }}</strong>
            </div>
            <span class="usr-stat__icon usr-stat__icon--total" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
            </span>
        </div>

        <div class="usr-stat">
            <div>
                <span class="usr-stat__label">Activos</span>
                <strong class="usr-stat__val">{{ $stats['activos'] }}</strong>
            </div>
            <span class="usr-stat__icon usr-stat__icon--active" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
            </span>
        </div>

        <div class="usr-stat">
            <div>
                <span class="usr-stat__label">Inactivos</span>
                <strong class="usr-stat__val">{{ $stats['inactivos'] }}</strong>
            </div>
            <span class="usr-stat__icon usr-stat__icon--inactive" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="15" y1="9" x2="9" y2="15" />
                    <line x1="9" y1="9" x2="15" y2="15" />
                </svg>
            </span>
        </div>

        <div class="usr-stat">
            <div>
                <span class="usr-stat__label">Administradores</span>
                <strong class="usr-stat__val">{{ $stats['admins'] }}</strong>
            </div>
            <span class="usr-stat__icon usr-stat__icon--admin" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
            </span>
        </div>
    </section>

    <section class="usr-panel">
        <search>
            <form id="usr-filter-form" class="usr-toolbar" method="GET" action="{{ route('usuarios.index') }}">
                <div class="usr-search-box">
                    <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <label for="usr-search-input" class="visually-hidden">Buscar usuario</label>
                    <input
                        id="usr-search-input"
                        type="search"
                        name="search"
                        class="usr-search-input"
                        value="{{ request('search') }}"
                        placeholder="Buscar por nombre, correo o rol..."
                        autocomplete="off"
                    >
                </div>

                <label for="usr-role-filter" class="visually-hidden">Filtrar por rol</label>
                <select id="usr-role-filter" name="rol_id" class="usr-filter-select">
                    <option value="">Todos los roles</option>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->id }}" @selected((string) request('rol_id') === (string) $rol->id)>
                            {{ $rol->nombre }}
                        </option>
                    @endforeach
                </select>

                <label for="usr-status-filter" class="visually-hidden">Filtrar por estado</label>
                <select id="usr-status-filter" name="estado" class="usr-filter-select">
                    <option value="">Todos los estados</option>
                    <option value="1" @selected(request('estado') === '1')>Activos</option>
                    <option value="0" @selected(request('estado') === '0')>Inactivos</option>
                </select>

                <span id="usr-count-label" class="usr-count-pill" aria-live="polite">
                    Mostrando {{ $usuarios->count() }} de {{ $usuarios->total() }}
                </span>
            </form>
        </search>

        <div tabindex="0" role="region" aria-labelledby="usr-table-caption" class="usr-table-wrap">
            <table class="usr-table">
                <caption id="usr-table-caption" class="visually-hidden">Listado administrativo de usuarios registrados</caption>
                <thead>
                    <tr>
                        <th scope="col">Usuario</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Rol / Área</th>
                        <th scope="col">Acceso</th>
                        <th scope="col">Estado</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="usr-table-body">
                    @forelse($usuarios as $usuario)
                        @php
                            $isSelf = (int) $usuario->id === (int) auth()->id();
                            $isActive = (int) $usuario->Estado === 1;
                            $effectiveRol = $usuario->effectiveRol();
                            $effectiveRolPerms = $effectiveRol ? $effectiveRol->permisos->pluck('id')->all() : [];
                            $directPermsMap = $usuario->permisosDirectos->mapWithKeys(function ($p) {
                                return [(int) $p->id => ((int) $p->pivot->permitido === 1 ? 'allow' : 'deny')];
                            })->all();
                            $overrideCount = count($directPermsMap);
                            $uParts = preg_split('/\s+/u', trim($usuario->name), -1, PREG_SPLIT_NO_EMPTY);
                            $uInitials = !empty($uParts)
                                ? mb_strtoupper(mb_substr($uParts[0], 0, 1) . (count($uParts) > 1 ? mb_substr($uParts[count($uParts) - 1], 0, 1) : ''))
                                : 'U';
                            $payload = [
                                'id' => $usuario->id,
                                'name' => $usuario->name,
                                'email' => $usuario->email,
                                'rol_id' => $effectiveRol?->id,
                                'rol_nombre' => $effectiveRol?->nombre ?? 'No asignado',
                                'rol_permisos' => $effectiveRolPerms,
                                'direct_permisos' => $directPermsMap,
                                'procesos' => $usuario->procesos->pluck('id')->map(fn ($id) => (int) $id)->all(),
                                'is_admin' => (bool) $usuario->is_admin,
                                'estado' => $isActive,
                                'is_self' => $isSelf,
                                'update_url' => route('usuarios.update', $usuario->id),
                                'permisos_url' => route('usuarios.permisos.update', $usuario->id),
                                'procesos_url' => route('usuarios.procesos.update', $usuario->id),
                                'toggle_url' => route('usuarios.toggleEstado', $usuario->id),
                            ];
                        @endphp
                        <tr>
                            <td class="usr-col-identity">
                                <div class="usr-identity">
                                    <span class="usr-avatar @if(!$isActive) usr-avatar--inactive @endif" aria-hidden="true">{{ $uInitials }}</span>
                                    <div>
                                        <div class="usr-name">
                                            {{ $usuario->name }}
                                            @if($isSelf)
                                                <span class="usr-self-tag">Tú</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Correo">
                                <span class="usr-email">{{ $usuario->email }}</span>
                            </td>
                            <td data-label="Rol">
                                <span class="usr-role-badge">{{ $effectiveRol?->nombre ?? 'No asignado' }}</span>
                                @if($overrideCount > 0)
                                    <span class="usr-override-badge" title="Tiene {{ $overrideCount }} ajustes individuales de permisos">+{{ $overrideCount }} aj.</span>
                                @endif
                            </td>
                            <td data-label="Acceso">
                                @if($usuario->is_admin)
                                    <span class="usr-access-pill usr-access-pill--admin">Administrador</span>
                                @else
                                    <span class="usr-access-pill usr-access-pill--std">Estándar</span>
                                @endif
                            </td>
                            <td data-label="Estado">
                                @if($isActive)
                                    <span class="usr-state-pill usr-state-pill--active">
                                        <span class="usr-state-dot" aria-hidden="true"></span>
                                        <span>Activo</span>
                                    </span>
                                @else
                                    <span class="usr-state-pill usr-state-pill--inactive">
                                        <span class="usr-state-dot" aria-hidden="true"></span>
                                        <span>Inactivo</span>
                                    </span>
                                @endif
                            </td>
                            <td data-label="Acciones" class="text-end">
                                <div class="usr-actions">
                                    <button
                                        type="button"
                                        class="usr-icon-btn usr-icon-btn--process"
                                        data-action="procesos"
                                        data-user='@json($payload)'
                                        title="Vincular procesos"
                                        aria-label="Vincular procesos a {{ $usuario->name }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M10 13a5 5 0 0 0 7.07 0l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                            <path d="M14 11a5 5 0 0 0-7.07 0l-3 3A5 5 0 0 0 11 21.07l1.71-1.71" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        class="usr-icon-btn usr-icon-btn--perm"
                                        data-action="permisos"
                                        data-user='@json($payload)'
                                        title="Permisos individuales"
                                        aria-label="Permisos de {{ $usuario->name }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        class="usr-icon-btn usr-icon-btn--edit"
                                        data-action="edit"
                                        data-user='@json($payload)'
                                        title="Editar usuario"
                                        aria-label="Editar usuario {{ $usuario->name }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        class="usr-icon-btn {{ $isActive ? 'usr-icon-btn--deactivate' : 'usr-icon-btn--activate' }}"
                                        data-action="toggle-estado"
                                        data-user='@json($payload)'
                                        title="{{ $isSelf ? 'No puedes desactivar tu propia cuenta' : ($isActive ? 'Desactivar usuario' : 'Activar usuario') }}"
                                        aria-label="{{ $isActive ? 'Desactivar' : 'Activar' }} usuario {{ $usuario->name }}"
                                        @if($isSelf) disabled @endif
                                    >
                                        @if($isActive)
                                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                                <circle cx="8.5" cy="7" r="4" />
                                                <line x1="17" y1="8" x2="23" y2="14" />
                                                <line x1="23" y1="8" x2="17" y2="14" />
                                            </svg>
                                        @else
                                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                                <circle cx="8.5" cy="7" r="4" />
                                                <polyline points="17 11 19 13 23 9" />
                                            </svg>
                                        @endif
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="usr-empty">
                                No se encontraron usuarios con los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="usr-pagination" class="usr-pagination">
            {{ $usuarios->links('pagination::bootstrap-5') }}
        </div>
    </section>
</div>

{{-- Formulario oculto para cambio de estado --}}
<form id="usr-toggle-form" method="POST" action="" class="d-none">
    @csrf
    @method('PATCH')
</form>

{{-- Modal: Editar usuario --}}
<dialog id="usr-edit-dialog" class="usr-dialog" closedby="any" aria-labelledby="usr-edit-title">
    <div class="usr-dialog__head">
        <h1 id="usr-edit-title" class="usr-dialog__title">Editar usuario</h1>
        <button type="button" class="usr-dialog__close" data-dialog-close="usr-edit-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="usr-dialog__body">
        @if($errors->any() && old('_modal') === 'edit')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form id="usr-edit-form" method="POST" action="{{ old('_modal') === 'edit' && old('_user_id') ? route('usuarios.update', old('_user_id')) : '' }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="_modal" value="edit">
            <input type="hidden" id="edit-user-id" name="_user_id" value="{{ old('_user_id') }}">

            <div class="usr-field">
                <label class="usr-label" for="edit-name">Nombre completo</label>
                <input
                    id="edit-name"
                    name="name"
                    type="text"
                    class="usr-input"
                    value="{{ old('_modal') === 'edit' ? old('name') : '' }}"
                    required
                    autocomplete="name"
                    autofocus
                >
            </div>

            <div class="usr-field">
                <label class="usr-label" for="edit-email">Correo institucional</label>
                <input
                    id="edit-email"
                    name="email"
                    type="email"
                    class="usr-input"
                    value="{{ old('_modal') === 'edit' ? old('email') : '' }}"
                    required
                    autocomplete="email"
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                >
            </div>

            <div class="usr-field">
                <label class="usr-label" for="edit-rol">Rol / Área</label>
                <select id="edit-rol" name="rol_id" class="usr-select" required>
                    <option value="">Selecciona un rol</option>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->id }}" @selected(old('_modal') === 'edit' && (string) old('rol_id') === (string) $rol->id)>
                            {{ $rol->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="usr-field">
                <label class="usr-label" for="edit-password">Nueva contraseña (opcional)</label>
                <div class="usr-pass-wrap">
                    <input
                        id="edit-password"
                        name="password"
                        type="password"
                        class="usr-input"
                        minlength="6"
                        autocomplete="new-password"
                        placeholder="Dejar vacía para mantener la actual"
                    >
                    <button type="button" class="usr-pass-toggle" data-toggle-pass="edit-password" aria-pressed="false" aria-label="Mostrar contraseña">
                        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
                </div>
                <span class="usr-hint">Mínimo 6 caracteres si deseas cambiarla.</span>
            </div>

            <div class="usr-switches">
                <label class="usr-check" for="edit-is-admin">
                    <input type="hidden" name="is_admin" value="0">
                    <input id="edit-is-admin" name="is_admin" type="checkbox" value="1" @checked(old('_modal') === 'edit' && old('is_admin'))>
                    <span>Administrador del portal</span>
                </label>

                <label class="usr-check" for="edit-estado">
                    <input type="hidden" name="estado" value="0">
                    <input id="edit-estado" name="estado" type="checkbox" value="1" @checked(old('_modal') === 'edit' ? old('estado') : true)>
                    <span>Usuario activo</span>
                </label>
            </div>

            <div class="usr-dialog__foot">
                <button type="button" class="usr-btn usr-btn--cancel" data-dialog-close="usr-edit-dialog">Cancelar</button>
                <button type="submit" class="usr-btn usr-btn--save">Guardar cambios</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Crear nuevo usuario --}}
<dialog id="usr-create-dialog" class="usr-dialog" closedby="any" aria-labelledby="usr-create-title">
    <div class="usr-dialog__head">
        <h1 id="usr-create-title" class="usr-dialog__title">Crear nuevo usuario</h1>
        <button type="button" class="usr-dialog__close" data-dialog-close="usr-create-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="usr-dialog__body">
        @if($errors->any() && old('_modal') === 'create')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form id="usr-create-form" method="POST" action="{{ route('usuarios.store') }}">
            @csrf
            <input type="hidden" name="_modal" value="create">

            <div class="usr-field">
                <label class="usr-label" for="create-name">Nombre completo</label>
                <input
                    id="create-name"
                    name="name"
                    type="text"
                    class="usr-input"
                    value="{{ old('_modal') === 'create' ? old('name') : '' }}"
                    required
                    autocomplete="name"
                    autofocus
                >
            </div>

            <div class="usr-field">
                <label class="usr-label" for="create-email">Correo institucional</label>
                <input
                    id="create-email"
                    name="email"
                    type="email"
                    class="usr-input"
                    value="{{ old('_modal') === 'create' ? old('email') : '' }}"
                    required
                    autocomplete="email"
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                >
            </div>

            <div class="usr-field">
                <label class="usr-label" for="create-rol">Rol / Área</label>
                <select id="create-rol" name="rol_id" class="usr-select" required>
                    <option value="">Selecciona un rol</option>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->id }}" @selected(old('_modal') === 'create' && (string) old('rol_id') === (string) $rol->id)>
                            {{ $rol->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="usr-field">
                <label class="usr-label" for="create-password">Contraseña inicial</label>
                <div class="usr-pass-wrap">
                    <input
                        id="create-password"
                        name="password"
                        type="password"
                        class="usr-input"
                        minlength="6"
                        required
                        autocomplete="new-password"
                    >
                    <button type="button" class="usr-pass-toggle" data-toggle-pass="create-password" aria-pressed="false" aria-label="Mostrar contraseña">
                        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
                </div>
                <span class="usr-hint">Mínimo 6 caracteres.</span>
            </div>

            <div class="usr-switches">
                <label class="usr-check" for="create-is-admin">
                    <input type="hidden" name="is_admin" value="0">
                    <input id="create-is-admin" name="is_admin" type="checkbox" value="1" @checked(old('_modal') === 'create' && old('is_admin'))>
                    <span>Administrador del portal</span>
                </label>
            </div>

            <div class="usr-dialog__foot">
                <button type="button" class="usr-btn usr-btn--cancel" data-dialog-close="usr-create-dialog">Cancelar</button>
                <button type="submit" class="usr-btn usr-btn--save">Crear usuario</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Permisos individuales por usuario --}}
<dialog id="usr-permisos-dialog" class="usr-dialog usr-dialog--wide" closedby="any" aria-labelledby="usr-permisos-title">
    <div class="usr-dialog__head">
        <h1 id="usr-permisos-title" class="usr-dialog__title">Permisos de usuario</h1>
        <button type="button" class="usr-dialog__close" data-dialog-close="usr-permisos-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="usr-dialog__body">
        <form id="usr-permisos-form" method="POST" action="">
            @csrf
            @method('PUT')

            <div class="usr-perm-banner">
                <div>
                    <div>Rol asignado: <strong id="usr-perm-rol-name">—</strong></div>
                    <div id="usr-perm-admin-note" class="text-warning-emphasis fw-semibold mt-1" hidden>
                        Este usuario es Administrador del portal (acceso completo habilitado).
                    </div>
                </div>
                <button type="button" id="usr-perm-reset-btn" class="usr-perm-reset-btn">Restablecer todos al rol</button>
            </div>

            <div class="usr-perm-grid">
                @foreach($permisosAgrupados as $modulo => $items)
                    <div class="usr-perm-group">
                        <h2 class="usr-perm-group__title">{{ $modulo }}</h2>
                        @foreach($items as $permiso)
                            <div class="usr-perm-row">
                                <div class="usr-perm-info">
                                    <span class="usr-perm-name">{{ $permiso->nombre }}</span>
                                    <span class="usr-perm-rol-tag" data-rol-status="{{ $permiso->id }}">Rol: —</span>
                                </div>
                                <select
                                    name="permisos[{{ $permiso->id }}]"
                                    class="usr-perm-select"
                                    aria-label="Permiso {{ $permiso->nombre }}"
                                    data-user-perm="{{ $permiso->id }}"
                                >
                                    <option value="inherit">Heredar rol</option>
                                    <option value="allow">Conceder</option>
                                    <option value="deny">Denegar</option>
                                </select>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div class="usr-dialog__foot mt-3">
                <button type="button" class="usr-btn usr-btn--cancel" data-dialog-close="usr-permisos-dialog">Cancelar</button>
                <button type="submit" class="usr-btn usr-btn--save">Guardar permisos</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Vincular procesos al usuario --}}
<dialog id="usr-procesos-dialog" class="usr-dialog usr-dialog--wide" closedby="any" aria-labelledby="usr-procesos-title">
    <div class="usr-dialog__head">
        <h1 id="usr-procesos-title" class="usr-dialog__title">Procesos del usuario</h1>
        <button type="button" class="usr-dialog__close" data-dialog-close="usr-procesos-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="usr-dialog__body">
        @if($errors->any() && old('_modal') === 'procesos')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        @php($oldProcesoIds = array_map('strval', (array) old('procesos', [])))
        <form
            id="usr-procesos-form"
            method="POST"
            action="{{ old('_modal') === 'procesos' && old('_user_id') ? route('usuarios.procesos.update', old('_user_id')) : '' }}"
        >
            @csrf
            @method('PUT')
            <input type="hidden" name="_modal" value="procesos">
            <input type="hidden" id="usr-procesos-user-id" name="_user_id" value="{{ old('_user_id') }}">

            <p class="usr-hint mb-3">Selecciona uno o varios procesos para este usuario.</p>
            <div class="usr-process-grid">
                @foreach($procesos as $proceso)
                    <label class="usr-process-option">
                        <input
                            type="checkbox"
                            name="procesos[]"
                            value="{{ $proceso->id }}"
                            data-user-process
                            @checked(in_array((string) $proceso->id, $oldProcesoIds, true))
                        >
                        <span>{{ $proceso->nombre }}</span>
                    </label>
                @endforeach
            </div>

            <div class="usr-dialog__foot mt-3">
                <button type="button" class="usr-btn usr-btn--cancel" data-dialog-close="usr-procesos-dialog">Cancelar</button>
                <button type="submit" class="usr-btn usr-btn--save">Guardar procesos</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal de confirmación estilo SweetAlert para desactivar/activar --}}
<dialog id="usr-confirm-dialog" class="usr-dialog usr-dialog--confirm" closedby="any" aria-labelledby="usr-confirm-title">
    <div class="usr-swal-box">
        <div id="usr-swal-icon" class="usr-swal-icon usr-swal-icon--warn" aria-hidden="true">
            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10" />
                <line x1="12" y1="8" x2="12" y2="12" />
                <line x1="12" y1="16" x2="12.01" y2="16" />
            </svg>
        </div>
        <h1 id="usr-confirm-title" class="usr-swal-title">¿Desactivar usuario?</h1>
        <p id="usr-confirm-msg" class="usr-swal-msg"></p>
        <div class="usr-swal-actions">
            <button type="button" id="usr-confirm-cancel" class="usr-btn usr-btn--cancel" data-dialog-close="usr-confirm-dialog" autofocus>
                Cancelar
            </button>
            <button type="button" id="usr-confirm-accept" class="usr-btn usr-btn--danger">
                Confirmar
            </button>
        </div>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tableBody = document.getElementById('usr-table-body');
        const pagination = document.getElementById('usr-pagination');
        const countLabel = document.getElementById('usr-count-label');
        const searchInput = document.getElementById('usr-search-input');
        const roleFilter = document.getElementById('usr-role-filter');
        const statusFilter = document.getElementById('usr-status-filter');

        const editDialog = document.getElementById('usr-edit-dialog');
        const editForm = document.getElementById('usr-edit-form');
        const editId = document.getElementById('edit-user-id');
        const editName = document.getElementById('edit-name');
        const editEmail = document.getElementById('edit-email');
        const editRol = document.getElementById('edit-rol');
        const editPassword = document.getElementById('edit-password');
        const editIsAdmin = document.getElementById('edit-is-admin');
        const editEstado = document.getElementById('edit-estado');

        const createDialog = document.getElementById('usr-create-dialog');
        const openCreateBtn = document.getElementById('usr-open-create-btn');

        const confirmDialog = document.getElementById('usr-confirm-dialog');
        const confirmIcon = document.getElementById('usr-swal-icon');
        const confirmTitle = document.getElementById('usr-confirm-title');
        const confirmMsg = document.getElementById('usr-confirm-msg');
        const confirmAccept = document.getElementById('usr-confirm-accept');
        const toggleForm = document.getElementById('usr-toggle-form');

        const permDialog = document.getElementById('usr-permisos-dialog');
        const permTitle = document.getElementById('usr-permisos-title');
        const permForm = document.getElementById('usr-permisos-form');
        const permRolName = document.getElementById('usr-perm-rol-name');
        const permAdminNote = document.getElementById('usr-perm-admin-note');
        const permResetBtn = document.getElementById('usr-perm-reset-btn');
        const permSelects = Array.from(document.querySelectorAll('[data-user-perm]'));
        const permRolTags = Array.from(document.querySelectorAll('[data-rol-status]'));

        const procesosDialog = document.getElementById('usr-procesos-dialog');
        const procesosTitle = document.getElementById('usr-procesos-title');
        const procesosForm = document.getElementById('usr-procesos-form');
        const procesosUserId = document.getElementById('usr-procesos-user-id');
        const procesoCheckboxes = Array.from(document.querySelectorAll('[data-user-process]'));

        let pendingToggleUrl = '';
        let searchTimer = null;

        // Respaldo de light-dismiss para navegadores sin dialog[closedby]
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

        // Limpiar returnValue al cerrar
        document.querySelectorAll('dialog.usr-dialog').forEach((dialog) => {
            dialog.addEventListener('close', () => {
                dialog.returnValue = '';
            });
        });

        // Botones de apertura/cierre de diálogos
        if (openCreateBtn && createDialog && !('commandForElement' in HTMLButtonElement.prototype)) {
            openCreateBtn.addEventListener('click', () => createDialog.showModal());
        }

        document.querySelectorAll('[data-dialog-close]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = document.getElementById(btn.getAttribute('data-dialog-close'));
                if (target) target.close('cancel');
            });
        });

        // Mostrar/ocultar contraseña en modales
        document.querySelectorAll('[data-toggle-pass]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.getAttribute('data-toggle-pass'));
                if (!input) return;
                const showing = input.type === 'text';
                input.type = showing ? 'password' : 'text';
                btn.setAttribute('aria-pressed', String(!showing));
                btn.setAttribute('aria-label', showing ? 'Mostrar contraseña' : 'Ocultar contraseña');
            });
        });

        // Delegación en la tabla (funciona tras búsqueda AJAX o paginación)
        if (tableBody) {
            tableBody.addEventListener('click', (event) => {
                const btn = event.target instanceof Element ? event.target.closest('button[data-action]') : null;
                if (!btn || btn.disabled) return;

                let user = null;
                try {
                    user = JSON.parse(btn.getAttribute('data-user') || 'null');
                } catch {}
                if (!user) return;

                const action = btn.getAttribute('data-action');

                if (action === 'edit' && editDialog) {
                    editForm.action = user.update_url;
                    editId.value = user.id;
                    editName.value = user.name || '';
                    editEmail.value = user.email || '';
                    editRol.value = user.rol_id ? String(user.rol_id) : '';
                    editPassword.value = '';
                    editIsAdmin.checked = Boolean(user.is_admin);
                    editEstado.checked = Boolean(user.estado);
                    editEstado.disabled = Boolean(user.is_self);
                    if (editEstado.previousElementSibling) {
                        editEstado.previousElementSibling.disabled = Boolean(user.is_self);
                    }
                    editDialog.showModal();
                    editName.focus();
                } else if (action === 'procesos' && procesosDialog) {
                    procesosTitle.textContent = `Procesos · ${user.name}`;
                    procesosForm.action = user.procesos_url;
                    procesosUserId.value = user.id;
                    const selectedProcesses = new Set((user.procesos || []).map((id) => String(id)));
                    procesoCheckboxes.forEach((checkbox) => {
                        checkbox.checked = selectedProcesses.has(checkbox.value);
                    });
                    procesosDialog.showModal();
                } else if (action === 'permisos' && permDialog) {
                    permTitle.textContent = `Permisos · ${user.name}`;
                    permForm.action = user.permisos_url;
                    permRolName.textContent = user.rol_nombre || 'Sin rol';
                    permAdminNote.hidden = !Boolean(user.is_admin);

                    const rolSet = new Set((user.rol_permisos || []).map((id) => String(id)));
                    const directMap = user.direct_permisos || {};

                    permRolTags.forEach((tag) => {
                        const pid = String(tag.getAttribute('data-rol-status'));
                        const inRol = rolSet.has(pid);
                        tag.textContent = inRol ? 'Rol: Permitido' : 'Rol: Sin acceso';
                        tag.style.color = inRol ? '#15803d' : '#64748b';
                    });

                    permSelects.forEach((sel) => {
                        const pid = String(sel.getAttribute('data-user-perm'));
                        sel.value = directMap[pid] || 'inherit';
                    });

                    permDialog.showModal();
                } else if (action === 'toggle-estado' && confirmDialog) {
                    pendingToggleUrl = user.toggle_url;
                    const desactivar = Boolean(user.estado);
                    confirmTitle.textContent = desactivar ? '¿Desactivar usuario?' : '¿Activar usuario?';
                    confirmMsg.textContent = desactivar
                        ? `El usuario "${user.name}" (${user.email}) no podrá iniciar sesión mientras permanezca inactivo.`
                        : `Se reactivará el acceso para "${user.name}" (${user.email}) en el portal administrativo.`;

                    confirmIcon.className = 'usr-swal-icon ' + (desactivar ? 'usr-swal-icon--warn' : 'usr-swal-icon--ok');
                    confirmAccept.className = 'usr-btn ' + (desactivar ? 'usr-btn--danger' : 'usr-btn--save');
                    confirmAccept.textContent = desactivar ? 'Sí, desactivar' : 'Sí, activar';
                    confirmDialog.showModal();
                }
            });
        }

        if (permResetBtn) {
            permResetBtn.addEventListener('click', () => {
                permSelects.forEach((sel) => { sel.value = 'inherit'; });
            });
        }

        if (confirmAccept && toggleForm) {
            confirmAccept.addEventListener('click', () => {
                if (!pendingToggleUrl) return;
                toggleForm.action = pendingToggleUrl;
                confirmAccept.disabled = true;
                toggleForm.submit();
            });
        }

        // Búsqueda y filtros dinámicos sin perder acciones
        const fetchUsers = (targetUrl) => {
            const url = targetUrl || (() => {
                const u = new URL(@json(route('usuarios.index')));
                if (searchInput.value.trim()) u.searchParams.set('search', searchInput.value.trim());
                if (roleFilter.value) u.searchParams.set('rol_id', roleFilter.value);
                if (statusFilter.value !== '') u.searchParams.set('estado', statusFilter.value);
                return u.toString();
            })();

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then((res) => res.text())
                .then((html) => {
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nextBody = doc.getElementById('usr-table-body');
                    const nextPag = doc.getElementById('usr-pagination');
                    const nextCount = doc.getElementById('usr-count-label');
                    if (nextBody && tableBody) tableBody.innerHTML = nextBody.innerHTML;
                    if (nextPag && pagination) pagination.innerHTML = nextPag.innerHTML;
                    if (nextCount && countLabel) countLabel.textContent = nextCount.textContent;
                });
        };

        if (searchInput) {
            searchInput.addEventListener('input', () => {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(() => fetchUsers(), 220);
            });
        }

        roleFilter?.addEventListener('change', () => fetchUsers());
        statusFilter?.addEventListener('change', () => fetchUsers());

        pagination?.addEventListener('click', (event) => {
            const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
            if (!link) return;
            event.preventDefault();
            fetchUsers(link.href);
        });

        // Reabrir modal si hubo errores de validación en backend
        const failedModal = @json(old('_modal'));
        if (failedModal === 'create' && createDialog) {
            createDialog.showModal();
        } else if (failedModal === 'edit' && editDialog) {
            editDialog.showModal();
        } else if (failedModal === 'procesos' && procesosDialog) {
            procesosDialog.showModal();
        }
    });
</script>
@endsection
