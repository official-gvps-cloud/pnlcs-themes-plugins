const test = require('node:test');
const assert = require('node:assert/strict');
const { spawnSync } = require('node:child_process');
const { existsSync } = require('node:fs');
const path = require('node:path');

const root = process.env.PNLCS_ROOT || path.resolve(__dirname, '../../..');
const php = process.env.PHP_BINARY || 'php';
const rendered = {
    skip: existsSync(path.join(root, 'vendor/autoload.php')) ? false
        : 'Set PNLCS_ROOT to a PNLCS installation with vendor/autoload.php and PHP_BINARY if php is outside PATH.',
};

// Compile the workspace templates in memory. No Laravel bootstrap, DB or view cache.
const runner = String.raw`
function __($key) { return $key; }
require $argv[1].'/vendor/autoload.php';
$blade = new Illuminate\View\Compilers\BladeCompiler(new Illuminate\Filesystem\Filesystem(), sys_get_temp_dir());
$source = file_get_contents($argv[2]);
if ($argv[3] === 'legacy') {
    $source = str_replace('App\Support\SafeMarkdown', 'Missing\Support\SafeMarkdown', $source);
}
if ($argv[3] === 'footer') {
    // Isolate the two support links from unrelated routes, includes and addon settings.
    $source = str_replace('Modules\Addons\CloudzyStudio', 'Missing\CloudzyStudio', $source);
    preg_match_all('/<a href="\{\{ \$(?:bUrl|blogUrl) \}\}".*?<\/a>/', $source, $links);
    $source = explode('@endphp', $source, 2)[0].'@endphp'.implode("\n", $links[0]);
}
$compiled = $blade->compileString($source);
$results = [];
foreach (json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR) as $row) {
    $content = collect($row)->map(fn ($value) => (object) ['content_value' => $value]);
    $brandUrl = $row['brandUrl'] ?? '';
    $brandName = $row['brandName'] ?? 'Example Hosting';
    ob_start();
    eval('?>'.$compiled);
    $results[] = ob_get_clean();
}
echo json_encode($results, JSON_THROW_ON_ERROR);
`;

function render(section, rows, mode = 'current') {
    const file = path.join(__dirname, '../views/sections', `${section}.blade.php`);
    const result = spawnSync(php, ['-r', runner, '--', root, file, mode], {
        input: JSON.stringify(rows), encoding: 'utf8',
    });
    if (result.error) throw result.error;
    assert.equal(result.status, 0, result.stderr || result.stdout);
    return JSON.parse(result.stdout);
}

for (const section of ['rich-text', 'media-text']) {
    for (const mode of ['current', 'legacy']) {
        test(`${section} (${mode}) escapes HTML and preserves safe Markdown blocks`, rendered, () => {
            const body = [
                '## Heading', '- One\n- Two', '<script>alert(1)</script>',
                '<img src=x onerror=alert(2)>', '[bad](javascript:alert(3))', '[good](/plans)',
            ].join('\n\n');
            const [html] = render(section, [{ body }], mode);
            assert.match(html, /&lt;script&gt;/);
            assert.match(html, /&lt;img src=x onerror=/);
            assert.doesNotMatch(html, /<script|<img|href=["']javascript:/i);
            assert.match(html, /<a href="\/plans">good<\/a>/);
            assert.match(html, /<h2>Heading<\/h2>\s*<ul>\s*<li>One<\/li>/);
            assert.doesNotMatch(html, /<p>\s*<(?:h2|ul|p)>/);
        });
    }
}

const unsafe = ['javascript:alert(1)', 'data:text/html,x', 'ftp://example.org', '//example.org',
    '/\\example.org', '/a\tb', '#a\x7f', '\n/path', '/path\0', 'https://', 'http://bad host', ''];

test('media URLs reject unsafe input and retain valid links and images', rendered, () => {
    const links = ['/plans', '#features', 'http://example.org', 'https://example.org/a.png',
        '/über uns', 'https://例え.テスト/パス', 'https://example.org/a b.png', 'https://bücher.example/über uns'];
    const images = [...links, 'branding/cloudzy/hero image.png'];
    const contacts = ['mailto:hello@example.test', 'tel:+1 (555) 123-4567'];
    const badContacts = ['mailto:javascript:alert(1)', 'mailto:', 'tel:javascript:alert(1)'];
    const urls = [...unsafe, ...links, 'branding/cloudzy/hero image.png', ...contacts, ...badContacts];
    const results = render('media-text', urls.map(url => ({ image: url, cta_url: url, cta_text: 'Go' })));
    results.forEach((html, i) => {
        const url = urls[i];
        const linkOk = links.includes(url) || contacts.includes(url);
        assert.equal(html.match(/<img .*?src="([^"]*)"/)?.[1], images.includes(url) ? url : undefined, url);
        assert.equal(html.match(/<a .*?href="([^"]*)"/)?.[1], linkOk ? url : '#', url);
    });
});

test('footer keeps explicit labels and otherwise uses the validated host or brand', rendered, () => {
    const cases = [
        [{ brandUrl: '//untrusted.example' }, 'Example Hosting'],
        [{ brandUrl: '', website: 'panelica.com' }, 'Example Hosting'],
        [{ brandUrl: '#about' }, 'Example Hosting'],
        [{ brandUrl: 'https://www.example.org/about' }, 'example.org'],
        [{ brandUrl: 'https://例え.テスト/パス' }, '例え.テスト'],
        [{ brandUrl: 'https://bücher.example/über uns' }, 'bücher.example'],
        [{ brandUrl: 'https://example.org', website: 'Our company' }, 'Our company'],
    ];
    const results = render('footer', cases.map(([row]) => row), 'footer');
    results.forEach((html, i) => {
        assert.equal(html.match(/<a [^>]+>([^<]*)<\/a>/)?.[1], cases[i][1]);
    });
});

test('footer validates the website and joins /blog to the path only', rendered, () => {
    const cases = [
        ...unsafe.map(url => [url, '/', '/blog']),
        ['#about', '#about', '/blog'], ['/', '/', '/blog'],
        ['/company/', '/company/', '/company/blog'],
        ['https://example.org/', 'https://example.org/', 'https://example.org/blog'],
        ['/site/?a=1#top', '/site/?a=1#top', '/site/blog'],
        ['/über uns', '/über uns', '/über uns/blog'],
        ['https://例え.テスト/パス', 'https://例え.テスト/パス', 'https://例え.テスト/パス/blog'],
        ['https://bücher.example/über uns', 'https://bücher.example/über uns', 'https://bücher.example/über uns/blog'],
        ['https://example.org/a b', 'https://example.org/a b', 'https://example.org/a b/blog'],
    ];
    const results = render('footer', cases.map(([brandUrl]) => ({ brandUrl })), 'footer');
    results.forEach((html, i) => {
        assert.deepEqual(Array.from(html.matchAll(/href="([^"]*)"/g), m => m[1]), cases[i].slice(1), cases[i][0]);
    });
});
