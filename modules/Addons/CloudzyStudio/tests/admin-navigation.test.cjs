const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');
const read = file => fs.readFileSync(require.resolve('../' + file), 'utf8');

test('admin action menus float above content and scroll within the viewport', () => {
    const css = read('Support/Head.php');
    const rule = css.match(/\.navigation\.clearfix \.nav-right-items > ul > li\.has-dropdown > ul\.dropdown-menu\{([^}]+)\}/);
    assert.ok(rule);
    assert.match(rule[1], /position:absolute !important/);
    assert.match(rule[1], /overflow:auto/);
    assert.match(rule[1], /max-height:\d+vh/);
});

test('Setup closes the mobile panel, respects desktop handling and returns focus on Escape', () => {
    const hooks = read('hooks.php');
    const code = hooks.slice(hooks.indexOf('var navBar ='), hooks.indexOf('})();', hooks.indexOf('var navBar =')));
    let desktop = true, expanded, focused = false, panelOpen = true;
    const events = {};
    const trigger = {
        setAttribute: (_, value) => { expanded = value; },
        focus: () => { focused = true; },
    };
    const item = trigger.parentElement = {
        closest: () => true,
        querySelector: () => trigger,
        classList: {
            contains: () => expanded === 'true',
            toggle: (_, value) => { expanded = String(value); },
            remove: () => { expanded = 'false'; },
        },
    };
    const bar = {
        addEventListener: (_, callback) => { events.open = callback; },
        contains: () => true,
        querySelectorAll: () => expanded === 'true' ? [item] : [],
        querySelector: selector => selector === '.navbar-collapse.open'
            ? { classList: { remove: () => { panelOpen = false; } } }
            : trigger,
    };
    const document = {
        querySelector: () => bar,
        addEventListener: (name, callback) => { events[name] = callback; },
    };
    vm.runInNewContext(code, { document, window: { matchMedia: () => ({ matches: desktop }) } });
    const click = () => events.open({
        target: { closest: selector => selector === '.has-dropdown > a' ? trigger : null },
        preventDefault() { assert.equal(desktop, false); },
    });
    click();
    assert.equal(panelOpen, true);
    desktop = false;
    click();
    assert.equal(panelOpen, false);
    assert.equal(expanded, 'true');
    events.keydown({ key: 'Escape' });
    assert.equal(expanded, 'false');
    assert.equal(focused, true);
});
