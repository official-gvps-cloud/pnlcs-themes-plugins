{{--
    Cloudzy override of PNLCS's partials.seo-meta.

    Identical to the 1.37 core partial except that a per-page social image
    saved in Cloudzy Studio ($czSeo['image'], delivered by the layout's
    view model) replaces the shop-wide one. The title and description
    arrive as sections set by the Cloudzy layout. Re-check this copy when
    PNLCS updates the core partial.
--}}
@unless($__env->hasSection('seo_own'))
@php
    $title ??= trim($__env->yieldContent('title', e(__('client.my_account')))).' - '.company_name();
    $description ??= trim($__env->yieldContent('meta_description')) ?: null;
    $type ??= trim($__env->yieldContent('og_type')) ?: 'website';
    $seoDescription = \App\Support\Seo::description($description ?? null);
    $seoImage = trim((string) ($czSeo['image'] ?? '')) ?: \App\Support\Seo::image();
    $seoTwitter = \App\Support\Seo::twitter();
    $seoTitle = trim(html_entity_decode((string) ($title ?? company_name()), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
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
@if($seoTwitter !== '')
<meta name="twitter:site" content="{{ $seoTwitter }}">
@endif
@if(request()->routeIs('home') && \App\Support\SocialProfiles::all())
<script type="application/ld+json">{!! json_encode(\App\Support\Seo::organization(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endif
@endunless
