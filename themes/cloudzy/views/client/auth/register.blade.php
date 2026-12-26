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
        echo view()->file(resource_path('views/client/auth/register.blade.php'), $__data)->render();
        return;
    }
@endphp
@extends('client.auth.split')

@section('auth-title', __('client.auth.register_title'))
@section('auth-panel-title', __('client.auth.create_your_account'))

@section('auth-form')
    <h1>{{ __('client.auth.create_your_account') }}</h1>
    <p class="cz-auth__sub">{{ __('client.auth.client_area') }}</p>

    @if($errors->any())
        <div class="cz-auth__alert" role="alert">
            <ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form class="cz-auth__form" method="POST" action="{{ route('client.register.submit') }}">
        @csrf
        <div class="cz-auth__form-row">
            <div class="form-group">
                <label class="form-label" for="first_name">{{ __('common.form.first_name') }}<span aria-hidden="true">*</span></label>
                <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label" for="last_name">{{ __('common.form.last_name') }}<span aria-hidden="true">*</span></label>
                <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required class="form-control">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="email">{{ __('common.form.email_address') }}<span aria-hidden="true">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="form-control">
        </div>
        <div class="cz-auth__form-row">
            <div class="form-group">
                <label class="form-label" for="password">{{ __('common.form.password') }}<span aria-hidden="true">*</span></label>
                <input type="password" id="password" name="password" autocomplete="new-password" required class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label" for="password_confirmation">{{ __('common.form.confirm_password') }}<span aria-hidden="true">*</span></label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required class="form-control">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="phone_number">{{ __('client.form.phone') }} <span class="text-muted">({{ __('client.form.optional') }})</span></label>
            <div class="cz-auth__inline-control">
                <select name="phone_prefix" id="phone_prefix" class="form-control" aria-label="{{ __('client.form.phone') }}">
                    @foreach(\App\Support\Countries::PHONE_PREFIXES as $code => $prefix)
                        <option value="{{ $prefix }}" {{ old('phone_prefix') == $prefix ? 'selected' : '' }}>{{ $code }} {{ $prefix }}</option>
                    @endforeach
                </select>
                <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" autocomplete="tel-national" class="form-control">
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="country">{{ __('common.form.country') }}</label>
            <select id="country" name="country" class="form-control" autocomplete="country-name">
                @foreach($countries as $code => $name)
                    <option value="{{ $code }}" {{ old('country', $detectedCountry ?? '') === $code ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label class="form-label" for="company_name">{{ __('client.form.company') }} <span class="text-muted">({{ __('client.form.optional') }})</span></label>
            <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}" autocomplete="organization" class="form-control">
        </div>

        <p class="cz-auth__section-label">{{ __('client.form.client_type') }}</p>
        @php $clientType = old('client_type') ?: 'individual'; @endphp
        <div class="cz-auth__choice">
            <label><input type="radio" name="client_type" value="individual" {{ $clientType === 'individual' ? 'checked' : '' }}> {{ __('client.form.client_type_individual') }}</label>
            <label><input type="radio" name="client_type" value="company" {{ $clientType === 'company' ? 'checked' : '' }}> {{ __('client.form.client_type_company') }}</label>
        </div>

        <p class="cz-auth__section-label">{{ __('common.form.billing_address') }}</p>
        @include('client.partials.billing-address-fields', ['gridClass' => 'cz-auth__form-row', 'showPhone' => false, 'showCountry' => false])

        <div class="cz-auth__consent">
            <label for="tos">
                <input type="checkbox" id="tos" name="tos" value="1" {{ old('tos') ? 'checked' : '' }} required>
                @php
                    $safeLegalHttpUrl = static function (string $url): bool {
                        if (preg_match('~^https?://~i', $url) !== 1) { return false; }
                        try { $parts = parse_url($url); } catch (\Throwable) { return false; }
                        if (! is_array($parts) || empty($parts['host']) || ! is_string($parts['host'])) { return false; }
                        $host = $parts['host'];
                        if (str_contains($host, '\\') || preg_match('~[\s\p{Cc}/]~u', $host) !== 0) { return false; }
                        if (str_starts_with($host, '[') && str_ends_with($host, ']')) {
                            return filter_var(substr($host, 1, -1), FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false;
                        }
                        if (function_exists('idn_to_ascii')) {
                            try {
                                $ascii = idn_to_ascii(
                                    $host,
                                    defined('IDNA_DEFAULT') ? IDNA_DEFAULT : 0,
                                    defined('INTL_IDNA_VARIANT_UTS46') ? INTL_IDNA_VARIANT_UTS46 : 1
                                );
                            } catch (\Throwable) {
                                $ascii = false;
                            }
                            if (! is_string($ascii) || $ascii === '') { return false; }

                            return filter_var($ascii, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false;
                        }
                        if (str_ends_with($host, '.')) { $host = substr($host, 0, -1); }
                        if ($host === '' || strlen($host) > 253) { return false; }
                        foreach (explode('.', $host) as $label) {
                            if ($label === '' || strlen($label) > 63
                                || preg_match('/^[\p{L}\p{N}](?:[\p{L}\p{N}-]{0,61}[\p{L}\p{N}])?$/u', $label) !== 1) {
                                return false;
                            }
                        }

                        return true;
                    };
                    $legalLink = static function (string $url, string $label) use ($safeLegalHttpUrl) {
                        $url = trim($url);

                        // Only http(s) destinations become links; a non-web
                        // scheme stored in TOSUrl/PrivacyUrl (javascript:, data:)
                        // renders as the plain label instead.
                        return $url === '' || ! $safeLegalHttpUrl($url)
                            ? e($label)
                            : '<a href="'.e($url).'" target="_blank" rel="noopener">'.e($label).'</a>';
                    };
                @endphp
                <span>{{ __('client.auth.i_agree_to') }} {!! $legalLink((string) \App\Models\Setting::get('TOSUrl', ''), __('client.auth.terms_of_service')) !!} {{ __('client.auth.and') }} {!! $legalLink((string) \App\Models\Setting::get('PrivacyUrl', ''), __('client.auth.privacy_policy')) !!}.</span>
            </label>
            @error('tos') <span class="cz-auth__field-error">{{ $message }}</span> @enderror
            <label for="marketing_emails">
                <input type="checkbox" id="marketing_emails" name="marketing_emails" value="1" @checked(old('marketing_emails'))>
                <span>{{ __('client.marketing.signup_box') }}</span>
            </label>
            @error(\App\Services\RecaptchaService::FIELD) <span class="cz-auth__field-error">{{ $message }}</span> @enderror
        </div>
        @include('client.partials.recaptcha', ['form' => 'signup'])
        <button type="submit" class="btn">{{ __('client.auth.create_account') }}</button>
    </form>
    @include('client.partials.google-button')
    <p class="cz-auth__footnote">
        {{ __('client.auth.already_have_account') }} <a href="{{ route('client.login') }}">{{ __('client.auth.sign_in') }}</a>
    </p>

    <script>
    (function () {
        var map = {!! json_encode(\App\Support\Countries::PHONE_PREFIXES, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!};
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
@endsection
