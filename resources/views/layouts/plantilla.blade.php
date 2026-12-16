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
            scroll-padding-top: calc(6.25rem + env(safe-area-inset-top, 0px));
        }

        /* ======================================================================
           GLOBAL LIQUID GLASS HEADER (RESPONSIVE SIN DESBORDAMIENTOS)
           ====================================================================== */
        .buc-header {
            position: fixed;
            inset-block-start: max(0.75rem, env(safe-area-inset-top, 0px));
            inset-inline: 0;
            margin-inline: auto;
            inline-size: min(1380px, calc(100% - 1.5rem));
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
            gap: clamp(0.75rem, 1.1vw, 1.15rem);
            padding-block: 0.35rem;
            padding-inline: max(1.05rem, env(safe-area-inset-left, 0px)) max(1rem, env(safe-area-inset-right, 0px));
            min-block-size: 4.55rem;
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
            padding: 0.05rem 0.25rem;
            block-size: clamp(3.5rem, 3.15rem + 0.9vw, 4.35rem);
            border-radius: 999px;
            overflow: clip;
            text-decoration: none;
            color: #ffffff !important;
            flex-shrink: 0;
        }

        .buc-brand img {
            display: block;
            block-size: clamp(4.65rem, 4.15rem + 1.35vw, 5.75rem);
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
            min-block-size: 42px;
            padding: 0.48rem 0.98rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff !important;
            font-size: 0.92rem;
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
            inset-block-start: calc(5.35rem + env(safe-area-inset-top, 0px));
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
            font-size: 0.94rem;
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
            inline-size: 15px;
            block-size: 15px;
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
            font-size: 0.9rem;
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
            gap: 0.25rem;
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
            min-block-size: 42px;
            padding: 0.46rem clamp(0.64rem, 0.45rem + 0.32vw, 0.85rem);
            border-radius: 999px;
            font-size: clamp(0.9rem, 0.84rem + 0.16vw, 0.98rem);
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
           BOTÓN FLOTANTE DE AYUDA / WHATSAPP (SOLO VISITANTES)
           ====================================================================== */
        .buc-help {
            position: fixed;
            z-index: 1200;
            inset-inline-end: clamp(0.9rem, 2.2vw, 1.75rem);
            inset-block-end: max(clamp(0.9rem, 2.2vw, 1.75rem), env(safe-area-inset-bottom, 0px));
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.58rem 1.05rem 0.58rem 0.58rem;
            border-radius: 999px;
            font-family: 'Poppins', 'Roboto', system-ui, -apple-system, 'Segoe UI', sans-serif !important;
            color: #ffffff !important;
            text-decoration: none !important;
            background: linear-gradient(135deg, #17612c 0%, #146c2a 100%) !important;
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow:
                0 18px 40px -14px rgba(4, 24, 10, 0.72),
                0 0 0 1px rgba(7, 34, 14, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.24);
            transition: transform 220ms cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 220ms ease, border-color 220ms ease;
            isolation: isolate;
            overflow: hidden;
        }

        .buc-help::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(110deg, transparent 20%, rgba(255, 255, 255, 0.2) 45%, transparent 65%);
            transform: translateX(-120%);
            transition: transform 600ms ease;
            pointer-events: none;
        }

        .buc-help:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 255, 255, 0.46);
            box-shadow:
                0 24px 46px -14px rgba(4, 24, 10, 0.82),
                0 0 0 1px rgba(7, 34, 14, 0.32),
                0 0 0 5px rgba(23, 97, 44, 0.24),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }

        .buc-help:hover::before {
            transform: translateX(120%);
        }

        .buc-help:focus-visible {
            outline: 3px solid #ffffff;
            outline-offset: 3px;
        }

        .buc-help > span,
        .buc-help span,
        .buc-help svg {
            color: #ffffff !important;
        }

        .buc-help__icon {
            position: relative;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            inline-size: 42px;
            block-size: 42px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.24);
            transition: transform 220ms ease, background-color 220ms ease;
        }

        .buc-help:hover .buc-help__icon {
            transform: rotate(-6deg) scale(1.05);
            background: rgba(255, 255, 255, 0.24);
        }

        .buc-help__icon svg {
            display: block;
            inline-size: 22px;
            block-size: 22px;
            fill: #ffffff !important;
        }

        .buc-help__pulse {
            position: absolute;
            inset-block-start: -1px;
            inset-inline-end: -1px;
            inline-size: 11px;
            block-size: 11px;
            border-radius: 50%;
            background: #ffffff;
            box-shadow: 0 0 0 2px #146c2a;
        }

        .buc-help__pulse::after {
            content: "";
            position: absolute;
            inset: 0;
            border-radius: inherit;
            background: #ffffff;
            animation: buc-help-ping 2.4s cubic-bezier(0, 0, 0.2, 1) infinite;
        }

        @keyframes buc-help-ping {
            0% {
                transform: scale(1);
                opacity: 0.75;
            }

            80%,
            100% {
                transform: scale(2.6);
                opacity: 0;
            }
        }

        .buc-help__copy {
            display: flex;
            flex-direction: column;
            gap: 0.12rem;
            line-height: 1.15;
            text-align: left;
        }

        .buc-help__eyebrow {
            font-size: 0.68rem !important;
            font-weight: 500 !important;
            letter-spacing: 0.04em;
            color: #ffffff !important;
            opacity: 0.86;
            white-space: nowrap;
        }

        .buc-help__title {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.95rem !important;
            font-weight: 700 !important;
            color: #ffffff !important;
            white-space: nowrap;
        }

        .buc-help__title svg {
            inline-size: 14px;
            block-size: 14px;
            flex-shrink: 0;
            stroke: currentColor;
            color: #ffffff !important;
            transition: transform 200ms ease;
        }

        .buc-help:hover .buc-help__title svg {
            transform: translateX(3px);
        }

        @media (max-width: 520px) {
            .buc-help {
                gap: 0.62rem;
                padding: 0.5rem 0.9rem 0.5rem 0.5rem;
            }

            .buc-help__icon {
                inline-size: 38px;
                block-size: 38px;
            }

            .buc-help__icon svg {
                inline-size: 20px;
                block-size: 20px;
            }

            .buc-help__eyebrow {
                font-size: 0.62rem !important;
            }

            .buc-help__title {
                font-size: 0.86rem !important;
            }
        }

        @media (max-width: 350px) {
            .buc-help {
                gap: 0.5rem;
                padding: 0.45rem 0.8rem 0.45rem 0.45rem;
            }

            .buc-help__eyebrow {
                display: none;
            }
        }

        /* ======================================================================
           FOOTER INSTITUCIONAL (SITIO WEB PÚBLICO)
           ====================================================================== */
        footer.buc-footer {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            width: 100% !important;
            max-width: 100% !important;
            height: auto !important;
            min-height: 0 !important;
            margin-top: auto !important;
            padding: 0 !important;
            text-align: left;
            color: #ebf6ed;
            font-family: 'Poppins', 'Roboto', system-ui, -apple-system, 'Segoe UI', sans-serif !important;
            background-color: #061a0d;
            background-image:
                radial-gradient(60rem 24rem at 8% 0%, rgba(23, 97, 44, 0.55), transparent 60%),
                radial-gradient(46rem 22rem at 96% 6%, rgba(20, 108, 42, 0.42), transparent 62%),
                linear-gradient(155deg, rgba(6, 26, 13, 0.96) 0%, rgba(8, 34, 17, 0.94) 48%, rgba(4, 16, 8, 0.98) 100%),
                url('{{ asset('storage/img/footer.jpg') }}') center / cover no-repeat !important;
            border-top: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow:
                0 -20px 50px -24px rgba(0, 20, 6, 0.55),
                inset 0 1px 0 rgba(255, 255, 255, 0.12);
            box-sizing: border-box;
        }

        footer.buc-footer::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            pointer-events: none;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.045) 1px, transparent 1px);
            background-size: 54px 54px;
            -webkit-mask-image: radial-gradient(120% 90% at 50% 0%, #000 25%, transparent 75%);
            mask-image: radial-gradient(120% 90% at 50% 0%, #000 25%, transparent 75%);
        }

        footer.buc-footer::after {
            content: "";
            position: absolute;
            inset-block-start: 0;
            inset-inline: 0;
            block-size: 3px;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(182, 242, 165, 0.75),
                #17612c 35%,
                #2f9d4f 50%,
                #17612c 65%,
                rgba(182, 242, 165, 0.75),
                transparent
            );
            opacity: 0.9;
            pointer-events: none;
        }

        footer.buc-footer,
        footer.buc-footer * {
            font-family: 'Poppins', 'Roboto', system-ui, -apple-system, 'Segoe UI', sans-serif !important;
        }

        footer.buc-footer a {
            text-decoration: none;
        }

        .buc-footer-inner {
            position: relative;
            inline-size: min(1240px, calc(100% - 2.5rem));
            margin-inline: auto;
            padding-block: clamp(2.5rem, 5vw, 4rem) 1.5rem;
        }

        .buc-footer-cta {
            position: relative;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1.25rem 2rem;
            margin-block-end: clamp(2rem, 4vw, 3rem);
            padding: clamp(1.35rem, 2.6vw, 2rem) clamp(1.35rem, 2.8vw, 2.25rem);
            border-radius: 1.5rem;
            background: linear-gradient(120deg, rgba(255, 255, 255, 0.10), rgba(255, 255, 255, 0.035));
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.22),
                0 24px 48px -28px rgba(0, 12, 4, 0.85);
            -webkit-backdrop-filter: blur(14px) saturate(135%);
            backdrop-filter: blur(14px) saturate(135%);
            overflow: hidden;
        }

        .buc-footer-cta::before {
            content: "";
            position: absolute;
            inset-block: -40%;
            inset-inline-start: -10%;
            inline-size: 18rem;
            background: radial-gradient(circle, rgba(47, 157, 79, 0.28), transparent 65%);
            pointer-events: none;
        }

        .buc-footer-cta__copy {
            position: relative;
            display: grid;
            gap: 0.45rem;
            min-inline-size: 0;
        }

        .buc-footer-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            inline-size: fit-content;
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
            font-size: 0.68rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #d8f6de !important;
            background: rgba(23, 97, 44, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .buc-footer-kicker::before {
            content: "";
            inline-size: 0.4rem;
            block-size: 0.4rem;
            border-radius: 50%;
            background: #b6f2a5;
            box-shadow: 0 0 12px rgba(182, 242, 165, 0.9);
            flex-shrink: 0;
        }

        .buc-footer-cta__title {
            margin: 0;
            max-inline-size: 38rem;
            font-size: clamp(1.15rem, 1.8vw, 1.55rem);
            font-weight: 600;
            line-height: 1.3;
            color: #ffffff;
            text-wrap: balance;
        }

        .buc-footer-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            flex-shrink: 0;
            min-block-size: 46px;
            padding: 0.7rem 1.35rem;
            border-radius: 999px;
            background: linear-gradient(135deg, #17612c 0%, #146c2a 100%) !important;
            border: 1px solid rgba(255, 255, 255, 0.32);
            color: #ffffff !important;
            font-size: 0.9rem !important;
            font-weight: 600 !important;
            letter-spacing: 0.01em;
            text-decoration: none !important;
            box-shadow:
                0 14px 30px -14px rgba(2, 18, 8, 0.9),
                inset 0 1px 0 rgba(255, 255, 255, 0.25);
            transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
        }

        .buc-footer-btn > span,
        .buc-footer-btn svg {
            color: #ffffff !important;
        }

        .buc-footer-btn > span {
            font-size: inherit !important;
            font-weight: inherit !important;
        }

        .buc-footer-btn svg {
            inline-size: 16px;
            block-size: 16px;
            flex-shrink: 0;
            stroke: currentColor;
            transition: transform 180ms ease;
        }

        .buc-footer-btn:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 255, 255, 0.55);
            box-shadow:
                0 18px 34px -14px rgba(2, 18, 8, 0.95),
                0 0 0 4px rgba(23, 97, 44, 0.32),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
        }

        .buc-footer-btn:hover svg {
            transform: translateX(3px);
        }

        .buc-footer-btn:focus-visible {
            outline: 3px solid #ffffff;
            outline-offset: 3px;
        }

        .buc-footer-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(0, 1.15fr) minmax(0, 0.85fr) minmax(0, 0.95fr);
            gap: clamp(1.75rem, 3.6vw, 3.25rem);
            align-items: start;
        }

        .buc-footer-col {
            min-inline-size: 0;
        }

        .buc-footer-logo {
            display: block;
            inline-size: clamp(7.25rem, 10vw, 8.75rem);
            max-inline-size: 100%;
            block-size: auto;
            margin: 0 0 1.1rem;
            filter: drop-shadow(0 8px 18px rgba(0, 12, 4, 0.35));
        }

        .buc-footer-title {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            margin: 0 0 1.05rem;
            padding: 0 0 0.65rem;
            font-size: 0.78rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.13em;
            text-transform: uppercase;
            color: #ffffff !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .buc-footer-title::before {
            content: "";
            inline-size: 0.42rem;
            block-size: 0.42rem;
            border-radius: 50%;
            background: #b6f2a5;
            box-shadow: 0 0 10px rgba(182, 242, 165, 0.8);
            flex-shrink: 0;
        }

        .buc-footer-text {
            margin: 0 0 0.85rem;
            font-size: 0.86rem;
            line-height: 1.7;
            color: rgba(231, 245, 234, 0.76);
            text-wrap: pretty;
        }

        .buc-footer-text strong {
            display: inline-block;
            margin-block-end: 0.15rem;
            color: #ffffff;
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        .buc-footer-contact-list {
            display: grid;
            gap: 1rem;
        }

        .buc-footer-contact {
            display: grid;
            grid-template-columns: 2.25rem minmax(0, 1fr);
            gap: 0.8rem;
            align-items: start;
        }

        .buc-footer-contact-icon {
            display: grid;
            place-items: center;
            inline-size: 2.25rem;
            block-size: 2.25rem;
            border-radius: 0.8rem;
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14);
            color: #b6f2a5 !important;
        }

        .buc-footer-contact-icon svg {
            inline-size: 1.05rem;
            block-size: 1.05rem;
            stroke: currentColor;
            color: #b6f2a5 !important;
        }

        .buc-footer-contact .buc-footer-text {
            margin: 0;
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
            display: flex;
            align-items: center;
            gap: 0.6rem;
            min-block-size: 38px;
            margin-inline-start: -0.55rem;
            padding: 0.25rem 0.55rem;
            border-radius: 0.65rem;
            color: rgba(231, 245, 234, 0.82) !important;
            font-size: 0.86rem !important;
            font-weight: 500 !important;
            text-decoration: none !important;
            transition: color 170ms ease, background-color 170ms ease, transform 170ms ease;
        }

        .buc-footer-links a:hover {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.07);
            transform: translateX(3px);
        }

        .buc-footer-links .buc-ft-arrow {
            display: inline-grid;
            place-items: center;
            flex-shrink: 0;
            inline-size: 1.25rem;
            block-size: 1.25rem;
            border-radius: 50%;
            background: rgba(23, 97, 44, 0.55);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: #dff7e3 !important;
            font-size: 0.78rem !important;
            font-weight: 600 !important;
            line-height: 1;
            transition: background-color 170ms ease, color 170ms ease, transform 170ms ease;
        }

        .buc-footer-links a:hover .buc-ft-arrow {
            background: #17612c;
            color: #ffffff !important;
            transform: translateX(2px);
        }

        .buc-footer-social {
            display: grid;
            grid-template-columns: repeat(3, max-content);
            gap: 0.65rem;
            margin-block-start: 0.25rem;
        }

        .buc-social-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            inline-size: 44px;
            block-size: 44px;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.16),
                0 10px 24px -16px rgba(0, 10, 4, 0.7);
            text-decoration: none !important;
            transition: transform 180ms ease, background-color 180ms ease, border-color 180ms ease, box-shadow 180ms ease;
        }

        .buc-social-pill:hover {
            transform: translateY(-3px);
            background: rgba(23, 97, 44, 0.85);
            border-color: rgba(255, 255, 255, 0.38);
            box-shadow:
                0 14px 26px -14px rgba(0, 12, 4, 0.9),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        .buc-social-pill img {
            display: block;
            inline-size: 22px !important;
            block-size: 22px !important;
            max-inline-size: 22px !important;
            max-block-size: 22px !important;
            object-fit: contain;
        }

        .buc-footer :is(a, button):focus-visible {
            outline: 3px solid #ffffff;
            outline-offset: 3px;
        }

        .buc-footer-bottom {
            margin-block-start: clamp(2.25rem, 4vw, 3.25rem);
            padding-block-start: 1.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.65rem 1.25rem;
            font-size: 0.78rem;
            color: rgba(231, 245, 234, 0.62);
        }

        .buc-footer-bottom > span {
            font-size: inherit !important;
            font-weight: 400 !important;
            color: inherit !important;
        }

        .buc-footer-bottom__right {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.85rem;
        }

        .buc-footer-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.32rem 0.7rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: rgba(231, 245, 234, 0.78) !important;
            font-size: 0.72rem !important;
            font-weight: 500 !important;
            letter-spacing: 0.04em;
        }

        .buc-footer-top-link {
            display: inline-grid;
            place-items: center;
            inline-size: 34px;
            block-size: 34px;
            padding: 0;
            border-radius: 50%;
            color: #ffffff !important;
            background: #17612c !important;
            border: 1px solid rgba(255, 255, 255, 0.18);
            cursor: pointer;
            text-decoration: none !important;
            transition: transform 180ms ease, background-color 180ms ease, border-color 180ms ease;
        }

        .buc-footer-top-link:hover {
            transform: translateY(-3px);
            background: #146c2a !important;
            border-color: rgba(255, 255, 255, 0.4);
        }

        .buc-footer-top-link svg {
            inline-size: 15px;
            block-size: 15px;
            stroke: currentColor;
            color: #ffffff !important;
        }

        @media (max-width: 1080px) {
            .buc-footer-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 2.25rem 2rem;
            }

            .buc-footer-col--brand {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 680px) {
            .buc-footer-inner {
                inline-size: min(100% - 2rem, 1240px);
                padding-block: 2.25rem 1.35rem;
            }

            .buc-footer-cta {
                align-items: flex-start;
                padding: 1.25rem;
                border-radius: 1.25rem;
            }

            .buc-footer-cta__title {
                font-size: 1.08rem;
            }

            .buc-footer-btn {
                inline-size: 100%;
            }

            .buc-footer-grid {
                grid-template-columns: 1fr;
                gap: 1.9rem;
            }

            .buc-footer-social {
                grid-template-columns: repeat(auto-fit, minmax(44px, max-content));
            }

            .buc-footer-bottom {
                align-items: flex-start;
            }
        }

        @media (max-width: 380px) {
            .buc-footer-cta {
                padding: 1.05rem;
            }

            .buc-footer-social {
                gap: 0.5rem;
            }

            .buc-social-pill {
                inline-size: 40px;
                block-size: 40px;
            }
        }

        @media (prefers-reduced-transparency: reduce) {
            .buc-header,
            .buc-menu,
            .buc-header.is-wide .buc-submenu,
            .buc-footer-cta {
                -webkit-backdrop-filter: none !important;
                backdrop-filter: none !important;
            }

            .buc-header {
                background: #143a1c;
            }

            .buc-menu,
            .buc-header.is-wide .buc-submenu {
                background: #103017;
            }

            .buc-footer-cta {
                background: rgba(10, 38, 20, 0.94);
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
            .buc-help,
            .buc-help::before,
            .buc-help__icon,
            .buc-help__title svg,
            .buc-help__pulse::after,
            .buc-footer-btn,
            .buc-footer-btn svg,
            .buc-footer-links a,
            .buc-footer-links .buc-ft-arrow,
            .buc-social-pill,
            .buc-footer-top-link {
                transition: none !important;
                animation: none !important;
            }
        }

        @media (forced-colors: active) {
            .buc-header,
            .buc-menu,
            .buc-header.is-wide .buc-submenu,
            footer.buc-footer,
            .buc-help,
            .buc-footer-btn {
                background: Canvas !important;
                color: CanvasText !important;
                border: 2px solid CanvasText !important;
            }

            .buc-header :is(a, button):focus-visible,
            .buc-footer :is(a, button):focus-visible,
            .buc-help:focus-visible {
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
                        <span>PQRS</span>
                        <svg class="buc-chevron" aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </button>
                    <ul id="buc-sub-pqrs" class="buc-submenu">
                        <li><a href="{{ route('pqrs') }}" class="buc-submenu-link" @if(request()->routeIs('pqrs', 'formpqrs', 'consultaPqrs')) aria-current="page" @endif>PQRS</a></li>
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

<a class="buc-help" href="https://wa.me/573228927397" target="_blank" rel="noopener noreferrer" aria-label="¿Necesitas ayuda? Escríbenos por WhatsApp">
    <span class="buc-help__icon" aria-hidden="true">
        <svg viewBox="0 0 448 512" focusable="false" role="presentation">
            <path fill="currentColor" d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
        </svg>
        <span class="buc-help__pulse" aria-hidden="true"></span>
    </span>
    <span class="buc-help__copy">
        <span class="buc-help__eyebrow">¿Necesitas ayuda?</span>
        <span class="buc-help__title">
            Escríbenos
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12h14" />
                <path d="m13 6 6 6-6 6" />
            </svg>
        </span>
    </span>
</a>

<footer class="buc-footer">
    <div class="buc-footer-inner">
        <div class="buc-footer-cta">
            <div class="buc-footer-cta__copy">
                <span class="buc-footer-kicker">Atención institucional</span>
                <p class="buc-footer-cta__title">¿Tienes una consulta, sugerencia o solicitud? Nuestro equipo está listo para ayudarte.</p>
            </div>
            <a class="buc-footer-btn" href="{{ route('formContacto') }}">
                <span>Contáctanos</span>
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14" />
                    <path d="m13 6 6 6-6 6" />
                </svg>
            </a>
        </div>

        <div class="buc-footer-grid">
            <div class="buc-footer-col buc-footer-col--brand">
                <img src="{{ asset('storage/img/logo.png') }}" alt="Palmas Oleaginosas Bucarelia S.A.S." class="buc-footer-logo">
                <h2 class="buc-footer-title">Acerca de Nosotros</h2>
                <p class="buc-footer-text">
                    Impulsamos prácticas sostenibles en todas nuestras operaciones,
                    comprometidos con el bienestar de las comunidades locales y con el medio ambiente.
                </p>
            </div>

            <div class="buc-footer-col">
                <h2 class="buc-footer-title">Contáctanos</h2>
                <div class="buc-footer-contact-list">
                    <div class="buc-footer-contact">
                        <span class="buc-footer-contact-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" />
                                <circle cx="12" cy="10" r="2.6" />
                            </svg>
                        </span>
                        <p class="buc-footer-text">
                            <strong>Sede Administrativa:</strong><br>
                            Calle 20 # 29 - 71 Barrio San Alonso<br>
                            Bucaramanga, Santander
                        </p>
                    </div>
                    <div class="buc-footer-contact">
                        <span class="buc-footer-contact-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" />
                                <circle cx="12" cy="10" r="2.6" />
                            </svg>
                        </span>
                        <p class="buc-footer-text">
                            <strong>Plantación y Planta Extractora:</strong><br>
                            Corregimiento El Pedral<br>
                            Puerto Wilches, Santander
                        </p>
                    </div>
                </div>
            </div>

            <div class="buc-footer-col">
                <h2 class="buc-footer-title">Enlaces Rápidos</h2>
                <ul class="buc-footer-links">
                    <li><a href="{{ route('ini') }}"><span class="buc-ft-arrow" aria-hidden="true">›</span> Inicio</a></li>
                    <li><a href="{{ route('noticias') }}"><span class="buc-ft-arrow" aria-hidden="true">›</span> Noticias</a></li>
                    <li><a href="{{ route('pqrs') }}"><span class="buc-ft-arrow" aria-hidden="true">›</span> PQRS</a></li>
                    <li><a href="{{ route('formContacto') }}"><span class="buc-ft-arrow" aria-hidden="true">›</span> Contáctenos</a></li>
                    <li><a href="{{ route('vacantes.public') }}"><span class="buc-ft-arrow" aria-hidden="true">›</span> Trabaje con Nosotros</a></li>
                </ul>
            </div>

            <div class="buc-footer-col">
                <h2 class="buc-footer-title">Síguenos</h2>
                <p class="buc-footer-text">Conéctate con nuestras novedades y canales oficiales.</p>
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
            <div class="buc-footer-bottom__right">
                <span class="buc-footer-tag">Sitio Web Corporativo</span>
                <button
                    type="button"
                    class="buc-footer-top-link"
                    aria-label="Volver arriba"
                    title="Volver arriba"
                    onclick="window.scrollTo({ top: 0, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });"
                >
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 19V5" />
                        <path d="m6 11 6-6 6 6" />
                    </svg>
                </button>
            </div>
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
