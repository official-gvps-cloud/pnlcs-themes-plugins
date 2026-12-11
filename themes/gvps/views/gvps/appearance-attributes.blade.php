{{-- data-style / data-scheme rendered server-side from the GVPS cookies (contract 1.1 / 4.2),
     so the first paint already has the right look. Place inside the opening <html> tag. --}}
@php
    $gvpsSchemes = ['primer' => ['github', 'ocean', 'forest', 'amethyst'], 'aurora' => ['midnight', 'nebula', 'polar', 'ember']];
    $gvpsCookieStyle = (string) request()->cookie('gvps_style', '');
    $gvpsStyle = array_key_exists($gvpsCookieStyle, $gvpsSchemes) ? $gvpsCookieStyle : 'primer';
    $gvpsCookieScheme = (string) request()->cookie('gvps_scheme', '');
    $gvpsScheme = in_array($gvpsCookieScheme, $gvpsSchemes[$gvpsStyle], true) ? $gvpsCookieScheme : $gvpsSchemes[$gvpsStyle][0];
@endphp
data-style="{{ $gvpsStyle }}" data-scheme="{{ $gvpsScheme }}"
