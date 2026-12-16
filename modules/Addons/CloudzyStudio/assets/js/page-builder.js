/*
 * Cloudzy Studio — Website builder (parent admin page).
 *
 * The editor is a three-pane builder:
 *   left    widget palette + structure outline,
 *   center  a live iframe canvas rendering the REAL page document in edit mode,
 *   right   inspector for the selected section / column / widget.
 *
 * The document is the single source of truth here. Structural changes are
 * posted to the draft endpoint, which returns a session-bound preview token;
 * the canvas iframe renders that draft server-side. Inline text edits update
 * the document without a reload (the iframe DOM already matches). Explicit
 * Save publishes to addon_settings; Reset / Re-seed work as before.
 *
 * Document shape:
 *   { schema, sections: [{ id, layout, padding, background, anchor, class,
 *                          columns: [{ width, widgets: [{ id, type, props }] }] }] }
 */
(function () {
    'use strict';

    var root = document.getElementById('cza-page-builder');
    if (!root) { return; }

    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    var saveUrl = root.getAttribute('data-save-url') || '';
    var resetUrl = root.getAttribute('data-reset-url') || '';
    var seedUrl = root.getAttribute('data-seed-url') || '';
    var draftUrl = root.getAttribute('data-draft-url') || '';
    var uploadUrl = root.getAttribute('data-upload-url') || '';

    var outlineEl = root.querySelector('[data-cz-outline]');
    var inspector = root.querySelector('[data-cz-inspector]');
    var inspectorTitle = root.querySelector('[data-cz-inspector-title]');
    var inspectorHint = root.querySelector('[data-cz-inspector-hint]');
    var inspectorFields = root.querySelector('[data-cz-inspector-fields]');
    var statusEl = root.querySelector('[data-cz-page-status]');
    var errorEl = root.querySelector('[data-cz-page-error]');
    var canvasFrame = root.querySelector('[data-cz-canvas-frame]');
    var canvasWrap = root.querySelector('[data-cz-canvas-wrap]');

    var LAYOUT_COLUMNS = { full: 1, half: 2, thirds: 3, quarters: 4 };
    var LAYOUT_SPANS = { full: [12], half: [6, 6], thirds: [4, 4, 4], quarters: [3, 3, 3, 3] };
    var WIDGET_LABELS = {
        heading: 'Heading', text: 'Text', button: 'Button', image: 'Image', spacer: 'Spacer',
        hero: 'Hero', features: 'Features', steps: 'Steps', faq: 'FAQ', cta: 'Call to action',
        'domain-search': 'Domain search', 'hosting-plans': 'Hosting plans', html: 'HTML',
    };

    function uid(prefix) { return (prefix || 'id') + '-' + Math.random().toString(36).slice(2, 9); }

    function parseDocument() {
        var node = document.getElementById('cza-page-document');
        try {
            var parsed = JSON.parse(node ? node.textContent : '{"schema":1,"sections":[]}');
            if (!parsed || !Array.isArray(parsed.sections)) { return { schema: 1, sections: [] }; }
            return parsed;
        } catch (e) {
            return { schema: 1, sections: [] };
        }
    }

    var doc = parseDocument();
    var savedJson = JSON.stringify(doc);
    var selected = null; // { kind: 'section'|'column'|'widget', sectionId, columnId?, widgetId? }
    var draftToken = null;
    var canvasReady = false;
    var reloadTimer = null;
    var history = [JSON.stringify(doc)];
    var historyIndex = 0;
    var inlineEditSession = null;

    /* ── small helpers ─────────────────────────────────────────────────── */

    function showError(message) {
        if (!errorEl) { return; }
        if (!message) { errorEl.hidden = true; errorEl.textContent = ''; return; }
        errorEl.hidden = false;
        errorEl.textContent = message;
    }

    function setStatus(text) { if (statusEl) { statusEl.textContent = text; } }

    function isDirty() { return JSON.stringify(doc) !== savedJson; }

    function markDirty() {
        setStatus(isDirty() ? 'Unsaved changes — Save to publish.' : 'All changes saved.');
        updateUndoButtons();
    }

    function ensureColumns(section) {
        var layout = LAYOUT_COLUMNS[section.layout] ? section.layout : 'full';
        section.layout = layout;
        var count = LAYOUT_COLUMNS[layout];
        var spans = LAYOUT_SPANS[layout] || [12];
        if (!Array.isArray(section.columns)) { section.columns = []; }
        while (section.columns.length < count) {
            section.columns.push({ width: spans[section.columns.length] || 12, widgets: [] });
        }
        if (section.columns.length > count) { section.columns = section.columns.slice(0, count); }
        section.columns.forEach(function (col, i) {
            if (!Array.isArray(col.widgets)) { col.widgets = []; }
            if (typeof col.width !== 'number') { col.width = spans[i] || 12; }
        });
    }

    function defaultProps(type) {
        switch (type) {
            case 'heading': return { text: 'Heading', level: '2', align: 'left' };
            case 'text': return { text: 'Write something…', align: 'left' };
            case 'button': return { label: 'Learn more', url: '#', style: 'primary', align: 'left' };
            case 'image': return { src: '', alt: '' };
            case 'spacer': return { size: 'md' };
            case 'hero': return { title: 'Your hosting, simplified', subtitle: '', button_label: 'Get started', button_url: '/client/register', align: 'center' };
            case 'features': return { title: 'Everything included', subtitle: '', items: [{ icon: 'ri-check-line', title: 'Feature', desc: '' }] };
            case 'steps': return { title: 'Get started', items: [{ title: 'Step one', desc: '' }] };
            case 'faq': return { title: 'FAQ', items: [{ question: 'Question?', answer: 'Answer.' }] };
            case 'cta': return { title: 'Ready to start?', subtitle: '', button_label: 'Sign up', button_url: '/client/register' };
            case 'domain-search': return { title: 'Find your domain', subtitle: '' };
            case 'hosting-plans': return { title: 'Hosting plans', subtitle: '' };
            case 'html': return { html: '<p></p>' };
            default: return {};
        }
    }

    function newSection() {
        return { id: uid('sec'), layout: 'full', padding: 'lg', background: 'default', anchor: '', class: '', columns: [{ width: 12, widgets: [] }] };
    }

    function newWidget(type) { return { id: uid('w'), type: type, props: defaultProps(type) }; }

    function colIndexFromId(columnId, section) {
        if (!columnId) { return 0; }
        var m = String(columnId).match(/-c(\d+)$/);
        if (m) { return parseInt(m[1], 10); }
        return 0;
    }

    function findSection(sectionId) {
        for (var i = 0; i < doc.sections.length; i++) {
            if (doc.sections[i].id === sectionId) { return { index: i, section: doc.sections[i] }; }
        }
        return null;
    }

    function findWidgetLocation(widgetId) {
        for (var s = 0; s < doc.sections.length; s++) {
            var section = doc.sections[s];
            ensureColumns(section);
            for (var c = 0; c < section.columns.length; c++) {
                var widgets = section.columns[c].widgets;
                for (var w = 0; w < widgets.length; w++) {
                    if (widgets[w].id === widgetId) {
                        return { s: s, c: c, w: w, section: section, column: section.columns[c], widget: widgets[w] };
                    }
                }
            }
        }
        return null;
    }

    function findColumnLocation(sectionId, columnId) {
        var found = findSection(sectionId);
        if (!found) { return null; }
        ensureColumns(found.section);
        var c = colIndexFromId(columnId, found.section);
        if (!found.section.columns[c]) { c = 0; }
        return { s: found.index, c: c, section: found.section, column: found.section.columns[c] };
    }

    /* ── history ───────────────────────────────────────────────────────── */

    function pushHistory() {
        var snap = JSON.stringify(doc);
        if (history[historyIndex] === snap) { return; }
        history = history.slice(0, historyIndex + 1);
        history.push(snap);
        if (history.length > 50) { history.shift(); }
        historyIndex = history.length - 1;
        updateUndoButtons();
    }

    function restoreFromHistory() {
        doc = parseDocument(); // reset guard
        doc = JSON.parse(history[historyIndex]);
        selected = null;
        renderAll();
        reloadCanvas();
        markDirty();
    }

    function undo() {
        if (historyIndex <= 0) { return; }
        historyIndex--;
        restoreFromHistory();
    }

    function redo() {
        if (historyIndex >= history.length - 1) { return; }
        historyIndex++;
        restoreFromHistory();
    }

    function updateUndoButtons() {
        var u = root.querySelector('[data-cz-undo]');
        var r = root.querySelector('[data-cz-redo]');
        if (u) { u.disabled = historyIndex <= 0; }
        if (r) { r.disabled = historyIndex >= history.length - 1; }
    }

    /* ── outline (left structure tree) ─────────────────────────────────── */

    function renderOutline() {
        if (!outlineEl) { return; }
        outlineEl.innerHTML = '';
        if (!doc.sections || doc.sections.length === 0) {
            outlineEl.innerHTML = '<div class="cza-section-row"><span class="cza-note">No sections yet. Add one or drag a widget onto the canvas.</span></div>';
            return;
        }

        doc.sections.forEach(function (section, sIndex) {
            ensureColumns(section);
            var row = document.createElement('div');
            row.className = 'cza-outline-section' + (selected && selected.kind === 'section' && selected.sectionId === section.id ? ' is-selected' : '');

            var head = document.createElement('div');
            head.className = 'cza-outline-section__head';
            head.innerHTML = '<strong>Section ' + (sIndex + 1) + '</strong>'
                + '<span class="cza-section-row__slug">' + section.layout + ' · ' + section.background + '</span>'
                + '<span class="cza-section-row__spacer"></span>';
            var remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'cza-btn cza-btn--danger cza-btn--sm';
            remove.textContent = 'Remove';
            remove.addEventListener('click', function (e) {
                e.stopPropagation();
                mutate(function () { doc.sections.splice(sIndex, 1); selected = null; });
            });
            head.appendChild(remove);
            head.addEventListener('click', function () { selectOnCanvas({ kind: 'section', sectionId: section.id }); });
            row.appendChild(head);

            section.columns.forEach(function (col, cIndex) {
                var colEl = document.createElement('div');
                colEl.className = 'cza-outline-column' + (selected && selected.kind === 'column' && selected.sectionId === section.id && selected.columnId === section.id + '-c' + cIndex ? ' is-selected' : '');
                var colLabel = document.createElement('div');
                colLabel.className = 'cza-outline-column__label';
                colLabel.textContent = 'Column ' + (cIndex + 1) + ' · span ' + (col.width || 12);
                colLabel.addEventListener('click', function (e) {
                    e.stopPropagation();
                    selectOnCanvas({ kind: 'column', sectionId: section.id, columnId: section.id + '-c' + cIndex });
                });
                colEl.appendChild(colLabel);

                col.widgets.forEach(function (widget, wIndex) {
                    var wEl = document.createElement('div');
                    wEl.className = 'cza-outline-widget' + (selected && selected.kind === 'widget' && selected.widgetId === widget.id ? ' is-selected' : '');
                    var label = document.createElement('span');
                    label.textContent = WIDGET_LABELS[widget.type] || widget.type;
                    wEl.appendChild(label);
                    var del = document.createElement('button');
                    del.type = 'button';
                    del.className = 'cza-btn cza-btn--ghost cza-btn--sm';
                    del.textContent = '×';
                    del.title = 'Remove widget';
                    del.addEventListener('click', function (e) {
                        e.stopPropagation();
                        mutate(function () {
                            col.widgets.splice(wIndex, 1);
                            selected = { kind: 'column', sectionId: section.id, columnId: section.id + '-c' + cIndex };
                        });
                    });
                    wEl.appendChild(del);
                    wEl.addEventListener('click', function (e) {
                        e.stopPropagation();
                        selectOnCanvas({ kind: 'widget', sectionId: section.id, columnId: section.id + '-c' + cIndex, widgetId: widget.id });
                    });
                    colEl.appendChild(wEl);
                });
                row.appendChild(colEl);
            });

            outlineEl.appendChild(row);
        });
    }

    /* ── inspector (right panel) ───────────────────────────────────────── */

    function field(label, input) {
        var wrap = document.createElement('div');
        wrap.className = 'cza-field';
        var lab = document.createElement('label');
        lab.textContent = label;
        wrap.appendChild(lab);
        wrap.appendChild(input);
        return wrap;
    }

    function textInput(value, onChange) {
        var input = document.createElement('input');
        input.type = 'text';
        input.value = value || '';
        input.addEventListener('input', function () { onChange(input.value); scheduleReload(); });
        return input;
    }

    function textArea(value, onChange, rows) {
        var input = document.createElement('textarea');
        input.rows = rows || 4;
        input.value = value || '';
        input.addEventListener('input', function () { onChange(input.value); scheduleReload(); });
        return input;
    }

    function selectInput(value, options, onChange) {
        var select = document.createElement('select');
        options.forEach(function (opt) {
            var o = document.createElement('option');
            o.value = opt[0]; o.textContent = opt[1];
            if (String(value) === String(opt[0])) { o.selected = true; }
            select.appendChild(o);
        });
        select.addEventListener('change', function () { onChange(select.value); });
        return select;
    }

    function renderItemsEditor(items, keys, onChange) {
        var wrap = document.createElement('div');
        wrap.style.display = 'flex'; wrap.style.flexDirection = 'column'; wrap.style.gap = '10px';

        function redraw() {
            wrap.innerHTML = '';
            items.forEach(function (item, index) {
                var card = document.createElement('div');
                card.style.border = '1px solid var(--cza-line)';
                card.style.borderRadius = '6px'; card.style.padding = '10px';
                card.style.display = 'flex'; card.style.flexDirection = 'column'; card.style.gap = '6px';
                keys.forEach(function (key) {
                    var input = (key === 'answer' || key === 'desc')
                        ? textArea(item[key] || '', function (v) { item[key] = v; }, 2)
                        : textInput(item[key] || '', function (v) { item[key] = v; });
                    card.appendChild(field(key, input));
                });
                var rm = document.createElement('button');
                rm.type = 'button'; rm.className = 'cza-btn cza-btn--danger cza-btn--sm'; rm.textContent = 'Remove item';
                rm.addEventListener('click', function () {
                    mutate(function () { items.splice(index, 1); });
                });
                card.appendChild(rm);
                wrap.appendChild(card);
            });
            var add = document.createElement('button');
            add.type = 'button'; add.className = 'cza-btn cza-btn--ghost cza-btn--sm'; add.textContent = 'Add item';
            add.addEventListener('click', function () {
                mutate(function () {
                    var blank = {}; keys.forEach(function (k) { blank[k] = ''; });
                    items.push(blank);
                });
            });
            wrap.appendChild(add);
        }
        redraw();
        return wrap;
    }

    function renderWidgetFields(widget) {
        var props = widget.props || (widget.props = {});
        var type = widget.type;
        function bind(label, input) { inspectorFields.appendChild(field(label, input)); }

        if (type === 'heading') {
            bind('Text', textInput(props.text, function (v) { props.text = v; }));
            bind('Level', selectInput(props.level, [['1', 'H1'], ['2', 'H2'], ['3', 'H3']], function (v) { mutate(function () { props.level = v; }); }));
            bind('Align', selectInput(props.align, [['left', 'Left'], ['center', 'Center'], ['right', 'Right']], function (v) { mutate(function () { props.align = v; }); }));
        } else if (type === 'text') {
            bind('Text', textArea(props.text, function (v) { props.text = v; }, 5));
            bind('Align', selectInput(props.align, [['left', 'Left'], ['center', 'Center'], ['right', 'Right']], function (v) { mutate(function () { props.align = v; }); }));
        } else if (type === 'button') {
            bind('Label', textInput(props.label, function (v) { props.label = v; }));
            bind('URL', textInput(props.url, function (v) { props.url = v; }));
            bind('Style', selectInput(props.style, [['primary', 'Primary'], ['secondary', 'Secondary'], ['ghost', 'Ghost']], function (v) { mutate(function () { props.style = v; }); }));
            bind('Align', selectInput(props.align, [['left', 'Left'], ['center', 'Center'], ['right', 'Right']], function (v) { mutate(function () { props.align = v; }); }));
        } else if (type === 'image') {
            bind('Image path / URL', textInput(props.src, function (v) { props.src = v; }));
            bind('Alt text', textInput(props.alt, function (v) { props.alt = v; }));
            var upload = document.createElement('input');
            upload.type = 'file'; upload.accept = 'image/png,image/jpeg,image/webp';
            upload.addEventListener('change', function () {
                if (!upload.files || !upload.files[0]) { return; }
                var body = new FormData(); body.append('image', upload.files[0]);
                fetch(uploadUrl, { method: 'POST', body: body, headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }, credentials: 'same-origin' })
                    .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                    .then(function (res) {
                        if (!res.ok || !res.data.src) { showError((res.data && res.data.message) || 'Upload failed.'); return; }
                        mutate(function () { props.src = res.data.src; });
                    })
                    .catch(function () { showError('Upload failed.'); });
            });
            inspectorFields.appendChild(field('Upload', upload));
        } else if (type === 'spacer') {
            bind('Size', selectInput(props.size, [['none', 'None'], ['sm', 'Small'], ['md', 'Medium'], ['lg', 'Large'], ['xl', 'Extra large']], function (v) { mutate(function () { props.size = v; }); }));
        } else if (type === 'hero' || type === 'cta') {
            bind('Title', textInput(props.title, function (v) { props.title = v; }));
            bind('Subtitle', textArea(props.subtitle, function (v) { props.subtitle = v; }, 3));
            bind('Button label', textInput(props.button_label, function (v) { props.button_label = v; }));
            bind('Button URL', textInput(props.button_url, function (v) { props.button_url = v; }));
            if (type === 'hero') {
                bind('Align', selectInput(props.align, [['left', 'Left'], ['center', 'Center'], ['right', 'Right']], function (v) { mutate(function () { props.align = v; }); }));
            }
        } else if (type === 'domain-search' || type === 'hosting-plans') {
            bind('Title', textInput(props.title, function (v) { props.title = v; }));
            bind('Subtitle', textArea(props.subtitle, function (v) { props.subtitle = v; }, 2));
        } else if (type === 'features') {
            bind('Title', textInput(props.title, function (v) { props.title = v; }));
            bind('Subtitle', textArea(props.subtitle, function (v) { props.subtitle = v; }, 2));
            if (!Array.isArray(props.items)) { props.items = []; }
            inspectorFields.appendChild(field('Items', renderItemsEditor(props.items, ['icon', 'title', 'desc'], function () { scheduleReload(); })));
        } else if (type === 'steps') {
            bind('Title', textInput(props.title, function (v) { props.title = v; }));
            if (!Array.isArray(props.items)) { props.items = []; }
            inspectorFields.appendChild(field('Items', renderItemsEditor(props.items, ['title', 'desc'], function () { scheduleReload(); })));
        } else if (type === 'faq') {
            bind('Title', textInput(props.title, function (v) { props.title = v; }));
            if (!Array.isArray(props.items)) { props.items = []; }
            inspectorFields.appendChild(field('Items', renderItemsEditor(props.items, ['question', 'answer'], function () { scheduleReload(); })));
        } else if (type === 'html') {
            bind('HTML', textArea(props.html, function (v) { props.html = v; }, 8));
        }
    }

    function renderInspector() {
        if (!inspector || !inspectorFields) { return; }
        inspectorFields.innerHTML = '';
        if (!selected) {
            inspectorTitle.textContent = 'Select something';
            inspectorHint.textContent = 'Click a section, column or widget on the canvas or in the structure tree.';
            return;
        }

        if (selected.kind === 'section') {
            var found = findSection(selected.sectionId);
            if (!found) { inspector.hidden = true; return; }
            var section = found.section;
            ensureColumns(section);
            inspectorTitle.textContent = 'Section ' + (found.index + 1);
            inspectorHint.textContent = 'Layout, spacing, background and anchor.';
            inspectorFields.appendChild(field('Layout', selectInput(section.layout, [
                ['full', 'Full width'], ['half', 'Two columns'], ['thirds', 'Three columns'], ['quarters', 'Four columns'],
            ], function (v) {
                mutate(function () {
                    section.layout = v;
                    ensureColumns(section);
                });
            })));
            inspectorFields.appendChild(field('Padding', selectInput(section.padding, [
                ['none', 'None'], ['sm', 'Small'], ['md', 'Medium'], ['lg', 'Large'], ['xl', 'Extra large'],
            ], function (v) { mutate(function () { section.padding = v; }); })));
            inspectorFields.appendChild(field('Background', selectInput(section.background, [
                ['default', 'Default'], ['tinted', 'Tinted'], ['dark', 'Dark'], ['primary', 'Primary'],
            ], function (v) { mutate(function () { section.background = v; }); })));
            inspectorFields.appendChild(field('Anchor id', textInput(section.anchor, function (v) { section.anchor = v; })));
            inspectorFields.appendChild(field('CSS class', textInput(section.class, function (v) { section.class = v; })));
            return;
        }

        if (selected.kind === 'column') {
            var loc = findColumnLocation(selected.sectionId, selected.columnId);
            if (!loc) { inspector.hidden = true; return; }
            inspectorTitle.textContent = 'Column ' + (loc.c + 1);
            inspectorHint.textContent = 'Drag the handle on the canvas to resize, or set the 12-column span below.';
            var spanInput = document.createElement('input');
            spanInput.type = 'range'; spanInput.min = '1'; spanInput.max = '12'; spanInput.value = String(loc.column.width || 12);
            var spanVal = document.createElement('span');
            spanVal.textContent = ' ' + (loc.column.width || 12) + ' / 12';
            spanInput.addEventListener('input', function () {
                loc.column.width = parseInt(spanInput.value, 10);
                spanVal.textContent = ' ' + loc.column.width + ' / 12';
                scheduleReload();
            });
            var spanWrap = document.createElement('div');
            spanWrap.appendChild(spanInput); spanWrap.appendChild(spanVal);
            inspectorFields.appendChild(field('Width', spanWrap));
            return;
        }

        if (selected.kind === 'widget') {
            var wl = findWidgetLocation(selected.widgetId);
            if (!wl) { inspector.hidden = true; return; }
            inspectorTitle.textContent = WIDGET_LABELS[wl.widget.type] || wl.widget.type;
            inspectorHint.textContent = 'Edits apply to the draft; Save publishes them.';
            renderWidgetFields(wl.widget);
        }
    }

    /* ── canvas messaging ─────────────────────────────────────────────── */

    function postToCanvas(message) {
        message.__czParent = true;
        if (canvasFrame && canvasFrame.contentWindow) {
            try { canvasFrame.contentWindow.postMessage(message, window.location.origin); } catch (e) { /* iframe not ready */ }
        }
    }

    function selectOnCanvas(sel) {
        selected = sel;
        renderAll();
        postToCanvas({ type: 'select', kind: sel.kind, id: sel.widgetId || sel.columnId || sel.sectionId });
    }

    function mutate(fn) {
        pushHistory();
        fn();
        renderAll();
        markDirty();
        reloadCanvas();
    }

    function applyInlineEdit(widgetId, path, value) {
        var loc = findWidgetLocation(widgetId);
        if (!loc) { return; }
        if (inlineEditSession !== widgetId) {
            pushHistory();
            inlineEditSession = widgetId;
            setTimeout(function () { inlineEditSession = null; }, 1500);
        }
        var target = loc.widget.props;
        var parts = String(path).split('.');
        for (var i = 0; i < parts.length - 1; i++) {
            var key = parts[i];
            if (key === 'items' && /^\d+$/.test(parts[i + 1] || '')) { /* items.N.field */ }
            if (target == null) { return; }
            target = target[key];
        }
        if (target != null) {
            target[parts[parts.length - 1]] = value;
        }
        markDirty();
        renderOutline();
    }

    function moveWidget(from, to) {
        var src = findWidgetLocation(from.widgetId);
        if (!src) { return; }
        var dest = findColumnLocation(to.sectionId, to.columnId);
        if (!dest) { return; }
        mutate(function () {
            var moved = src.column.widgets.splice(src.w, 1)[0];
            var index = typeof to.index === 'number' ? to.index : dest.column.widgets.length;
            // Adjust index if removing from the same column before the insertion point.
            if (src.s === dest.s && src.c === dest.c && src.w < index) { index--; }
            index = Math.max(0, Math.min(index, dest.column.widgets.length));
            dest.column.widgets.splice(index, 0, moved);
            selected = { kind: 'widget', sectionId: to.sectionId, columnId: to.columnId, widgetId: moved.id };
        });
    }

    function addPaletteWidget(widgetType, to) {
        if (!WIDGET_LABELS[widgetType]) { return; }
        var widget = newWidget(widgetType);
        mutate(function () {
            var dest = to ? findColumnLocation(to.sectionId, to.columnId) : null;
            if (!dest) {
                if (doc.sections.length === 0) { doc.sections.push(newSection()); }
                var sec = doc.sections[doc.sections.length - 1];
                ensureColumns(sec);
                dest = { section: sec, column: sec.columns[0], s: doc.sections.length - 1, c: 0 };
            }
            var index = typeof to.index === 'number' ? to.index : dest.column.widgets.length;
            dest.column.widgets.splice(Math.max(0, Math.min(index, dest.column.widgets.length)), 0, widget);
            selected = { kind: 'widget', sectionId: dest.section.id, columnId: dest.section.id + '-c' + dest.c, widgetId: widget.id };
        });
    }

    function addPaletteWidgetNewSection(widgetType) {
        if (!WIDGET_LABELS[widgetType]) { return; }
        var widget = newWidget(widgetType);
        mutate(function () {
            var section = newSection();
            section.columns[0].widgets.push(widget);
            doc.sections.push(section);
            selected = { kind: 'widget', sectionId: section.id, columnId: section.id + '-c0', widgetId: widget.id };
        });
    }

    function moveSection(fromId, toId, before) {
        var from = findSection(fromId);
        var to = findSection(toId);
        if (!from || !to || fromId === toId) { return; }
        mutate(function () {
            var moved = doc.sections.splice(from.index, 1)[0];
            var targetIndex = doc.sections.findIndex(function (s) { return s.id === toId; });
            if (targetIndex < 0) { doc.sections.push(moved); return; }
            doc.sections.splice(before ? targetIndex : targetIndex + 1, 0, moved);
            selected = { kind: 'section', sectionId: moved.id };
        });
    }

    function duplicateSection(sectionId) {
        var found = findSection(sectionId);
        if (!found) { return; }
        mutate(function () {
            var copy = JSON.parse(JSON.stringify(found.section));
            copy.id = uid('sec');
            copy.columns.forEach(function (col) {
                col.widgets.forEach(function (w) { w.id = uid('w'); });
            });
            doc.sections.splice(found.index + 1, 0, copy);
            selected = { kind: 'section', sectionId: copy.id };
        });
    }

    function deleteSection(sectionId) {
        var found = findSection(sectionId);
        if (!found) { return; }
        mutate(function () {
            doc.sections.splice(found.index, 1);
            selected = null;
        });
    }

    function resizeColumn(sectionId, spans) {
        var found = findSection(sectionId);
        if (!found || !Array.isArray(spans)) { return; }
        pushHistory();
        ensureColumns(found.section);
        spans.forEach(function (span, i) {
            if (found.section.columns[i]) { found.section.columns[i].width = Math.max(1, Math.min(12, parseInt(span, 10) || 12)); }
        });
        renderAll();
        markDirty();
        reloadCanvas();
    }

    window.addEventListener('message', function (event) {
        if (event.origin !== window.location.origin) { return; }
        var data = event.data || {};
        if (data.__czCanvas !== true) { return; }

        switch (data.type) {
            case 'ready':
                canvasReady = true;
                break;
            case 'select':
                selected = { kind: data.kind, sectionId: data.sectionId, columnId: data.columnId, widgetId: data.id };
                if (data.kind === 'section') { selected = { kind: 'section', sectionId: data.id }; }
                if (data.kind === 'column') { selected = { kind: 'column', sectionId: data.sectionId, columnId: data.id }; }
                if (data.kind === 'widget') { selected = { kind: 'widget', sectionId: data.sectionId, columnId: data.columnId, widgetId: data.id }; }
                renderOutline();
                renderInspector();
                break;
            case 'inline-edit':
                applyInlineEdit(data.widgetId, data.path, data.value);
                break;
            case 'widget-drop':
                moveWidget(data.from, data.to);
                break;
            case 'palette-drop':
                addPaletteWidget(data.widgetType, data.to);
                break;
            case 'palette-drop-new-section':
                addPaletteWidgetNewSection(data.widgetType);
                break;
            case 'widget-drop-new-section':
                if (data.from && data.from.widgetId) {
                    var loc = findWidgetLocation(data.from.widgetId);
                    if (loc) {
                        mutate(function () {
                            var moved = loc.column.widgets.splice(loc.w, 1)[0];
                            var section = newSection();
                            section.columns[0].widgets.push(moved);
                            doc.sections.push(section);
                            selected = { kind: 'widget', sectionId: section.id, columnId: section.id + '-c0', widgetId: moved.id };
                        });
                    }
                }
                break;
            case 'section-move':
                var f = findSection(data.sectionId);
                if (!f) { break; }
                var swapWith = data.direction === 'up' ? f.index - 1 : f.index + 1;
                if (swapWith < 0 || swapWith >= doc.sections.length) { break; }
                mutate(function () {
                    var tmp = doc.sections[f.index];
                    doc.sections[f.index] = doc.sections[swapWith];
                    doc.sections[swapWith] = tmp;
                });
                break;
            case 'section-duplicate':
                duplicateSection(data.sectionId);
                break;
            case 'section-delete':
                deleteSection(data.sectionId);
                break;
            case 'section-drop':
                moveSection(data.fromId, data.toId, data.before);
                break;
            case 'column-resize':
                resizeColumn(data.sectionId, data.spans);
                break;
            case 'add-section':
                mutate(function () {
                    doc.sections.push(newSection());
                    selected = { kind: 'section', sectionId: doc.sections[doc.sections.length - 1].id };
                });
                break;
        }
    });

    /* ── canvas draft sync ─────────────────────────────────────────────── */

    function postJson(url, payload) {
        return fetch(url, {
            method: 'POST',
            body: JSON.stringify(payload),
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        }).then(function (response) {
            return response.text().then(function (text) {
                var data = {};
                try { data = JSON.parse(text); } catch (e) { data = {}; }
                if (!data.message && !response.ok) { data.message = 'Server answered HTTP ' + response.status + '.'; }
                return { ok: response.ok, status: response.status, data: data };
            });
        });
    }

    function syncDraft() {
        var payload = { document: doc };
        if (draftToken) { payload.token = draftToken; }
        return postJson(draftUrl, payload).then(function (res) {
            if (res.ok && res.data.token) {
                draftToken = res.data.token;
                return res.data.url;
            }
            showError((res.data && res.data.message) || 'Could not update the preview draft.');
            return null;
        }).catch(function () { return null; });
    }

    function reloadCanvas() {
        if (!canvasFrame || !draftUrl) { return; }
        if (reloadTimer) { clearTimeout(reloadTimer); }
        reloadTimer = setTimeout(function () {
            syncDraft().then(function (url) {
                if (!url) { return; }
                // Reassigning the same draft URL reloads the iframe with the
                // freshly stored document (the token is reused per session).
                canvasFrame.src = url;
            });
        }, 250);
    }

    function scheduleReload() {
        if (reloadTimer) { clearTimeout(reloadTimer); }
        reloadTimer = setTimeout(reloadCanvas, 450);
    }

    /* ── toolbar / palette / device ────────────────────────────────────── */

    root.querySelectorAll('[data-cz-add-section]').forEach(function (btn) {
        // The toolbar "Add section" button (not the in-canvas strip).
        if (btn.hasAttribute('data-cz-add-section-btn')) { return; }
        btn.addEventListener('click', function () {
            mutate(function () {
                doc.sections.push(newSection());
                selected = { kind: 'section', sectionId: doc.sections[doc.sections.length - 1].id };
            });
        });
    });

    root.querySelectorAll('[data-cz-add-widget]').forEach(function (button) {
        var type = button.getAttribute('data-cz-add-widget');
        button.addEventListener('click', function () {
            pushHistory();
            if (!doc.sections || doc.sections.length === 0) { doc.sections = [newSection()]; }
            var sIndex = selected && typeof selected.sectionId === 'string'
                ? (findSection(selected.sectionId) || { index: doc.sections.length - 1 }).index
                : doc.sections.length - 1;
            var section = doc.sections[sIndex];
            ensureColumns(section);
            var cIndex = selected && typeof selected.columnId === 'string'
                ? colIndexFromId(selected.columnId, section)
                : 0;
            if (!section.columns[cIndex]) { cIndex = 0; }
            var widget = newWidget(type);
            section.columns[cIndex].widgets.push(widget);
            selected = { kind: 'widget', sectionId: section.id, columnId: section.id + '-c' + cIndex, widgetId: widget.id };
            renderAll(); markDirty(); reloadCanvas();
        });

        // Palette drag into the canvas iframe.
        if (button.hasAttribute('draggable')) {
            button.addEventListener('dragstart', function (event) {
                event.dataTransfer.setData('application/x-cz-palette', type);
                event.dataTransfer.effectAllowed = 'copy';
            });
        }
    });

    var saveBtn = root.querySelector('[data-cz-save]');
    if (saveBtn) {
        saveBtn.addEventListener('click', function () {
            showError(''); setStatus('Saving…');
            postJson(saveUrl, { document: doc }).then(function (res) {
                if (!res.ok) {
                    var msg = 'Could not save homepage.';
                    if (res.data && res.data.message) { msg = res.data.message; }
                    if (res.data && res.data.errors) {
                        var first = Object.values(res.data.errors)[0];
                        if (Array.isArray(first) && first[0]) { msg = first[0]; }
                    }
                    showError(msg); setStatus('Save failed.');
                    return;
                }
                if (res.data.document) { doc = res.data.document; }
                savedJson = JSON.stringify(doc);
                var banner = root.querySelector('[data-cz-seed-banner]');
                if (banner) { banner.remove(); }
                showError(''); setStatus('Homepage saved.');
                renderAll();
            }).catch(function () { showError('Could not save homepage.'); setStatus('Save failed.'); });
        });
    }

    var resetBtn = root.querySelector('[data-cz-reset]');
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            var confirmMsg = resetBtn.getAttribute('data-cz-confirm');
            if (confirmMsg && !window.confirm(confirmMsg)) { return; }
            postJson(resetUrl, {}).then(function (res) {
                if (!res.ok) { showError('Could not reset homepage.'); return; }
                doc = (res.data && res.data.document) || { schema: 1, sections: [] };
                savedJson = JSON.stringify(doc);
                selected = null;
                history = [JSON.stringify(doc)]; historyIndex = 0;
                renderAll(); markDirty(); reloadCanvas();
                setStatus('Using PNLCS homepage sections.'); showError('');
            });
        });
    }

    var seedBtn = root.querySelector('[data-cz-seed]');
    if (seedBtn) {
        seedBtn.addEventListener('click', function () {
            postJson(seedUrl, {}).then(function (res) {
                if (!res.ok || !res.data.document) { showError('Could not seed from PNLCS sections.'); return; }
                mutate(function () { doc = res.data.document; selected = null; });
                setStatus('Draft seeded — Save to publish.'); showError('');
            });
        });
    }

    var undoBtn = root.querySelector('[data-cz-undo]');
    var redoBtn = root.querySelector('[data-cz-redo]');
    if (undoBtn) { undoBtn.addEventListener('click', undo); }
    if (redoBtn) { redoBtn.addEventListener('click', redo); }

    document.addEventListener('keydown', function (event) {
        var tag = (event.target && event.target.tagName) || '';
        if (tag === 'INPUT' || tag === 'TEXTAREA' || (event.target && event.target.isContentEditable)) { return; }
        if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'z') {
            event.preventDefault();
            if (event.shiftKey) { redo(); } else { undo(); }
        } else if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'y') {
            event.preventDefault(); redo();
        }
    });

    root.querySelectorAll('[data-cz-device-toggle] [data-cz-device]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var group = btn.closest('[data-cz-device-toggle]');
            group.querySelectorAll('[data-cz-device]').forEach(function (b) { b.classList.toggle('is-active', b === btn); });
            var device = btn.getAttribute('data-cz-device');
            if (canvasWrap) { canvasWrap.setAttribute('data-device', device); }
        });
    });

    window.addEventListener('beforeunload', function (event) {
        if (isDirty()) { event.preventDefault(); event.returnValue = ''; }
    });

    /* ── boot ──────────────────────────────────────────────────────────── */

    function renderAll() {
        renderOutline();
        renderInspector();
        updateUndoButtons();
    }

    renderAll();
    markDirty();

    // Create the first draft and load the canvas.
    if (canvasFrame && draftUrl) {
        syncDraft().then(function (url) {
            if (url) { canvasFrame.src = url; }
        });
    }

    // Autosave the draft every 60s if there are unsaved structural changes
    // (drafts are session preview state, not the published page).
    setInterval(function () {
        if (isDirty() && draftToken) { syncDraft(); }
    }, 60000);
})();
