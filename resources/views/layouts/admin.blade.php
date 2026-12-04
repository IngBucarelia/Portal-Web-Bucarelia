<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="@yield('meta_description', 'Portal Administrativo e Intranet Corporativa de Palmas Oleaginosas Bucarelia S.A.S.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('storage/img/logo.png') }}">

    <title>@yield('titulo', 'Portal Administrativo | Bucarelia')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" crossorigin="anonymous">

    <script>
        (function () {
            try {
                if (window.innerWidth > 1024 && localStorage.getItem('buc_adm_sidebar_collapsed') === '1') {
                    document.documentElement.classList.add('adm-sidebar-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    <style>
        :root {
            --adm-sidebar-w: 266px;
            --adm-sidebar-w-collapsed: 78px;
            --adm-topbar-h: 64px;
            --adm-bg: #f3f6f4;
            --adm-surface: #ffffff;
            --adm-border: rgba(16, 62, 24, 0.10);
            --adm-text: #122616;
            --adm-muted: #526756;
            --adm-brand-600: #117a2c;
            --adm-brand-700: #0a581d;
            --adm-sidebar-top: #0c2612;
            --adm-sidebar-bottom: #081a0c;
        }

        html {
            scroll-padding-top: calc(var(--adm-topbar-h) + 1rem);
        }

        body.adm-body {
            margin: 0 !important;
            padding: 0 !important;
            min-block-size: 100dvh !important;
            background: var(--adm-bg) !important;
            background-image: none !important;
            color: var(--adm-text);
            font-family: 'Figtree', 'Poppins', system-ui, -apple-system, sans-serif;
            overflow-x: hidden;
        }

        .adm-shell {
            display: flex;
            min-block-size: 100dvh;
            inline-size: 100%;
            background:
                radial-gradient(960px 360px at 55% -120px, rgba(17, 122, 44, 0.08), transparent 70%),
                var(--adm-bg);
        }

        /* ==================================================================
           LEFT VERTICAL SIDEBAR
           ================================================================== */
        .adm-sidebar {
            position: sticky;
            inset-block-start: 0;
            block-size: 100dvh;
            inline-size: var(--adm-sidebar-w);
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            background: linear-gradient(180deg, var(--adm-sidebar-top) 0%, var(--adm-sidebar-bottom) 100%);
            color: rgba(242, 250, 243, 0.92);
            border-inline-end: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 4px 0 24px -12px rgba(4, 18, 8, 0.45);
            z-index: 950;
            overflow: hidden;
            transition: inline-size 220ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        html.adm-sidebar-collapsed .adm-sidebar {
            inline-size: var(--adm-sidebar-w-collapsed);
        }

        .adm-brand-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            min-block-size: var(--adm-topbar-h);
            padding: 0.75rem 1rem;
            border-block-end: 1px solid rgba(255, 255, 255, 0.09);
            flex-shrink: 0;
        }

        .adm-brand-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            min-inline-size: 0;
            text-decoration: none;
            color: #ffffff;
        }

        .adm-brand-full {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            min-inline-size: 0;
        }

        .adm-brand-logo {
            display: block;
            height: 36px;
            width: auto;
            max-width: 126px;
            object-fit: contain;
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.35));
            flex-shrink: 0;
        }

        .adm-brand-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.16rem 0.5rem;
            border-radius: 999px;
            background: rgba(123, 224, 144, 0.14);
            border: 1px solid rgba(123, 224, 144, 0.28);
            color: #b7f5c4;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .adm-brand-mini {
            display: none;
            align-items: center;
            justify-content: center;
            inline-size: 40px;
            block-size: 40px;
            border-radius: 0.8rem;
            background: linear-gradient(135deg, #1b9438, #0f5f22);
            border: 1px solid rgba(255, 255, 255, 0.24);
            color: #ffffff;
            font-weight: 800;
            font-size: 1rem;
            letter-spacing: 0.02em;
            box-shadow: 0 6px 16px -6px rgba(0, 0, 0, 0.5);
        }

        html.adm-sidebar-collapsed .adm-brand-bar {
            justify-content: center;
            padding-inline: 0.5rem;
        }

        html.adm-sidebar-collapsed .adm-brand-full {
            display: none;
        }

        html.adm-sidebar-collapsed .adm-brand-mini {
            display: inline-flex;
        }

        .adm-drawer-close {
            display: none;
            align-items: center;
            justify-content: center;
            inline-size: 38px;
            block-size: 38px;
            border-radius: 0.7rem;
            border: 1px solid rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            cursor: pointer;
            flex-shrink: 0;
        }

        .adm-drawer-close:hover {
            background: rgba(255, 255, 255, 0.16);
        }

        .adm-nav {
            flex: 1 1 auto;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0.85rem 0.68rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.24rem;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.2) transparent;
        }

        .adm-nav-section {
            margin: 0.75rem 0.65rem 0.25rem;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(190, 224, 196, 0.56);
            white-space: nowrap;
        }

        .adm-nav-link,
        .adm-group-summary {
            display: flex;
            align-items: center;
            gap: 0.72rem;
            inline-size: 100%;
            min-block-size: 40px;
            padding: 0.5rem 0.78rem;
            border-radius: 0.72rem;
            color: rgba(232, 245, 234, 0.86);
            font-size: 0.875rem;
            font-weight: 500;
            line-height: 1.3;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            background: transparent;
            user-select: none;
            transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease;
        }

        .adm-nav-link:hover,
        .adm-group-summary:hover {
            background: rgba(255, 255, 255, 0.09);
            color: #ffffff;
        }

        .adm-nav-link[aria-current="page"],
        .adm-nav-group[data-has-active="1"] > .adm-group-summary {
            background: linear-gradient(90deg, rgba(26, 168, 71, 0.34), rgba(22, 138, 56, 0.14));
            border-color: rgba(123, 224, 144, 0.28);
            color: #ffffff;
            font-weight: 600;
            box-shadow: inset 3px 0 0 #6be384;
        }

        .adm-nav-icon {
            inline-size: 18px;
            block-size: 18px;
            flex-shrink: 0;
            opacity: 0.9;
        }

        .adm-nav-text {
            flex: 1 1 auto;
            min-inline-size: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .adm-nav-ext {
            inline-size: 13px;
            block-size: 13px;
            opacity: 0.65;
            flex-shrink: 0;
        }

        /* Accordion disclosure groups (<details>) */
        .adm-nav-group {
            margin: 0;
        }

        .adm-group-summary {
            list-style: none;
        }

        .adm-group-summary::-webkit-details-marker,
        .adm-group-summary::marker {
            display: none;
            content: '';
        }

        .adm-group-chevron {
            inline-size: 14px;
            block-size: 14px;
            flex-shrink: 0;
            opacity: 0.72;
            transition: transform 200ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .adm-nav-group[open] > .adm-group-summary .adm-group-chevron {
            transform: rotate(180deg);
        }

        .adm-group-list {
            list-style: none;
            margin: 0.2rem 0 0.35rem 1.25rem;
            padding: 0.15rem 0 0.15rem 0.7rem;
            border-inline-start: 1px solid rgba(255, 255, 255, 0.14);
            display: flex;
            flex-direction: column;
            gap: 0.12rem;
        }

        .adm-sub-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            min-block-size: 36px;
            padding: 0.38rem 0.68rem;
            border-radius: 0.56rem;
            color: rgba(224, 240, 227, 0.80);
            font-size: 0.825rem;
            font-weight: 500;
            line-height: 1.3;
            text-decoration: none;
            transition: background-color 140ms ease, color 140ms ease;
        }

        .adm-sub-link:hover {
            background: rgba(255, 255, 255, 0.09);
            color: #ffffff;
        }

        .adm-sub-link[aria-current="page"] {
            background: rgba(107, 227, 132, 0.16);
            color: #a9f5b9;
            font-weight: 600;
        }

        @supports (interpolate-size: allow-keywords) {
            @media (prefers-reduced-motion: no-preference) {
                .adm-nav-group::details-content {
                    block-size: 0;
                    opacity: 0;
                    overflow: clip;
                    transition:
                        block-size 220ms cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 180ms ease,
                        content-visibility 220ms allow-discrete;
                }

                .adm-nav-group[open]::details-content {
                    block-size: auto;
                    opacity: 1;
                }
            }
        }

        html.adm-sidebar-collapsed .adm-nav {
            padding-inline: 0.45rem;
        }

        html.adm-sidebar-collapsed .adm-nav-link,
        html.adm-sidebar-collapsed .adm-group-summary {
            justify-content: center;
            padding-inline: 0.5rem;
        }

        html.adm-sidebar-collapsed .adm-nav-text,
        html.adm-sidebar-collapsed .adm-nav-ext,
        html.adm-sidebar-collapsed .adm-group-chevron,
        html.adm-sidebar-collapsed .adm-nav-section,
        html.adm-sidebar-collapsed .adm-group-list {
            display: none;
        }

        .adm-sidebar-footer {
            flex-shrink: 0;
            padding: 0.68rem;
            border-block-start: 1px solid rgba(255, 255, 255, 0.09);
        }

        .adm-collapse-btn {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 0.68rem;
            inline-size: 100%;
            min-block-size: 40px;
            padding: 0.48rem 0.78rem;
            border-radius: 0.7rem;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.05);
            color: rgba(232, 245, 234, 0.88);
            font-size: 0.84rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 150ms ease, color 150ms ease;
        }

        .adm-collapse-btn:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .adm-collapse-icon {
            inline-size: 17px;
            block-size: 17px;
            flex-shrink: 0;
            transition: transform 200ms ease;
        }

        html.adm-sidebar-collapsed .adm-collapse-btn {
            justify-content: center;
            padding-inline: 0.5rem;
        }

        html.adm-sidebar-collapsed .adm-collapse-label {
            display: none;
        }

        html.adm-sidebar-collapsed .adm-collapse-icon {
            transform: rotate(180deg);
        }

        /* ==================================================================
           RIGHT WORKSPACE + TOPBAR + USER MENU
           ================================================================== */
        .adm-workspace {
            flex: 1 1 auto;
            min-inline-size: 0;
            display: flex;
            flex-direction: column;
            min-block-size: 100dvh;
        }

        .adm-topbar {
            position: sticky;
            inset-block-start: 0;
            z-index: 900;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            min-block-size: var(--adm-topbar-h);
            padding: 0.6rem clamp(0.9rem, 2.2vw, 1.75rem);
            background: rgba(255, 255, 255, 0.92);
            border-block-end: 1px solid var(--adm-border);
            box-shadow: 0 6px 20px -14px rgba(10, 42, 16, 0.18);
        }

        @supports (backdrop-filter: blur(16px)) {
            .adm-topbar {
                background: rgba(255, 255, 255, 0.78);
                backdrop-filter: blur(16px) saturate(160%);
                -webkit-backdrop-filter: blur(16px) saturate(160%);
            }
        }

        .adm-topbar-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-inline-size: 0;
        }

        .adm-mobile-btn {
            display: none;
            align-items: center;
            justify-content: center;
            inline-size: 42px;
            block-size: 42px;
            border-radius: 0.75rem;
            border: 1px solid rgba(16, 62, 24, 0.16);
            background: rgba(255, 255, 255, 0.92);
            color: #133619;
            cursor: pointer;
            flex-shrink: 0;
        }

        .adm-mobile-btn:hover {
            background: #e9f3eb;
        }

        .adm-topbar-crumb {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            min-inline-size: 0;
        }

        .adm-topbar-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.22rem 0.65rem;
            border-radius: 999px;
            background: rgba(17, 122, 44, 0.10);
            border: 1px solid rgba(17, 122, 44, 0.18);
            color: #0e6323;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .adm-topbar-title {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--adm-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .adm-topbar-right {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-shrink: 0;
        }

        .adm-user-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.68rem;
            min-block-size: 44px;
            padding: 0.32rem 0.68rem 0.32rem 0.4rem;
            border-radius: 0.9rem;
            border: 1px solid rgba(16, 62, 24, 0.12);
            background: rgba(255, 255, 255, 0.82);
            color: var(--adm-text);
            cursor: pointer;
            anchor-name: --adm-user-anchor;
            transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
        }

        .adm-user-btn:hover,
        .adm-user-btn[aria-expanded="true"] {
            background: #ffffff;
            border-color: rgba(17, 122, 44, 0.28);
            box-shadow: 0 8px 18px -12px rgba(10, 42, 16, 0.28);
        }

        .adm-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            inline-size: 36px;
            block-size: 36px;
            border-radius: 0.68rem;
            background: linear-gradient(135deg, #1b9438, #0e5a20);
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            flex-shrink: 0;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.28);
        }

        .adm-user-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            line-height: 1.2;
            max-inline-size: 210px;
        }

        .adm-user-name {
            font-size: 0.855rem;
            font-weight: 700;
            color: #102414;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-inline-size: 100%;
        }

        .adm-user-role {
            font-size: 0.725rem;
            font-weight: 500;
            color: var(--adm-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-inline-size: 100%;
        }

        .adm-user-chevron {
            inline-size: 14px;
            block-size: 14px;
            color: var(--adm-muted);
            flex-shrink: 0;
            transition: transform 180ms ease;
        }

        .adm-user-btn[aria-expanded="true"] .adm-user-chevron {
            transform: rotate(180deg);
        }

        .adm-user-menu {
            margin: 0;
            padding: 0.45rem;
            min-inline-size: 228px;
            max-inline-size: calc(100vw - 1.5rem);
            border-radius: 1rem;
            border: 1px solid rgba(16, 62, 24, 0.14);
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 22px 44px -16px rgba(8, 30, 12, 0.28);
            color: var(--adm-text);
            position: fixed;
            inset: auto;
        }

        @supports (backdrop-filter: blur(18px)) {
            .adm-user-menu {
                background: rgba(255, 255, 255, 0.86);
                backdrop-filter: blur(18px) saturate(165%);
                -webkit-backdrop-filter: blur(18px) saturate(165%);
            }
        }

        @supports (position-area: block-end) {
            .adm-user-menu {
                position-anchor: --adm-user-anchor;
                position-area: block-end span-inline-start;
                position-try-fallbacks: flip-block, flip-inline;
                margin-block-start: 0.5rem;
            }
        }

        .adm-menu-header {
            padding: 0.45rem 0.65rem 0.6rem;
            margin-block-end: 0.35rem;
            border-block-end: 1px solid rgba(16, 62, 24, 0.10);
        }

        .adm-menu-email {
            display: block;
            font-size: 0.76rem;
            color: var(--adm-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .adm-menu-item {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            inline-size: 100%;
            min-block-size: 40px;
            padding: 0.46rem 0.7rem;
            border: 0;
            border-radius: 0.68rem;
            background: transparent;
            color: #16301b;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            text-align: start;
            cursor: pointer;
            transition: background-color 140ms ease, color 140ms ease;
        }

        .adm-menu-item:hover {
            background: rgba(17, 122, 44, 0.10);
            color: #0b531c;
        }

        .adm-menu-item--danger {
            color: #b42318;
        }

        .adm-menu-item--danger:hover {
            background: rgba(220, 38, 38, 0.10);
            color: #91180e;
        }

        /* ==================================================================
           MAIN CONTENT & MINIMAL ADMIN FOOTER
           ================================================================== */
        .adm-main {
            flex: 1 1 auto;
            inline-size: 100%;
            padding: clamp(1rem, 2.2vw, 1.75rem);
        }

        /* Normalize legacy top spacing & shared form helpers from migrated views */
        .adm-main > .container[style*="margin-top"],
        .adm-main > div[style*="margin-top"],
        .adm-main > section[style*="margin-top"],
        .adm-main > h1[style*="margin-top"],
        .adm-main > h2[style*="margin-top"],
        .adm-main > .container > h1[style*="margin-top"],
        .adm-main .formulario_pqrs[style*="margin-top"] {
            margin-top: 0 !important;
        }

        .adm-main .conten_img_portadas,
        .adm-main .img_portada {
            max-width: 760px;
            margin: 0 auto 1.25rem;
        }

        .adm-main .img_portada img {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 1rem;
        }

        .adm-main .formulario_pqrs {
            width: 100%;
            max-width: 760px;
            margin: 0 auto !important;
            padding: 1.75rem;
            background: #ffffff;
            border: 1px solid var(--adm-border);
            border-radius: 1.25rem;
            box-shadow: 0 12px 28px -16px rgba(10, 42, 16, 0.16);
        }

        .adm-main .formulario_pqrs #forms {
            margin: 0 auto;
            width: 100%;
        }

        .adm-main .button {
            padding: 0.78rem 1.5rem;
            color: #ffffff;
            background: #147a2d;
            font-size: 0.95rem;
            font-weight: 600;
            text-align: center;
            border-radius: 0.75rem;
            width: 100%;
            border: 0;
            cursor: pointer;
            margin-bottom: 0.5rem;
            transition: background-color 150ms ease;
        }

        .adm-main .button:hover {
            background: #0f5f22;
        }

        .adm-footer {
            flex-shrink: 0;
            padding: 0.9rem 1.25rem;
            border-block-start: 1px solid var(--adm-border);
            background: rgba(255, 255, 255, 0.58);
            text-align: center;
        }

        .adm-footer p {
            margin: 0;
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--adm-muted);
        }

        /* ==================================================================
           RESPONSIVE MOBILE DRAWER (<= 1024px)
           ================================================================== */
        @media (max-width: 1024px) {
            .adm-mobile-btn {
                display: inline-flex;
            }

            .adm-collapse-btn {
                display: none;
            }

            .adm-sidebar-footer {
                display: none;
            }

            .adm-drawer-close {
                display: inline-flex;
            }

            .adm-sidebar {
                position: fixed;
                inset-block: 0;
                inset-inline-start: 0;
                inline-size: min(300px, 86vw) !important;
                block-size: 100dvh;
                margin: 0;
                border: 0;
                z-index: 1200;
            }

            .adm-sidebar[popover]:not(:popover-open) {
                display: none;
            }

            .adm-sidebar[popover="manual"]::backdrop {
                background: rgba(8, 22, 11, 0.56);
                backdrop-filter: blur(5px);
                -webkit-backdrop-filter: blur(5px);
            }

            @media (prefers-reduced-motion: no-preference) {
                .adm-sidebar[popover="manual"] {
                    transform: translateX(-100%);
                    transition:
                        transform 220ms cubic-bezier(0.22, 1, 0.36, 1),
                        display 220ms allow-discrete,
                        overlay 220ms allow-discrete;
                }

                .adm-sidebar[popover="manual"]:popover-open {
                    transform: translateX(0);
                }

                @starting-style {
                    .adm-sidebar[popover="manual"]:popover-open {
                        transform: translateX(-100%);
                    }
                }
            }

            html.adm-sidebar-collapsed .adm-brand-full {
                display: flex;
            }

            html.adm-sidebar-collapsed .adm-brand-mini {
                display: none;
            }

            html.adm-sidebar-collapsed .adm-nav-link,
            html.adm-sidebar-collapsed .adm-group-summary {
                justify-content: flex-start;
                padding-inline: 0.78rem;
            }

            html.adm-sidebar-collapsed .adm-nav-text,
            html.adm-sidebar-collapsed .adm-nav-ext,
            html.adm-sidebar-collapsed .adm-group-chevron,
            html.adm-sidebar-collapsed .adm-nav-section {
                display: block;
            }

            html.adm-sidebar-collapsed .adm-group-list {
                display: flex;
            }
        }

        @media (max-width: 640px) {
            .adm-topbar-title {
                display: none;
            }

            .adm-user-meta {
                max-inline-size: 132px;
            }

            .adm-user-role {
                display: none;
            }
        }

        @media (pointer: coarse) {
            .adm-nav-link,
            .adm-group-summary,
            .adm-sub-link,
            .adm-menu-item,
            .adm-mobile-btn,
            .adm-user-btn {
                min-block-size: 44px;
            }
        }

        @media (prefers-reduced-transparency: reduce) {
            .adm-topbar,
            .adm-user-menu {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }

            .adm-topbar,
            .adm-user-menu {
                background: #ffffff;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .adm-sidebar,
            .adm-nav-link,
            .adm-group-summary,
            .adm-group-chevron,
            .adm-sub-link,
            .adm-user-btn,
            .adm-user-chevron,
            .adm-collapse-icon {
                transition: none;
            }
        }

        @media (forced-colors: active) {
            .adm-sidebar,
            .adm-topbar,
            .adm-user-menu,
            .adm-footer {
                background: Canvas !important;
                color: CanvasText !important;
                border: 2px solid CanvasText !important;
            }

            .adm-nav-link[aria-current="page"],
            .adm-sub-link[aria-current="page"],
            .adm-nav-group[data-has-active="1"] > .adm-group-summary {
                outline: 2px solid Highlight;
            }

            .adm-sidebar :is(a, button, summary):focus-visible,
            .adm-topbar :is(a, button):focus-visible,
            .adm-user-menu :is(a, button):focus-visible {
                outline: 2px solid Highlight;
            }
        }

        .adm-sidebar :is(a, button, summary):focus-visible,
        .adm-topbar :is(a, button):focus-visible,
        .adm-user-menu :is(a, button):focus-visible {
            outline: 2px solid #4ade80;
            outline-offset: 2px;
        }
    </style>
</head>
<body class="adm-body">
@php
    $authUser = auth()->user();
    $userName = $authUser?->name ?? 'Usuario';
    $nameParts = preg_split('/\s+/u', trim($userName), -1, PREG_SPLIT_NO_EMPTY);
    $userInitials = '';
    if (!empty($nameParts)) {
        $userInitials = mb_strtoupper(mb_substr($nameParts[0], 0, 1));
        if (count($nameParts) > 1) {
            $userInitials .= mb_strtoupper(mb_substr($nameParts[count($nameParts) - 1], 0, 1));
        }
    }
    if ($userInitials === '') {
        $userInitials = 'U';
    }

    $isAdmin = (bool) ($authUser?->isAdmin() ?? false);
    $effectiveRol = $authUser?->effectiveRol();
    $userRoleLabel = $isAdmin
        ? 'Administrador'
        : ($effectiveRol?->nombre ?? 'Colaborador');

    $canSeePowerBi = $authUser?->tienePermiso('powerbi.view') ?? false;
    $canViewDocs = $authUser?->tienePermiso('documentos.view') ?? false;
    $canManageDocs = $authUser?->tienePermiso('documentos.manage') ?? false;
    $canViewSgc = $authUser?->tienePermiso('sgc.view') ?? false;
    $canManageSgc = $authUser?->tienePermiso('sgc.manage') ?? false;
    $canViewReservas = $authUser?->tienePermiso('reservas.view') ?? false;
    $canApproveReservas = $authUser?->tienePermiso('reservas.approve') ?? false;
    $canAttendReservas = $authUser?->tienePermiso('reservas.attend') ?? false;
    $canAdminReservas = $authUser?->tienePermiso('reservas.admin') ?? false;
    $canViewEventos = $authUser?->tienePermiso('eventos.view') ?? false;
    $canManageEventos = $authUser?->tienePermiso('eventos.manage') ?? false;
    $canViewCumple = $authUser?->tienePermiso('cumpleanos.view') ?? false;
    $canManageCumple = $authUser?->tienePermiso('cumpleanos.manage') ?? false;
    $canViewMulti = $authUser?->tienePermiso('multimedia.view') ?? false;
    $canManageMulti = $authUser?->tienePermiso('multimedia.manage') ?? false;
    $canManageVacantes = $authUser?->tienePermiso('vacantes.manage') ?? false;
    $canManagePublicSite = $authUser?->tienePermiso('sitio_publico.manage') ?? false;
    $canManageBanners = $authUser?->tienePermiso('banners.manage') ?? false;
    $canManagePqrs = $authUser?->tienePermiso('pqrs.manage') ?? false;
    $canManageUsers = $authUser?->tienePermiso('usuarios.manage') ?? false;
    $canManageRoles = $authUser?->tienePermiso('roles.manage') ?? false;

    $hasOperacionMenu = $canViewDocs || $canManageDocs || $canViewSgc || $canManageSgc
        || $canViewReservas || $canApproveReservas || $canAttendReservas || $canAdminReservas
        || $canViewEventos || $canManageEventos || $canViewCumple || $canManageCumple
        || $canViewMulti || $canManageMulti;

    $hasAdminMenu = $canManageVacantes || $canManagePublicSite || $canManageBanners || $canManagePqrs
        || $canManageUsers || $canManageRoles;

    $docsOpen = request()->routeIs('consultaDoc', 'registrarDocumento', 'circular.crear', 'admin.powerbi');
    $sgcOpen = request()->routeIs('sgc.*', 'procesos.*');
    $reservasOpen = request()->routeIs('reservas.*', 'salas.*', 'recursos.*');
    $eventosOpen = (request()->routeIs('eventos.*') && !request()->routeIs('eventos.home')) || request()->routeIs('boletines.*');
    $cumpleOpen = request()->routeIs('cumpleanos.*');
    $multiOpen = request()->routeIs('multimedias.*');
    $vacantesOpen = request()->routeIs('vacantes.*', 'post.*', 'trabajeConNosotros', 'actualizarvacante', 'crearVacante');
    $publicSiteOpen = request()->routeIs('productos.*', 'modal.*', 'carrusel.*', 'banners.*', 'documentos_publicos.*', 'registrar_noticia', 'responderPqrs', 'admin.pqrs.*');
    $usersOpen = request()->routeIs('usuarios.*', 'seguridad.*', 'roles.*', 'register');
@endphp

<div id="adm-shell" class="adm-shell">
    <aside id="adm-sidebar" class="adm-sidebar" aria-label="Menú lateral administrativo">
        <div class="adm-brand-bar">
            <a href="{{ route('eventos.home') }}" class="adm-brand-link" title="Ir al Panel General">
                <span class="adm-brand-full">
                    <img src="{{ asset('storage/img/logo.png') }}" alt="Palmas Oleaginosas Bucarelia S.A.S." class="adm-brand-logo">
                    <span class="adm-brand-badge">Admin</span>
                </span>
                <span class="adm-brand-mini" aria-hidden="true">PB</span>
            </a>

            <button id="adm-drawer-close" type="button" class="adm-drawer-close" aria-label="Cerrar menú lateral">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>

        <nav class="adm-nav" aria-label="Navegación administrativa">
            <a href="{{ route('eventos.home') }}" class="adm-nav-link" title="Panel General" @if(request()->routeIs('eventos.home')) aria-current="page" @endif>
                <svg class="adm-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    <polyline points="9 22 9 12 15 12 15 22" />
                </svg>
                <span class="adm-nav-text">Panel General</span>
            </a>

            @if($canSeePowerBi)
                <a href="{{ route('verPowerBI') }}" target="_blank" rel="noopener noreferrer" class="adm-nav-link" title="Power BI">
                    <svg class="adm-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10" />
                        <line x1="12" y1="20" x2="12" y2="4" />
                        <line x1="6" y1="20" x2="6" y2="14" />
                    </svg>
                    <span class="adm-nav-text">Power BI</span>
                    <svg class="adm-nav-ext" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                        <polyline points="15 3 21 3 21 9" />
                        <line x1="10" y1="14" x2="21" y2="3" />
                    </svg>
                </a>
            @endif

            @if($hasOperacionMenu)
                <div class="adm-nav-section">Operación e Intranet</div>
            @endif

            @if($canViewDocs || $canManageDocs)
                <details class="adm-nav-group" @if($docsOpen) open data-has-active="1" @endif>
                    <summary class="adm-group-summary" title="Documentos">
                        <svg class="adm-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                        </svg>
                        <span class="adm-nav-text">Documentos</span>
                        <svg class="adm-group-chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </summary>
                    <ul class="adm-group-list">
                        @if($canViewDocs || $canManageDocs)
                            <li><a href="{{ route('consultaDoc') }}" class="adm-sub-link" @if(request()->routeIs('consultaDoc')) aria-current="page" @endif>Ver documentos</a></li>
                        @endif
                        @if($canManageDocs)
                            <li><a href="{{ route('registrarDocumento', 'doc') }}" class="adm-sub-link" @if(request()->fullUrlIs(route('registrarDocumento', 'doc'))) aria-current="page" @endif>Agregar documentos</a></li>
                            <li><a href="{{ route('registrarDocumento', 'politicas') }}" class="adm-sub-link" @if(request()->fullUrlIs(route('registrarDocumento', 'politicas'))) aria-current="page" @endif>Agregar políticas</a></li>
                            <li><a href="{{ route('circular.crear') }}" class="adm-sub-link" @if(request()->routeIs('circular.crear')) aria-current="page" @endif>Circulares</a></li>
                            <li><a href="{{ route('admin.powerbi') }}" class="adm-sub-link" @if(request()->routeIs('admin.powerbi')) aria-current="page" @endif>URL Power BI</a></li>
                        @endif
                    </ul>
                </details>
            @endif

            @if($canViewSgc || $canManageSgc)
                <details class="adm-nav-group" @if($sgcOpen) open data-has-active="1" @endif>
                    <summary class="adm-group-summary" title="Calidad (SGC)">
                        <svg class="adm-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <polyline points="9 12 11 14 15 10" />
                        </svg>
                        <span class="adm-nav-text">Calidad (SGC)</span>
                        <svg class="adm-group-chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </summary>
                    <ul class="adm-group-list">
                        @if($canViewSgc || $canManageSgc)
                            <li><a href="{{ route('sgc.documentos.index') }}" class="adm-sub-link" @if(request()->routeIs('sgc.documentos.index')) aria-current="page" @endif>Documentos SGC</a></li>
                        @endif
                        @if($canManageSgc)
                            <li><a href="{{ route('sgc.documentos.create') }}" class="adm-sub-link" @if(request()->routeIs('sgc.documentos.create')) aria-current="page" @endif>Cargar documento</a></li>
                            <li><a href="{{ route('sgc.descargas.index') }}" class="adm-sub-link" @if(request()->routeIs('sgc.descargas.index')) aria-current="page" @endif>Historial descargas</a></li>
                            <li><a href="{{ route('procesos.index') }}" class="adm-sub-link" @if(request()->routeIs('procesos.*')) aria-current="page" @endif>Procesos</a></li>
                            <li><a href="{{ route('sgc.ajustes.index') }}" class="adm-sub-link" @if(request()->routeIs('sgc.ajustes.*')) aria-current="page" @endif>Solicitudes de ajuste</a></li>
                        @endif
                    </ul>
                </details>
            @endif

            @if($canViewReservas || $canApproveReservas || $canAttendReservas || $canAdminReservas)
                <details class="adm-nav-group" @if($reservasOpen) open data-has-active="1" @endif>
                    <summary class="adm-group-summary" title="Reservas de Salas">
                        <svg class="adm-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                        <span class="adm-nav-text">Reservas de Salas</span>
                        <svg class="adm-group-chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </summary>
                    <ul class="adm-group-list">
                        @if($canViewReservas)
                            <li><a href="{{ route('reservas.index') }}" class="adm-sub-link" @if(request()->routeIs('reservas.index')) aria-current="page" @endif>Ver reservas</a></li>
                            <li><a href="{{ route('reservas.create') }}" class="adm-sub-link" @if(request()->routeIs('reservas.create')) aria-current="page" @endif>Nueva reserva</a></li>
                            <li><a href="{{ route('reservas.calendario') }}" class="adm-sub-link" @if(request()->routeIs('reservas.calendario')) aria-current="page" @endif>Calendario salas</a></li>
                        @endif
                        @if($canApproveReservas)
                            <li><a href="{{ route('reservas.pendientes') }}" class="adm-sub-link" @if(request()->routeIs('reservas.pendientes')) aria-current="page" @endif>Pendientes aprobar</a></li>
                        @endif
                        @if($canAttendReservas)
                            <li><a href="{{ route('reservas.aprobadas') }}" class="adm-sub-link" @if(request()->routeIs('reservas.aprobadas')) aria-current="page" @endif>Aprobadas atender</a></li>
                            <li><a href="{{ route('reservas.atendidas') }}" class="adm-sub-link" @if(request()->routeIs('reservas.atendidas')) aria-current="page" @endif>Atendidas</a></li>
                        @endif
                        @if($canAdminReservas)
                            <li><a href="{{ route('salas.index') }}" class="adm-sub-link" @if(request()->routeIs('salas.*')) aria-current="page" @endif>Salas</a></li>
                            <li><a href="{{ route('recursos.index') }}" class="adm-sub-link" @if(request()->routeIs('recursos.*')) aria-current="page" @endif>Recursos</a></li>
                        @endif
                    </ul>
                </details>
            @endif

            @if($canViewEventos || $canManageEventos)
                <details class="adm-nav-group" @if($eventosOpen) open data-has-active="1" @endif>
                    <summary class="adm-group-summary" title="Eventos y Boletines">
                        <svg class="adm-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                        </svg>
                        <span class="adm-nav-text">Eventos y Boletines</span>
                        <svg class="adm-group-chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </summary>
                    <ul class="adm-group-list">
                        @if($canViewEventos || $canManageEventos)
                            <li><a href="{{ route('eventos.index') }}" class="adm-sub-link" @if(request()->routeIs('eventos.index')) aria-current="page" @endif>Listado eventos</a></li>
                            <li><a href="{{ route('eventos.calendario') }}" class="adm-sub-link" @if(request()->routeIs('eventos.calendario')) aria-current="page" @endif>Calendario eventos</a></li>
                            <li><a href="{{ route('eventos.feed') }}" class="adm-sub-link" @if(request()->routeIs('eventos.feed')) aria-current="page" @endif>Muro de eventos</a></li>
                        @endif
                        @if($canManageEventos)
                            <li><a href="{{ route('eventos.create') }}" class="adm-sub-link" @if(request()->routeIs('eventos.create')) aria-current="page" @endif>Registrar evento</a></li>
                        @endif
                        @if($canViewEventos || $canManageEventos)
                            <li><a href="{{ route('boletines.index') }}" class="adm-sub-link" @if(request()->routeIs('boletines.index')) aria-current="page" @endif>Boletines</a></li>
                        @endif
                        @if($canManageEventos)
                            <li><a href="{{ route('boletines.create') }}" class="adm-sub-link" @if(request()->routeIs('boletines.create')) aria-current="page" @endif>Registrar boletín</a></li>
                        @endif
                    </ul>
                </details>
            @endif

            @if($canViewCumple || $canManageCumple)
                <details class="adm-nav-group" @if($cumpleOpen) open data-has-active="1" @endif>
                    <summary class="adm-group-summary" title="Cumpleaños">
                        <svg class="adm-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8" />
                            <path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1" />
                            <path d="M2 21h20" />
                            <path d="M7 8v3" />
                            <path d="M12 8v3" />
                            <path d="M17 8v3" />
                        </svg>
                        <span class="adm-nav-text">Cumpleaños</span>
                        <svg class="adm-group-chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </summary>
                    <ul class="adm-group-list">
                        @if($canViewCumple || $canManageCumple)
                            <li><a href="{{ route('cumpleanos.index') }}" class="adm-sub-link" @if(request()->routeIs('cumpleanos.index')) aria-current="page" @endif>Listado</a></li>
                            <li><a href="{{ route('cumpleanos.calendario') }}" class="adm-sub-link" @if(request()->routeIs('cumpleanos.calendario')) aria-current="page" @endif>Calendario</a></li>
                        @endif
                        @if($canManageCumple)
                            <li><a href="{{ route('cumpleanos.create') }}" class="adm-sub-link" @if(request()->routeIs('cumpleanos.create')) aria-current="page" @endif>Registrar cumpleaños</a></li>
                        @endif
                    </ul>
                </details>
            @endif

            @if($canViewMulti || $canManageMulti)
                <details class="adm-nav-group" @if($multiOpen) open data-has-active="1" @endif>
                    <summary class="adm-group-summary" title="Multimedia">
                        <svg class="adm-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <polyline points="21 15 16 10 5 21" />
                        </svg>
                        <span class="adm-nav-text">Multimedia</span>
                        <svg class="adm-group-chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </summary>
                    <ul class="adm-group-list">
                        @if($canViewMulti || $canManageMulti)
                            <li><a href="{{ route('multimedias.index') }}" class="adm-sub-link" @if(request()->routeIs('multimedias.index')) aria-current="page" @endif>Biblioteca multimedia</a></li>
                        @endif
                        @if($canManageMulti)
                            <li><a href="{{ route('multimedias.create') }}" class="adm-sub-link" @if(request()->routeIs('multimedias.create')) aria-current="page" @endif>Cargar archivo</a></li>
                        @endif
                    </ul>
                </details>
            @endif

            @if($hasAdminMenu)
                <div class="adm-nav-section">Administración</div>

                @if($canManageVacantes)
                    <details class="adm-nav-group" @if($vacantesOpen) open data-has-active="1" @endif>
                        <summary class="adm-group-summary" title="Vacantes y Talento">
                            <svg class="adm-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                            </svg>
                            <span class="adm-nav-text">Vacantes y Talento</span>
                            <svg class="adm-group-chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </summary>
                        <ul class="adm-group-list">
                            <li><a href="{{ route('vacantes.index') }}" class="adm-sub-link" @if(request()->routeIs('vacantes.index')) aria-current="page" @endif>Listado vacantes</a></li>
                            <li><a href="{{ route('vacantes.create') }}" class="adm-sub-link" @if(request()->routeIs('vacantes.create')) aria-current="page" @endif>Nueva vacante</a></li>
                            <li><a href="{{ route('post.dashboard') }}" class="adm-sub-link" @if(request()->routeIs('post.dashboard')) aria-current="page" @endif>Panel postulaciones</a></li>
                            <li><a href="{{ route('post.pendientes') }}" class="adm-sub-link" @if(request()->routeIs('post.pendientes')) aria-current="page" @endif>Pendientes</a></li>
                            <li><a href="{{ route('post.revision') }}" class="adm-sub-link" @if(request()->routeIs('post.revision')) aria-current="page" @endif>En revisión</a></li>
                            <li><a href="{{ route('post.proceso') }}" class="adm-sub-link" @if(request()->routeIs('post.proceso')) aria-current="page" @endif>En proceso</a></li>
                            <li><a href="{{ route('post.finalistas') }}" class="adm-sub-link" @if(request()->routeIs('post.finalistas')) aria-current="page" @endif>Finalistas</a></li>
                            <li><a href="{{ route('post.aceptados') }}" class="adm-sub-link" @if(request()->routeIs('post.aceptados')) aria-current="page" @endif>Aceptados</a></li>
                            <li><a href="{{ route('post.rechazados') }}" class="adm-sub-link" @if(request()->routeIs('post.rechazados')) aria-current="page" @endif>Rechazados</a></li>
                        </ul>
                    </details>
                @endif

                @if($canManagePublicSite || $canManageBanners || $canManagePqrs)
                    <details class="adm-nav-group" @if($publicSiteOpen) open data-has-active="1" @endif>
                        <summary class="adm-group-summary" title="Sitio Web Público">
                            <svg class="adm-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="2" y1="12" x2="22" y2="12" />
                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                            </svg>
                            <span class="adm-nav-text">Sitio Web Público</span>
                            <svg class="adm-group-chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </summary>
                        <ul class="adm-group-list">
                            @if($canManagePublicSite)
                                <li><a href="{{ route('productos.index') }}" class="adm-sub-link" @if(request()->routeIs('productos.*')) aria-current="page" @endif>Productos</a></li>
                                <li><a href="{{ route('modal.index') }}" class="adm-sub-link" @if(request()->routeIs('modal.*')) aria-current="page" @endif>Modales</a></li>
                                <li><a href="{{ route('carrusel.index') }}" class="adm-sub-link" @if(request()->routeIs('carrusel.*')) aria-current="page" @endif>Carrusel de inicio</a></li>
                                <li><a href="{{ route('documentos_publicos.index') }}" class="adm-sub-link" @if(request()->routeIs('documentos_publicos.*')) aria-current="page" @endif>Documentos públicos</a></li>
                                <li><a href="{{ route('registrar_noticia') }}" class="adm-sub-link" @if(request()->routeIs('registrar_noticia')) aria-current="page" @endif>Crear noticia</a></li>
                                <li><a href="{{ route('noticias') }}" target="_blank" rel="noopener noreferrer" class="adm-sub-link"><span>Ver noticias (Web)</span><span aria-hidden="true">↗</span></a></li>
                            @endif
                            @if($canManageBanners)
                                <li><a href="{{ route('banners.index') }}" class="adm-sub-link" @if(request()->routeIs('banners.*')) aria-current="page" @endif>Banners por sección</a></li>
                            @endif
                            @if($canManagePqrs)
                                <li><a href="{{ route('responderPqrs') }}" class="adm-sub-link" @if(request()->routeIs('responderPqrs')) aria-current="page" @endif>Responder PQRS</a></li>
                            @endif
                        </ul>
                    </details>
                @endif

                @if($canManageUsers || $canManageRoles)
                    <details class="adm-nav-group" @if($usersOpen) open data-has-active="1" @endif>
                        <summary class="adm-group-summary" title="Usuarios y Roles">
                            <svg class="adm-nav-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <span class="adm-nav-text">Usuarios y Roles</span>
                            <svg class="adm-group-chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </summary>
                        <ul class="adm-group-list">
                            @if($canManageUsers)
                                <li><a href="{{ route('usuarios.index') }}" class="adm-sub-link" @if(request()->routeIs('usuarios.index')) aria-current="page" @endif>Listar usuarios</a></li>
                            @endif
                            @if($canManageRoles)
                                <li><a href="{{ route('roles.index') }}" class="adm-sub-link" @if(request()->routeIs('roles.*')) aria-current="page" @endif>Administrar roles</a></li>
                            @endif
                        </ul>
                    </details>
                @endif
            @endif
        </nav>

        <div class="adm-sidebar-footer">
            <button id="adm-collapse-btn" type="button" class="adm-collapse-btn" aria-label="Contraer menú lateral" aria-pressed="false">
                <svg class="adm-collapse-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="11 17 6 12 11 7" />
                    <polyline points="18 17 13 12 18 7" />
                </svg>
                <span class="adm-collapse-label">Colapsar</span>
            </button>
        </div>
    </aside>

    <div id="adm-workspace" class="adm-workspace">
        <header class="adm-topbar">
            <div class="adm-topbar-left">
                <button
                    id="adm-mobile-menu-btn"
                    type="button"
                    class="adm-mobile-btn"
                    aria-label="Abrir menú administrativo"
                    aria-expanded="false"
                    aria-controls="adm-sidebar"
                >
                    <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <line x1="3" y1="12" x2="21" y2="12" />
                        <line x1="3" y1="18" x2="21" y2="18" />
                    </svg>
                </button>

                <div class="adm-topbar-crumb">
                    <span class="adm-topbar-pill">Intranet</span>
                    <span class="adm-topbar-title">@yield('titulo', 'Portal Administrativo')</span>
                </div>
            </div>

            <div class="adm-topbar-right">
                <button
                    id="adm-user-btn"
                    type="button"
                    class="adm-user-btn"
                    popovertarget="adm-user-menu"
                    popovertargetaction="toggle"
                    aria-haspopup="menu"
                    aria-expanded="false"
                    aria-controls="adm-user-menu"
                >
                    <span class="adm-avatar" aria-hidden="true">{{ $userInitials }}</span>
                    <span class="adm-user-meta">
                        <span class="adm-user-name">{{ $userName }}</span>
                        <span class="adm-user-role">{{ $userRoleLabel }}</span>
                    </span>
                    <svg class="adm-user-chevron" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9" />
                    </svg>
                </button>

                <div id="adm-user-menu" class="adm-user-menu" popover="auto" role="menu" aria-labelledby="adm-user-btn">
                    <div class="adm-menu-header">
                        <div class="adm-user-name">{{ $userName }}</div>
                        <span class="adm-menu-email">{{ $authUser?->email ?? '' }}</span>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="adm-menu-item" role="menuitem" @if(request()->routeIs('profile.edit')) aria-current="page" @endif>
                        <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <span>Mi Perfil</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="adm-menu-item adm-menu-item--danger" role="menuitem">
                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                            <span>Cerrar Sesión</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main id="adm-main" class="adm-main">
            @if (session('alerta') && !request()->routeIs('banners.*'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    {{ session('alerta') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @yield('content')
            @yield('ContainerGlobal')
        </main>

        <footer class="adm-footer">
            <p>© {{ date('Y') }} Palmas Oleaginosas Bucarelia S.A.S.</p>
        </footer>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous" defer></script>

<script type="module">
    if (!Object.hasOwn(HTMLElement.prototype, 'popover')) {
        await import('https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js');
    }

    (() => {
        const root = document.documentElement;
        const sidebar = document.getElementById('adm-sidebar');
        const workspace = document.getElementById('adm-workspace');
        const mobileBtn = document.getElementById('adm-mobile-menu-btn');
        const closeDrawerBtn = document.getElementById('adm-drawer-close');
        const collapseBtn = document.getElementById('adm-collapse-btn');
        const userBtn = document.getElementById('adm-user-btn');
        const userMenu = document.getElementById('adm-user-menu');

        if (!sidebar || !workspace) return;

        const mobileMq = window.matchMedia('(max-width: 1024px)');
        const supportsAnchorArea = CSS.supports('position-area', 'block-end');

        const setCollapsed = (collapsed) => {
            root.classList.toggle('adm-sidebar-collapsed', collapsed);
            if (collapseBtn) {
                collapseBtn.setAttribute('aria-pressed', String(collapsed));
                collapseBtn.setAttribute('aria-label', collapsed ? 'Expandir menú lateral' : 'Contraer menú lateral');
            }
            try {
                localStorage.setItem('buc_adm_sidebar_collapsed', collapsed ? '1' : '0');
            } catch {}
        };

        if (collapseBtn) {
            collapseBtn.setAttribute('aria-pressed', String(root.classList.contains('adm-sidebar-collapsed')));
            collapseBtn.addEventListener('click', () => {
                if (mobileMq.matches) return;
                setCollapsed(!root.classList.contains('adm-sidebar-collapsed'));
            });
        }

        // Expand desktop sidebar if user clicks a collapsed group summary
        sidebar.querySelectorAll('.adm-group-summary').forEach((summary) => {
            summary.addEventListener('click', () => {
                if (!mobileMq.matches && root.classList.contains('adm-sidebar-collapsed')) {
                    setCollapsed(false);
                }
            });
        });

        const openDrawer = () => {
            if (!mobileMq.matches) return;
            workspace.inert = true;
            if (!sidebar.matches(':popover-open')) {
                try { sidebar.showPopover(); } catch {}
            }
            mobileBtn?.setAttribute('aria-expanded', 'true');
            closeDrawerBtn?.focus({ preventScroll: true });
        };

        const closeDrawer = (restoreFocus = true) => {
            if (sidebar.matches(':popover-open')) {
                try { sidebar.hidePopover(); } catch {}
            }
            workspace.inert = false;
            mobileBtn?.setAttribute('aria-expanded', 'false');
            if (restoreFocus && mobileMq.matches) {
                mobileBtn?.focus({ preventScroll: true });
            }
        };

        const syncResponsiveMode = () => {
            if (mobileMq.matches) {
                sidebar.setAttribute('popover', 'manual');
                sidebar.setAttribute('role', 'dialog');
                sidebar.setAttribute('aria-modal', 'true');
            } else {
                closeDrawer(false);
                sidebar.removeAttribute('popover');
                sidebar.removeAttribute('role');
                sidebar.removeAttribute('aria-modal');
                workspace.inert = false;
            }
        };

        mobileBtn?.addEventListener('click', () => {
            if (sidebar.matches(':popover-open')) {
                closeDrawer(true);
            } else {
                openDrawer();
            }
        });

        closeDrawerBtn?.addEventListener('click', () => closeDrawer(true));

        sidebar.addEventListener('pointerdown', (event) => {
            if (!mobileMq.matches || !sidebar.matches(':popover-open')) return;
            const rect = sidebar.getBoundingClientRect();
            const clickedOutside = event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom;
            if (clickedOutside) {
                closeDrawer(true);
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && mobileMq.matches && sidebar.matches(':popover-open')) {
                event.preventDefault();
                closeDrawer(true);
            }
        });

        sidebar.addEventListener('click', (event) => {
            if (mobileMq.matches && event.target instanceof Element && event.target.closest('a[href]')) {
                closeDrawer(false);
            }
        });

        syncResponsiveMode();
        mobileMq.addEventListener('change', syncResponsiveMode);

        // User menu positioning fallback for engines without CSS Anchor Positioning
        const positionUserMenu = () => {
            if (!userBtn || !userMenu || supportsAnchorArea) return;
            const tr = userBtn.getBoundingClientRect();
            const mr = userMenu.getBoundingClientRect();
            const margin = 10;
            const top = Math.min(tr.bottom + 8, window.innerHeight - mr.height - margin);
            const left = Math.min(Math.max(margin, tr.right - mr.width), Math.max(margin, window.innerWidth - mr.width - margin));
            userMenu.style.top = `${Math.round(top)}px`;
            userMenu.style.left = `${Math.round(left)}px`;
        };

        if (userBtn && userMenu) {
            userMenu.addEventListener('toggle', (event) => {
                const open = event.newState === 'open';
                userBtn.setAttribute('aria-expanded', String(open));
                if (open) {
                    positionUserMenu();
                }
            });

            window.addEventListener('resize', () => {
                if (userMenu.matches(':popover-open')) {
                    positionUserMenu();
                }
            });
        }
    })();
</script>
</body>
</html>
