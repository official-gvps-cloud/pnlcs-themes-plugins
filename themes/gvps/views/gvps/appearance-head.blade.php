{{-- GVPS appearance: apply the saved style/scheme before first paint, then load the layer.
     Included in every surface the theme styles: client shell, auth pages, marketing sections.
     Load order per the design contract (1.2): tokens -> styles -> components -> pages. --}}
<script>
(function () {
    try {
        var root = document.documentElement;
        var safe = /^[a-z0-9-]{1,32}$/;
        var m = document.cookie.match(/(?:^|;\s*)gvps_style=([^;]+)/);
        var s = document.cookie.match(/(?:^|;\s*)gvps_scheme=([^;]+)/);
        var style = m ? decodeURIComponent(m[1]) : 'primer';
        var scheme = s ? decodeURIComponent(s[1]) : 'github';
        try {
            var saved = JSON.parse(localStorage.getItem('gvps-appearance') || 'null');
            if (saved && saved.style) { style = saved.style; }
            if (saved && saved.scheme) { scheme = saved.scheme; }
        } catch (e) { /* storage blocked: cookies already read */ }
        root.setAttribute('data-style', safe.test(style) ? style : 'primer');
        root.setAttribute('data-scheme', safe.test(scheme) ? scheme : 'github');
    } catch (e) { /* never block the page on a preference */ }
})();
</script>
@php($gvpsAssets = $activeThemeAssets ?? '/themes/gvps/assets')
<link rel="stylesheet" href="{{ $gvpsAssets }}/css/tokens.css">
<link rel="stylesheet" href="{{ $gvpsAssets }}/css/styles-primer.css">
<link rel="stylesheet" href="{{ $gvpsAssets }}/css/styles-aurora.css">
<link rel="stylesheet" href="{{ $gvpsAssets }}/css/components.css">
<link rel="stylesheet" href="{{ $gvpsAssets }}/css/pages.css">
<script defer src="{{ $gvpsAssets }}/js/appearance.js"></script>
