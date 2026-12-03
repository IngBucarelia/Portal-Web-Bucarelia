<x-guest-layout variant="login">
    <style>
        :root {
            --buc-green-900: #16370a;
            --buc-green-800: #005200;
            --buc-green-700: #26552d;
            --buc-green-600: #087706;
            --buc-green-500: #0eb044;
            --buc-gold-500: #b38c00;
            --buc-ink: #1a241c;
            --buc-muted: #494949;
            --buc-surface: rgba(255, 255, 255, 0.94);
            --buc-surface-soft: #f4f7f8;
            --buc-border: #8da091;
            --buc-error: #b42318;
            --buc-error-bg: #fef3f2;
            --buc-error-border: #fecdca;
            --buc-success: #065f46;
            --buc-success-bg: #ecfdf5;
            --buc-success-border: #a7f3d0;
            --in-oklab: ;
        }

        @supports (background: linear-gradient(in oklab, white, black)) {
            :root {
                --in-oklab: in oklab;
            }
        }

        body {
            font-family: 'Figtree', ui-sans-serif, system-ui, -apple-system, sans-serif;
            color: var(--buc-ink);
            color-scheme: light;
            background-image:
                linear-gradient(
                    135deg var(--in-oklab),
                    rgba(16, 42, 22, 0.56),
                    rgba(0, 52, 16, 0.66)
                ),
                url('{{ asset('storage/img/fondo_intra.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .login-card {
            position: relative;
            width: 100%;
            max-width: 26.5rem;
            background: var(--buc-surface);
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 1.25rem;
            padding: 2.25rem 2rem 1.875rem;
            box-shadow:
                0 24px 48px -16px rgba(10, 32, 16, 0.42),
                0 8px 18px -6px rgba(10, 32, 16, 0.2),
                inset 0 1px 0 rgba(255, 255, 255, 0.85);
            overflow: hidden;
        }

        @supports (backdrop-filter: blur(14px)) {
            .login-card {
                background: rgba(255, 255, 255, 0.91);
                backdrop-filter: blur(14px);
                -webkit-backdrop-filter: blur(14px);
            }
        }

        .login-card::before {
            content: "";
            position: absolute;
            inset-block-start: 0;
            inset-inline: 0;
            height: 4px;
            background: linear-gradient(
                90deg var(--in-oklab),
                var(--buc-green-800),
                var(--buc-green-500),
                var(--buc-gold-500)
            );
        }

        .login-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-block-end: 1.75rem;
        }

        .login-logo {
            width: 144px;
            max-width: 100%;
            height: auto;
            margin-block-end: 1rem;
            filter: drop-shadow(0 2px 6px rgba(0, 40, 0, 0.08));
        }

        .login-title {
            margin: 0;
            font-size: 1.5rem;
            line-height: 1.25;
            font-weight: 600;
            letter-spacing: -0.015em;
            color: var(--buc-green-900);
        }

        .login-subtitle {
            margin: 0.35rem 0 0;
            font-size: 0.9375rem;
            line-height: 1.4;
            color: var(--buc-muted);
        }

        .login-alert {
            display: flex;
            align-items: flex-start;
            gap: 0.625rem;
            padding: 0.75rem 0.875rem;
            border-radius: 0.625rem;
            font-size: 0.875rem;
            line-height: 1.45;
            margin-block-end: 1.25rem;
        }

        .login-alert--error {
            color: var(--buc-error);
            background-color: var(--buc-error-bg);
            border: 1px solid var(--buc-error-border);
        }

        .login-alert--success {
            color: var(--buc-success);
            background-color: var(--buc-success-bg);
            border: 1px solid var(--buc-success-border);
        }

        .login-alert svg {
            flex-shrink: 0;
            margin-block-start: 0.1rem;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 0.375rem;
            margin-block-end: 1.25rem;
        }

        .login-label {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.9rem;
            font-weight: 600;
            line-height: 1.4;
            color: var(--buc-green-700);
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .login-input {
            width: 100%;
            min-height: 48px;
            padding: 0.75rem 0.875rem;
            font: inherit;
            font-size: max(1rem, 1em);
            line-height: 1.4;
            color: var(--buc-ink);
            background-color: #ffffff;
            border: 1.5px solid var(--buc-border);
            border-radius: 0.625rem;
            box-sizing: border-box;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }

        .login-input--password {
            padding-inline-end: 3.125rem;
        }

        .login-input::placeholder {
            color: #6b7280;
            opacity: 1;
        }

        .login-input:hover {
            border-color: var(--buc-green-700);
        }

        .login-input:focus-visible {
            outline: 3px solid var(--buc-green-800);
            outline-offset: 2px;
            border-color: var(--buc-green-800);
        }

        .login-input[aria-invalid="true"],
        .login-input:user-invalid {
            border-color: var(--buc-error);
            background-color: #fffbfa;
        }

        .login-input:is(:autofill, :-webkit-autofill) {
            box-shadow:
                inset 0 0 0 2px var(--buc-green-500),
                inset 0 0 0 100vmax #eef7f0;
            border-color: var(--buc-green-700);
            -webkit-text-fill-color: var(--buc-green-900);
            caret-color: var(--buc-green-900);
        }

        .login-input:is(:autofill, :-webkit-autofill):focus-visible {
            outline: 3px solid var(--buc-green-800);
            outline-offset: 2px;
        }

        .password-toggle {
            position: absolute;
            inset-inline-end: 0.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            min-height: 44px;
            padding: 0;
            color: var(--buc-muted);
            background: transparent;
            border: 0;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .password-toggle:hover {
            color: var(--buc-green-800);
            background-color: #e8efea;
        }

        .password-toggle:focus-visible {
            outline: 3px solid var(--buc-green-800);
            outline-offset: 1px;
        }

        .password-toggle svg[hidden] {
            display: none;
        }

        .field-error {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            margin: 0.125rem 0 0;
            font-size: 0.8125rem;
            line-height: 1.4;
            color: var(--buc-error);
            font-weight: 500;
        }

        .field-error[hidden] {
            display: none;
        }

        .login-options {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem 1rem;
            margin-block: 0.25rem 1.375rem;
        }

        .remember-label {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            min-height: 44px;
            padding-block: 0.25rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--buc-ink);
            cursor: pointer;
            user-select: none;
        }

        .remember-checkbox {
            width: 1.15rem;
            height: 1.15rem;
            margin: 0;
            accent-color: var(--buc-green-800);
            border-radius: 0.25rem;
            cursor: pointer;
        }

        .remember-checkbox:focus-visible {
            outline: 3px solid var(--buc-green-800);
            outline-offset: 2px;
        }

        @supports not (accent-color: #005200) {
            .remember-checkbox {
                position: absolute !important;
                clip-path: inset(50%) !important;
                overflow: hidden !important;
                width: 1px !important;
                height: 1px !important;
                margin: -1px !important;
                padding: 0 !important;
                border: 0 !important;
                white-space: nowrap !important;
            }

            .remember-label {
                padding-inline-start: 1.75rem;
            }

            .remember-label span::before {
                content: "";
                position: absolute;
                inset-inline-start: 0;
                top: 50%;
                transform: translateY(-50%);
                width: 1.15rem;
                height: 1.15rem;
                border: 2px solid var(--buc-border);
                background: #ffffff;
                border-radius: 0.25rem;
                box-sizing: border-box;
            }

            .remember-checkbox:focus-visible + span::before {
                outline: 3px solid var(--buc-green-800);
                outline-offset: 2px;
            }

            .remember-checkbox:checked + span::before {
                background-color: var(--buc-green-800);
                border-color: var(--buc-green-800);
            }

            .remember-checkbox:checked + span::after {
                content: "✓";
                position: absolute;
                inset-inline-start: 0.22rem;
                top: 50%;
                transform: translateY(-50%);
                color: #ffffff;
                font-size: 0.85rem;
                font-weight: 700;
            }
        }

        .login-link {
            display: inline-flex;
            align-items: center;
            min-height: 44px;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--buc-green-700);
            text-decoration: underline;
            text-underline-offset: 3px;
            text-decoration-thickness: 1.5px;
            border-radius: 0.375rem;
            transition: color 0.15s ease;
        }

        .login-link:hover {
            color: var(--buc-green-500);
        }

        .login-link:focus-visible {
            outline: 3px solid var(--buc-green-800);
            outline-offset: 2px;
        }

        .login-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            min-height: 48px;
            padding: 0.75rem 1.25rem;
            font: inherit;
            font-size: 0.95rem;
            font-weight: 600;
            letter-spacing: 0.01em;
            color: #ffffff;
            background: linear-gradient(
                135deg var(--in-oklab),
                var(--buc-green-800),
                var(--buc-green-700)
            );
            border: 1px solid var(--buc-green-800);
            border-radius: 0.625rem;
            box-shadow: 0 8px 18px -6px rgba(0, 82, 0, 0.45);
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }

        .login-submit:hover:not(:disabled) {
            filter: brightness(1.08);
            transform: translateY(-1px);
            box-shadow: 0 12px 22px -6px rgba(0, 82, 0, 0.5);
        }

        .login-submit:active:not(:disabled) {
            transform: translateY(0);
        }

        .login-submit:focus-visible {
            outline: 3px solid var(--buc-green-900);
            outline-offset: 3px;
        }

        .login-submit:disabled {
            opacity: 0.78;
            cursor: wait;
        }

        .login-footer {
            display: flex;
            justify-content: center;
            margin-block-start: 1rem;
            padding-block-start: 0.875rem;
            border-block-start: 1px solid #e5ebe6;
        }

        .login-cancel {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            min-height: 44px;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--buc-muted);
            text-decoration: none;
            border-radius: 0.5rem;
            transition: color 0.15s ease, background-color 0.15s ease;
        }

        .login-cancel:hover {
            color: var(--buc-green-800);
            background-color: #e8efea;
        }

        .login-cancel:focus-visible {
            outline: 3px solid var(--buc-green-800);
            outline-offset: 2px;
        }

        .visually-hidden:where(:not(:focus-within, :active)) {
            position: absolute !important;
            clip-path: inset(50%) !important;
            overflow: hidden !important;
            width: 1px !important;
            height: 1px !important;
            margin: -1px !important;
            padding: 0 !important;
            border: 0 !important;
            white-space: nowrap !important;
        }

        @media (pointer: coarse) {
            .login-input,
            .login-submit {
                min-height: 52px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .login-input,
            .password-toggle,
            .login-link,
            .login-submit,
            .login-cancel {
                transition: none;
            }
        }

        @media (forced-colors: active) {
            .login-card {
                background: Canvas;
                color: CanvasText;
                border: 2px solid CanvasText;
            }

            .login-input {
                background: Field;
                color: FieldText;
                border: 2px solid ButtonText;
            }

            .login-submit {
                background: ButtonFace;
                color: ButtonText;
                border: 2px solid ButtonText;
            }

            :is(.login-input, .password-toggle, .remember-checkbox, .login-link, .login-submit, .login-cancel):focus-visible {
                outline: 2px solid Highlight;
            }
        }
    </style>

    <section class="login-card" aria-labelledby="login-heading">
        <header class="login-brand">
            <img
                src="{{ asset('storage/img/logo_portada.png') }}"
                alt="Palmas Oleaginosas Bucarelia S.A.S."
                class="login-logo"
            >
            <h1 id="login-heading" class="login-title">Ingrese al Sistema</h1>
            <p class="login-subtitle">Intranet Corporativa de Colaboradores</p>
        </header>

        @if (session('status'))
            <div class="login-alert login-alert--success" role="status" aria-live="polite">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if (session('alerta') || session('alerta555'))
            <div class="login-alert login-alert--error" role="alert">
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <span>{{ session('alerta') ?? session('alerta555') }}</span>
            </div>
        @endif

        <form id="login-form" method="POST" action="{{ route('login') }}" aria-labelledby="login-heading" novalidate>
            @csrf

            <div class="field-group">
                <label for="email" class="login-label">
                    <span>Correo institucional</span>
                    <span aria-hidden="true">*</span>
                </label>
                <div class="input-wrapper">
                    <input
                        id="email"
                        class="login-input"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nombre@bucarelia.com.co"
                        autocomplete="username"
                        inputmode="email"
                        autocapitalize="none"
                        autocorrect="off"
                        spellcheck="false"
                        enterkeyhint="next"
                        required
                        autofocus
                        @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                    >
                </div>
                <p id="email-error" class="field-error" aria-live="polite" @unless ($errors->has('email')) hidden @endunless>
                    <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <span>{{ $errors->first('email') }}</span>
                </p>
            </div>

            <div class="field-group">
                <label for="password" class="login-label">
                    <span>Contraseña</span>
                    <span aria-hidden="true">*</span>
                </label>
                <div class="input-wrapper">
                    <input
                        id="password"
                        class="login-input login-input--password"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        enterkeyhint="done"
                        required
                        @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                    >
                    <button
                        id="toggle-password"
                        type="button"
                        class="password-toggle"
                        aria-pressed="false"
                        aria-label="Mostrar contraseña"
                        aria-controls="password"
                        aria-describedby="toggle-password-hint"
                    >
                        <svg id="icon-eye" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg id="icon-eye-off" aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden>
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                            <line x1="1" y1="1" x2="23" y2="23" />
                        </svg>
                    </button>
                    <span id="toggle-password-hint" class="visually-hidden">
                        Advertencia: esto mostrará tu contraseña en pantalla.
                    </span>
                </div>
                <p id="password-error" class="field-error" aria-live="polite" @unless ($errors->has('password')) hidden @endunless>
                    <svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <line x1="12" y1="16" x2="12.01" y2="16" />
                    </svg>
                    <span>{{ $errors->first('password') }}</span>
                </p>
            </div>

            <div class="login-options">
                <label for="remember_me" class="remember-label">
                    <input
                        id="remember_me"
                        type="checkbox"
                        class="remember-checkbox"
                        name="remember"
                        value="1"
                        @checked(old('remember'))
                    >
                    <span>{{ __('Acordar contraseña') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="login-link">
                        {{ __('¿Olvidó su contraseña?') }}
                    </a>
                @endif
            </div>

            <button id="login-submit" type="submit" class="login-submit">
                <span>{{ __('Iniciar sesión') }}</span>
            </button>
        </form>

        <footer class="login-footer">
            <a href="{{ route('ini') }}" class="login-cancel">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="19" y1="12" x2="5" y2="12" />
                    <polyline points="12 19 5 12 12 5" />
                </svg>
                <span>Volver al portal principal</span>
            </a>
        </footer>
    </section>

    <script>
        (() => {
            const REMEMBER_KEY = 'bucarelia_remembered_email';
            const form = document.getElementById('login-form');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const rememberCheckbox = document.getElementById('remember_me');
            const submitButton = document.getElementById('login-submit');
            const togglePassword = document.getElementById('toggle-password');
            const iconEye = document.getElementById('icon-eye');
            const iconEyeOff = document.getElementById('icon-eye-off');
            const emailError = document.getElementById('email-error');
            const passwordError = document.getElementById('password-error');

            if (!form || !emailInput || !passwordInput || !rememberCheckbox) return;

            const safeStorage = {
                get(key) {
                    try { return window.localStorage.getItem(key); } catch { return null; }
                },
                set(key, value) {
                    try { window.localStorage.setItem(key, value); } catch {}
                },
                remove(key) {
                    try { window.localStorage.removeItem(key); } catch {}
                }
            };

            const savedEmail = safeStorage.get(REMEMBER_KEY);
            if (!emailInput.value && savedEmail) {
                emailInput.value = savedEmail;
                rememberCheckbox.checked = true;
            }

            rememberCheckbox.addEventListener('change', () => {
                if (!rememberCheckbox.checked) {
                    safeStorage.remove(REMEMBER_KEY);
                }
            });

            if (togglePassword && iconEye && iconEyeOff) {
                togglePassword.addEventListener('click', () => {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    togglePassword.setAttribute('aria-pressed', String(isHidden));
                    togglePassword.setAttribute('aria-label', isHidden ? 'Ocultar contraseña' : 'Mostrar contraseña');
                    iconEye.hidden = isHidden;
                    iconEyeOff.hidden = !isHidden;
                });
            }

            const setFieldError = (input, errorEl, message) => {
                const textNode = errorEl?.querySelector('span');
                if (!errorEl || !textNode) return;
                if (message) {
                    textNode.textContent = message;
                    errorEl.hidden = false;
                    input.setAttribute('aria-invalid', 'true');
                    input.setAttribute('aria-describedby', errorEl.id);
                } else {
                    textNode.textContent = '';
                    errorEl.hidden = true;
                    input.removeAttribute('aria-invalid');
                    input.removeAttribute('aria-describedby');
                }
            };

            const getValidationMessage = (input) => {
                if (input.validity.valueMissing) {
                    return input.id === 'email'
                        ? 'Ingresa tu correo institucional.'
                        : 'Ingresa tu contraseña.';
                }
                if (input.validity.typeMismatch && input.id === 'email') {
                    return 'Ingresa un correo electrónico válido.';
                }
                return input.validationMessage;
            };

            const touched = new WeakSet();

            const validateField = (input, errorEl) => {
                if (input.validity.valid) {
                    setFieldError(input, errorEl, '');
                    return true;
                }
                setFieldError(input, errorEl, getValidationMessage(input));
                return false;
            };

            [
                [emailInput, emailError],
                [passwordInput, passwordError],
            ].forEach(([input, errorEl]) => {
                input.addEventListener('input', () => {
                    touched.add(input);
                    if (input.validity.valid) {
                        setFieldError(input, errorEl, '');
                    }
                });

                input.addEventListener('blur', () => {
                    if (touched.has(input) || input.value.length > 0) {
                        validateField(input, errorEl);
                    }
                });
            });

            if (emailInput.hasAttribute('aria-invalid')) {
                emailInput.focus();
            } else if (passwordInput.hasAttribute('aria-invalid')) {
                passwordInput.focus();
            }

            form.addEventListener('submit', (event) => {
                const emailValid = validateField(emailInput, emailError);
                const passwordValid = validateField(passwordInput, passwordError);

                if (!emailValid || !passwordValid) {
                    event.preventDefault();
                    const firstInvalid = !emailValid ? emailInput : passwordInput;
                    firstInvalid.focus();
                    return;
                }

                if (rememberCheckbox.checked) {
                    safeStorage.set(REMEMBER_KEY, emailInput.value.trim());
                } else {
                    safeStorage.remove(REMEMBER_KEY);
                }

                if (submitButton) {
                    submitButton.disabled = true;
                    const label = submitButton.querySelector('span');
                    if (label) label.textContent = 'Ingresando...';
                }
            });
        })();
    </script>
</x-guest-layout>
