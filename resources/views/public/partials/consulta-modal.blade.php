<style>
    @property --arc-start {
        syntax: "<angle>";
        inherits: false;
        initial-value: 0deg;
    }

    @property --arc-end {
        syntax: "<angle>";
        inherits: false;
        initial-value: 0deg;
    }

    @property --progress-dash-animation {
        syntax: "*";
        inherits: false;
        initial-value: , consulta-dash 3s ease-in-out infinite;
    }

    dialog.consulta-dialog {
        margin: auto;
        padding: 0;
        border: 1px solid rgba(16, 62, 24, 0.18);
        border-radius: 1.25rem;
        inline-size: min(680px, calc(100vw - 1.5rem));
        max-block-size: min(90dvh, 800px);
        background: #ffffff;
        color: #122917;
        box-shadow: 0 30px 64px -18px rgba(4, 20, 8, 0.52);
        overflow: hidden;
    }

    dialog.consulta-dialog[open] {
        display: flex;
        flex-direction: column;
    }

    dialog.consulta-dialog:modal {
        overscroll-behavior: contain;
    }

    dialog.consulta-dialog::backdrop {
        background: rgba(6, 24, 10, 0.65);
        backdrop-filter: blur(4px);
        overflow: hidden;
        overscroll-behavior: contain;
    }

    dialog.consulta-dialog,
    dialog.consulta-dialog * {
        box-sizing: border-box;
    }

    :where(dialog.consulta-dialog) span,
    :where(dialog.consulta-dialog) a {
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .consulta-dialog__head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.3rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 100%);
        color: #ffffff;
        flex-shrink: 0;
    }

    .consulta-dialog__title {
        margin: 0;
        text-align: start;
        font-size: 1.06rem;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.3;
    }

    .consulta-dialog__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 36px;
        block-size: 36px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.26);
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        cursor: pointer;
        flex-shrink: 0;
    }

    .consulta-dialog__close:hover {
        background: rgba(255, 255, 255, 0.28);
    }

    .consulta-dialog__close:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .consulta-dialog__body {
        padding: 1.25rem 1.3rem;
        overflow-y: auto;
        flex: 1 1 auto;
        min-block-size: 0;
    }

    .consulta-form {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
        margin-bottom: 1rem;
    }

    .consulta-label {
        display: block;
        margin: 0;
        font-size: 0.85rem;
        font-weight: 600;
        color: #1c3921;
    }

    .consulta-hint {
        display: block;
        font-size: 0.77rem;
        color: #5b7260;
        margin-bottom: 0.2rem;
    }

    .consulta-input-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        align-items: stretch;
    }

    dialog.consulta-dialog .consulta-input {
        flex: 1 1 220px;
        inline-size: auto;
        width: auto;
        min-inline-size: 0;
        height: auto;
        min-block-size: 46px;
        block-size: 46px;
        margin: 0;
        padding: 0.58rem 0.9rem;
        border-radius: 0.78rem;
        border: 1px solid rgba(16, 62, 24, 0.22);
        background: #f8fbf9;
        background-color: #f8fbf9;
        color: #112615;
        box-shadow: none;
        font: inherit;
        font-size: max(0.94rem, 1em);
    }

    dialog.consulta-dialog .consulta-input:focus {
        background: #ffffff;
        background-color: #ffffff;
        border-color: #15803d;
        outline: 2px solid rgba(21, 128, 61, 0.22);
        outline-offset: 0;
    }

    .consulta-submit {
        min-block-size: 46px;
        padding: 0.58rem 1.3rem;
        border-radius: 0.78rem;
        border: 0;
        background: #147a2d;
        color: #ffffff;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        white-space: nowrap;
        transition: background-color 150ms ease;
    }

    .consulta-submit:hover {
        background: #0f5f22;
    }

    .consulta-submit:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .consulta-submit:disabled {
        opacity: 0.7;
        cursor: wait;
    }

    .consulta-loading {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.65rem;
        padding: 1.5rem 1rem;
        color: #46614c;
        font-size: 0.88rem;
        font-weight: 600;
    }

    .consulta-loading[hidden] {
        display: none;
    }

    progress.consulta-spinner:indeterminate::-webkit-progress-bar,
    progress.consulta-spinner:indeterminate::-webkit-progress-value,
    progress.consulta-spinner:indeterminate::-moz-progress-bar,
    progress.consulta-spinner:indeterminate::slider-fill {
        display: none;
        background: none;
    }

    progress.consulta-spinner:indeterminate {
        --_from: calc(90deg + var(--arc-start, 0deg));
        --_to: calc(90deg + var(--arc-end, 158deg));
        --size: 38px;
        --thickness: 3px;
        --spinner-color: #147a2d;
        --track-color: #dcebe0;
        --spinner-duration: 1.4s;
        --_used-spinner-duration: var(--spinner-duration);

        position: relative;
        width: var(--size);
        height: var(--size);
        border-radius: 50%;
        appearance: none;
        background: conic-gradient(
                from var(--_from),
                var(--spinner-color) calc(var(--_to) - var(--_from)),
                transparent 0
            )
            var(--track-color);
        animation:
            consulta-spin var(--_used-spinner-duration) linear infinite
            var(--progress-dash-animation, );
    }

    @supports (background-clip: border-area) {
        progress.consulta-spinner:indeterminate {
            background-clip: border-area;
            border: var(--thickness) solid transparent;
            background-origin: border-box;
        }
    }

    @supports not (background-clip: border-area) {
        progress.consulta-spinner:indeterminate {
            --clip-boundary: calc(100% - var(--thickness));
            mask-image: radial-gradient(
                farthest-side,
                transparent var(--clip-boundary),
                black var(--clip-boundary)
            );
            border: 0;
        }
    }

    @media (forced-colors: active) {
        progress.consulta-spinner:indeterminate {
            forced-color-adjust: none;
            --spinner-color: CanvasText;
            --track-color: Canvas;
        }
    }

    @keyframes consulta-spin {
        to {
            rotate: 1turn;
        }
    }

    @keyframes consulta-dash {
        from {
            --arc-start: 0deg;
            --arc-end: 3deg;
        }
        50% {
            --arc-start: 100deg;
            --arc-end: 358deg;
        }
        to {
            --arc-start: 360deg;
            --arc-end: 363deg;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        progress.consulta-spinner:indeterminate {
            --_used-spinner-duration: 6s;
            --progress-dash-animation: ;
            --arc-end: 158deg;
        }
    }

    .consulta-feedback {
        padding: 0.9rem 1rem;
        border-radius: 0.9rem;
        background: #fef2f2;
        border: 1px solid rgba(220, 38, 38, 0.25);
        color: #991b1b;
        font-size: 0.88rem;
        font-weight: 600;
    }

    .consulta-feedback[hidden] {
        display: none;
    }

    .consulta-results[hidden] {
        display: none;
    }

    .consulta-person-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.72rem 0.95rem;
        border-radius: 0.85rem;
        background: #f2f8f3;
        border: 1px solid rgba(20, 122, 45, 0.16);
        margin-bottom: 0.9rem;
    }

    .consulta-person-name {
        font-size: 0.92rem;
        font-weight: 700;
        color: #113518;
    }

    .consulta-person-doc {
        font-size: 0.79rem;
        font-weight: 600;
        color: #46614c;
        font-variant-numeric: tabular-nums;
    }

    .consulta-cards {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .consulta-item {
        padding: 1rem;
        border-radius: 1rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.13);
        box-shadow: 0 8px 20px -18px rgba(8, 36, 14, 0.35);
    }

    .consulta-item__top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.85rem;
    }

    .consulta-item__title {
        margin: 0;
        font-size: 0.98rem;
        font-weight: 700;
        color: #0e2a14;
    }

    .consulta-item__meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
    }

    .consulta-date {
        font-size: 0.77rem;
        font-weight: 600;
        color: #56705b;
        font-variant-numeric: tabular-nums;
    }

    .consulta-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.22rem 0.65rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .consulta-badge--pending {
        background: #f1f5f9;
        color: #475569;
    }

    .consulta-badge--revision {
        background: #fef9c3;
        color: #854d0e;
    }

    .consulta-badge--proceso {
        background: #dbeafe;
        color: #1e40af;
    }

    .consulta-badge--finalista {
        background: #ede9fe;
        color: #5b21b6;
    }

    .consulta-badge--aceptado {
        background: #dcfce7;
        color: #14532d;
    }

    .consulta-badge--rechazado {
        background: #fee2e2;
        color: #991b1b;
    }

    .consulta-steps {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 0.45rem;
    }

    @media (max-width: 540px) {
        .consulta-steps {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    .consulta-step {
        display: flex;
        align-items: center;
        gap: 0.38rem;
        padding: 0.48rem 0.55rem;
        border-radius: 0.68rem;
        background: #f4f7f5;
        border: 1px solid rgba(16, 62, 24, 0.08);
        color: #637968;
        font-size: 0.74rem;
        font-weight: 600;
    }

    .consulta-step__dot {
        inline-size: 8px;
        block-size: 8px;
        border-radius: 50%;
        background: #cbd5e1;
        flex-shrink: 0;
    }

    .consulta-step--done {
        background: #eaf7ee;
        border-color: rgba(20, 122, 45, 0.22);
        color: #0e5a20;
    }

    .consulta-step--done .consulta-step__dot {
        background: #16a34a;
    }

    .consulta-step--rejected {
        background: #fef2f2;
        border-color: rgba(220, 38, 38, 0.25);
        color: #991b1b;
    }

    .consulta-step--rejected .consulta-step__dot {
        background: #dc2626;
    }

    .consulta-dialog__foot {
        display: flex;
        justify-content: flex-end;
        padding: 0.85rem 1.3rem;
        border-top: 1px solid rgba(16, 62, 24, 0.08);
        background: #f9fcfa;
        flex-shrink: 0;
    }

    .consulta-btn-close {
        min-block-size: 42px;
        padding: 0.48rem 1.1rem;
        border-radius: 999px;
        border: 1px solid rgba(16, 62, 24, 0.22);
        background: #eef7f0;
        color: #0f5f22;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
    }

    .consulta-btn-close:hover {
        background: #ddf0e2;
    }
</style>

<dialog id="vacweb-consulta-dialog" class="consulta-dialog" closedby="any" aria-labelledby="consulta-dialog-title">
    <div class="consulta-dialog__head">
        <h1 id="consulta-dialog-title" class="consulta-dialog__title">Consultar estado de postulación</h1>
        <button type="button" id="consulta-dialog-close-x" class="consulta-dialog__close" aria-label="Cerrar consulta">
            <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>

    <div class="consulta-dialog__body">
        <form id="consulta-modal-form" method="POST" action="{{ route('postulacion.consulta') }}" class="consulta-form">
            @csrf
            <label for="consulta-doc-input" class="consulta-label">Número de documento</label>
            <span id="consulta-doc-hint" class="consulta-hint">Ingresa la cédula o documento con el que registraste tu postulación.</span>
            <div class="consulta-input-row">
                <input
                    id="consulta-doc-input"
                    type="text"
                    name="documento"
                    class="consulta-input"
                    inputmode="numeric"
                    maxlength="50"
                    autocorrect="off"
                    autocapitalize="none"
                    spellcheck="false"
                    aria-describedby="consulta-doc-hint"
                    placeholder="Ej: 1098..."
                    required
                    autofocus
                >
                <button type="submit" id="consulta-submit-btn" class="consulta-submit">
                    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <span>Consultar</span>
                </button>
            </div>
        </form>

        <div id="consulta-loading" class="consulta-loading" hidden>
            <progress aria-label="Consultando estado de postulación" class="consulta-spinner"></progress>
            <span>Consultando tu proceso...</span>
        </div>

        <div id="consulta-feedback" class="consulta-feedback" role="alert" hidden></div>

        <div id="consulta-results" class="consulta-results" aria-live="polite" hidden>
            <div class="consulta-person-bar">
                <span id="consulta-person-name" class="consulta-person-name"></span>
                <span id="consulta-person-doc" class="consulta-person-doc"></span>
            </div>
            <div id="consulta-cards" class="consulta-cards"></div>
        </div>
    </div>

    <div class="consulta-dialog__foot">
        <button type="button" id="consulta-dialog-close-btn" class="consulta-btn-close">Cerrar</button>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const dialog = document.getElementById('vacweb-consulta-dialog');
        const form = document.getElementById('consulta-modal-form');
        const docInput = document.getElementById('consulta-doc-input');
        const submitBtn = document.getElementById('consulta-submit-btn');
        const loadingBox = document.getElementById('consulta-loading');
        const feedbackBox = document.getElementById('consulta-feedback');
        const resultsBox = document.getElementById('consulta-results');
        const personNameEl = document.getElementById('consulta-person-name');
        const personDocEl = document.getElementById('consulta-person-doc');
        const cardsBox = document.getElementById('consulta-cards');
        const closeX = document.getElementById('consulta-dialog-close-x');
        const closeBtn = document.getElementById('consulta-dialog-close-btn');

        if (!dialog || !form) return;

        // Light-dismiss fallback cuando closedby no está disponible
        if (!('closedBy' in HTMLDialogElement.prototype)) {
            const outside = (e) => {
                const r = dialog.getBoundingClientRect();
                return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
            };
            let pressedOutside = false;
            dialog.addEventListener('pointerdown', (e) => { pressedOutside = outside(e); });
            dialog.addEventListener('pointerup', (e) => {
                if (pressedOutside && outside(e)) dialog.close();
            });
        }

        dialog.addEventListener('close', () => {
            dialog.returnValue = '';
        });

        closeX?.addEventListener('click', () => dialog.close('close'));
        closeBtn?.addEventListener('click', () => dialog.close('close'));

        document.addEventListener('click', (event) => {
            const trigger = event.target instanceof Element
                ? event.target.closest('[data-open-consulta]')
                : null;
            if (!trigger) return;

            if (trigger.tagName !== 'BUTTON') {
                event.preventDefault();
                dialog.showModal();
                docInput?.focus();
            } else if (!('commandForElement' in HTMLButtonElement.prototype)) {
                dialog.showModal();
                docInput?.focus();
            }
        });

        const badgeClassMap = {
            pendiente: 'consulta-badge--pending',
            en_revision: 'consulta-badge--revision',
            en_proceso: 'consulta-badge--proceso',
            finalista: 'consulta-badge--finalista',
            aceptado: 'consulta-badge--aceptado',
            rechazado: 'consulta-badge--rechazado',
        };

        const renderStep = (label, active, rejected = false) => {
            const step = document.createElement('div');
            step.className = 'consulta-step';
            if (rejected) step.classList.add('consulta-step--rejected');
            else if (active) step.classList.add('consulta-step--done');

            const dot = document.createElement('span');
            dot.className = 'consulta-step__dot';
            dot.setAttribute('aria-hidden', 'true');

            const txt = document.createElement('span');
            txt.textContent = label;

            step.append(dot, txt);
            return step;
        };

        const renderResults = (data) => {
            if (personNameEl) {
                personNameEl.textContent = data.nombre ? `Postulaciones de ${data.nombre}` : 'Postulaciones encontradas';
            }
            if (personDocEl) {
                personDocEl.textContent = data.documento ? `Documento: ${data.documento}` : '';
            }
            if (!cardsBox) return;
            cardsBox.textContent = '';

            const items = Array.isArray(data.postulaciones) ? data.postulaciones : [];
            items.forEach((item) => {
                const card = document.createElement('article');
                card.className = 'consulta-item';

                const top = document.createElement('div');
                top.className = 'consulta-item__top';

                const title = document.createElement('h2');
                title.className = 'consulta-item__title';
                title.textContent = item.vacante || 'Vacante registrada';

                const meta = document.createElement('div');
                meta.className = 'consulta-item__meta';

                const dateEl = document.createElement('span');
                dateEl.className = 'consulta-date';
                dateEl.textContent = item.fecha || '';

                const badge = document.createElement('span');
                badge.className = `consulta-badge ${badgeClassMap[item.estado] || 'consulta-badge--pending'}`;
                badge.textContent = item.estado_label || item.estado || 'Pendiente';

                meta.append(dateEl, badge);
                top.append(title, meta);

                const stepsWrap = document.createElement('div');
                stepsWrap.className = 'consulta-steps';
                const stepNum = Number(item.step || 0);
                stepsWrap.append(
                    renderStep('En revisión', stepNum >= 1),
                    renderStep('En proceso', stepNum >= 2),
                    renderStep('Finalista', stepNum >= 3),
                    item.rechazado
                        ? renderStep('No seleccionado', true, true)
                        : renderStep('Aceptado', stepNum >= 4)
                );

                card.append(top, stepsWrap);
                cardsBox.appendChild(card);
            });

            if (resultsBox) resultsBox.hidden = false;
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (!form.reportValidity()) return;

            if (feedbackBox) {
                feedbackBox.hidden = true;
                feedbackBox.textContent = '';
            }
            if (resultsBox) resultsBox.hidden = true;
            if (loadingBox) loadingBox.hidden = false;
            if (submitBtn) submitBtn.disabled = true;

            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                    },
                    body: new FormData(form),
                });

                const payload = await response.json().catch(() => null);

                if (!response.ok || !payload || !payload.ok) {
                    if (feedbackBox) {
                        feedbackBox.textContent = payload?.message || 'No se encontraron postulaciones para el documento ingresado.';
                        feedbackBox.hidden = false;
                    }
                    return;
                }

                renderResults(payload);
            } catch {
                if (feedbackBox) {
                    feedbackBox.textContent = 'Ocurrió un problema de conexión al consultar. Intenta nuevamente.';
                    feedbackBox.hidden = false;
                }
            } finally {
                if (loadingBox) loadingBox.hidden = true;
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    });
</script>
