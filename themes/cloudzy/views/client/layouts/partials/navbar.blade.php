{{-- The topbar navigation layout: a horizontal navbar with dropdown menus
     and a slide-down panel on small screens. Rendered only when the layout
     setting is "topbar". --}}
@php
    $branding = $czBranding ?? [];
    $route = request()->route()?->getName() ?? 'client.home';
@endphp
<header class="cz-navbar" data-cz-navbar>
    <div class="cz-navbar__inner">
        <a href="{{ route('client.home') }}" class="cz-navbar__brand">
            @if(! empty($branding['logo_url']))
                <img src="{{ $branding['logo_url'] }}" alt="{{ $branding['name'] }}">
            @else
                <span class="cz-sidebar__mark" aria-hidden="true">{{ $branding['mark'] }}</span>
                <span class="cz-navbar__name">{{ $branding['name'] }}</span>
            @endif
        </a>

        <nav class="cz-navbar__links" id="cz-navbar-links" aria-label="{{ __('client.nav.dashboard') }}">
            <a href="{{ url('/') }}" class="cz-navbar__link" title="{{ __('client.nav.home_site') }}">{{ __('client.nav.home_site') }}</a>
            <a href="{{ route('client.home') }}" class="cz-navbar__link {{ request()->routeIs('client.home') ? 'is-active' : '' }}" @if(request()->routeIs('client.home')) aria-current="page" @endif>{{ __('client.nav.dashboard') }}</a>

            <div class="cz-navbar__item {{ request()->routeIs('client.services.*') || request()->routeIs('client.store*') ? 'is-active' : '' }}" @if(request()->routeIs('client.services.*') || request()->routeIs('client.store*')) aria-current="page" @endif>
                <button type="button" class="cz-navbar__link" data-cz-navdrop aria-expanded="false" aria-controls="cz-navbar-menu-services">{{ __('client.nav.services') }}<i class="ri-arrow-down-s-line" aria-hidden="true"></i></button>
                <div class="cz-navbar__menu" id="cz-navbar-menu-services">
                    <a href="{{ route('client.services.index') }}">{{ __('client.nav.my_services') }}</a>
                    <a href="{{ route('client.store') }}">{{ __('client.nav.order_new_service') }}</a>
                </div>
            </div>

            <div class="cz-navbar__item {{ request()->routeIs('client.domains.*') || request()->routeIs('client.domain.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.domains.*') || request()->routeIs('client.domain.*')) aria-current="page" @endif>
                <button type="button" class="cz-navbar__link" data-cz-navdrop aria-expanded="false" aria-controls="cz-navbar-menu-domains">{{ __('client.nav.domains') }}<i class="ri-arrow-down-s-line" aria-hidden="true"></i></button>
                <div class="cz-navbar__menu" id="cz-navbar-menu-domains">
                    <a href="{{ route('client.domains.index') }}">{{ __('client.nav.my_domains') }}</a>
                    <a href="{{ route('client.domain.search') }}">{{ __('client.nav.register_domain') }}</a>
                    <a href="{{ route('client.domain.pricing') }}">{{ __('client.nav.domain_pricing') }}</a>
                </div>
            </div>

            <a href="{{ route('client.ssl.index') }}" class="cz-navbar__link {{ request()->routeIs('client.ssl.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.ssl.*')) aria-current="page" @endif>{{ __('client.nav.ssl') }}</a>

            <div class="cz-navbar__item {{ request()->routeIs('client.invoices.*') || request()->routeIs('client.funds.*') || request()->routeIs('client.quotes.*') || request()->routeIs('client.payment-methods.*') || request()->routeIs('client.emails.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.invoices.*') || request()->routeIs('client.funds.*') || request()->routeIs('client.quotes.*') || request()->routeIs('client.payment-methods.*') || request()->routeIs('client.emails.*')) aria-current="page" @endif>
                <button type="button" class="cz-navbar__link" data-cz-navdrop aria-expanded="false" aria-controls="cz-navbar-menu-billing">{{ __('client.nav.billing') }}<i class="ri-arrow-down-s-line" aria-hidden="true"></i></button>
                <div class="cz-navbar__menu" id="cz-navbar-menu-billing">
                    <a href="{{ route('client.invoices.index') }}">{{ __('client.nav.invoices') }}</a>
                    <a href="{{ route('client.funds.index') }}">{{ __('client.nav.add_funds') }}</a>
                    <a href="{{ route('client.quotes.index') }}">{{ __('client.nav.quotes') }}</a>
                    <a href="{{ route('client.payment-methods.index') }}">{{ __('client.nav.payment_methods') }}</a>
                    <a href="{{ route('client.emails.index') }}">{{ __('client.nav.email_history') }}</a>
                </div>
            </div>

            <div class="cz-navbar__item {{ request()->routeIs('client.tickets.*') || request()->routeIs('client.kb.*') || request()->routeIs('client.announcements.*') || request()->routeIs('client.contact') || request()->routeIs('client.network-status') ? 'is-active' : '' }}" @if(request()->routeIs('client.tickets.*') || request()->routeIs('client.kb.*') || request()->routeIs('client.announcements.*') || request()->routeIs('client.contact') || request()->routeIs('client.network-status')) aria-current="page" @endif>
                <button type="button" class="cz-navbar__link" data-cz-navdrop aria-expanded="false" aria-controls="cz-navbar-menu-support">{{ __('client.nav.support') }}<i class="ri-arrow-down-s-line" aria-hidden="true"></i></button>
                <div class="cz-navbar__menu" id="cz-navbar-menu-support">
                    <a href="{{ route('client.tickets.create') }}">{{ __('client.nav.open_ticket') }}</a>
                    <a href="{{ route('client.tickets.index') }}">{{ __('client.nav.my_tickets') }}</a>
                    @if(kb_enabled())
                    <a href="{{ route('client.kb.index') }}">{{ __('client.nav.knowledge_base') }}</a>
                    @endif
                    <a href="{{ route('client.announcements.index') }}">{{ __('client.nav.announcements') }}</a>
                    <a href="{{ route('client.network-status') }}">{{ __('client.nav.network_status') }}</a>
                </div>
            </div>

            <div class="cz-navbar__item {{ request()->routeIs('client.account.*') || request()->routeIs('client.affiliates.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.account.*') || request()->routeIs('client.affiliates.*')) aria-current="page" @endif>
                <button type="button" class="cz-navbar__link" data-cz-navdrop aria-expanded="false" aria-controls="cz-navbar-menu-account">{{ __('client.nav.account') }}<i class="ri-arrow-down-s-line" aria-hidden="true"></i></button>
                <div class="cz-navbar__menu" id="cz-navbar-menu-account">
                    <a href="{{ route('client.account.profile') }}">{{ __('client.nav.edit_profile') }}</a>
                    <a href="{{ route('client.account.password') }}">{{ __('client.nav.change_password') }}</a>
                    <a href="{{ route('client.account.contacts') }}">{{ __('client.nav.contacts') }}</a>
                    @if(\App\Support\ClientPermissions::ownsActiveAccount(auth()->user()))
                    <a href="{{ route('client.account.users') }}">{{ __('client.nav.account_users') }}</a>
                    @endif
                    <a href="{{ route('client.account.security') }}">{{ __('client.nav.security') }}</a>
                    <a href="{{ route('client.affiliates.index') }}">{{ __('client.nav.affiliates') }}</a>
                </div>
            </div>
        </nav>

        <div class="cz-navbar__actions">
            @include('client.layouts.partials.language-selector')
            @include('client.layouts.partials.currency-selector')
            @if($darkModeEnabled ?? false)
            <button type="button" data-cz-dark class="dark-toggle" aria-pressed="false" title="{{ __('client.toggle_dark_mode') }}" aria-label="{{ __('client.toggle_dark_mode') }}" style="background:none;border:1px solid var(--cz-border);border-radius:var(--cz-radius-sm);padding:6px 10px;cursor:pointer;color:var(--cz-muted);font-size:16px;">
                <i class="ri-sun-line" data-cz-dark-icon="light" style="display:none;" aria-hidden="true"></i>
                <i class="ri-moon-line" data-cz-dark-icon="dark" aria-hidden="true"></i>
            </button>
            @endif
            @auth
            <div class="pn-nav-item">
                <button type="button" class="cz-navbar__avatar" data-cz-dropdown aria-haspopup="true" aria-expanded="false" aria-controls="cz-navbar-user-menu" aria-label="{{ __('client.nav.my_profile') }}">
                    {{ initial(auth()->user()->first_name, 'U') }}
                </button>
                <div class="pn-dropdown" id="cz-navbar-user-menu">
                    <a href="{{ route('client.account.profile') }}">{{ __('client.nav.my_profile') }}</a>
                    <a href="{{ route('client.funds.index') }}">{{ __('client.nav.add_funds') }}</a>
                    <div class="sep"></div>
                    <form method="POST" action="{{ route('client.logout') }}">
                        @csrf
                        <button type="submit">{{ __('client.nav.sign_out') }}</button>
                    </form>
                </div>
            </div>
            @else
            <a href="{{ route('client.login') }}" class="cz-navbar__auth">{{ __('common.actions.login') }}</a>
            <a href="{{ route('client.register') }}" class="cz-navbar__auth cz-navbar__auth--primary">{{ __('client.nav.get_started') }}</a>
            @endauth
            <button type="button" class="cz-navbar__burger" data-cz-navdrawer aria-expanded="false" aria-controls="cz-navbar-links" aria-label="{{ __('Menu') }}">
                <i class="ri-menu-line" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>
