<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('client.invite.title') }} - {{ company_name() }}</title>
    @include('partials.seo-meta', ['title' => __('client.invite.title').' - '.company_name()])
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
            <h1>{{ __('client.invite.title') }}</h1>
            <p class="sub">{{ __('client.invite.intro', ['company' => company_name(), 'account' => trim(($account->company_name ?: $account->first_name.' '.$account->last_name)), 'email' => $invite->email]) }}</p>

            @if($errors->any())
            <div class="ae" role="alert">
                @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
                @endforeach
            </div>
            @endif

            @if($hasLogin)
                @if($signedInAs && $signedInAs->email === $invite->email)
                    <form method="POST" action="{{ route('client.invite.accept', $token) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary">{{ __('client.invite.accept') }}</button>
                    </form>
                @else
                    <p>{{ __('client.invite.sign_in_first', ['email' => $invite->email]) }}</p>
                    <a class="btn btn-primary" href="{{ route('client.login') }}" style="text-align:center;">{{ __('client.invite.sign_in') }}</a>
                @endif
            @else
                <form method="POST" action="{{ route('client.invite.accept', $token) }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="email">{{ __('common.form.email') }}</label>
                        <input type="email" id="email" class="form-control" value="{{ $invite->email }}" disabled>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="first_name">{{ __('common.form.first_name') }}</label>
                        <input type="text" id="first_name" name="first_name" class="form-control" value="{{ old('first_name') }}" required maxlength="255">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="last_name">{{ __('common.form.last_name') }}</label>
                        <input type="text" id="last_name" name="last_name" class="form-control" value="{{ old('last_name') }}" required maxlength="255">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password">{{ __('common.form.new_password') }}</label>
                        <input type="password" id="password" name="password" class="form-control" minlength="8" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">{{ __('common.form.confirm_password') }}</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">{{ __('client.invite.create_and_accept') }}</button>
                </form>
            @endif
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
