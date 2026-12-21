{{-- Cloudzy override of the public main navigation.

     Core ships sections/navigation.blade.php with four hardcoded Hosting
     links and a hardcoded promo. This override is structure-compatible (same
     .main-nav__* classes, shared navigation controller) but:
       - Hosting mega + Servers dropdown list the operator's REAL visible
         product groups/products via CloudzyStudio\Support\Catalog, deep
         linking to each product's store configure page;
       - the mega promo (text / button / URL / on-off) is editable in
         Cloudzy Studio → Brand and stored in addon_settings.nav_promo.
     When the addon is absent (class_exists false) it falls back to the exact
     core links and promo, so the theme still works standalone. --}}
@php
    $czNavCatalog = null;
    $czNavPromo = null;
    if (class_exists(\Modules\Addons\CloudzyStudio\Support\Catalog::class)) {
        try {
            $czNavCatalog = [
                'hosting' => \Modules\Addons\CloudzyStudio\Support\Catalog::hostingProducts(),
                'servers' => \Modules\Addons\CloudzyStudio\Support\Catalog::serverProducts(),
            ];
        } catch (\Throwable) {
            $czNavCatalog = null;
        }
    }
    if (class_exists(\Modules\Addons\CloudzyStudio\Support\Settings::class)) {
        try {
            $czNavPromo = \Modules\Addons\CloudzyStudio\Support\Settings::navPromo();
        } catch (\Throwable) {
            $czNavPromo = null;
        }
    }

    $czAddonActive = $czNavCatalog !== null;
    $czHostingProducts = $czNavCatalog['hosting'] ?? [];
    $czServerProducts = $czNavCatalog['servers'] ?? [];

    // Promo: addon settings when present, otherwise the core hardcoded copy.
    $czPromoEnabled = $czNavPromo !== null ? (bool) ($czNavPromo['enabled'] ?? true) : true;
    $czPromoText = $czNavPromo['text'] ?? 'Get 50% off your first hosting plan!';
    $czPromoLabel = $czNavPromo['button_label'] ?? 'Claim Now';
    $czPromoUrl = $czNavPromo['button_url'] ?? route('client.register');
@endphp
<nav class="main-nav">
    <div class="container">
        <div class="main-nav__inner">
            <a href="{{ route('home') }}" class="main-nav__brand">
                @if(!empty($customLogo))
                    <img src="{{ $customLogo }}" alt="{{ $brandName ?? 'PNLCS' }}">
                @else
                    {{ $brandName ?? 'PNLCS' }}<span class="main-nav__brand-dot"></span>
                @endif
            </a>

            <div class="main-nav__menu">
                <div class="main-nav__item">
                    <button type="button" class="main-nav__link" aria-expanded="false" aria-controls="cz-nav-domains">{{ __('sections.nav.domains') }} <i class="ri-arrow-down-s-line" aria-hidden="true"></i></button>
                    <div class="main-nav__dropdown" id="cz-nav-domains">
                        <a href="{{ url('/client/domain-search') }}" class="main-nav__dropdown-link"><i class="ri-search-line"></i> {{ __('sections.nav.domain_search') }}</a>
                        <a href="{{ url('/client/domain-search') }}" class="main-nav__dropdown-link"><i class="ri-exchange-line"></i> {{ __('sections.nav.domain_transfer') }}</a>
                        <a href="{{ url('/client/domain-search') }}" class="main-nav__dropdown-link"><i class="ri-file-search-line"></i> {{ __('sections.nav.whois_lookup') }}</a>
                    </div>
                </div>

                <div class="main-nav__item">
                    <button type="button" class="main-nav__link" aria-expanded="false" aria-controls="cz-nav-hosting">{{ __('sections.nav.hosting') }} <i class="ri-arrow-down-s-line" aria-hidden="true"></i></button>
                    <div class="main-nav__mega" id="cz-nav-hosting">
                        <div class="main-nav__mega-grid">
                            @if($czAddonActive)
                                @forelse($czHostingProducts as $czProduct)
                                    <a href="{{ $czProduct['url'] }}" class="main-nav__mega-card">
                                        <span class="main-nav__mega-card__icon"><i class="{{ $czProduct['icon'] }}"></i></span>
                                        <span class="main-nav__mega-card__body">
                                            <span class="main-nav__mega-card__title">{{ $czProduct['name'] }}</span>
                                            <span class="main-nav__mega-card__sub">{{ $czProduct['group'] }}</span>
                                        </span>
                                    </a>
                                @empty
                                    <a href="{{ url('/client/store') }}" class="main-nav__mega-card">
                                        <span class="main-nav__mega-card__icon"><i class="ri-server-line"></i></span>
                                        <span class="main-nav__mega-card__body">
                                            <span class="main-nav__mega-card__title">Browse hosting plans</span>
                                            <span class="main-nav__mega-card__sub">View all products</span>
                                        </span>
                                    </a>
                                @endforelse
                            @else
                                {{-- Theme standalone: the exact core fallback links. --}}
                                <a href="{{ url('/client/store') }}" class="main-nav__mega-card">
                                    <span class="main-nav__mega-card__icon"><i class="ri-server-line"></i></span>
                                    <span class="main-nav__mega-card__body"><span class="main-nav__mega-card__title">{{ __('sections.nav.shared_hosting') }}</span></span>
                                </a>
                                <a href="{{ url('/client/store') }}" class="main-nav__mega-card">
                                    <span class="main-nav__mega-card__icon"><i class="ri-wordpress-line"></i></span>
                                    <span class="main-nav__mega-card__body"><span class="main-nav__mega-card__title">{{ __('sections.nav.wordpress_hosting') }}</span></span>
                                </a>
                                <a href="{{ url('/client/store') }}" class="main-nav__mega-card">
                                    <span class="main-nav__mega-card__icon"><i class="ri-building-line"></i></span>
                                    <span class="main-nav__mega-card__body"><span class="main-nav__mega-card__title">{{ __('sections.nav.business_hosting') }}</span></span>
                                </a>
                                <a href="{{ url('/client/store') }}" class="main-nav__mega-card">
                                    <span class="main-nav__mega-card__icon"><i class="ri-group-line"></i></span>
                                    <span class="main-nav__mega-card__body"><span class="main-nav__mega-card__title">{{ __('sections.nav.reseller_hosting') }}</span></span>
                                </a>
                                @if(!empty($apps))
                                <a href="#apps" class="main-nav__mega-card">
                                    <span class="main-nav__mega-card__icon"><i class="ri-apps-2-line"></i></span>
                                    <span class="main-nav__mega-card__body"><span class="main-nav__mega-card__title">{{ __('sections.nav.docker_hosting') }}</span></span>
                                </a>
                                @endif
                            @endif
                        </div>

                        @if($czPromoEnabled && trim((string) $czPromoText) !== '' && trim((string) $czPromoLabel) !== '')
                        <div class="main-nav__mega-promo">
                            <span class="main-nav__mega-promo-text"><i class="ri-gift-2-line"></i> {{ $czPromoText }}</span>
                            <a href="{{ $czPromoUrl }}" class="main-nav__mega-promo-btn">{{ $czPromoLabel }}</a>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="main-nav__item">
                    <button type="button" class="main-nav__link" aria-expanded="false" aria-controls="cz-nav-servers">{{ __('sections.nav.servers') }} <i class="ri-arrow-down-s-line" aria-hidden="true"></i></button>
                    <div class="main-nav__dropdown" id="cz-nav-servers">
                        @if($czAddonActive)
                            @forelse($czServerProducts as $czProduct)
                                <a href="{{ $czProduct['url'] }}" class="main-nav__dropdown-link"><i class="{{ $czProduct['icon'] }}"></i> {{ $czProduct['name'] }}</a>
                            @empty
                                <a href="{{ url('/client/store') }}" class="main-nav__dropdown-link"><i class="ri-server-line"></i> View all servers</a>
                            @endforelse
                        @else
                            <a href="{{ url('/client/store') }}" class="main-nav__dropdown-link"><i class="ri-cloud-line"></i> {{ __('sections.nav.vps_server') }}</a>
                            <a href="{{ url('/client/store') }}" class="main-nav__dropdown-link"><i class="ri-hard-drive-2-line"></i> {{ __('sections.nav.vds_server') }}</a>
                            <a href="{{ url('/client/store') }}" class="main-nav__dropdown-link"><i class="ri-server-line"></i> {{ __('sections.nav.dedicated_server') }}</a>
                        @endif
                    </div>
                </div>

                <div class="main-nav__item">
                    <a href="{{ url('/client/knowledgebase') }}" class="main-nav__link">{{ __('sections.nav.knowledge_base') }}</a>
                </div>
                <div class="main-nav__item">
                    <a href="{{ url('/client/store') }}" class="main-nav__link">{{ __('sections.nav.store') }}</a>
                </div>
            </div>

            <div class="main-nav__right">
                @if($darkModeEnabled ?? false)
                <button type="button" class="dark-toggle" aria-label="{{ __('client.toggle_dark_mode') }}" title="{{ __('client.toggle_dark_mode') }}" aria-pressed="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'true' : 'false' }}">
                    <i class="ri-sun-line" aria-hidden="true"></i>
                    <i class="ri-moon-line" aria-hidden="true"></i>
                </button>
                @endif
                <a href="{{ url('/client/cart') }}" class="main-nav__cart" aria-label="{{ __('client.cart.view_cart') }}"><i class="ri-shopping-cart-2-line" aria-hidden="true"></i></a>
                <a href="{{ route('client.login') }}" class="main-nav__login">{{ __('common.actions.login') }}</a>
                <button type="button" class="main-nav__hamburger" aria-label="{{ __('Menu') }}" aria-expanded="false" aria-controls="cz-nav-mobile"><i class="ri-menu-line" aria-hidden="true"></i></button>
            </div>
        </div>
    </div>

    <div class="main-nav__mobile-menu" id="cz-nav-mobile" hidden>
        <a href="{{ url('/client/domain-search') }}">{{ __('sections.nav.domain_search') }}</a>
        <a href="{{ url('/client/store') }}">{{ __('sections.nav.store') }}</a>
        <a href="{{ url('/client/store') }}">{{ __('sections.nav.hosting_plans') }}</a>
        @foreach($czHostingProducts as $czProduct)
            <a href="{{ $czProduct['url'] }}" class="main-nav__mobile-product">{{ $czProduct['name'] }}</a>
        @endforeach
        <a href="{{ url('/client/store') }}">{{ __('sections.nav.vps_server') }}</a>
        @foreach($czServerProducts as $czProduct)
            <a href="{{ $czProduct['url'] }}" class="main-nav__mobile-product">{{ $czProduct['name'] }}</a>
        @endforeach
        <a href="{{ url('/client/knowledgebase') }}">{{ __('sections.nav.knowledge_base') }}</a>
        <a href="{{ url('/client/contact') }}">{{ __('sections.nav.contact') }}</a>
        <a href="{{ route('client.login') }}">{{ __('common.actions.login') }}</a>
        <a href="{{ route('client.register') }}">{{ __('sections.nav.sign_up') }}</a>
    </div>
</nav>

@include('partials.navigation-support')
