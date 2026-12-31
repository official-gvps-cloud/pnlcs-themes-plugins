{{-- SSL certificates page — Cloudzy override.

     Same contract as the other managed pages: a published Cloudzy Studio
     override renders in place; without one the untouched core view renders
     so the feature description stays with the repository text. --}}
@php
    $czSitePage = null;
    if (class_exists(\Modules\Addons\CloudzyStudio\Support\SitePages::class)) {
        try {
            $czSitePage = \Modules\Addons\CloudzyStudio\Support\SitePages::published('ssl');
        } catch (\Throwable) {
            $czSitePage = null;
        }
    }
    if ($czSitePage === null) {
        $czCoreView = base_path('resources/views/pages/ssl.blade.php');
        if (is_file($czCoreView)) {
            echo view()->file($czCoreView);
        } else {
            echo '<div class="legal-wrap"><p>This page is temporarily unavailable.</p></div>';
        }

        return;
    }
    $czTitle = $czSitePage['title'] !== '' ? $czSitePage['title'] : __('client.pages.ssl.title');
    $czDescription = $czSitePage['description'] !== '' ? $czSitePage['description'] : __('client.pages.ssl.description');
@endphp
@extends('legal.layout')

@section('legal-title', $czTitle)
@section('legal-description', $czDescription)

@section('legal-content')
    <div class="czsp-public-page">
        @include('page.document', ['czPage' => $czSitePage['document'], 'czEdit' => false])
    </div>
@endsection
