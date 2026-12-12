@php($company = $companyName ?? config('app.name'))
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ __('client.maintenance.title') }} — {{ $company }}</title>
@if(!empty($themeCssVars))
<style id="theme-vars">{!! $themeCssVars !!}</style>
@endif
@if(!empty($activeThemeAssets))
<link rel="stylesheet" href="{{ $activeThemeAssets }}/css/theme.css">
@else
<style>
    :root{--bg:#F4F7FB;--card:#FFFFFF;--border:#E1E8F0;--text:#172033;--muted:#66758A;--subtle:#8A97AB;--accent:#2878E5;--danger:#C43D4B;--nav-bg:#17243A;--radius:8px;--radius-lg:12px;--radius-sm:6px;--shadow:0 1px 2px rgba(23,36,58,.06);--shadow-lg:0 8px 24px rgba(23,36,58,.16);--font-sans:'Inter',-apple-system,BlinkMacSystemFont,'Segoe UI','Noto Sans',Helvetica,Arial,sans-serif;--font-mono:ui-monospace,SFMono-Regular,'SF Mono',Menlo,Consolas,monospace}
    :root[data-theme="dark"]{--bg:#101722;--card:#182334;--border:#2A384C;--text:#E8EEF7;--muted:#A5B2C5;--subtle:#71809A;--accent:#78AEFF;--nav-bg:#0D1521}
    *{margin:0;padding:0;box-sizing:border-box}body{font-family:var(--font-sans);background:var(--bg);color:var(--text);-webkit-font-smoothing:antialiased}
    .gvps-error .mark svg{stroke:var(--accent)}.gvps-error .code .dot{background:var(--accent)}
</style>
@endif
</head>
<body>
<div class="gvps-error">
<div class="c">
    <div class="mark"><svg viewBox="0 0 24 24"><path d="M14.7 6.3a4 4 0 00-5.4 5.4L3 18v3h3l6.3-6.3a4 4 0 005.4-5.4l-2.6 2.6-2.1-.7-.7-2.1 2.4-2.8z"/></svg></div>
    <div class="code"><span class="dot"></span>{{ $company }}</div>
    <h1>{{ __('client.maintenance.title') }}</h1>
    <p>{{ __('client.maintenance.body') }}</p>
    <div class="actions">
        <a href="javascript:location.reload()" class="btn btn-primary">{{ __('errors.419.refresh') }}</a>
    </div>
    <div class="foot">{{ $company }}</div>
</div>
</div>
</body>
</html>
