/*
 * Cloudzy theme — scroll-reveal motion for page sections and widgets.
 *
 * Elements opt in with data-czw-motion="<preset>" (written by the Studio
 * document). The .cz-motion-on class is added only here, so without JS (or
 * with prefers-reduced-motion) nothing is ever hidden. The CSS presets live
 * in website.css; this script only decides WHEN an element reveals.
 */
(function () {
    'use strict';

    var motionEls = document.querySelectorAll('[data-czw-motion]');
    if (!motionEls.length) { return; }

    var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced || !('IntersectionObserver' in window)) {
        return; // elements stay visible; the CSS only hides under .cz-motion-on
    }

    document.documentElement.classList.add('cz-motion-on');

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) { return; }
            entry.target.classList.add('is-in');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

    motionEls.forEach(function (el) {
        if (el.getAttribute('data-czw-motion') === 'none') { return; }
        observer.observe(el);
    });
})();
