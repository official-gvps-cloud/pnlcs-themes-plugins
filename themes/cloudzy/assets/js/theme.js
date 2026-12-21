/*
 * Cloudzy 1.0 — client-area behaviour.
 * Rail collapse (with cookie persistence applied pre-paint by the layout),
 * the mobile drawer, the topbar-layout mobile panel, dropdowns, the dark
 * toggle, the impersonation height and one submit guard. The pages work
 * without this file.
 */
(function () {
    'use strict';

    /* The layout prints this file once (the studio hook only adds it on the
       standalone auth pages, which never load the client layout); keep the
       guard anyway so a double print can never double-bind. */
    if (window.__cloudzyThemeBooted) { return; }
    window.__cloudzyThemeBooted = true;

    var root = document.documentElement;
    var COOKIE = 'cloudzy_sidebar';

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

    /* ── Rail collapse (sidebar layout) ─────────────────────────────────── */

    // Dual mode is an icon rail + contextual column: the primary rail is
    // always the slim icon rail (the context column carries the labels), so a
    // stale expanded state or the collapse button must not widen it. Read
    // live: the Style Builder preview can switch modes without a reload.
    var isDualMode = function () { return root.getAttribute('data-cz-mode') === 'dual'; };
    if (isDualMode()) {
        root.setAttribute('data-cz-rail-state', 'collapsed');
    }
    var collapsed = root.getAttribute('data-cz-rail-state') === 'collapsed';

    function syncRailButtons() {
        document.querySelectorAll('[data-cz-collapse]').forEach(function (button) {
            if (isDualMode()) {
                // No rail collapse in dual mode; hide the control entirely.
                button.style.display = 'none';
                return;
            }
            button.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            button.setAttribute('title', collapsed ? button.dataset.expandLabel : button.dataset.collapseLabel);
            button.setAttribute('aria-label', button.getAttribute('title'));
        });
    }

    document.querySelectorAll('[data-cz-collapse]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (isDualMode()) { return; }
            collapsed = !collapsed;
            root.setAttribute('data-cz-rail-state', collapsed ? 'collapsed' : 'expanded');
            if (collapsed) { writeCookie(COOKIE, 'collapsed'); } else { clearCookie(COOKIE); }
            syncRailButtons();
        });
    });
    syncRailButtons();

    /* ── Mobile drawer (sidebar layout) ─────────────────────────────────── */

    var drawerOpen = false;
    var drawerTrigger = null;
    var sidebar = document.querySelector('.cz-sidebar');
    var menuButtons = document.querySelectorAll('[data-cz-menu]');
    var mobileQuery = window.matchMedia('(max-width: 1023px)');

    // Recompute on every Tab: accordions and dropdowns change the tab order.
    function tabStops(panel) {
        return Array.from(panel.querySelectorAll('a[href], button, input, select, textarea, summary, [tabindex]')).filter(function (el) {
            return el.tabIndex >= 0 && !el.matches(':disabled') && !el.closest('[inert]') &&
                el.getClientRects().length && getComputedStyle(el).visibility === 'visible';
        });
    }

    function focusFirst(panel) {
        var first = tabStops(panel)[0];
        if (first) { first.focus({ preventScroll: true }); }
    }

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

    function setDrawer(open, trigger) {
        if (!sidebar) { return; }
        if (open) { drawerTrigger = trigger; }
        drawerOpen = !!open;
        root.setAttribute('data-cz-drawer', drawerOpen ? 'open' : 'closed');
        menuButtons.forEach(function (button) {
            button.setAttribute('aria-expanded', drawerOpen ? 'true' : 'false');
        });
        if (!drawerOpen && drawerTrigger) {
            if (mobileQuery.matches) { drawerTrigger.focus({ preventScroll: true }); }
            drawerTrigger = null;
        }
        syncDrawerA11y();
        if (drawerOpen) { focusFirst(sidebar); }
    }

    menuButtons.forEach(function (button) {
        button.addEventListener('click', function () { setDrawer(!drawerOpen, button); });
    });
    document.querySelectorAll('[data-cz-drawer-close], .cz-overlay').forEach(function (el) {
        el.addEventListener('click', function () { setDrawer(false); });
    });
    if (sidebar) {
        sidebar.addEventListener('click', function (event) {
            if (mobileQuery.matches && event.target.closest('a')) { setDrawer(false); }
        });
    }
    setDrawer(false);

    /* ── Mobile panel (topbar layout) ───────────────────────────────────── */

    var navDrawerButton = document.querySelector('[data-cz-navdrawer]');
    var navPanel = document.getElementById('cz-navbar-links');
    var navDrawerOpen = false;

    function setNavDrawer(open) {
        if (!navDrawerButton || !navPanel) { return; }
        var returnFocus = navDrawerOpen && !open && mobileQuery.matches &&
            (navPanel.contains(document.activeElement) || document.activeElement === document.body);
        navDrawerOpen = !!open;
        root.setAttribute('data-cz-navdrawer', navDrawerOpen ? 'open' : 'closed');
        navDrawerButton.setAttribute('aria-expanded', navDrawerOpen ? 'true' : 'false');
        if (navDrawerOpen) { focusFirst(navPanel); }
        if (returnFocus) { navDrawerButton.focus({ preventScroll: true }); }
    }
    if (navDrawerButton) {
        navDrawerButton.addEventListener('click', function () { setNavDrawer(!navDrawerOpen); });
        document.addEventListener('click', function (event) {
            if (navDrawerOpen && !event.target.closest('.cz-navbar')) { setNavDrawer(false); }
        });
    }

    function resetDrawers() {
        setDrawer(false);
        setNavDrawer(false);
    }
    window.addEventListener('pageshow', resetDrawers);
    mobileQuery.addEventListener('change', resetDrawers);

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Tab' || !mobileQuery.matches || (!drawerOpen && !navDrawerOpen)) { return; }
        var stops = tabStops(drawerOpen ? sidebar : navPanel);
        if (navDrawerOpen) { stops.push(navDrawerButton); }
        var index = stops.indexOf(document.activeElement);
        // Navbar actions between the panel and its burger are outside the cycle.
        event.preventDefault();
        if (!stops.length) { return; }
        var next = event.shiftKey ? (index <= 0 ? stops.length - 1 : index - 1) : (index + 1) % stops.length;
        stops[next].focus();
    });

    /* ── Dropdowns ──────────────────────────────────────────────────────── */
    // Every managed dropdown registers here with its trigger, panel and owning
    // item (.pn-nav-item for account menus, .cz-navbar__item for the topbar
    // layout). CSS opens these from .open, :hover or :focus-within; when a
    // menu is dismissed while its item is hovered or focused (Escape or a
    // second click), add is-hover-suppressed so :hover / :focus-within do not
    // immediately reopen it. The flag stays until those interactions leave,
    // or an explicit re-open clears it.

    var dropdowns = [];

    function registerDropdown(trigger, itemSelector, panelSelector) {
        var item = trigger.closest(itemSelector);
        if (!item) { return; }
        var panel = item.querySelector(panelSelector);
        if (!panel) { return; }
        var state = { item: item, trigger: trigger, panel: panel, hovered: false, focused: false };
        item.addEventListener('pointerenter', function () {
            state.hovered = true;
            if (!state.focused) { item.classList.remove('is-hover-suppressed'); }
        });
        item.addEventListener('pointerleave', function () {
            state.hovered = false;
            if (!state.focused) { item.classList.remove('is-hover-suppressed'); }
        });
        item.addEventListener('focusin', function () {
            state.focused = true;
        });
        item.addEventListener('focusout', function (event) {
            if (item.contains(event.relatedTarget)) { return; }
            state.focused = false;
            if (!state.hovered) { item.classList.remove('is-hover-suppressed'); }
        });
        dropdowns.push(state);
    }

    function findByItem(item) {
        for (var i = 0; i < dropdowns.length; i++) {
            if (dropdowns[i].item === item) { return dropdowns[i]; }
        }
        return null;
    }

    function setDropdown(state, open) {
        if (!state) { return; }
        state.item.classList.toggle('open', !!open);
        state.trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open) { state.item.classList.remove('is-hover-suppressed'); }
    }

    function suppressActive(state) {
        if (state && (state.hovered || state.focused)) { state.item.classList.add('is-hover-suppressed'); }
    }

    function closeAllDropdowns() {
        dropdowns.forEach(function (state) {
            setDropdown(state, false);
        });
    }

    document.querySelectorAll('[data-cz-dropdown]').forEach(function (trigger) {
        registerDropdown(trigger, '.pn-nav-item', '.pn-dropdown');
        trigger.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            var item = trigger.closest('.pn-nav-item');
            var state = findByItem(item);
            var wasOpen = item.classList.contains('open');
            closeAllDropdowns();
            setDropdown(state, !wasOpen);
            if (wasOpen) { suppressActive(state); }
        });
    });
    document.querySelectorAll('[data-cz-navdrop]').forEach(function (trigger) {
        registerDropdown(trigger, '.cz-navbar__item', '.cz-navbar__menu');
        trigger.addEventListener('click', function (event) {
            event.preventDefault();
            var item = trigger.closest('.cz-navbar__item');
            var state = findByItem(item);
            var wasOpen = item.classList.contains('open');
            closeAllDropdowns();
            setDropdown(state, !wasOpen);
            if (wasOpen) { suppressActive(state); }
        });
    });
    document.addEventListener('click', function (event) {
        // Clicks inside a dropdown trigger/menu are handled by their own
        // stopPropagation listeners; only close for genuine outside presses.
        if (event.target.closest('.pn-nav-item') || event.target.closest('.cz-navbar__item')) {
            return;
        }
        closeAllDropdowns();
    });

    /* ── Dark mode: server renders data-theme from the cookie; this keeps
          icon, aria state and cookie in step with every toggle. ────────── */

    function syncDark() {
        var dark = root.getAttribute('data-theme') === 'dark';
        // Keep Blade's translated toggle name stable; aria-pressed conveys state.
        document.querySelectorAll('[data-cz-dark]').forEach(function (button) {
            button.setAttribute('aria-pressed', dark ? 'true' : 'false');
            var sun = button.querySelector('[data-cz-dark-icon="light"]');
            var moon = button.querySelector('[data-cz-dark-icon="dark"]');
            if (sun) { sun.style.display = dark ? '' : 'none'; }
            if (moon) { moon.style.display = dark ? 'none' : ''; }
        });
    }
    document.querySelectorAll('[data-cz-dark]').forEach(function (button) {
        button.addEventListener('click', function () {
            var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            writeCookie('pnlcs_theme', next);
            syncDark();
        });
    });
    syncDark();

    /* ── Sidebar accordions: one open group at a time ───────────────────── */

    document.querySelectorAll('.cz-nav__group').forEach(function (group) {
        group.addEventListener('toggle', function () {
            if (!group.open) { return; }
            document.querySelectorAll('.cz-nav__group[open]').forEach(function (other) {
                if (other !== group) { other.open = false; }
            });
        });
    });

    /* ── Dual rail: group icons are links, not dead toggles ─────────────── */

    // The icon-only rail never shows a group's submenu, so clicking its icon
    // must go somewhere: navigate to the group's landing page (data-cz-href)
    // instead of toggling a hidden <details>. The labeled drawer on small
    // screens keeps the normal accordion behaviour.
    document.querySelectorAll('.cz-nav__group').forEach(function (group) {
        var summary = group.querySelector('summary');
        var href = group.getAttribute('data-cz-href');
        if (!summary || !href) { return; }
        summary.addEventListener('click', function (event) {
            if (!isDualMode() || !window.matchMedia('(min-width: 1024px)').matches) { return; }
            event.preventDefault();
            if (window.location.href.split('#')[0] !== href) { window.location.href = href; }
        });
    });

    /* ── Impersonation banner: measure so the sticky bars can sit below it ─ */

    var banner = document.querySelector('.cz-impersonation');
    if (banner) {
        var measureBanner = function () {
            root.style.setProperty('--cz-impersonation-h', Math.round(banner.getBoundingClientRect().height) + 'px');
        };
        measureBanner();
        window.addEventListener('resize', measureBanner);
        if ('ResizeObserver' in window) { new ResizeObserver(measureBanner).observe(banner); }
    }

    /* ── One submit guard for every form; restored after five seconds so a
          validation bounce never leaves the button dead. ───────────────── */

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

    /* ── Escape closes overlays and returns focus to a dismissed trigger ── */

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') { return; }
        if (drawerOpen) { setDrawer(false); }
        if (navDrawerOpen) { setNavDrawer(false); }
        var focused = false;
        dropdowns.forEach(function (state) {
            var wasOpen = state.item.classList.contains('open');
            if (!wasOpen && !state.hovered && !state.focused) { return; }
            setDropdown(state, false);
            // Keep a hover- or focus-open menu closed while its interaction
            // remains inside the item.
            suppressActive(state);
            if (!focused) {
                state.trigger.focus({ preventScroll: true });
                focused = true;
            }
        });
    });
})();
