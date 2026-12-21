{{-- Shared public-navigation support.

     Included by sections/navigation.blade.php so the behaviour and the
     minimum styling travel with the navigation itself: the homepage, legal
     pages and any core layout that renders sections.navigation get them,
     whether or not the homepage-only sections.styles partial is present.

     The controller binds once per page (a second include is a no-op), keeps
     the button disclosures and the hidden mobile panel in sync, dismisses
     them on an outside press or Escape (returning focus to the trigger) and
     persists the dark-mode choice in the pnlcs_theme cookie. --}}
<style>
    /* Minimal fallback for pages that render the navigation without
       website.css. Every selector is wrapped in :where() (zero
       specificity), so when the homepage stylesheet is present its rules
       always win and the Cloudzy design is unchanged. */
    :where(.main-nav) { position: relative; z-index: 50; }
    :where(.main-nav__inner) { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; }
    :where(.main-nav__menu) { display: flex; flex-wrap: wrap; align-items: center; gap: 2px; }
    :where(.main-nav__right) { display: flex; align-items: center; gap: 8px; margin-left: auto; }
    :where(.main-nav__dropdown, .main-nav__mega) { display: none; }
    :where(.main-nav__link[aria-expanded="true"] + .main-nav__dropdown) { display: block; }
    :where(.main-nav__link[aria-expanded="true"] + .main-nav__mega) { display: block; }
    :where(.main-nav__mobile-menu) { display: none; }
    :where(.main-nav__mobile-menu[hidden]) { display: none; }
    :where(.main-nav__mobile-menu a) { display: block; padding: 9px 12px; }
    :where(.main-nav .dark-toggle .ri-moon-line) { display: none; }
    :where(html[data-theme="dark"] .main-nav .dark-toggle .ri-sun-line) { display: none; }
    :where(html[data-theme="dark"] .main-nav .dark-toggle .ri-moon-line) { display: inline; }
    @media (max-width: 980px) {
        :where(.main-nav__menu) { display: none; }
        :where(.main-nav__hamburger) { display: inline-flex; }
        :where(.main-nav__mobile-menu:not([hidden])) {
            display: flex;
            flex-direction: column;
            gap: 2px;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            max-height: calc(100dvh - var(--cz-mobile-top, 66px));
            overflow-y: auto;
            overscroll-behavior: contain;
            padding: 14px 20px 28px;
            background: var(--czw-card, var(--theme-card-bg, #fff));
            border-top: 1px solid var(--czw-line, var(--theme-border-color, #e0e4eb));
            border-bottom: 1px solid var(--czw-line, var(--theme-border-color, #e0e4eb));
            box-shadow: var(--czw-shadow-lg, 0 12px 40px rgba(15, 23, 42, .18));
            z-index: 80;
        }
    }
    @media (min-width: 981px) {
        :where(.main-nav__hamburger) { display: none; }
    }
</style>
<script>
(function () {
    'use strict';

    // This partial can sit in <head> or the body; bind only once the DOM is
    // parsed (or immediately when it already is).
    function czInitNav() {
        var root = document.documentElement;

        /* Dark mode: the server renders data-theme from the cookie; this
           toggle keeps the cookie and every open tab in step. */
        function readThemeCookie() {
            try {
                var match = document.cookie.match(/(?:^|;\s*)pnlcs_theme=(dark|light)(?:;|$)/);
                return match ? match[1] : null;
            } catch (error) {
                return null;
            }
        }
        function writeThemeCookie(value) {
            try {
                document.cookie = 'pnlcs_theme=' + value + ';path=/;max-age=31536000;SameSite=Lax';
            } catch (error) { /* blocked cookies must not break the toggle */ }
        }
        var theme = (root && root.getAttribute('data-theme')) || readThemeCookie() || 'light';
        if (root) { root.setAttribute('data-theme', theme); }

        var header = document.querySelector('.main-nav');
        if (!header) { return; }

        /* A page can include the navigation twice; never bind twice. */
        if (window.__czNavSupport) { return; }
        window.__czNavSupport = true;

        /* Disclosure buttons: every trigger names its panel with
           aria-controls. Opening one closes the others. */
        var entries = [];
        Array.prototype.forEach.call(header.querySelectorAll('.main-nav__link[aria-controls]'), function (trigger) {
            var panel = document.getElementById(trigger.getAttribute('aria-controls'));
            if (!panel) { return; }
            var item = trigger.closest ? trigger.closest('.main-nav__item') : trigger.parentElement;
            entries.push({ trigger: trigger, panel: panel, item: item, hovered: false });
        });

        function setHoverSuppressed(entry, suppressed) {
            if (entry.item && entry.item.classList) {
                entry.item.classList.toggle('is-hover-suppressed', !!suppressed);
            }
        }
        function setExpanded(entry, open) {
            entry.trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            entry.panel.hidden = !open;
            if (open) { setHoverSuppressed(entry, false); }
        }
        function closeAll() {
            entries.forEach(function (entry) { setExpanded(entry, false); });
        }
        entries.forEach(function (entry) {
            entry.trigger.addEventListener('click', function () {
                var open = entry.trigger.getAttribute('aria-expanded') === 'true';
                closeAll();
                setExpanded(entry, !open);
                /* A hovered panel would stay visible through :hover after an
                   explicit close; suppress hover until the pointer leaves. */
                if (open) { setHoverSuppressed(entry, true); }
            });
            if (entry.item && entry.item.addEventListener) {
                /* Track hover so Escape also dismisses a hover-open panel, and
                   re-arm hover once the pointer leaves or enters again. */
                entry.item.addEventListener('pointerenter', function () {
                    entry.hovered = true;
                    setHoverSuppressed(entry, false);
                });
                entry.item.addEventListener('pointerleave', function () {
                    entry.hovered = false;
                    setHoverSuppressed(entry, false);
                });
            }
        });
        /* Start collapsed even where no stylesheet hides the panels. */
        closeAll();

        /* Mobile slide-over: the hamburger owns the panel's hidden state. */
        var burger = header.querySelector('.main-nav__hamburger');
        var mobile = header.querySelector('.main-nav__mobile-menu');
        function mobileOpen() { return !!(mobile && mobile.hidden === false); }
        function setMobile(open) {
            if (!mobile || !burger) { return; }
            mobile.hidden = !open;
            burger.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (open && mobile.style && mobile.style.setProperty) {
                var top = header.getBoundingClientRect ? header.getBoundingClientRect().bottom : 0;
                mobile.style.setProperty('--cz-mobile-top', top + 'px');
            }
        }
        if (burger) {
            burger.addEventListener('click', function () { setMobile(!mobileOpen()); });
        }

        /* One outside-press handler for both disclosure layers. */
        document.addEventListener('pointerdown', function (event) {
            var target = event.target;
            var insideMenu = entries.some(function (entry) {
                return entry.panel.contains(target) || entry.trigger.contains(target);
            });
            if (!insideMenu) {
                closeAll();
                entries.forEach(function (entry) { setHoverSuppressed(entry, false); });
            }
            if (mobileOpen() && !mobile.contains(target) && !(burger && burger.contains(target))) {
                setMobile(false);
            }
        });

        /* Keep the mobile panel open while focus moves inside it, including
           back to the hamburger: pointerdown already exempts the trigger, and
           closing here would make the following click reopen the panel. */
        document.addEventListener('focusin', function (event) {
            if (mobileOpen() && !mobile.contains(event.target) && !(burger && burger.contains(event.target))) {
                setMobile(false);
            }
        });

        /* Escape closes the open layer(s) and returns focus to a trigger. */
        document.addEventListener('keydown', function (event) {
            if (event.key !== 'Escape') { return; }
            var focused = false;
            entries.forEach(function (entry) {
                var expanded = entry.trigger.getAttribute('aria-expanded') === 'true';
                if (!expanded && !entry.hovered) { return; }
                setExpanded(entry, false);
                /* Keep a hover-open panel closed while the pointer stays over it. */
                setHoverSuppressed(entry, true);
                if (!focused) {
                    entry.trigger.focus();
                    focused = true;
                }
            });
            if (mobileOpen()) {
                setMobile(false);
                if (!focused && burger) { burger.focus(); }
            }
        });

        /* Solid shadow once the page scrolls past the hero edge. */
        function syncScrolled() {
            header.classList.toggle('scrolled', (window.scrollY || 0) > 8);
        }
        syncScrolled();
        window.addEventListener('scroll', syncScrolled, { passive: true });

        /* The public nav's own dark toggle (the client shell has another). */
        var toggle = header.querySelector('.dark-toggle');
        if (toggle) {
            var syncToggle = function () {
                toggle.setAttribute('aria-pressed', root.getAttribute('data-theme') === 'dark' ? 'true' : 'false');
            };
            toggle.addEventListener('click', function () {
                var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', next);
                writeThemeCookie(next);
                syncToggle();
            });
            syncToggle();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', czInitNav);
    } else {
        czInitNav();
    }
})();
</script>
