{{-- Cloudzy split-screen password reset request. Overrides core's
     client.auth.forgot-password; the form contract is unchanged. --}}
@extends('client.auth.split')

@section('auth-title', __('client.auth.forgot_password_title'))

@section('auth-form')
    <h1>{{ __('client.auth.forgot_password_heading') }}</h1>
    <p class="cz-auth__sub">{{ __('client.auth.forgot_password_subtitle') }}</p>
    <div class="card">
        @if(session('success'))
            <div class="as">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('client.password.email') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">{{ __('common.form.email_address') }}</label>
                <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
            </div>
            @include('client.partials.recaptcha', ['form' => 'password'])
            <button type="submit" class="btn">{{ __('client.auth.send_reset_link') }}</button>
        </form>
    </div>
    <p class="cz-auth__footnote">
        <a href="{{ route('client.login') }}">{{ __('client.auth.back_to_login') }}</a>
    </p>
@endsection

@section('auth-points')
    <li>{{ trans_has('client.auth.forgot_point_secure') ? __('client.auth.forgot_point_secure') : 'A reset link is emailed to you' }}</li>
@endsection
