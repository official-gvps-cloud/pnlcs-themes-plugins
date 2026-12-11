<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}" @include('gvps.appearance-attributes')>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('client.auth.register_title') }} - {{ company_name() }}</title>
    @include('partials.seo-meta', ['title' => __('client.auth.register_title').' - '.company_name()])
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('client.auth.partials.theme-head')
    {!! hook_output('ClientAreaHeadOutput', ['user' => auth()->user()]) !!}
    @include('partials.locale-alternates')
</head>
<body class="gvps-auth">
<div class="register-box">
    <div class="login-logo">
        @if(!empty($customLogo))
            <img src="{{ $customLogo }}" alt="{{ company_name() }}" style="max-height:44px; margin-bottom:8px;">
        @else
            <h1>{{ company_name() }}</h1>
        @endif
        <p>{{ __('client.auth.create_your_account') }}</p>
    </div>
    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('client.register.submit') }}">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="first_name">{{ __('common.form.first_name') }}<span style="color:#cf222e;">*</span></label>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="last_name">{{ __('common.form.last_name') }}<span style="color:#cf222e;">*</span></label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">{{ __('common.form.email_address') }}<span style="color:#cf222e;">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">{{ __('common.form.password') }}<span style="color:#cf222e;">*</span></label>
                    <input type="password" id="password" name="password" required class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">{{ __('common.form.confirm_password') }}<span style="color:#cf222e;">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone_number">{{ __('client.form.phone') }} <span style="color:#59636e; font-weight:400;">({{ __('client.form.optional') }})</span></label>
                    <div style="display:flex;gap:6px;">
                        <select name="phone_prefix" id="phone_prefix" class="form-control" style="width:110px !important;flex-shrink:0;">
                            @foreach(\App\Support\Countries::PHONE_PREFIXES as $code => $prefix)
                            <option value="{{ $prefix }}" {{ old('phone_prefix') == $prefix ? 'selected' : '' }}>{{ $code }} {{ $prefix }}</option>
                            @endforeach
                        </select>
                        <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" class="form-control" style="flex:1;min-width:0;">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="country">{{ __('common.form.country') }}</label>
                    <select id="country" name="country" class="form-control">
                        @foreach($countries as $code => $name)
                        <option value="{{ $code }}" {{ old('country', $detectedCountry ?? '') === $code ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="company_name">{{ __('client.form.company') }} <span style="color:#59636e; font-weight:400;">({{ __('client.form.optional') }})</span></label>
                    <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" class="form-control">
                </div>
                <div style="margin:18px 0 6px;padding-top:14px;border-top:1px solid #d8dee4;">
                    <div style="font-size:12.5px;font-weight:600;">{{ __('client.form.client_type') }}</div>
                </div>
                @php $clientType = old('client_type') ?: 'individual'; @endphp
                <div style="display:flex;gap:16px;align-items:center;margin-bottom:14px;">
                    <label style="display:flex;align-items:center;gap:6px;font-weight:400;cursor:pointer;">
                        <input type="radio" name="client_type" value="individual" {{ $clientType === 'individual' ? 'checked' : '' }}> {{ __('client.form.client_type_individual') }}
                    </label>
                    <label style="display:flex;align-items:center;gap:6px;font-weight:400;cursor:pointer;">
                        <input type="radio" name="client_type" value="company" {{ $clientType === 'company' ? 'checked' : '' }}> {{ __('client.form.client_type_company') }}
                    </label>
                </div>
                <div style="margin:18px 0 6px;padding-top:14px;border-top:1px solid #d8dee4;">
                    <div style="font-size:12.5px;font-weight:600;">{{ __('common.form.billing_address') }}</div>
                </div>
                @include('client.partials.billing-address-fields', ['gridClass' => 'form-row', 'showPhone' => false, 'showCountry' => false])
                <div style="margin-bottom:16px;">
                    <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;font-size:13px;">
                        <input type="checkbox" name="tos" value="1" {{ old('tos') ? 'checked' : '' }} style="margin-top:3px;" required>
                        @php
                            $legalLink = function (string $url, string $label) {
                                $url = trim($url);
                                return $url === ''
                                    ? e($label)
                                    : '<a href="'.e($url).'" target="_blank" rel="noopener" style="color:#0969da;text-decoration:underline;">'.e($label).'</a>';
                            };
                        @endphp
                        <span>{{ __('client.auth.i_agree_to') }} {!! $legalLink((string) \App\Models\Setting::get('TOSUrl', ''), __('client.auth.terms_of_service')) !!} {{ __('client.auth.and') }} {!! $legalLink((string) \App\Models\Setting::get('PrivacyUrl', ''), __('client.auth.privacy_policy')) !!}.</span>
                    </label>
                    @error('tos') <span style="color:#cf222e;font-size:12px;">{{ $message }}</span> @enderror
                    <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;margin-top:8px;font-size:13px;">
                    <input type="checkbox" name="marketing_emails" value="1" @checked(old('marketing_emails')) style="margin-top:2px;flex-shrink:0;">
                    <span>{{ __('client.marketing.signup_box') }}</span>
                </label>
                </div>
                @include('client.partials.recaptcha', ['form' => 'signup'])
                @error(\App\Services\RecaptchaService::FIELD) <span style="color:#cf222e;font-size:12px;">{{ $message }}</span> @enderror
                <button type="submit" class="btn btn-primary" style="margin-top:4px;">{{ __('client.auth.create_account') }}</button>
            </form>
            @include('client.partials.google-button')
        </div>
    </div>
    <div class="login-link">
        {{ __('client.auth.already_have_account') }} <a href="{{ route('client.login') }}">{{ __('client.auth.sign_in') }}</a>
    </div>
</div>
<script>
(function () {
    var map = {!! json_encode(\App\Support\Countries::PHONE_PREFIXES) !!};
    var country = document.getElementById('country');
    var prefix = document.getElementById('phone_prefix');
    if (!country || !prefix) return;
    function sync() {
        var code = (country.value || '').toUpperCase();
        if (map[code]) prefix.value = map[code];
    }
    country.addEventListener('change', sync);
    sync();
})();
</script>
<div class="gvps-auth-appear">@include('gvps.appearance-toggle')</div>
{!! hook_output('ClientAreaFooterOutput', ['user' => auth()->user()]) !!}
</body>
</html>
