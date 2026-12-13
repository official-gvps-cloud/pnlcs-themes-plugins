/*
 * Cloudzy - Stratosphere interactions.
 * Small, dependency-free enhancements: the sidebar modes, the mobile drawer,
 * dropdowns and a guarded reveal. The pages work without this file.
 */
(function () {
    'use strict';

    /* The addon's head hook and the theme layout both print this file, so on
       the client portal it arrives twice. Running it twice binds every
       listener twice - the collapse button and the mobile drawer then toggle
       back to where they started in one click. Boot once. */
    if (window.__cloudzyThemeBooted) { return; }
    window.__cloudzyThemeBooted = true;

    var root = document.documentElement;
    var STORE = 'cloudzy.sidebar';

    function read(key) {
        try { return window.localStorage.getItem(key); } catch (e) { return null; }
    }
    function write(key, value) {
        try { window.localStorage.setItem(key, value); } catch (e) { /* private mode */ }
    }

    /* Sidebar: expand, collapse, restore. The server-rendered mode is the
       default; a visitor's own choice wins after that. */
    var modes = ['single', 'dual', 'collapsed'];
    var pageMode = root.getAttribute('data-cloudzy-page-sidebar');
    var saved = pageMode ? null : read(STORE);
    if (saved && modes.indexOf(saved) !== -1) {
        root.setAttribute('data-cloudzy-sidebar', saved);
    }

    document.querySelectorAll('[data-cz-collapse]').forEach(function (button) {
        button.addEventListener('click', function () {
            var current = root.getAttribute('data-cloudzy-sidebar') || 'single';
            var next;
            if (current === 'collapsed') {
                next = read('cloudzy.sidebar.previous') || button.getAttribute('data-cz-restore') || 'single';
            } else {
                next = 'collapsed';
                write('cloudzy.sidebar.previous', current);
            }
            root.setAttribute('data-cloudzy-sidebar', next);
            write(STORE, next);
            button.setAttribute('aria-expanded', next === 'collapsed' ? 'false' : 'true');
        });
    });

    /* Mobile drawer */
    var drawerOpen = false;
    function setDrawer(open) {
        drawerOpen = open;
        root.setAttribute('data-cloudzy-drawer', open ? 'open' : 'closed');
        document.querySelectorAll('[data-cz-menu]').forEach(function (button) {
            button.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        var sidebar = document.querySelector('.cz-sidebar');
        if (sidebar) { sidebar.setAttribute('aria-hidden', open ? 'false' : 'true'); }
        if (open) {
            var first = document.querySelector('.cz-sidebar a, .cz-sidebar button');
            if (first) { first.focus({ preventScroll: true }); }
        }
    }
    document.querySelectorAll('[data-cz-menu]').forEach(function (button) {
        button.addEventListener('click', function () { setDrawer(!drawerOpen); });
    });
    document.querySelectorAll('[data-cz-drawer-close], .cz-overlay').forEach(function (el) {
        el.addEventListener('click', function () { setDrawer(false); });
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (drawerOpen) { setDrawer(false); }
            document.querySelectorAll('.pn-nav-item.open').forEach(function (el) { el.classList.remove('open'); });
        }
    });

    /* Dropdowns: click/tap toggles, click outside closes. Hover still works. */
    document.querySelectorAll('.pn-nav-item > .pn-nav-link, .pn-nav-item > button.pn-nav-link, [data-cz-dropdown]').forEach(function (trigger) {
        trigger.addEventListener('click', function (event) {
            var item = this.closest('.pn-nav-item');
            if (!item || !item.querySelector('.pn-dropdown')) { return; }
            event.preventDefault();
            document.querySelectorAll('.pn-nav-item.open').forEach(function (other) {
                if (other !== item) { other.classList.remove('open'); }
            });
            item.classList.toggle('open');
        });
    });
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.pn-nav-item')) {
            document.querySelectorAll('.pn-nav-item.open').forEach(function (el) { el.classList.remove('open'); });
        }
    });

    /* Accordion groups in the sidebar: one open at a time, like a section tree. */
    document.querySelectorAll('.cz-nav__group').forEach(function (group) {
        group.addEventListener('toggle', function () {
            if (!group.open) { return; }
            document.querySelectorAll('.cz-nav__group[open]').forEach(function (other) {
                if (other !== group) { other.open = false; }
            });
        });
    });

    /* Guarded reveal: the class is added here, so a page without JS never
       hides its content. */
    if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

        document.querySelectorAll('.section-title, .section-subtitle, .plan-card, .vps-card, .testimonial-card, .infra-card, .promo-card, .stats__item, .faq__item').forEach(function (el, index) {
            el.classList.add('cz-reveal');
            el.style.animationDelay = Math.min(index % 6, 5) * 55 + 'ms';
            observer.observe(el);
        });
    }

    /* Mark the current page for page-level styling and the editor preview. */
    var path = window.location.pathname.replace(/\/+$/, '') || '/';
    root.setAttribute('data-cloudzy-path', path);

    /* On a phone the sidebar starts off-canvas, so keep it out of the tab
       order until the drawer is opened. */
    if (window.matchMedia('(max-width: 1023px)').matches) {
        var sidebar = document.querySelector('.cz-sidebar');
        if (sidebar) { sidebar.setAttribute('aria-hidden', 'true'); }
    }
})();
