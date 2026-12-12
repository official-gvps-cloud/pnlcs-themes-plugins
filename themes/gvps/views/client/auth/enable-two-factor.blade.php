@extends('client.layouts.app')
@section('title', __('client.auth.enable_2fa_title'))
@section('content')
<a href="{{ route('client.account.security') }}" class="pn-back">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
    {{ __('client.auth.back_to_security') }}
</a>

<div class="pn-page-header"><div><h1 class="pn-page-title">{{ __('client.auth.enable_2fa_title') }}</h1></div></div>

<div class="pn-card" style="max-width:600px;">
    <div class="pn-card-header"><span class="pn-card-title">{{ __('client.auth.setup') }}</span></div>
    <div class="pn-card-body">
        <p style="margin-bottom:16px;">{{ __('client.auth.scan_qr_code') }}</p>

        <div style="text-align:center;margin:20px 0;">
            <img src="{{ $qrImage }}" width="200" height="200" alt="{{ __('client.auth.qr_code_alt') }}" style="border:1px solid var(--border);border-radius:8px;background:#fff;padding:8px;">
        </div>

        <p style="text-align:center;font-size:13px;color:var(--muted);">{{ __('client.auth.or_enter_manually') }}</p>
        <div style="text-align:center;margin-bottom:20px;">
            <code class="pn-code" style="font-size:16px;letter-spacing:2px;">{{ $secret }}</code>
        </div>

        @if($errors->any())
        <div class="pn-alert pn-alert-danger" style="margin-bottom:16px;" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('client.2fa.enable') }}">
            @csrf
            <div style="margin-bottom:16px;">
                <label class="pn-label" for="code">{{ __('client.auth.enter_6_digit_verify') }}</label>
                <input type="text" id="code" name="code" class="pn-input gvps-code-input" autofocus autocomplete="one-time-code" inputmode="numeric" maxlength="6" placeholder="000000">
            </div>
            <button type="submit" class="btn btn-primary">{{ __('client.auth.enable_2fa_btn') }}</button>
            <a href="{{ route('client.account.security') }}" class="btn btn-default" style="margin-left:8px;">{{ __('common.actions.cancel') }}</a>
        </form>
    </div>
</div>
@endsection
