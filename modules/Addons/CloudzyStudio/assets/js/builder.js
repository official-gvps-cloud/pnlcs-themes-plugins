/*
 * Cloudzy Studio — Style Builder behaviour.
 *
 * The PHP engine (Support\Style) is the single generator. This script only:
 *   - collects the Quick inputs and asks the server to derive the token set,
 *   - applies the result to the variable editor and the live preview iframe
 *     (postMessage; the preview page sets CSS custom properties directly),
 *   - toggles scheme/device/page for the preview,
 *   - and on submit disables override fields that merely repeat the
 *     generated value, so only real exceptions are stored.
 * Without JavaScript the form still saves everything natively.
 */
(function () {
    'use strict';

    var form = document.getElementById('cza-style-form');
    if (!form) { return; }

    var previewFrame = form.querySelector('[data-cz-preview-frame]');
    var previewBox = form.querySelector('[data-cz-preview]');
    var previewUrl = form.querySelector('[data-cz-preview-url]');
    var debounceTimer = null;
    var scheme = 'light';
    var lastGenerated = null;
    // Each derivation tags its request; a late response from an older
    // request (slow or serialized server) is dropped instead of posting a
    // stale token set over a fresh one.
    var requestSeq = 0;

    function collectInputs() {
        var inputs = {};
        form.querySelectorAll('input[name^="inputs["], select[name^="inputs["]').forEach(function (field) {
            var match = field.name.match(/^inputs\[([^\]]+)\]$/);
            if (match) { inputs[match[1]] = field.value; }
        });
        return inputs;
    }

    function collectPreset() {
        var checked = form.querySelector('input[name="preset"]:checked');
        return checked ? checked.value : 'clearwater';
    }

    function iframeWindow() {
        return previewFrame && previewFrame.contentWindow ? previewFrame.contentWindow : null;
    }

    // Apply the fetched tokens to the live preview: the base set is exactly
    // what the server derived for the CURRENT inputs, plus any variable
    // exception the admin has typed. Stateless on purpose — a handler always
    // posts the data IT fetched, so two interleaved chains can never post a
    // stale set over a fresh one.
    function postTokens(base) {
        var win = iframeWindow();
        if (!win || !base || !base.light) { return; }
        var tokens = { light: {}, dark: {} };
        ['light', 'dark'].forEach(function (mode) {
            Object.keys(base[mode] || {}).forEach(function (key) {
                tokens[mode][key] = base[mode][key];
            });
        });
        form.querySelectorAll('[data-cz-token-input]').forEach(function (field) {
            var container = field.closest('[data-cz-var]');
            if (!container) { return; }
            var key = container.getAttribute('data-token');
            var mode = container.getAttribute('data-scheme');
            if (tokens[mode] && field.value !== container.getAttribute('data-generated')) {
                tokens[mode][key] = field.value;
            }
        });
        win.postMessage({ type: 'cloudzy-style', tokens: tokens, theme: scheme }, window.location.origin);
    }

    function pushToPreview() {
        postTokens(lastGenerated);
    }

    function refreshGenerated() {
        var seq = ++requestSeq;
        var payload = new FormData();
        payload.append('preset', collectPreset());
        var inputs = collectInputs();
        Object.keys(inputs).forEach(function (key) { payload.append('inputs[' + key + ']', inputs[key]); });
        var url = form.getAttribute('data-tokens-url') || '';

        return fetch(url, {
            method: 'POST',
            body: payload,
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token() },
            credentials: 'same-origin',
        })
            .then(function (response) { return response.ok ? response.json() : null; })
            .then(function (data) {
                if (!data || !data.light || seq !== requestSeq) { return; }
                lastGenerated = data;
                applyGenerated(data);
                postTokens(data);
            })
            .catch(function () { /* keep the last good values */ });
    }

    function token() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    function applyGenerated(data) {
        form.querySelectorAll('[data-cz-var]').forEach(function (container) {
            var key = container.getAttribute('data-token');
            var mode = container.getAttribute('data-scheme');
            var generated = (data[mode] || {})[key];
            if (generated === undefined) { return; }
            var field = container.querySelector('[data-cz-token-input]');
            if (!field) { return; }
            // A token row is an override only when the admin typed into it
            // (data-dirty) — never because its value differs from the newly
            // generated one: at this moment every pre-existing value differs
            // from the fresh derivation, and treating that as "dirty" would
            // post the whole OLD palette as if it were hand-tuned.
            var dirty = field.dataset.dirty === '1';
            if (!dirty) {
                field.value = generated;
            }
            container.setAttribute('data-generated', generated);
            container.classList.toggle('is-modified', field.value !== generated);
            var picker = container.querySelector('input[type="color"]');
            if (picker && /^#[0-9a-f]{6}$/i.test(field.value)) { picker.value = field.value; }
        });
    }

    function scheduleRefresh() {
        if (debounceTimer) { window.clearTimeout(debounceTimer); }
        debounceTimer = window.setTimeout(refreshGenerated, 200);
    }

    /* Quick inputs and preset changes drive the engine. */
    form.querySelectorAll('[data-cz-quick-input], input[type="radio"][data-cz-preset]').forEach(function (field) {
        field.addEventListener('change', function () {
            // A preset refills the Quick inputs with its own values before
            // the engine call, so what the admin sees is what is derived.
            if (field.matches('[data-cz-preset]')) {
                var presetValues = JSON.parse(field.getAttribute('data-preset-inputs') || 'null');
                if (presetValues) {
                    Object.keys(presetValues).forEach(function (key) {
                        var input = form.querySelector('input[name="inputs[' + key + ']"], select[name="inputs[' + key + ']"]');
                        if (input) {
                            input.value = presetValues[key];
                            if (input.type === 'range' || input.type === 'number') { input.value = presetValues[key]; }
                        }
                    });
                }
            }
            scheduleRefresh();
        });
        if (field.matches('input[type="text"]')) {
            field.addEventListener('input', scheduleRefresh);
        }
    });

    /* Colour pickers mirror their text field. Escape CSS.escape-style for
       attribute selectors that contain [ and ] (inputs[primary], …). */
    form.querySelectorAll('[data-cz-color-for]').forEach(function (picker) {
        picker.addEventListener('input', function () {
            var name = picker.getAttribute('data-cz-color-for') || '';
            var escaped = name.replace(/\\/g, '\\\\').replace(/"/g, '\\"').replace(/\[/g, '\\[').replace(/\]/g, '\\]');
            var target = form.querySelector('input[name="' + escaped + '"]');
            if (!target) { return; }
            target.value = picker.value;
            target.dispatchEvent(new Event('input', { bubbles: true }));
            target.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    /* Token editors: mark dirty state; pickers mirror them below. */
    form.querySelectorAll('[data-cz-token-input]').forEach(function (field) {
        field.addEventListener('input', function () {
            var container = field.closest('[data-cz-var]');
            if (!container) { return; }
            var generated = container.getAttribute('data-generated');
            if (field.value === generated) { delete field.dataset.dirty; } else { field.dataset.dirty = '1'; }
            container.classList.toggle('is-modified', field.value !== generated);
            schedulePreviewPush();
        });
    });
    form.querySelectorAll('[data-cz-var] input[type="color"]').forEach(function (picker) {
        picker.addEventListener('input', function () {
            var container = picker.closest('[data-cz-var]');
            if (!container) { return; }
            var field = container.querySelector('[data-cz-token-input]');
            if (field) {
                field.value = picker.value;
                field.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });
    });

    /* Reset one variable to its generated value. */
    form.querySelectorAll('[data-cz-var-reset]').forEach(function (button) {
        button.addEventListener('click', function () {
            var container = button.closest('[data-cz-var]');
            if (!container) { return; }
            var field = container.querySelector('[data-cz-token-input]');
            if (!field) { return; }
            field.value = container.getAttribute('data-generated');
            delete field.dataset.dirty;
            container.classList.remove('is-modified');
            var picker = container.querySelector('input[type="color"]');
            if (picker && /^#[0-9a-f]{6}$/i.test(field.value)) { picker.value = field.value; }
            schedulePreviewPush();
        });
    });

    /* Scheme toggle: variable panel + preview scheme. */
    document.querySelectorAll('[data-cz-scheme-toggle]').forEach(function (group) {
        group.querySelectorAll('button[data-scheme]').forEach(function (button) {
            button.addEventListener('click', function () {
                scheme = button.getAttribute('data-scheme');
                document.querySelectorAll('[data-cz-scheme-toggle]').forEach(function (otherGroup) {
                    otherGroup.querySelectorAll('button[data-scheme]').forEach(function (other) {
                        other.classList.toggle('is-active', other.getAttribute('data-scheme') === scheme);
                    });
                });
                form.querySelectorAll('[data-cz-vars-scheme]').forEach(function (panel) {
                    panel.hidden = panel.getAttribute('data-cz-vars-scheme') !== scheme;
                });
                pushToPreview();
            });
        });
    });

    /* Device toggle. */
    var deviceToggle = form.querySelector('[data-cz-device-toggle]');
    if (deviceToggle) {
        deviceToggle.querySelectorAll('button[data-device]').forEach(function (button) {
            button.addEventListener('click', function () {
                var device = button.getAttribute('data-device');
                deviceToggle.querySelectorAll('button').forEach(function (other) {
                    other.classList.toggle('is-active', other === button);
                });
                if (previewBox) { previewBox.setAttribute('data-device', device); }
                previewBox.classList.toggle('cza-preview--mobile', device === 'mobile');
            });
        });
    }

    /* Page buttons: switch the preview route, then push the live style. */
    var pages = form.querySelector('[data-cz-preview-pages]');
    if (pages) {
        pages.querySelectorAll('button[data-page]').forEach(function (button) {
            button.addEventListener('click', function () {
                pages.querySelectorAll('button').forEach(function (other) {
                    other.classList.toggle('is-active', other === button);
                });
                var url = button.getAttribute('data-page') === 'dashboard'
                    ? pages.getAttribute('data-base-url')
                    : pages.getAttribute('data-base-url').replace(/\/dashboard$/, '/' + button.getAttribute('data-page'));
                if (previewUrl) { previewUrl.textContent = url; }
                if (previewFrame) {
                    previewFrame.src = url;
                    previewFrame.addEventListener('load', function () {
                        pushToPreview();
                        pushLayout();
                    }, { once: true });
                }
            });
        });
    }

    /* Layout toolbar: push navigation/shell changes to the preview without
       a reload. The preview receiver maps these onto the same data-cz-*
       attributes the real client layout renders server-side. */
    function collectLayout() {
        var layout = {};
        form.querySelectorAll('[name^="layout["]').forEach(function (field) {
            var match = field.name.match(/^layout\[([^\]]+)\]$/);
            if (!match) { return; }
            var key = match[1];
            // Checkbox + hidden 0 share a name; the checkbox is the control.
            if (field.type === 'checkbox') {
                layout[key] = field.checked;
            } else if (field.tagName === 'SELECT' || field.type === 'hidden') {
                if (layout[key] === undefined || field.tagName === 'SELECT') {
                    layout[key] = field.value;
                }
            }
        });
        // Normalise the boolean-ish hidden/checkbox pairs to real booleans.
        ['rail', 'condensed', 'sticky', 'boxed'].forEach(function (key) {
            var cb = form.querySelector('input[type="checkbox"][name="layout[' + key + ']"]');
            if (cb) { layout[key] = cb.checked; }
        });
        return layout;
    }

    function pushLayout() {
        var win = iframeWindow();
        if (!win) { return; }
        win.postMessage({ type: 'cloudzy-layout', layout: collectLayout() }, window.location.origin);
    }

    form.addEventListener('change', function (event) {
        var target = event.target;
        if (target && target.name && target.name.indexOf('layout[') === 0) {
            pushLayout();
        }
    });

    /* Submit: only real exceptions are stored as overrides. */
    form.addEventListener('submit', function () {
        form.querySelectorAll('[data-cz-token-input]').forEach(function (field) {
            var container = field.closest('[data-cz-var]');
            if (!container) { return; }
            field.disabled = field.value === container.getAttribute('data-generated');
        });
    });
    window.addEventListener('pageshow', function () {
        form.querySelectorAll('[data-cz-token-input]').forEach(function (field) { field.disabled = false; });
    });

    /* Reset forms ask before they act. */
    document.querySelectorAll('form[data-cz-confirm]').forEach(function (resetForm) {
        resetForm.addEventListener('submit', function (event) {
            if (!window.confirm(resetForm.getAttribute('data-cz-confirm'))) {
                event.preventDefault();
            }
        });
    });

    var scheduledPush = null;
    function schedulePreviewPush() {
        if (scheduledPush) { window.clearTimeout(scheduledPush); }
        scheduledPush = window.setTimeout(pushToPreview, 120);
    }

    /* First generated set: seed from the server-rendered data attributes. */
    lastGenerated = { light: {}, dark: {} };
    form.querySelectorAll('[data-cz-var]').forEach(function (container) {
        var mode = container.getAttribute('data-scheme');
        lastGenerated[mode][container.getAttribute('data-token')] = container.getAttribute('data-generated');
    });

    /* The tokens endpoint URL is rendered by the view. */
    var tokensUrlInput = document.getElementById('cza-tokens-url');
    if (tokensUrlInput) {
        form.setAttribute('data-tokens-url', tokensUrlInput.value);
    }
})();

/* ── Website tab ──────────────────────────────────────────────────────── */
(function () {
    'use strict';

    var list = document.querySelector('[data-cz-sections-list]');
    if (!list) { return; }

    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    function post(url, payload) {
        var body = new URLSearchParams();
        Object.keys(payload || {}).forEach(function (key) { body.append(key, payload[key]); });
        return fetch(url, {
            method: 'POST',
            body: payload instanceof FormData ? payload : body,
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            credentials: 'same-origin',
        }).then(function (response) { return response.json().catch(function () { return {}; }); });
    }

    function refreshHomepage() {
        document.querySelectorAll('[data-cz-website-preview] iframe').forEach(function (frame) {
            frame.src = frame.src;
        });
    }

    /* Enable/disable a section */
    list.querySelectorAll('[data-cz-section-enable]').forEach(function (checkbox) {
        checkbox.addEventListener('change', function () {
            var row = checkbox.closest('[data-cz-section-row]');
            var slug = row ? row.getAttribute('data-slug') : '';
            post('/admin/cloudzy/website/sections/' + slug, { is_enabled: checkbox.checked ? 1 : 0 })
                .then(function () {
                    if (row) { row.classList.toggle('is-disabled', !checkbox.checked); }
                    refreshHomepage();
                });
        });
    });

    /* Drag to reorder */
    var dragging = null;
    list.querySelectorAll('[data-cz-section-row]').forEach(function (row) {
        row.setAttribute('draggable', 'true');
        row.addEventListener('dragstart', function () { dragging = row; row.style.opacity = '0.5'; });
        row.addEventListener('dragend', function () {
            row.style.opacity = '';
            var slugs = [];
            list.querySelectorAll('[data-cz-section-row]').forEach(function (r) { slugs.push(r.getAttribute('data-slug')); });
            post('/admin/cloudzy/website/sections/reorder', { order: slugs }).then(refreshHomepage);
        });
        row.addEventListener('dragover', function (event) {
            event.preventDefault();
            if (!dragging || dragging === row) { return; }
            var rect = row.getBoundingClientRect();
            var before = (event.clientY - rect.top) < rect.height / 2;
            list.insertBefore(dragging, before ? row : row.nextSibling);
        });
    });

    /* Content editor */
    var mount = document.querySelector('[data-cz-content-mount]');
    var template = document.getElementById('cza-content-template');
    var openSlug = null;

    function addRow(key, value, type) {
        if (!template || !mount) { return; }
        var clone = template.content.querySelector('[data-cz-content-row]').cloneNode(true);
        clone.querySelector('[data-cz-content-key]').value = key || '';
        clone.querySelector('[data-cz-content-value]').value = value || '';
        clone.querySelector('[data-cz-content-type]').value = type || 'text';
        var remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'cza-btn cza-btn--danger cza-btn--sm';
        remove.textContent = '×';
        remove.setAttribute('aria-label', 'Remove field');
        remove.addEventListener('click', function () { clone.remove(); });
        clone.appendChild(remove);
        mount.querySelector('[data-cz-content-fields]').appendChild(clone);
    }

    if (template && mount) {
        list.querySelectorAll('[data-cz-section-edit]').forEach(function (button) {
            button.addEventListener('click', function () {
                var slug = button.getAttribute('data-slug');
                var title = button.getAttribute('data-title') || slug;
                if (openSlug === slug) { mount.innerHTML = ''; openSlug = null; return; }
                openSlug = slug;
                mount.innerHTML = '';
                var card = template.content.querySelector('[data-cz-content-card]').cloneNode(true);
                card.querySelector('[data-cz-content-title]').textContent = 'Content — ' + title + ' (' + slug + ')';
                var fields = card.querySelector('[data-cz-content-fields]');
                fields.innerHTML = '';
                fetch('/admin/cloudzy/website/sections/' + slug + '/content', {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                })
                    .then(function (response) { return response.json(); })
                    .then(function (data) {
                        var rows = (data.content || []);
                        if (rows.length === 0) { addRow('', '', 'text'); }
                        rows.forEach(function (row) { addRow(row.content_key, row.content_value, row.content_type || 'text'); });
                    });
                card.querySelector('[data-cz-content-add]').addEventListener('click', function () { addRow('', '', 'text'); });
                card.querySelector('[data-cz-content-close]').addEventListener('click', function () { mount.innerHTML = ''; openSlug = null; });
                card.querySelector('[data-cz-content-save]').addEventListener('click', function () {
                    var payload = new FormData();
                    var index = 0;
                    card.querySelectorAll('[data-cz-content-row]').forEach(function (rowEl) {
                        var key = rowEl.querySelector('[data-cz-content-key]').value.trim();
                        if (key === '') { return; }
                        payload.append('content[' + index + '][key]', key);
                        payload.append('content[' + index + '][value]', rowEl.querySelector('[data-cz-content-value]').value);
                        payload.append('content[' + index + '][type]', rowEl.querySelector('[data-cz-content-type]').value);
                        index++;
                    });
                    payload.append('content', '1'); // array marker for validation
                    if (index === 0) { payload.delete('content'); }
                    fetch('/admin/cloudzy/website/sections/' + slug + '/content', {
                        method: 'POST',
                        body: payload,
                        headers: { 'X-CSRF-TOKEN': csrf },
                        credentials: 'same-origin',
                    }).then(function () { refreshHomepage(); });
                });
                mount.appendChild(card);
            });
        });
    }
})();

