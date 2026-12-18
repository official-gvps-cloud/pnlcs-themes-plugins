{{-- Cloudzy override of the public footer.

     Core ships sections/footer.blade.php with hardcoded Hosting links (all to
     /client/store), pnlcs.com contact defaults and a doubled copyright marker.
     This override keeps the exact .footer__* markup/classes (website.css styles
     it unchanged) but:
       - lists the operator's REAL products via CloudzyStudio Catalog, deep
         linking to each product's store configure page;
       - falls through footer settings -> homepage footer content -> white-label
         settings -> core defaults for contact/website/copyright;
       - honours the Studio footer visibility toggles;
       - works standalone (addon absent) with the original core links. --}}
@php
    $c = $content ?? collect();
    $footerDesc = $c->has('description') ? $c->get('description')->content_value : null;
    $footerEmail = $c->has('email') ? $c->get('email')->content_value : null;
    $footerContentSupport = $c->has('support_email') ? $c->get('support_email')->content_value : null;
    $footerWebsite = $c->has('website') ? $c->get('website')->content_value : null;

    // Studio footer manager settings (all keys always present with defaults).
    $ft = [];
    if (class_exists(\Modules\Addons\CloudzyStudio\Support\Settings::class)) {
        try { $ft = \Modules\Addons\CloudzyStudio\Support\Settings::footer(); } catch (\Throwable) { $ft = []; }
    }
    $ftGet = static function (string $key, $default = '') use ($ft) {
        $v = $ft[$key] ?? null;
        return (is_string($v) && trim($v) !== '') ? $v : $default;
    };
    $show = static function (string $key) use ($ft): bool {
        // Default-on when the addon/settings are absent so the standalone
        // footer matches core exactly.
        return array_key_exists($key, $ft) ? (bool) $ft[$key] : true;
    };

    // Demo seed data ships the core vendor's own contact/website strings in
    // the homepage footer content. Treat those exact defaults as "unset" so the
    // operator's white-label identity wins, while genuinely edited content
    // (anything not a known core default) is still respected.
    $isCoreDefault = static function (?string $value, array $defaults): bool {
        $v = strtolower(trim((string) $value));
        if ($v === '') { return true; }
        $v = preg_replace('#^https?://(www\.)?#', '', $v);
        return in_array($v, $defaults, true);
    };
    $seedEmail = $isCoreDefault($footerEmail, ['info@pnlcs.com']) ? null : $footerEmail;
    $seedSupport = $isCoreDefault($footerContentSupport, ['support@pnlcs.com', 'info@pnlcs.com']) ? null : $footerContentSupport;
    $seedWebsite = $isCoreDefault($footerWebsite, ['panelica.com', 'www.panelica.com', 'pnlcs.com']) ? null : $footerWebsite;

    // White-label fallbacks (ThemeComposer shares these; they are null when unset).
    $bName = $brandName ?? 'PNLCS';
    $wlUrl = is_string($brandUrl ?? null) ? $brandUrl : '';
    $wlEmail = is_string($brandEmail ?? null) ? $brandEmail : '';
    $wlCopyright = is_string($brandCopyright ?? null) ? $brandCopyright : '';

    $bUrl = $ftGet('url') !== '' ? $ftGet('url') : ($wlUrl !== '' ? $wlUrl : 'https://www.panelica.com');

    // Website label: explicit override -> non-default homepage content -> host
    // of the white-label company URL -> panelica.com. Never show a stale
    // pnlcs.com label next to the operator's own gvps.cloud link.
    $websiteLabel = (string) ($ftGet('website') ?: $seedWebsite);
    if (trim($websiteLabel) === '' && $wlUrl !== '') {
        $host = parse_url($wlUrl, PHP_URL_HOST);
        $websiteLabel = is_string($host) ? preg_replace('/^www\./', '', $host) : '';
    }
    if (trim($websiteLabel) === '') { $websiteLabel = 'panelica.com'; }

    $bEmail = $ftGet('email') ?: $seedEmail ?: ($wlEmail !== '' ? $wlEmail : 'info@pnlcs.com');
    $bSupportEmail = $ftGet('support_email') ?: $seedSupport ?: ($wlEmail !== '' ? $wlEmail : 'support@pnlcs.com');
    $bDesc = $ftGet('description') ?: $footerDesc ?: ($bName.' '.__('sections.footer.description'));

    // Copyright: Studio override -> white-label -> name. Normalise a duplicated
    // leading © and avoid stamping the year twice.
    $copyrightSource = $ftGet('copyright') !== '' ? $ftGet('copyright') : $wlCopyright;
    if (trim($copyrightSource) !== '') {
        $line = trim($copyrightSource);
        $line = preg_replace('/^(?:©|&copy;)\s*/iu', '', $line);
        if (! preg_match('/(?:19|20)\d{2}/', $line)) { $line = date('Y').' '.$line; }
        $copyrightLine = '© '.$line;
    } else {
        $copyrightLine = '© '.date('Y').' '.$bName.'. '.__('sections.footer.copyright');
    }

    // Real product links for the Hosting column.
    $czHostingLinks = [];
    $czCatalogActive = false;
    if (class_exists(\Modules\Addons\CloudzyStudio\Support\Catalog::class)) {
        $czCatalogActive = true;
        try {
            $catalog = array_merge(
                \Modules\Addons\CloudzyStudio\Support\Catalog::hostingProducts(),
                \Modules\Addons\CloudzyStudio\Support\Catalog::serverProducts()
            );
            foreach (array_slice($catalog, 0, 8) as $p) {
                $czHostingLinks[] = ['name' => $p['name'], 'url' => $p['url']];
            }
        } catch (\Throwable) {
            $czHostingLinks = [];
        }
    }

    // Selected payment badges -> local SVG assets. Settings::footer() always
    // provides `payments` (all five for legacy rows); an explicit empty array
    // means the admin chose "none". $activeThemeAssets is shared by the theme
    // composer for public views, with a safe default for standalone renders.
    $czPayBadges = [];
    if ($czCatalogActive) {
        try {
            $czPayOptions = \Modules\Addons\CloudzyStudio\Support\Catalog::paymentOptions();
            $czPayById = array_column($czPayOptions, null, 'id');
            $czSelectedPay = is_array($ft['payments'] ?? null)
                ? $ft['payments']
                : array_keys($czPayById);
            $czAssetBase = rtrim((string) ($activeThemeAssets ?? '/themes/cloudzy/assets'), '/');
            foreach ($czSelectedPay as $czPid) {
                if (isset($czPayById[$czPid])) {
                    $czPayBadges[] = [
                        'src' => $czAssetBase.'/'.$czPayById[$czPid]['asset'],
                        'label' => $czPayById[$czPid]['label'],
                    ];
                }
            }
        } catch (\Throwable) {
            $czPayBadges = [];
        }
    }
    $czShowPayments = $show('show_payments') && (! $czCatalogActive || count($czPayBadges) > 0);
@endphp
<footer class="footer">
    <div class="container">
        <div class="footer__grid">
            <div>
                <div class="footer__brand">
                    @if(!empty($customLogo))
                        <img src="{{ $customLogo }}" alt="{{ $bName }}" style="height: 28px;">
                    @else
                        {{ $bName }}<span class="footer__brand-dot"></span>
                    @endif
                </div>
                <p class="footer__desc">{{ $bDesc }}</p>
                <div class="footer__contact-item"><i class="ri-mail-line"></i> {{ $bEmail }}</div>
                <div class="footer__contact-item"><i class="ri-customer-service-line"></i> {{ $bSupportEmail }}</div>
                <div class="footer__contact-item"><i class="ri-global-line"></i> {{ $websiteLabel }}</div>
                @include('partials.social-links')
            </div>

            @if($show('show_domains'))
            <div>
                <div class="footer__col-title">{{ __('sections.footer.col_domains') }}</div>
                <div class="footer__links">
                    <a href="{{ url('/client/domain-search') }}" class="footer__link">{{ __('sections.footer.domain_search') }}</a>
                    <a href="{{ url('/client/domain-search') }}" class="footer__link">{{ __('sections.footer.domain_transfer') }}</a>
                    <a href="{{ url('/client/domain-search') }}" class="footer__link">{{ __('sections.footer.whois_lookup') }}</a>
                </div>
            </div>
            @endif

            @if($show('show_hosting'))
            <div>
                <div class="footer__col-title">{{ __('sections.footer.col_hosting') }}</div>
                <div class="footer__links">
                    @if($czCatalogActive)
                        @forelse($czHostingLinks as $link)
                            <a href="{{ $link['url'] }}" class="footer__link">{{ $link['name'] }}</a>
                        @empty
                            <a href="{{ url('/client/store') }}" class="footer__link">View all products</a>
                        @endforelse
                    @else
                        {{-- Addon absent: the exact core fallback links. --}}
                        <a href="{{ url('/client/store') }}" class="footer__link">{{ __('sections.footer.shared_hosting') }}</a>
                        <a href="{{ url('/client/store') }}" class="footer__link">{{ __('sections.footer.wordpress_hosting') }}</a>
                        <a href="{{ url('/client/store') }}" class="footer__link">{{ __('sections.footer.business_hosting') }}</a>
                        <a href="{{ url('/client/store') }}" class="footer__link">{{ __('sections.footer.reseller_hosting') }}</a>
                        <a href="{{ url('/client/store') }}" class="footer__link">{{ __('sections.footer.vps_server') }}</a>
                    @endif
                    @if(\Illuminate\Support\Facades\Route::has('pages.mail-setup'))
                        <a href="{{ route('pages.mail-setup') }}" class="footer__link">{{ __('sections.footer.mail_setup') }}</a>
                    @endif
                </div>
            </div>
            @endif

            @if($show('show_support'))
            <div>
                <div class="footer__col-title">{{ __('sections.footer.col_support') }}</div>
                <div class="footer__links">
                    @if(kb_enabled())
                    <a href="{{ url('/client/knowledgebase') }}" class="footer__link">{{ __('sections.footer.knowledge_base') }}</a>
                    @endif
                    <a href="{{ url('/client/announcements') }}" class="footer__link">{{ __('sections.footer.announcements') }}</a>
                    <a href="{{ url('/client/contact') }}" class="footer__link">{{ __('sections.footer.contact_us') }}</a>
                    <a href="{{ $bUrl }}" class="footer__link">{{ $websiteLabel }}</a>
                    <a href="{{ $bUrl }}/blog" class="footer__link">{{ __('sections.footer.blog') }}</a>
                    @if($show('show_github') && ! branding_removed())
                    <a href="https://github.com/Panelica/pnlcs" class="footer__link" target="_blank" rel="noopener"><i class="ri-github-fill"></i> GitHub</a>
                    @endif
                </div>
            </div>
            @endif
        </div>
        <div class="footer__bottom">
            <span>{{ $copyrightLine }}</span>
            @if($czShowPayments)
            <div class="footer__payments">
                @if($czCatalogActive && count($czPayBadges) > 0)
                    @foreach($czPayBadges as $badge)
                        <img class="footer__payment-img" src="{{ $badge['src'] }}" alt="{{ $badge['label'] }}" loading="lazy" width="52" height="33">
                    @endforeach
                @else
                    {{-- Addon absent: the original core text placeholders. --}}
                    <div class="footer__payment-icon">VISA</div>
                    <div class="footer__payment-icon">MC</div>
                    <div class="footer__payment-icon">AMEX</div>
                    <div class="footer__payment-icon">PP</div>
                    <div class="footer__payment-icon">BTC</div>
                @endif
            </div>
            @endif
        </div>
    </div>
</footer>
