<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('client.auth.login_title') }} - {{ company_name() }}</title>
    @include('partials.seo-meta', ['title' => __('client.auth.login_title').' - '.company_name()])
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
<div class="login-box">
    <div class="login-logo">
        @if(!empty($customLogo))
            <img src="{{ $customLogo }}" alt="{{ company_name() }}">
        @else
            <img class="gvps-logo-img" alt="{{ company_name() }}" hidden>
            <h1>{{ company_name() }}</h1>
        @endif
        <p>{{ __('client.auth.client_area') }}</p>
    </div>
    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('client.login.submit') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">{{ __('common.form.email_address') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="form-control" placeholder="you@example.com">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">{{ __('common.form.password') }}</label>
                    <input type="password" id="password" name="password" required class="form-control" placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;">
                </div>
                <div class="remember-row">
                    <label>
                        <input type="checkbox" name="remember"> {{ __('client.auth.remember_me') }}
                    </label>
                    <a href="{{ route("client.password.request") }}">{{ __('client.auth.forgot_password') }}</a>
                </div>
                @include('client.partials.recaptcha', ['form' => 'login'])
                <button type="submit" class="btn btn-primary">{{ __('client.auth.sign_in') }}</button>
            </form>
            @include('client.partials.google-button')
        </div>
    </div>
    <div class="register-link">
        {{ __('client.auth.no_account') }} <a href="{{ route('client.register') }}">{{ __('common.actions.register') }}</a>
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
