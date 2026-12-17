@php
    $czAuthSplitEnabled = false;
    try {
        $czAddonManager = app(\App\Services\AddonManager::class);
        $czAuthSplitEnabled = app(\App\Services\ThemeManager::class)->getActiveSlug() === 'cloudzy'
            && $czAddonManager->find('cloudzy_studio') !== null
            && $czAddonManager->isActive('cloudzy_studio');
    } catch (\Throwable) {
        $czAuthSplitEnabled = false;
    }
    if (! $czAuthSplitEnabled) {
        echo view()->file(resource_path('views/client/auth/login.blade.php'), $__data)->render();
        return;
    }
@endphp
@extends('client.auth.split')

@section('auth-title', __('client.auth.login_title'))
@section('auth-panel-title', __('client.auth.client_area'))

@section('auth-form')
    <h1>{{ __('client.auth.sign_in') }}</h1>
    <p class="cz-auth__sub">{{ __('client.auth.client_area') }}</p>
    @if($errors->any())
        <div class="cz-auth__alert" role="alert">{{ $errors->first() }}</div>
    @endif

    <form class="cz-auth__form" method="POST" action="{{ route('client.login.submit') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="email">{{ __('common.form.email_address') }}</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="form-control" placeholder="you@example.com">
        </div>
        <div class="form-group">
            <label class="form-label" for="password">{{ __('common.form.password') }}</label>
            <input type="password" id="password" name="password" required autocomplete="current-password" class="form-control">
        </div>
        <div class="cz-auth__remember">
            <label for="remember"><input id="remember" type="checkbox" name="remember"> {{ __('client.auth.remember_me') }}</label>
            <a href="{{ route('client.password.request') }}">{{ __('client.auth.forgot_password') }}</a>
        </div>
        @include('client.partials.recaptcha', ['form' => 'login'])
        <button type="submit" class="btn">{{ __('client.auth.sign_in') }}</button>
    </form>
    @include('client.partials.google-button')
    <p class="cz-auth__footnote">
        {{ __('client.auth.no_account') }} <a href="{{ route('client.register') }}">{{ __('common.actions.register') }}</a>
    </p>
@endsection
