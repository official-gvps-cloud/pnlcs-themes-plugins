<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('client.auth.2fa_title') }} - {{ company_name() }}</title>
    @include('partials.seo-meta', ['title' => __('client.auth.2fa_title').' - '.company_name()])
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('client.auth.partials.theme-head')
    {!! hook_output('ClientAreaHeadOutput', ['user' => auth()->user()]) !!}
    @include('client.auth.partials.appearance-resolver')
    @include('partials.locale-alternates')
</head>
<body class="gvps-auth">
<div>
    @include('client.auth.partials.brand')
    <div class="card">
        <div class="card-body">
            <h2 class="text-center">{{ __('client.auth.2fa_heading') }}</h2>
            <p class="sub text-center">{{ __('client.auth.2fa_subtitle') }}</p>

            @if($errors->any())
            <div class="alert" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('client.2fa.verify.submit') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="code">{{ __('client.auth.verification_code') }}</label>
                    <input type="text" id="code" name="code" class="form-control gvps-code-input" autofocus autocomplete="one-time-code" inputmode="numeric" maxlength="9" placeholder="000000" style="margin:0 auto;">
                </div>
                <button type="submit" class="btn btn-primary">{{ __('client.auth.verify') }}</button>
            </form>

            <p class="field-note text-center" style="margin-top:14px;">{{ __('client.auth.backup_code_hint') }}</p>

            <form method="POST" action="{{ route('client.logout') }}" class="text-center" style="margin-top:8px;">
                @csrf
                <button type="submit" style="background:none;border:none;color:var(--muted);cursor:pointer;font-size:13px;font-family:inherit;">{{ __('client.auth.cancel_logout') }}</button>
            </form>
        </div>
    </div>
</div>
<script>
(function () {
    var img = document.querySelector(".gvps-logo-img");
    if (!img) return;
    var raw = getComputedStyle(document.documentElement).getPropertyValue("--gvps-logo-url").trim();
    var m = raw.match(/^url\(["']?(.*?)["']?\)$/);
    if (m && m[1]) {
        img.src = m[1];
        img.hidden = false;
        var h = img.parentElement.querySelector("h1");
        if (h) h.style.display = "none";
    }
})();
</script>
{!! hook_output('ClientAreaFooterOutput', ['user' => auth()->user()]) !!}
</body>
</html>
