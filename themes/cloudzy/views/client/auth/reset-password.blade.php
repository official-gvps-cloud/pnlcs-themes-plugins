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
        echo view()->file(resource_path('views/client/auth/reset-password.blade.php'), $__data)->render();
        return;
    }
@endphp
@extends('client.auth.split')

@section('auth-title', __('client.auth.reset_password_title'))
@section('auth-panel-title', __('client.auth.client_area'))

@section('auth-form')
    <h1>{{ __('client.auth.reset_password') }}</h1>
    @if($errors->any())
        <div class="cz-auth__alert" role="alert">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form class="cz-auth__form" method="POST" action="{{ route('client.password.update.reset') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="form-group">
            <label class="form-label" for="email">{{ __('common.form.email') }}</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ $email ?? old('email') }}" autocomplete="email" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="password">{{ __('common.form.new_password') }}</label>
            <input type="password" id="password" name="password" class="form-control" minlength="8" autocomplete="new-password" required>
        </div>
        <div class="form-group">
            <label class="form-label" for="password_confirmation">{{ __('common.form.confirm_password') }}</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn">{{ __('client.auth.reset_password') }}</button>
    </form>
    <p class="cz-auth__footnote">
        <a href="{{ route('client.login') }}">{{ __('client.auth.back_to_login') }}</a>
    </p>
@endsection
