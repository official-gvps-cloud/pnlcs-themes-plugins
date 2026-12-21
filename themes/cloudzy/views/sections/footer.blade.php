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

    $safeHttpUrl = static function (string $url): bool {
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

    $bUrlRaw = (string) $ftGet('url', $wlUrl);
    $bUrl = '';
    if (preg_match('/\p{Cc}/u', $bUrlRaw) === 0 && ! str_contains($bUrlRaw, '\\')) {
        $bUrl = trim($bUrlRaw, ' ');
    }
    if ($bUrl === '' || str_starts_with($bUrl, '//')
        || ! (str_starts_with($bUrl, '/') || str_starts_with($bUrl, '#') || $safeHttpUrl($bUrl))) {
        $bUrl = '/';
    }
    // A fragment or query belongs to the website link, never to the blog base.
    $blogUrl = rtrim(substr($bUrl, 0, strcspn($bUrl, '?#')), '/').'/blog';

    // Keep explicit labels; infer a host only from the validated destination.
    $websiteLabel = (string) $ftGet('website', $seedWebsite);
    if (trim($websiteLabel) === '') {
        $host = (string) parse_url($bUrl, PHP_URL_HOST);
        $websiteLabel = preg_replace('/^www\./i', '', $host) ?: $bName;
    }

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
                    <a href="{{ $blogUrl }}" class="footer__link">{{ __('sections.footer.blog') }}</a>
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
