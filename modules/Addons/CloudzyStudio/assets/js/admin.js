/*
 * Cloudzy Studio - the small amount of behaviour the page editor needs:
 * add a section from a template, reorder it, remove it, reflect its enabled
 * state. The editor works without this file for existing sections; only the
 * add/reorder controls need it.
 */
(function () {
    'use strict';

    var list = document.getElementById('cza-blocks');
    if (!list) { return; }

    var counter = list.querySelectorAll('.cza-block').length;
    var addType = document.getElementById('cza-add-type');
    var addButton = document.getElementById('cza-add');

    function nextIndex() {
        counter += 1;
        return 'n' + Date.now().toString(36) + counter;
    }

    function bind(block) {
        var remove = block.querySelector('[data-remove]');
        if (remove) {
            remove.addEventListener('click', function () {
                if (window.confirm('Remove this section?')) { block.remove(); }
            });
        }

        block.querySelectorAll('[data-move]').forEach(function (button) {
            button.addEventListener('click', function () {
                if (button.getAttribute('data-move') === 'up' && block.previousElementSibling) {
                    list.insertBefore(block, block.previousElementSibling);
                }
                if (button.getAttribute('data-move') === 'down' && block.nextElementSibling) {
                    list.insertBefore(block.nextElementSibling, block);
                }
            });
        });

        var enabled = block.querySelector('input[type="checkbox"][name$="[enabled]"]');
        if (enabled) {
            enabled.addEventListener('change', function () {
                block.setAttribute('data-enabled', enabled.checked ? '1' : '0');
            });
        }
    }

    list.querySelectorAll('.cza-block').forEach(bind);

    if (addButton && addType) {
        addButton.addEventListener('click', function () {
            var template = document.querySelector('template[data-block-template="' + addType.value + '"]');
            if (!template) { return; }

            var index = nextIndex();
            var markup = template.innerHTML.split('__INDEX__').join(index);
            var holder = document.createElement('div');
            holder.innerHTML = markup.trim();
            var block = holder.firstElementChild;
            if (!block) { return; }

            var id = block.querySelector('input[name="sections[' + index + '][id]"]');
            if (id) { id.value = 'blk_' + index; }

            var empty = list.querySelector('.cza-empty');
            if (empty) { empty.remove(); }

            list.appendChild(block);
            bind(block);
            block.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    }
})();
