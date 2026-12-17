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
        echo view()->file(resource_path('views/client/auth/forgot-password.blade.php'), $__data)->render();
        return;
    }
@endphp
@extends('client.auth.split')

@section('auth-title', __('client.auth.forgot_password_title'))
@section('auth-panel-title', __('client.auth.client_area'))

@section('auth-form')
    <h1>{{ __('client.auth.forgot_password_heading') }}</h1>
    <p class="cz-auth__sub">{{ __('client.auth.forgot_password_subtitle') }}</p>
    @if(session('success'))
        <div class="cz-auth__alert cz-auth__alert--success" role="status">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="cz-auth__alert" role="alert">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form class="cz-auth__form" method="POST" action="{{ route('client.password.email') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="email">{{ __('common.form.email_address') }}</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="you@example.com" autocomplete="email" required>
        </div>
        @include('client.partials.recaptcha', ['form' => 'password'])
        <button type="submit" class="btn">{{ __('client.auth.send_reset_link') }}</button>
    </form>
    <p class="cz-auth__footnote">
        <a href="{{ route('client.login') }}">{{ __('client.auth.back_to_login') }}</a>
    </p>
@endsection
