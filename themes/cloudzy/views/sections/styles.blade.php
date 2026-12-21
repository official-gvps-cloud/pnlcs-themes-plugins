{{-- Cloudzy override of the public homepage stylesheet. Core's welcome
     page prints its own inline stylesheet here; the theme replaces it with
     website.css — every colour from the theme tokens, so the Style Builder
     drives the public site. The navigation controller lives with the
     navigation partial (views/partials/navigation-support.blade.php), so it
     is present on every page that renders sections.navigation; this head
     include only ships the full homepage design. The FAQ is native
     <details>, so it needs no script. --}}
@php
    $czManifest = json_decode((string) @file_get_contents(base_path('themes/cloudzy/theme.json')), true);
    $czAssetVersion = is_array($czManifest) && is_string($czManifest['asset_version'] ?? null)
        ? $czManifest['asset_version']
        : '1.3.4';
@endphp
<link rel="stylesheet" href="{{ ($activeThemeAssets ?? '').'/css/website.css' }}?v={{ $czAssetVersion }}">
<script src="{{ ($activeThemeAssets ?? '').'/js/website-motion.js' }}?v={{ $czAssetVersion }}" defer></script>
