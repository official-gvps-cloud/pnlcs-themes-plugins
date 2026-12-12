{{--
    Appearance resolver for the standalone auth pages (2.0.1).

    Must be included AFTER {!! hook_output('ClientAreaHeadOutput') !!}: the
    GvpsThemeSettings addon sets data-gvps-appearance-default /
    data-gvps-allow-toggle on <html> from that hook. theme-head is included
    BEFORE the hook (so the addon's <style> can override theme.css variables),
    which is why this lives in its own include placed after the hook rather
    than inside theme-head. Runs in the head, before first paint.
--}}
<script>
(function () {
    var h = document.documentElement;
    var def = h.getAttribute('data-gvps-appearance-default') || 'system';
    var allow = h.getAttribute('data-gvps-allow-toggle') !== '0';
    var saved = null;
    var m = document.cookie.match(/(?:^|;\s*)pnlcs_theme=(light|dark)/);
    if (allow && m) saved = m[1];
    var t = saved || (def === 'light' || def === 'dark' ? def
        : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
    h.setAttribute('data-theme', t);
})();
</script>
