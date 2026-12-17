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

    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
    if ((reducedMotion && reducedMotion.matches) || !('IntersectionObserver' in window)) {
        return; // elements stay visible; the CSS only hides under .cz-motion-on
    }

    function boundedMs(value, fallback, maximum) {
        if (value === null || value === '') { return fallback; }
        var number = Number(value);
        return Number.isFinite(number) ? Math.max(0, Math.min(maximum, Math.round(number))) : fallback;
    }

    function configureMotion(el) {
        var duration = boundedMs(el.getAttribute('data-czw-motion-duration'), 500, 1200);
        var delay = boundedMs(el.getAttribute('data-czw-motion-delay'), 0, 600);
        el.style.transitionDuration = duration + 'ms';
        el.style.transitionDelay = delay + 'ms';

        if (el.getAttribute('data-czw-motion') === 'stagger') {
            Array.prototype.forEach.call(el.children, function (child, index) {
                child.style.transitionDuration = duration + 'ms';
                child.style.transitionDelay = Math.min(1200, delay + Math.min(index, 6) * 70) + 'ms';
            });
        }
    }

    var observed = [];
    motionEls.forEach(function (el) {
        if (el.getAttribute('data-czw-motion') === 'none') { return; }
        configureMotion(el);
        observed.push(el);
    });
    if (!observed.length) { return; }

    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) { return; }
            entry.target.classList.add('is-in');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });

    document.documentElement.classList.add('cz-motion-on');
    try {
        observed.forEach(function (el) { observer.observe(el); });
    } catch (error) {
        document.documentElement.classList.remove('cz-motion-on');
        observed.forEach(function (el) { el.classList.add('is-in'); });
        observer.disconnect();
    }

    if (reducedMotion && typeof reducedMotion.addEventListener === 'function') {
        reducedMotion.addEventListener('change', function (event) {
            if (!event.matches) { return; }
            document.documentElement.classList.remove('cz-motion-on');
            observed.forEach(function (el) { el.classList.add('is-in'); });
            observer.disconnect();
        }, { once: true });
    }
})();
