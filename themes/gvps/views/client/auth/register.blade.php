<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}">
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
    @include('client.auth.partials.appearance-resolver')
    @include('partials.locale-alternates')
</head>
<body class="gvps-auth">
<div class="register-box">
    <div class="login-logo">
        @if(!empty($customLogo))
            <img src="{{ $customLogo }}" alt="{{ company_name() }}">
        @else
            <img class="gvps-logo-img" alt="{{ company_name() }}" hidden>
            <h1>{{ company_name() }}</h1>
        @endif
        <p>{{ __('client.auth.create_your_account') }}</p>
    </div>
    <div class="card">
        <div class="card-body">
            @if($errors->any())
                <div class="alert" role="alert">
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
                        <label class="form-label" for="first_name">{{ __('common.form.first_name') }}<span class="req">*</span></label>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="last_name">{{ __('common.form.last_name') }}<span class="req">*</span></label>
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">{{ __('common.form.email_address') }}<span class="req">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">{{ __('common.form.password') }}<span class="req">*</span></label>
                    <input type="password" id="password" name="password" required class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password_confirmation">{{ __('common.form.confirm_password') }}<span class="req">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone_number">{{ __('client.form.phone') }} <span class="text-muted" style="font-weight:400;">({{ __('client.form.optional') }})</span></label>
                    <div class="phone-row">
                        <select name="phone_prefix" id="phone_prefix" class="form-control" aria-label="{{ __('client.form.phone') }}">
                            @foreach(\App\Support\Countries::PHONE_PREFIXES as $code => $prefix)
                            <option value="{{ $prefix }}" {{ old('phone_prefix') == $prefix ? 'selected' : '' }}>{{ $code }} {{ $prefix }}</option>
                            @endforeach
                        </select>
                        <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" class="form-control">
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
                    <label class="form-label" for="company_name">{{ __('client.form.company') }} <span class="text-muted" style="font-weight:400;">({{ __('client.form.optional') }})</span></label>
                    <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" class="form-control">
                </div>
                <div class="auth-divider">{{ __('client.form.client_type') }}</div>
                @php $clientType = old('client_type') ?: 'individual'; @endphp
                <div class="auth-radios">
                    <label>
                        <input type="radio" name="client_type" value="individual" {{ $clientType === 'individual' ? 'checked' : '' }}> {{ __('client.form.client_type_individual') }}
                    </label>
                    <label>
                        <input type="radio" name="client_type" value="company" {{ $clientType === 'company' ? 'checked' : '' }}> {{ __('client.form.client_type_company') }}
                    </label>
                </div>
                <div class="auth-divider">{{ __('common.form.billing_address') }}</div>
                @include('client.partials.billing-address-fields', ['gridClass' => 'form-row', 'showPhone' => false, 'showCountry' => false])
                <div style="margin-bottom:16px;">
                    <label class="auth-check">
                        <input type="checkbox" name="tos" value="1" {{ old('tos') ? 'checked' : '' }} required>
                        @php
                            $legalLink = function (string $url, string $label) {
                                $url = trim($url);
                                return $url === ''
                                    ? e($label)
                                    : '<a href="'.e($url).'" target="_blank" rel="noopener">'.e($label).'</a>';
                            };
                        @endphp
                        <span>{{ __('client.auth.i_agree_to') }} {!! $legalLink((string) \App\Models\Setting::get('TOSUrl', ''), __('client.auth.terms_of_service')) !!} {{ __('client.auth.and') }} {!! $legalLink((string) \App\Models\Setting::get('PrivacyUrl', ''), __('client.auth.privacy_policy')) !!}.</span>
                    </label>
                    @error('tos') <span class="field-error">{{ $message }}</span> @enderror
                    <label class="auth-check" style="margin-top:8px;">
                        <input type="checkbox" name="marketing_emails" value="1" @checked(old('marketing_emails'))>
                        <span>{{ __('client.marketing.signup_box') }}</span>
                    </label>
                </div>
                @include('client.partials.recaptcha', ['form' => 'signup'])
                @error(\App\Services\RecaptchaService::FIELD) <span class="field-error">{{ $message }}</span> @enderror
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
    if (country && prefix) {
        function sync() {
            var code = (country.value || '').toUpperCase();
            if (map[code]) prefix.value = map[code];
        }
        country.addEventListener('change', sync);
        sync();
    }
    var img = document.querySelector(".gvps-logo-img");
    if (img) {
        var raw = getComputedStyle(document.documentElement).getPropertyValue("--gvps-logo-url").trim();
        var m = raw.match(/^url\(["']?(.*?)["']?\)$/);
        if (m && m[1]) {
            img.src = m[1];
            img.hidden = false;
            var h = img.parentElement.querySelector("h1");
            if (h) h.style.display = "none";
        }
    }
})();
</script>
{!! hook_output('ClientAreaFooterOutput', ['user' => auth()->user()]) !!}
</body>
</html>
