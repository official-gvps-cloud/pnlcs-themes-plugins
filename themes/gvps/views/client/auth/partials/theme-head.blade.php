{{-- GVPS auth shell: favicon, theme tokens and the shared sign-in design system. --}}
@if(!empty($customFavicon))
<link rel="icon" href="{{ $customFavicon }}">
@endif
@if(!empty($themeCssVars))
<style id="theme-vars">{!! $themeCssVars !!}</style>
@endif
<style>
    :root{
        --card: var(--theme-card-bg, #ffffff);
        --border: var(--theme-border-color, #d0d7de);
        --text: var(--theme-text-color, #1f2328);
        --muted: var(--theme-muted-color, #59636e);
        --auth-accent: #0969da;
        --auth-success: #2da44e;
        --auth-radius: 8px;
    }
    *{box-sizing:border-box}
    html,body{min-height:100%}
    body{
        font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", "Noto Sans", Helvetica, Arial, sans-serif !important;
        background: #f6f8fa !important;
        color: #1f2328 !important;
        margin:0; padding:32px 20px !important;
        min-height:100vh;
        display:flex; flex-direction:column; align-items:center; justify-content:center;
        font-size:14px !important;
        -webkit-font-smoothing:antialiased;
    }
    /* centered stack: brand above the card */
    body > div{width:100%;max-width:440px;margin:0 auto}
    .login-box,.register-box{max-width:440px !important;width:100%;margin:0 auto}
    .register-box{max-width:520px !important}

    .login-logo,.brand{text-align:center;margin-bottom:22px !important}
    .login-logo h1{font-size:24px !important;font-weight:800 !important;letter-spacing:-.03em;color:#1f2328 !important;margin:0 0 4px !important}
    .login-logo p{font-size:13px !important;color:#59636e !important;margin:0 !important}
    .login-logo img,.brand img{margin:0 auto;display:block}

    .card{
        background:#ffffff !important;
        border:1px solid #d0d7de !important;
        border-radius:8px !important;
        box-shadow:0 1px 0 rgba(31,35,40,.04) !important;
        overflow:hidden;
    }
    .card-body{padding:26px 28px !important}
    .card h1,.card h2{font-size:20px !important;font-weight:700 !important;letter-spacing:-.02em;color:#1f2328 !important;margin:0 0 4px !important}
    .card p.sub{color:#59636e !important;font-size:13.5px !important;margin:0 0 20px !important}

    .form-group,.fg{margin-bottom:14px !important}
    .form-label,.fl{
        display:block;font-size:12.5px !important;font-weight:600 !important;
        color:#1f2328 !important;margin-bottom:5px !important;
    }
    .form-control,.fc,input[type=text].fc,input[type=email],input[type=password]{
        display:block;width:100% !important;height:34px !important;
        padding:6px 11px !important;font-size:13.5px !important;
        color:#1f2328 !important;background:#ffffff !important;
        border:1px solid #d0d7de !important;border-radius:6px !important;
        outline:none !important;transition:border-color .12s,box-shadow .12s;
        font-family:inherit !important;
    }
    .form-control:focus,.fc:focus{
        border-color:#0969da !important;
        box-shadow:0 0 0 3px rgba(9,105,218,.3) !important;
    }
    select.form-control{height:34px !important;cursor:pointer}
    .form-row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    @media(max-width:520px){.form-row{grid-template-columns:1fr}}

    .btn{
        display:inline-flex !important;align-items:center !important;justify-content:center !important;gap:6px;
        height:34px !important;padding:0 14px !important;width:100% !important;
        border-radius:6px !important;font-size:13.5px !important;font-weight:600 !important;
        cursor:pointer;text-decoration:none;font-family:inherit !important;
        border:1px solid #d0d7de !important;background:#f6f8fa !important;color:#1f2328 !important;
        transition:background .12s,border-color .12s;
    }
    .btn:hover{background:#eaeef2 !important}
    .btn-primary{
        background:#2da44e !important;border-color:rgba(31,35,40,.15) !important;color:#fff !important;
    }
    .btn-primary:hover{background:#2c974b !important;color:#fff !important}

    .alert{
        background:#ffebe9 !important;border:1px solid #ffc1bc !important;
        color:#a40e26 !important;border-radius:6px !important;
        padding:10px 12px !important;font-size:13px !important;margin-bottom:14px !important;
    }
    .as{background:#dafbe1 !important;border:1px solid #a7e3b8 !important;color:#1a7f37 !important;padding:10px 12px !important;border-radius:6px !important;margin-bottom:14px !important;font-size:13px !important}
    .ae{background:#ffebe9 !important;border:1px solid #ffc1bc !important;color:#a40e26 !important;padding:10px 12px !important;border-radius:6px !important;margin-bottom:14px !important;font-size:13px !important}

    .remember-row{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:16px !important}
    .remember-row label{display:flex;align-items:center;gap:6px;font-size:13px !important;color:#59636e !important;cursor:pointer}
    .remember-row a{font-size:13px !important;color:#0969da !important;text-decoration:none}
    .remember-row a:hover{text-decoration:underline}
    .register-link,.login-link{text-align:center !important;margin-top:18px !important;font-size:13px !important;color:#59636e !important}
    .register-link a,.login-link a,a{color:#0969da;font-weight:500;text-decoration:none}
    .register-link a:hover,.login-link a:hover,a:hover{text-decoration:underline}
    .field-note{font-size:12px !important;color:#59636e !important;margin-top:3px !important}
    input[type=checkbox],input[type=radio]{accent-color:#0969da}

    /* ---- dark mode (GitHub dark) ---- */
    [data-theme="dark"] body{background:#0d1117 !important;color:#e6edf3 !important}
    [data-theme="dark"] .card{background:#161b22 !important;border-color:#30363d !important}
    [data-theme="dark"] .login-logo h1,
    [data-theme="dark"] .card h1,
    [data-theme="dark"] .card h2,
    [data-theme="dark"] .form-label,
    [data-theme="dark"] .fl{color:#e6edf3 !important}
    [data-theme="dark"] .login-logo p,
    [data-theme="dark"] .card p.sub,
    [data-theme="dark"] .remember-row label,
    [data-theme="dark"] .register-link,
    [data-theme="dark"] .login-link{color:#9198a1 !important}
    [data-theme="dark"] .form-control,
    [data-theme="dark"] .fc{background:#0d1117 !important;border-color:#3d444d !important;color:#e6edf3 !important}
    [data-theme="dark"] .btn{background:#21262d !important;border-color:#3d444d !important;color:#e6edf3 !important}
    [data-theme="dark"] .btn-primary{background:#238636 !important;border-color:rgba(240,246,252,.1) !important;color:#fff !important}
    [data-theme="dark"] .btn-primary:hover{background:#2ea043 !important}
    [data-theme="dark"] .alert{background:rgba(248,81,73,.15) !important;border-color:rgba(248,81,73,.4) !important;color:#f85149 !important}
    [data-theme="dark"] .as{background:rgba(46,160,67,.15) !important;border-color:rgba(46,160,67,.4) !important;color:#3fb950 !important}
    [data-theme="dark"] .ae{background:rgba(248,81,73,.15) !important;border-color:rgba(248,81,73,.4) !important;color:#f85149 !important}
    [data-theme="dark"] a{color:#58a6ff}
</style>
{{-- GVPS appearance layer (style/scheme switcher) --}}
@include('gvps.appearance-head')

