{{-- Only Cloudzy layouts delegate their document title. Core callers print their own. --}}
@if(isset($czDocumentTitle))
@php
    $studioTitle = $__env->hasSection('seo_own') ? '' : trim((string) ($czSeo['title'] ?? ''));
    // A route/page that defines its own title section owns <title> and OG;
    // the Studio family override only fills the computed default.
    $routeTitle = $__env->hasSection('title') ? $czDocumentTitle : '';
    $seoTitle = $routeTitle !== '' ? $routeTitle : ($studioTitle !== '' ? $studioTitle : $czDocumentTitle);
@endphp
<title>{{ $seoTitle }}</title>
@endif
@unless($__env->hasSection('seo_own'))
@php
    if (! isset($czDocumentTitle)) {
        $title ??= trim($__env->yieldContent('title', e(__('client.my_account')))).' - '.company_name();
        $seoTitle = trim(html_entity_decode((string) $title, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
    $pageDescription = trim($__env->yieldContent('meta_description')) ?: null;
    $description ??= $pageDescription;
    $type ??= trim($__env->yieldContent('og_type')) ?: 'website';
    // A page that owns its meta_description keeps it; the Studio family
    // override only outranks the view default and feeds every social tag.
    $studioDescription = trim((string) ($czSeo['description'] ?? ''));
    $seoDescription = \App\Support\Seo::description(
        $pageDescription ?? ($studioDescription !== '' ? $studioDescription : $description)
    );
    $studioImage = trim((string) ($czSeo['image'] ?? ''));
    $seoImage = $studioImage !== '' ? url($studioImage) : \App\Support\Seo::image();
    $seoTwitter = \App\Support\Seo::twitter();
@endphp
@if($seoDescription !== '')
<meta name="description" content="{{ $seoDescription }}">
@endif
<meta property="og:type" content="{{ $type ?? 'website' }}">
<meta property="og:site_name" content="{{ company_name() }}">
<meta property="og:title" content="{{ $seoTitle }}">
@if($seoDescription !== '')
<meta property="og:description" content="{{ $seoDescription }}">
@endif
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:locale" content="{{ \App\Support\Seo::ogLocale() }}">
@if($seoImage !== '')
<meta property="og:image" content="{{ $seoImage }}">
@endif
<meta name="twitter:card" content="{{ $seoImage !== '' ? 'summary_large_image' : 'summary' }}">
<meta name="twitter:title" content="{{ $seoTitle }}">
@if($seoDescription !== '')
<meta name="twitter:description" content="{{ $seoDescription }}">
@endif
@if($seoImage !== '')
<meta name="twitter:image" content="{{ $seoImage }}">
@endif
@if($seoTwitter !== '')
<meta name="twitter:site" content="{{ $seoTwitter }}">
@endif
@if(request()->routeIs('home') && \App\Support\SocialProfiles::all())
<script type="application/ld+json">{!! json_encode(\App\Support\Seo::organization(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif
@endunless
