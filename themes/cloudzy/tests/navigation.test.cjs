const { test } = require('node:test');
const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const { join } = require('node:path');
const { runInNewContext } = require('node:vm');

const read = file => readFileSync(join(__dirname, '..', file), 'utf8');
const nav = read('views/sections/navigation.blade.php');
const styles = read('views/sections/styles.blade.php');
const support = read('views/partials/navigation-support.blade.php');
const script = support.split('<script>')[1].split('</script>')[0];
const supportCss = support.split('<style>')[1].split('</style>')[0];
const css = read('assets/css/website.css');
const clientCss = read('assets/css/theme.css');
const sidebarPartial = read('views/client/layouts/partials/sidebar.blade.php');
const navbarPartial = read('views/client/layouts/partials/navbar.blade.php');
const topbarPartial = read('views/client/layouts/partials/topbar.blade.php');
const contextPartial = read('views/client/layouts/partials/context.blade.php');
const widget = read('views/page/widget.blade.php');

test('native FAQ disclosures group public answers and expose every editable answer', () => {
    for (const view of [read('views/sections/faq.blade.php'), widget]) {
        assert.match(view, /<details class="faq__item" @if\([^\n]*\$czEdit\)+ open @else name="{{ \$faqGroup }}" @endif>/);
        assert.match(view, /<summary class="faq__question"[^>]*>[\s\S]*?<\/summary>\s*<div class="faq__answer"/);
    }
    assert.match(css, /\.faq__item\[open\] > \.faq__question::after\s*\{\s*content: "−"/);
    assert.doesNotMatch(css, /\.faq__answer\s*\{[^}]*display:\s*none/);
    assert.doesNotMatch(script, /faq__/);
});

test('desktop and mobile disclosures have named buttons and unique matching targets', () => {
    const controls = [...nav.matchAll(/<button type="button" class="main-nav__(link|hamburger)"[^>]*aria-expanded="false" aria-controls="([^"]+)"/g)];
    assert.deepEqual(controls.map(m => m[2]), ['cz-nav-domains', 'cz-nav-hosting', 'cz-nav-servers', 'cz-nav-mobile']);
    for (const [, , id] of controls) {
        assert.equal(nav.split(`id="${id}"`).length, 2);
    }
    assert.match(nav, /class="main-nav__hamburger" aria-label=/);
    assert.doesNotMatch(nav, /x-show|@click|mobileMenu/);
    assert.doesNotMatch(css, /\.menu-open|:focus-within > \.main-nav__/);
    assert.match(css, /\.main-nav__mobile-menu:not\(\[hidden\]\)\s*\{[^}]*top: 100%;[^}]*100dvh[^}]*overflow-y: auto/);
});

test('native button triggers inherit the surrounding font metrics', () => {
    assert.match(css, /\.main-nav__link\s*\{[^}]*font:\s*inherit;[^}]*font-size:\s*14px;[^}]*font-weight:\s*500;/);
});

test('navigation carries the shared controller and fallback CSS without the homepage styles', () => {
    assert.match(nav, /@include\('partials\.navigation-support'\)/);
    assert.match(support, /<style>[\s\S]*<\/style>\s*<script>[\s\S]*<\/script>/);
    // The controller must not ride on the homepage-only styles partial.
    assert.doesNotMatch(styles, /czInitNav|main-nav__hamburger|dark-toggle/);
    // Fallback rules are zero-specificity so website.css still owns the design.
    assert.match(supportCss, /:where\(\.main-nav__dropdown, \.main-nav__mega\)\s*\{\s*display: none;/);
    assert.match(supportCss, /:where\(\.main-nav__link\[aria-expanded="true"\] \+ \.main-nav__dropdown\)\s*\{\s*display: block;/);
    assert.match(supportCss, /:where\(\.main-nav__mobile-menu\[hidden\]\)\s*\{\s*display: none;/);
    assert.match(supportCss, /@media \(max-width: 980px\)[\s\S]*?:where\(\.main-nav__mobile-menu:not\(\[hidden\]\)\)[\s\S]*?display: flex/);
});

test('the shared controller binds once when the navigation is included twice', () => {
    const listeners = {};
    const document = {
        cookie: 'pnlcs_theme=light',
        documentElement: { getAttribute: () => 'light', setAttribute() {} },
        addEventListener: key => { listeners[key] = (listeners[key] || 0) + 1; },
        querySelector: () => ({
            querySelectorAll: () => [],
            querySelector: () => null,
            classList: { toggle() {} },
        }),
    };
    const context = { document, window: { addEventListener() {} }, clearTimeout, setTimeout };
    runInNewContext(script, context);
    runInNewContext(script, context);
    assert.equal(listeners.pointerdown, 1);
    assert.equal(listeners.focusin, 1);
    assert.equal(listeners.keydown, 1);
});

test('native activation, Escape focus return, mobile dismissal and theme persistence', () => {
    function element() {
        const events = {};
        return {
            addEventListener: (key, fn) => { events[key] = fn; },
            fire: (key, event = {}) => events[key](event),
            setAttribute(key, value) { this[key] = value; },
            getAttribute(key) { return this[key]; },
            contains(target) { return target === this; },
            focus() { document.activeElement = this; },
            classList: { toggle() {}, add() {}, remove() {} },
        };
    }
    const trigger = Object.assign(element(), { parentElement: element(), 'aria-controls': 'desktop' });
    const burger = Object.assign(element(), { 'aria-controls': 'mobile' });
    const mobile = Object.assign(element(), { hidden: true, style: { setProperty() {} } });
    const toggle = element();
    const header = {
        ...element(),
        getBoundingClientRect: () => ({ bottom: 110 }),
        querySelector: key => ({
            '.main-nav__hamburger': burger, '.main-nav__mobile-menu': mobile, '.dark-toggle': toggle,
        })[key],
        querySelectorAll: () => [trigger],
    };
    const document = {
        ...element(), cookie: 'pnlcs_theme=dark', documentElement: element(),
        querySelector: () => header,
        getElementById: id => id === 'mobile' ? mobile : element(),
    };
    runInNewContext(script, { document, window: element(), clearTimeout, setTimeout });
    trigger.fire('click', { detail: 0 });
    assert.equal(trigger['aria-expanded'], 'true');
    document.fire('keydown', { key: 'Escape' });
    assert.equal(trigger['aria-expanded'], 'false');
    assert.equal(document.activeElement, trigger);
    burger.fire('click');
    assert.equal(mobile.hidden, false);
    assert.equal(burger['aria-expanded'], 'true');
    document.fire('focusin', { target: mobile });
    assert.equal(mobile.hidden, false);
    document.fire('pointerdown', { target: element() });
    assert.equal(mobile.hidden, true);
    assert.equal(burger['aria-expanded'], 'false');
    assert.equal(document.documentElement['data-theme'], 'dark');
    toggle.fire('click');
    assert.equal(document.documentElement['data-theme'], 'light');
    assert.match(document.cookie, /^pnlcs_theme=light;/);
});

test('hover-open desktop panels close on second click and Escape with matching ARIA', () => {
    function element(classes = new Set()) {
        const events = {};
        return {
            addEventListener: (key, fn) => { (events[key] ||= []).push(fn); },
            fire: (key, event = {}) => (events[key] || []).forEach(fn => fn(event)),
            setAttribute(key, value) { this[key] = value; },
            getAttribute(key) { return this[key]; },
            contains(target) { return target === this; },
            focus() { document.activeElement = this; },
            classList: {
                toggle(name, force) { if (force) { classes.add(name); } else { classes.delete(name); } },
                contains: name => classes.has(name),
            },
        };
    }
    const item = element();
    const trigger = Object.assign(element(), { 'aria-controls': 'desktop', closest: () => item });
    const panel = Object.assign(element(), { hidden: true });
    const header = {
        ...element(),
        querySelector: () => null,
        querySelectorAll: () => [trigger],
    };
    const document = {
        ...element(), cookie: 'pnlcs_theme=light', documentElement: element(),
        querySelector: () => header,
        getElementById: id => id === 'desktop' ? panel : element(),
    };
    runInNewContext(script, { document, window: element(), clearTimeout, setTimeout });

    // Hover alone opens the panel through CSS; Escape dismisses it and focuses
    // the trigger even though aria-expanded was never true.
    item.fire('pointerenter');
    document.fire('keydown', { key: 'Escape' });
    assert.equal(trigger['aria-expanded'], 'false');
    assert.equal(panel.hidden, true);
    assert.equal(item.classList.contains('is-hover-suppressed'), true);
    assert.equal(document.activeElement, trigger);
    item.fire('pointerleave');
    assert.equal(item.classList.contains('is-hover-suppressed'), false);

    // Open by click while hovered, then the second click closes both the panel
    // and the hover state, with ARIA matching the hidden panel.
    item.fire('pointerenter');
    trigger.fire('click');
    assert.equal(trigger['aria-expanded'], 'true');
    assert.equal(panel.hidden, false);
    trigger.fire('click');
    assert.equal(trigger['aria-expanded'], 'false');
    assert.equal(panel.hidden, true);
    assert.equal(item.classList.contains('is-hover-suppressed'), true);
    item.fire('pointerleave');
    assert.equal(item.classList.contains('is-hover-suppressed'), false);

    // The stylesheet makes the explicit dismissal win over :hover.
    assert.match(css, /\.main-nav__item\.is-hover-suppressed:hover > \.main-nav__dropdown,\s*\n\.main-nav__item\.is-hover-suppressed:hover > \.main-nav__mega\s*\{\s*display: none;\s*\}/);
});

test('topbar focus-only dropdown Escape stays suppressed until focus exits or reopens', () => {
    let document;
    function element(classes = new Set()) {
        const events = {};
        return {
            addEventListener(key, fn) { (events[key] ||= []).push(fn); },
            fire(key, event = {}) { (events[key] || []).forEach(fn => fn(event)); },
            setAttribute(key, value) { this[key] = value; },
            getAttribute(key) { return this[key]; },
            focus() { document.activeElement = this; },
            classList: {
                toggle(name, force) { if (force) { classes.add(name); } else { classes.delete(name); } },
                add(name) { classes.add(name); },
                remove(name) { classes.delete(name); },
                contains(name) { return classes.has(name); },
            },
        };
    }
    const item = element();
    const trigger = element();
    const panel = element();
    const panelLink = element();
    const outside = element();
    item.contains = target => [item, trigger, panel, panelLink].includes(target);
    item.querySelector = selector => selector === '.cz-navbar__menu' ? panel : null;
    trigger.closest = selector => selector === '.cz-navbar__item' ? item : null;
    const rootAttrs = { 'data-cz-rail-state': 'expanded', 'data-theme': 'light' };
    const root = {
        getAttribute: key => rootAttrs[key] ?? null,
        setAttribute: (key, value) => { rootAttrs[key] = value; },
    };
    document = {
        cookie: '',
        activeElement: trigger,
        documentElement: root,
        addEventListener(key, fn) {
            this.listeners ||= {};
            (this.listeners[key] ||= []).push(fn);
        },
        fire(key, event = {}) { (this.listeners?.[key] || []).forEach(fn => fn(event)); },
        querySelector: () => null,
        querySelectorAll: selector => selector === '[data-cz-navdrop]' ? [trigger] : [],
        getElementById: () => null,
    };
    const window = {
        addEventListener() {},
        matchMedia: () => ({ matches: false, addEventListener() {} }),
    };
    runInNewContext(read('assets/js/theme.js'), { document, window, clearTimeout, setTimeout });

    // Focus opens this CSS-driven menu without setting the JS .open class.
    item.fire('focusin', { target: trigger });
    assert.equal(item.classList.contains('open'), false);
    document.fire('keydown', { key: 'Escape' });
    assert.equal(trigger['aria-expanded'], 'false');
    assert.equal(item.classList.contains('is-hover-suppressed'), true);
    assert.equal(document.activeElement, trigger);

    // Moving focus within the menu and pointer movement must not undo dismissal.
    item.fire('focusout', { relatedTarget: panelLink });
    item.fire('pointerenter');
    item.fire('pointerleave');
    assert.equal(item.classList.contains('is-hover-suppressed'), true);

    // An explicit trigger activation reopens and clears suppression.
    trigger.fire('click', { preventDefault() {} });
    assert.equal(item.classList.contains('open'), true);
    assert.equal(trigger['aria-expanded'], 'true');
    assert.equal(item.classList.contains('is-hover-suppressed'), false);

    document.fire('keydown', { key: 'Escape' });
    assert.equal(item.classList.contains('is-hover-suppressed'), true);
    item.fire('focusout', { relatedTarget: outside });
    assert.equal(item.classList.contains('is-hover-suppressed'), false);
});

test('client topbar keeps exactly one H1 across core pages', () => {
    const app = read('views/client/layouts/app.blade.php');
    const topbar = read('views/client/layouts/partials/topbar.blade.php');
    assert.ok(app.includes('$czPageHasH1 = preg_match'));
    assert.ok(app.includes("yieldContent('content')"));
    assert.match(topbar, /@if\(\$czPageHasH1 \?\? false\)[\s\S]*?<div class="cz-topbar__title">[\s\S]*?@else[\s\S]*?<h1 class="cz-topbar__title">/);
});

test('blocked cookies do not disable navigation init or the dark toggle', () => {
    function element() {
        const events = {};
        return {
            addEventListener: (key, fn) => { events[key] = fn; },
            fire: (key, event = {}) => events[key](event),
            setAttribute(key, value) { this[key] = value; },
            getAttribute(key) { return this[key]; },
            contains(target) { return target === this; },
            focus() { document.activeElement = this; },
            classList: { toggle() {}, add() {}, remove() {} },
        };
    }
    const burger = Object.assign(element(), { 'aria-controls': 'mobile' });
    const mobile = Object.assign(element(), { hidden: true, style: { setProperty() {} } });
    const toggle = element();
    const header = {
        ...element(),
        getBoundingClientRect: () => ({ bottom: 110 }),
        querySelector: key => ({
            '.main-nav__hamburger': burger, '.main-nav__mobile-menu': mobile, '.dark-toggle': toggle,
        })[key],
        querySelectorAll: () => [],
    };
    const document = {
        ...element(), documentElement: element(),
        querySelector: () => header,
        getElementById: () => element(),
    };
    Object.defineProperty(document, 'cookie', {
        get() { throw new Error('cookie access blocked'); },
        set() { throw new Error('cookie access blocked'); },
    });
    assert.doesNotThrow(() => runInNewContext(script, { document, window: element(), clearTimeout, setTimeout }));
    burger.fire('click');
    assert.equal(mobile.hidden, false);
    assert.equal(burger['aria-expanded'], 'true');
    document.fire('keydown', { key: 'Escape' });
    assert.equal(mobile.hidden, true);
    assert.equal(document.activeElement, burger);
    assert.equal(document.documentElement['data-theme'], 'light');
    toggle.fire('click');
    assert.equal(document.documentElement['data-theme'], 'dark');
    toggle.fire('click');
    assert.equal(document.documentElement['data-theme'], 'light');
});

test('focus returning to the hamburger keeps the mobile panel open for its click', () => {
    function element() {
        const events = {};
        return {
            addEventListener: (key, fn) => { events[key] = fn; },
            fire: (key, event = {}) => events[key](event),
            setAttribute(key, value) { this[key] = value; },
            getAttribute(key) { return this[key]; },
            contains(target) { return target === this; },
            focus() { document.activeElement = this; },
            classList: { toggle() {}, add() {}, remove() {} },
        };
    }
    const burger = Object.assign(element(), { 'aria-controls': 'mobile' });
    const mobile = Object.assign(element(), { hidden: true, style: { setProperty() {} } });
    const header = {
        ...element(),
        getBoundingClientRect: () => ({ bottom: 110 }),
        querySelector: key => ({
            '.main-nav__hamburger': burger, '.main-nav__mobile-menu': mobile, '.dark-toggle': null,
        })[key],
        querySelectorAll: () => [],
    };
    const document = {
        ...element(), cookie: '', documentElement: element(),
        querySelector: () => header,
        getElementById: () => element(),
    };
    runInNewContext(script, { document, window: element(), clearTimeout, setTimeout });
    burger.fire('click');
    assert.equal(mobile.hidden, false);
    document.fire('focusin', { target: mobile });
    assert.equal(mobile.hidden, false);
    document.fire('focusin', { target: burger });
    assert.equal(mobile.hidden, false);
    burger.fire('click');
    assert.equal(mobile.hidden, true);
    burger.fire('click');
    assert.equal(mobile.hidden, false);
    document.fire('focusin', { target: element() });
    assert.equal(mobile.hidden, true);
});

test('contact and newsletter labels reference per-instance fields', () => {
    const forms = widget.slice(widget.indexOf("@elseif($type === 'contact-form')"));
    const labels = [...forms.matchAll(/<label for="([^"]+)"/g)].map(m => m[1]);
    assert.equal(labels.length, 7);
    for (const label of labels) {
        assert.match(label, /^{{ \$(formId|emailId) }}/);
        assert.equal(forms.split(`id="${label}"`).length, 2);
    }
});

test('asset versions come from the theme manifest instead of hardcoded strings', () => {
    const manifest = JSON.parse(read('theme.json'));
    assert.match(manifest.asset_version, /^\d+\.\d+\.\d+$/);
    for (const file of [
        'views/sections/styles.blade.php',
        'views/welcome.blade.php',
        'views/client/layouts/app.blade.php',
        'views/client/auth/split.blade.php',
        'views/cloudzy-preview/layout.blade.php',
        'views/cloudzy-preview/website.blade.php',
    ]) {
        const source = read(file);
        assert.ok(source.includes('theme.json'), `${file} must read theme.json`);
        assert.doesNotMatch(source, /\?v=\d+\.\d+\.\d+/, `${file} must not hardcode an asset version`);
        assert.doesNotMatch(source, /Theme::assetVersion\(/, `${file} must not require Theme::assetVersion`);
    }
});

test('welcome and the client shell expose a skip link and a main landmark', () => {
    const welcome = read('views/welcome.blade.php');
    const app = read('views/client/layouts/app.blade.php');
    const pageContent = read('views/client/layouts/partials/page-content.blade.php');
    assert.match(welcome, /<a class="cz-skip-link" href="#main-content">/);
    assert.match(welcome, /<main id="main-content">[\s\S]*<\/main>\s*@include\('sections\.footer'/);
    assert.match(app, /<body class="cz-client">\s*<a class="cz-skip-link" href="#main-content">/);
    assert.doesNotMatch(app, /<div class="pn-main">/);
    assert.match(pageContent, /<main class="pn-main" id="main-content">[\s\S]*<\/main>/);
    assert.match(clientCss, /\.cz-skip-link\s*\{[^}]*position:\s*absolute;/);
    assert.match(clientCss, /\.cz-skip-link:focus\s*\{[^}]*top:/);
});

test('client navigation marks every active element with aria-current', () => {
    for (const [name, source] of [
        ['sidebar', sidebarPartial],
        ['navbar', navbarPartial],
        ['context', contextPartial],
    ]) {
        const active = (source.match(/is-active/g) || []).length;
        const current = (source.match(/aria-current="page"/g) || []).length;
        assert.ok(active >= 1, `${name} should carry active states`);
        assert.equal(current, active, `${name} must pair every is-active with aria-current`);
    }
});

test('navbar and topbar dropdowns pair aria-controls with panel ids', () => {
    const controls = [...navbarPartial.matchAll(/data-cz-navdrop aria-expanded="false" aria-controls="([^"]+)"/g)].map(m => m[1]);
    assert.deepEqual(controls, [
        'cz-navbar-menu-services', 'cz-navbar-menu-domains', 'cz-navbar-menu-billing',
        'cz-navbar-menu-support', 'cz-navbar-menu-account',
    ]);
    for (const id of controls) {
        assert.equal(navbarPartial.split(`id="${id}"`).length, 2, id);
    }
    assert.ok(navbarPartial.includes('data-cz-dropdown aria-haspopup="true" aria-expanded="false" aria-controls="cz-navbar-user-menu"'));
    assert.ok(navbarPartial.includes('id="cz-navbar-user-menu"'));
    assert.ok(topbarPartial.includes('data-cz-dropdown aria-haspopup="true" aria-expanded="false" aria-controls="cz-topbar-user-menu"'));
    assert.ok(topbarPartial.includes('id="cz-topbar-user-menu"'));
    assert.ok(topbarPartial.includes('aria-controls="cz-sidebar"'));
    assert.ok(sidebarPartial.includes('id="cz-sidebar"'));
});

test('public dark toggle renders initial aria-pressed from the theme cookie', () => {
    const navView = read('views/sections/navigation.blade.php');
    assert.ok(navView.includes("aria-pressed=\"{{ request()->cookie('pnlcs_theme') === 'dark' ? 'true' : 'false' }}\""));
});

test('client dropdown dismissal guards beat :hover and :focus-within', () => {
    assert.match(clientCss, /\.cz-sidebar__actions \.pn-nav-item\.is-hover-suppressed:hover \.pn-dropdown\s*\{\s*display: none;\s*\}/);
    assert.match(clientCss, /\.cz-topbar__actions \.pn-nav-item\.is-hover-suppressed:hover \.pn-dropdown,\s*\n\.cz-topbar__actions \.pn-nav-item\.is-hover-suppressed:focus-within \.pn-dropdown\s*\{\s*display: none;\s*\}/);
    assert.match(clientCss, /\.cz-navbar__item\.is-hover-suppressed:hover \.cz-navbar__menu,\s*\n\s*\.cz-navbar__item\.is-hover-suppressed:focus-within \.cz-navbar__menu\s*\{\s*display: none;\s*\}/);
    // theme.js owns the flag and returns focus to the dismissed trigger on Escape.
    const themeJs = read('assets/js/theme.js');
    assert.ok(themeJs.includes('is-hover-suppressed'));
    assert.ok(themeJs.includes('state.trigger.focus({ preventScroll: true })'));
});

test('client nav focus rings and reduced-motion coverage exist', () => {
    assert.match(clientCss, /\.cz-nav__link:focus-visible,\s*\n\.cz-navbar__link:focus-visible,\s*\n\.cz-topbar__action:focus-visible,\s*\n\.cz-context__link:focus-visible/);
    assert.match(clientCss, /@media \(prefers-reduced-motion: reduce\)[\s\S]*\.cz-context__link,\s*\n\s*\.cz-skip-link \{ transition: none !important; \}/);
});
