{{-- Cloudzy override of the public homepage stylesheet. Core's welcome
     page prints its own inline stylesheet here; the theme replaces it with
     website.css — every colour from the theme tokens, so the Style Builder
     drives the public site — plus the small behaviour scripts the old
     stylesheet carried (nav mobile menu, scrolled state, FAQ accordion). --}}
<link rel="stylesheet" href="{{ ($activeThemeAssets ?? '').'/css/website.css' }}">
<script>
(function () {
    'use strict';

    /* FAQ accordion: one open item at a time. */
    document.querySelectorAll('.faq__question').forEach(function (question) {
        question.addEventListener('click', function () {
            var item = question.closest('.faq__item');
            var wasOpen = item.classList.contains('open');
            document.querySelectorAll('.faq__item.open').forEach(function (other) {
                other.classList.remove('open');
            });
            item.classList.toggle('open', !wasOpen);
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
})();
</script>
