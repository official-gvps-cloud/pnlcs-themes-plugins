{{-- Page header row: mobile menu button (sidebar layout), the sidebar
     collapse button, breadcrumbs and the page title. In the topbar layout
     the navbar already carries navigation and actions, so this row is just
     breadcrumbs, title and cart. --}}
@php
    $routeName = request()->route()?->getName() ?? 'client.home';
    // The Style Builder preview renders on an admin route; the preview shell
    // passes a clean label so the crumb never reads "Cloudzy Admin Style
    // Preview".
    $routeCrumb = \Illuminate\Support\Str::of($routeName)->after('client.')->replace(['.', '-', '_'], ' ')->headline();
    // On real pages prefer the translated page title the H1 and <title> use,
    // so client.ssl.index reads "SSL Certificates" rather than "Ssl Index",
    // and client.services.index reads "My Products & Services" instead of
    // "Services Index". yieldContent() is exactly what @yield compiles to;
    // the child view's title section is already rendered by this layout's
    // <title> and H1, so it is available here and safe to yield again.
    // The title section is stored already HTML-escaped (startSection runs
    // e() on an inline @section), so yieldContent() can contain entities such
    // as &amp;. Decode entities and strip tags to get the visible plain text;
    // the {{ $crumb }} output below then escapes exactly once. Without this,
    // an "&" in a page title rendered as the literal text "&amp;" in the crumb.
    $pageTitle = trim(strip_tags(html_entity_decode(
        (string) $__env->yieldContent('title'), ENT_QUOTES, 'UTF-8'
    )));
    $crumb = $czPreviewCrumb ?? ($pageTitle !== '' ? $pageTitle : $routeCrumb);
    $isSidebarLayout = ($czLayout['navigation'] ?? 'sidebar') === 'sidebar';
@endphp
<header class="cz-topbar">
    @if($isSidebarLayout)
    <button type="button" class="cz-topbar__action cz-menu-btn" data-cz-menu aria-expanded="false" aria-controls="cz-sidebar" aria-label="{{ __('Open navigation') }}" title="{{ __('Open navigation') }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <button type="button" class="cz-topbar__action cz-collapse-btn" data-cz-collapse
            data-expand-label="{{ __('Expand sidebar') }}" data-collapse-label="{{ __('Collapse sidebar') }}"
            aria-expanded="{{ request()->cookie('cloudzy_sidebar') === 'collapsed' ? 'false' : 'true' }}"
            aria-controls="cz-sidebar"
            aria-label="{{ __('Collapse sidebar') }}" title="{{ __('Collapse sidebar') }}">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h9M4 18h16"/><path d="m17 9-3 3 3 3"/></svg>
    </button>
    @endif

    <div style="min-width:0;">
        <div class="cz-topbar__crumbs">
            <a href="{{ route('client.home') }}">{{ __('client.my_account') }}</a>
            <span aria-hidden="true">/</span>
            <span>{{ $crumb }}</span>
        </div>
        {{-- Keep exactly one H1 per page: core dashboard has none, while most
             core pages already render their own H1 in the content section. --}}
        @if($czPageHasH1 ?? false)
        <div class="cz-topbar__title">@yield('title', __('client.my_account'))</div>
        @else
        <h1 class="cz-topbar__title">@yield('title', __('client.my_account'))</h1>
        @endif
    </div>

    <div class="cz-topbar__spacer"></div>

    <div class="cz-topbar__actions">
        @if($isSidebarLayout)
        <a href="{{ url('/') }}" class="cz-topbar__action" title="{{ __('client.nav.home_site') }}" aria-label="{{ __('client.nav.home_site') }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="m3 11 9-8 9 8"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg>
        </a>
        @endif
        <a href="{{ url('/client/cart') }}" class="cz-topbar__action cz-topbar__cart" title="{{ __('client.cart.shopping_cart') }}" aria-label="{{ __('client.cart.shopping_cart') }}">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><circle cx="9" cy="20" r="1.4"/><circle cx="18" cy="20" r="1.4"/><path d="M2 3h2.2l2.1 11.2a1.6 1.6 0 0 0 1.6 1.3h8.9a1.6 1.6 0 0 0 1.6-1.3L21 7H5.2"/></svg>
        </a>
        @if($isSidebarLayout)
        @if($darkModeEnabled ?? false)
        {{-- The sidebar foot hides this on the icon rail; dual mode keeps the
             rail icon-only, so the toggle sits beside Home/Cart there instead.
             theme.js syncs every [data-cz-dark] button's icon and aria state. --}}
        <button type="button" data-cz-dark class="cz-topbar__action cz-topbar__dark" aria-pressed="false" title="{{ __('client.toggle_dark_mode') }}" aria-label="{{ __('client.toggle_dark_mode') }}">
            <svg data-cz-dark-icon="light" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true" style="display:none"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.66 6.34l1.41-1.41"/></svg>
            <svg data-cz-dark-icon="dark" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><path d="M20.7 13.2A8.5 8.5 0 1 1 10.8 3.3a6.6 6.6 0 0 0 9.9 9.9z"/></svg>
        </button>
        @endif
        {{-- The horizontal navbar provides its own account and guest actions. --}}
        @auth
        <div class="pn-nav-item">
            <button type="button" class="cz-topbar__action" data-cz-dropdown aria-haspopup="true" aria-expanded="false" aria-controls="cz-topbar-user-menu" style="gap:8px;">
                <span class="cz-topbar__avatar">{{ initial(auth()->user()->first_name, 'U') }}</span>
                <span class="pn-user-name" style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ auth()->user()->first_name ?: auth()->user()->email }}</span>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div class="pn-dropdown" id="cz-topbar-user-menu">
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
        <a href="{{ route('client.login') }}" class="cz-topbar__action">{{ __('common.actions.login') }}</a>
        <a href="{{ route('client.register') }}" class="cz-topbar__action" style="background:var(--cz-primary);color:#fff;border-color:transparent;">{{ __('client.nav.get_started') }}</a>
        @endauth
        @endif
    </div>
</header>
