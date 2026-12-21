const test = require('node:test');
const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const { join } = require('node:path');

const view = name => readFileSync(join(__dirname, '..', 'views', `${name}.blade.php`), 'utf8');
const meta = view('partials/seo-meta');

for (const [name, model, fallback] of [
    ['welcome', 'czView', 'client.welcome.meta_title_suffix'],
    ['client/auth/split', 'czView', "yieldContent('auth-title'"],
    ['client/layouts/app', 'cz', "yieldContent('title'"],
]) {
    test(`${name} delegates the document title without replacing page sections`, () => {
        const head = view(name).split('</head>')[0];
        assert.ok(head.includes(name === 'welcome' ? "Theme::viewModel('home')" :
            'Theme::viewModel(request()->route()?->getName())'));
        const include = head.match(/@include\('partials\.seo-meta', \[([\s\S]*?)\n\s*\]\)/)?.[1];
        assert.ok(include?.includes(`'czSeo' => $${model}['seo'] ?? null`));
        assert.ok(include.includes("'czDocumentTitle' =>") && include.includes(fallback));
        assert.doesNotMatch(head, /<title>|@section\(['"](?:title|meta_description)['"]/);
    });
}

test('core includes keep their own title and seo_own bypasses Studio metadata', () => {
    assert.match(meta, /@if\(isset\(\$czDocumentTitle\)\)[\s\S]*hasSection\('seo_own'\) \? '' :[\s\S]*<title>{{ \$seoTitle }}<\/title>\s*@endif/);
    const guarded = meta.split("@unless($__env->hasSection('seo_own'))");
    assert.doesNotMatch(guarded[0], /<meta /);
    assert.match(guarded[1], /html_entity_decode\(\(string\) \$title/);
    assert.match(guarded[1], /@endunless\s*$/);
});

test('Studio fields fill defaults while page-owned descriptions win across social tags', () => {
    assert.match(meta, /\$routeTitle !== '' \? \$routeTitle : \(\$studioTitle !== '' \? \$studioTitle : \$czDocumentTitle\)/);
    assert.match(meta, /\$pageDescription = trim\(\$__env->yieldContent\('meta_description'\)\) \?: null;/);
    assert.match(meta, /\$description \?\?= \$pageDescription;/);
    assert.match(meta, /\$pageDescription \?\? \(\$studioDescription !== '' \? \$studioDescription : \$description\)/);
    assert.match(meta, /Seo::description\(\s*\$pageDescription \?\? \(\$studioDescription !== '' \? \$studioDescription : \$description\)\s*\)/);
    assert.match(meta, /\$studioImage !== '' \? url\(\$studioImage\) : \\App\\Support\\Seo::image\(\)/);
    assert.ok(meta.includes('name="description" content="{{ $seoDescription }}"'));
    for (const field of ['Title', 'Description', 'Image']) {
        for (const prefix of ['property="og:', 'name="twitter:']) {
            assert.ok(meta.includes(`${prefix}${field.toLowerCase()}" content="{{ $seo${field} }}"`));
        }
    }
});

test('client icons load in head, homepage leaves toggling to shared code, registration escapes inline JSON', () => {
    const [head, body] = view('client/layouts/app').split('</head>');
    assert.match(head, /remixicon\.css/);
    assert.doesNotMatch(body, /remixicon\.css/);
    assert.doesNotMatch(view('welcome'), /toggleDarkMode|mobileMenu/);
    const map = view('client/auth/register').match(/json_encode\([^)]+PHONE_PREFIXES[^)]+\)/)?.[0];
    for (const flag of ['TAG', 'AMP', 'APOS', 'QUOT']) assert.ok(map?.includes(`JSON_HEX_${flag}`));
});
