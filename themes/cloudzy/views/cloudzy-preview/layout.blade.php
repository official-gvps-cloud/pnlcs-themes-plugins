{{-- Style Builder preview shell. Rendered by the Studio's preview route
     with the SAVED style; the builder pushes live edits in as CSS custom
     properties through postMessage, so nothing here re-renders on a drag. --}}
@php
    // The partials read the same layout array the real client layout hands
    // over; a render without one still gets the shipped defaults.
    $czLayout = array_merge([
        'navigation' => 'sidebar',
        'side' => 'left',
        'mode' => 'full',
        'rail' => true,
        'density' => 'comfortable',
        'condensed' => false,
        'sticky' => true,
        'footer' => 'standard',
        'boxed' => false,
    ], is_array($czLayoutData ?? null) ? $czLayoutData : []);

    $czCompany = ($czBrand['name'] ?? '') !== '' ? $czBrand['name'] : company_name();
    $czBranding = [
        'name' => $czCompany,
        'mark' => ($czBrand['mark'] ?? '') !== '' ? $czBrand['mark'] : mb_substr($czCompany, 0, 1),
        'tagline' => $czBrand['tagline'] ?? '',
        'logo' => $czBrand['logo'] ?? '',
        'logo_url' => $czBrand['logo_url'] ?? '',
    ];

    // Build the token rules in PHP strings. A literal CSS brace placed
    // directly before {!! is consumed as the opening of the Blade echo tag,
    // which previously printed ":root--token: value" with no rule braces
    // and caused the browser to drop both token blocks. Concatenating the
    // braces inside PHP keeps them in the echoed output.
    $czLightVars = \Modules\Addons\CloudzyStudio\Support\Style::css($czTokens['light'] ?? []);
    $czDarkVars = \Modules\Addons\CloudzyStudio\Support\Style::css($czTokens['dark'] ?? []);
    // The always-dark nav island is derived from the dark palette and printed
    // on :root so the iframe sidebar/topbar match the real client shell.
    $czNavIsland = \Modules\Addons\CloudzyStudio\Support\Head::navIslandCss($czTokens['dark'] ?? []);
    $czVarsCss = ':root{' . $czLightVars . $czNavIsland . '}'
        . 'html[data-theme="dark"]{' . $czDarkVars . '}';

    $czAssets = null;
    try {
        $czAssets = app(\App\Services\ThemeManager::class)->getAssetUrl();
    } catch (\Throwable) {
        $czAssets = null;
    }
    // Cache busting comes from the theme manifest, so a preview still renders
    // when the installed Cloudzy Studio predates its asset-version helper.
    $czManifest = json_decode((string) @file_get_contents(base_path('themes/cloudzy/theme.json')), true);
    $czAssetVersion = is_array($czManifest) && is_string($czManifest['asset_version'] ?? null)
        ? $czManifest['asset_version']
        : '1.3.4';

    // The full ClientAreaHeadOutput also injects Studio's saved style and
    // decoration script. Only bring in the active SSL addon's nav rules.
    $czSslHead = '';
    if (empty($czPreviewAuth) && class_exists(\Modules\Addons\SslNavVisibility\Support\SslNav::class)
        && app(\App\Services\AddonManager::class)->isActive('ssl_nav_visibility')) {
        $czSslHead = \Modules\Addons\SslNavVisibility\Support\SslNav::headHtml();
    }

    // The shared topbar would otherwise derive its crumb from the admin
    // preview route name ("Cloudzy Admin Style Preview"). Give it a clean
    // preview-only label; real pages leave this unset and use their route.
    $czDecoration = \Modules\Addons\CloudzyStudio\Support\Decoration::sanitize($czDecoration ?? 'default');
    $czPreviewCrumb = 'Style Preview';
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="light"
    data-cz-nav="{{ $czLayout['navigation'] }}"
    data-cz-side="{{ $czLayout['side'] }}"
    data-cz-mode="{{ $czLayout['mode'] }}"
    data-cz-rail="{{ $czLayout['rail'] ? 'on' : 'off' }}"
    data-cz-rail-state="{{ in_array($czLayout['mode'] ?? 'full', ['dual', 'collapsed'], true) ? 'collapsed' : 'expanded' }}"
    data-cz-sticky="{{ $czLayout['sticky'] ? '1' : '0' }}"
    data-cz-density="{{ $czLayout['density'] }}"
    data-cz-condensed="{{ $czLayout['condensed'] ? '1' : '0' }}"
    data-cz-footer="{{ $czLayout['footer'] }}"
    data-cz-boxed="{{ $czLayout['boxed'] ? '1' : '0' }}"
    data-cz-audience="{{ $czLayout['audience'] ?? 'client' }}"
    data-cz-styled="1"
    data-cz-decoration="{{ $czDecoration }}"
    data-cz-preview-auth="{{ ($czPreviewAuth ?? false) ? '1' : '0' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview — {{ $czBrand['name'] ?? 'Cloudzy' }}</title>
    @if(! empty($czBrand['logo_url']))
    <link rel="icon" href="{{ $czBrand['logo_url'] }}">
    @endif
    <style id="cloudzy-vars">{!! $czVarsCss !!}</style>
    {!! $czSslHead !!}
    @if($czAssets)
    <link rel="stylesheet" href="{{ $czAssets }}/css/theme.css?v={{ $czAssetVersion }}">
    @if($czPreviewAuth)
    <link rel="stylesheet" href="{{ $czAssets }}/css/auth.css?v={{ $czAssetVersion }}">
    @else
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" integrity="sha384-3IfPN7bUY9t2yZyfTCGYPxkgBPMK8qRk4VZqiW2ViOlKVGxkPJf22+zllRYbDrVj" crossorigin="anonymous">
    @endif
    <script src="{{ $czAssets }}/js/theme.js?v={{ $czAssetVersion }}" defer></script>
    @endif
    <style>
        /* The off-canvas mobile drawer is translated off-screen; clip its
           overflow so the preview iframe never gains a horizontal scrollbar. */
        html, body { overflow-x: clip; }
        /* The contextual second column is part of the dual-mode shell only;
           it stays in the DOM so switching modes live needs no re-render. */
        .cz-shell:not([data-cz-shell-mode="dual"]) .cz-context { display: none; }
    </style>
    <script>
    // Live edits from the builder: override the saved tokens, flip the
    // scheme, and apply layout changes. Scoped to same-origin messages only.
    window.addEventListener('message', function (event) {
        if (event.origin !== window.location.origin || event.source !== window.parent) { return; }
        var data = event.data || {};
        var root = document.documentElement;

        if (data.type === 'cloudzy-style' && data.tokens && data.tokens.light && data.tokens.dark) {
            // Only Studio's known keys can reach either CSS block or the nav island.
            var keys = @json(\Modules\Addons\CloudzyStudio\Support\Style::allTokenKeys());
            var colors = @json(\Modules\Addons\CloudzyStudio\Support\Style::COLOR_KEYS);
            function clean(tokens) {
                var safe = Object.create(null);
                keys.forEach(function (key) {
                    var value = tokens[key];
                    if (typeof value !== 'string' || value.length > 200) { return; }
                    value = value.trim();
                    if (!value || /[;{}<>\\!\x00-\x1f]|\/\*|\*\/|(?:url|expression)\s*\(/i.test(value)) { return; }
                    // CSS parsers can auto-close incomplete input at EOF.
                    var rest = value.replace(/'[^']*'|"[^"]*"/g, '');
                    while (/\([^()]*\)/.test(rest)) { rest = rest.replace(/\([^()]*\)/g, ''); }
                    if (/['"()[\]]/.test(rest)) { return; }
                    var property = colors.includes(key) ? 'color'
                        : key.endsWith('font_family') ? 'font-family'
                        : key.startsWith('font_weight_') ? 'font-weight'
                        : key.startsWith('font_size_') ? 'font-size'
                        : key === 'line_height_base' ? 'line-height'
                        : key.startsWith('shadow_') ? 'box-shadow'
                        : key.startsWith('radius_') ? 'border-radius' : 'width';
                    if (CSS.supports(property, value)) { safe[key] = value; }
                });
                return safe;
            }
            var light = clean(data.tokens.light);
            var dark = clean(data.tokens.dark);
            var style = document.getElementById('cloudzy-preview-vars');
            if (!style) {
                style = document.createElement('style');
                style.id = 'cloudzy-preview-vars';
                document.head.appendChild(style);
            }
            var build = function (tokens) {
                var out = [];
                Object.keys(tokens).forEach(function (key) {
                    // Each declaration carries its own semicolon: joining
                    // without one glues the values together and the whole
                    // style block becomes invalid CSS.
                    out.push('--theme-' + key.replace(/_/g, '-') + ':' + tokens[key] + ';');
                });
                return out.join('');
            };
            // Mirror Head::navIslandCss(): the always-dark nav island is
            // derived from the dark palette and printed on :root.
            var navIsland = function (d) {
                d = d || {};
                var p = d.primary || '#4785e1';
                var map = {
                    '--cz-nav-surface': d.sidebar_bg || '#14181f',
                    '--cz-nav-surface-2': d.card_bg || '#1a2028',
                    '--cz-nav-ink': d.sidebar_text || '#bdc5d1',
                    '--cz-nav-heading': d.heading_color || '#f0f2f4',
                    '--cz-nav-muted': d.muted_color || '#929caa',
                    '--cz-nav-border': d.border_color || '#2b313b',
                    '--cz-nav-primary': p,
                    '--cz-nav-primary-deep': p,
                    '--cz-nav-active': d.primary_light || '#1e2938',
                    '--cz-nav-accent': d.accent || '#f0af42'
                };
                return Object.keys(map).map(function (k) { return k + ':' + map[k] + ';'; }).join('');
            };
            style.textContent = ':root{' + build(light) + navIsland(dark) + '}'
                + 'html[data-theme="dark"]{' + build(dark) + '}';
            if (data.theme === 'dark' || data.theme === 'light') {
                root.setAttribute('data-theme', data.theme);
            }
            document.querySelectorAll('[data-cz-dark]').forEach(function (button) {
                button.setAttribute('aria-pressed', data.theme === 'dark' ? 'true' : 'false');
            });
        }

        if (data.type === 'cloudzy-decoration' && typeof data.decoration === 'string') {
            var choices = ['default', 'none', 'contour', 'aurora', 'mesh', 'orbs', 'grid', 'glow', 'noise', 'waves', 'blobs'];
            if (choices.indexOf(data.decoration) !== -1) {
                root.setAttribute('data-cz-decoration', data.decoration);
            }
        }

        if (data.type === 'cloudzy-scheme' && (data.theme === 'dark' || data.theme === 'light')) {
            root.setAttribute('data-theme', data.theme);
        }

        if (data.type === 'cloudzy-layout' && data.layout) {
            // Sticky has no control by design (always on), so the builder
            // never sends it and the attribute keeps its server-rendered value.
            var map = {
                navigation: ['data-cz-nav', 'str'],
                side: ['data-cz-side', 'str'],
                mode: ['data-cz-mode', 'str'],
                rail: ['data-cz-rail', 'rail'],
                density: ['data-cz-density', 'str'],
                condensed: ['data-cz-condensed', 'bool'],
                footer: ['data-cz-footer', 'str'],
                boxed: ['data-cz-boxed', 'bool']
            };
            Object.keys(map).forEach(function (key) {
                if (data.layout[key] === undefined || data.layout[key] === null) { return; }
                var spec = map[key];
                var val = data.layout[key];
                if (spec[1] === 'bool') {
                    val = val ? '1' : '0';
                } else if (spec[1] === 'rail') {
                    val = val ? 'on' : 'off';
                } else {
                    val = String(val);
                }
                root.setAttribute(spec[0], val);
            });
            // Mode also drives the rail state and whether the contextual
            // column is shown; mirror the server-side rendering contract
            // (app.blade.php starts the rail collapsed for dual AND for the
            // collapsed-by-default mode).
            if (data.layout.mode) {
                var isDual = data.layout.mode === 'dual';
                var startsCollapsed = isDual || data.layout.mode === 'collapsed';
                root.setAttribute('data-cz-rail-state', startsCollapsed ? 'collapsed' : 'expanded');
                var shell = document.querySelector('.cz-shell');
                if (shell) { shell.setAttribute('data-cz-shell-mode', data.layout.mode); }
                // theme.js snapshots the mode at load; keep its rail button in
                // step so it cannot expand the rail inside a dual shell.
                document.querySelectorAll('[data-cz-collapse]').forEach(function (button) {
                    button.style.display = isDual ? 'none' : '';
                });
            }
        }
    });
    </script>
</head>
<body class="cz-client{{ ($czPreviewAuth ?? false) ? ' cz-auth' : '' }}">
    @if($czPreviewAuth ?? false)
        @yield('preview')
    @elseif(($czLayout['navigation'] ?? 'sidebar') === 'topbar')
        @include('client.layouts.partials.navbar')
        <div class="cz-page">
            @include('client.layouts.partials.topbar')
            <div class="cz-content">
                <div class="pn-main">
                    @yield('preview')
                </div>
                <footer class="pn-footer">
                    <span>&copy; {{ date('Y') }} {{ ($czBrand['name'] ?? '') !== '' ? $czBrand['name'] : company_name() }} — preview</span>
                </footer>
            </div>
        </div>
    @else
        <div class="cz-shell" data-cz-shell-mode="{{ $czLayout['mode'] }}">
            @include('client.layouts.partials.sidebar')
            @include('client.layouts.partials.context', ['czBranding' => $czBranding])
            <div class="cz-main">
                @include('client.layouts.partials.topbar')
                <div class="cz-content">
                    <div class="pn-main">
                        @yield('preview')
                    </div>
                    <footer class="pn-footer">
                        <span>&copy; {{ date('Y') }} {{ ($czBrand['name'] ?? '') !== '' ? $czBrand['name'] : company_name() }} — preview</span>
                    </footer>
                </div>
            </div>
        </div>
        <div class="cz-overlay" data-cz-drawer-close></div>
    @endif
</body>
</html>
