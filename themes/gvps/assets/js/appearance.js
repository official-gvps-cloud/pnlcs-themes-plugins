/* =========================================================================
   GVPS THEME · appearance switcher (contract 3.6)
   Applies data-style / data-scheme, persists the choice and renders the
   "Look" popover into [data-gvps-appearance] mounts.

   Persistence: cookies gvps_style / gvps_scheme (one year, path=/, Lax) plus a
   localStorage mirror. The inline boot script in the head applies the stored
   choice before first paint; this file handles changes and the UI.
   ========================================================================= */
(function () {
    'use strict';

    var STORAGE_KEY = 'gvps-appearance';
    var COOKIE_STYLE = 'gvps_style';
    var COOKIE_SCHEME = 'gvps_scheme';
    var COOKIE_MAX_AGE = 31536000; /* one year */

    var CATALOG = {
        primer: {
            label: 'Primer',
            schemes: {
                github:   { label: 'GitHub',   accent: '#0969da' },
                ocean:    { label: 'Ocean',    accent: '#0b7285' },
                forest:   { label: 'Forest',   accent: '#1a7f37' },
                amethyst: { label: 'Amethyst', accent: '#8250df' }
            }
        },
        aurora: {
            label: 'Aurora',
            schemes: {
                midnight: { label: 'Midnight', accent: '#4f46e5' },
                nebula:   { label: 'Nebula',   accent: '#c026d3' },
                polar:    { label: 'Polar',    accent: '#0891b2' },
                ember:    { label: 'Ember',    accent: '#ea580c' }
            }
        }
    };
    var DEFAULT_STYLE = 'primer';
    var DEFAULT_SCHEME = 'github';

    function cookie(name) {
        var match = document.cookie.match(new RegExp('(?:^|;\\s*)' + name + '=([^;]+)'));
        return match ? decodeURIComponent(match[1]) : null;
    }

    function setCookie(name, value) {
        document.cookie = name + '=' + encodeURIComponent(value) +
            ';path=/;max-age=' + COOKIE_MAX_AGE + ';SameSite=Lax';
    }

    function valid(style, scheme) {
        return !!(CATALOG[style] && CATALOG[style].schemes[scheme]);
    }

    function current() {
        var root = document.documentElement;
        var style = root.getAttribute('data-style') || cookie(COOKIE_STYLE) || DEFAULT_STYLE;
        var scheme = root.getAttribute('data-scheme') || cookie(COOKIE_SCHEME) || DEFAULT_SCHEME;
        return valid(style, scheme) ? { style: style, scheme: scheme } : { style: DEFAULT_STYLE, scheme: DEFAULT_SCHEME };
    }

    function apply(style, scheme) {
        if (!valid(style, scheme)) {
            return;
        }
        var root = document.documentElement;
        root.setAttribute('data-style', style);
        root.setAttribute('data-scheme', scheme);
        setCookie(COOKIE_STYLE, style);
        setCookie(COOKIE_SCHEME, scheme);
        try {
            window.localStorage.setItem(STORAGE_KEY, JSON.stringify({ style: style, scheme: scheme }));
        } catch (e) {
            /* storage blocked: the cookies still carry the choice */
        }
        var announcement = CATALOG[style].label + ' - ' + CATALOG[style].schemes[scheme].label + ' applied';
        document.querySelectorAll('.gvps-appear-live').forEach(function (node) {
            node.textContent = announcement;
        });
        document.dispatchEvent(new CustomEvent('gvps:appearance-change', {
            detail: { style: style, scheme: scheme }
        }));
    }

    function el(tag, attrs, text) {
        var node = document.createElement(tag);
        Object.keys(attrs || {}).forEach(function (key) { node.setAttribute(key, attrs[key]); });
        if (text) {
            node.textContent = text;
        }
        return node;
    }

    function render(mount) {
        if (mount.getAttribute('data-gvps-ready') === '1') {
            return;
        }

        var details = el('details', { 'class': 'gvps-appear' });
        var summary = el('summary', { title: 'Look', 'aria-label': 'Look' });
        summary.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">' +
            '<circle cx="13.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="14" r="2.5"/><circle cx="8.5" cy="7.5" r="2.5"/>' +
            '<circle cx="6.5" cy="14.5" r="2.5"/><path d="M12 22a10 10 0 1 1 10-10c0 2-1 3-3 3h-3a3 3 0 0 0-2 5c.5.8 0 2-2 2z"/></svg>';
        details.appendChild(summary);

        var panel = el('div', { 'class': 'gvps-appear-panel', role: 'group', 'aria-label': 'Look' });

        function draw() {
            var now = current();
            panel.textContent = '';

            /* STYLE - segmented control */
            var styleGroup = el('div', { 'class': 'gvps-appear-group' });
            styleGroup.appendChild(el('span', { 'class': 'gvps-appear-title' }, 'Style'));
            var seg = el('div', { 'class': 'gvps-appear-seg', role: 'group', 'aria-label': 'Style' });
            Object.keys(CATALOG).forEach(function (key) {
                var btn = el('button', { type: 'button', 'aria-pressed': now.style === key ? 'true' : 'false' }, CATALOG[key].label);
                btn.addEventListener('click', function () {
                    var scheme = CATALOG[key].schemes[now.scheme] ? now.scheme : Object.keys(CATALOG[key].schemes)[0];
                    apply(key, scheme);
                    draw();
                });
                seg.appendChild(btn);
            });
            styleGroup.appendChild(seg);
            panel.appendChild(styleGroup);

            /* COLOR - 4 swatches */
            var schemeGroup = el('div', { 'class': 'gvps-appear-group' });
            schemeGroup.appendChild(el('span', { 'class': 'gvps-appear-title' }, 'Color'));
            var swatches = el('div', { 'class': 'gvps-appear-swatches', role: 'group', 'aria-label': 'Color' });
            Object.keys(CATALOG[now.style].schemes).forEach(function (schemeKey) {
                var meta = CATALOG[now.style].schemes[schemeKey];
                var sw = el('button', {
                    type: 'button',
                    'class': 'gvps-appear-swatch',
                    'aria-label': meta.label,
                    'aria-pressed': now.scheme === schemeKey ? 'true' : 'false',
                    title: meta.label
                });
                sw.style.setProperty('--sw', meta.accent);
                sw.addEventListener('click', function () {
                    apply(now.style, schemeKey);
                    draw();
                });
                swatches.appendChild(sw);
            });
            schemeGroup.appendChild(swatches);
            panel.appendChild(schemeGroup);

            panel.appendChild(el('p', { 'class': 'gvps-appear-hint' }, 'Applies to this browser'));
            panel.appendChild(el('span', { 'class': 'gvps-appear-live', 'aria-live': 'polite' }));
        }

        details.appendChild(panel);
        mount.appendChild(details);
        mount.setAttribute('data-gvps-ready', '1');
        draw();

        document.addEventListener('click', function (event) {
            if (details.open && !details.contains(event.target)) {
                details.open = false;
            }
        });
        details.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && details.open) {
                details.open = false;
                summary.focus();
            }
        });
    }

    function init() {
        document.querySelectorAll('[data-gvps-appearance]').forEach(render);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
