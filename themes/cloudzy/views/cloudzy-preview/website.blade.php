{{-- Website builder canvas. Rendered by Cloudzy Studio's website/preview/{token}
     route with the builder's working draft, in edit mode. Standalone document
     (no client layout): the real page.document partial renders inside, with
     edit-mode hooks, the canvas script and the canvas stylesheet. --}}
@php
    $czEdit = (bool) ($czEdit ?? true);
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
    $products = $czProducts ?? collect();
    $domainPricing = $czDomainPricing ?? collect();
    $apps = $czApps ?? [];
    $currency = $czCurrency ?? null;

    $czStyle = [];
    try {
        $czStyle = \Modules\Addons\CloudzyStudio\Support\Settings::style();
    } catch (\Throwable) {
        $czStyle = [];
    }
    $czLightVars = \Modules\Addons\CloudzyStudio\Support\Style::css($czStyle['tokens']['light'] ?? []);
    $czDarkVars = \Modules\Addons\CloudzyStudio\Support\Style::css($czStyle['tokens']['dark'] ?? []);
    $czVarsCss = ':root{' . $czLightVars . '}'
        . 'html[data-theme="dark"]{' . $czDarkVars . '}';
@endphp
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $czEdit ? 'Website preview' : 'Saved revision preview' }}</title>
    <style id="cloudzy-vars">{!! $czVarsCss !!}</style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" integrity="sha384-3IfPN7bUY9t2yZyfTCGYPxkgBPMK8qRk4VZqiW2ViOlKVGxkPJf22+zllRYbDrVj" crossorigin="anonymous">
    @if($czAssets)
    <link rel="stylesheet" href="{{ $czAssets }}/css/website.css?v={{ $czAssetVersion }}">
    @if($czEdit)
    <link rel="stylesheet" href="{{ route('cloudzy.asset', ['asset' => 'page-canvas.css']) }}?v={{ \Modules\Addons\CloudzyStudio\CloudzyStudioModule::VERSION }}">
    @endif
    @endif
    <style>
        /* The canvas is the page itself: the edit chrome never adds scrollbars.
           The page paints from the active Cloudzy tokens, not a fixed white
           sheet, so the light/dark preview schemes take effect immediately. */
        html, body { margin: 0; overflow-x: clip; background: var(--czw-surface); color: var(--czw-ink); }
        html { color-scheme: light; }
        html[data-theme="dark"] { color-scheme: dark; }
        body { font-family: Inter, system-ui, sans-serif; }
        .czw-canvas-topbar {
            display: flex; align-items: center; gap: 10px;
            padding: 8px 14px; background: #0f172a; color: #cbd5e1;
            font: 600 11.5px/1.4 Inter, system-ui, sans-serif;
            position: sticky; top: 0; z-index: 40;
        }
        .czw-canvas-topbar strong { color: #fff; }
        .czw-canvas-topbar .czw-canvas-device { margin-left: auto; display: flex; gap: 4px; }
        .czw-canvas-topbar button {
            all: unset; cursor: pointer; padding: 4px 9px; border-radius: 6px;
            background: rgba(255,255,255,.1); color: #e2e8f0;
        }
        .czw-canvas-topbar button.is-active { background: #2563eb; color: #fff; }
        .czw-edit-empty-page { background: transparent; color: var(--czw-muted); }
    </style>
</head>
<body class="czw-canvas">
    <div class="czw-canvas-topbar">
        <strong>{{ $czEdit ? 'Website canvas' : 'Revision preview' }}</strong>
        <span>{{ $czEdit ? 'Draft — Save in the editor to publish' : 'Read-only saved revision' }}</span>
    </div>

    <main class="czw-canvas-page" data-cz-canvas-page>
        @if(! empty($czPage['sections']))
            @include('page.document', ['czPage' => $czPage, 'czEdit' => $czEdit])
        @else
            <div class="czw-edit-empty-page" style="padding:48px;text-align:center;font:600 13px/1.5 Inter,system-ui,sans-serif;">
                {{ $czEdit ? 'This page has no sections yet. Use “Add section” in the editor, or drop a widget here.' : 'This saved revision has no sections.' }}
            </div>
        @endif
    </main>

    @if($czAssets)
    <script src="{{ $czAssets }}/js/website-motion.js?v={{ $czAssetVersion }}" defer></script>
    @if($czEdit)
    <script src="{{ route('cloudzy.asset', ['asset' => 'page-canvas-style.js']) }}?v={{ \Modules\Addons\CloudzyStudio\CloudzyStudioModule::VERSION }}" defer></script>
    <script src="{{ route('cloudzy.asset', ['asset' => 'page-canvas.js']) }}?v={{ \Modules\Addons\CloudzyStudio\CloudzyStudioModule::VERSION }}" defer></script>
    @else
    {{-- Read-only revision previews share this template but do not load the
         editable canvas script. This tiny bridge accepts the builder's
         already-validated scheme message while preserving origin/source checks. --}}
    <script>
    (function () {
        function applyScheme(scheme) {
            if (scheme !== 'light' && scheme !== 'dark') { return; }
            document.documentElement.setAttribute('data-theme', scheme);
        }
        window.addEventListener('message', function (event) {
            if (event.origin !== window.location.origin || event.source !== window.parent) { return; }
            var data = event.data || {};
            if (data.__czParent !== true || data.type !== 'scheme') { return; }
            applyScheme(data.scheme);
        });
        try {
            window.parent.postMessage({ __czPreview: true, type: 'ready' }, window.location.origin);
        } catch (e) { /* parent unavailable */ }
    })();
    </script>
    @endif
    @endif
</body>
</html>
