@extends('layouts.admin')

@section('meta_description', 'Administración de roles y permisos granulares del portal corporativo.')

@section('titulo', 'Administrar Roles y Permisos')

@section('ContainerGlobal')
<style>
    .rol-page {
        max-inline-size: 1320px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .rol-head {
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

    .rol-head__title {
        margin: 0;
        font-size: clamp(1.25rem, 1.05rem + 0.75vw, 1.65rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: #ffffff;
    }

    .rol-head__sub {
        margin: 0.22rem 0 0;
        font-size: 0.875rem;
        color: rgba(226, 246, 230, 0.86);
    }

    .rol-btn-create {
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

    .rol-btn-create:hover {
        background: rgba(255, 255, 255, 0.26);
        transform: translateY(-1px);
    }

    .rol-panel {
        border-radius: 1.25rem;
        background: rgba(255, 255, 255, 0.96);
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 14px 32px -20px rgba(8, 36, 14, 0.24);
        overflow: clip;
    }

    .rol-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.15rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.08);
        background: rgba(244, 249, 245, 0.65);
    }

    .rol-search-box {
        position: relative;
        flex: 1 1 260px;
        display: flex;
        align-items: center;
    }

    .rol-search-box svg {
        position: absolute;
        inset-inline-start: 0.85rem;
        color: #55705a;
        pointer-events: none;
    }

    .rol-search-input {
        inline-size: 100%;
        min-block-size: 42px;
        padding: 0.48rem 0.9rem 0.48rem 2.45rem;
        border-radius: 0.78rem;
        border: 1px solid rgba(16, 62, 24, 0.18);
        background: #ffffff;
        color: #112615;
        font-size: max(0.9rem, 1em);
    }

    .rol-search-input:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .rol-count-pill {
        margin-inline-start: auto;
        font-size: 0.8rem;
        font-weight: 600;
        color: #4f6754;
        white-space: nowrap;
    }

    /* Tabla responsiva moderna */
    .rol-table-wrap {
        overflow: auto;
        max-inline-size: 100%;
        container: roltable / inline-size;
    }

    .rol-table {
        inline-size: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .rol-table thead th {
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

    .rol-table tbody tr {
        transition: background-color 140ms ease;
    }

    .rol-table tbody tr:hover {
        background: rgba(236, 248, 239, 0.55);
    }

    .rol-table tbody td {
        padding: 0.85rem 1rem;
        border-block-end: 1px solid rgba(16, 62, 24, 0.07);
        vertical-align: middle;
        color: #18301d;
        font-size: 0.875rem;
    }

    .rol-table tbody tr:last-child td {
        border-block-end: 0;
    }

    .rol-identity {
        display: flex;
        align-items: center;
        gap: 0.72rem;
    }

    .rol-badge-icon {
        inline-size: 36px;
        block-size: 36px;
        border-radius: 0.72rem;
        background: #e8f5eb;
        border: 1px solid rgba(17, 122, 44, 0.16);
        color: #136d28;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .rol-name {
        font-weight: 700;
        color: #102414;
        line-height: 1.25;
    }

    .rol-desc {
        font-size: 0.77rem;
        color: #5a705e;
        margin-top: 0.14rem;
    }

    .rol-users-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        padding: 0.28rem 0.72rem;
        border-radius: 999px;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid rgba(100, 116, 139, 0.16);
        font-size: 0.79rem;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        line-height: 1.25;
    }

    .rol-users-pill--empty {
        color: #64748b;
        background: #f8fafc;
    }

    button.rol-trigger-pill {
        appearance: none;
        font-family: inherit;
        cursor: pointer;
        transition: background-color 140ms ease, border-color 140ms ease, box-shadow 140ms ease, transform 140ms ease;
    }

    button.rol-users-pill--trigger {
        background: #eef6f0;
        color: #164e24;
        border-color: rgba(21, 128, 61, 0.22);
    }

    button.rol-users-pill--trigger:hover,
    button.rol-users-pill--trigger[aria-expanded="true"] {
        background: #dff0e4;
        border-color: rgba(21, 128, 61, 0.42);
        box-shadow: 0 4px 10px -6px rgba(15, 58, 24, 0.45);
        transform: translateY(-1px);
    }

    .rol-perms-summary {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.35rem;
    }

    .rol-perms-count {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.28rem 0.72rem;
        border-radius: 999px;
        background: #dcfce7;
        color: #15803d;
        border: 1px solid rgba(22, 163, 74, 0.24);
        font-size: 0.79rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        line-height: 1.25;
    }

    .rol-perms-count--empty {
        background: #f1f5f9;
        color: #64748b;
        border-color: rgba(100, 116, 139, 0.18);
        font-weight: 600;
    }

    button.rol-perms-count--trigger:hover,
    button.rol-perms-count--trigger[aria-expanded="true"] {
        background: #bbf7d0;
        border-color: rgba(21, 128, 61, 0.46);
        box-shadow: 0 4px 10px -6px rgba(21, 128, 61, 0.45);
        transform: translateY(-1px);
    }

    button.rol-trigger-pill:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .rol-trigger-hint-dot {
        inline-size: 6px;
        block-size: 6px;
        border-radius: 50%;
        background: currentColor;
        opacity: 0.55;
    }

    [interestfor] {
        --interest-delay-start: 0.08s;
        interest-delay-start: var(--interest-delay-start);
        --interest-delay-end: 0.14s;
        interest-delay-end: var(--interest-delay-end);
    }

    .rol-table:has([interestfor]:is(:interest-source, .interest-source)) [interestfor] {
        --interest-delay-start: 0s;
    }

    @supports not selector(:popover-open) {
        [popover]:not(.\:popover-open) {
            display: none;
        }
    }

    .rol-hovercard {
        inline-size: min(310px, calc(100vw - 1.5rem));
        max-block-size: 320px;
        padding: 0;
        border-radius: 0.95rem;
        border: 1px solid rgba(16, 62, 24, 0.16);
        background: #ffffff;
        color: #132817;
        box-shadow: 0 20px 44px -14px rgba(7, 30, 12, 0.30), 0 4px 12px -4px rgba(7, 30, 12, 0.12);
        overflow: hidden;
        text-align: left;
        opacity: 0;
        transform: translateY(-4px) scale(0.98);
        transform-origin: top center;
    }

    .rol-hovercard--wide {
        inline-size: min(360px, calc(100vw - 1.5rem));
    }

    .rol-hovercard:is(:popover-open, .\:popover-open) {
        display: block;
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    @starting-style {
        .rol-hovercard:is(:popover-open, .\:popover-open) {
            opacity: 0;
            transform: translateY(-4px) scale(0.98);
        }
    }

    @media (prefers-reduced-motion: no-preference) {
        .rol-hovercard {
            transition: opacity 140ms ease, transform 140ms ease, display 140ms ease, overlay 140ms ease;
            transition-behavior: allow-discrete;
        }
    }

    @supports (position-area: block-end) {
        .rol-hovercard {
            inset: auto;
            margin-block: 6px;
            margin-inline: 0;
            position-area: block-end span-inline-end;
            position-try-fallbacks: flip-block, flip-inline, flip-block flip-inline;
        }
    }

    @supports not (position-area: block-end) {
        .rol-hovercard.is-js-positioned {
            position: fixed;
            inset: auto;
            margin: 0;
        }
    }

    .rol-hovercard__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        padding: 0.62rem 0.85rem;
        background: linear-gradient(135deg, #f3faf5 0%, #eaf5ed 100%);
        border-block-end: 1px solid rgba(16, 62, 24, 0.09);
    }

    .rol-hovercard__title {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #0f3a18;
    }

    .rol-hovercard__badge {
        font-size: 0.71rem;
        font-weight: 700;
        padding: 0.12rem 0.5rem;
        border-radius: 999px;
        background: #ffffff;
        color: #147a2d;
        border: 1px solid rgba(20, 122, 45, 0.2);
        font-variant-numeric: tabular-nums;
        flex-shrink: 0;
    }

    .rol-hovercard__body {
        padding: 0.55rem 0.85rem 0.72rem;
        max-block-size: 252px;
        overflow-y: auto;
        scrollbar-width: thin;
        scrollbar-color: rgba(20, 122, 45, 0.24) transparent;
    }

    .rol-hc-users {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 0.38rem;
    }

    .rol-hc-user {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.28rem 0.42rem;
        border-radius: 0.55rem;
        background: #f8fbf9;
        border: 1px solid rgba(16, 62, 24, 0.06);
        font-size: 0.81rem;
        color: #132817;
    }

    .rol-hc-user__left {
        display: flex;
        align-items: center;
        gap: 0.48rem;
        min-inline-size: 0;
    }

    .rol-hc-user__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #16a34a;
        flex-shrink: 0;
    }

    .rol-hc-user__dot--inactive {
        background: #94a3b8;
    }

    .rol-hc-user__name {
        font-weight: 500;
        line-height: 1.25;
        overflow-wrap: anywhere;
    }

    .rol-hc-user__state {
        font-size: 0.68rem;
        font-weight: 600;
        padding: 0.08rem 0.42rem;
        border-radius: 999px;
        background: #f1f5f9;
        color: #64748b;
        flex-shrink: 0;
    }

    .rol-hc-groups {
        display: flex;
        flex-direction: column;
        gap: 0.58rem;
    }

    .rol-hc-group__title {
        font-size: 0.69rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #4f6b55;
        margin-block-end: 0.24rem;
    }

    .rol-hc-perms {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 0.22rem;
    }

    .rol-hc-perm {
        display: flex;
        align-items: flex-start;
        gap: 0.42rem;
        font-size: 0.8rem;
        line-height: 1.3;
        color: #132817;
    }

    .rol-hc-perm svg {
        color: #16a34a;
        flex-shrink: 0;
        margin-top: 0.14rem;
    }

    .rol-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 0.45rem;
    }

    .rol-perm-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        min-block-size: 38px;
        padding: 0.38rem 0.85rem;
        border-radius: 0.72rem;
        border: 1px solid rgba(17, 122, 44, 0.24);
        background: #eaf5ed;
        color: #0e6624;
        font-size: 0.81rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 140ms ease, color 140ms ease, transform 140ms ease;
    }

    .rol-perm-btn:hover {
        background: #147a2d;
        border-color: #147a2d;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .rol-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 38px;
        block-size: 38px;
        border-radius: 0.72rem;
        border: 1px solid transparent;
        cursor: pointer;
        transition: background-color 140ms ease, color 140ms ease, transform 140ms ease;
    }

    .rol-icon-btn:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .rol-icon-btn--edit {
        background: #fef9c3;
        border-color: rgba(202, 138, 4, 0.25);
        color: #854d0e;
    }

    .rol-icon-btn--edit:hover {
        background: #ca8a04;
        color: #ffffff;
    }

    .rol-icon-btn--del {
        background: #fef2f2;
        border-color: rgba(220, 38, 38, 0.18);
        color: #b91c1c;
    }

    .rol-icon-btn--del:hover:not(:disabled) {
        background: #dc2626;
        color: #ffffff;
    }

    .rol-icon-btn:disabled {
        opacity: 0.42;
        cursor: not-allowed;
    }

    .rol-perm-btn:focus-visible,
    .rol-icon-btn:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    @container roltable (width < 720px) {
        .rol-table,
        .rol-table thead,
        .rol-table tbody,
        .rol-table tr,
        .rol-table th,
        .rol-table td {
            display: block;
        }

        .rol-table thead {
            display: none;
        }

        .rol-table tbody {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 0.85rem;
        }

        .rol-table tbody tr {
            border: 1px solid rgba(16, 62, 24, 0.12);
            border-radius: 1rem;
            background: #ffffff;
            padding: 0.35rem 0;
        }

        .rol-table tbody td {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.52rem 0.9rem;
            border-block-end: 1px solid rgba(16, 62, 24, 0.06);
        }

        .rol-table tbody td[data-label]::before {
            content: attr(data-label);
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #56705b;
            flex-shrink: 0;
        }

        .rol-table tbody td.rol-col-identity::before {
            display: none;
        }
    }

    /* Modales nativos <dialog> */
    dialog.rol-dialog {
        margin: auto;
        padding: 0;
        inline-size: min(490px, calc(100vw - 1.5rem));
        max-block-size: calc(100dvh - 2rem);
        border: 1px solid rgba(16, 62, 24, 0.16);
        border-radius: 1.35rem;
        background: #ffffff;
        color: #132817;
        box-shadow: 0 28px 64px -20px rgba(5, 22, 9, 0.45);
        overflow: hidden;
    }

    dialog.rol-dialog--wide {
        inline-size: min(820px, calc(100vw - 1.5rem));
    }

    dialog.rol-dialog--confirm {
        inline-size: min(420px, calc(100vw - 1.5rem));
    }

    dialog.rol-dialog:modal {
        overscroll-behavior: contain;
    }

    dialog.rol-dialog::backdrop {
        background: rgba(8, 24, 11, 0.56);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        overflow: hidden;
        overscroll-behavior: contain;
    }

    .rol-dialog__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.05rem 1.35rem;
        background: linear-gradient(135deg, #0f3a18, #185c27);
        color: #ffffff;
    }

    .rol-dialog__title {
        margin: 0;
        font-size: 1.06rem;
        font-weight: 700;
        color: #ffffff;
    }

    .rol-dialog__close {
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

    .rol-dialog__close:hover {
        background: rgba(255, 255, 255, 0.22);
    }

    .rol-dialog__body {
        padding: 1.25rem 1.35rem;
        overflow-y: auto;
        max-block-size: calc(100dvh - 10rem);
    }

    .rol-field {
        display: flex;
        flex-direction: column;
        gap: 0.32rem;
        margin-block-end: 1rem;
    }

    .rol-label {
        font-size: 0.84rem;
        font-weight: 600;
        color: #1a3320;
    }

    .rol-input,
    .rol-textarea {
        inline-size: 100%;
        min-block-size: 44px;
        padding: 0.55rem 0.85rem;
        border-radius: 0.72rem;
        border: 1px solid #9bb0a0;
        background: #ffffff;
        color: #102414;
        font-size: max(0.92rem, 1em);
    }

    .rol-input:focus-visible,
    .rol-textarea:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 1px;
        border-color: #15803d;
    }

    .rol-check {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        min-block-size: 44px;
        cursor: pointer;
        font-size: 0.875rem;
        font-weight: 600;
        color: #17301b;
    }

    .rol-checkbox {
        accent-color: #147a2d;
        inline-size: 1.15rem;
        aspect-ratio: 1;
        margin: 0;
        cursor: pointer;
        flex-shrink: 0;
    }

    .rol-checkbox:focus-visible {
        outline: 2px solid #147a2d;
        outline-offset: 2px;
    }

    /* Matriz de permisos dentro del modal */
    .rol-perms-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        padding: 0.75rem 0.95rem;
        margin-block-end: 1rem;
        border-radius: 0.85rem;
        background: #f4f8f5;
        border: 1px solid rgba(16, 62, 24, 0.10);
    }

    .rol-perms-counter {
        font-size: 0.84rem;
        font-weight: 700;
        color: #145323;
    }

    .rol-perms-quick {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
    }

    .rol-chip-btn {
        padding: 0.32rem 0.72rem;
        border-radius: 999px;
        border: 1px solid rgba(16, 62, 24, 0.20);
        background: #ffffff;
        color: #17401f;
        font-size: 0.78rem;
        font-weight: 600;
        cursor: pointer;
    }

    .rol-chip-btn:hover {
        background: #e8f5eb;
    }

    .rol-perm-groups {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
        gap: 0.85rem;
    }

    .rol-perm-group {
        margin: 0;
        padding: 0.85rem 1rem;
        border-radius: 0.95rem;
        border: 1px solid rgba(16, 62, 24, 0.12);
        background: #fbfdfb;
    }

    .rol-perm-legend {
        float: none;
        width: auto;
        padding: 0;
        margin-bottom: 0.55rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        border-bottom: 1px solid rgba(16, 62, 24, 0.08);
        padding-bottom: 0.45rem;
    }

    .rol-group-label {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        font-size: 0.84rem;
        font-weight: 700;
        color: #0e4c1d;
        cursor: pointer;
        margin: 0;
    }

    .rol-perm-list {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
    }

    .rol-perm-item {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        min-block-size: 44px;
        padding: 0.42rem 0.5rem;
        border-radius: 0.65rem;
        cursor: pointer;
        margin: 0;
        transition: background-color 120ms ease;
    }

    .rol-perm-item:hover {
        background: rgba(20, 122, 45, 0.06);
    }

    .rol-perm-item input {
        margin-top: 0.18rem;
    }

    .rol-perm-name {
        display: block;
        font-size: 0.83rem;
        font-weight: 600;
        color: #132817;
        line-height: 1.25;
    }

    .rol-perm-desc {
        display: block;
        font-size: 0.73rem;
        color: #5b7260;
        line-height: 1.3;
        margin-top: 0.1rem;
    }

    .rol-dialog__foot {
        display: flex;
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 0.6rem;
        padding-top: 0.9rem;
        margin-top: 0.5rem;
        border-top: 1px solid rgba(16, 62, 24, 0.08);
    }

    .rol-btn {
        min-block-size: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: 0.78rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        border: 1px solid transparent;
    }

    .rol-btn--cancel {
        background: #f1f5f9;
        border-color: rgba(100, 116, 139, 0.25);
        color: #334155;
    }

    .rol-btn--cancel:hover {
        background: #e2e8f0;
    }

    .rol-btn--save {
        background: #147a2d;
        color: #ffffff;
    }

    .rol-btn--save:hover {
        background: #0f5f22;
    }

    .rol-btn--danger {
        background: #dc2626;
        color: #ffffff;
    }

    .rol-btn--danger:hover {
        background: #b91c1c;
    }

    .rol-swal-box {
        padding: 1.75rem 1.5rem 1.45rem;
        text-align: center;
    }

    .rol-swal-icon {
        inline-size: 64px;
        block-size: 64px;
        margin: 0 auto 1rem;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fef2f2;
        border: 3px solid #fca5a5;
        color: #dc2626;
    }

    .rol-swal-title {
        margin: 0 0 0.45rem;
        font-size: 1.18rem;
        font-weight: 700;
        color: #112615;
    }

    .rol-swal-msg {
        margin: 0 0 1.25rem;
        font-size: 0.9rem;
        color: #4f6454;
    }

    @media (pointer: coarse) {
        .rol-perm-btn,
        .rol-icon-btn {
            min-block-size: 44px;
        }
        .rol-icon-btn {
            inline-size: 44px;
        }
    }
</style>

<div class="rol-page">
    <section class="rol-head" aria-label="Encabezado de roles">
        <div>
            <h1 class="rol-head__title">Roles y Permisos</h1>
            <p class="rol-head__sub">Administra los roles organizacionales y define qué módulos puede ver o gestionar cada uno.</p>
        </div>

        <button
            type="button"
            id="rol-open-create-btn"
            class="rol-btn-create"
            command="show-modal"
            commandfor="rol-create-dialog"
        >
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            <span>Nuevo rol</span>
        </button>
    </section>

    <section class="rol-panel">
        <search>
            <div class="rol-toolbar">
                <div class="rol-search-box">
                    <svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <label for="rol-search-input" class="visually-hidden">Buscar rol</label>
                    <input
                        id="rol-search-input"
                        type="search"
                        class="rol-search-input"
                        placeholder="Filtrar roles por nombre..."
                        autocomplete="off"
                    >
                </div>

                <span id="rol-count-label" class="rol-count-pill" aria-live="polite">
                    {{ $roles->count() }} roles registrados
                </span>
            </div>
        </search>

        <div tabindex="0" role="region" aria-labelledby="rol-table-caption" class="rol-table-wrap">
            <table class="rol-table">
                <caption id="rol-table-caption" class="visually-hidden">Listado de roles del sistema</caption>
                <thead>
                    <tr>
                        <th scope="col">Rol</th>
                        <th scope="col">Usuarios</th>
                        <th scope="col">Permisos asignados</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody id="rol-table-body">
                    @forelse($roles as $r)
                        @php
                            $usersCount = $userCounts[$r->id] ?? 0;
                            $roleUsers = $usersByRole[$r->id] ?? [];
                            $rolePermsOrdered = $r->permisos->sortBy('orden');
                            $rolePermsGrouped = $rolePermsOrdered->groupBy('modulo');
                            $permIds = $rolePermsOrdered->pluck('id')->values()->all();
                            $permCount = count($permIds);

                            $rolPayload = [
                                'id' => $r->id,
                                'nombre' => $r->nombre,
                                'descripcion' => $r->descripcion,
                                'users_count' => $usersCount,
                                'permiso_ids' => $permIds,
                                'update_url' => route('roles.update', $r->id),
                                'permisos_url' => route('roles.permisos.update', $r->id),
                                'delete_url' => route('roles.destroy', $r->id),
                            ];
                        @endphp
                        <tr data-role-name="{{ mb_strtolower($r->nombre) }}">
                            <td class="rol-col-identity">
                                <div class="rol-identity">
                                    <span class="rol-badge-icon" aria-hidden="true">
                                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <div class="rol-name">{{ $r->nombre }}</div>
                                        @if($r->descripcion)
                                            <div class="rol-desc">{{ $r->descripcion }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td data-label="Usuarios">
                                @if($usersCount > 0)
                                    <button
                                        type="button"
                                        class="rol-users-pill rol-users-pill--trigger rol-trigger-pill"
                                        interestfor="rol-users-pop-{{ $r->id }}"
                                        popovertarget="rol-users-pop-{{ $r->id }}"
                                        popovertargetaction="show"
                                        style="anchor-name: --rol-u-{{ $r->id }};"
                                        aria-label="Ver {{ $usersCount }} {{ $usersCount === 1 ? 'usuario asignado' : 'usuarios asignados' }} al rol {{ $r->nombre }}"
                                    >
                                        <svg aria-hidden="true" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        </svg>
                                        <span>{{ $usersCount }} {{ $usersCount === 1 ? 'usuario' : 'usuarios' }}</span>
                                    </button>
                                    <div
                                        id="rol-users-pop-{{ $r->id }}"
                                        popover="hint"
                                        role="tooltip"
                                        class="rol-hovercard"
                                        style="position-anchor: --rol-u-{{ $r->id }};"
                                    >
                                        <div class="rol-hovercard__head">
                                            <span class="rol-hovercard__title">Usuarios asignados</span>
                                            <span class="rol-hovercard__badge">{{ $usersCount }}</span>
                                        </div>
                                        <div class="rol-hovercard__body">
                                            <ul class="rol-hc-users">
                                                @foreach($roleUsers as $userItem)
                                                    <li class="rol-hc-user">
                                                        <span class="rol-hc-user__left">
                                                            <span class="rol-hc-user__dot {{ $userItem['activo'] ? '' : 'rol-hc-user__dot--inactive' }}" aria-hidden="true"></span>
                                                            <span class="rol-hc-user__name">{{ $userItem['name'] }}</span>
                                                        </span>
                                                        @if(!$userItem['activo'])
                                                            <span class="rol-hc-user__state">Inactivo</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @else
                                    <span class="rol-users-pill rol-users-pill--empty">0 usuarios</span>
                                @endif
                            </td>
                            <td data-label="Permisos">
                                <div class="rol-perms-summary">
                                    @if($permCount > 0)
                                        <button
                                            type="button"
                                            class="rol-perms-count rol-perms-count--trigger rol-trigger-pill"
                                            interestfor="rol-perms-pop-{{ $r->id }}"
                                            popovertarget="rol-perms-pop-{{ $r->id }}"
                                            popovertargetaction="show"
                                            style="anchor-name: --rol-p-{{ $r->id }};"
                                            aria-label="Ver {{ $permCount }} permisos activos de {{ $r->nombre }}"
                                        >
                                            <span>{{ $permCount }} de {{ $totalPermisos }}</span>
                                            <span class="rol-trigger-hint-dot" aria-hidden="true"></span>
                                        </button>
                                        <div
                                            id="rol-perms-pop-{{ $r->id }}"
                                            popover="hint"
                                            role="tooltip"
                                            class="rol-hovercard rol-hovercard--wide"
                                            style="position-anchor: --rol-p-{{ $r->id }};"
                                        >
                                            <div class="rol-hovercard__head">
                                                <span class="rol-hovercard__title">Permisos activos</span>
                                                <span class="rol-hovercard__badge">{{ $permCount }} de {{ $totalPermisos }}</span>
                                            </div>
                                            <div class="rol-hovercard__body">
                                                <div class="rol-hc-groups">
                                                    @foreach($rolePermsGrouped as $moduloNombre => $permsDelModulo)
                                                        <div>
                                                            <div class="rol-hc-group__title">{{ $moduloNombre }}</div>
                                                            <ul class="rol-hc-perms">
                                                                @foreach($permsDelModulo as $pAct)
                                                                    <li class="rol-hc-perm">
                                                                        <svg aria-hidden="true" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                                            <polyline points="20 6 9 17 4 12" />
                                                                        </svg>
                                                                        <span>{{ $pAct->nombre }}</span>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <span class="rol-perms-count rol-perms-count--empty">0 de {{ $totalPermisos }}</span>
                                    @endif
                                </div>
                            </td>
                            <td data-label="Acciones" class="text-end">
                                <div class="rol-actions">
                                    <button
                                        type="button"
                                        class="rol-perm-btn"
                                        data-action="permisos"
                                        data-role='@json($rolPayload)'
                                        title="Configurar permisos de {{ $r->nombre }}"
                                    >
                                        <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4" />
                                        </svg>
                                        <span>Permisos</span>
                                    </button>

                                    <button
                                        type="button"
                                        class="rol-icon-btn rol-icon-btn--edit"
                                        data-action="edit"
                                        data-role='@json($rolPayload)'
                                        title="Editar rol"
                                        aria-label="Editar rol {{ $r->nombre }}"
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        class="rol-icon-btn rol-icon-btn--del"
                                        data-action="delete"
                                        data-role='@json($rolPayload)'
                                        title="{{ $usersCount > 0 ? 'Tiene usuarios asignados' : 'Eliminar rol' }}"
                                        aria-label="Eliminar rol {{ $r->nombre }}"
                                        @if($usersCount > 0) disabled @endif
                                    >
                                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6" />
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No hay roles registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>

{{-- Formulario oculto para eliminar rol --}}
<form id="rol-delete-form" method="POST" action="" class="d-none">
    @csrf
    @method('DELETE')
</form>

{{-- Modal: Crear nuevo rol --}}
<dialog id="rol-create-dialog" class="rol-dialog" closedby="any" aria-labelledby="rol-create-title">
    <div class="rol-dialog__head">
        <h1 id="rol-create-title" class="rol-dialog__title">Crear nuevo rol</h1>
        <button type="button" class="rol-dialog__close" data-dialog-close="rol-create-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="rol-dialog__body">
        @if($errors->any() && old('_modal') === 'create')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('roles.store') }}">
            @csrf
            <input type="hidden" name="_modal" value="create">

            <div class="rol-field">
                <label class="rol-label" for="create-rol-nombre">Nombre del rol</label>
                <input
                    id="create-rol-nombre"
                    name="nombre"
                    type="text"
                    class="rol-input"
                    value="{{ old('_modal') === 'create' ? old('nombre') : '' }}"
                    placeholder="Ej: Coordinación Agronómica"
                    required
                    autofocus
                >
            </div>

            <div class="rol-field">
                <label class="rol-label" for="create-rol-desc">Descripción breve (opcional)</label>
                <input
                    id="create-rol-desc"
                    name="descripcion"
                    type="text"
                    class="rol-input"
                    value="{{ old('_modal') === 'create' ? old('descripcion') : '' }}"
                    placeholder="Responsabilidades principales del área"
                >
            </div>

            <label class="rol-check" for="create-aplicar-base">
                <input type="hidden" name="aplicar_base" value="0">
                <input id="create-aplicar-base" name="aplicar_base" type="checkbox" class="rol-checkbox" value="1" checked>
                <span>Incluir permisos básicos de consulta (Documentos, SGC, Reservas, Eventos)</span>
            </label>

            <div class="rol-dialog__foot">
                <button type="button" class="rol-btn rol-btn--cancel" data-dialog-close="rol-create-dialog">Cancelar</button>
                <button type="submit" class="rol-btn rol-btn--save">Guardar rol</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Editar rol --}}
<dialog id="rol-edit-dialog" class="rol-dialog" closedby="any" aria-labelledby="rol-edit-title">
    <div class="rol-dialog__head">
        <h1 id="rol-edit-title" class="rol-dialog__title">Editar rol</h1>
        <button type="button" class="rol-dialog__close" data-dialog-close="rol-edit-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="rol-dialog__body">
        @if($errors->any() && old('_modal') === 'edit')
            <div class="alert alert-danger py-2 px-3 small mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <form id="rol-edit-form" method="POST" action="{{ old('_modal') === 'edit' && old('_role_id') ? route('roles.update', old('_role_id')) : '' }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="_modal" value="edit">
            <input type="hidden" id="edit-role-id" name="_role_id" value="{{ old('_role_id') }}">

            <div class="rol-field">
                <label class="rol-label" for="edit-rol-nombre">Nombre del rol</label>
                <input
                    id="edit-rol-nombre"
                    name="nombre"
                    type="text"
                    class="rol-input"
                    value="{{ old('_modal') === 'edit' ? old('nombre') : '' }}"
                    required
                    autofocus
                >
            </div>

            <div class="rol-field">
                <label class="rol-label" for="edit-rol-desc">Descripción breve (opcional)</label>
                <input
                    id="edit-rol-desc"
                    name="descripcion"
                    type="text"
                    class="rol-input"
                    value="{{ old('_modal') === 'edit' ? old('descripcion') : '' }}"
                >
            </div>

            <div class="rol-dialog__foot">
                <button type="button" class="rol-btn rol-btn--cancel" data-dialog-close="rol-edit-dialog">Cancelar</button>
                <button type="submit" class="rol-btn rol-btn--save">Guardar cambios</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal: Configurar permisos del rol --}}
<dialog id="rol-permisos-dialog" class="rol-dialog rol-dialog--wide" closedby="any" aria-labelledby="rol-permisos-title">
    <div class="rol-dialog__head">
        <h1 id="rol-permisos-title" class="rol-dialog__title">Permisos del rol</h1>
        <button type="button" class="rol-dialog__close" data-dialog-close="rol-permisos-dialog" aria-label="Cerrar ventana">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="rol-dialog__body">
        <form id="rol-permisos-form" method="POST" action="">
            @csrf
            @method('PUT')

            <div class="rol-perms-toolbar">
                <span id="rol-perms-counter" class="rol-perms-counter">0 de {{ $totalPermisos }} seleccionados</span>
                <div class="rol-perms-quick">
                    <button type="button" id="rol-check-all" class="rol-chip-btn">Marcar todos</button>
                    <button type="button" id="rol-check-none" class="rol-chip-btn">Limpiar</button>
                </div>
            </div>

            <div class="rol-perm-groups">
                @foreach($permisosAgrupados as $modulo => $items)
                    <fieldset class="rol-perm-group" data-group>
                        <legend class="rol-perm-legend">
                            <label class="rol-group-label">
                                <input type="checkbox" class="rol-checkbox" data-group-toggle>
                                <span>{{ $modulo }}</span>
                            </label>
                        </legend>

                        <div class="rol-perm-list">
                            @foreach($items as $permiso)
                                <label class="rol-perm-item" for="rol-perm-{{ $permiso->id }}">
                                    <input
                                        id="rol-perm-{{ $permiso->id }}"
                                        type="checkbox"
                                        name="permisos[]"
                                        value="{{ $permiso->id }}"
                                        class="rol-checkbox"
                                        data-perm-checkbox
                                    >
                                    <span>
                                        <span class="rol-perm-name">{{ $permiso->nombre }}</span>
                                        @if($permiso->descripcion)
                                            <span class="rol-perm-desc">{{ $permiso->descripcion }}</span>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </div>

            <div class="rol-dialog__foot">
                <button type="button" class="rol-btn rol-btn--cancel" data-dialog-close="rol-permisos-dialog">Cancelar</button>
                <button type="submit" class="rol-btn rol-btn--save">Guardar permisos</button>
            </div>
        </form>
    </div>
</dialog>

{{-- Modal de confirmación para eliminar rol sin usuarios --}}
<dialog id="rol-delete-dialog" class="rol-dialog rol-dialog--confirm" closedby="any" aria-labelledby="rol-delete-title">
    <div class="rol-swal-box">
        <div class="rol-swal-icon" aria-hidden="true">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6" />
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
            </svg>
        </div>
        <h1 id="rol-delete-title" class="rol-swal-title">¿Eliminar rol?</h1>
        <p id="rol-delete-msg" class="rol-swal-msg"></p>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" class="rol-btn rol-btn--cancel" data-dialog-close="rol-delete-dialog" autofocus>Cancelar</button>
            <button type="button" id="rol-delete-accept" class="rol-btn rol-btn--danger">Sí, eliminar</button>
        </div>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tableBody = document.getElementById('rol-table-body');
        const searchInput = document.getElementById('rol-search-input');
        const countLabel = document.getElementById('rol-count-label');

        const createDialog = document.getElementById('rol-create-dialog');
        const openCreateBtn = document.getElementById('rol-open-create-btn');

        const editDialog = document.getElementById('rol-edit-dialog');
        const editForm = document.getElementById('rol-edit-form');
        const editId = document.getElementById('edit-role-id');
        const editNombre = document.getElementById('edit-rol-nombre');
        const editDesc = document.getElementById('edit-rol-desc');

        const permDialog = document.getElementById('rol-permisos-dialog');
        const permTitle = document.getElementById('rol-permisos-title');
        const permForm = document.getElementById('rol-permisos-form');
        const permCounter = document.getElementById('rol-perms-counter');
        const totalPermCount = {{ $totalPermisos }};
        const allPermCheckboxes = Array.from(document.querySelectorAll('[data-perm-checkbox]'));
        const groups = Array.from(document.querySelectorAll('[data-group]'));

        const delDialog = document.getElementById('rol-delete-dialog');
        const delMsg = document.getElementById('rol-delete-msg');
        const delAccept = document.getElementById('rol-delete-accept');
        const delForm = document.getElementById('rol-delete-form');
        let pendingDeleteUrl = '';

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

        document.querySelectorAll('dialog.rol-dialog').forEach((dialog) => {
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

        // Sincronizar contadores y estados indeterminados de cada grupo
        const syncPermissionStates = () => {
            let selectedCount = 0;
            allPermCheckboxes.forEach((cb) => { if (cb.checked) selectedCount += 1; });
            if (permCounter) {
                permCounter.textContent = `${selectedCount} de ${totalPermCount} seleccionados`;
            }

            groups.forEach((fieldset) => {
                const master = fieldset.querySelector('[data-group-toggle]');
                const children = Array.from(fieldset.querySelectorAll('[data-perm-checkbox]'));
                if (!master || !children.length) return;
                const checkedCount = children.filter((c) => c.checked).length;
                master.checked = checkedCount === children.length;
                master.indeterminate = checkedCount > 0 && checkedCount < children.length;
            });
        };

        groups.forEach((fieldset) => {
            const master = fieldset.querySelector('[data-group-toggle]');
            const children = Array.from(fieldset.querySelectorAll('[data-perm-checkbox]'));
            master?.addEventListener('change', () => {
                children.forEach((c) => { c.checked = master.checked; });
                syncPermissionStates();
            });
            children.forEach((c) => c.addEventListener('change', syncPermissionStates));
        });

        document.getElementById('rol-check-all')?.addEventListener('click', () => {
            allPermCheckboxes.forEach((c) => { c.checked = true; });
            syncPermissionStates();
        });

        document.getElementById('rol-check-none')?.addEventListener('click', () => {
            allPermCheckboxes.forEach((c) => { c.checked = false; });
            syncPermissionStates();
        });

        // Acciones de la tabla
        tableBody?.addEventListener('click', (event) => {
            const btn = event.target instanceof Element ? event.target.closest('button[data-action]') : null;
            if (!btn || btn.disabled) return;

            let role = null;
            try { role = JSON.parse(btn.getAttribute('data-role') || 'null'); } catch {}
            if (!role) return;

            const action = btn.getAttribute('data-action');

            if (action === 'permisos' && permDialog) {
                permTitle.textContent = `Permisos · ${role.nombre}`;
                permForm.action = role.permisos_url;
                const activeIds = new Set((role.permiso_ids || []).map((id) => String(id)));
                allPermCheckboxes.forEach((cb) => {
                    cb.checked = activeIds.has(String(cb.value));
                });
                syncPermissionStates();
                permDialog.showModal();
            } else if (action === 'edit' && editDialog) {
                editForm.action = role.update_url;
                editId.value = role.id;
                editNombre.value = role.nombre || '';
                editDesc.value = role.descripcion || '';
                editDialog.showModal();
                editNombre.focus();
            } else if (action === 'delete' && delDialog) {
                pendingDeleteUrl = role.delete_url;
                delMsg.textContent = `Se eliminará permanentemente el rol "${role.nombre}". Esta acción no se puede deshacer.`;
                delDialog.showModal();
            }
        });

        delAccept?.addEventListener('click', () => {
            if (!pendingDeleteUrl || !delForm) return;
            delForm.action = pendingDeleteUrl;
            delAccept.disabled = true;
            delForm.submit();
        });

        // Filtro instantáneo de roles
        if (searchInput && tableBody) {
            const rows = Array.from(tableBody.querySelectorAll('tr[data-role-name]'));
            searchInput.addEventListener('input', () => {
                const q = searchInput.value.trim().toLowerCase();
                let visible = 0;
                rows.forEach((row) => {
                    const match = !q || (row.getAttribute('data-role-name') || '').includes(q);
                    row.hidden = !match;
                    if (match) visible += 1;
                });
                if (countLabel) {
                    countLabel.textContent = q
                        ? `${visible} de ${rows.length} roles`
                        : `${rows.length} roles registrados`;
                }
            });
        }

        // Tarjetas emergentes hover/foco accesibles para usuarios y permisos activos
        const supportsPopover = Object.hasOwn(HTMLElement.prototype, 'popover');
        const supportsAnchorArea = typeof CSS !== 'undefined' && CSS.supports && CSS.supports('position-area: block-end');
        const hasNativeInterest = 'interestForElement' in HTMLButtonElement.prototype;

        const hintProbe = document.createElement('div');
        if (supportsPopover) {
            hintProbe.popover = 'hint';
        }
        const supportsPopoverHint = hintProbe.popover === 'hint';

        const expandedOwnedTriggers = new WeakSet();
        const triggerByPopId = new Map();

        const wireHintAccessibility = () => {
            document.querySelectorAll('[interestfor]').forEach((trigger) => {
                const targetId = trigger.getAttribute('interestfor');
                if (!targetId) return;
                const target = document.getElementById(targetId);
                if (!target || target.getAttribute('popover') !== 'hint') return;

                triggerByPopId.set(targetId, trigger);
                if (!target.hasAttribute('role')) {
                    target.setAttribute('role', 'tooltip');
                }

                const opensOnClick = trigger.getAttribute('popovertarget') === targetId || trigger.getAttribute('commandfor') === targetId;
                if (opensOnClick && !trigger.hasAttribute('aria-expanded')) {
                    trigger.setAttribute('aria-expanded', supportsPopover && target.matches(':popover-open') ? 'true' : 'false');
                    expandedOwnedTriggers.add(trigger);
                }
            });
        };

        wireHintAccessibility();

        // Sincronizar aria-expanded desde el evento toggle en fase de captura (toggle no burbujea)
        document.addEventListener('toggle', (e) => {
            const pop = e.target;
            if (!(pop instanceof HTMLElement) || !pop.classList.contains('rol-hovercard')) return;
            const isOpen = e.newState === 'open';
            const trigger = triggerByPopId.get(pop.id);
            if (trigger && expandedOwnedTriggers.has(trigger)) {
                trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }
        }, true);

        // Fallback para navegadores donde popover="hint" degrada a manual
        if (supportsPopover && !supportsPopoverHint) {
            document.addEventListener('beforetoggle', (e) => {
                const target = e.target;
                if (!(target instanceof HTMLElement)) return;
                const isToggletip = target.getAttribute('popover') === 'hint'
                    && document.querySelector(`[popovertarget="${CSS.escape(target.id)}"]`);
                if (e.newState === 'open' && isToggletip) {
                    target.popover = 'auto';
                }
            }, true);
        }

        const positionHovercardFallback = (trigger, pop) => {
            if (supportsAnchorArea || !trigger || !pop) return;
            pop.classList.add('is-js-positioned');
            const rect = trigger.getBoundingClientRect();
            const margin = 8;
            const popWidth = Math.min(pop.classList.contains('rol-hovercard--wide') ? 360 : 310, window.innerWidth - margin * 2);
            const estHeight = Math.min(pop.scrollHeight || 260, 320);

            let left = rect.left;
            if (left + popWidth > window.innerWidth - margin) {
                left = Math.max(margin, window.innerWidth - popWidth - margin);
            }
            if (left < margin) left = margin;

            let top = rect.bottom + 6;
            if (top + estHeight > window.innerHeight - margin && rect.top - estHeight - 6 > margin) {
                top = rect.top - estHeight - 6;
            }

            pop.style.left = `${Math.round(left)}px`;
            pop.style.top = `${Math.round(top)}px`;
        };

        if (supportsPopover) {
            let activeHovercard = null;
            let openTimer = null;
            let closeTimer = null;

            const cancelTimers = () => {
                clearTimeout(openTimer);
                clearTimeout(closeTimer);
                openTimer = null;
                closeTimer = null;
            };

            const closeHovercard = (pop) => {
                if (!pop) return;
                try {
                    if (pop.matches(':popover-open')) {
                        pop.hidePopover();
                    }
                } catch {}
                if (activeHovercard === pop) activeHovercard = null;
            };

            const openHovercard = (trigger, pop) => {
                if (!trigger || !pop) return;
                if (activeHovercard && activeHovercard !== pop) {
                    closeHovercard(activeHovercard);
                }
                if (!supportsAnchorArea) {
                    positionHovercardFallback(trigger, pop);
                }
                try {
                    if (!pop.matches(':popover-open')) {
                        pop.showPopover();
                    }
                    activeHovercard = pop;
                } catch {}
            };

            const scheduleClose = (pop) => {
                clearTimeout(closeTimer);
                closeTimer = setTimeout(() => {
                    if (pop.matches(':hover')) return;
                    closeHovercard(pop);
                }, 160);
            };

            document.addEventListener('beforetoggle', (e) => {
                const pop = e.target;
                if (!(pop instanceof HTMLElement) || !pop.classList.contains('rol-hovercard')) return;
                if (e.newState === 'open') {
                    const trigger = triggerByPopId.get(pop.id);
                    if (!supportsAnchorArea && trigger) {
                        requestAnimationFrame(() => positionHovercardFallback(trigger, pop));
                    }
                    activeHovercard = pop;
                } else if (activeHovercard === pop) {
                    activeHovercard = null;
                }
            }, true);

            if (!hasNativeInterest) {
                document.querySelectorAll('.rol-trigger-pill[interestfor]').forEach((trigger) => {
                    const pop = document.getElementById(trigger.getAttribute('interestfor'));
                    if (!pop) return;

                    trigger.addEventListener('pointerenter', (e) => {
                        if (e.pointerType === 'touch') return;
                        clearTimeout(closeTimer);
                        const delay = activeHovercard ? 0 : 85;
                        clearTimeout(openTimer);
                        openTimer = setTimeout(() => openHovercard(trigger, pop), delay);
                    });

                    trigger.addEventListener('pointerleave', (e) => {
                        if (e.pointerType === 'touch') return;
                        clearTimeout(openTimer);
                        scheduleClose(pop);
                    });

                    trigger.addEventListener('focusin', () => {
                        cancelTimers();
                        openHovercard(trigger, pop);
                    });

                    trigger.addEventListener('focusout', (e) => {
                        const next = e.relatedTarget;
                        if (next instanceof Node && (trigger.contains(next) || pop.contains(next))) return;
                        scheduleClose(pop);
                    });

                    pop.addEventListener('pointerenter', () => {
                        clearTimeout(closeTimer);
                    });

                    pop.addEventListener('pointerleave', (e) => {
                        if (e.pointerType === 'touch') return;
                        scheduleClose(pop);
                    });
                });
            }

            // Cerrar hovercards abiertas si se desplaza la tabla o la página (sin cerrar al hacer scroll interno en la tarjeta)
            document.addEventListener('scroll', (e) => {
                if (!activeHovercard) return;
                if (e.target instanceof Node && activeHovercard.contains(e.target)) return;
                cancelTimers();
                closeHovercard(activeHovercard);
            }, { capture: true, passive: true });
        }

        const failedModal = @json(old('_modal'));
        if (failedModal === 'create' && createDialog) createDialog.showModal();
        if (failedModal === 'edit' && editDialog) editDialog.showModal();
    });
</script>
@endsection
