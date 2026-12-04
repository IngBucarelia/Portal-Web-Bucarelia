<style>
    .sgc-form-page {
        max-width: 900px;
        margin-inline: auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .sgc-form-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
    }

    .sgc-form-title {
        margin: 0;
        color: #173c20;
        font-size: clamp(1.35rem, 1.1rem + .8vw, 1.8rem);
        font-weight: 750;
        letter-spacing: -.025em;
    }

    .sgc-form-subtitle {
        margin: .35rem 0 0;
        color: #607365;
        font-size: .9rem;
    }

    .sgc-form-card {
        padding: clamp(1rem, 3vw, 1.75rem);
        border: 1px solid #e2eae3;
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 14px 28px -24px rgba(16, 48, 23, .35);
    }

    .sgc-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .sgc-form-field {
        display: flex;
        flex-direction: column;
        gap: .38rem;
        min-width: 0;
        margin-bottom: 1rem;
    }

    .sgc-form-field--full {
        grid-column: 1 / -1;
    }

    .sgc-form-label {
        color: #35523b;
        font-size: .8rem;
        font-weight: 700;
    }

    .sgc-form-control {
        width: 100%;
        min-height: 44px;
        padding: .62rem .75rem;
        border: 1px solid #d5e0d7;
        border-radius: .65rem;
        background: #fff;
        color: #1d2c20;
        font: inherit;
        font-size: .9rem;
    }

    textarea.sgc-form-control {
        min-height: 112px;
        resize: vertical;
    }

    .sgc-form-control:focus {
        border-color: #3c8750;
        outline: 3px solid rgba(60, 135, 80, .14);
    }

    .sgc-form-control:disabled {
        background: #f1f5f2;
        color: #7a887d;
        cursor: not-allowed;
    }

    .sgc-form-check {
        display: flex;
        align-items: flex-start;
        gap: .65rem;
        padding: .85rem .95rem;
        border: 1px solid #dce9df;
        border-radius: .75rem;
        background: #f6faf7;
        color: #23432b;
        cursor: pointer;
    }

    .sgc-form-check input {
        width: 18px;
        height: 18px;
        margin: .1rem 0 0;
        accent-color: #17612c;
        flex: 0 0 auto;
    }

    .sgc-form-check strong,
    .sgc-form-check small {
        display: block;
    }

    .sgc-form-check small {
        margin-top: .18rem;
        color: #68796d;
        font-size: .78rem;
        line-height: 1.4;
    }

    .sgc-form-help {
        margin: 0;
        color: #68796d;
        font-size: .78rem;
    }

    .sgc-form-error {
        color: #b91c1c;
        font-size: .78rem;
    }

    .sgc-form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: .55rem;
        padding-top: .5rem;
        border-top: 1px solid #edf1ed;
    }

    .sgc-form-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: .55rem .95rem;
        border: 1px solid transparent;
        border-radius: .65rem;
        font: inherit;
        font-size: .84rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .sgc-form-button--primary {
        background: #17612c;
        color: #fff;
    }

    .sgc-form-button--primary:hover {
        background: #104c21;
        color: #fff;
    }

    .sgc-form-button--cancel {
        border-color: #dce5de;
        background: #f5f7f5;
        color: #425348;
    }

    .sgc-form-button--cancel:hover {
        background: #e9efea;
        color: #273d2c;
    }

    @media (max-width: 640px) {
        .sgc-form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
