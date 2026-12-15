/*
 * Cloudzy Studio — freeform homepage builder.
 * Document shape: { schema, sections: [{ id, layout, padding, background, columns: [{ widgets: [...] }] }] }
 */
(function () {
    'use strict';

    var root = document.getElementById('cza-page-builder');
    if (!root) { return; }

    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    var saveUrl = root.getAttribute('data-save-url') || '';
    var resetUrl = root.getAttribute('data-reset-url') || '';
    var seedUrl = root.getAttribute('data-seed-url') || '';
    var uploadUrl = root.getAttribute('data-upload-url') || '';
    var outlineEl = root.querySelector('[data-cz-outline]');
    var inspector = root.querySelector('[data-cz-inspector]');
    var inspectorTitle = root.querySelector('[data-cz-inspector-title]');
    var inspectorHint = root.querySelector('[data-cz-inspector-hint]');
    var inspectorFields = root.querySelector('[data-cz-inspector-fields]');
    var statusEl = root.querySelector('[data-cz-page-status]');
    var errorEl = root.querySelector('[data-cz-page-error]');
    var selected = null; // { kind: 'section'|'column'|'widget', sectionIndex, columnIndex?, widgetIndex? }

    var LAYOUTS = { full: 1, half: 2, thirds: 3, quarters: 4 };
    var WIDGET_LABELS = {
        heading: 'Heading', text: 'Text', button: 'Button', image: 'Image', spacer: 'Spacer',
        hero: 'Hero', features: 'Features', steps: 'Steps', faq: 'FAQ', cta: 'Call to action',
        'domain-search': 'Domain search', 'hosting-plans': 'Hosting plans', html: 'HTML',
    };

    function uid(prefix) {
        return (prefix || 'id') + '-' + Math.random().toString(36).slice(2, 9);
    }

    function parseDocument() {
        var node = document.getElementById('cza-page-document');
        try {
            return JSON.parse(node ? node.textContent : '{"schema":1,"sections":[]}');
        } catch (e) {
            return { schema: 1, sections: [] };
        }
    }

    var doc = parseDocument();

    function showError(message) {
        if (!errorEl) { return; }
        if (!message) {
            errorEl.hidden = true;
            errorEl.textContent = '';
            return;
        }
        errorEl.hidden = false;
        errorEl.textContent = message;
    }

    function setStatus(text) {
        if (statusEl) { statusEl.textContent = text; }
    }

    function ensureColumns(section) {
        var count = LAYOUTS[section.layout] || 1;
        if (!Array.isArray(section.columns)) { section.columns = []; }
        while (section.columns.length < count) {
            section.columns.push({ widgets: [] });
        }
        if (section.columns.length > count) {
            section.columns = section.columns.slice(0, count);
        }
        section.columns.forEach(function (col) {
            if (!Array.isArray(col.widgets)) { col.widgets = []; }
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
        return {
            id: uid('sec'),
            layout: 'full',
            padding: 'lg',
            background: 'default',
            columns: [{ widgets: [] }],
        };
    }

    function newWidget(type) {
        return { id: uid('w'), type: type, props: defaultProps(type) };
    }

    function renderOutline() {
        if (!outlineEl) { return; }
        outlineEl.innerHTML = '';
        if (!doc.sections || doc.sections.length === 0) {
            outlineEl.innerHTML = '<div class="cza-section-row"><span class="cza-note">No sections yet.</span></div>';
            return;
        }
        doc.sections.forEach(function (section, sIndex) {
            ensureColumns(section);
            var row = document.createElement('div');
            row.className = 'cza-outline-section' + (selected && selected.kind === 'section' && selected.sectionIndex === sIndex ? ' is-selected' : '');
            row.setAttribute('draggable', 'true');
            row.dataset.sectionIndex = String(sIndex);

            var head = document.createElement('div');
            head.className = 'cza-outline-section__head';
            head.innerHTML = '<span class="cza-section-row__drag" title="Drag">⋮⋮</span>'
                + '<strong>Section ' + (sIndex + 1) + '</strong>'
                + '<span class="cza-section-row__slug">' + section.layout + ' · ' + section.background + '</span>'
                + '<span class="cza-section-row__spacer"></span>';
            var remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'cza-btn cza-btn--danger cza-btn--sm';
            remove.textContent = 'Remove';
            remove.addEventListener('click', function (e) {
                e.stopPropagation();
                doc.sections.splice(sIndex, 1);
                selected = null;
                render();
            });
            head.appendChild(remove);
            head.addEventListener('click', function () {
                selected = { kind: 'section', sectionIndex: sIndex };
                render();
            });
            row.appendChild(head);

            section.columns.forEach(function (col, cIndex) {
                var colEl = document.createElement('div');
                colEl.className = 'cza-outline-column' + (selected && selected.kind === 'column' && selected.sectionIndex === sIndex && selected.columnIndex === cIndex ? ' is-selected' : '');
                colEl.innerHTML = '<div class="cza-outline-column__label">Column ' + (cIndex + 1) + '</div>';
                colEl.addEventListener('click', function (e) {
                    e.stopPropagation();
                    selected = { kind: 'column', sectionIndex: sIndex, columnIndex: cIndex };
                    render();
                });

                (col.widgets || []).forEach(function (widget, wIndex) {
                    var wEl = document.createElement('div');
                    wEl.className = 'cza-outline-widget' + (selected && selected.kind === 'widget' && selected.sectionIndex === sIndex && selected.columnIndex === cIndex && selected.widgetIndex === wIndex ? ' is-selected' : '');
                    wEl.setAttribute('draggable', 'true');
                    wEl.innerHTML = '<span>' + (WIDGET_LABELS[widget.type] || widget.type) + '</span>';
                    var del = document.createElement('button');
                    del.type = 'button';
                    del.className = 'cza-btn cza-btn--ghost cza-btn--sm';
                    del.textContent = '×';
                    del.title = 'Remove widget';
                    del.addEventListener('click', function (e) {
                        e.stopPropagation();
                        col.widgets.splice(wIndex, 1);
                        selected = { kind: 'column', sectionIndex: sIndex, columnIndex: cIndex };
                        render();
                    });
                    wEl.appendChild(del);
                    wEl.addEventListener('click', function (e) {
                        e.stopPropagation();
                        selected = { kind: 'widget', sectionIndex: sIndex, columnIndex: cIndex, widgetIndex: wIndex };
                        render();
                    });
                    wEl.addEventListener('dragstart', function (e) {
                        e.dataTransfer.setData('text/plain', JSON.stringify({ s: sIndex, c: cIndex, w: wIndex }));
                        e.dataTransfer.effectAllowed = 'move';
                    });
                    colEl.appendChild(wEl);
                });

                colEl.addEventListener('dragover', function (e) { e.preventDefault(); });
                colEl.addEventListener('drop', function (e) {
                    e.preventDefault();
                    try {
                        var from = JSON.parse(e.dataTransfer.getData('text/plain'));
                        var list = doc.sections[from.s].columns[from.c].widgets;
                        var moved = list.splice(from.w, 1)[0];
                        if (!moved) { return; }
                        col.widgets.push(moved);
                        selected = { kind: 'widget', sectionIndex: sIndex, columnIndex: cIndex, widgetIndex: col.widgets.length - 1 };
                        render();
                    } catch (err) { /* ignore */ }
                });
                row.appendChild(colEl);
            });

            row.addEventListener('dragstart', function (e) {
                if (e.target.closest('.cza-outline-widget')) { return; }
                e.dataTransfer.setData('application/x-cz-section', String(sIndex));
                e.dataTransfer.effectAllowed = 'move';
            });
            row.addEventListener('dragover', function (e) { e.preventDefault(); });
            row.addEventListener('drop', function (e) {
                var fromRaw = e.dataTransfer.getData('application/x-cz-section');
                if (fromRaw === '') { return; }
                e.preventDefault();
                var from = parseInt(fromRaw, 10);
                if (isNaN(from) || from === sIndex) { return; }
                var moved = doc.sections.splice(from, 1)[0];
                var to = from < sIndex ? sIndex - 1 : sIndex;
                doc.sections.splice(to, 0, moved);
                selected = { kind: 'section', sectionIndex: to };
                render();
            });

            outlineEl.appendChild(row);
        });
    }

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
        input.addEventListener('input', function () { onChange(input.value); });
        return input;
    }

    function textArea(value, onChange, rows) {
        var input = document.createElement('textarea');
        input.rows = rows || 4;
        input.value = value || '';
        input.addEventListener('input', function () { onChange(input.value); });
        return input;
    }

    function selectInput(value, options, onChange) {
        var select = document.createElement('select');
        options.forEach(function (opt) {
            var o = document.createElement('option');
            o.value = opt[0];
            o.textContent = opt[1];
            if (String(value) === String(opt[0])) { o.selected = true; }
            select.appendChild(o);
        });
        select.addEventListener('change', function () { onChange(select.value); });
        return select;
    }

    function renderInspector() {
        if (!inspector || !inspectorFields) { return; }
        inspectorFields.innerHTML = '';
        if (!selected) {
            inspector.hidden = true;
            return;
        }
        inspector.hidden = false;

        if (selected.kind === 'section') {
            var section = doc.sections[selected.sectionIndex];
            if (!section) { inspector.hidden = true; return; }
            inspectorTitle.textContent = 'Section ' + (selected.sectionIndex + 1);
            inspectorHint.textContent = 'Layout, padding and background.';
            inspectorFields.appendChild(field('Layout', selectInput(section.layout, [
                ['full', 'Full width'], ['half', 'Two columns'], ['thirds', 'Three columns'], ['quarters', 'Four columns'],
            ], function (v) {
                section.layout = v;
                ensureColumns(section);
                render();
            })));
            inspectorFields.appendChild(field('Padding', selectInput(section.padding, [
                ['none', 'None'], ['sm', 'Small'], ['md', 'Medium'], ['lg', 'Large'], ['xl', 'Extra large'],
            ], function (v) { section.padding = v; renderOutline(); })));
            inspectorFields.appendChild(field('Background', selectInput(section.background, [
                ['default', 'Default'], ['tinted', 'Tinted'], ['dark', 'Dark'], ['primary', 'Primary'],
            ], function (v) { section.background = v; renderOutline(); })));
            return;
        }

        if (selected.kind === 'column') {
            inspectorTitle.textContent = 'Column ' + (selected.columnIndex + 1);
            inspectorHint.textContent = 'Use the Add widget buttons below to fill this column.';
            return;
        }

        if (selected.kind === 'widget') {
            var widget = doc.sections[selected.sectionIndex]
                && doc.sections[selected.sectionIndex].columns[selected.columnIndex]
                && doc.sections[selected.sectionIndex].columns[selected.columnIndex].widgets[selected.widgetIndex];
            if (!widget) { inspector.hidden = true; return; }
            inspectorTitle.textContent = WIDGET_LABELS[widget.type] || widget.type;
            inspectorHint.textContent = 'Edits apply when you Save.';
            renderWidgetFields(widget);
        }
    }

    function renderItemsEditor(items, keys, onChange) {
        var wrap = document.createElement('div');
        wrap.style.display = 'flex';
        wrap.style.flexDirection = 'column';
        wrap.style.gap = '10px';

        function redraw() {
            wrap.innerHTML = '';
            items.forEach(function (item, index) {
                var card = document.createElement('div');
                card.style.border = '1px solid var(--cza-line)';
                card.style.borderRadius = '6px';
                card.style.padding = '10px';
                card.style.display = 'flex';
                card.style.flexDirection = 'column';
                card.style.gap = '6px';
                keys.forEach(function (key) {
                    var input = key === 'answer' || key === 'desc'
                        ? textArea(item[key] || '', function (v) { item[key] = v; onChange(items); }, 2)
                        : textInput(item[key] || '', function (v) { item[key] = v; onChange(items); });
                    card.appendChild(field(key, input));
                });
                var rm = document.createElement('button');
                rm.type = 'button';
                rm.className = 'cza-btn cza-btn--danger cza-btn--sm';
                rm.textContent = 'Remove item';
                rm.addEventListener('click', function () {
                    items.splice(index, 1);
                    onChange(items);
                    redraw();
                });
                card.appendChild(rm);
                wrap.appendChild(card);
            });
            var add = document.createElement('button');
            add.type = 'button';
            add.className = 'cza-btn cza-btn--ghost cza-btn--sm';
            add.textContent = 'Add item';
            add.addEventListener('click', function () {
                var blank = {};
                keys.forEach(function (k) { blank[k] = ''; });
                items.push(blank);
                onChange(items);
                redraw();
            });
            wrap.appendChild(add);
        }
        redraw();
        return wrap;
    }

    function renderWidgetFields(widget) {
        var props = widget.props || (widget.props = {});
        var type = widget.type;

        function bind(key, input) {
            inspectorFields.appendChild(field(key, input));
        }

        if (type === 'heading') {
            bind('Text', textInput(props.text, function (v) { props.text = v; }));
            bind('Level', selectInput(props.level, [['1', 'H1'], ['2', 'H2'], ['3', 'H3']], function (v) { props.level = v; }));
            bind('Align', selectInput(props.align, [['left', 'Left'], ['center', 'Center'], ['right', 'Right']], function (v) { props.align = v; }));
        } else if (type === 'text') {
            bind('Text', textArea(props.text, function (v) { props.text = v; }, 5));
            bind('Align', selectInput(props.align, [['left', 'Left'], ['center', 'Center'], ['right', 'Right']], function (v) { props.align = v; }));
        } else if (type === 'button') {
            bind('Label', textInput(props.label, function (v) { props.label = v; }));
            bind('URL', textInput(props.url, function (v) { props.url = v; }));
            bind('Style', selectInput(props.style, [['primary', 'Primary'], ['secondary', 'Secondary'], ['ghost', 'Ghost']], function (v) { props.style = v; }));
            bind('Align', selectInput(props.align, [['left', 'Left'], ['center', 'Center'], ['right', 'Right']], function (v) { props.align = v; }));
        } else if (type === 'image') {
            bind('Image path / URL', textInput(props.src, function (v) { props.src = v; }));
            bind('Alt text', textInput(props.alt, function (v) { props.alt = v; }));
            var upload = document.createElement('input');
            upload.type = 'file';
            upload.accept = 'image/png,image/jpeg,image/webp';
            upload.addEventListener('change', function () {
                if (!upload.files || !upload.files[0]) { return; }
                var body = new FormData();
                body.append('image', upload.files[0]);
                fetch(uploadUrl, {
                    method: 'POST',
                    body: body,
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    credentials: 'same-origin',
                }).then(function (r) { return r.json().then(function (data) { return { ok: r.ok, data: data }; }); })
                    .then(function (res) {
                        if (!res.ok || !res.data.src) {
                            showError((res.data && res.data.message) || 'Upload failed.');
                            return;
                        }
                        props.src = res.data.src;
                        showError('');
                        renderInspector();
                    })
                    .catch(function () { showError('Upload failed.'); });
            });
            inspectorFields.appendChild(field('Upload', upload));
        } else if (type === 'spacer') {
            bind('Size', selectInput(props.size, [['none', 'None'], ['sm', 'Small'], ['md', 'Medium'], ['lg', 'Large'], ['xl', 'Extra large']], function (v) { props.size = v; }));
        } else if (type === 'hero' || type === 'cta') {
            bind('Title', textInput(props.title, function (v) { props.title = v; }));
            bind('Subtitle', textArea(props.subtitle, function (v) { props.subtitle = v; }, 3));
            bind('Button label', textInput(props.button_label, function (v) { props.button_label = v; }));
            bind('Button URL', textInput(props.button_url, function (v) { props.button_url = v; }));
            if (type === 'hero') {
                bind('Align', selectInput(props.align, [['left', 'Left'], ['center', 'Center'], ['right', 'Right']], function (v) { props.align = v; }));
            }
        } else if (type === 'domain-search' || type === 'hosting-plans') {
            bind('Title', textInput(props.title, function (v) { props.title = v; }));
            bind('Subtitle', textArea(props.subtitle, function (v) { props.subtitle = v; }, 2));
        } else if (type === 'features') {
            bind('Title', textInput(props.title, function (v) { props.title = v; }));
            bind('Subtitle', textArea(props.subtitle, function (v) { props.subtitle = v; }, 2));
            if (!Array.isArray(props.items)) { props.items = []; }
            inspectorFields.appendChild(field('Items', renderItemsEditor(props.items, ['icon', 'title', 'desc'], function (items) { props.items = items; })));
        } else if (type === 'steps') {
            bind('Title', textInput(props.title, function (v) { props.title = v; }));
            if (!Array.isArray(props.items)) { props.items = []; }
            inspectorFields.appendChild(field('Items', renderItemsEditor(props.items, ['title', 'desc'], function (items) { props.items = items; })));
        } else if (type === 'faq') {
            bind('Title', textInput(props.title, function (v) { props.title = v; }));
            if (!Array.isArray(props.items)) { props.items = []; }
            inspectorFields.appendChild(field('Items', renderItemsEditor(props.items, ['question', 'answer'], function (items) { props.items = items; })));
        } else if (type === 'html') {
            bind('HTML', textArea(props.html, function (v) { props.html = v; }, 8));
        }
    }

    function render() {
        renderOutline();
        renderInspector();
    }

    function refreshPreview() {
        root.querySelectorAll('[data-cz-website-preview] iframe').forEach(function (frame) {
            frame.src = frame.src;
        });
    }

    function postJson(url, payload) {
        return fetch(url, {
            method: 'POST',
            body: JSON.stringify(payload),
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest',
            },
            credentials: 'same-origin',
        }).then(function (response) {
            return response.json().catch(function () { return {}; }).then(function (data) {
                return { ok: response.ok, status: response.status, data: data };
            });
        });
    }

    var addSectionBtn = root.querySelector('[data-cz-add-section]');
    if (addSectionBtn) {
        addSectionBtn.addEventListener('click', function () {
            doc.sections = doc.sections || [];
            doc.sections.push(newSection());
            selected = { kind: 'section', sectionIndex: doc.sections.length - 1 };
            setStatus('Draft — Save to publish.');
            render();
        });
    }

    root.querySelectorAll('[data-cz-add-widget]').forEach(function (button) {
        button.addEventListener('click', function () {
            var type = button.getAttribute('data-cz-add-widget');
            if (!doc.sections || doc.sections.length === 0) {
                doc.sections = [newSection()];
                selected = { kind: 'section', sectionIndex: 0 };
            }
            var sIndex = selected ? selected.sectionIndex : 0;
            var cIndex = (selected && typeof selected.columnIndex === 'number') ? selected.columnIndex : 0;
            var section = doc.sections[sIndex];
            if (!section) { return; }
            ensureColumns(section);
            if (!section.columns[cIndex]) { cIndex = 0; }
            section.columns[cIndex].widgets.push(newWidget(type));
            selected = {
                kind: 'widget',
                sectionIndex: sIndex,
                columnIndex: cIndex,
                widgetIndex: section.columns[cIndex].widgets.length - 1,
            };
            setStatus('Draft — Save to publish.');
            render();
        });
    });

    var saveBtn = root.querySelector('[data-cz-save]');
    if (saveBtn) {
        saveBtn.addEventListener('click', function () {
            showError('');
            setStatus('Saving…');
            postJson(saveUrl, { document: doc }).then(function (res) {
                if (!res.ok) {
                    var msg = 'Could not save homepage.';
                    if (res.data && res.data.message) { msg = res.data.message; }
                    if (res.data && res.data.errors) {
                        var first = Object.values(res.data.errors)[0];
                        if (Array.isArray(first) && first[0]) { msg = first[0]; }
                    }
                    showError(msg);
                    setStatus('Save failed.');
                    return;
                }
                if (res.data.document) { doc = res.data.document; }
                var banner = root.querySelector('[data-cz-seed-banner]');
                if (banner) { banner.remove(); }
                showError('');
                setStatus('Homepage saved.');
                render();
                refreshPreview();
            }).catch(function () {
                showError('Could not save homepage.');
                setStatus('Save failed.');
            });
        });
    }

    var resetBtn = root.querySelector('[data-cz-reset]');
    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            var confirmMsg = resetBtn.getAttribute('data-cz-confirm');
            if (confirmMsg && !window.confirm(confirmMsg)) { return; }
            postJson(resetUrl, {}).then(function (res) {
                if (!res.ok) {
                    showError('Could not reset homepage.');
                    return;
                }
                doc = res.data.document || { schema: 1, sections: [] };
                selected = null;
                setStatus('Using PNLCS homepage sections.');
                showError('');
                render();
                refreshPreview();
            });
        });
    }

    var seedBtn = root.querySelector('[data-cz-seed]');
    if (seedBtn) {
        seedBtn.addEventListener('click', function () {
            postJson(seedUrl, {}).then(function (res) {
                if (!res.ok || !res.data.document) {
                    showError('Could not seed from PNLCS sections.');
                    return;
                }
                doc = res.data.document;
                selected = null;
                setStatus('Draft seeded — Save to publish.');
                showError('');
                render();
            });
        });
    }

    render();
})();
