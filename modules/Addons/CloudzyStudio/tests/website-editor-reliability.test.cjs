const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');

const repoRoot = path.resolve(__dirname, '..', '..', '..', '..');
const motionSource = fs.readFileSync(path.join(repoRoot, 'themes', 'cloudzy', 'assets', 'js', 'website-motion.js'), 'utf8');
const previewSource = fs.readFileSync(path.join(repoRoot, 'themes', 'cloudzy', 'views', 'cloudzy-preview', 'website.blade.php'), 'utf8');
const tourSource = fs.readFileSync(path.join(__dirname, '..', 'assets', 'js', 'page-builder-tour.js'), 'utf8');
const styleBuilderSource = fs.readFileSync(path.join(__dirname, '..', 'assets', 'js', 'builder.js'), 'utf8');
const styleControllerSource = fs.readFileSync(path.join(__dirname, '..', 'Http', 'Controllers', 'StyleController.php'), 'utf8');
const stylePreviewSource = fs.readFileSync(path.join(repoRoot, 'themes', 'cloudzy', 'views', 'cloudzy-preview', 'layout.blade.php'), 'utf8');
const websiteControllerSource = fs.readFileSync(path.join(__dirname, '..', 'Http', 'Controllers', 'WebsiteController.php'), 'utf8');
const routesSource = fs.readFileSync(path.join(__dirname, '..', 'routes.php'), 'utf8');
const pageBuilderSource = fs.readFileSync(path.join(__dirname, '..', 'assets', 'js', 'page-builder.js'), 'utf8');
const websiteEditorViewSource = fs.readFileSync(path.join(__dirname, '..', 'resources', 'views', 'admin', 'website.blade.php'), 'utf8');

function classes() {
    const values = new Set();
    return {
        add(value) { values.add(value); },
        remove(value) { values.delete(value); },
        contains(value) { return values.has(value); },
        toggle(value, force) {
            if (force === undefined ? !values.has(value) : force) { values.add(value); return true; }
            values.delete(value); return false;
        }
    };
}

function motionElement(motion, attrs = {}, children = []) {
    return {
        style: {}, children, classList: classes(),
        getAttribute(name) {
            if (name === 'data-czw-motion') { return motion; }
            return Object.prototype.hasOwnProperty.call(attrs, name) ? attrs[name] : null;
        }
    };
}

function runMotion(elements, options = {}) {
    const rootClasses = classes();
    const document = {
        documentElement: { classList: rootClasses },
        querySelectorAll() { return elements; }
    };
    const observerLog = { observed: [], options: null, disconnected: false };
    const window = {
        matchMedia: () => ({
            matches: !!options.reduced,
            addEventListener: options.onMotionChange
                ? (name, listener) => { options.onMotionChange.listener = listener; }
                : undefined
        })
    };
    if (!options.noObserver) {
        window.IntersectionObserver = class {
            constructor(callback, observerOptions) { observerLog.callback = callback; observerLog.options = observerOptions; }
            observe(element) { observerLog.observed.push(element); }
            unobserve() {}
            disconnect() { observerLog.disconnected = true; }
        };
    }
    vm.runInNewContext(motionSource, { document, window, IntersectionObserver: window.IntersectionObserver });
    return { rootClasses, observerLog };
}

test('live Style preview sanitizes tokens and accepts messages only from its parent', () => {
    assert.match(styleBuilderSource, /data-preview-tokens-url/);
    assert.match(styleControllerSource, /sanitizeDraftSchemes/);
    assert.match(stylePreviewSource, /event\.source !== window\.parent/);
});

test('revision preview uses a session draft and a read-only iframe modal', () => {
    assert.ok(routesSource.includes("website/revisions/{id}/preview"));
    assert.match(websiteControllerSource, /public function previewRevision/);
    assert.match(websiteControllerSource, /Draft::put\(\$row\['document'\]\)/);
    assert.match(websiteEditorViewSource, /data-cz-revision-preview-frame/);
    assert.match(pageBuilderSource, /Delete this saved revision\? This cannot be undone\./);
});

test('canvas preview loads the existing motion observer', () => {
    assert.match(previewSource, /\/js\/website-motion\.js/);
});

test('motion observer bounds transition timing and reveals observed elements', () => {
    const staggerChild = motionElement('none');
    const element = motionElement('stagger', {
        'data-czw-motion-duration': '9000',
        'data-czw-motion-delay': '6000'
    }, [staggerChild]);
    const none = motionElement('none');
    const { rootClasses, observerLog } = runMotion([element, none]);

    assert.deepEqual(observerLog.observed, [element]);
    assert.equal(rootClasses.contains('cz-motion-on'), true);
    assert.equal(element.style.transitionDuration, '1200ms');
    assert.equal(element.style.transitionDelay, '600ms');
    assert.equal(staggerChild.style.transitionDuration, '1200ms');
    assert.equal(staggerChild.style.transitionDelay, '600ms');

    observerLog.callback([{ isIntersecting: true, target: element }]);
    assert.equal(element.classList.contains('is-in'), true);
});

test('reduced motion and missing IntersectionObserver leave content visible', () => {
    const reducedElement = motionElement('rise');
    const reduced = runMotion([reducedElement], { reduced: true });
    assert.equal(reduced.rootClasses.contains('cz-motion-on'), false);
    assert.equal(reduced.observerLog.observed.length, 0);

    const unsupportedElement = motionElement('fade');
    const unsupported = runMotion([unsupportedElement], { noObserver: true });
    assert.equal(unsupported.rootClasses.contains('cz-motion-on'), false);
});

function fakeElement(rect = { left: 10, top: 20, right: 110, bottom: 60, width: 100, height: 40 }) {
    const listeners = {};
    const attributes = {};
    return {
        hidden: true, textContent: '', classList: classes(), children: [], style: {}, rect, scrollOptions: null,
        addEventListener(name, callback) { listeners[name] = callback; },
        click() { if (listeners.click) { listeners.click({}); } },
        focus() { this.focused = true; },
        scrollIntoView(options) { this.scrollOptions = options; },
        getBoundingClientRect() { return this.rect; },
        getAttribute(name) { return Object.prototype.hasOwnProperty.call(attributes, name) ? attributes[name] : null; },
        setAttribute(name, value) { attributes[name] = String(value); },
        removeAttribute(name) { delete attributes[name]; },
        dispatch(name, event) { if (listeners[name]) { listeners[name](event); } }
    };
}

test('first-run tour advances and can be skipped without repeating', () => {
    const tour = fakeElement();
    const step = fakeElement();
    const title = fakeElement();
    const description = fakeElement();
    const next = fakeElement();
    const skip = fakeElement();
    const spotlight = fakeElement();
    const connector = fakeElement();
    const connectorPath = fakeElement();
    const card = fakeElement({ left: 300, top: 400, right: 740, bottom: 593, width: 440, height: 193 });
    const controls = {
        '[data-cz-tour]': tour,
        '[data-cz-tour-spotlight]': spotlight,
        '[data-cz-tour-connector]': connector,
        '[data-cz-tour-connector-path]': connectorPath,
        '[data-cz-tour-card]': card,
        '[data-cz-tour-step]': step,
        '[data-cz-tour-title]': title,
        '[data-cz-tour-description]': description,
        '[data-cz-tour-next]': next,
        '[data-cz-tour-skip]': skip
    };
    const targets = new Map();
    tour.querySelector = (selector) => controls[selector] || null;
    const selectors = [
        '[data-cz-device-toggle]', '[data-cz-preview-toggle]', '[data-cz-panel="templates"]',
        '[data-cz-canvas-wrap]', '[data-cz-save]'
    ];
    selectors.forEach((selector) => targets.set(selector, fakeElement()));
    const root = { querySelector(selector) { return controls[selector] || targets.get(selector) || null; } };
    const store = new Map();
    const windowListeners = {};
    const returnFocus = fakeElement();
    const document = { activeElement: returnFocus, getElementById(id) { return id === 'cza-page-builder' ? root : null; } };
    const window = {
        innerWidth: 800,
        innerHeight: 600,
        addEventListener(name, callback) { windowListeners[name] = callback; },
        localStorage: { getItem(key) { return store.get(key) || null; }, setItem(key, value) { store.set(key, value); } }
    };
    const deviceTarget = targets.get('[data-cz-device-toggle]');
    deviceTarget.setAttribute('aria-describedby', 'existing-description');
    const hiddenTemplateTarget = targets.get('[data-cz-panel="templates"]');
    hiddenTemplateTarget.rect.width = 0;
    hiddenTemplateTarget.rect.height = 0;

    vm.runInNewContext(tourSource, { document, window });
    assert.equal(tour.hidden, false);
    assert.equal(title.textContent, 'Check every screen size');
    assert.equal(skip.focused, true);
    assert.equal(deviceTarget.classList.contains('cza-tour-target'), true);
    assert.equal(deviceTarget.getAttribute('aria-describedby'), 'existing-description cza-tour-title cza-tour-description');
    assert.equal(deviceTarget.scrollOptions.block, 'nearest');
    assert.equal(deviceTarget.scrollOptions.inline, 'nearest');
    assert.equal(deviceTarget.scrollOptions.behavior, 'auto');
    assert.equal(spotlight.hidden, false);
    assert.equal(spotlight.style.left, '4px');
    assert.equal(spotlight.style.top, '14px');
    assert.equal(spotlight.style.width, '112px');
    assert.equal(connector.getAttribute('hidden'), null);
    assert.equal(connectorPath.getAttribute('d'), 'M 300 416 L 60 40');

    deviceTarget.rect = { left: 200, top: 120, right: 300, bottom: 160, width: 100, height: 40 };
    windowListeners.resize();
    assert.equal(spotlight.style.left, '194px');
    assert.equal(spotlight.style.top, '114px');

    next.click();
    assert.equal(deviceTarget.classList.contains('cza-tour-target'), false);
    assert.equal(deviceTarget.getAttribute('aria-describedby'), 'existing-description');
    assert.equal(title.textContent, 'Edit or preview');
    assert.equal(spotlight.hidden, false);
    next.click();
    assert.equal(title.textContent, 'Edit on the canvas');
    assert.equal(spotlight.hidden, false);
    skip.click();
    assert.equal(tour.hidden, true);
    assert.equal(spotlight.hidden, true);
    assert.equal(connector.getAttribute('hidden'), '');
    assert.equal(returnFocus.focused, true);
    assert.equal(store.get('cloudzy-studio.website-tour.v1'), '1');
});
