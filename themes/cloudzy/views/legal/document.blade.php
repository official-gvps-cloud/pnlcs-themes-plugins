{{-- Legal documents — Cloudzy override.

     Same contract as pages/about: a published Cloudzy Studio override
     replaces the document body (`legal/<slug>` keys in the Studio registry);
     without one the untouched core legal document view renders with exactly
     the dataset the core controller passed to this view. One stored document
     replaces the legal text for BOTH locales — the override is a single
     document, never per-language. The core hub (legal.index) stays core-owned;
     only per-document pages are managed here. --}}
@php
    $czSitePage = null;
    if (isset($document) && is_string($document) && $document !== ''
        && class_exists(\Modules\Addons\CloudzyStudio\Support\SitePages::class)) {
        try {
            $czSitePage = \Modules\Addons\CloudzyStudio\Support\SitePages::published('legal/'.$document);
        } catch (\Throwable) {
            $czSitePage = null;
        }
    }
    if ($czSitePage === null) {
        // Fall through to the untouched core view. The controller hands this
        // stub the same dataset LegalController::show builds, so it is
        // forwarded verbatim (missing keys degrade to core-shaped defaults).
        $czCoreView = base_path('resources/views/legal/document.blade.php');
        if (is_file($czCoreView)) {
            echo view()->file($czCoreView, [
                'legalLocale' => $legalLocale ?? 'en',
                'documents' => $documents ?? [],
                'revised' => $revised ?? '',
                'company' => $company ?? [],
                'vatRate' => $vatRate ?? 0.0,
                'money' => $money ?? ['shown' => 'US dollars (USD)', 'billed' => null, 'tcmb' => false, 'nbp' => false, 'choice' => false],
                'document' => $document ?? '',
                'body' => $body ?? '',
                'meta' => $meta ?? [],
            ]);
        } else {
            echo '<div class="legal-wrap"><p>This document is temporarily unavailable.</p></div>';
        }

        return;
    }
    $czMetaLocale = isset($meta, $legalLocale, $meta[$legalLocale]) ? $legalLocale : (isset($meta['en']) ? 'en' : 'tr');
    $czMetaTitle = is_array($meta[$czMetaLocale] ?? null) ? (string) ($meta[$czMetaLocale][0] ?? '') : '';
    $czMetaDescription = is_array($meta[$czMetaLocale] ?? null) ? (string) ($meta[$czMetaLocale][1] ?? '') : '';
    $czTitle = $czSitePage['title'] !== '' ? $czSitePage['title'] : $czMetaTitle;
    $czDescription = $czSitePage['description'] !== '' ? $czSitePage['description'] : $czMetaDescription;
@endphp
@extends('legal.layout')

@section('legal-title', $czTitle)
@section('legal-description', $czDescription)

@section('legal-content')
    <div class="czsp-public-page">
        @include('page.document', ['czPage' => $czSitePage['document'], 'czEdit' => false])
    </div>
@endsection
