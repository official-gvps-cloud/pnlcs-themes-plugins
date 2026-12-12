<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('client.auth.reset_password_title') }} - {{ company_name() }}</title>
    @include('partials.seo-meta', ['title' => __('client.auth.reset_password_title').' - '.company_name()])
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
            <h1>{{ __('client.auth.reset_password') }}</h1>

            @if($errors->any())
            <div class="ae" role="alert">
                @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('client.password.update.reset') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="form-group">
                    <label class="form-label" for="email">{{ __('common.form.email') }}</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ $email ?? old('email') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">{{ __('common.form.new_password') }}</label>
                    <input type="password" id="password" name="password" class="form-control" minlength="8" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">{{ __('common.form.confirm_password') }}</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">{{ __('client.auth.reset_password') }}</button>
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
