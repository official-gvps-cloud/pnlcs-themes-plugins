@php
    // Freeform homepage from Cloudzy Studio when a document is saved and the
    // addon is present. Otherwise keep PNLCS's HomepageSection loop so an
    // existing site never goes blank.
    $czPage = null;
    if (class_exists(\Modules\Addons\CloudzyStudio\Support\Settings::class)
        && class_exists(\Modules\Addons\CloudzyStudio\Support\Page::class)) {
        try {
            $candidate = \Modules\Addons\CloudzyStudio\Support\Settings::page();
            if (\Modules\Addons\CloudzyStudio\Support\Page::isActive($candidate)) {
                $czPage = $candidate;
            }
        } catch (\Throwable) {
            $czPage = null;
        }
    }

    $czView = class_exists(\Modules\Addons\CloudzyStudio\Support\Theme::class)
        ? \Modules\Addons\CloudzyStudio\Support\Theme::viewModel('home')
        : null;
    $czBrand = $czView['branding'] ?? null;
    $czDecoration = $czView['decoration'] ?? 'default';
    $brandName = ($czBrand['name'] ?? '') !== '' ? $czBrand['name'] : ($brandName ?? company_name());
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}" data-cz-decoration="{{ $czDecoration }}" @if($czPage !== null) data-cz-page="1" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $brandName }} — {{ __('client.welcome.meta_title_suffix') }}</title>
    @include('partials.seo-meta', ['title' => $brandName.' — '.__('client.welcome.meta_title_suffix'), 'description' => __('client.welcome.meta_description', ['brand' => $brandName])])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet">
    @if(!empty($customFavicon))
    <link rel="icon" href="{{ $customFavicon }}" type="image/png">
    @endif
    @if(!empty($themeCssVars))
    <style id="theme-vars">{!! $themeCssVars !!}</style>
    @endif
    @include('sections.styles')
    @if(!empty($activeThemeAssets))
    <link rel="stylesheet" href="{{ $activeThemeAssets }}/css/theme.css?v=1.2.7">
    @endif
    {!! hook_output('ClientAreaHeadOutput', ['user' => auth()->user()]) !!}
    @include('partials.locale-alternates')
</head>
<body x-data="{ mobileMenu: false }">

    @include('sections.topbar')
    @include('sections.navigation', ['apps' => $apps ?? []])

    @if($czPage !== null)
        @include('page.document', ['czPage' => $czPage])
    @else
        @foreach($sections as $section)
            @if($section->is_enabled && $section->slug !== 'footer' && view()->exists("sections.{$section->slug}"))
                @include("sections.{$section->slug}", [
                    'section' => $section,
                    'content' => $sectionContent[$section->slug] ?? collect(),
                    'products' => $products ?? collect(),
                    'domainPricing' => $domainPricing ?? collect(),
                    'apps' => $apps ?? [],
                ])
            @endif
        @endforeach
    @endif

    @include('sections.footer', [
        'content' => $sectionContent['footer'] ?? collect(),
    ])

    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @if($czPage === null)
    {{-- Three.js Globe Animation (mirrors core welcome; omitted by the theme override) --}}
    <script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
    @if(!empty($activeThemeAssets))
    <script src="{{ $activeThemeAssets }}/js/hero-globe.js?v=1.2.7"></script>
    @endif
    @endif

    <script>
    function toggleDarkMode() {
        var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
        var newMode = isDark ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', newMode);
        document.cookie = 'pnlcs_theme=' + newMode + ';path=/;max-age=31536000;SameSite=Lax';
        var li = document.getElementById('lightIcon');
        var di = document.getElementById('darkIcon');
        if (li && di) {
            li.style.display = isDark ? '' : 'none';
            di.style.display = isDark ? 'none' : '';
        }
    }
    (function() {
        var m = document.cookie.match(/pnlcs_theme=(\w+)/);
        if (m && m[1] === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            var li = document.getElementById('lightIcon');
            var di = document.getElementById('darkIcon');
            if (li) li.style.display = '';
            if (di) di.style.display = 'none';
        }
    })();
    </script>
    {!! hook_output('ClientAreaFooterOutput', ['user' => auth()->user()]) !!}
</body>
</html>
