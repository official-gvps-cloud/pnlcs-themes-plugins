/*
 * Cloudzy - Stratosphere interactions.
 * Small, dependency-free enhancements: the sidebar modes, the mobile drawer,
 * dropdowns, dark mode and a guarded reveal. The pages work without this file.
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
    var COOKIE = 'cloudzy_sidebar';
    var PREV_STORE = 'cloudzy.sidebar.previous';
    var PREV_COOKIE = 'cloudzy_sidebar_previous';
    var MODES = ['single', 'dual', 'collapsed'];

    function readStore(key) {
        try { return window.localStorage.getItem(key); } catch (e) { return null; }
    }
    function writeStore(key, value) {
        try { window.localStorage.setItem(key, value); } catch (e) { /* private mode */ }
    }
    function readCookie(name) {
        var match = document.cookie.match(new RegExp('(?:^|; )' + name.replace(/([.*+?^${}()|[\]\\])/g, '\\$1') + '=([^;]*)'));
        return match ? decodeURIComponent(match[1]) : null;
    }
    function writeCookie(name, value) {
        document.cookie = name + '=' + encodeURIComponent(value) + ';path=/;max-age=31536000;SameSite=Lax';
    }
    function clearCookie(name) {
        document.cookie = name + '=;path=/;max-age=0;SameSite=Lax';
    }
    function removeStore(key) {
        try { window.localStorage.removeItem(key); } catch (e) { /* private mode */ }
    }
    function normalize(value) {
        return MODES.indexOf(value) === -1 ? null : value;
    }

    /* Sidebar: expand, collapse, restore. The server renders the page or
       Studio default; the visitor only chooses whether that default is
       collapsed, and the cookie carries that choice into the next request. */
    var currentMode = function () {
        return normalize(root.getAttribute('data-cloudzy-sidebar')) || 'single';
    };
    var defaultMode = function () {
        return normalize(root.getAttribute('data-cloudzy-page-sidebar')) || 'single';
    };

    function applyMode(mode) {
        root.setAttribute('data-cloudzy-sidebar', mode);
        var collapsed = mode === 'collapsed';
        document.querySelectorAll('[data-cz-collapse]').forEach(function (button) {
            button.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            button.setAttribute('title', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
            button.setAttribute('aria-label', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
        });
    }

    /* The cookie only carries the rail: single and dual belong to Studio.
       Older versions stored any mode, so ignore and clear those values. */
    var saved = normalize(readCookie(COOKIE));
    var legacy = normalize(readStore(STORE));
    var collapsed = saved === 'collapsed' || (!saved && legacy === 'collapsed');

    applyMode(collapsed ? 'collapsed' : defaultMode());

    if (collapsed) {
        if (saved !== 'collapsed') { writeCookie(COOKIE, 'collapsed'); }
    } else if (saved) {
        clearCookie(COOKIE);
    }
    if (legacy && legacy !== 'collapsed') { removeStore(STORE); }
    clearCookie(PREV_COOKIE);
    removeStore(PREV_STORE);

    document.querySelectorAll('[data-cz-collapse]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (currentMode() === 'collapsed') {
                var next = defaultMode();
                if (next === 'collapsed') { next = 'single'; }
                clearCookie(COOKIE);
                removeStore(STORE);
                applyMode(next);
                return;
            }

            writeCookie(COOKIE, 'collapsed');
            writeStore(STORE, 'collapsed');
            applyMode('collapsed');
        });
    });

    /* Mobile drawer. The open state lives only in the attribute so a cached
       page can never arrive with the drawer open and the first click doing
       nothing. */
    var drawerOpen = false;
    var sidebar = document.querySelector('.cz-sidebar');
    var menuButtons = document.querySelectorAll('[data-cz-menu]');
    var mobileQuery = window.matchMedia('(max-width: 1023px)');

    function syncDrawerA11y() {
        if (!sidebar) { return; }
        if (mobileQuery.matches) {
            sidebar.setAttribute('aria-hidden', drawerOpen ? 'false' : 'true');
            if ('inert' in sidebar) { sidebar.inert = !drawerOpen; }
        } else {
            sidebar.removeAttribute('aria-hidden');
            if ('inert' in sidebar) { sidebar.inert = false; }
        }
    }

    function setDrawer(open, moveFocus) {
        drawerOpen = !!open;
        root.setAttribute('data-cloudzy-drawer', drawerOpen ? 'open' : 'closed');
        menuButtons.forEach(function (button) {
            button.setAttribute('aria-expanded', drawerOpen ? 'true' : 'false');
        });
        syncDrawerA11y();
        if (drawerOpen && moveFocus && sidebar) {
            var first = sidebar.querySelector('a, button');
            if (first) { first.focus({ preventScroll: true }); }
        }
    }

    menuButtons.forEach(function (button) {
        button.addEventListener('click', function () { setDrawer(!drawerOpen, true); });
    });
    document.querySelectorAll('[data-cz-drawer-close], .cz-overlay').forEach(function (el) {
        el.addEventListener('click', function () { setDrawer(false, false); });
    });
    if (sidebar) {
        sidebar.addEventListener('click', function (event) {
            if (mobileQuery.matches && event.target.closest('a')) { setDrawer(false, false); }
        });
    }
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (drawerOpen) {
                setDrawer(false, false);
                var firstMenu = menuButtons[0];
                if (firstMenu) { firstMenu.focus({ preventScroll: true }); }
            }
            closeDropdowns();
        }
    });
    window.addEventListener('pageshow', function () { setDrawer(false, false); });
    window.addEventListener('resize', function () {
        if (!mobileQuery.matches) { setDrawer(false, false); }
        else { syncDrawerA11y(); }
    });
    mobileQuery.addEventListener('change', function () { setDrawer(false, false); });
    setDrawer(false, false);

    /* Dark mode. The server renders data-theme from the cookie; this keeps the
       icon, aria state and cookie in step with every toggle. */
    function darkIsActive() { return root.getAttribute('data-theme') === 'dark'; }
    function syncDark() {
        var dark = darkIsActive();
        var label = dark ? 'Switch to light mode' : 'Switch to dark mode';
        document.querySelectorAll('[data-cz-dark]').forEach(function (button) {
            button.setAttribute('aria-pressed', dark ? 'true' : 'false');
            button.setAttribute('aria-label', label);
            button.setAttribute('title', label);
            var sun = button.querySelector('[data-cz-dark-icon="light"]');
            var moon = button.querySelector('[data-cz-dark-icon="dark"]');
            if (sun) { sun.style.display = dark ? '' : 'none'; }
            if (moon) { moon.style.display = dark ? 'none' : ''; }
        });
    }
    document.querySelectorAll('[data-cz-dark]').forEach(function (button) {
        button.addEventListener('click', function () {
            var next = darkIsActive() ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            writeCookie('pnlcs_theme', next);
            syncDark();
        });
    });
    syncDark();

    /* Dropdowns: click/tap toggles, click outside closes. Hover still works. */
    function closeDropdowns(except) {
        document.querySelectorAll('.pn-nav-item.open').forEach(function (item) {
            if (item === except) { return; }
            item.classList.remove('open');
            item.querySelectorAll('[data-cz-dropdown]').forEach(function (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
            });
        });
    }
    document.querySelectorAll('.pn-nav-item > .pn-nav-link, .pn-nav-item > button.pn-nav-link, [data-cz-dropdown]').forEach(function (trigger) {
        trigger.addEventListener('click', function (event) {
            var item = this.closest('.pn-nav-item');
            if (!item || !item.querySelector('.pn-dropdown')) { return; }
            event.preventDefault();
            var wasOpen = item.classList.contains('open');
            closeDropdowns(item);
            item.classList.toggle('open', !wasOpen);
            var expanded = item.classList.contains('open') ? 'true' : 'false';
            item.querySelectorAll('[data-cz-dropdown]').forEach(function (button) {
                button.setAttribute('aria-expanded', expanded);
            });
        });
    });
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.pn-nav-item')) { closeDropdowns(); }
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

    /* The impersonation banner is sticky above the shell. Measure it so the
       sticky topbar and sidebar can sit below it instead of underneath. */
    var banner = document.querySelector('.cz-impersonation');
    if (banner) {
        var measureBanner = function () {
            root.style.setProperty('--cz-impersonation-h', Math.round(banner.getBoundingClientRect().height) + 'px');
        };
        measureBanner();
        window.addEventListener('resize', measureBanner);
        if ('ResizeObserver' in window) { new ResizeObserver(measureBanner).observe(banner); }
    }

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

    /* One submit guard for every form instead of a duplicate script in the
       layout and in each page. The button is restored after five seconds, so
       a validation bounce never leaves it dead. */
    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!form || form.tagName !== 'FORM') { return; }
        var button = form.querySelector('button[type="submit"], input[type="submit"]');
        if (!button || button.disabled) { return; }
        button.disabled = true;
        button.classList.add('submitting');
        window.setTimeout(function () {
            button.disabled = false;
            button.classList.remove('submitting');
        }, 5000);
    }, true);

    /* Mark the current page for page-level styling and the editor preview. */
    var path = window.location.pathname.replace(/\/+$/, '') || '/';
    root.setAttribute('data-cloudzy-path', path);
})();
