<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('auth-title') - {{ company_name() }}</title>
    @include('partials.seo-meta', ['title' => $__env->yieldContent('auth-title').' - '.company_name()])
    @vite(['resources/css/app.css'])
    @if(!empty($customFavicon))
        <link rel="icon" href="{{ $customFavicon }}">
    @endif
    @if(!empty($themeCssVars))
        <style id="theme-vars">{!! $themeCssVars !!}</style>
    @endif
    {!! hook_output('ClientAreaHeadOutput', ['user' => auth()->user()]) !!}
    @if(!empty($activeThemeAssets))
        <link rel="stylesheet" href="{{ rtrim($activeThemeAssets, '/') }}/css/auth.css?v=1.3.3">
    @endif
    @include('partials.locale-alternates')
</head>
<body class="cz-auth">
    <main class="cz-auth__shell">
        <aside class="cz-auth__brand-panel" aria-label="{{ __('client.auth.client_area') }}">
            <div class="cz-auth__brand-panel-inner">
                @include('client.auth.shared-brand')
                <div class="cz-auth__brand-copy">
                    <h2>@yield('auth-panel-title', __('client.auth.client_area'))</h2>
                </div>
                <div class="cz-auth__brand-orbit" aria-hidden="true"></div>
            </div>
        </aside>
        <section class="cz-auth__content" aria-label="@yield('auth-title')">
            <div class="cz-auth__form-wrap">
                @yield('auth-form')
            </div>
        </section>
    </main>
    {!! hook_output('ClientAreaFooterOutput', ['user' => auth()->user()]) !!}
</body>
</html>
