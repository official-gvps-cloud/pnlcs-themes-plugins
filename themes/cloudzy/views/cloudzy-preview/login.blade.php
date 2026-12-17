@extends('cloudzy-preview.layout')

@section('preview')
<main class="cz-auth__shell">
    <aside class="cz-auth__brand-panel" aria-label="{{ __('client.auth.client_area') }}">
        <div class="cz-auth__brand-panel-inner">
            <div class="cz-auth__identity">
                @if(!empty($czBrand['logo_url']))
                    <img class="cz-auth__logo" src="{{ $czBrand['logo_url'] }}" alt="{{ $czBrand['name'] ?? company_name() }}">
                @else
                    <span class="cz-auth__wordmark">{{ ($czBrand['name'] ?? '') !== '' ? $czBrand['name'] : company_name() }}</span>
                @endif
            </div>
            <div class="cz-auth__brand-copy">
                <h2>{{ __('client.auth.client_area') }}</h2>
            </div>
            <div class="cz-auth__brand-orbit" aria-hidden="true"></div>
        </div>
    </aside>
    <section class="cz-auth__content" aria-label="{{ __('client.auth.sign_in') }}">
        <div class="cz-auth__form-wrap">
            <h1>{{ __('client.auth.sign_in') }}</h1>
            <p class="cz-auth__sub">{{ __('client.auth.client_area') }}</p>
            <div class="cz-auth__form" aria-label="{{ __('client.auth.sign_in') }} preview">
                <div class="form-group">
                    <label class="form-label" for="cz-preview-email">{{ __('common.form.email_address') }}</label>
                    <input id="cz-preview-email" type="email" class="form-control" placeholder="you@example.com" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label" for="cz-preview-password">{{ __('common.form.password') }}</label>
                    <input id="cz-preview-password" type="password" class="form-control" placeholder="••••••••" readonly>
                </div>
                <div class="cz-auth__remember">
                    <label><input type="checkbox" tabindex="-1" aria-hidden="true"> {{ __('client.auth.remember_me') }}</label>
                    <a href="#">{{ __('client.auth.forgot_password') }}</a>
                </div>
                <button type="button" class="btn">{{ __('client.auth.sign_in') }}</button>
            </div>
            <p class="cz-auth__footnote">
                {{ __('client.auth.no_account') }} <a href="#">{{ __('common.actions.register') }}</a>
            </p>
        </div>
    </section>
</main>
@endsection
