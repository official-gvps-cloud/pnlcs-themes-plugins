const test = require('node:test');
const assert = require('node:assert/strict');
const { readFileSync, existsSync } = require('node:fs');
const { join, resolve } = require('node:path');
const { spawnSync } = require('node:child_process');

const view = name => readFileSync(join(__dirname, '..', 'views', `${name}.blade.php`), 'utf8');
const meta = view('partials/seo-meta');

// Compiled-Blade render of the SEO partial (same harness as content.test.cjs):
// no Laravel bootstrap, DB or view cache. The partial only needs $__env,
// Seo/url/company helpers and the $czSeo/$czDocumentTitle/$description vars,
// all stubbed below. Skips unless a PNLCS_ROOT with vendor/autoload.php is set.
const php = process.env.PHP_BINARY || 'php';
const root = process.env.PNLCS_ROOT || resolve(__dirname, '../../..');
const rendered = {
    skip: existsSync(join(root, 'vendor/autoload.php')) ? false
        : 'Set PNLCS_ROOT to a PNLCS installation with vendor/autoload.php and PHP_BINARY if php is outside PATH.',
};

const runner = String.raw`
namespace App\Support {
    class Seo {
        public static function description(string $text): string { return $text; }
        public static function image(): string { return 'https://example.test/og-default.png'; }
        public static function twitter(): string { return ''; }
        public static function ogLocale(): string { return 'en_US'; }
    }
    class SocialProfiles {
        public static function all(): array { return []; }
    }
}
namespace {
    function __($key) { return $key; }
    function e($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
    function company_name() { return 'Example Hosting'; }
    function request() {
        return new class {
            public function routeIs(string $route): bool { return false; }
        };
    }
    function url($path = null) {
        if ($path === null) {
            return new class {
                public function current(): string { return 'https://example.test/current-page'; }
            };
        }
        return 'https://example.test/' . ltrim((string) $path, '/');
    }
    require $argv[1].'/vendor/autoload.php';
    $blade = new Illuminate\View\Compilers\BladeCompiler(new Illuminate\Filesystem\Filesystem(), sys_get_temp_dir());
    $compiled = $blade->compileString(file_get_contents($argv[2]));
    $results = [];
    foreach (json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR) as $row) {
        $__env = new class {
            public array $sections = [];
            public function hasSection(string $name): bool { return isset($this->sections[$name]); }
            public function yieldContent(string $name, $default = '') { return $this->sections[$name] ?? $default; }
        };
        $__env->sections = $row['sections'] ?? [];
        $czSeo = $row['czSeo'] ?? null;
        $czDocumentTitle = $row['czDocumentTitle'] ?? null;
        $description = $row['description'] ?? '';
        $type = $row['type'] ?? null;
        ob_start();
        eval('?>'.$compiled);
        $results[] = ob_get_clean();
    }
    echo json_encode($results, JSON_THROW_ON_ERROR);
}
`;

function renderSeo(rows) {
    const file = join(__dirname, '../views/partials', 'seo-meta.blade.php');
    const result = spawnSync(php, ['-r', runner, '--', root, file], {
        input: JSON.stringify(rows), encoding: 'utf8',
    });
    if (result.error) throw result.error;
    assert.equal(result.status, 0, result.stderr || result.stdout);
    return JSON.parse(result.stdout);
}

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

test('compiled seo-meta renders exactly one title and page titles beat Studio overrides', rendered, () => {
    const [html] = renderSeo([
        {
            czSeo: { title: 'Studio Title', description: 'Studio description', image: '' },
            czDocumentTitle: 'Home — Example Hosting',
            description: 'Fallback description',
            sections: { title: 'Dashboard' },
        },
    ]);
    assert.equal((html.match(/<title>/g) || []).length, 1);
    assert.match(html, /<title>Home — Example Hosting<\/title>/);
    assert.doesNotMatch(html, /Studio Title/);
    assert.match(html, /property="og:title" content="Home — Example Hosting"/);
});

test('compiled seo-meta prefers the page meta_description while Studio fills only missing defaults', rendered, () => {
    const rows = [
        {
            czSeo: { title: 'T', description: 'Studio description', image: 'branding/cloudzy/hero.png' },
            czDocumentTitle: 'Page — Example Hosting',
            description: 'Fallback description',
            sections: { title: 'Page', meta_description: 'Page description.' },
        },
        {
            czSeo: { title: 'T', description: 'Studio description', image: '' },
            czDocumentTitle: 'Page — Example Hosting',
            description: 'Fallback description',
            sections: { title: 'Page' },
        },
        {
            czSeo: null,
            czDocumentTitle: 'Page — Example Hosting',
            description: 'Fallback description',
            sections: { title: 'Page' },
        },
    ];
    const [pageWins, studioFills, viewDefault] = renderSeo(rows);
    for (const html of [pageWins, studioFills, viewDefault]) {
        assert.equal((html.match(/<title>/g) || []).length, 1);
    }
    // Page-owned description wins across description, Open Graph and Twitter.
    for (const tag of [
        '<meta name="description" content="Page description.">',
        '<meta property="og:description" content="Page description.">',
        '<meta name="twitter:description" content="Page description.">',
    ]) {
        assert.ok(pageWins.includes(tag), tag);
    }
    assert.ok(pageWins.includes('<meta property="og:image" content="https://example.test/branding/cloudzy/hero.png">'));
    // Studio fills the gap when the page owns no description.
    for (const tag of [
        '<meta name="description" content="Studio description">',
        '<meta property="og:description" content="Studio description">',
        '<meta name="twitter:description" content="Studio description">',
    ]) {
        assert.ok(studioFills.includes(tag), tag);
    }
    // With neither page nor Studio values, the view default survives.
    for (const tag of [
        '<meta name="description" content="Fallback description">',
        '<meta property="og:description" content="Fallback description">',
        '<meta name="twitter:description" content="Fallback description">',
    ]) {
        assert.ok(viewDefault.includes(tag), tag);
    }
    assert.ok(viewDefault.includes('<meta property="og:image" content="https://example.test/og-default.png">'));
});

test('compiled seo-meta suppresses Studio metadata when the page owns seo_own', rendered, () => {
    const [html] = renderSeo([
        {
            czSeo: { title: 'Studio Title', description: 'Studio description', image: 'branding/cloudzy/hero.png' },
            czDocumentTitle: 'Account — Example Hosting',
            description: 'Fallback description',
            sections: { title: 'Account', seo_own: true },
        },
    ]);
    assert.equal((html.match(/<title>/g) || []).length, 1);
    assert.match(html, /<title>Account — Example Hosting<\/title>/);
    assert.doesNotMatch(html, /<meta /);
    assert.doesNotMatch(html, /og:|twitter:/);
});
