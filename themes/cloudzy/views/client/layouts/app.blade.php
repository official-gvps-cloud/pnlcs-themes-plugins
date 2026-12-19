@php
    // Cloudzy reads the studio through one doorway and falls back to its
    // own shipped defaults when the addon is inactive, errored, or simply
    // not installed. Nothing else in this file (or its partials) reads
    // settings: every partial receives what it needs from here.
    $cz = class_exists(\Modules\Addons\CloudzyStudio\Support\Theme::class)
        ? \Modules\Addons\CloudzyStudio\Support\Theme::viewModel(request()->route()?->getName())
        : null;

    $czLayout = $cz['layout'] ?? [
        'navigation' => 'sidebar',
        'side' => 'left',
        'rail' => true,
        'density' => 'comfortable',
        'condensed' => false,
        'sticky' => true,
        'footer' => 'standard',
        'boxed' => false,
    ];

    $czCompany = company_name();
    $czBranding = $cz['branding'] ?? [
        'name' => '', 'mark' => '', 'tagline' => '', 'logo' => '', 'logo_url' => '',
    ];
    if ($czBranding['name'] === '') {
        $czBranding['name'] = $czCompany;
    }
    if ($czBranding['mark'] === '') {
        $czBranding['mark'] = mb_substr($czBranding['name'], 0, 1);
    }
    if ($czBranding['logo_url'] === '') {
        // Studio's own logo wins; otherwise fall back to the PNLCS site logo
        // (Setup → Appearance → Logo, now edited on Cloudzy Studio → Brand),
        // then to the theme's legacy customLogo variable.
        $czBranding['logo_url'] = $customLogo ?? '';
    }

    $czSeo = $cz['seo'] ?? null;
@endphp
@if($czSeo !== null && ($czSeo['title'] ?? '') !== '' && ! $__env->hasSection('title'))
    @section('title', $czSeo['title'])
@endif
@if($czSeo !== null && ($czSeo['description'] ?? '') !== '' && ! $__env->hasSection('meta_description'))
    @section('meta_description', $czSeo['description'])
@endif
<!DOCTYPE html>
<html lang="{{ $currentLocale ?? 'en' }}" dir="{{ $textDirection ?? 'ltr' }}" data-theme="{{ request()->cookie('pnlcs_theme') === 'dark' ? 'dark' : 'light' }}" data-cz-nav="{{ $czLayout['navigation'] }}" data-cz-side="{{ $czLayout['side'] }}" data-cz-mode="{{ $czLayout['mode'] ?? 'full' }}" data-cz-rail="{{ $czLayout['rail'] ? 'on' : 'off' }}" data-cz-rail-state="expanded" data-cz-sticky="{{ $czLayout['sticky'] ? '1' : '0' }}" data-cz-density="{{ $czLayout['density'] }}" data-cz-condensed="{{ $czLayout['condensed'] ? '1' : '0' }}" data-cz-footer="{{ $czLayout['footer'] }}" data-cz-boxed="{{ $czLayout['boxed'] ? '1' : '0' }}" data-cz-styled="{{ $cz !== null ? '1' : '0' }}" data-cz-decoration="{{ $cz['decoration'] ?? 'default' }}" @if(session('impersonating_admin_id')) data-cloudzy-impersonating="true" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Initial rail state before first paint, in priority order:
         1) the visitor's own toggle cookie (expanded/collapsed), written by theme.js;
         2) the admin's saved default — Sidebar mode "collapsed" starts on the slim rail;
         3) expanded. theme.js loads deferred and would otherwise snap the rail after paint.
         The JS cookie is deliberately not server-read (it is not Laravel-encrypted). --}}
    <script>(function(){try{var c=document.cookie.match(/(?:^|; )cloudzy_sidebar=(collapsed|expanded)(?:;|$)/);var mode=document.documentElement.getAttribute('data-cz-mode');var state;if(mode==='dual'){state='collapsed';}else if(c){state=c[1];}else{state=(mode==='collapsed'?'collapsed':'expanded');}document.documentElement.setAttribute('data-cz-rail-state',state);}catch(e){}})();</script>
    {{-- Every script in this layout that posts with fetch() reads its CSRF
         token from here, the way the admin layout has always done. --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield("title", __("client.my_account")) - {{ $czBranding['name'] }}</title>
    @include('partials.seo-meta')
    @vite(["resources/css/app.css", "resources/js/app.js"])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @if(!empty($customFavicon))
    <link rel="icon" href="{{ $customFavicon }}" type="image/png">
    @endif
    @if(!empty($themeCssVars))
    <style id="theme-vars">{!! $themeCssVars !!}</style>
    @endif
    @if(!empty($activeThemeAssets))
    {{-- PNLCS 1.37 ships the legacy client component layer (stat grid,
         welcome banner, 2-col layout, empty states, actions, ...) as an
         inline <style> in its OWN client layout. This replacement layout
         does not carry that block, so the version-matched base is vendored
         at assets/css/pnlcs-base.css and loaded FIRST. theme.css's
         .cz-client rules have higher specificity and re-skin it with the
         Cloudzy tokens; the base only supplies structure + fallbacks. --}}
    <link rel="stylesheet" href="{{ $activeThemeAssets }}/css/pnlcs-base.css?v=1.3.3">
    <link rel="stylesheet" href="{{ $activeThemeAssets }}/css/theme.css?v=1.3.3">
    <script src="{{ $activeThemeAssets }}/js/theme.js?v=1.3.3" defer></script>
    @endif
    @yield("styles")
    <style>
        @media (max-width: 400px) {
            .cz-client .cz-topbar {gap:4px;padding-inline:8px}
            .cz-client .cz-topbar__actions {gap:4px;flex-wrap:wrap;justify-content:flex-end}
            .cz-client .cz-topbar__action {padding-inline:7px}
        }
    </style>
    @if(($textDirection ?? 'ltr') === 'rtl')
    <link rel="stylesheet" href="{{ asset('css/rtl.css') }}">
    @endif
    {!! hook_output('ClientAreaHeadOutput', ['user' => auth()->user()]) !!}
    @include('partials.dialog-boot')
    @include('partials.locale-alternates')
</head>
<body class="cz-client">
@if(session('impersonating_admin_id'))
<div class="cz-impersonation">
    {{ __("client.impersonation.viewing_as") }} {{ auth()->user()->full_name ?? auth()->user()->email }}.
    <a href="{{ route('admin.clients.stop-impersonation') }}">
        &larr; {{ __("client.impersonation.return_to_admin") }}
    </a>
</div>
@endif

{{-- Two navigation layouts, chosen once in the studio. Both share the same
     page body; the shell only decides where the navigation lives. --}}
@if($czLayout['navigation'] === 'topbar')
    @include('client.layouts.partials.navbar')
    <div class="cz-page">
        @include('client.layouts.partials.topbar')
        <div class="cz-content">
            @include('client.layouts.partials.page-content')
        </div>
    </div>
@else
    <div class="cz-shell" data-cz-shell-mode="{{ $czLayout['mode'] ?? 'full' }}">
        @include('client.layouts.partials.sidebar')
        @if(($czLayout['mode'] ?? '') === 'dual')
            @include('client.layouts.partials.context', ['czBranding' => $czBranding])
        @endif
        <div class="cz-main">
            @include('client.layouts.partials.topbar')
            <div class="cz-content">
                @include('client.layouts.partials.page-content')
            </div>
        </div>
    </div>
    <div class="cz-overlay" data-cz-drawer-close></div>
@endif

@yield("scripts")
{{-- A page may push instead of yielding; without this the block is silently discarded. --}}
@stack('scripts')

    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.1.0/fonts/remixicon.css" rel="stylesheet">
    {!! hook_output('ClientAreaFooterOutput', ['user' => auth()->user()]) !!}
</body>
</html>
