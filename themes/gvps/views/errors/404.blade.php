@php
    // The site's name; a 500 can be the database itself, so never let it fail.
    try { $errorSite = company_name(); } catch (\Throwable) { $errorSite = config('app.name'); }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}" @include('gvps.appearance-attributes')>
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ __('errors.404.title') }} - {{ $errorSite }}</title>
<style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{
        font-family:Inter,-apple-system,BlinkMacSystemFont,"Segoe UI","Noto Sans",Helvetica,Arial,sans-serif;
        background:#f6f8fa;color:#1f2328;display:flex;align-items:center;justify-content:center;
        min-height:100vh;padding:24px;-webkit-font-smoothing:antialiased;
    }
    .c{text-align:center;padding:40px 24px;max-width:560px}
    .mark{
        width:52px;height:52px;margin:0 auto 20px;border-radius:12px;
        display:grid;place-items:center;background:#0d1117;border:1px solid #30363d;
        box-shadow:0 8px 24px rgba(1,4,9,.25);
    }
    .mark svg{width:26px;height:26px;stroke:#56d364;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
    .code{
        display:inline-flex;align-items:center;gap:8px;
        font-family:ui-monospace,SFMono-Regular,"SF Mono",Menlo,Consolas,monospace;
        font-size:12.5px;font-weight:600;color:#59636e;
        background:#ffffff;border:1px solid #d0d7de;border-radius:999px;
        padding:3px 12px;margin-bottom:16px;
    }
    .code .dot{width:7px;height:7px;border-radius:50%;background:#cf222e}
    h1{font-size:28px;font-weight:750;letter-spacing:-.03em;margin:0 0 8px}
    p{color:#59636e;font-size:15px;line-height:1.6;margin-bottom:26px}
    .actions{display:flex;gap:10px;justify-content:center;flex-wrap:wrap}
    a{
        display:inline-flex;align-items:center;gap:6px;
        padding:0 16px;height:36px;border-radius:6px;
        background:#f6f8fa;color:#1f2328;border:1px solid #d0d7de;
        text-decoration:none;font-weight:600;font-size:13.5px;
        transition:background .12s,border-color .12s;
    }
    a:hover{background:#eaeef2}
    a.primary{background:#2da44e;border-color:rgba(31,35,40,.15);color:#fff}
    a.primary:hover{background:#2c974b}
    .foot{margin-top:28px;font-size:12.5px;color:#818b98}
    [data-theme="dark"] body{background:#0d1117;color:#e6edf3}
    [data-theme="dark"] p{color:#9198a1}
    [data-theme="dark"] .code{background:#161b22;border-color:#30363d;color:#9198a1}
    [data-theme="dark"] a{background:#21262d;border-color:#3d444d;color:#e6edf3}
    [data-theme="dark"] a:hover{background:#30363d}
    [data-theme="dark"] a.primary{background:#238636;border-color:rgba(240,246,252,.1);color:#fff}
    [data-theme="dark"] a.primary:hover{background:#2ea043}
    [data-theme="dark"] .foot{color:#6e7681}
</style>
</head>
<body>
<div class="c">
    <div class="mark"><svg viewBox="0 0 24 24"><path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/></svg></div>
    <div class="code"><span class="dot"></span>HTTP 404 · not found</div>
    <h1>{{ __('errors.404.title') }}</h1>
    <p>{{ __('errors.404.message') }}</p>
    <div class="actions">
        <a href="{{ url('/') }}" class="primary">{{ __('errors.go_home') }}</a>
        <a href="javascript:history.back()">&larr; Go back</a>
    </div>
    <div class="foot">{{ $errorSite }}</div>
</div>
</body>
</html>
