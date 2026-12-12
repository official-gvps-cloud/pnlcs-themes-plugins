<!DOCTYPE html>
<html lang="{{ $currentLocale ?? 'en' }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield("title", __("client.my_account")) - {{ company_name() }}</title>
    @include('partials.seo-meta')
    @vite(["resources/css/app.css", "resources/js/app.js"])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @if(!empty($customFavicon))
    <link rel="icon" href="{{ $customFavicon }}" type="image/png">
    @endif
    @if(!empty($themeCssVars))
    <style id="theme-vars">{!! $themeCssVars !!}</style>
    @endif
    @if(!empty($activeThemeAssets))
    <link rel="stylesheet" href="{{ $activeThemeAssets }}/css/theme.css">
    @endif
    @yield("styles")

    @if(($textDirection ?? 'ltr') === 'rtl')
    <link rel="stylesheet" href="{{ asset('css/rtl.css') }}">
    @endif
    {!! hook_output('ClientAreaHeadOutput', ['user' => auth()->user()]) !!}
    {{-- Appearance resolution runs AFTER ClientAreaHeadOutput, deliberately:
         the GvpsThemeSettings addon sets data-gvps-appearance-default /
         data-gvps-allow-toggle on <html> from that hook, so the resolver can
         only read the admin default once the hook has been echoed (Wave 3
         caught the old order as a real defect). It stays in the head, so it
         still executes before first paint - no flash of the wrong theme.
         With the addon absent the attributes are missing and the defaults
         are: system preference, toggling allowed. The pnlcs_theme cookie
         (the client's own choice) wins over the admin default whenever
         toggling is allowed. --}}
    <script>
    (function () {
        var h = document.documentElement;
        var def = h.getAttribute('data-gvps-appearance-default') || 'system';
        var allow = h.getAttribute('data-gvps-allow-toggle') !== '0';
        var saved = null;
        var m = document.cookie.match(/(?:^|;\s*)pnlcs_theme=(light|dark)/);
        if (allow && m) saved = m[1];
        var t = saved || (def === 'light' || def === 'dark' ? def
            : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
        h.setAttribute('data-theme', t);
    })();
    </script>
    @include('partials.dialog-boot')
    @include('partials.locale-alternates')
</head>
<body>
<a class="skip-link" href="#main-content">Skip to content</a>
@if(session('impersonating_admin_id'))
<div style="background:#d29922;color:#1f2328;padding:8px 16px;text-align:center;font-weight:600;font-size:13px;position:sticky;top:0;z-index:9999;">
    {{ __("client.impersonation.viewing_as") }} {{ auth()->user()->full_name ?? auth()->user()->email }}.
    <a href="{{ route('admin.clients.stop-impersonation') }}" style="color:#1f2328;text-decoration:underline;margin-left:10px;">
        &larr; {{ __("client.impersonation.return_to_admin") }}
    </a>
</div>
@endif

<nav class="pn-navbar" aria-label="{{ __('client.my_account') }}">
    <div class="pn-navbar-inner">
        <a href="{{ route("client.home") }}" class="pn-brand">
            @if(!empty($customLogo))
            <img src="{{ $customLogo }}" alt="{{ company_name() }}">
            @else
            <img class="gvps-logo-img" alt="{{ company_name() }}" hidden>
            <span class="pn-brand-text">{{ company_name() }}</span> <span class="pn-brand-dot"></span>
            @endif
        </a>

        <div class="pn-nav pn-desktop-nav">
            <div class="pn-nav-item">
                <a href="{{ route("client.home") }}" class="pn-nav-link {{ request()->routeIs("client.home") ? "active" : "" }}">{{ __('client.nav.dashboard') }}</a>
            </div>
            <div class="pn-nav-item">
                <button type="button" class="pn-nav-link {{ request()->routeIs("client.services.*") || request()->routeIs("client.store*") ? "active" : "" }}" aria-haspopup="true">{{ __('client.nav.services') }}
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="pn-dropdown">
                    <a href="{{ route("client.services.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"/></svg>
                        {{ __('client.nav.my_services') }}
                    </a>
                    <a href="{{ route("client.store") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        {{ __('client.nav.order_new_service') }}
                    </a>
                    @guest
                    @php $navGroups = \App\Models\ProductGroup::where('hidden', 0)->orderBy('sort_order')->get(); @endphp
                    @if($navGroups->isNotEmpty())
                    <div class="sep"></div>
                    @foreach($navGroups as $navGroup)
                    <a href="{{ route("client.store") }}?kategori={{ $navGroup->slug }}">{{ $navGroup->name }}</a>
                    @endforeach
                    @endif
                    @endguest
                </div>
            </div>
            <div class="pn-nav-item">
                <button type="button" class="pn-nav-link {{ request()->routeIs("client.domains.*") ? "active" : "" }}" aria-haspopup="true">{{ __('client.nav.domains') }}
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="pn-dropdown">
                    <a href="{{ route("client.domains.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03-3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>
                        {{ __('client.nav.my_domains') }}
                    </a>
                    <a href="{{ url('/') }}"><svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg> {{ __('client.nav.home_site') }}</a>
                    <a href="{{ url('/client/domain-search') }}"><svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35"/></svg> {{ __('client.nav.register_domain') }}</a>
                    <a href="{{ url('/client/domain-pricing') }}"><svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg> {{ __('client.nav.domain_pricing') }}</a>
                </div>
            </div>
            <div class="pn-nav-item">
                <a href="{{ route("client.ssl.index") }}" class="pn-nav-link {{ request()->routeIs("client.ssl.*") ? "active" : "" }}">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>{{ __('client.nav.ssl') }}
                </a>
            </div>
            <div class="pn-nav-item">
                <button type="button" class="pn-nav-link {{ request()->routeIs("client.invoices.*") || request()->routeIs("client.funds.*") || request()->routeIs("client.quotes.*") || request()->routeIs("client.payment-methods.*") || request()->routeIs("client.emails.*") ? "active" : "" }}" aria-haspopup="true">{{ __('client.nav.billing') }}
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="pn-dropdown">
                    <a href="{{ route("client.invoices.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        {{ __('client.nav.invoices') }}
                    </a>
                    <a href="{{ route("client.funds.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        {{ __('client.nav.add_funds') }}
                    </a>
                    <div class="sep"></div>
                    <a href="{{ route("client.quotes.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        {{ __('client.nav.quotes') }}
                    </a>
                    <a href="{{ route("client.payment-methods.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        {{ __('client.nav.payment_methods') }}
                    </a>
                    <a href="{{ route("client.emails.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ __('client.nav.email_history') }}
                    </a>
                </div>
            </div>
            <div class="pn-nav-item">
                <button type="button" class="pn-nav-link {{ request()->routeIs("client.tickets.*") || request()->routeIs("client.kb.*") || request()->routeIs("client.announcements.*") || request()->routeIs("client.contact") || request()->routeIs("client.downloads.*") ? "active" : "" }}" aria-haspopup="true">{{ __('client.nav.support') }}
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="pn-dropdown">
                    <a href="{{ route("client.tickets.create") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        {{ __('client.nav.open_ticket') }}
                    </a>
                    <a href="{{ route("client.tickets.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
                        {{ __('client.nav.my_tickets') }}
                    </a>
                    <div class="sep"></div>
                    @if(kb_enabled())
                    <a href="{{ route("client.kb.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        {{ __('client.nav.knowledge_base') }}
                    </a>
                    @endif
                    <a href="{{ route("client.announcements.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        {{ __('client.nav.announcements') }}
                    </a>
                    <a href="{{ route("client.network-status") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                        {{ __('client.nav.network_status') }}
                    </a>
                </div>
            </div>
            <div class="pn-nav-item">
                <button type="button" class="pn-nav-link {{ request()->routeIs("client.account.*") ? "active" : "" }}" aria-haspopup="true">{{ __('client.nav.account') }}
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div class="pn-dropdown">
                    <a href="{{ route("client.account.profile") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        {{ __('client.nav.edit_profile') }}
                    </a>
                    <a href="{{ route("client.account.password") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        {{ __('client.nav.change_password') }}
                    </a>
                    <a href="{{ route("client.account.contacts") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ __('client.nav.contacts') }}
                    </a>
                    @if(\App\Support\ClientPermissions::ownsActiveAccount(auth()->user()))
                    <a href="{{ route("client.account.users") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        {{ __('client.nav.account_users') }}
                    </a>
                    @endif
                    <a href="{{ route("client.account.security") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        {{ __('client.nav.security') }}
                    </a>
                    <div class="sep"></div>
                    <a href="{{ route("client.affiliates.index") }}">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684 3 3 0 00-5.368-2.684z"/></svg>
                        {{ __('client.nav.affiliates') }}
                    </a>
                </div>
            </div>
        </div>

        <div class="pn-nav-right">
            @include("client.layouts.partials.language-selector")
            @include("client.layouts.partials.currency-selector")
            @if($darkModeEnabled ?? false)
            <button type="button" onclick="toggleDarkMode()" class="dark-toggle gvps-theme-toggle" title="{{ __('client.toggle_dark_mode') }}" aria-label="{{ __('client.toggle_dark_mode') }}" style="background:none;border:1px solid var(--border);border-radius:6px;padding:5px 9px;cursor:pointer;color:var(--muted);font-size:15px;">
                <i class="ri-sun-line" id="lightIcon" style="display:none;"></i>
                <i class="ri-moon-line" id="darkIcon"></i>
            </button>
            @endif
            @auth
            <div class="pn-nav-item">
                <a class="pn-user-btn pn-nav-link" href="#" aria-haspopup="true">
                    <div class="pn-avatar">{{ initial(auth()->user()->first_name, "U") }}</div>
                    <span class="pn-user-name">{{ auth()->user()->first_name }}</span>
                    <svg class="pn-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </a>
                <div class="pn-dropdown" style="right:0;left:auto;min-width:190px;">
                    <a href="{{ route("client.account.profile") }}">{{ __('client.nav.my_profile') }}</a>
                    <div class="sep"></div>
                    <a href="{{ route("client.funds.index") }}">{{ __('client.nav.add_funds') }}</a>
                    <div class="sep"></div>
                    <form method="POST" action="{{ route("client.logout") }}" style="padding:0;">
                        @csrf
                        <button type="submit" style="display:flex;align-items:center;gap:8px;width:100%;padding:7px 10px;font-size:13px;font-weight:500;color:var(--danger);background:none;border:none;cursor:pointer;border-radius:6px;text-align:left;font-family:inherit;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            {{ __('client.nav.sign_out') }}
                        </button>
                    </form>
                </div>
            </div>
            @else
            <a href="{{ route("client.login") }}" class="btn btn-outline btn-sm pn-guest-btn">{{ __('common.actions.login') }}</a>
            <a href="{{ route("client.register") }}" class="btn btn-primary btn-sm pn-guest-btn">{{ __('client.nav.get_started') }}</a>
            @endauth
        </div>

        <button type="button" class="pn-hamburger" id="pnDrawerToggle" aria-controls="pnMobileMenu" aria-expanded="false" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<div class="pn-shell">
    <aside class="pn-sidebar" aria-label="{{ __('client.my_account') }}">
        <nav class="pn-sidebar-nav">
            <a class="pn-side-link {{ request()->routeIs("client.home") ? "active" : "" }}" href="{{ route("client.home") }}">{{ __('client.nav.dashboard') }}</a>

            <div class="pn-sidebar-sec">{{ __('client.nav.services') }}</div>
            <a class="pn-side-link {{ request()->routeIs("client.services.index") ? "active" : "" }}" href="{{ route("client.services.index") }}">{{ __('client.nav.my_services') }}</a>
            <a class="pn-side-link {{ request()->routeIs("client.store*") ? "active" : "" }}" href="{{ route("client.store") }}">{{ __('client.nav.order_new_service') }}</a>

            <div class="pn-sidebar-sec">{{ __('client.nav.domains') }}</div>
            <a class="pn-side-link {{ request()->routeIs("client.domains.*") ? "active" : "" }}" href="{{ route("client.domains.index") }}">{{ __('client.nav.my_domains') }}</a>
            <a class="pn-side-link" href="{{ url('/client/domain-search') }}">{{ __('client.nav.register_domain') }}</a>
            <a class="pn-side-link" href="{{ url('/client/domain-pricing') }}">{{ __('client.nav.domain_pricing') }}</a>
            <a class="pn-side-link {{ request()->routeIs("client.ssl.*") ? "active" : "" }}" href="{{ route("client.ssl.index") }}">{{ __('client.nav.ssl') }}</a>

            <div class="pn-sidebar-sec">{{ __('client.nav.billing') }}</div>
            <a class="pn-side-link {{ request()->routeIs("client.invoices.*") ? "active" : "" }}" href="{{ route("client.invoices.index") }}">{{ __('client.nav.invoices') }}</a>
            <a class="pn-side-link {{ request()->routeIs("client.funds.*") ? "active" : "" }}" href="{{ route("client.funds.index") }}">{{ __('client.nav.add_funds') }}</a>
            <a class="pn-side-link {{ request()->routeIs("client.quotes.*") ? "active" : "" }}" href="{{ route("client.quotes.index") }}">{{ __('client.nav.quotes') }}</a>
            <a class="pn-side-link {{ request()->routeIs("client.payment-methods.*") ? "active" : "" }}" href="{{ route("client.payment-methods.index") }}">{{ __('client.nav.payment_methods') }}</a>
            <a class="pn-side-link {{ request()->routeIs("client.emails.*") ? "active" : "" }}" href="{{ route("client.emails.index") }}">{{ __('client.nav.email_history') }}</a>

            <div class="pn-sidebar-sec">{{ __('client.nav.support') }}</div>
            <a class="pn-side-link {{ request()->routeIs("client.tickets.create") ? "active" : "" }}" href="{{ route("client.tickets.create") }}">{{ __('client.nav.open_ticket') }}</a>
            <a class="pn-side-link {{ request()->routeIs("client.tickets.index") || request()->routeIs("client.tickets.show") ? "active" : "" }}" href="{{ route("client.tickets.index") }}">{{ __('client.nav.my_tickets') }}</a>
            @if(kb_enabled())
            <a class="pn-side-link {{ request()->routeIs("client.kb.*") ? "active" : "" }}" href="{{ route("client.kb.index") }}">{{ __('client.nav.knowledge_base') }}</a>
            @endif
            <a class="pn-side-link {{ request()->routeIs("client.announcements.*") ? "active" : "" }}" href="{{ route("client.announcements.index") }}">{{ __('client.nav.announcements') }}</a>
            <a class="pn-side-link {{ request()->routeIs("client.network-status") ? "active" : "" }}" href="{{ route("client.network-status") }}">{{ __('client.nav.network_status') }}</a>

            <div class="pn-sidebar-sec">{{ __('client.nav.account') }}</div>
            <a class="pn-side-link {{ request()->routeIs("client.account.profile") ? "active" : "" }}" href="{{ route("client.account.profile") }}">{{ __('client.nav.edit_profile') }}</a>
            <a class="pn-side-link {{ request()->routeIs("client.account.password") ? "active" : "" }}" href="{{ route("client.account.password") }}">{{ __('client.nav.change_password') }}</a>
            <a class="pn-side-link {{ request()->routeIs("client.account.contacts") ? "active" : "" }}" href="{{ route("client.account.contacts") }}">{{ __('client.nav.contacts') }}</a>
            @if(\App\Support\ClientPermissions::ownsActiveAccount(auth()->user()))
            <a class="pn-side-link {{ request()->routeIs("client.account.users") ? "active" : "" }}" href="{{ route("client.account.users") }}">{{ __('client.nav.account_users') }}</a>
            @endif
            <a class="pn-side-link {{ request()->routeIs("client.account.security") ? "active" : "" }}" href="{{ route("client.account.security") }}">{{ __('client.nav.security') }}</a>
            <a class="pn-side-link {{ request()->routeIs("client.affiliates.*") ? "active" : "" }}" href="{{ route("client.affiliates.index") }}">{{ __('client.nav.affiliates') }}</a>
        </nav>
    </aside>

    <main class="pn-main" id="main-content" tabindex="-1">
        @if(session("success"))
            <div class="pn-alert pn-alert-success" role="status">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session("success") }}
            </div>
        @endif
        @if(session("error"))
            <div class="pn-alert pn-alert-error" role="alert">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session("error") }}
            </div>
        @endif
        @if($errors->any())
            <div class="pn-alert pn-alert-error" role="alert">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <div>
                    @foreach($errors->all() as $validationError)
                        <div>{{ $validationError }}</div>
                    @endforeach
                </div>
            </div>
        @endif
        @if(session("info"))
            <div class="pn-alert pn-alert-info" role="status">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session("info") }}
            </div>
        @endif
        @if(session("warning"))
            <div class="pn-alert pn-alert-warning" role="status">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                {{ session("warning") }}
            </div>
        @endif

        @if(auth()->check()
            && \App\Http\Controllers\Client\EmailVerificationController::required()
            && ! auth()->user()->hasVerifiedEmail()
            && ! request()->routeIs('client.verification.*'))
            <div class="pn-alert pn-alert-warning" role="status">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>
                    {{ __('client.email_verify.banner', ['email' => auth()->user()->email]) }}
                    <a href="{{ route('client.verification.notice') }}" style="text-decoration:underline;font-weight:600;">{{ __('client.email_verify.banner_link') }}</a>
                </span>
            </div>
        @endif

        @auth
            @foreach(app(\App\Http\Controllers\Client\WithdrawalController::class)->openOrders() as $withdrawable)
                <div class="pn-alert pn-alert-info" role="status">
                    <span>
                        {{ __('client.withdrawal.banner', ['order' => $withdrawable->order_num, 'date' => $withdrawable->created_at->format(date_fmt()), 'until' => $withdrawable->created_at->copy()->addDays(\App\Http\Controllers\Client\WithdrawalController::DAYS)->format(date_fmt())]) }}
                        <a href="{{ route('client.withdrawal.show', $withdrawable) }}" style="text-decoration:underline;font-weight:600;">{{ __('client.withdrawal.link') }}</a>
                    </span>
                </div>
            @endforeach
        @endauth

        @yield("content")
    </main>
</div>

<div id="pnDrawerScrim" class="pn-drawer-scrim"></div>
<div id="pnMobileMenu" class="pn-mobile-menu" aria-label="{{ __('client.my_account') }}">
    @guest
    <div class="pn-mobile-guest">
        <a href="{{ route("client.login") }}" class="btn btn-outline btn-sm">{{ __('common.actions.login') }}</a>
        <a href="{{ route("client.register") }}" class="btn btn-primary btn-sm">{{ __('client.nav.get_started') }}</a>
    </div>
    @endguest
    <a href="{{ route("client.home") }}">{{ __('client.nav.dashboard') }}</a>
    <div class="pn-mobile-sec">{{ __('client.nav.services') }}</div>
    <a href="{{ route("client.services.index") }}" style="padding-left:36px">{{ __('client.nav.my_services') }}</a>
    <a href="{{ route("client.store") }}" style="padding-left:36px">{{ __('client.nav.order_new') }}</a>
    <div class="pn-mobile-sec">{{ __('client.nav.domains') }}</div>
    <a href="{{ route("client.domains.index") }}" style="padding-left:36px">{{ __('client.nav.my_domains') }}</a>
    <a href="{{ route("client.ssl.index") }}" style="padding-left:36px">{{ __('client.nav.ssl') }}</a>
    <div class="pn-mobile-sec">{{ __('client.nav.billing') }}</div>
    <a href="{{ route("client.invoices.index") }}" style="padding-left:36px">{{ __('client.nav.invoices') }}</a>
    <a href="{{ route("client.funds.index") }}" style="padding-left:36px">{{ __('client.nav.add_funds') }}</a>
    <div class="pn-mobile-sec">{{ __('client.nav.support') }}</div>
    <a href="{{ route("client.tickets.create") }}" style="padding-left:36px">{{ __('client.nav.open_ticket') }}</a>
    <a href="{{ route("client.tickets.index") }}" style="padding-left:36px">{{ __('client.nav.my_tickets') }}</a>
    @if(kb_enabled())
    <a href="{{ route("client.kb.index") }}" style="padding-left:36px">{{ __('client.nav.knowledge_base') }}</a>
    @endif
    <a href="{{ route("client.announcements.index") }}" style="padding-left:36px">{{ __('client.nav.announcements') }}</a>
    <a href="{{ route("client.network-status") }}" style="padding-left:36px">{{ __('client.nav.network_status') }}</a>
    <div class="pn-mobile-sec">{{ __('client.nav.account') }}</div>
    <a href="{{ route("client.account.profile") }}" style="padding-left:36px">{{ __('client.nav.profile') }}</a>
    <a href="{{ route("client.account.password") }}" style="padding-left:36px">{{ __('client.nav.password') }}</a>
    <a href="{{ route("client.account.contacts") }}" style="padding-left:36px">{{ __('client.nav.contacts') }}</a>
    @auth
    <div style="padding:12px 24px 8px;">
        <form method="POST" action="{{ route("client.logout") }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm" style="width:100%;justify-content:center;">{{ __('client.nav.sign_out') }}</button>
        </form>
    </div>
    @endauth
</div>

<footer class="pn-footer">
    <span>&copy; {{ date("Y") }} {{ company_name() }}. {{ __('client.footer.all_rights_reserved') }}</span>
    &nbsp;&middot;&nbsp;
    <a href="{{ route("client.contact") }}">{{ __('client.nav.contact') }}</a>
    &nbsp;&middot;&nbsp;
    <a href="{{ route("client.announcements.index") }}">{{ __('client.nav.announcements') }}</a>
    @if(kb_enabled())
    &nbsp;&middot;&nbsp;
    <a href="{{ route("client.kb.index") }}">{{ __('client.nav.knowledge_base') }}</a>
    @endif
</footer>

@yield("scripts")
@stack('scripts')
<script>
// Fold the top bar into the menu button when it does not fit the window.
(function () {
    var bar = document.querySelector(".pn-navbar"), inner = bar && bar.querySelector(".pn-navbar-inner");
    if (!inner) return;
    function fit() {
        bar.classList.remove("pn-compact");
        if (inner.scrollWidth > inner.clientWidth + 1) bar.classList.add("pn-compact");
    }
    fit();
    window.addEventListener("resize", fit);
    window.addEventListener("load", fit);
})();
// Dropdown click toggle for touch, plus keyboard (Escape closes).
document.querySelectorAll(".pn-nav-item > .pn-nav-link, .pn-nav-item > button.pn-nav-link").forEach(function(link) {
    link.addEventListener("click", function(e) {
        var item = this.closest(".pn-nav-item");
        if (item.querySelector(".pn-dropdown")) {
            e.preventDefault();
            document.querySelectorAll(".pn-nav-item.open").forEach(function(el) {
                if (el !== item) el.classList.remove("open");
            });
            item.classList.toggle("open");
        }
    });
});
document.addEventListener("click", function(e) {
    if (!e.target.closest(".pn-nav-item")) {
        document.querySelectorAll(".pn-nav-item.open").forEach(function(el) { el.classList.remove("open"); });
    }
});
document.addEventListener("keydown", function(e) {
    if (e.key === "Escape") {
        document.querySelectorAll(".pn-nav-item.open").forEach(function(el) { el.classList.remove("open"); });
        closeDrawer();
    }
});
// Mobile drawer (shared by topbar overflow and sidebar off-canvas).
var pnDrawerToggle = document.getElementById("pnDrawerToggle"),
    pnMobileMenu = document.getElementById("pnMobileMenu"),
    pnDrawerScrim = document.getElementById("pnDrawerScrim");
function closeDrawer() {
    if (pnMobileMenu) pnMobileMenu.classList.remove("open");
    if (pnDrawerScrim) pnDrawerScrim.classList.remove("show");
    if (pnDrawerToggle) pnDrawerToggle.setAttribute("aria-expanded", "false");
}
if (pnDrawerToggle && pnMobileMenu) {
    pnDrawerToggle.addEventListener("click", function () {
        var open = pnMobileMenu.classList.toggle("open");
        if (pnDrawerScrim) pnDrawerScrim.classList.toggle("show", open);
        pnDrawerToggle.setAttribute("aria-expanded", open ? "true" : "false");
    });
    if (pnDrawerScrim) pnDrawerScrim.addEventListener("click", closeDrawer);
    pnMobileMenu.querySelectorAll("a").forEach(function (a) { a.addEventListener("click", closeDrawer); });
    window.addEventListener("resize", function () { if (window.innerWidth >= 961) closeDrawer(); });
}
// Addon logo: --gvps-logo-url is a CSS var holding url("..."); materialise it.
(function () {
    var img = document.querySelector(".gvps-logo-img");
    if (!img) return;
    var raw = getComputedStyle(document.documentElement).getPropertyValue("--gvps-logo-url").trim();
    var m = raw.match(/^url\(["']?(.*?)["']?\)$/);
    if (m && m[1]) {
        img.src = m[1];
        img.hidden = false;
        var t = document.querySelector(".pn-brand-text"), d = document.querySelector(".pn-brand-dot");
        if (t) t.style.display = "none";
        if (d) d.style.display = "none";
    }
})();
// Guard against double submits while a form is in flight.
document.querySelectorAll('form').forEach(function(f){
    f.addEventListener('submit',function(){
        var btn=f.querySelector('button[type=submit],input[type=submit]');
        if(btn&&!btn.disabled){btn.disabled=true;btn.classList.add('submitting');
        setTimeout(function(){btn.disabled=false;btn.classList.remove('submitting');},5000);}
    });
});
</script>

<link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet">
<script>
function toggleDarkMode(){
    if (document.documentElement.getAttribute('data-gvps-allow-toggle') === '0') return;
    var d=document.documentElement.getAttribute('data-theme')==='dark';var n=d?'light':'dark';
    document.documentElement.setAttribute('data-theme',n);
    document.cookie='pnlcs_theme='+n+';path=/;max-age=31536000;SameSite=Lax';
    var li=document.getElementById('lightIcon'),di=document.getElementById('darkIcon');
    if(li&&di){li.style.display=d?'':'none';di.style.display=d?'none':'';}
}
(function(){var dark=document.documentElement.getAttribute('data-theme')==='dark';var li=document.getElementById('lightIcon'),di=document.getElementById('darkIcon');if(li&&di){li.style.display=dark?'':'none';di.style.display=dark?'none':'';}})();
</script>
{!! hook_output('ClientAreaFooterOutput', ['user' => auth()->user()]) !!}
</body>
</html>
