@extends('layouts.admin')

@section('meta_description', 'Configuración segura del servidor SMTP, almacenamiento cifrado de MAIL_PASSWORD y guía paso a paso de Google App Password.')
@section('titulo', 'Correo y SMTP')

@section('ContainerGlobal')
<style>
    .mail-page {
        max-width: 1360px;
        margin: 0 auto;
        display: grid;
        gap: 1.25rem;
    }

    .mail-hero {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.45rem 1.7rem;
        border-radius: 1.25rem;
        background: linear-gradient(135deg, #0f3a18 0%, #1c6830 58%, #123d1b 100%);
        color: #ffffff;
        box-shadow: 0 18px 36px -22px rgba(7, 30, 12, 0.55);
    }

    .mail-hero h1 {
        margin: 0;
        color: #ffffff;
        font-size: clamp(1.38rem, 1.1rem + 0.95vw, 1.88rem);
        font-weight: 750;
        letter-spacing: -0.025em;
        line-height: 1.2;
    }

    .mail-hero p {
        margin: 0.4rem 0 0;
        color: rgba(235, 248, 237, 0.9);
        font-size: 0.95rem;
        max-width: 68ch;
    }

    .mail-hero-meta {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.45rem;
    }

    .mail-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.48rem 0.92rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        font-size: 0.84rem;
        font-weight: 650;
        white-space: nowrap;
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
    }

    .mail-status-pill--ok {
        background: rgba(34, 197, 94, 0.22);
        border-color: rgba(134, 239, 172, 0.45);
    }

    .mail-status-pill--warn {
        background: rgba(245, 158, 11, 0.24);
        border-color: rgba(253, 230, 138, 0.48);
    }

    .mail-status-pill--danger {
        background: rgba(239, 68, 68, 0.26);
        border-color: rgba(252, 165, 165, 0.52);
    }

    .mail-audit-text {
        font-size: 0.8rem;
        color: rgba(235, 248, 237, 0.8);
    }

    .mail-banner {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 0.95rem 1.15rem;
        border-radius: 0.95rem;
        font-size: 0.92rem;
        line-height: 1.5;
    }

    .mail-banner--warning {
        background: #fffbeb;
        border: 1px solid #fcd34d;
        color: #78350f;
    }

    .mail-banner--info {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1e3a8a;
    }

    .mail-banner--danger {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #7f1d1d;
    }

    .mail-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.12fr) minmax(0, 0.98fr);
        gap: 1.25rem;
        align-items: start;
    }

    .mail-stack {
        display: grid;
        gap: 1.25rem;
        min-width: 0;
    }

    .mail-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.15rem;
        padding: 1.45rem 1.55rem;
        box-shadow: 0 10px 28px -22px rgba(15, 23, 42, 0.35);
    }

    .mail-card-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 0.75rem;
        padding-bottom: 1rem;
        margin-bottom: 1.15rem;
        border-bottom: 1px solid #edf2f7;
    }

    .mail-card-title {
        margin: 0;
        font-size: 1.12rem;
        font-weight: 700;
        color: #0f3a18;
    }

    .mail-card-desc {
        margin: 0.25rem 0 0;
        font-size: 0.88rem;
        color: #475569;
    }

    .mail-presets {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.55rem;
        margin-bottom: 1.1rem;
        padding: 0.75rem 0.9rem;
        border-radius: 0.85rem;
        background: #f6fbf7;
        border: 1px solid #dcecdf;
    }

    .mail-presets-label {
        font-size: 0.82rem;
        font-weight: 650;
        color: #164e24;
        margin-right: 0.2rem;
    }

    .mail-preset-btn {
        appearance: none;
        border: 1px solid #b6d7bd;
        background: #ffffff;
        color: #144a21;
        border-radius: 999px;
        padding: 0.42rem 0.85rem;
        min-block-size: 36px;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.16s ease, border-color 0.16s ease, transform 0.12s ease;
    }

    .mail-preset-btn:hover {
        background: #eaf6ec;
        border-color: #1c6830;
    }

    .mail-preset-btn:focus-visible {
        outline: 2px solid #1c6830;
        outline-offset: 2px;
    }

    .mail-preset-status {
        flex-basis: 100%;
        font-size: 0.8rem;
        color: #166534;
        min-height: 1.1em;
    }

    .mail-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .mail-field {
        display: flex;
        flex-direction: column;
        gap: 0.35rem;
        min-width: 0;
    }

    .mail-field--full {
        grid-column: 1 / -1;
    }

    .mail-label {
        font-size: 0.88rem;
        font-weight: 650;
        color: #1e293b;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .mail-req {
        color: #b91c1c;
        font-weight: 700;
    }

    .mail-env-tag {
        margin-left: auto;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 0.74rem;
        color: #475569;
        background: #f1f5f9;
        border-radius: 0.35rem;
        padding: 0.12rem 0.4rem;
    }

    .mail-input,
    .mail-select {
        width: 100%;
        min-block-size: 42px;
        padding: 0.55rem 0.8rem;
        border: 1px solid #cbd5e1;
        border-radius: 0.65rem;
        background: #ffffff;
        color: #0f172a;
        font-size: 0.93rem;
        transition: border-color 0.16s ease, box-shadow 0.16s ease;
    }

    .mail-input:focus,
    .mail-select:focus {
        outline: none;
        border-color: #1c6830;
        box-shadow: 0 0 0 3px rgba(28, 104, 48, 0.16);
    }

    .mail-input:disabled,
    .mail-select:disabled {
        background: #f8fafc;
        color: #64748b;
        cursor: not-allowed;
    }

    .mail-input.is-touched:invalid,
    .mail-input[aria-invalid="true"] {
        border-color: #dc2626;
    }

    .mail-password-wrap {
        position: relative;
        display: flex;
        align-items: stretch;
    }

    .mail-password-wrap .mail-input {
        padding-right: 3.1rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    }

    .mail-toggle-pw {
        position: absolute;
        top: 2px;
        right: 2px;
        bottom: 2px;
        min-inline-size: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 0.55rem;
        background: transparent;
        color: #475569;
        cursor: pointer;
    }

    .mail-toggle-pw:hover {
        background: #f1f5f9;
        color: #0f3a18;
    }

    .mail-toggle-pw:focus-visible {
        outline: 2px solid #1c6830;
        outline-offset: -1px;
    }

    .mail-hint {
        font-size: 0.81rem;
        color: #475569;
        line-height: 1.45;
    }

    .mail-error {
        font-size: 0.82rem;
        color: #b91c1c;
        font-weight: 600;
    }

    .mail-actions {
        margin-top: 1.25rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding-top: 1rem;
        border-top: 1px solid #edf2f7;
    }

    .mail-btn-primary {
        appearance: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        min-block-size: 44px;
        padding: 0.6rem 1.25rem;
        border: 0;
        border-radius: 0.72rem;
        background: #14532d;
        color: #ffffff;
        font-size: 0.93rem;
        font-weight: 650;
        cursor: pointer;
        transition: background-color 0.16s ease, transform 0.12s ease;
    }

    .mail-btn-primary:hover:not(:disabled) {
        background: #0f3a18;
    }

    .mail-btn-primary:focus-visible {
        outline: 2px solid #14532d;
        outline-offset: 2px;
    }

    .mail-btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .mail-test-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: flex-end;
    }

    .mail-test-row .mail-field {
        flex: 1 1 240px;
    }

    .mail-steps {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 1rem;
        counter-reset: guide-step;
    }

    .mail-step {
        counter-increment: guide-step;
        position: relative;
        padding: 0.95rem 1rem 0.95rem 3.15rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.9rem;
        background: #f8fafc;
    }

    .mail-step::before {
        content: counter(guide-step);
        position: absolute;
        left: 0.9rem;
        top: 0.95rem;
        width: 1.7rem;
        height: 1.7rem;
        border-radius: 999px;
        background: #14532d;
        color: #ffffff;
        font-size: 0.85rem;
        font-weight: 700;
        display: grid;
        place-items: center;
    }

    .mail-step h3 {
        margin: 0 0 0.35rem;
        font-size: 0.96rem;
        font-weight: 700;
        color: #0f172a;
    }

    .mail-step p,
    .mail-step li {
        margin: 0;
        font-size: 0.86rem;
        color: #334155;
        line-height: 1.5;
    }

    .mail-step ul {
        margin: 0.45rem 0 0;
        padding-left: 1.15rem;
        display: grid;
        gap: 0.3rem;
    }

    .mail-step a {
        color: #14532d;
        font-weight: 650;
        text-decoration: underline;
        text-underline-offset: 2px;
    }

    .mail-copy-box {
        margin-top: 1.15rem;
        padding: 1rem;
        border-radius: 0.9rem;
        border: 1px solid #dcecdf;
        background: #f5fbf6;
        display: grid;
        gap: 0.65rem;
    }

    .mail-copy-title {
        font-size: 0.86rem;
        font-weight: 700;
        color: #0f3a18;
        margin: 0;
    }

    .mail-copy-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.45rem 0.65rem;
        border-radius: 0.65rem;
        background: #ffffff;
        border: 1px solid #d5e5d8;
    }

    .mail-copy-label {
        font-size: 0.8rem;
        color: #475569;
        display: block;
    }

    .mail-copy-value {
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 0.84rem;
        color: #0f172a;
        word-break: break-all;
    }

    .mail-copy-control {
        position: relative;
        flex-shrink: 0;
    }

    .mail-copy-btn {
        appearance: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        min-inline-size: 40px;
        min-block-size: 36px;
        padding: 0.35rem 0.7rem;
        border-radius: 0.55rem;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
    }

    .mail-copy-btn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .mail-copy-btn:focus-visible {
        outline: 2px solid #14532d;
        outline-offset: 2px;
    }

    .mail-copy-tip {
        position: absolute;
        right: 0;
        bottom: calc(100% + 6px);
        padding: 0.25rem 0.55rem;
        border-radius: 0.4rem;
        background: #0f172a;
        color: #ffffff;
        font-size: 0.75rem;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.15s ease;
    }

    .mail-copy-tip.is-visible {
        opacity: 1;
    }

    .mail-faq-list {
        display: grid;
        gap: 0.6rem;
    }

    .mail-faq-item {
        border: 1px solid #e2e8f0;
        border-radius: 0.78rem;
        padding: 0.72rem 0.9rem;
        background: #ffffff;
    }

    .mail-faq-item summary {
        font-size: 0.88rem;
        font-weight: 650;
        color: #0f172a;
        cursor: pointer;
        list-style-position: inside;
    }

    .mail-faq-item p {
        margin: 0.55rem 0 0;
        font-size: 0.84rem;
        color: #475569;
        line-height: 1.5;
    }

    @media (max-width: 992px) {
        .mail-grid {
            grid-template-columns: 1fr;
        }

        .mail-hero-meta {
            align-items: flex-start;
        }
    }

    @media (max-width: 640px) {
        .mail-form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="mail-page">
    <section class="mail-hero" aria-labelledby="mail-page-title">
        <div>
            <h1 id="mail-page-title">Configuración de Correo y SMTP</h1>
            <p>
                Administra la conexión de correo institucional y guarda <code>MAIL_PASSWORD</code> cifrada en base de datos
                sin exponer credenciales en el archivo <code>.env</code>.
            </p>
        </div>
        <div class="mail-hero-meta">
            @if (!$tableReady)
                <span class="mail-status-pill mail-status-pill--warn">Migración pendiente</span>
            @elseif ($hasUndecryptablePassword)
                <span class="mail-status-pill mail-status-pill--danger">Reingresa la contraseña (APP_KEY cambió)</span>
            @elseif ($hasDbPassword)
                <span class="mail-status-pill mail-status-pill--ok">Contraseña cifrada activa en BD</span>
            @elseif ($hasEnvPassword)
                <span class="mail-status-pill mail-status-pill--warn">Usando respaldo temporal de .env</span>
            @else
                <span class="mail-status-pill mail-status-pill--warn">Pendiente configurar contraseña</span>
            @endif

            @if ($setting?->updated_at)
                <span class="mail-audit-text">
                    Última actualización: {{ $setting->updated_at->format('d/m/Y H:i') }}
                    @if ($setting->updatedByUser)
                        por {{ $setting->updatedByUser->name }}
                    @endif
                </span>
            @endif
        </div>
    </section>

    @if (!$tableReady)
        <div class="mail-banner mail-banner--warning" role="alert">
            <div>
                <strong>Tabla pendiente por migrar:</strong> La tabla <code>mail_settings</code> todavía no existe en la base de datos.
                Ejecuta <code>php artisan migrate</code> en el servidor antes de guardar los parámetros SMTP o asignar permisos por rol.
            </div>
        </div>
    @endif

    @if ($hasUndecryptablePassword)
        <div class="mail-banner mail-banner--danger" role="alert">
            <div>
                <strong>No se pudo descifrar la contraseña almacenada:</strong> Parece que cambió la llave <code>APP_KEY</code> de la aplicación.
                Pega nuevamente la contraseña de aplicación de Google y guarda el formulario para re-cifrarla.
            </div>
        </div>
    @endif

    @if (!$canManage)
        <div class="mail-banner mail-banner--info" role="status">
            <div>
                <strong>Modo de solo lectura:</strong> Tu usuario cuenta con el permiso de consulta (<code>mail.view</code>).
                Para modificar la contraseña SMTP o enviar correos de prueba solicita el permiso <code>mail.manage</code> en <strong>Administrar roles</strong>.
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="mail-banner mail-banner--danger" role="alert">
            <div>
                <strong>Revisa los campos señalados:</strong>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="mail-grid">
        <div class="mail-stack">
            <section class="mail-card" aria-labelledby="smtp-form-title">
                <header class="mail-card-head">
                    <div>
                        <h2 id="smtp-form-title" class="mail-card-title">Parámetros del servidor SMTP</h2>
                        <p class="mail-card-desc">
                            Estos valores sobrescriben automáticamente la configuración del archivo <code>.env</code> al iniciar Laravel.
                        </p>
                    </div>
                </header>

                @if ($canManage)
                    <div class="mail-presets" aria-label="Ajustes rápidos para Google SMTP">
                        <span class="mail-presets-label">Ajuste rápido Google:</span>
                        <button
                            type="button"
                            class="mail-preset-btn"
                            data-preset-host="smtp.gmail.com"
                            data-preset-port="465"
                            data-preset-encryption="ssl"
                        >
                            Puerto 465 (SSL/SMTPS)
                        </button>
                        <button
                            type="button"
                            class="mail-preset-btn"
                            data-preset-host="smtp.gmail.com"
                            data-preset-port="587"
                            data-preset-encryption="tls"
                        >
                            Puerto 587 (TLS/STARTTLS)
                        </button>
                        <span id="mail-preset-status" class="mail-preset-status" role="status" aria-live="polite"></span>
                    </div>
                @endif

                <form method="POST" action="{{ route('mail_settings.update') }}" id="mail-settings-form" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mail-form-grid">
                        <div class="mail-field">
                            <label for="mail_mailer" class="mail-label">
                                Controlador <span class="mail-req" aria-hidden="true">*</span>
                                <span class="mail-env-tag">MAIL_MAILER</span>
                            </label>
                            <select
                                id="mail_mailer"
                                name="mailer"
                                class="mail-select"
                                @disabled(!$canManage || !$tableReady)
                                required
                            >
                                <option value="smtp" @selected(old('mailer', $effective['mailer']) === 'smtp')>SMTP</option>
                            </select>
                        </div>

                        <div class="mail-field">
                            <label for="mail_host" class="mail-label">
                                Servidor SMTP <span class="mail-req" aria-hidden="true">*</span>
                                <span class="mail-env-tag">MAIL_HOST</span>
                            </label>
                            <input
                                id="mail_host"
                                name="host"
                                type="text"
                                class="mail-input"
                                value="{{ old('host', $effective['host']) }}"
                                placeholder="smtp.gmail.com"
                                autocomplete="off"
                                @disabled(!$canManage || !$tableReady)
                                @error('host') aria-invalid="true" @enderror
                                required
                            >
                            @error('host')
                                <span class="mail-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mail-field">
                            <label for="mail_port" class="mail-label">
                                Puerto <span class="mail-req" aria-hidden="true">*</span>
                                <span class="mail-env-tag">MAIL_PORT</span>
                            </label>
                            <input
                                id="mail_port"
                                name="port"
                                type="number"
                                inputmode="numeric"
                                min="1"
                                max="65535"
                                class="mail-input"
                                value="{{ old('port', $effective['port']) }}"
                                placeholder="465"
                                @disabled(!$canManage || !$tableReady)
                                @error('port') aria-invalid="true" @enderror
                                required
                            >
                            @error('port')
                                <span class="mail-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mail-field">
                            <label for="mail_encryption" class="mail-label">
                                Cifrado <span class="mail-req" aria-hidden="true">*</span>
                                <span class="mail-env-tag">MAIL_ENCRYPTION</span>
                            </label>
                            <select
                                id="mail_encryption"
                                name="encryption"
                                class="mail-select"
                                @disabled(!$canManage || !$tableReady)
                                required
                            >
                                <option value="tls" @selected(old('encryption', $effective['encryption']) === 'tls')>TLS / STARTTLS (recomendado puerto 587 o 465)</option>
                                <option value="ssl" @selected(old('encryption', $effective['encryption']) === 'ssl')>SSL / SMTPS implícito (puerto 465)</option>
                                <option value="none" @selected(old('encryption', $effective['encryption']) === 'none')>Sin cifrado</option>
                            </select>
                            @error('encryption')
                                <span class="mail-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mail-field mail-field--full">
                            <label for="mail_username" class="mail-label">
                                Usuario / Correo autenticado <span class="mail-req" aria-hidden="true">*</span>
                                <span class="mail-env-tag">MAIL_USERNAME</span>
                            </label>
                            <input
                                id="mail_username"
                                name="username"
                                type="text"
                                class="mail-input"
                                value="{{ old('username', $effective['username']) }}"
                                placeholder="pqrs@bucarelia.com.co"
                                autocomplete="username"
                                @disabled(!$canManage || !$tableReady)
                                @error('username') aria-invalid="true" @enderror
                                required
                            >
                            @error('username')
                                <span class="mail-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mail-field mail-field--full">
                            <label for="mail_password" class="mail-label">
                                Contraseña de aplicación SMTP
                                @if (!$hasDbPassword)
                                    <span class="mail-req" aria-hidden="true">*</span>
                                @endif
                                <span class="mail-env-tag">MAIL_PASSWORD (Cifrada)</span>
                            </label>
                            <div class="mail-password-wrap">
                                <input
                                    id="mail_password"
                                    name="password"
                                    type="password"
                                    class="mail-input"
                                    value=""
                                    placeholder="{{ $hasDbPassword ? '•••••••••••••••• (guardada y cifrada en BD)' : 'Ej: abcd efgh ijkl mnop' }}"
                                    autocomplete="new-password"
                                    aria-describedby="mail_password_hint"
                                    @disabled(!$canManage || !$tableReady)
                                    @error('password') aria-invalid="true" @enderror
                                    @if (!$hasDbPassword) required @endif
                                >
                                @if ($canManage && $tableReady)
                                    <button
                                        type="button"
                                        id="toggle-mail-password"
                                        class="mail-toggle-pw"
                                        aria-label="Mostrar contraseña escrita"
                                        aria-pressed="false"
                                        title="Mostrar u ocultar lo que escribes"
                                    >
                                        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </button>
                                @endif
                            </div>
                            <span id="mail_password_hint" class="mail-hint">
                                @if ($hasDbPassword)
                                    Ya existe una contraseña cifrada en base de datos. Déjala vacía para conservarla o pega una nueva contraseña de aplicación de 16 caracteres para reemplazarla.
                                @else
                                    Pega la contraseña de aplicación de 16 caracteres generada en Google (con o sin espacios; el sistema normaliza el formato antes de cifrarla).
                                @endif
                            </span>
                            @error('password')
                                <span class="mail-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mail-field">
                            <label for="mail_from_address" class="mail-label">
                                Correo remitente <span class="mail-req" aria-hidden="true">*</span>
                                <span class="mail-env-tag">MAIL_FROM_ADDRESS</span>
                            </label>
                            <input
                                id="mail_from_address"
                                name="from_address"
                                type="email"
                                class="mail-input"
                                value="{{ old('from_address', $effective['from_address']) }}"
                                placeholder="pqrs@bucarelia.com.co"
                                @disabled(!$canManage || !$tableReady)
                                @error('from_address') aria-invalid="true" @enderror
                                required
                            >
                            @error('from_address')
                                <span class="mail-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mail-field">
                            <label for="mail_from_name" class="mail-label">
                                Nombre visible del remitente <span class="mail-req" aria-hidden="true">*</span>
                                <span class="mail-env-tag">MAIL_FROM_NAME</span>
                            </label>
                            <input
                                id="mail_from_name"
                                name="from_name"
                                type="text"
                                class="mail-input"
                                value="{{ old('from_name', $effective['from_name']) }}"
                                placeholder="Bucarelia PQRS"
                                @disabled(!$canManage || !$tableReady)
                                @error('from_name') aria-invalid="true" @enderror
                                required
                            >
                            @error('from_name')
                                <span class="mail-error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    @if ($canManage)
                        <div class="mail-actions">
                            <span class="mail-hint">
                                La contraseña nunca se vuelve a mostrar ni se almacena en <code>.env</code>.
                            </span>
                            <button type="submit" class="mail-btn-primary" @disabled(!$tableReady)>
                                Guardar configuración cifrada
                            </button>
                        </div>
                    @endif
                </form>
            </section>

            @if ($canManage)
                <section class="mail-card" aria-labelledby="smtp-test-title">
                    <header class="mail-card-head">
                        <div>
                            <h2 id="smtp-test-title" class="mail-card-title">Probar envío de correo SMTP</h2>
                            <p class="mail-card-desc">
                                Envía un mensaje real usando la configuración guardada en la base de datos para validar la conexión.
                            </p>
                        </div>
                    </header>

                    <form method="POST" action="{{ route('mail_settings.test') }}" novalidate>
                        @csrf
                        <div class="mail-test-row">
                            <div class="mail-field">
                                <label for="test_email" class="mail-label">
                                    Correo destinatario de prueba <span class="mail-req" aria-hidden="true">*</span>
                                </label>
                                <input
                                    id="test_email"
                                    name="test_email"
                                    type="email"
                                    class="mail-input"
                                    value="{{ old('test_email', auth()->user()?->email) }}"
                                    placeholder="tu-correo@bucarelia.com.co"
                                    @disabled(!$tableReady)
                                    @error('test_email') aria-invalid="true" @enderror
                                    required
                                >
                                @error('test_email')
                                    <span class="mail-error">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="mail-btn-primary" @disabled(!$tableReady)>
                                Enviar correo de prueba
                            </button>
                        </div>
                    </form>
                </section>
            @endif
        </div>

        <aside class="mail-stack" aria-label="Guía paso a paso y ayuda">
            <section class="mail-card" aria-labelledby="guide-title">
                <header class="mail-card-head">
                    <div>
                        <h2 id="guide-title" class="mail-card-title">Cómo obtener MAIL_PASSWORD paso a paso</h2>
                        <p class="mail-card-desc">
                            Guía para cuentas Google / Google Workspace con envío SMTP mediante Contraseña de aplicación.
                        </p>
                    </div>
                </header>

                <ol class="mail-steps">
                    <li class="mail-step">
                        <h3>Inicia sesión y activa la Verificación en 2 pasos</h3>
                        <p>
                            Abre la cuenta emisora (por ejemplo <code>pqrs@bucarelia.com.co</code>) y entra a
                            <a href="https://myaccount.google.com/security" target="_blank" rel="noopener noreferrer">Seguridad de la cuenta de Google</a>.
                        </p>
                        <ul>
                            <li>Activa la <strong>Verificación en 2 pasos</strong> (<em>2-Step Verification</em>), requisito obligatorio para generar claves de aplicación.</li>
                            <li>En Google Workspace, verifica en la consola de administración que la organización permita el uso de verificación en 2 pasos.</li>
                        </ul>
                    </li>

                    <li class="mail-step">
                        <h3>Crea una Contraseña de aplicación</h3>
                        <p>
                            Ingresa directamente al panel de
                            <a href="https://myaccount.google.com/apppasswords" target="_blank" rel="noopener noreferrer">Contraseñas de aplicaciones</a>.
                        </p>
                        <ul>
                            <li>Escribe un nombre descriptivo como <strong>Portal Web Bucarelia</strong> y presiona <strong>Crear</strong>.</li>
                            <li>Google generará un código único de <strong>16 letras</strong> en 4 bloques. Cópialo de inmediato, ya que no vuelve a mostrarse.</li>
                        </ul>
                    </li>

                    <li class="mail-step">
                        <h3>Regístrala en este módulo (se guarda cifrada en BD)</h3>
                        <p>
                            Pega el código de 16 caracteres en el campo <strong>Contraseña de aplicación SMTP</strong> del formulario izquierdo y haz clic en
                            <strong>Guardar configuración cifrada</strong>. El sistema elimina cualquier dependencia de <code>MAIL_PASSWORD</code> en <code>.env</code>.
                        </p>
                    </li>

                    <li class="mail-step">
                        <h3>Prueba el envío y controla permisos por rol</h3>
                        <p>
                            Usa el bloque <strong>Probar envío de correo SMTP</strong> para validar la entrega. Luego puedes ir a
                            <strong>Usuarios y Roles -> Administrar roles</strong> y otorgar <code>mail.view</code> (consulta) o <code>mail.manage</code> (edición y pruebas) solo a los roles autorizados.
                        </p>
                    </li>
                </ol>

                <div class="mail-copy-box">
                    <p class="mail-copy-title">Datos rápidos para copiar</p>

                    <div class="mail-copy-row">
                        <div>
                            <span class="mail-copy-label">Servidor SMTP de Google</span>
                            <code id="copy-smtp-host" class="mail-copy-value">smtp.gmail.com</code>
                        </div>
                        <div class="mail-copy-control">
                            <span class="mail-copy-tip" role="status" aria-live="polite"></span>
                            <button
                                type="button"
                                class="mail-copy-btn"
                                command="--copy"
                                commandfor="copy-smtp-host"
                                aria-label="Copiar servidor SMTP"
                            >
                                Copiar
                            </button>
                        </div>
                    </div>

                    <div class="mail-copy-row">
                        <div>
                            <span class="mail-copy-label">Enlace directo App Passwords</span>
                            <code id="copy-apppasswords-url" class="mail-copy-value">https://myaccount.google.com/apppasswords</code>
                        </div>
                        <div class="mail-copy-control">
                            <span class="mail-copy-tip" role="status" aria-live="polite"></span>
                            <button
                                type="button"
                                class="mail-copy-btn"
                                command="--copy"
                                commandfor="copy-apppasswords-url"
                                aria-label="Copiar enlace de contraseñas de aplicación"
                            >
                                Copiar
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mail-card" aria-labelledby="faq-title">
                <header class="mail-card-head">
                    <div>
                        <h2 id="faq-title" class="mail-card-title">Solución rápida de errores frecuentes</h2>
                    </div>
                </header>

                <div class="mail-faq-list">
                    <details class="mail-faq-item">
                        <summary>Error 535: Username and Password not accepted</summary>
                        <p>
                            Significa que ingresaste la contraseña normal de la cuenta Gmail o que la clave fue revocada.
                            Genera una nueva <strong>Contraseña de aplicación</strong> de 16 caracteres y asegúrate de que el
                            <strong>Usuario SMTP</strong> coincida exactamente con la cuenta donde la generaste.
                        </p>
                    </details>

                    <details class="mail-faq-item">
                        <summary>Connection timed out / no conecta al puerto 465 o 587</summary>
                        <p>
                            Algunos hostings bloquean uno de los puertos salientes. Usa los botones de ajuste rápido en el formulario
                            para alternar entre <strong>465 (SSL)</strong> y <strong>587 (TLS / STARTTLS)</strong> y vuelve a probar.
                        </p>
                    </details>

                    <details class="mail-faq-item">
                        <summary>¿Qué pasa si cambio de rol o necesito restringir este módulo?</summary>
                        <p>
                            El acceso está separado en dos permisos dentro del módulo <strong>Configuración del Sistema</strong>:
                            <code>mail.view</code> para consultar el estado y la guía, y <code>mail.manage</code> para modificar la contraseña y enviar correos de prueba.
                        </p>
                    </details>
                </div>
            </section>
        </aside>
    </div>
</div>

<script>
(() => {
    const form = document.getElementById('mail-settings-form');
    if (form) {
        const inputs = form.querySelectorAll('input, select');
        inputs.forEach((field) => {
            field.addEventListener('blur', () => {
                field.classList.add('is-touched');
            });
        });
    }

    const toggleBtn = document.getElementById('toggle-mail-password');
    const pwInput = document.getElementById('mail_password');
    if (toggleBtn && pwInput) {
        toggleBtn.addEventListener('click', () => {
            const reveal = pwInput.type === 'password';
            pwInput.type = reveal ? 'text' : 'password';
            toggleBtn.setAttribute('aria-pressed', reveal ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', reveal ? 'Ocultar contraseña escrita' : 'Mostrar contraseña escrita');
        });
    }

    const hostInput = document.getElementById('mail_host');
    const portInput = document.getElementById('mail_port');
    const encSelect = document.getElementById('mail_encryption');
    const presetStatus = document.getElementById('mail-preset-status');

    document.querySelectorAll('[data-preset-host]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (hostInput) hostInput.value = btn.dataset.presetHost || '';
            if (portInput) portInput.value = btn.dataset.presetPort || '';
            if (encSelect) encSelect.value = btn.dataset.presetEncryption || 'tls';
            if (presetStatus) {
                presetStatus.textContent = `Aplicado: ${btn.dataset.presetHost} · puerto ${btn.dataset.presetPort} · cifrado ${(btn.dataset.presetEncryption || '').toUpperCase()}.`;
            }
        });
    });

    const handleCopy = async (btn) => {
        const targetId = btn.getAttribute('commandfor');
        const targetEl = targetId ? document.getElementById(targetId) : null;
        if (!targetEl) return;

        const text = (targetEl.textContent || '').trim();
        if (!text) return;

        try {
            await navigator.clipboard.writeText(text);
        } catch {
            const selection = window.getSelection();
            const range = document.createRange();
            range.selectNodeContents(targetEl);
            selection.removeAllRanges();
            selection.addRange(range);
            document.execCommand('copy');
            selection.removeAllRanges();
        }

        const control = btn.closest('.mail-copy-control');
        const tip = control?.querySelector('.mail-copy-tip');
        if (!tip) return;

        clearTimeout(tip._copyTimer);
        const alreadyShown = tip.textContent === 'Copiado';
        tip.textContent = alreadyShown ? 'Copiado\u00A0' : 'Copiado';
        tip.classList.add('is-visible');

        tip._copyTimer = setTimeout(() => {
            tip.classList.remove('is-visible');
            tip.textContent = '';
        }, 2200);
    };

    if ('CommandEvent' in window) {
        document.addEventListener('command', (event) => {
            if (event.command !== '--copy' || !event.source) return;
            handleCopy(event.source);
        });
    } else {
        document.addEventListener('click', (event) => {
            const btn = event.target.closest('button[command="--copy"][commandfor]');
            if (!btn) return;
            handleCopy(btn);
        });
    }
})();
</script>
@endsection
