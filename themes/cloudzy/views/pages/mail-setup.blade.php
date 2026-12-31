{{-- Mail client setup guide — Cloudzy override.

     Cloudzy Studio lets the admin replace this page with a freeform page
     document. This view is the public switch: when a Studio override is
     published it renders that document inside the same legal layout the
     shipped page uses; otherwise it delegates to the untouched core view
     file, so the default text exists exactly once and keeps following the
     core translations and the derived mail host names.

     The delegation renders view()->file() on the core path and returns
     before any @section runs — @extends compiles to the end of the file,
     and returning early keeps the two layouts from both rendering. --}}
@php
    $czSitePage = null;
    if (class_exists(\Modules\Addons\CloudzyStudio\Support\SitePages::class)) {
        try {
            $czSitePage = \Modules\Addons\CloudzyStudio\Support\SitePages::published('mail-setup');
        } catch (\Throwable) {
            $czSitePage = null;
        }
    }
    if ($czSitePage === null) {
        $czCoreView = base_path('resources/views/pages/mail-setup.blade.php');
        if (is_file($czCoreView)) {
            echo view()->file($czCoreView, ['mail' => $mail]);
        } else {
            echo '<div class="legal-wrap"><p>This page is temporarily unavailable.</p></div>';
        }

        return;
    }
    $czTitle = $czSitePage['title'] !== '' ? $czSitePage['title'] : __('client.pages.mail_setup.title');
    $czDescription = $czSitePage['description'] !== '' ? $czSitePage['description'] : __('client.pages.mail_setup.description');
@endphp
@extends('legal.layout')

@section('legal-title', $czTitle)
@section('legal-description', $czDescription)

@section('legal-content')
    <div class="czsp-public-page">
        @include('page.document', ['czPage' => $czSitePage['document'], 'czEdit' => false])
    </div>
@endsection
