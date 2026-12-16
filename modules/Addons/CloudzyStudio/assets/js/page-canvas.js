/*
 * Cloudzy Studio — Website canvas script (runs INSIDE the preview iframe).
 *
 * The parent page (page-builder.js) owns the document and all mutations.
 * This script only turns the iframe DOM into an editor surface:
 *   - click selects a section / column / widget and tells the parent;
 *   - dragging a widget or section inside the canvas tells the parent where
 *     it was dropped;
 *   - contenteditable fields report their new text to the parent;
 *   - the column resizers report the requested span split.
 * The parent re-renders the canvas after every accepted change.
 */
(function () {
    'use strict';

    if (!document.querySelector('[data-cz-section-id]') && !document.querySelector('[data-cz-add-section]')) {
        return;
    }

    function post(message) {
        message.__czCanvas = true;
        window.parent.postMessage(message, window.location.origin);
    }

    function closestWidget(el) { return el.closest('[data-cz-widget-id]'); }
    function closestColumn(el) { return el.closest('[data-cz-col-id]'); }
    function closestSection(el) { return el.closest('[data-cz-section-id]'); }

    /* ── Selection ─────────────────────────────────────────────────────── */
    function clearSelection() {
        document.querySelectorAll('.czw-is-selected').forEach(function (el) {
            el.classList.remove('czw-is-selected');
        });
    }

    function select(kind, id) {
        clearSelection();
        var el = null;
        if (kind === 'section') { el = document.querySelector('[data-cz-section-id="' + cssEscape(id) + '"]'); }
        if (kind === 'column') { el = document.querySelector('[data-cz-col-id="' + cssEscape(id) + '"]'); }
        if (kind === 'widget') { el = document.querySelector('[data-cz-widget-id="' + cssEscape(id) + '"]'); }
        if (el) { el.classList.add('czw-is-selected'); }
    }

    function cssEscape(value) {
        if (window.CSS && CSS.escape) { return CSS.escape(String(value)); }
        return String(value).replace(/["\\]/g, '\\$&');
    }

    document.addEventListener('click', function (event) {
        if (event.target.closest('[data-cz-edit]')) {
            // Inline editing: select the widget, do not treat as a navigation click.
            event.preventDefault();
            var w = closestWidget(event.target);
            if (w) { post({ type: 'select', kind: 'widget', id: w.getAttribute('data-cz-widget-id') }); }
            return;
        }
        var widget = closestWidget(event.target);
        if (widget) {
            event.preventDefault();
            post({ type: 'select', kind: 'widget', id: widget.getAttribute('data-cz-widget-id') });
            return;
        }
        var col = closestColumn(event.target);
        if (col) {
            event.preventDefault();
            post({ type: 'select', kind: 'column', id: col.getAttribute('data-cz-col-id') });
            return;
        }
        var section = closestSection(event.target);
        if (section) {
            event.preventDefault();
            post({ type: 'select', kind: 'section', id: section.getAttribute('data-cz-section-id') });
        }
    });

    /* Links inside the canvas must never navigate away while editing. */
    document.addEventListener('click', function (event) {
        var a = event.target.closest('a[href]');
        if (a) { event.preventDefault(); }
    }, true);

    /* ── Inline editing ────────────────────────────────────────────────── */
    document.querySelectorAll('[data-cz-edit]').forEach(function (el) {
        el.addEventListener('input', function () {
            var widget = closestWidget(el);
            if (!widget) { return; }
            post({
                type: 'inline-edit',
                widgetId: widget.getAttribute('data-cz-widget-id'),
                path: el.getAttribute('data-cz-edit'),
                value: el.textContent
            });
        });
        el.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' && !event.shiftKey && el.tagName !== 'P' && el.tagName !== 'DIV') {
                event.preventDefault();
                el.blur();
            }
        });
    });

    /* ── Drag & drop inside the canvas ─────────────────────────────────── */
    var dragPayload = null;

    function widgetPayload(widget) {
        var section = closestSection(widget);
        var col = closestColumn(widget);
        return {
            kind: 'widget',
            sectionId: section ? section.getAttribute('data-cz-section-id') : '',
            columnId: col ? col.getAttribute('data-cz-col-id') : '',
            widgetId: widget.getAttribute('data-cz-widget-id')
        };
    }

    document.querySelectorAll('[data-cz-widget-id]').forEach(function (widget) {
        widget.setAttribute('draggable', 'true');
        widget.addEventListener('dragstart', function (event) {
            dragPayload = widgetPayload(widget);
            event.dataTransfer.setData('application/x-cz-widget', JSON.stringify(dragPayload));
            event.dataTransfer.effectAllowed = 'move';
            widget.classList.add('czw-is-dragging');
            document.body.classList.add('czw-is-dragging');
        });
        widget.addEventListener('dragend', function () {
            widget.classList.remove('czw-is-dragging');
            document.body.classList.remove('czw-is-dragging');
            document.querySelectorAll('.czw-is-drop-target').forEach(function (el) { el.classList.remove('czw-is-drop-target'); });
            dragPayload = null;
        });
    });

    document.querySelectorAll('[data-cz-section-id]').forEach(function (section) {
        var bar = section.querySelector(':scope > .czw-edit-section-bar');
        if (!bar) { return; }
        bar.addEventListener('dragstart', function (event) {
            dragPayload = { kind: 'section', sectionId: section.getAttribute('data-cz-section-id') };
            event.dataTransfer.setData('application/x-cz-section', JSON.stringify(dragPayload));
            event.dataTransfer.effectAllowed = 'move';
            section.classList.add('czw-is-dragging');
            document.body.classList.add('czw-is-dragging');
        });
        bar.addEventListener('dragend', function () {
            section.classList.remove('czw-is-dragging');
            document.body.classList.remove('czw-is-dragging');
            dragPayload = null;
        });
        // The bar's buttons.
        bar.querySelectorAll('[data-cz-section-move]').forEach(function (btn) {
            btn.addEventListener('click', function (event) {
                event.stopPropagation();
                post({ type: 'section-move', sectionId: section.getAttribute('data-cz-section-id'), direction: btn.getAttribute('data-cz-section-move') });
            });
        });
        var dup = bar.querySelector('[data-cz-section-dup]');
        if (dup) { dup.addEventListener('click', function (event) { event.stopPropagation(); post({ type: 'section-duplicate', sectionId: section.getAttribute('data-cz-section-id') }); }); }
        var del = bar.querySelector('[data-cz-section-del]');
        if (del) { del.addEventListener('click', function (event) { event.stopPropagation(); post({ type: 'section-delete', sectionId: section.getAttribute('data-cz-section-id') }); }); }
    });

    /* Drop targets: every column, plus the "add section" strip. */
    function hasType(event, type) {
        try { return event.dataTransfer && Array.from(event.dataTransfer.types || []).indexOf(type) !== -1; }
        catch (e) { return false; }
    }

    function paletteType(event) {
        try { return event.dataTransfer.getData('application/x-cz-palette'); } catch (e) { return ''; }
    }

    function dropIndexInColumn(col, clientY) {
        var targetIndex = col.querySelectorAll(':scope > [data-cz-widget-id]').length;
        var widgets = col.querySelectorAll(':scope > [data-cz-widget-id]');
        for (var i = 0; i < widgets.length; i++) {
            var rect = widgets[i].getBoundingClientRect();
            if (clientY < rect.top + rect.height / 2) { targetIndex = i; break; }
        }
        return targetIndex;
    }

    document.querySelectorAll('[data-cz-col-id]').forEach(function (col) {
        col.addEventListener('dragover', function (event) {
            if (!dragPayload && !hasType(event, 'application/x-cz-widget') && !hasType(event, 'application/x-cz-palette')) { return; }
            event.preventDefault();
            event.dataTransfer.dropEffect = hasType(event, 'application/x-cz-palette') ? 'copy' : 'move';
            document.querySelectorAll('.czw-is-drop-target').forEach(function (el) { if (el !== col) { el.classList.remove('czw-is-drop-target'); } });
            col.classList.add('czw-is-drop-target');
        });
        col.addEventListener('dragleave', function (event) {
            if (!col.contains(event.relatedTarget)) { col.classList.remove('czw-is-drop-target'); }
        });
        col.addEventListener('drop', function (event) {
            event.preventDefault();
            col.classList.remove('czw-is-drop-target');

            var to = {
                sectionId: col.closest('[data-cz-section-id]').getAttribute('data-cz-section-id'),
                columnId: col.getAttribute('data-cz-col-id'),
                index: dropIndexInColumn(col, event.clientY)
            };

            var palette = paletteType(event);
            if (palette) {
                post({ type: 'palette-drop', widgetType: palette, to: to });
                return;
            }

            var raw = event.dataTransfer.getData('application/x-cz-widget');
            var payload = raw ? JSON.parse(raw) : dragPayload;
            if (!payload || payload.kind !== 'widget') { return; }
            post({ type: 'widget-drop', from: payload, to: to });
        });
    });

    /* Dropping a widget on the "add section" strip appends a new section. */
    var addStrip = document.querySelector('[data-cz-add-section]');
    if (addStrip) {
        addStrip.addEventListener('dragover', function (event) {
            if (dragPayload && dragPayload.kind === 'widget') { event.preventDefault(); }
            else if (hasType(event, 'application/x-cz-palette')) { event.preventDefault(); }
        });
        addStrip.addEventListener('drop', function (event) {
            event.preventDefault();
            var palette = paletteType(event);
            if (palette) {
                post({ type: 'palette-drop-new-section', widgetType: palette });
                return;
            }
            var raw = event.dataTransfer.getData('application/x-cz-widget');
            var payload = raw ? JSON.parse(raw) : dragPayload;
            if (payload && payload.kind === 'widget') {
                post({ type: 'widget-drop-new-section', from: payload });
            }
        });
        var addBtn = addStrip.querySelector('[data-cz-add-section-btn]');
        if (addBtn) {
            addBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                post({ type: 'add-section' });
            });
        }
    }

    /* Section reordering: drag a section by its bar onto another section. */
    document.querySelectorAll('[data-cz-section-id]').forEach(function (section) {
        section.addEventListener('dragover', function (event) {
            var raw = event.dataTransfer && Array.from(event.dataTransfer.types || []).indexOf('application/x-cz-section') !== -1;
            if (!raw) { return; }
            event.preventDefault();
        });
        section.addEventListener('drop', function (event) {
            var raw = event.dataTransfer.getData('application/x-cz-section');
            if (!raw) { return; }
            event.preventDefault();
            event.stopPropagation();
            var payload = JSON.parse(raw);
            if (payload.kind !== 'section') { return; }
            var rect = section.getBoundingClientRect();
            var before = event.clientY < rect.top + rect.height / 2;
            post({ type: 'section-drop', fromId: payload.sectionId, toId: section.getAttribute('data-cz-section-id'), before: before });
        });
    });

    /* ── Column resizers ───────────────────────────────────────────────── */
    document.querySelectorAll('[data-cz-resize]').forEach(function (handle) {
        handle.addEventListener('mousedown', function (event) {
            event.preventDefault();
            event.stopPropagation();
            var col = handle.closest('[data-cz-col-id]');
            var grid = col.closest('[data-cz-grid]');
            var cols = Array.from(grid.querySelectorAll(':scope > [data-cz-col-id]'));
            var index = cols.indexOf(col);
            if (index < 0 || index >= cols.length - 1) { return; }

            var startX = event.clientX;
            var a = parseInt(col.getAttribute('data-cz-col-span') || '6', 10);
            var b = parseInt(cols[index + 1].getAttribute('data-cz-col-span') || '6', 10);
            var total = a + b;
            var gridWidth = grid.getBoundingClientRect().width || 1;

            function onMove(moveEvent) {
                var delta = ((moveEvent.clientX - startX) / gridWidth) * 12;
                var nextA = Math.round(a + delta);
                nextA = Math.max(1, Math.min(total - 1, nextA));
                col.style.setProperty('--cz-span', String(nextA));
                cols[index + 1].style.setProperty('--cz-span', String(total - nextA));
                col.setAttribute('data-cz-col-span', String(nextA));
                cols[index + 1].setAttribute('data-cz-col-span', String(total - nextA));
            }
            function onUp() {
                document.removeEventListener('mousemove', onMove);
                document.removeEventListener('mouseup', onUp);
                var spans = cols.map(function (c) { return parseInt(c.getAttribute('data-cz-col-span') || '1', 10); });
                post({
                    type: 'column-resize',
                    sectionId: col.closest('[data-cz-section-id]').getAttribute('data-cz-section-id'),
                    spans: spans
                });
            }
            document.addEventListener('mousemove', onMove);
            document.addEventListener('mouseup', onUp);
        });
    });

    /* ── Messages from the parent ──────────────────────────────────────── */
    window.addEventListener('message', function (event) {
        if (event.origin !== window.location.origin) { return; }
        var data = event.data || {};
        if (data.__czParent !== true) { return; }

        if (data.type === 'select') {
            select(data.kind, data.id);
        } else if (data.type === 'clear-selection') {
            clearSelection();
        } else if (data.type === 'highlight-drop') {
            // The parent is dragging from its palette: highlight the column
            // under the pointer (handled by the parent's own hover tracking).
        }
    });

    /* Tell the parent the canvas is ready. */
    post({ type: 'ready' });
})();
