@extends('layouts.plantilla')

@section('meta_description', 'Consulta y descarga los documentos públicos oficiales de Palmas Oleaginosas Bucarelia S.A.S.')

@section('titulo', 'Bucarelia - Documentos al Público')

@section('ContainerGlobal')
<style>
    .docpub-web {
        background: #f4f8f5;
        color: #122917;
        min-block-size: calc(100dvh - 180px);
    }

    .docpub-web,
    .docpub-web *,
    .docpub-dialog,
    .docpub-dialog * {
        box-sizing: border-box;
    }

    /* Neutralizar reglas globales heredadas de public/css/estilos.css */
    :where(.docpub-web, .docpub-dialog) span,
    :where(.docpub-web, .docpub-dialog) a {
        font-size: inherit;
        font-weight: inherit;
        color: inherit;
    }

    .docpub-hero {
        position: relative;
        padding: clamp(6.5rem, 8.5vw, 7.6rem) clamp(1rem, 3vw, 2rem) clamp(3.4rem, 5vw, 4.4rem);
        background:
            radial-gradient(640px 260px at 14% 12%, rgba(234, 179, 8, 0.14), transparent 70%),
            radial-gradient(620px 300px at 88% 88%, rgba(74, 222, 128, 0.12), transparent 72%),
            linear-gradient(145deg, #0a3113 0%, #114d1d 55%, #0c3915 100%);
        color: #ffffff;
        overflow: clip;
    }

    .docpub-hero__inner {
        max-inline-size: 1080px;
        margin-inline: auto;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1.25rem 2rem;
    }

    .docpub-hero__eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.48rem;
        padding: 0.3rem 0.82rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.11);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #dcfce7;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        margin-bottom: 0.7rem;
    }

    .docpub-hero__dot {
        inline-size: 7px;
        block-size: 7px;
        border-radius: 50%;
        background: #eab308;
        box-shadow: 0 0 0 3px rgba(234, 179, 8, 0.22);
        flex-shrink: 0;
    }

    .docpub-hero__title {
        margin: 0;
        text-align: start;
        font-size: clamp(1.85rem, 1.35rem + 1.6vw, 2.7rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        line-height: 1.12;
        color: #ffffff;
    }

    .docpub-hero__sub {
        margin: 0.55rem 0 0;
        font-size: clamp(0.95rem, 0.9rem + 0.18vw, 1.05rem);
        line-height: 1.58;
        color: rgba(226, 248, 231, 0.88);
        max-inline-size: 58ch;
    }

    .docpub-hero__stat {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.55rem 1rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(255, 255, 255, 0.22);
        color: #ffffff;
        font-size: 0.86rem;
        font-weight: 600;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .docpub-main {
        max-inline-size: 1080px;
        margin-inline: auto;
        padding: 0 clamp(1rem, 3vw, 2rem) clamp(3rem, 5vw, 4.5rem);
        margin-block-start: -1.75rem;
        position: relative;
        z-index: 2;
    }

    .docpub-search-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        padding: 0.85rem 1.05rem;
        border-radius: 1.15rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.12);
        box-shadow: 0 18px 36px -22px rgba(8, 36, 14, 0.28);
        margin-bottom: 1.35rem;
    }

    .docpub-search-field {
        position: relative;
        flex: 1 1 260px;
        display: flex;
        align-items: center;
    }

    .docpub-search-field svg {
        position: absolute;
        inset-inline-start: 0.9rem;
        color: #546e59;
        pointer-events: none;
    }

    .docpub-search-input {
        inline-size: 100%;
        min-block-size: 44px;
        padding: 0.5rem 1rem 0.5rem 2.55rem;
        border-radius: 0.8rem;
        border: 1px solid rgba(16, 62, 24, 0.16);
        background: #f8fbf9;
        color: #122917;
        font-size: max(0.92rem, 1em);
        transition: border-color 150ms ease, background-color 150ms ease;
    }

    .docpub-search-input:focus {
        background: #ffffff;
        border-color: #15803d;
        outline: 2px solid rgba(21, 128, 61, 0.22);
        outline-offset: 0;
    }

    .docpub-count-pill {
        font-size: 0.82rem;
        font-weight: 600;
        color: #46614c;
        padding: 0.36rem 0.8rem;
        border-radius: 999px;
        background: #eef6f0;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }

    .docpub-list {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .docpub-card {
        display: grid;
        grid-template-columns: auto minmax(0, 1fr) auto;
        align-items: center;
        gap: 1rem 1.25rem;
        padding: 1.15rem 1.3rem;
        border-radius: 1.15rem;
        background: #ffffff;
        border: 1px solid rgba(16, 62, 24, 0.11);
        box-shadow: 0 10px 26px -22px rgba(8, 36, 14, 0.35);
        transition: transform 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
    }

    .docpub-card:hover {
        transform: translateY(-2px);
        border-color: rgba(20, 122, 45, 0.28);
        box-shadow: 0 18px 34px -22px rgba(8, 36, 14, 0.32);
    }

    .docpub-card[hidden] {
        display: none;
    }

    .docpub-card__icon {
        inline-size: 52px;
        block-size: 52px;
        border-radius: 0.9rem;
        background: #eef7f0;
        border: 1px solid rgba(20, 122, 45, 0.16);
        color: #145c23;
        display: inline-flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        flex-shrink: 0;
    }

    .docpub-card__icon-label {
        font-size: 0.62rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        color: #145c23;
    }

    .docpub-card__content {
        min-inline-size: 0;
    }

    .docpub-card__title {
        margin: 0;
        font-size: 1.04rem;
        font-weight: 700;
        line-height: 1.32;
        color: #0e2a14;
    }

    .docpub-card__desc {
        margin: 0.32rem 0 0;
        font-size: 0.89rem;
        line-height: 1.55;
        color: #48614d;
        max-inline-size: 68ch;
    }

    .docpub-card__actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 0.5rem;
        flex-shrink: 0;
    }

    .docpub-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.42rem;
        min-block-size: 42px;
        padding: 0.5rem 1rem;
        border-radius: 999px;
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
        white-space: nowrap;
        transition: background-color 150ms ease, color 150ms ease, border-color 150ms ease, transform 150ms ease;
    }

    .docpub-btn:hover {
        transform: translateY(-1px);
    }

    .docpub-btn:focus-visible {
        outline: 2px solid #15803d;
        outline-offset: 2px;
    }

    .docpub-btn--preview {
        background: #eef7f0;
        border-color: rgba(20, 122, 45, 0.22);
        color: #0f5f22;
    }

    .docpub-btn--preview:hover {
        background: #ddf0e2;
        color: #0b4619;
    }

    .docpub-btn--download {
        background: #147a2d;
        color: #ffffff !important;
    }

    .docpub-btn--download:hover {
        background: #0f5c22;
        color: #ffffff !important;
    }

    .docpub-empty {
        text-align: center;
        padding: 2.75rem 1.25rem;
        border-radius: 1.15rem;
        background: #ffffff;
        border: 1px dashed rgba(16, 62, 24, 0.2);
        color: #4c6451;
    }

    .docpub-empty[hidden] {
        display: none;
    }

    .docpub-empty__title {
        margin: 0 0 0.35rem;
        font-size: 1.02rem;
        font-weight: 700;
        color: #132d18;
    }

    .docpub-empty__text {
        margin: 0;
        font-size: 0.9rem;
    }

    @media (max-width: 780px) {
        .docpub-card {
            grid-template-columns: auto minmax(0, 1fr);
            align-items: start;
        }

        .docpub-card__actions {
            grid-column: 1 / -1;
            justify-content: flex-start;
            padding-top: 0.35rem;
            border-top: 1px solid rgba(16, 62, 24, 0.08);
        }
    }

    @media (max-width: 480px) {
        .docpub-card__actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            inline-size: 100%;
        }

        .docpub-btn {
            inline-size: 100%;
        }
    }

    /* Visor modal nativo <dialog> (carga bajo demanda) */
    dialog.docpub-dialog {
        margin: auto;
        padding: 0;
        border: 1px solid rgba(16, 62, 24, 0.18);
        border-radius: 1.25rem;
        inline-size: min(1040px, calc(100vw - 1.5rem));
        block-size: min(88dvh, 820px);
        background: #ffffff;
        color: #122917;
        box-shadow: 0 30px 64px -18px rgba(4, 20, 8, 0.55);
        overflow: hidden;
    }

    dialog.docpub-dialog[open] {
        display: flex;
        flex-direction: column;
    }

    dialog.docpub-dialog:modal {
        overscroll-behavior: contain;
    }

    dialog.docpub-dialog::backdrop {
        background: rgba(6, 24, 10, 0.66);
        backdrop-filter: blur(4px);
        overflow: hidden;
        overscroll-behavior: contain;
    }

    .docpub-dialog__head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.9rem 1.2rem;
        background: linear-gradient(135deg, #0f3a18 0%, #175825 100%);
        color: #ffffff;
        flex-shrink: 0;
    }

    .docpub-dialog__meta {
        min-inline-size: 0;
        flex: 1 1 220px;
    }

    .docpub-dialog__title {
        margin: 0;
        font-size: 1.02rem;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.3;
    }

    .docpub-dialog__tools {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        flex-shrink: 0;
    }

    .docpub-dialog__tool-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
        min-block-size: 38px;
        padding: 0.38rem 0.85rem;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff !important;
        font-size: 0.8rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .docpub-dialog__tool-btn:hover {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff !important;
    }

    .docpub-dialog__close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        inline-size: 38px;
        block-size: 38px;
        border-radius: 999px;
        border: 1px solid rgba(255, 255, 255, 0.28);
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        cursor: pointer;
    }

    .docpub-dialog__close:hover {
        background: rgba(255, 255, 255, 0.28);
    }

    .docpub-dialog__tool-btn:focus-visible,
    .docpub-dialog__close:focus-visible {
        outline: 2px solid #ffffff;
        outline-offset: 2px;
    }

    .docpub-dialog__frame-wrap {
        position: relative;
        flex: 1 1 auto;
        min-block-size: 0;
        background: #edf3ee;
    }

    .docpub-dialog__frame {
        display: block;
        inline-size: 100%;
        block-size: 100%;
        border: 0;
    }

    @media (prefers-reduced-motion: reduce) {
        .docpub-card,
        .docpub-btn {
            transition: none;
        }
    }
</style>

<main class="docpub-web">
    <section class="docpub-hero" aria-labelledby="docpub-web-heading">
        <div class="docpub-hero__inner">
            <div>
                <div class="docpub-hero__eyebrow">
                    <span class="docpub-hero__dot" aria-hidden="true"></span>
                    <span>Transparencia Institucional</span>
                </div>
                <h1 id="docpub-web-heading" class="docpub-hero__title">Documentos al Público</h1>
                <p class="docpub-hero__sub">
                    Consulta, previsualiza o descarga en formato PDF las políticas, reglamentos y procedimientos oficiales de Palmas Oleaginosas Bucarelia S.A.S.
                </p>
            </div>

            <div class="docpub-hero__stat" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                </svg>
                <span>{{ $documentos->count() }} {{ $documentos->count() === 1 ? 'documento PDF' : 'documentos PDF' }}</span>
            </div>
        </div>
    </section>

    <div class="docpub-main">
        <search>
            <div class="docpub-search-bar">
                <div class="docpub-search-field">
                    <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <label for="docpub-web-search" class="visually-hidden">Buscar documento público</label>
                    <input
                        id="docpub-web-search"
                        type="search"
                        class="docpub-search-input"
                        placeholder="Buscar por nombre del documento o tema..."
                        autocomplete="off"
                    >
                </div>

                <span
                    id="docpub-web-count"
                    class="docpub-count-pill"
                    aria-live="polite"
                    data-total="{{ $documentos->count() }}"
                >
                    {{ $documentos->count() }} {{ $documentos->count() === 1 ? 'documento disponible' : 'documentos disponibles' }}
                </span>
            </div>
        </search>

        <section class="docpub-list" aria-label="Listado de documentos públicos disponibles">
            @forelse ($documentos as $documento)
                @php
                    $nombreArchivo = basename($documento->archivo ?? '');
                    $pdfUrl = $nombreArchivo !== ''
                        ? asset('storage/documentos_publicos/' . rawurlencode($nombreArchivo))
                        : '#';
                @endphp

                <article
                    class="docpub-card"
                    data-doc-item
                    data-search-text="{{ mb_strtolower($documento->titulo . ' ' . $documento->descripcion) }}"
                >
                    <div class="docpub-card__icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                        </svg>
                        <span class="docpub-card__icon-label">PDF</span>
                    </div>

                    <div class="docpub-card__content">
                        <h2 class="docpub-card__title">{{ $documento->titulo }}</h2>
                        <p class="docpub-card__desc">{{ $documento->descripcion }}</p>
                    </div>

                    <div class="docpub-card__actions">
                        <button
                            type="button"
                            class="docpub-btn docpub-btn--preview"
                            data-preview-btn
                            data-doc-title="{{ $documento->titulo }}"
                            data-doc-url="{{ $pdfUrl }}"
                            data-doc-file="{{ $nombreArchivo }}"
                        >
                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                            <span>Vista previa</span>
                        </button>

                        <a
                            href="{{ $pdfUrl }}"
                            class="docpub-btn docpub-btn--download"
                            download="{{ $nombreArchivo }}"
                        >
                            <svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                            <span>Descargar</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="docpub-empty">
                    <h2 class="docpub-empty__title">No hay documentos publicados por ahora</h2>
                    <p class="docpub-empty__text">Cuando se publiquen documentos institucionales aparecerán disponibles aquí.</p>
                </div>
            @endforelse

            <div id="docpub-web-empty-search" class="docpub-empty" hidden>
                <h2 class="docpub-empty__title">Sin coincidencias</h2>
                <p class="docpub-empty__text">Intenta con otras palabras clave para encontrar el documento que buscas.</p>
            </div>
        </section>
    </div>
</main>

<dialog id="docpub-viewer-dialog" class="docpub-dialog" closedby="any" aria-labelledby="docpub-viewer-title">
    <div class="docpub-dialog__head">
        <div class="docpub-dialog__meta">
            <h1 id="docpub-viewer-title" class="docpub-dialog__title">Documento público</h1>
        </div>

        <div class="docpub-dialog__tools">
            <a id="docpub-viewer-external" href="#" target="_blank" rel="noopener noreferrer" class="docpub-dialog__tool-btn">
                <span>Abrir aparte</span>
                <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                </svg>
            </a>

            <a id="docpub-viewer-download" href="#" download class="docpub-dialog__tool-btn">
                <span>Descargar PDF</span>
            </a>

            <button type="button" id="docpub-viewer-close" class="docpub-dialog__close" aria-label="Cerrar vista previa" autofocus>
                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>
    </div>

    <div class="docpub-dialog__frame-wrap">
        <iframe id="docpub-viewer-frame" class="docpub-dialog__frame" src="about:blank" title="Vista previa del documento PDF"></iframe>
    </div>
</dialog>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('docpub-web-search');
        const countLabel = document.getElementById('docpub-web-count');
        const items = Array.from(document.querySelectorAll('article[data-doc-item]'));
        const emptySearch = document.getElementById('docpub-web-empty-search');
        const total = Number(countLabel?.getAttribute('data-total') || items.length);

        const dialog = document.getElementById('docpub-viewer-dialog');
        const viewerTitle = document.getElementById('docpub-viewer-title');
        const viewerFrame = document.getElementById('docpub-viewer-frame');
        const viewerExternal = document.getElementById('docpub-viewer-external');
        const viewerDownload = document.getElementById('docpub-viewer-download');
        const closeBtn = document.getElementById('docpub-viewer-close');

        const updateCount = (visible, hasQuery) => {
            if (!countLabel) return;
            if (hasQuery) {
                countLabel.textContent = `${visible} ${visible === 1 ? 'resultado' : 'resultados'} de ${total}`;
            } else {
                countLabel.textContent = `${total} ${total === 1 ? 'documento disponible' : 'documentos disponibles'}`;
            }
        };

        searchInput?.addEventListener('input', () => {
            const term = searchInput.value.trim().toLowerCase();
            let visible = 0;

            items.forEach((item) => {
                const text = item.getAttribute('data-search-text') || '';
                const matches = term === '' || text.includes(term);
                item.hidden = !matches;
                if (matches) visible += 1;
            });

            if (emptySearch) {
                emptySearch.hidden = !(term !== '' && visible === 0 && items.length > 0);
            }

            updateCount(visible, term !== '');
        });

        // Light-dismiss fallback cuando closedby no está soportado
        if (dialog && !('closedBy' in HTMLDialogElement.prototype)) {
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

        dialog?.addEventListener('close', () => {
            dialog.returnValue = '';
            if (viewerFrame) viewerFrame.src = 'about:blank';
        });

        closeBtn?.addEventListener('click', () => {
            dialog?.close('close');
        });

        document.addEventListener('click', (event) => {
            const btn = event.target instanceof Element ? event.target.closest('button[data-preview-btn]') : null;
            if (!btn || !dialog) return;

            const title = btn.getAttribute('data-doc-title') || 'Documento público';
            const url = btn.getAttribute('data-doc-url') || '#';
            const file = btn.getAttribute('data-doc-file') || '';
            if (url === '#') return;

            if (viewerTitle) viewerTitle.textContent = title;
            if (viewerExternal) viewerExternal.href = url;
            if (viewerDownload) {
                viewerDownload.href = url;
                if (file) {
                    viewerDownload.setAttribute('download', file);
                } else {
                    viewerDownload.removeAttribute('download');
                }
            }
            if (viewerFrame) viewerFrame.src = url;

            dialog.showModal();
        });
    });
</script>
@endsection
