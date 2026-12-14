{{-- Contextual navigation: the second column of the dual sidebar. It follows
     the section the visitor is in, so the primary rail stays global. --}}
@php
    $section = 'Dashboard';
    $sectionUrl = route('client.home');
    if (request()->routeIs('client.services.*') || request()->routeIs('client.store*')) {
        $section = __('client.nav.services');
        $sectionUrl = route('client.services.index');
    } elseif (request()->routeIs('client.domains.*') || request()->routeIs('client.domain.*')) {
        $section = __('client.nav.domains');
        $sectionUrl = route('client.domains.index');
    } elseif (request()->routeIs('client.ssl.*')) {
        $section = __('client.nav.ssl');
        $sectionUrl = route('client.ssl.index');
    } elseif (request()->routeIs('client.invoices.*') || request()->routeIs('client.funds.*') || request()->routeIs('client.quotes.*') || request()->routeIs('client.payment-methods.*') || request()->routeIs('client.emails.*')) {
        $section = __('client.nav.billing');
        $sectionUrl = route('client.invoices.index');
    } elseif (request()->routeIs('client.tickets.*') || request()->routeIs('client.kb.*') || request()->routeIs('client.announcements.*') || request()->routeIs('client.contact') || request()->routeIs('client.downloads.*') || request()->routeIs('client.network-status')) {
        $section = __('client.nav.support');
        $sectionUrl = route('client.tickets.index');
    } elseif (request()->routeIs('client.account.*') || request()->routeIs('client.affiliates.*')) {
        $section = __('client.nav.account');
        $sectionUrl = route('client.account.profile');
    }
@endphp

<aside class="cz-context" aria-label="{{ $section }}">
    <div>
        <div class="cz-context__eyebrow">{{ __('client.my_account') }}</div>
        <h2 class="cz-context__title">{{ $section }}</h2>
    </div>

    <div class="cz-context__group">
        @if($section === __('client.nav.services'))
            <span class="cz-context__label">{{ __('client.nav.services') }}</span>
            <a class="cz-context__link {{ request()->routeIs('client.services.index') ? 'is-active' : '' }}" href="{{ route('client.services.index') }}">{{ __('client.nav.my_services') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.store*') ? 'is-active' : '' }}" href="{{ route('client.store') }}">{{ __('client.nav.order_new_service') }}</a>
        @elseif($section === __('client.nav.domains'))
            <span class="cz-context__label">{{ __('client.nav.domains') }}</span>
            <a class="cz-context__link {{ request()->routeIs('client.domains.index') ? 'is-active' : '' }}" href="{{ route('client.domains.index') }}">{{ __('client.nav.my_domains') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.domain.search') ? 'is-active' : '' }}" href="{{ route('client.domain.search') }}">{{ __('client.nav.register_domain') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.domain.pricing') ? 'is-active' : '' }}" href="{{ route('client.domain.pricing') }}">{{ __('client.nav.domain_pricing') }}</a>
        @elseif($section === __('client.nav.ssl'))
            <span class="cz-context__label">{{ __('client.nav.ssl') }}</span>
            <a class="cz-context__link {{ request()->routeIs('client.ssl.*') ? 'is-active' : '' }}" href="{{ route('client.ssl.index') }}">{{ __('client.nav.ssl') }}</a>
        @elseif($section === __('client.nav.billing'))
            <span class="cz-context__label">{{ __('client.nav.billing') }}</span>
            <a class="cz-context__link {{ request()->routeIs('client.invoices.*') ? 'is-active' : '' }}" href="{{ route('client.invoices.index') }}">{{ __('client.nav.invoices') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.funds.*') ? 'is-active' : '' }}" href="{{ route('client.funds.index') }}">{{ __('client.nav.add_funds') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.quotes.*') ? 'is-active' : '' }}" href="{{ route('client.quotes.index') }}">{{ __('client.nav.quotes') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.payment-methods.*') ? 'is-active' : '' }}" href="{{ route('client.payment-methods.index') }}">{{ __('client.nav.payment_methods') }}</a>
        @elseif($section === __('client.nav.support'))
            <span class="cz-context__label">{{ __('client.nav.support') }}</span>
            <a class="cz-context__link {{ request()->routeIs('client.tickets.create') ? 'is-active' : '' }}" href="{{ route('client.tickets.create') }}">{{ __('client.nav.open_ticket') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.tickets.index') ? 'is-active' : '' }}" href="{{ route('client.tickets.index') }}">{{ __('client.nav.my_tickets') }}</a>
            @if(kb_enabled())
            <a class="cz-context__link {{ request()->routeIs('client.kb.*') ? 'is-active' : '' }}" href="{{ route('client.kb.index') }}">{{ __('client.nav.knowledge_base') }}</a>
            @endif
            <a class="cz-context__link {{ request()->routeIs('client.announcements.*') ? 'is-active' : '' }}" href="{{ route('client.announcements.index') }}">{{ __('client.nav.announcements') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.network-status') ? 'is-active' : '' }}" href="{{ route('client.network-status') }}">{{ __('client.nav.network_status') }}</a>
        @elseif($section === __('client.nav.account'))
            <span class="cz-context__label">{{ __('client.nav.account') }}</span>
            <a class="cz-context__link {{ request()->routeIs('client.account.profile') ? 'is-active' : '' }}" href="{{ route('client.account.profile') }}">{{ __('client.nav.edit_profile') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.account.password') ? 'is-active' : '' }}" href="{{ route('client.account.password') }}">{{ __('client.nav.change_password') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.account.contacts') ? 'is-active' : '' }}" href="{{ route('client.account.contacts') }}">{{ __('client.nav.contacts') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.account.security') ? 'is-active' : '' }}" href="{{ route('client.account.security') }}">{{ __('client.nav.security') }}</a>
            <a class="cz-context__link {{ request()->routeIs('client.affiliates.*') ? 'is-active' : '' }}" href="{{ route('client.affiliates.index') }}">{{ __('client.nav.affiliates') }}</a>
        @else
            <span class="cz-context__label">{{ __('client.nav.dashboard') }}</span>
            <a class="cz-context__link is-active" href="{{ route('client.home') }}">{{ __('client.nav.dashboard') }}</a>
            <a class="cz-context__link" href="{{ route('client.services.index') }}">{{ __('client.nav.my_services') }}</a>
            <a class="cz-context__link" href="{{ route('client.invoices.index') }}">{{ __('client.nav.invoices') }}</a>
            <a class="cz-context__link" href="{{ route('client.tickets.index') }}">{{ __('client.nav.my_tickets') }}</a>
        @endif
    </div>

    @if(!empty($branding['context_image']))
        <img class="cz-context__image" src="{{ $branding['context_image'] }}" alt="" loading="lazy">
    @endif

    <div class="cz-context__note">
        <strong>{{ $branding['name'] ?? company_name() }}</strong>
        @if(!empty($branding['context_note']))
            {{ $branding['context_note'] }}
        @else
            {{ __('client.nav.support') }} <a href="{{ route('client.contact') }}" style="color:inherit;text-decoration:underline;">{{ __('client.nav.contact') }}</a>
        @endif
    </div>
</aside>
