{{-- Cloudzy override of the public homepage stylesheet. Core's welcome
     page prints its own inline stylesheet here; the theme replaces it with
     website.css — every colour from the theme tokens, so the Style Builder
     drives the public site — plus the small behaviour scripts the old
     stylesheet carried (nav mobile menu, scrolled state, FAQ accordion). --}}
<link rel="stylesheet" href="{{ ($activeThemeAssets ?? '').'/css/website.css' }}?v=1.3.3">
<script src="{{ ($activeThemeAssets ?? '').'/js/website-motion.js' }}?v=1.3.3" defer></script>
<script>
(function () {
    'use strict';

    // This partial is included in <head>, so the DOM is not parsed yet when
    // the script runs. Defer all element binding until the document is ready
    // (or run immediately if it already is).
    function czInitNav() {

    /* FAQ accordion: one open item at a time. */
    document.querySelectorAll('.faq__question').forEach(function (question) {
        question.addEventListener('click', function () {
            var item = question.closest('.faq__item');
            var wasOpen = item.classList.contains('open');
            document.querySelectorAll('.faq__item.open').forEach(function (other) {
                other.classList.remove('open');
                var otherQuestion = other.querySelector('.faq__question');
                if (otherQuestion) { otherQuestion.setAttribute('aria-expanded', 'false'); }
            });
            var isOpen = !wasOpen;
            item.classList.toggle('open', isOpen);
            question.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    });

    /* Main navigation: solid shadow after scrolling past the hero top. */
    var nav = document.querySelector('.main-nav');
    if (nav) {
        var syncScrolled = function () {
            nav.classList.toggle('scrolled', window.scrollY > 8);
        };
        syncScrolled();
        window.addEventListener('scroll', syncScrolled, { passive: true });
    }

    /* Mobile menu: the hamburger toggles the slide-over panel. */
    var burger = document.querySelector('.main-nav__hamburger');
    if (burger) {
        burger.addEventListener('click', function () {
            var nav = document.querySelector('.main-nav');
            if (nav) { nav.classList.toggle('menu-open'); }
        });
        document.addEventListener('click', function (event) {
            var nav = document.querySelector('.main-nav');
            if (nav && nav.classList.contains('menu-open') && !event.target.closest('.main-nav')) {
                nav.classList.remove('menu-open');
            }
        });
    }

    /* ── Dropdown menus (Domains / Hosting / Servers) ───────────────────
       Core renders .main-nav__item > .main-nav__dropdown|.main-nav__mega.
       website.css opens them on :hover with an invisible bridge over the
       10px gap between trigger and card. This controller adds hover-intent
       (small open/close delays so a jittery pointer never flickers the menu
       shut), touch/click toggling, outside-click and Escape to close. It
       only adds behaviour/classes; it never edits core markup. */
    var hoverNone = window.matchMedia && window.matchMedia('(hover: none)').matches;
    var closeTimers = new WeakMap();

    function menuOf(item) {
        return item.querySelector('.main-nav__dropdown, .main-nav__mega');
    }
    function openItem(item) {
        var t = closeTimers.get(item);
        if (t) { clearTimeout(t); closeTimers.delete(item); }
        item.classList.add('is-open');
        var trigger = item.querySelector(':scope > .main-nav__link');
        if (trigger) { trigger.setAttribute('aria-expanded', 'true'); }
    }
    function closeItem(item) {
        item.classList.remove('is-open');
        var trigger = item.querySelector(':scope > .main-nav__link');
        if (trigger) { trigger.setAttribute('aria-expanded', 'false'); }
    }
    function scheduleClose(item) {
        var t = setTimeout(function () { closeItem(item); closeTimers.delete(item); }, 140);
        closeTimers.set(item, t);
    }

    var navItems = Array.prototype.slice.call(document.querySelectorAll('.main-nav__item'));
    navItems.forEach(function (item) {
        var menu = menuOf(item);
        if (!menu) { return; }
        var trigger = item.querySelector(':scope > .main-nav__link');

        // Hover intent for mouse / trackpad. The CSS :hover bridge keeps the
        // menu open across the gap; these delays absorb pointer jitter.
        item.addEventListener('mouseenter', function () { openItem(item); });
        item.addEventListener('mouseleave', function () { scheduleClose(item); });

        // Touch / click. The trigger is a <span>, so it never navigates; on
        // hover-capable devices the mouse handlers own opening, so click is
        // only used for touch.
        if (trigger) {
            trigger.setAttribute('aria-haspopup', 'true');
            trigger.setAttribute('aria-expanded', 'false');
            trigger.addEventListener('click', function (event) {
                if (!hoverNone) { return; }
                event.preventDefault();
                event.stopPropagation();
                if (item.classList.contains('is-open')) {
                    closeItem(item);
                } else {
                    navItems.forEach(function (other) { if (other !== item) { closeItem(other); } });
                    openItem(item);
                }
            });
        }
    });

    // Outside press closes touch/click-opened menus.
    document.addEventListener('pointerdown', function (event) {
        if (!event.target.closest('.main-nav__item')) {
            navItems.forEach(closeItem);
        }
    });

    // Escape closes an open menu and returns focus to its trigger.
    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') { return; }
        navItems.forEach(function (item) {
            if (item.classList.contains('is-open')) {
                closeItem(item);
                var trigger = item.querySelector(':scope > .main-nav__link');
                if (trigger) { trigger.focus(); }
            }
        });
    });

    } // czInitNav

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', czInitNav);
    } else {
        czInitNav();
    }
})();
</script>
