{{-- Contextual navigation: the second column of the DUAL sidebar mode.
     The primary rail (partials/sidebar) stays global with icon + label; this
     column follows the section the visitor is in and lists that section's
     links, adapted from the pre-1.0 theme's context partial to the current
     route names and Cloudzy classes. Included by layouts/app.blade.php only
     when layout.mode === 'dual'. --}}
@php
    $czSection = 'dashboard';
    $czSectionTitle = __('client.nav.dashboard');
    if (request()->routeIs('client.services.*') || request()->routeIs('client.store*')) {
        $czSection = 'services';
        $czSectionTitle = __('client.nav.services');
    } elseif (request()->routeIs('client.domains.*') || request()->routeIs('client.domain.*')) {
        $czSection = 'domains';
        $czSectionTitle = __('client.nav.domains');
    } elseif (request()->routeIs('client.ssl.*')) {
        $czSection = 'ssl';
        $czSectionTitle = __('client.nav.ssl');
    } elseif (request()->routeIs('client.invoices.*') || request()->routeIs('client.funds.*') || request()->routeIs('client.quotes.*') || request()->routeIs('client.payment-methods.*') || request()->routeIs('client.emails.*')) {
        $czSection = 'billing';
        $czSectionTitle = __('client.nav.billing');
    } elseif (request()->routeIs('client.tickets.*') || request()->routeIs('client.kb.*') || request()->routeIs('client.announcements.*') || request()->routeIs('client.contact') || request()->routeIs('client.downloads.*') || request()->routeIs('client.network-status')) {
        $czSection = 'support';
        $czSectionTitle = __('client.nav.support');
    } elseif (request()->routeIs('client.account.*') || request()->routeIs('client.affiliates.*')) {
        $czSection = 'account';
        $czSectionTitle = __('client.nav.account');
    }

    $czIs = static fn (string $patterns): bool => request()->routeIs(...explode('|', $patterns));
@endphp
<aside class="cz-context" aria-label="{{ $czSectionTitle }}">
    <div class="cz-context__head">
        <div class="cz-context__eyebrow">{{ __('client.my_account') }}</div>
        <h2 class="cz-context__title">{{ $czSectionTitle }}</h2>
    </div>

    <nav class="cz-context__group">
        @if($czSection === 'services')
            <span class="cz-context__label">{{ __('client.nav.services') }}</span>
            <a class="cz-context__link {{ $czIs('client.services.index') ? 'is-active' : '' }}" href="{{ route('client.services.index') }}" @if($czIs('client.services.index')) aria-current="page" @endif>{{ __('client.nav.my_services') }}</a>
            <a class="cz-context__link {{ $czIs('client.store*') ? 'is-active' : '' }}" href="{{ route('client.store') }}" @if($czIs('client.store*')) aria-current="page" @endif>{{ __('client.nav.order_new_service') }}</a>

        @elseif($czSection === 'domains')
            <span class="cz-context__label">{{ __('client.nav.domains') }}</span>
            <a class="cz-context__link {{ $czIs('client.domains.index') ? 'is-active' : '' }}" href="{{ route('client.domains.index') }}" @if($czIs('client.domains.index')) aria-current="page" @endif>{{ __('client.nav.my_domains') }}</a>
            <a class="cz-context__link {{ $czIs('client.domain.search') ? 'is-active' : '' }}" href="{{ route('client.domain.search') }}" @if($czIs('client.domain.search')) aria-current="page" @endif>{{ __('client.nav.register_domain') }}</a>
            <a class="cz-context__link {{ $czIs('client.domain.pricing') ? 'is-active' : '' }}" href="{{ route('client.domain.pricing') }}" @if($czIs('client.domain.pricing')) aria-current="page" @endif>{{ __('client.nav.domain_pricing') }}</a>

        @elseif($czSection === 'ssl')
            <span class="cz-context__label">{{ __('client.nav.ssl') }}</span>
            <a class="cz-context__link is-active" href="{{ route('client.ssl.index') }}" aria-current="page">{{ __('client.nav.ssl') }}</a>

        @elseif($czSection === 'billing')
            <span class="cz-context__label">{{ __('client.nav.billing') }}</span>
            <a class="cz-context__link {{ $czIs('client.invoices.*') ? 'is-active' : '' }}" href="{{ route('client.invoices.index') }}" @if($czIs('client.invoices.*')) aria-current="page" @endif>{{ __('client.nav.invoices') }}</a>
            <a class="cz-context__link {{ $czIs('client.funds.*') ? 'is-active' : '' }}" href="{{ route('client.funds.index') }}" @if($czIs('client.funds.*')) aria-current="page" @endif>{{ __('client.nav.add_funds') }}</a>
            <a class="cz-context__link {{ $czIs('client.quotes.*') ? 'is-active' : '' }}" href="{{ route('client.quotes.index') }}" @if($czIs('client.quotes.*')) aria-current="page" @endif>{{ __('client.nav.quotes') }}</a>
            <a class="cz-context__link {{ $czIs('client.payment-methods.*') ? 'is-active' : '' }}" href="{{ route('client.payment-methods.index') }}" @if($czIs('client.payment-methods.*')) aria-current="page" @endif>{{ __('client.nav.payment_methods') }}</a>

        @elseif($czSection === 'support')
            <span class="cz-context__label">{{ __('client.nav.support') }}</span>
            <a class="cz-context__link {{ $czIs('client.tickets.create') ? 'is-active' : '' }}" href="{{ route('client.tickets.create') }}" @if($czIs('client.tickets.create')) aria-current="page" @endif>{{ __('client.nav.open_ticket') }}</a>
            <a class="cz-context__link {{ $czIs('client.tickets.index') ? 'is-active' : '' }}" href="{{ route('client.tickets.index') }}" @if($czIs('client.tickets.index')) aria-current="page" @endif>{{ __('client.nav.my_tickets') }}</a>
            @if(kb_enabled())
            <a class="cz-context__link {{ $czIs('client.kb.*') ? 'is-active' : '' }}" href="{{ route('client.kb.index') }}" @if($czIs('client.kb.*')) aria-current="page" @endif>{{ __('client.nav.knowledge_base') }}</a>
            @endif
            <a class="cz-context__link {{ $czIs('client.announcements.*') ? 'is-active' : '' }}" href="{{ route('client.announcements.index') }}" @if($czIs('client.announcements.*')) aria-current="page" @endif>{{ __('client.nav.announcements') }}</a>
            <a class="cz-context__link {{ $czIs('client.network-status') ? 'is-active' : '' }}" href="{{ route('client.network-status') }}" @if($czIs('client.network-status')) aria-current="page" @endif>{{ __('client.nav.network_status') }}</a>

        @elseif($czSection === 'account')
            <span class="cz-context__label">{{ __('client.nav.account') }}</span>
            <a class="cz-context__link {{ $czIs('client.account.profile') ? 'is-active' : '' }}" href="{{ route('client.account.profile') }}" @if($czIs('client.account.profile')) aria-current="page" @endif>{{ __('client.nav.my_profile') }}</a>
            <a class="cz-context__link {{ $czIs('client.funds.*') ? 'is-active' : '' }}" href="{{ route('client.funds.index') }}" @if($czIs('client.funds.*')) aria-current="page" @endif>{{ __('client.nav.add_funds') }}</a>
            <a class="cz-context__link {{ $czIs('client.affiliates.*') ? 'is-active' : '' }}" href="{{ route('client.affiliates.index') }}" @if($czIs('client.affiliates.*')) aria-current="page" @endif>{{ __('client.nav.affiliates') }}</a>

        @else
            <span class="cz-context__label">{{ __('client.nav.dashboard') }}</span>
            <a class="cz-context__link is-active" href="{{ route('client.home') }}" aria-current="page">{{ __('client.nav.dashboard') }}</a>
            <a class="cz-context__link" href="{{ route('client.services.index') }}">{{ __('client.nav.my_services') }}</a>
            <a class="cz-context__link" href="{{ route('client.invoices.index') }}">{{ __('client.nav.invoices') }}</a>
            <a class="cz-context__link" href="{{ route('client.tickets.index') }}">{{ __('client.nav.my_tickets') }}</a>
        @endif
    </nav>

    <div class="cz-context__note">
        <strong>{{ $czBranding['name'] ?? company_name() }}</strong>
        <span>{{ __('client.nav.support') }} <a href="{{ route('client.contact') }}">{{ __('client.nav.contact') }}</a></span>
    </div>
</aside>
