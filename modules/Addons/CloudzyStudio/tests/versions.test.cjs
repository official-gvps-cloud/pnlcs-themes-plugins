const test = require('node:test');
const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const { join } = require('node:path');

const moduleSource = readFileSync(join(__dirname, '..', 'CloudzyStudioModule.php'), 'utf8');
const theme = JSON.parse(readFileSync(join(__dirname, '..', '..', '..', '..', 'themes', 'cloudzy', 'theme.json'), 'utf8'));

const parts = version => version.split('.').map(Number);
const compare = (a, b) => {
    const left = parts(a);
    const right = parts(b);
    for (let i = 0; i < Math.max(left.length, right.length); i++) {
        const diff = (left[i] || 0) - (right[i] || 0);
        if (diff !== 0) return diff;
    }
    return 0;
};

test('release versions stay above the historical high-water marks', () => {
    const constant = moduleSource.match(/public const VERSION = '([^']+)'/)[1];
    const method = moduleSource.match(/function getVersion\(\): string\s*\{\s*return '([^']+)'/)[1];
    const changelogTop = moduleSource.match(/'version' => '([^']+)'/)[1];

    assert.equal(constant, method);
    assert.equal(changelogTop, constant);
    assert.ok(compare(constant, '1.4.5') > 0, `Studio ${constant} must stay above 1.4.5`);
    assert.ok(compare(theme.version, '1.2.2') > 0, `Theme ${theme.version} must stay above 1.2.2`);
    assert.ok(compare(theme.asset_version, '1.3.3') > 0, `asset_version ${theme.asset_version} must stay above 1.3.3`);
});
