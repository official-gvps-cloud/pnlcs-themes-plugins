{{-- About page — Cloudzy override.

     Same contract as pages/mail-setup: a published Cloudzy Studio override
     renders in place; without one the untouched core view renders, so the
     operator's AboutText prose and company details keep coming from the
     same settings the invoices and contact page read. --}}
@php
    $czSitePage = null;
    if (class_exists(\Modules\Addons\CloudzyStudio\Support\SitePages::class)) {
        try {
            $czSitePage = \Modules\Addons\CloudzyStudio\Support\SitePages::published('about');
        } catch (\Throwable) {
            $czSitePage = null;
        }
    }
    if ($czSitePage === null) {
        $czCoreView = base_path('resources/views/pages/about.blade.php');
        if (is_file($czCoreView)) {
            echo view()->file($czCoreView, [
                'about' => $about,
                'company' => $company,
            ]);
        } else {
            echo '<div class="legal-wrap"><p>This page is temporarily unavailable.</p></div>';
        }

        return;
    }
    $czTitle = $czSitePage['title'] !== '' ? $czSitePage['title'] : __('client.pages.about_title');
    $czDescription = $czSitePage['description'] !== ''
        ? $czSitePage['description']
        : __('client.pages.about_description', ['company' => ($company['name'] ?? '') !== '' ? $company['name'] : company_name()]);
@endphp
@extends('legal.layout')

@section('legal-title', $czTitle)
@section('legal-description', $czDescription)

@section('legal-content')
    <div class="czsp-public-page">
        @include('page.document', ['czPage' => $czSitePage['document'], 'czEdit' => false])
    </div>
@endsection
