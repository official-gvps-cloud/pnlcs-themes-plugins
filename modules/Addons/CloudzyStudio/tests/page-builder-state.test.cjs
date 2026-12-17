const test = require('node:test');
const assert = require('node:assert/strict');
const state = require('../assets/js/page-builder-state.js');

const serialize = (value) => JSON.stringify(value);

test('save response preserves edits made after the request snapshot and keeps them dirty', () => {
    const sent = { sections: [{ title: 'before save' }] };
    const editedWhileSaving = { sections: [{ title: 'after save started' }] };
    const sanitizedServerResponse = { sections: [{ title: 'before save', normalized: true }] };
    const result = state.reconcileSave(editedWhileSaving, serialize(sent), sanitizedServerResponse, serialize);

    assert.equal(result.document, editedWhileSaving);
    assert.equal(result.savedJson, serialize(sent));
    assert.notEqual(serialize(result.document), result.savedJson);
    assert.equal(result.adopted, false);
});

test('Library drafts begin dirty with the published page as an undoable base', () => {
    const result = state.initialHistory('{"sections":[]}', '{"sections":[{"id":"library"}]}', true);
    assert.deepEqual(result.entries, ['{"sections":[]}', '{"sections":[{"id":"library"}]}']);
    assert.equal(result.index, 1);
    assert.deepEqual(state.initialHistory('same', 'same', true), { entries: ['same'], index: 0 });
});

test('dirty revision restore requires confirmation and leaves a clean restore unblocked', () => {
    let promptCount = 0;
    assert.equal(state.confirmDirtyAction(false, () => { promptCount += 1; return false; }), true);
    assert.equal(promptCount, 0);
    assert.equal(state.confirmDirtyAction(true, () => { promptCount += 1; return false; }), false);
    assert.equal(state.confirmDirtyAction(true, () => { promptCount += 1; return true; }), true);
    assert.equal(promptCount, 2);
});

test('save response adopts the server document only when the editor stayed unchanged', () => {
    const sent = { sections: [{ title: 'saved' }] };
    const server = { sections: [{ title: 'saved', normalized: true }] };
    const result = state.reconcileSave(sent, serialize(sent), server, serialize);

    assert.equal(result.document, server);
    assert.equal(result.savedJson, serialize(server));
    assert.equal(result.adopted, true);
});
