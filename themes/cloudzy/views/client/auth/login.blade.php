{{-- Cloudzy split-screen login. Overrides core's client.auth.login when the
     Cloudzy theme is active. The form posts to the SAME route with the SAME
     fields, CSRF token, recaptcha partial and Google button as core. --}}
@extends('client.auth.split')

@section('auth-title', __('client.auth.login_title'))

@section('auth-form')
    <h1>{{ __('client.auth.sign_in') }}</h1>
    <p class="cz-auth__sub">{{ __('client.auth.client_area') }}</p>
    <div class="card">
        @if($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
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
            <div class="cz-auth__remember" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <label style="display:flex;align-items:center;gap:6px;font-size:13px;cursor: pointer;">
                    <input type="checkbox" name="remember"> {{ __('client.auth.remember_me') }}
                </label>
                <a href="{{ route('client.password.request') }}" style="font-size:13px;">{{ __('client.auth.forgot_password') }}</a>
            </div>
            @include('client.partials.recaptcha', ['form' => 'login'])
            <button type="submit" class="btn">{{ __('client.auth.sign_in') }}</button>
        </form>
        @include('client.partials.google-button')
    </div>
    <p class="cz-auth__footnote">
        {{ __('client.auth.no_account') }} <a href="{{ route('client.register') }}">{{ __('common.actions.register') }}</a>
    </p>
@endsection

@section('auth-points')
    <li>{{ __('client.auth.client_area') }}</li>
    <li>{{ __('client.auth.sign_in') }}</li>
@endsection
