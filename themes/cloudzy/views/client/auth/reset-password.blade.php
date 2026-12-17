{{-- Cloudzy split-screen password reset. Overrides core's
     client.auth.reset-password; token, email and password fields match. --}}
@extends('client.auth.split')

@section('auth-title', __('client.auth.reset_password_title'))

@section('auth-form')
    <h1>{{ __('client.auth.reset_password') }}</h1>
    <p class="cz-auth__sub">{{ trans_has('client.auth.reset_password_subtitle') ? __('client.auth.reset_password_subtitle') : 'Choose a new password for your account.' }}</p>
    <div class="card">
        @if($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('client.password.update.reset') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="form-group">
                <label class="form-label">{{ __('common.form.email') }}</label>
                <input type="email" name="email" class="form-control" value="{{ $email ?? old('email') }}" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('common.form.new_password') }}</label>
                <input type="password" name="password" class="form-control" minlength="8" required>
            </div>
            <div class="form-group">
                <label class="form-label">{{ __('common.form.confirm_password') }}</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button type="submit" class="btn">{{ __('client.auth.reset_password') }}</button>
        </form>
    </div>
    <p class="cz-auth__footnote">
        <a href="{{ route('client.login') }}">{{ __('client.auth.back_to_login') }}</a>
    </p>
@endsection

@section('auth-points')
    <li>{{ trans_has('client.auth.reset_point_once') ? __('client.auth.reset_point_once') : 'Set the new password once' }}</li>
@endsection
