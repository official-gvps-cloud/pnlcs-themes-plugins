{{-- Website builder canvas. Rendered by Cloudzy Studio's website/preview/{token}
     route with the builder's working draft, in edit mode. Standalone document
     (no client layout): the real page.document partial renders inside, with
     edit-mode hooks, the canvas script and the canvas stylesheet. --}}
@php
    $czEdit = true;
    $czAssets = null;
    try {
        $czAssets = app(\App\Services\ThemeManager::class)->getAssetUrl();
    } catch (\Throwable) {
        $czAssets = null;
    }
    $czAssetVersion = '1.1.5';
    $products = $czProducts ?? collect();
    $domainPricing = $czDomainPricing ?? collect();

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
    <title>Website preview</title>
    <style id="cloudzy-vars">{!! $czVarsCss !!}</style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css">
    @if($czAssets)
    <link rel="stylesheet" href="{{ $czAssets }}/css/website.css?v={{ $czAssetVersion }}">
    <link rel="stylesheet" href="{{ route('cloudzy.asset', ['asset' => 'page-canvas.css']) }}?v={{ \Modules\Addons\CloudzyStudio\CloudzyStudioModule::VERSION }}">
    @endif
    <style>
        /* The canvas is the page itself: the edit chrome never adds scrollbars. */
        html, body { margin: 0; overflow-x: clip; background: #fff; }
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
    </style>
</head>
<body class="czw-canvas">
    <div class="czw-canvas-topbar">
        <strong>Website canvas</strong>
        <span>Draft — Save in the editor to publish</span>
        <span class="czw-canvas-device" data-cz-device-toggle>
            <button type="button" data-cz-device="desktop" class="is-active">Desktop</button>
            <button type="button" data-cz-device="tablet">Tablet</button>
            <button type="button" data-cz-device="mobile">Mobile</button>
        </span>
    </div>

    <main class="czw-canvas-page" data-cz-canvas-page>
        @if(! empty($czPage['sections']))
            @include('page.document', ['czPage' => $czPage, 'czEdit' => true])
        @else
            <div class="czw-edit-empty-page" style="padding:48px;text-align:center;color:#64748b;font:600 13px/1.5 Inter,system-ui,sans-serif;">
                This page has no sections yet. Use “Add section” in the editor, or drop a widget here.
            </div>
        @endif
    </main>

    @if($czAssets)
    <script src="{{ route('cloudzy.asset', ['asset' => 'page-canvas.js']) }}?v={{ \Modules\Addons\CloudzyStudio\CloudzyStudioModule::VERSION }}" defer></script>
    @endif
    <script>
    // Device width toggle: the editor's device switch narrows the page frame.
    document.addEventListener('click', function (event) {
        var btn = event.target.closest('[data-cz-device]');
        if (!btn) { return; }
        var group = btn.closest('[data-cz-device-toggle]');
        if (!group) { return; }
        group.querySelectorAll('[data-cz-device]').forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        var width = btn.getAttribute('data-cz-device') === 'mobile' ? '390px'
            : btn.getAttribute('data-cz-device') === 'tablet' ? '768px' : '100%';
        var page = document.querySelector('[data-cz-canvas-page]');
        if (page) {
            page.style.maxWidth = width;
            page.style.margin = '0 auto';
        }
    });
    </script>
</body>
</html>
