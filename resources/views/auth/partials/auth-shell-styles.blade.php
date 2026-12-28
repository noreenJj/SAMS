<style>
    :root {
        --sams-blue: rgb(0, 143, 245);
        --sams-blue-dark: rgb(16, 140, 230);
        --sams-blue-soft: #e8f4fe;
        --sams-text: #1f2933;
        --sams-muted: #5f6b76;
        --sams-line: #d9e2ec;
        --sams-soft: #f4f8fb;
        --sams-white: #ffffff;
        --sams-danger: #b42318;
        --sams-danger-bg: #fef3f2;
        --sams-danger-line: #fecdca;
        --sams-success: #067647;
        --sams-success-bg: #ecfdf3;
        --sams-success-line: #abefc6;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    html, body { min-height: 100%; }

    body {
        font-family: 'Source Sans 3', 'Segoe UI', sans-serif;
        color: var(--sams-text);
        background: var(--sams-soft);
        min-height: 100vh;
    }

    .skip-link {
        position: absolute;
        left: -999px;
        top: 8px;
        background: var(--sams-white);
        color: var(--sams-blue);
        padding: 8px 12px;
        z-index: 20;
        border: 1px solid var(--sams-line);
    }
    .skip-link:focus { left: 8px; }

    .auth-page {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .auth-topbar {
        background: var(--sams-white);
        border-bottom: 3px solid var(--sams-blue);
        padding: 12px 20px;
    }

    .auth-topbar-inner {
        max-width: 1080px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .auth-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: inherit;
        min-width: 0;
    }

    .auth-brand img.coat {
        height: 52px;
        width: auto;
        flex-shrink: 0;
    }

    .auth-brand img.tantrade {
        height: 42px;
        width: auto;
        flex-shrink: 0;
    }

    .auth-brand-copy {
        min-width: 0;
    }

    .auth-brand-copy strong {
        display: block;
        font-size: 16px;
        font-weight: 700;
        line-height: 1.2;
        color: var(--sams-text);
    }

    .auth-brand-copy span {
        display: block;
        font-size: 13px;
        color: var(--sams-muted);
        line-height: 1.3;
    }

    .btn-home {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border: 1px solid var(--sams-blue);
        border-radius: 6px;
        background: var(--sams-white);
        color: var(--sams-blue);
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }
    .btn-home:hover,
    .btn-home:focus {
        border-color: var(--sams-blue);
        color: var(--sams-blue);
        background: var(--sams-blue-soft);
        text-decoration: none;
        outline: none;
    }

    .auth-main {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 16px 24px;
    }

    .auth-shell {
        width: 100%;
        max-width: 980px;
        display: grid;
        grid-template-columns: 0.92fr 1.08fr;
        background: var(--sams-white);
        border: 1px solid #c5ddf3;
        box-shadow: 0 12px 32px rgba(0, 143, 245, 0.12);
        overflow: hidden;
    }

    .auth-shell.register-shell {
        max-width: 1080px;
        grid-template-columns: 0.86fr 1.14fr;
        align-items: stretch;
    }

    .auth-aside {
        background: var(--sams-blue);
        color: #fff;
        padding: 36px 32px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 28px;
    }

    .auth-aside h1 {
        font-size: 30px;
        line-height: 1.2;
        font-weight: 700;
        color: #fff;
        margin-bottom: 12px;
    }

    .auth-aside h1 span { color: #fff; }

    .auth-aside p {
        font-size: 16px;
        line-height: 1.55;
        color: rgba(255, 255, 255, 0.92);
    }

    .auth-features {
        list-style: none;
        display: grid;
        gap: 12px;
    }

    .auth-features li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 15px;
        color: #fff;
        line-height: 1.4;
    }

    .auth-features i {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 13px;
        margin-top: 1px;
    }

    .auth-panel {
        padding: 32px 36px 24px;
        background: var(--sams-white);
    }

    .register-shell .auth-panel {
        padding: 24px 32px 20px;
    }

    .register-shell .auth-panel-header { margin-bottom: 16px; }
    .register-shell .form-group { margin-bottom: 12px; }
    .register-shell .auth-aside { padding: 28px; }

    .auth-panel-header { margin-bottom: 22px; }

    .auth-kicker {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: var(--sams-blue);
        margin-bottom: 6px;
    }

    .auth-panel-header h2 {
        font-size: 28px;
        line-height: 1.2;
        font-weight: 700;
        color: var(--sams-text);
        margin-bottom: 6px;
    }

    .auth-panel-header h2.auth-title-accent {
        color: #198754;
    }

    .auth-panel-header p {
        font-size: 15px;
        color: var(--sams-muted);
        line-height: 1.45;
    }

    .alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border-radius: 6px;
        font-size: 14px;
        line-height: 1.45;
        margin-bottom: 18px;
    }

    .alert-danger {
        background: var(--sams-danger-bg);
        color: var(--sams-danger);
        border: 1px solid var(--sams-danger-line);
    }

    .alert-success {
        background: var(--sams-success-bg);
        color: var(--sams-success);
        border: 1px solid var(--sams-success-line);
    }

    .alert ul {
        margin: 6px 0 0 18px;
    }

    .form-grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .form-grid-2 .form-group { margin-bottom: 0; }
    .register-shell .form-grid-2 { margin-bottom: 12px; }

    .form-group { margin-bottom: 16px; }

    .form-group label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: var(--sams-text);
        margin-bottom: 6px;
    }

    .form-group label .required { color: var(--sams-danger); }
    .form-group label .optional {
        color: var(--sams-muted);
        font-weight: 400;
        font-size: 13px;
    }

    .input-wrap { position: relative; }

    .input-wrap .input-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--sams-blue);
        font-size: 16px;
        pointer-events: none;
    }

    .form-group input {
        width: 100%;
        min-height: 46px;
        padding: 10px 12px;
        border: 1px solid #c5d0da;
        border-radius: 6px;
        background: var(--sams-white);
        color: var(--sams-text);
        font-size: 16px;
        font-family: inherit;
    }

    .input-wrap input { padding-left: 40px; }
    .input-wrap.has-toggle input { padding-right: 46px; }

    .form-group input:hover { border-color: #9fb0bf; }

    .form-group input:focus {
        outline: none;
        border-color: var(--sams-blue);
        box-shadow: 0 0 0 3px rgba(0, 143, 245, 0.18);
    }

    .form-group input.is-invalid {
        border-color: var(--sams-danger);
    }

    .toggle-password {
        position: absolute;
        right: 6px;
        top: 50%;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border: 0;
        background: transparent;
        color: var(--sams-muted);
        cursor: pointer;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
    .toggle-password:hover,
    .toggle-password:focus {
        color: var(--sams-blue);
        background: var(--sams-blue-soft);
        outline: none;
    }

    .field-hint,
    .field-error {
        display: block;
        margin-top: 5px;
        font-size: 13px;
        line-height: 1.4;
    }
    .field-hint { color: var(--sams-muted); }
    .field-error { color: var(--sams-danger); }

    .password-rules {
        list-style: none;
        margin: -4px 0 14px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px 14px;
    }
    .password-rules li {
        font-size: 13px;
        color: var(--sams-muted);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .password-rules li.met { color: var(--sams-success); }
    .password-rules i { font-size: 13px; }

    .form-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin: 4px 0 18px;
        flex-wrap: wrap;
    }

    .checkbox-wrapper {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 14px;
        color: var(--sams-text);
    }
    .checkbox-wrapper input {
        width: 16px;
        height: 16px;
        accent-color: var(--sams-blue);
        cursor: pointer;
    }

    .text-link {
        color: var(--sams-blue);
        font-weight: 600;
        text-decoration: none;
        font-size: 14px;
    }
    .text-link:hover,
    .text-link:focus {
        color: var(--sams-blue-dark);
        text-decoration: underline;
        outline: none;
    }

    .btn-submit {
        width: 100%;
        min-height: 48px;
        padding: 12px 16px;
        background: var(--sams-blue);
        color: #fff;
        border: 0;
        border-radius: 6px;
        font-size: 16px;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-submit:hover,
    .btn-submit:focus {
        background: var(--sams-blue-dark);
        outline: none;
    }
    .btn-submit:disabled,
    .btn-submit.loading {
        opacity: 0.75;
        cursor: wait;
        pointer-events: none;
    }

    .auth-switch {
        margin-top: 18px;
        text-align: center;
        font-size: 15px;
        color: var(--sams-muted);
    }

    .auth-footer {
        text-align: center;
        padding: 0 16px 20px;
        font-size: 13px;
        color: var(--sams-muted);
        line-height: 1.5;
    }
    .auth-footer strong { color: var(--sams-text); }

    @media (max-width: 860px) {
        .auth-shell,
        .auth-shell.register-shell {
            grid-template-columns: 1fr;
            max-width: 520px;
        }
        .auth-aside {
            border-bottom: 0;
            padding: 22px 20px;
            gap: 12px;
        }
        .auth-aside h1 { font-size: 24px; margin-bottom: 8px; }
        .auth-features { display: none; }
        .auth-panel { padding: 24px 20px 20px; }
        .auth-panel-header h2 { font-size: 24px; }
        .auth-brand-copy { display: none; }
        .auth-brand img.coat { height: 42px; }
        .auth-brand img.tantrade { height: 34px; }
    }

    @media (max-width: 560px) {
        .form-grid-2 { grid-template-columns: 1fr; gap: 0; }
        .auth-topbar { padding: 10px 12px; }
        .btn-home span { display: none; }
        .auth-main { padding: 16px 12px 24px; align-items: flex-start; }
    }
</style>
