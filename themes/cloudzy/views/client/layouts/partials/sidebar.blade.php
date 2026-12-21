{{-- The primary navigation column (sidebar layout). One column, no second
     "context" column: every section lives here as an expandable group.
     Class names (cz-sidebar, cz-nav, cz-nav__group, cz-nav__sub) are part
     of the theme's contract with the SSL Nav Visibility addon. --}}
@php
    // Self-sufficient: the client layout and the Style Builder preview both
    // hand a complete array over, but a render without one still works.
    $branding = $czBranding ?? [
        'name' => company_name(),
        'mark' => mb_substr(company_name(), 0, 1),
        'tagline' => '',
        'logo' => $customLogo ?? '',
        'logo_url' => $customLogo ?? '',
    ];
@endphp
<aside class="cz-sidebar" id="cz-sidebar" aria-label="{{ $branding['name'] ?? company_name() }}">
    <button type="button" class="cz-topbar__action cz-menu-btn" data-cz-drawer-close aria-label="{{ __('Close navigation') }}" style="align-self:flex-end">
        <span aria-hidden="true">&times;</span>
    </button>
    <a href="{{ route('client.home') }}" class="cz-sidebar__brand">
        @if(! empty($branding['logo_url']))
            <img src="{{ $branding['logo_url'] }}" alt="{{ $branding['name'] }}">
        @else
            <span class="cz-sidebar__mark" aria-hidden="true">{{ $branding['mark'] }}</span>
            <span class="cz-sidebar__brand-text">
                {{ $branding['name'] }}
                @if(! empty($branding['tagline']))
                    <span class="cz-sidebar__brand-sub">{{ $branding['tagline'] }}</span>
                @endif
            </span>
        @endif
    </a>

    <nav class="cz-nav" aria-label="{{ __('client.nav.dashboard') }}">
        <a href="{{ url('/') }}" class="cz-nav__link" title="{{ __('client.nav.home_site') }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m3 11 9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
            <span class="cz-nav__label">{{ __('client.nav.home_site') }}</span>
        </a>

        <a href="{{ route('client.home') }}" class="cz-nav__link {{ request()->routeIs('client.home') ? 'is-active' : '' }}" @if(request()->routeIs('client.home')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            <span class="cz-nav__label">{{ __('client.nav.dashboard') }}</span>
        </a>

        <details class="cz-nav__group" data-cz-href="{{ route('client.services.index') }}" @if(request()->routeIs('client.services.*') || request()->routeIs('client.store*')) open @endif>
            <summary class="cz-nav__link {{ request()->routeIs('client.services.*') || request()->routeIs('client.store*') ? 'is-active' : '' }}" @if(request()->routeIs('client.services.*') || request()->routeIs('client.store*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 8.5 12 4l8 4.5v7L12 20l-8-4.5z"/><path d="M4 8.5 12 13l8-4.5M12 13v7"/></svg>
                <span class="cz-nav__label">{{ __('client.nav.services') }}</span>
                <svg class="cz-nav__chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </summary>
            <div class="cz-nav__sub">
                <a href="{{ route('client.services.index') }}" class="{{ request()->routeIs('client.services.index') ? 'is-active' : '' }}" @if(request()->routeIs('client.services.index')) aria-current="page" @endif>{{ __('client.nav.my_services') }}</a>
                <a href="{{ route('client.store') }}" class="{{ request()->routeIs('client.store*') ? 'is-active' : '' }}" @if(request()->routeIs('client.store*')) aria-current="page" @endif>{{ __('client.nav.order_new_service') }}</a>
            </div>
        </details>

        <details class="cz-nav__group" data-cz-href="{{ route('client.domains.index') }}" @if(request()->routeIs('client.domains.*') || request()->routeIs('client.domain.*')) open @endif>
            <summary class="cz-nav__link {{ request()->routeIs('client.domains.*') || request()->routeIs('client.domain.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.domains.*') || request()->routeIs('client.domain.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.4 3.8 5.5 3.8 9S14.5 18.6 12 21c-2.5-2.4-3.8-5.5-3.8-9S9.5 5.4 12 3z"/></svg>
                <span class="cz-nav__label">{{ __('client.nav.domains') }}</span>
                <svg class="cz-nav__chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </summary>
            <div class="cz-nav__sub">
                <a href="{{ route('client.domains.index') }}" class="{{ request()->routeIs('client.domains.index') ? 'is-active' : '' }}" @if(request()->routeIs('client.domains.index')) aria-current="page" @endif>{{ __('client.nav.my_domains') }}</a>
                <a href="{{ route('client.domain.search') }}" class="{{ request()->routeIs('client.domain.search') ? 'is-active' : '' }}" @if(request()->routeIs('client.domain.search')) aria-current="page" @endif>{{ __('client.nav.register_domain') }}</a>
                <a href="{{ route('client.domain.pricing') }}" class="{{ request()->routeIs('client.domain.pricing') ? 'is-active' : '' }}" @if(request()->routeIs('client.domain.pricing')) aria-current="page" @endif>{{ __('client.nav.domain_pricing') }}</a>
            </div>
        </details>

        <a href="{{ route('client.ssl.index') }}" class="cz-nav__link {{ request()->routeIs('client.ssl.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.ssl.*')) aria-current="page" @endif>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2.5"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
            <span class="cz-nav__label">{{ __('client.nav.ssl') }}</span>
        </a>

        <details class="cz-nav__group" data-cz-href="{{ route('client.invoices.index') }}" @if(request()->routeIs('client.invoices.*') || request()->routeIs('client.funds.*') || request()->routeIs('client.quotes.*') || request()->routeIs('client.payment-methods.*') || request()->routeIs('client.emails.*')) open @endif>
            <summary class="cz-nav__link {{ request()->routeIs('client.invoices.*') || request()->routeIs('client.funds.*') || request()->routeIs('client.quotes.*') || request()->routeIs('client.payment-methods.*') || request()->routeIs('client.emails.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.invoices.*') || request()->routeIs('client.funds.*') || request()->routeIs('client.quotes.*') || request()->routeIs('client.payment-methods.*') || request()->routeIs('client.emails.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3 10h18M7 15h4"/></svg>
                <span class="cz-nav__label">{{ __('client.nav.billing') }}</span>
                <svg class="cz-nav__chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </summary>
            <div class="cz-nav__sub">
                <a href="{{ route('client.invoices.index') }}" class="{{ request()->routeIs('client.invoices.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.invoices.*')) aria-current="page" @endif>{{ __('client.nav.invoices') }}</a>
                <a href="{{ route('client.funds.index') }}" class="{{ request()->routeIs('client.funds.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.funds.*')) aria-current="page" @endif>{{ __('client.nav.add_funds') }}</a>
                <a href="{{ route('client.quotes.index') }}" class="{{ request()->routeIs('client.quotes.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.quotes.*')) aria-current="page" @endif>{{ __('client.nav.quotes') }}</a>
                <a href="{{ route('client.payment-methods.index') }}" class="{{ request()->routeIs('client.payment-methods.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.payment-methods.*')) aria-current="page" @endif>{{ __('client.nav.payment_methods') }}</a>
                <a href="{{ route('client.emails.index') }}" class="{{ request()->routeIs('client.emails.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.emails.*')) aria-current="page" @endif>{{ __('client.nav.email_history') }}</a>
            </div>
        </details>

        <details class="cz-nav__group" data-cz-href="{{ route('client.tickets.index') }}" @if(request()->routeIs('client.tickets.*') || request()->routeIs('client.kb.*') || request()->routeIs('client.announcements.*') || request()->routeIs('client.contact') || request()->routeIs('client.downloads.*') || request()->routeIs('client.network-status')) open @endif>
            <summary class="cz-nav__link {{ request()->routeIs('client.tickets.*') || request()->routeIs('client.kb.*') || request()->routeIs('client.announcements.*') || request()->routeIs('client.contact') || request()->routeIs('client.downloads.*') || request()->routeIs('client.network-status') ? 'is-active' : '' }}" @if(request()->routeIs('client.tickets.*') || request()->routeIs('client.kb.*') || request()->routeIs('client.announcements.*') || request()->routeIs('client.contact') || request()->routeIs('client.downloads.*') || request()->routeIs('client.network-status')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 13a8 8 0 0 1 16 0"/><path d="M4 13v4a2 2 0 0 0 2 2h1v-6H6a2 2 0 0 0-2 2zm16 0v4a2 2 0 0 1-2 2h-1v-6h1a2 2 0 0 1 2 2z"/><path d="M12 21h3"/></svg>
                <span class="cz-nav__label">{{ __('client.nav.support') }}</span>
                <svg class="cz-nav__chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </summary>
            <div class="cz-nav__sub">
                <a href="{{ route('client.tickets.create') }}">{{ __('client.nav.open_ticket') }}</a>
                <a href="{{ route('client.tickets.index') }}" class="{{ request()->routeIs('client.tickets.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.tickets.*')) aria-current="page" @endif>{{ __('client.nav.my_tickets') }}</a>
                @if(kb_enabled())
                <a href="{{ route('client.kb.index') }}" class="{{ request()->routeIs('client.kb.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.kb.*')) aria-current="page" @endif>{{ __('client.nav.knowledge_base') }}</a>
                @endif
                <a href="{{ route('client.announcements.index') }}" class="{{ request()->routeIs('client.announcements.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.announcements.*')) aria-current="page" @endif>{{ __('client.nav.announcements') }}</a>
                <a href="{{ route('client.network-status') }}" class="{{ request()->routeIs('client.network-status') ? 'is-active' : '' }}" @if(request()->routeIs('client.network-status')) aria-current="page" @endif>{{ __('client.nav.network_status') }}</a>
            </div>
        </details>

        <details class="cz-nav__group" data-cz-href="{{ route('client.account.profile') }}" @if(request()->routeIs('client.account.*') || request()->routeIs('client.affiliates.*')) open @endif>
            <summary class="cz-nav__link {{ request()->routeIs('client.account.*') || request()->routeIs('client.affiliates.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.account.*') || request()->routeIs('client.affiliates.*')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                <span class="cz-nav__label">{{ __('client.nav.account') }}</span>
                <svg class="cz-nav__chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </summary>
            <div class="cz-nav__sub">
                <a href="{{ route('client.account.profile') }}" class="{{ request()->routeIs('client.account.profile') ? 'is-active' : '' }}" @if(request()->routeIs('client.account.profile')) aria-current="page" @endif>{{ __('client.nav.edit_profile') }}</a>
                <a href="{{ route('client.account.password') }}" class="{{ request()->routeIs('client.account.password') ? 'is-active' : '' }}" @if(request()->routeIs('client.account.password')) aria-current="page" @endif>{{ __('client.nav.change_password') }}</a>
                <a href="{{ route('client.account.contacts') }}" class="{{ request()->routeIs('client.account.contacts') ? 'is-active' : '' }}" @if(request()->routeIs('client.account.contacts')) aria-current="page" @endif>{{ __('client.nav.contacts') }}</a>
                @if(\App\Support\ClientPermissions::ownsActiveAccount(auth()->user()))
                <a href="{{ route('client.account.users') }}" class="{{ request()->routeIs('client.account.users') ? 'is-active' : '' }}" @if(request()->routeIs('client.account.users')) aria-current="page" @endif>{{ __('client.nav.account_users') }}</a>
                @endif
                <a href="{{ route('client.account.security') }}" class="{{ request()->routeIs('client.account.security') ? 'is-active' : '' }}" @if(request()->routeIs('client.account.security')) aria-current="page" @endif>{{ __('client.nav.security') }}</a>
                <a href="{{ route('client.affiliates.index') }}" class="{{ request()->routeIs('client.affiliates.*') ? 'is-active' : '' }}" @if(request()->routeIs('client.affiliates.*')) aria-current="page" @endif>{{ __('client.nav.affiliates') }}</a>
            </div>
        </details>
    </nav>

    <div class="cz-sidebar__foot">
        @auth
        @php $userName = auth()->user()->first_name ?: auth()->user()->email; @endphp
        <a href="{{ route('client.account.profile') }}" class="cz-sidebar__user" title="{{ $userName }}" aria-label="{{ $userName }}">
            <span class="cz-sidebar__avatar">{{ initial(auth()->user()->first_name, 'U') }}</span>
            <span class="cz-sidebar__user-name">{{ $userName }}</span>
        </a>
        @endauth
        <div class="cz-sidebar__actions">
            @include('client.layouts.partials.language-selector')
            @include('client.layouts.partials.currency-selector')
            @if($darkModeEnabled ?? false)
            <button type="button" data-cz-dark class="dark-toggle" aria-pressed="false" title="{{ __('client.toggle_dark_mode') }}" aria-label="{{ __('client.toggle_dark_mode') }}" style="background:none;border:1px solid var(--cz-border);border-radius:var(--cz-radius-sm);padding:6px 10px;cursor:pointer;color:var(--cz-muted);font-size:16px;">
                <i class="ri-sun-line" data-cz-dark-icon="light" style="display:none;" aria-hidden="true"></i>
                <i class="ri-moon-line" data-cz-dark-icon="dark" aria-hidden="true"></i>
            </button>
            @endif
        </div>
    </div>
</aside>
