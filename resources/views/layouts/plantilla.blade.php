<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet"></noscript>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet" media="screen">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous">
    <meta name="description" content="@yield('meta_description')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('storage/img/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <title>@yield('titulo', 'Bucarelia')</title>

    <style>
        html {
            scroll-padding-top: calc(5.5rem + env(safe-area-inset-top, 0px));
        }

        /* ======================================================================
           GLOBAL LIQUID GLASS HEADER (RESPONSIVE SIN DESBORDAMIENTOS)
           ====================================================================== */
        .buc-header {
            position: fixed;
            inset-block-start: max(0.75rem, env(safe-area-inset-top, 0px));
            inset-inline: 0;
            margin-inline: auto;
            inline-size: min(1320px, calc(100% - 1.5rem));
            z-index: 1000;
            border-radius: 999px;
            background: rgba(18, 52, 25, 0.88);
            border: 1px solid rgba(255, 255, 255, 0.24);
            box-shadow:
                0 16px 36px -14px rgba(0, 18, 4, 0.45),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            transition: background-color 180ms ease, box-shadow 180ms ease;
        }

        @supports (backdrop-filter: blur(18px)) {
            .buc-header {
                background: rgba(18, 52, 25, 0.72);
                backdrop-filter: blur(18px) saturate(165%);
                -webkit-backdrop-filter: blur(18px) saturate(165%);
            }
        }

        .buc-header.is-measuring *,
        .buc-header.is-measuring *::before,
        .buc-header.is-measuring *::after {
            transition: none !important;
            animation: none !important;
        }

        .buc-header span,
        .buc-header a,
        .buc-header button {
            font-family: inherit !important;
        }

        .buc-header span {
            color: inherit;
            font-size: inherit;
            font-weight: inherit;
        }

        .buc-header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding-block: 0.34rem;
            padding-inline: max(0.9rem, env(safe-area-inset-left, 0px)) max(0.85rem, env(safe-area-inset-right, 0px));
            min-block-size: 3.75rem;
            box-sizing: border-box;
        }

        .buc-header-inner > * {
            flex-shrink: 0;
            white-space: nowrap;
        }

        .buc-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.12rem 0.4rem;
            border-radius: 999px;
            text-decoration: none;
            color: #ffffff !important;
            flex-shrink: 0;
        }

        .buc-brand img {
            display: block;
            block-size: clamp(2.8rem, 2.5rem + 0.7vw, 3.3rem);
            inline-size: auto;
            max-inline-size: none;
            object-fit: contain;
        }

        .buc-nav {
            display: flex;
            align-items: center;
            min-inline-size: 0;
        }

        .buc-header.is-wide .buc-nav {
            flex: 1 1 auto;
            justify-content: flex-start;
        }

        .buc-menu-btn {
            anchor-name: --buc-menu-btn;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            min-block-size: 40px;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff !important;
            font-size: 0.875rem;
            font-weight: 600;
            line-height: 1;
            cursor: pointer;
            transition: background-color 150ms ease, scale 150ms ease;
        }

        .buc-menu-btn:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        .buc-menu-btn:active {
            scale: 0.97;
        }

        .buc-header :is(a, button):focus-visible {
            outline: 3px solid #b6f2a5;
            outline-offset: 2px;
        }

        /* Modo colapsado (Popover móvil / tablet / pantallas estrechas) */
        .buc-menu {
            position: fixed;
            inset: auto;
            inset-block-start: calc(4.75rem + env(safe-area-inset-top, 0px));
            inset-inline-end: 0.75rem;
            inline-size: min(86dvw, 22rem);
            max-inline-size: calc(100dvw - 1.5rem);
            block-size: fit-content;
            max-block-size: calc(100dvh - 6rem);
            margin: 0;
            padding: 0.625rem;
            list-style: none;
            overflow: auto;
            overscroll-behavior: contain;
            border-radius: 1.25rem;
            background: rgba(16, 46, 22, 0.94);
            border: 1px solid rgba(255, 255, 255, 0.24);
            box-shadow:
                0 24px 48px -14px rgba(0, 14, 4, 0.56),
                inset 0 1px 0 rgba(255, 255, 255, 0.24);
            color: #f4faf5;
        }

        @supports (inset-block-start: anchor(--buc-menu-btn bottom)) {
            .buc-menu {
                inset-block-start: calc(anchor(--buc-menu-btn bottom) + 0.5rem);
                inset-inline-end: max(0.75rem, env(safe-area-inset-right, 0px));
            }
        }

        @supports (backdrop-filter: blur(20px)) {
            .buc-menu {
                background: rgba(16, 46, 22, 0.84);
                backdrop-filter: blur(20px) saturate(165%);
                -webkit-backdrop-filter: blur(20px) saturate(165%);
            }
        }

        .buc-menu::backdrop {
            background: rgba(4, 18, 7, 0.35);
        }

        @supports not selector(:popover-open) {
            [popover]:not(.\:popover-open) {
                display: none;
            }
        }

        .buc-menu > li {
            margin: 0;
        }

        .buc-nav-link,
        .buc-nav-trigger,
        .buc-nav-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.4rem;
            inline-size: 100%;
            min-block-size: 44px;
            padding: 0.5rem 0.75rem;
            border-radius: 0.75rem;
            border: 0;
            background: transparent;
            color: #f4faf5 !important;
            font-size: 0.875rem;
            font-weight: 600;
            line-height: 1.25;
            text-decoration: none;
            text-align: start;
            cursor: pointer;
            transition: background-color 150ms ease, color 150ms ease;
        }

        .buc-nav-link:hover,
        .buc-nav-trigger:hover,
        .buc-nav-btn:hover {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff !important;
        }

        .buc-nav-link[aria-current="page"] {
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff !important;
            box-shadow: inset 3px 0 0 #b6f2a5;
        }

        .buc-nav-btn--logout {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .buc-nav-btn--logout:hover {
            background: rgba(220, 38, 38, 0.28);
            border-color: rgba(254, 202, 202, 0.45);
        }

        .buc-chevron {
            flex-shrink: 0;
            transition: transform 160ms ease;
        }

        .buc-nav-trigger[aria-expanded="true"] .buc-chevron {
            transform: rotate(180deg);
        }

        .buc-submenu {
            list-style: none;
            margin: 0.25rem 0 0.45rem 0.75rem;
            padding: 0.25rem 0 0.25rem 0.5rem;
            border-inline-start: 1px solid rgba(255, 255, 255, 0.22);
        }

        .buc-submenu[hidden] {
            display: none;
        }

        .buc-submenu-link {
            display: flex;
            align-items: center;
            inline-size: 100%;
            min-block-size: 40px;
            padding: 0.42rem 0.7rem;
            border-radius: 0.625rem;
            border: 0;
            background: transparent;
            color: rgba(244, 250, 245, 0.94) !important;
            font-size: 0.85rem;
            font-weight: 500;
            line-height: 1.3;
            text-decoration: none;
            text-align: start;
            cursor: pointer;
            transition: background-color 150ms ease, color 150ms ease;
        }

        .buc-submenu-link:hover {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff !important;
        }

        .buc-submenu-link[aria-current="page"] {
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff !important;
            box-shadow: inset 3px 0 0 #b6f2a5;
        }

        /* Modo expandido inline (.is-wide) */
        .buc-header.is-wide .buc-menu-btn {
            display: none;
        }

        .buc-header.is-wide .buc-menu {
            position: static;
            display: flex;
            align-items: center;
            gap: 0.2rem;
            inline-size: 100%;
            max-inline-size: none;
            block-size: auto;
            max-block-size: none;
            overflow: visible;
            margin: 0;
            padding: 0;
            border: 0;
            border-radius: 0;
            background: transparent;
            box-shadow: none;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }

        .buc-header.is-wide .buc-menu::backdrop {
            display: none;
        }

        .buc-header.is-wide .buc-menu > li {
            flex-shrink: 0;
            white-space: nowrap;
        }

        .buc-header.is-wide .buc-nav-link,
        .buc-header.is-wide .buc-nav-trigger,
        .buc-header.is-wide .buc-nav-btn {
            inline-size: auto;
            min-block-size: 38px;
            padding: 0.4rem 0.68rem;
            border-radius: 999px;
            font-size: 0.84rem;
            white-space: nowrap;
        }

        .buc-header.is-wide .buc-nav-link[aria-current="page"] {
            box-shadow: inset 0 -2px 0 #b6f2a5;
        }

        .buc-header.is-wide .buc-submenu {
            margin: 0;
            padding: 0.375rem;
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 1rem;
            background: rgba(15, 44, 21, 0.94);
            box-shadow:
                0 20px 40px -12px rgba(0, 14, 4, 0.52),
                inset 0 1px 0 rgba(255, 255, 255, 0.24);
            inline-size: max-content;
            min-inline-size: 13.5rem;
            max-inline-size: min(20rem, calc(100dvw - 1.5rem));
            block-size: auto;
            overflow: visible;
        }

        @supports (backdrop-filter: blur(18px)) {
            .buc-header.is-wide .buc-submenu {
                background: rgba(15, 44, 21, 0.86);
                backdrop-filter: blur(18px) saturate(165%);
                -webkit-backdrop-filter: blur(18px) saturate(165%);
            }
        }

        .buc-header.is-wide .buc-submenu:not(:is(:popover-open, .\:popover-open)) {
            display: none;
        }

        .buc-header.is-wide .buc-submenu:is(:popover-open, .\:popover-open) {
            display: grid;
            gap: 0.125rem;
        }

        .buc-header.is-wide .buc-submenu::before {
            content: "";
            position: absolute;
            inset-inline: 0;
            inset-block-end: 100%;
            block-size: 0.6rem;
        }

        @supports (position-area: block-end) {
            .buc-header.is-wide .buc-submenu[popover] {
                position: fixed;
                inset: auto;
                margin: 0;
                margin-block-start: 0.5rem;
                position-area: block-end span-inline-end;
                position-try-fallbacks: flip-block, flip-inline, flip-block flip-inline;
            }

            .buc-header.is-wide .buc-submenu--end[popover] {
                position-area: block-end span-inline-start;
            }
        }

        @supports not (position-area: block-end) {
            .buc-header.is-wide .buc-submenu[popover] {
                position: fixed;
                inset: auto;
                margin: 0;
            }
        }

        @media (pointer: coarse) {
            .buc-header.is-wide .buc-nav-link,
            .buc-header.is-wide .buc-nav-trigger,
            .buc-header.is-wide .buc-nav-btn,
            .buc-menu-btn {
                min-block-size: 44px;
            }
        }

        /* ======================================================================
           BOTÓN WHATSAPP PÚBLICO (SOLO VISITANTES)
           ====================================================================== */
        .boton-whatsapp {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .icon-whatsapp {
            width: 40px;
            height: auto;
            transform: scale(1.6);
        }

        /* ======================================================================
           GLOBAL LIQUID GLASS FOOTER (SITIO WEB PÚBLICO)
           ====================================================================== */
        footer.buc-footer {
            position: relative;
            width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            margin-top: auto !important;
            padding: 0 !important;
            color: #eef6ef;
            background:
                linear-gradient(
                    150deg,
                    rgba(14, 45, 20, 0.90),
                    rgba(8, 28, 12, 0.95)
                ),
                url('{{ asset('storage/img/footer.jpg') }}') center / cover no-repeat !important;
            border-top: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow:
                0 -14px 36px -14px rgba(0, 18, 4, 0.42),
                inset 0 1px 0 rgba(255, 255, 255, 0.18);
            box-sizing: border-box;
        }

        @supports (backdrop-filter: blur(18px)) {
            footer.buc-footer {
                background:
                    linear-gradient(
                        150deg,
                        rgba(14, 45, 20, 0.82),
                        rgba(8, 28, 12, 0.90)
                    ),
                    url('{{ asset('storage/img/footer.jpg') }}') center / cover no-repeat !important;
                backdrop-filter: blur(18px) saturate(155%);
                -webkit-backdrop-filter: blur(18px) saturate(155%);
            }
        }

        .buc-footer span,
        .buc-footer a {
            font-family: inherit !important;
        }

        .buc-footer-inner {
            width: min(1240px, calc(100% - 2rem));
            margin-inline: auto;
            padding-block: 2.75rem 1.75rem;
        }

        .buc-footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            align-items: start;
        }

        .buc-footer-col {
            min-inline-size: 0;
        }

        .buc-footer-logo {
            display: block;
            inline-size: 135px;
            max-inline-size: 100%;
            block-size: auto;
            margin-block-end: 0.85rem;
        }

        .buc-footer-title {
            margin: 0 0 0.95rem 0;
            padding-bottom: 0.55rem;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #ffffff;
            border-bottom: 2px solid rgba(14, 176, 68, 0.65);
        }

        .buc-footer-text {
            margin: 0 0 0.75rem 0;
            font-size: 0.875rem;
            line-height: 1.6;
            color: rgba(232, 242, 234, 0.88);
            text-wrap: pretty;
        }

        .buc-footer-text strong {
            color: #ffffff;
        }

        .buc-footer-links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .buc-footer-links a {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            min-block-size: 36px;
            color: rgba(232, 242, 234, 0.9) !important;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: color 150ms ease, transform 150ms ease;
        }

        .buc-footer-links a:hover {
            color: #b6f2a5 !important;
            transform: translateX(3px);
        }

        .buc-footer-links .buc-ft-arrow {
            color: #0eb044 !important;
            font-size: 1rem;
            font-weight: 700;
        }

        .buc-footer-social {
            display: flex;
            flex-wrap: wrap;
            gap: 0.65rem;
            margin-top: 0.5rem;
        }

        .buc-social-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            inline-size: 42px;
            block-size: 42px;
            border-radius: 0.85rem;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2);
            transition: transform 150ms ease, background-color 150ms ease, border-color 150ms ease;
        }

        .buc-social-pill:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.22);
            border-color: rgba(182, 242, 165, 0.65);
        }

        .buc-social-pill img {
            width: 22px !important;
            height: 22px !important;
            max-width: 22px !important;
            max-height: 22px !important;
            object-fit: contain;
            display: block;
        }

        .buc-footer :is(a, button):focus-visible {
            outline: 3px solid #b6f2a5;
            outline-offset: 2px;
        }

        .buc-footer-bottom {
            margin-top: 2rem;
            padding-top: 1.1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem 1rem;
            font-size: 0.8125rem;
            color: rgba(232, 242, 234, 0.78);
        }

        @media (prefers-reduced-transparency: reduce) {
            .buc-header,
            .buc-menu,
            .buc-header.is-wide .buc-submenu,
            footer.buc-footer {
                backdrop-filter: none !important;
                -webkit-backdrop-filter: none !important;
            }

            .buc-header {
                background: #143a1c;
            }

            .buc-menu,
            .buc-header.is-wide .buc-submenu {
                background: #103017;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .buc-header,
            .buc-menu-btn,
            .buc-nav-link,
            .buc-nav-trigger,
            .buc-nav-btn,
            .buc-chevron,
            .buc-submenu-link,
            .buc-footer-links a,
            .buc-social-pill {
                transition: none;
            }
        }

        @media (forced-colors: active) {
            .buc-header,
            .buc-menu,
            .buc-header.is-wide .buc-submenu,
            footer.buc-footer {
                background: Canvas !important;
                color: CanvasText !important;
                border: 2px solid CanvasText !important;
            }

            .buc-header :is(a, button):focus-visible,
            .buc-footer :is(a, button):focus-visible {
                outline: 2px solid Highlight;
            }
        }
    </style>
</head>
<body>

@yield('content')

<header id="buc-header" class="buc-header">
    <div id="buc-header-inner" class="buc-header-inner">
        <a class="buc-brand" href="{{ route('ini') }}">
            <img src="{{ asset('storage/img/logo.png') }}" alt="Palmas Oleaginosas Bucarelia S.A.S.">
        </a>

        <nav class="buc-nav" aria-label="Navegación principal">
            <button
                id="buc-menu-btn"
                class="buc-menu-btn"
                type="button"
                popovertarget="buc-site-menu"
                popovertargetaction="toggle"
                aria-controls="buc-site-menu"
            >
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
                <span>Menú</span>
            </button>

            <ul id="buc-site-menu" class="buc-menu" popover="auto">
                <li>
                    <a href="{{ route('ini') }}" class="buc-nav-link" @if(request()->routeIs('ini')) aria-current="page" @endif>
                        Inicio
                    </a>
                </li>

                <li class="buc-dropdown-item">
                    <button type="button" class="buc-nav-trigger" aria-expanded="false" aria-controls="buc-sub-nosotros" popovertarget="buc-sub-nosotros">
                        <span>Nosotros</span>
                        <svg class="buc-chevron" aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <ul id="buc-sub-nosotros" class="buc-submenu">
                        <li><a href="{{ route('historia') }}" class="buc-submenu-link" @if(request()->routeIs('historia')) aria-current="page" @endif>Historia</a></li>
                        <li><a href="{{ route('quienes_somos') }}" class="buc-submenu-link" @if(request()->routeIs('quienes_somos')) aria-current="page" @endif>Quiénes Somos</a></li>
                        <li><a href="{{ route('p_corporativas') }}" class="buc-submenu-link" @if(request()->routeIs('p_corporativas')) aria-current="page" @endif>Políticas Corporativas</a></li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('productos.productoslist') }}" class="buc-nav-link" @if(request()->routeIs('productos.productoslist')) aria-current="page" @endif>
                        Productos
                    </a>
                </li>

                <li>
                    <a href="{{ route('ini-amb') }}" class="buc-nav-link" @if(request()->routeIs('ini-amb')) aria-current="page" @endif>
                        Sostenibilidad
                    </a>
                </li>

                <li class="buc-dropdown-item">
                    <button type="button" class="buc-nav-trigger" aria-expanded="false" aria-controls="buc-sub-colab" popovertarget="buc-sub-colab">
                        <span>Colaboradores</span>
                        <svg class="buc-chevron" aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <ul id="buc-sub-colab" class="buc-submenu">
                        <li><a href="{{ route('login') }}" class="buc-submenu-link">Consulta Intranet</a></li>
                        <li><a href="https://applloreda.siesacloud.com" target="_blank" rel="noopener noreferrer" class="buc-submenu-link">Siesa</a></li>
                    </ul>
                </li>

                <li class="buc-dropdown-item">
                    <button type="button" class="buc-nav-trigger" aria-expanded="false" aria-controls="buc-sub-pqrs" popovertarget="buc-sub-pqrs">
                        <span>Gestión PQRS</span>
                        <svg class="buc-chevron" aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <ul id="buc-sub-pqrs" class="buc-submenu">
                        <li><a href="{{ route('formpqrs') }}" class="buc-submenu-link" @if(request()->routeIs('formpqrs')) aria-current="page" @endif>Formulario de PQRS</a></li>
                        <li><a href="{{ route('consultaPqrs') }}" class="buc-submenu-link" @if(request()->routeIs('consultaPqrs')) aria-current="page" @endif>Consultar PQRS</a></li>
                        <li><a href="{{ route('atencionCliente') }}" class="buc-submenu-link" @if(request()->routeIs('atencionCliente')) aria-current="page" @endif>Política de Atención al Cliente</a></li>
                        <li><a href="{{ route('gestionPqrs') }}" class="buc-submenu-link" @if(request()->routeIs('gestionPqrs')) aria-current="page" @endif>Proceso de Gestión PQRS</a></li>
                    </ul>
                </li>

                <li class="buc-dropdown-item">
                    <button type="button" class="buc-nav-trigger" aria-expanded="false" aria-controls="buc-sub-noticias" popovertarget="buc-sub-noticias">
                        <span>Noticias</span>
                        <svg class="buc-chevron" aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <ul id="buc-sub-noticias" class="buc-submenu">
                        <li><a href="{{ route('noticias') }}" class="buc-submenu-link" @if(request()->routeIs('noticias')) aria-current="page" @endif>Últimas Noticias</a></li>
                        <li><a href="{{ route('multimedia') }}" class="buc-submenu-link" @if(request()->routeIs('multimedia')) aria-current="page" @endif>Multimedia</a></li>
                    </ul>
                </li>

                <li class="buc-dropdown-item">
                    <button type="button" class="buc-nav-trigger" aria-expanded="false" aria-controls="buc-sub-contacto" popovertarget="buc-sub-contacto">
                        <span>Contáctenos</span>
                        <svg class="buc-chevron" aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <ul id="buc-sub-contacto" class="buc-submenu buc-submenu--end">
                        <li><a href="{{ route('formContacto') }}" class="buc-submenu-link" @if(request()->routeIs('formContacto')) aria-current="page" @endif>Formulario de Contacto</a></li>
                        <li><a href="{{ route('documentos') }}" class="buc-submenu-link" @if(request()->routeIs('documentos')) aria-current="page" @endif>Documentos al Público</a></li>
                    </ul>
                </li>

                <li>
                    <a href="{{ route('vacantes.public') }}" class="buc-nav-link" @if(request()->routeIs('vacantes.public')) aria-current="page" @endif>
                        Trabaje con Nosotros
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>

@yield('ContainerGlobal')

@if (session('alerta'))
    <div class="alert alert-success alert-dismissible fade show mt-3 mx-4" role="alert">
        {{ session('alerta') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
    </div>
@endif

<a class="boton-whatsapp" href="https://wa.me/573228927397" target="_blank" rel="noopener noreferrer">
    <img src="{{ asset('storage/img/icon_whatsapp.png') }}" class="icon-whatsapp" alt="WhatsApp">
    <p>
        ¿Necesitas ayuda?<br>
        <strong>Escríbenos</strong>
    </p>
</a>

<div class="waves-container">
    <svg class="waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
        viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
        <defs>
            <path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z" />
        </defs>
        <g class="parallax">
            <use xlink:href="#gentle-wave" x="48" y="0" fill="rgba(160, 82, 45, 0.15)" />
            <use xlink:href="#gentle-wave" x="48" y="3" fill="rgba(154, 205, 50, 0.12)" />
            <use xlink:href="#gentle-wave" x="48" y="5" fill="rgba(124, 252, 0, 0.10)" />
            <use xlink:href="#gentle-wave" x="48" y="7" fill="rgba(50, 205, 50, 0.08)" />
        </g>
    </svg>
</div>

<footer class="buc-footer">
    <div class="buc-footer-inner">
        <div class="buc-footer-grid">
            <div class="buc-footer-col">
                <img src="{{ asset('storage/img/logo.png') }}" alt="Palmas Oleaginosas Bucarelia S.A.S." class="buc-footer-logo">
                <h2 class="buc-footer-title">Acerca de Nosotros</h2>
                <p class="buc-footer-text">
                    Impulsamos prácticas sostenibles en todas nuestras operaciones,
                    comprometidos con el bienestar de las comunidades locales y con el medio ambiente.
                </p>
            </div>

            <div class="buc-footer-col">
                <h2 class="buc-footer-title">Contáctanos</h2>
                <p class="buc-footer-text">
                    <strong>Sede Administrativa:</strong><br>
                    Calle 20 # 29 - 71 Barrio San Alonso<br>
                    Bucaramanga, Santander
                </p>
                <p class="buc-footer-text">
                    <strong>Plantación y Planta Extractora:</strong><br>
                    Corregimiento El Pedral<br>
                    Puerto Wilches, Santander
                </p>
            </div>

            <div class="buc-footer-col">
                <h2 class="buc-footer-title">Enlaces Rápidos</h2>
                <ul class="buc-footer-links">
                    <li><a href="{{ route('ini') }}"><span class="buc-ft-arrow" aria-hidden="true">›</span> Inicio</a></li>
                    <li><a href="{{ route('noticias') }}"><span class="buc-ft-arrow" aria-hidden="true">›</span> Noticias</a></li>
                    <li><a href="{{ route('formpqrs') }}"><span class="buc-ft-arrow" aria-hidden="true">›</span> Gestión PQRS</a></li>
                    <li><a href="{{ route('formContacto') }}"><span class="buc-ft-arrow" aria-hidden="true">›</span> Contáctenos</a></li>
                    <li><a href="{{ route('vacantes.public') }}"><span class="buc-ft-arrow" aria-hidden="true">›</span> Trabaje con Nosotros</a></li>
                </ul>
            </div>

            <div class="buc-footer-col">
                <h2 class="buc-footer-title">Síguenos</h2>
                <div class="buc-footer-social">
                    <a class="buc-social-pill" href="https://www.facebook.com/BucareliaOficial?mibextid=LQQJ4d" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <img src="{{ asset('storage/img/facebook.png') }}" alt="">
                    </a>
                    <a class="buc-social-pill" href="https://www.instagram.com/bucareliaoficial?igsh=MXZqMzZmaDJzYXJidw%3D%3D&utm_source=qr" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <img src="{{ asset('storage/img/instagram.png') }}" alt="">
                    </a>
                    <a class="buc-social-pill" href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                        <img src="{{ asset('storage/img/linkedin.png') }}" alt="">
                    </a>
                    <a class="buc-social-pill" href="https://www.youtube.com/@BucareliaOficial" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                        <img src="{{ asset('storage/img/youtube.png') }}" alt="">
                    </a>
                    <a class="buc-social-pill" href="https://whatsapp.com/channel/0029VaoQB80GU3BG1C068026" target="_blank" rel="noopener noreferrer" aria-label="Canal de WhatsApp">
                        <img src="{{ asset('storage/img/whatsapp.png') }}" alt="">
                    </a>
                    <a class="buc-social-pill" href="https://www.tiktok.com/@palmasbucarelia?_r=1&_t=ZS-97hHYhU99JH" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                        <img src="https://cdn.jsdelivr.net/npm/simple-icons@v11/icons/tiktok.svg" alt="" style="filter: brightness(0) invert(1);">
                    </a>
                </div>
            </div>
        </div>

        <div class="buc-footer-bottom">
            <span>© {{ date('Y') }} Palmas Oleaginosas Bucarelia S.A.S.</span>
            <span>Sitio Web Corporativo</span>
        </div>
    </div>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous" defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous" defer></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<script async src="https://connect.facebook.net/es_LA/sdk.js#xfbml=true&version=v19.0&appId=TU_ID_DE_APP" defer></script>
<style>
    .face {
        background-color: #25552dc3; border-radius:40px; margin-top:20px;width: 320px;
    }
</style>

<script type="module">
    if (!Object.hasOwn(HTMLElement.prototype, 'popover')) {
        import('https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js');
    }

    (() => {
        const header = document.getElementById('buc-header');
        const inner = document.getElementById('buc-header-inner');
        const menu = document.getElementById('buc-site-menu');
        if (!header || !inner || !menu) return;

        const canHover = window.matchMedia('(hover: hover)');
        const supportsAnchorArea = CSS.supports('position-area', 'block-end');
        const dropdownItems = Array.from(menu.querySelectorAll('.buc-dropdown-item')).map((li) => {
            const trigger = li.querySelector('.buc-nav-trigger');
            const submenu = li.querySelector('.buc-submenu');
            return { li, trigger, submenu, hoverPreviewed: false };
        }).filter((entry) => entry.trigger && entry.submenu);

        let lastCollapsedWidth = 0;
        let isSyncing = false;

        const positionFallbackPopover = (trigger, submenu) => {
            if (supportsAnchorArea) return;
            const tr = trigger.getBoundingClientRect();
            const sr = submenu.getBoundingClientRect();
            const margin = 8;
            let top = tr.bottom + margin;
            if (top + sr.height > window.innerHeight - margin && tr.top - margin - sr.height >= margin) {
                top = tr.top - margin - sr.height;
            }
            const preferredLeft = submenu.classList.contains('buc-submenu--end')
                ? tr.right - sr.width
                : tr.left;
            let left = Math.min(Math.max(margin, preferredLeft), Math.max(margin, window.innerWidth - sr.width - margin));
            submenu.style.top = `${Math.round(top)}px`;
            submenu.style.left = `${Math.round(left)}px`;
        };

        const syncLayout = () => {
            if (isSyncing) return;
            const wasWide = header.classList.contains('is-wide');
            if (!wasWide && lastCollapsedWidth > 0 && header.clientWidth <= lastCollapsedWidth) {
                return;
            }

            isSyncing = true;
            const menuWasOpen = !wasWide && menu.matches(':popover-open');
            header.classList.add('is-measuring');
            header.classList.add('is-wide');
            menu.removeAttribute('popover');

            dropdownItems.forEach(({ trigger, submenu }) => {
                submenu.setAttribute('popover', 'auto');
                submenu.hidden = false;
                trigger.setAttribute('aria-expanded', 'false');
            });

            const fits = inner.scrollWidth <= inner.clientWidth + 1 && menu.scrollWidth <= menu.clientWidth + 1;

            if (fits) {
                lastCollapsedWidth = 0;
            } else {
                lastCollapsedWidth = header.clientWidth;
                header.classList.remove('is-wide');
                menu.setAttribute('popover', 'auto');
                dropdownItems.forEach((entry) => {
                    if (entry.submenu.matches(':popover-open')) {
                        try { entry.submenu.hidePopover(); } catch {}
                    }
                    entry.submenu.removeAttribute('popover');
                    entry.submenu.hidden = true;
                    entry.hoverPreviewed = false;
                    entry.trigger.setAttribute('aria-expanded', 'false');
                });
                if (menuWasOpen && !menu.matches(':popover-open')) {
                    try { menu.showPopover(); } catch {}
                }
            }

            requestAnimationFrame(() => {
                header.classList.remove('is-measuring');
                isSyncing = false;
            });
        };

        dropdownItems.forEach((entry) => {
            const { li, trigger, submenu } = entry;

            submenu.addEventListener('toggle', (event) => {
                if (!header.classList.contains('is-wide')) return;
                const open = event.newState === 'open';
                trigger.setAttribute('aria-expanded', String(open));
                if (!open) {
                    entry.hoverPreviewed = false;
                } else {
                    positionFallbackPopover(trigger, submenu);
                }
            });

            trigger.addEventListener('click', (event) => {
                if (!header.classList.contains('is-wide')) {
                    event.preventDefault();
                    const nextHidden = !submenu.hidden;
                    submenu.hidden = nextHidden;
                    trigger.setAttribute('aria-expanded', String(!nextHidden));
                    return;
                }

                if (entry.hoverPreviewed && submenu.matches(':popover-open')) {
                    entry.hoverPreviewed = false;
                    event.preventDefault();
                }
            });

            li.addEventListener('pointerenter', (event) => {
                if (!header.classList.contains('is-wide')) return;
                if (!canHover.matches || event.pointerType === 'touch') return;
                if (!submenu.matches(':popover-open')) {
                    entry.hoverPreviewed = true;
                    try {
                        submenu.showPopover({ source: trigger });
                    } catch {
                        try { submenu.showPopover(); } catch {}
                    }
                }
            });

            li.addEventListener('pointerleave', () => {
                if (!header.classList.contains('is-wide')) return;
                if (entry.hoverPreviewed && submenu.matches(':popover-open')) {
                    entry.hoverPreviewed = false;
                    try { submenu.hidePopover(); } catch {}
                }
            });

            li.addEventListener('focusout', (event) => {
                if (!header.classList.contains('is-wide')) return;
                if (event.relatedTarget && !li.contains(event.relatedTarget) && submenu.matches(':popover-open')) {
                    entry.hoverPreviewed = false;
                    try { submenu.hidePopover(); } catch {}
                }
            });
        });

        const ro = new ResizeObserver(() => syncLayout());
        ro.observe(header);
        ro.observe(menu);

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => {
                lastCollapsedWidth = 0;
                syncLayout();
            });
        }

        syncLayout();
    })();
</script>
</body>
</html>
