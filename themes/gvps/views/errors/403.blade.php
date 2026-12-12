@php
    // The site's name; a 403 can be served before the database is reachable.
    try { $errorSite = company_name(); } catch (\Throwable) { $errorSite = config('app.name'); }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ __('errors.403.title') }} - {{ $errorSite }}</title>
@if(!empty($themeCssVars))
<style id="theme-vars">{!! $themeCssVars !!}</style>
@endif
@if(!empty($activeThemeAssets))
<link rel="stylesheet" href="{{ $activeThemeAssets }}/css/theme.css">
@else
<style>
    :root{--bg:#F4F7FB;--card:#FFFFFF;--border:#E1E8F0;--text:#172033;--muted:#66758A;--subtle:#8A97AB;--accent:#2878E5;--danger:#C43D4B;--warning:#A96808;--nav-bg:#17243A;--radius:8px;--radius-lg:12px;--radius-sm:6px;--shadow:0 1px 2px rgba(23,36,58,.06);--shadow-lg:0 8px 24px rgba(23,36,58,.16);--font-sans:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI','Noto Sans',Helvetica,Arial,sans-serif;--font-mono:ui-monospace,SFMono-Regular,'SF Mono',Menlo,Consolas,monospace}
    :root[data-theme="dark"]{--bg:#101722;--card:#182334;--border:#2A384C;--text:#E8EEF7;--muted:#A5B2C5;--subtle:#71809A;--accent:#78AEFF;--nav-bg:#0D1521}
    *{margin:0;padding:0;box-sizing:border-box}body{font-family:var(--font-sans);background:var(--bg);color:var(--text);-webkit-font-smoothing:antialiased}
    .gvps-error .mark svg{stroke:var(--warning)}.gvps-error .code .dot{background:var(--warning)}
</style>
@endif
</head>
<body>
<div class="gvps-error">
<div class="c">
    <div class="mark"><svg viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg></div>
    <div class="code"><span class="dot"></span>HTTP 403 · forbidden</div>
    <h1>{{ __('errors.403.title') }}</h1>
    <p>{{ __('errors.403.message') }}</p>
    <div class="actions">
        <a href="{{ url('/') }}" class="btn btn-primary">{{ __('errors.go_home') }}</a>
        <a href="javascript:history.back()" class="btn btn-default">&larr; Go back</a>
    </div>
    <div class="foot">{{ $errorSite }}</div>
</div>
</div>
</body>
</html>
