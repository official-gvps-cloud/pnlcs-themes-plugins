const test = require('node:test');
const assert = require('node:assert/strict');
const { readFileSync, existsSync } = require('node:fs');
const { join, resolve } = require('node:path');
const { spawnSync } = require('node:child_process');

const read = file => readFileSync(join(__dirname, '..', file), 'utf8');
const php = process.env.PHP_BINARY || 'php';
const root = process.env.PNLCS_ROOT || resolve(__dirname, '../../..');
const rendered = {
    skip: existsSync(join(root, 'vendor/autoload.php')) ? false
        : 'Set PNLCS_ROOT to a PNLCS installation with vendor/autoload.php and PHP_BINARY if php is outside PATH.',
};

test('welcome drops unused Alpine and every external asset is pinned with SRI', () => {
    const welcome = read('views/welcome.blade.php');
    assert.doesNotMatch(welcome, /alpinejs|@alpinejs|3\.x\.x/i);
    assert.doesNotMatch(welcome, /fonts\.googleapis|fonts\.gstatic/);
    assert.match(welcome, /assets\/css\/fonts\.css|fonts\.css\?v=/);

    for (const file of ['views/welcome.blade.php', 'views/client/layouts/app.blade.php']) {
        const source = read(file);
        assert.doesNotMatch(source, /alpinejs|@alpinejs|3\.x\.x/i, file);
        assert.doesNotMatch(source, /fonts\.googleapis|fonts\.gstatic/, file);
        const external = [...source.matchAll(/<(?:script|link)\b[^>]*>/g)].map(m => m[0])
            .filter(tag => /(?:src|href)="https?:\/\//.test(tag));
        for (const tag of external) {
            assert.match(tag, /\bintegrity="sha384-[A-Za-z0-9+/=]+"/, `${file}: ${tag}`);
            assert.match(tag, /\bcrossorigin="anonymous"/, `${file}: ${tag}`);
        }
    }

    // The self-hosted Inter stylesheet resolves every subset to a shipped file.
    const fontsCss = read('assets/css/fonts.css');
    const urls = [...fontsCss.matchAll(/url\('([^']+)'\)/g)].map(m => m[1]);
    assert.ok(urls.length >= 7);
    for (const url of urls) {
        assert.ok(existsSync(resolve(__dirname, '../assets/css', url)), url);
    }
});

const legalRunner = String.raw`
namespace App\Services {
    class AddonManager {
        public function find($slug) { return (object) []; }
        public function isActive($slug) { return true; }
    }
    class ThemeManager {
        public function getActiveSlug() { return 'cloudzy'; }
    }
    class RecaptchaService {
        public const FIELD = 'g-recaptcha-response';
    }
}
namespace App\Models {
    class Setting {
        public static array $values = [];
        public static function get(string $key, $default = null) { return self::$values[$key] ?? $default; }
    }
}
namespace App\Support {
    class Countries {
        public const PHONE_PREFIXES = ['US' => '+1'];
    }
}
namespace {
    function __($key, $replace = []) {
        $map = [
            'client.auth.i_agree_to' => 'I agree to',
            'client.auth.terms_of_service' => 'Terms of Service',
            'client.auth.and' => 'and',
            'client.auth.privacy_policy' => 'Privacy Policy',
            'client.auth.create_account' => 'Create account',
        ];
        return $map[$key] ?? $key;
    }
    function e($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
    function app($abstract = null) {
        if ($abstract === \App\Services\ThemeManager::class) { return new \App\Services\ThemeManager(); }
        return new \App\Services\AddonManager();
    }
    function route($name, $parameters = [], $absolute = true) { return 'https://example.test/'.ltrim((string) $name, '/'); }
    function url($path = null) { return 'https://example.test/'.ltrim((string) $path, '/'); }
    function csrf_field() { return '<input type="hidden" name="_token" value="test">'; }
    function old($key = null, $default = null) { return $default; }
    function auth() { return new class { public function user() { return null; } }; }
    function session($key = null, $default = null) {
        return new class {
            public function has($key) { return false; }
            public function get($key, $default = null) { return $default; }
        };
    }
    function view() { return new class { public function exists($view) { return false; } }; }

    require $argv[1].'/vendor/autoload.php';

    $blade = new Illuminate\View\Compilers\BladeCompiler(new Illuminate\Filesystem\Filesystem(), sys_get_temp_dir());
    $compiled = $blade->compileString(file_get_contents($argv[2]));

    $rows = json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR);
    $results = [];
    foreach ($rows as $row) {
        \App\Models\Setting::$values = [
            'TOSUrl' => $row['tos'] ?? '',
            'PrivacyUrl' => $row['privacy'] ?? '',
        ];
        $__env = new class {
            use \Illuminate\View\Concerns\ManagesLoops;
            protected $loopsStack = [];
            public function startSection($name, $content = null): void {}
            public function stopSection($overwrite = false): string { return ''; }
            public function make($view, $data = []) {
                return new class { public function render(): string { return ''; } };
            }
        };
        $errors = new class {
            public function any(): bool { return false; }
            public function all(): array { return []; }
            public function getBag($name = 'default') {
                return new class {
                    public function has($key): bool { return false; }
                    public function first($key) { return null; }
                };
            }
        };
        $countries = ['US' => 'United States'];
        $detectedCountry = '';
        ob_start();
        try {
            eval('?>'.$compiled);
        } finally {
            $results[] = ob_get_clean();
        }
    }
    echo json_encode($results, JSON_THROW_ON_ERROR);
}
`;

function renderRegister(rows) {
    const result = spawnSync(php, ['-r', legalRunner, '--', root, join(__dirname, '../views/client/auth/register.blade.php')], {
        input: JSON.stringify(rows), encoding: 'utf8',
    });
    if (result.error) throw result.error;
    assert.equal(result.status, 0, result.stderr || result.stdout);
    return JSON.parse(result.stdout);
}

test('register legal links only render http(s) destinations', rendered, () => {
    const cases = [
        { tos: 'javascript:alert(1)', privacy: '', tosHref: null, privacyHref: null },
        { tos: 'JaVaScRiPt:alert(1)', privacy: 'data:text/html,<script>x</script>', tosHref: null, privacyHref: null },
        { tos: '//evil.example/terms', privacy: 'ftp://example.org/privacy', tosHref: null, privacyHref: null },
        { tos: 'https://example.org/terms', privacy: 'http://example.org/privacy', tosHref: 'https://example.org/terms', privacyHref: 'http://example.org/privacy' },
        { tos: 'https://', privacy: 'http://bad host/terms', tosHref: null, privacyHref: null },
        { tos: 'javascript:alert(1)', privacy: 'https://example.org/privacy', tosHref: null, privacyHref: 'https://example.org/privacy' },
    ];
    const results = renderRegister(cases);
    results.forEach((html, i) => {
        const { tos, privacy, tosHref, privacyHref } = cases[i];
        assert.ok(!html.includes('href="javascript:') && !html.includes('href="data:') && !html.includes('href="ftp:'), tos);
        const links = [...html.matchAll(/<a href="([^"]+)" target="_blank" rel="noopener">([^<]+)<\/a>/g)];
        const hrefs = links.map(m => m[1]);
        if (tosHref) assert.ok(hrefs.includes(tosHref), `expected TOS link for ${tos}`);
        else assert.ok(!hrefs.some(href => href === tos), `unsafe TOS must not link: ${tos}`);
        if (privacyHref) assert.ok(hrefs.includes(privacyHref), `expected privacy link for ${privacy}`);
        else assert.ok(!hrefs.some(href => href === privacy), `unsafe privacy must not link: ${privacy}`);
        const consent = html.match(/<span>(I agree to[\s\S]*?)<\/span>/);
        assert.ok(consent, 'consent sentence missing');
        assert.equal(consent[1].replace(/<[^>]+>/g, ''), 'I agree to Terms of Service and Privacy Policy.');
        assert.ok(consent[1].includes(tosHref
            ? `<a href="${tosHref}" target="_blank" rel="noopener">Terms of Service</a>`
            : 'I agree to Terms of Service and'), tos);
        assert.ok(consent[1].includes(privacyHref
            ? `<a href="${privacyHref}" target="_blank" rel="noopener">Privacy Policy</a>`
            : 'and Privacy Policy.'), privacy);
    });
});

const widgetScript = String.raw`
namespace {
    function __($key, $replace = []) {
        if ($key === 'client.cart.price_from') { return 'from '.($replace['price'] ?? ''); }
        $map = [
            'client.store.contact_us' => 'Contact us',
            'sections.hosting.most_popular' => 'Most popular',
            'sections.hosting.get_started' => 'Get started',
        ];
        return $map[$key] ?? $key;
    }
    function e($value) { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
    function display_money_fmt($amount) { return '$'.number_format((float) $amount, 2); }
    function route($name, $parameters = [], $absolute = true) {
        if ($name === 'client.store.configure' && is_object($parameters)) {
            return 'https://example.test/configure/'.($parameters->slug ?? '');
        }
        return 'https://example.test/'.ltrim((string) $name, '/');
    }
    function url($path = null) { return 'https://example.test/'.ltrim((string) $path, '/'); }
    function csrf_field() { return '<input type="hidden" name="_token" value="test">'; }
    function old($key = null, $default = null) { return $default; }
    function auth() { return new class { public function user() { return null; } }; }
    function session($key = null, $default = null) {
        return new class {
            public function has($key) { return false; }
            public function get($key, $default = null) { return $default; }
        };
    }

    require $argv[1].'/vendor/autoload.php';

    class CzFakeOptionProduct {
        public $name = 'Option priced plan';
        public $slug = 'option-priced-plan';
        public $is_featured = false;
        public $config_options = ['priced_by_options' => true, 'f1' => '1 site'];
        public $description = 'Plan priced by its options';
        public function pricedCycles($currencyId = null) { return ['monthly' => 0.0]; }
        public function pricedByOptions() { return true; }
        public function startingPriceFor($cycle, $currencyId = null) { return 57.5; }
        public function descriptionText() { return $this->description; }
        public function resourceSummary() { return []; }
    }
    class CzFakeLegacyProduct {
        public $name = 'Legacy plan';
        public $slug = 'legacy-plan';
        public $is_featured = false;
        public $config_options = ['f1' => '1 site'];
        public $description = 'Legacy plan';
        public function pricedCycles($currencyId = null) { return ['monthly' => 12.0]; }
        public function descriptionText() { return $this->description; }
        public function resourceSummary() { return []; }
    }

    $blade = new Illuminate\View\Compilers\BladeCompiler(new Illuminate\Filesystem\Filesystem(), sys_get_temp_dir());
    $compiled = $blade->compileString(file_get_contents($argv[2]));
    $rows = json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR);
    $results = [];
    foreach ($rows as $row) {
        $__env = new class($row['hasGuard'] ?? false) {
            use \Illuminate\View\Concerns\ManagesLoops;
            protected $loopsStack = [];
            public array $sections = [];
            public array $existing = [];
            public function __construct(bool $guard) {
                if ($guard) { $this->existing[] = 'client.partials.form-spam-guard'; }
            }
            public function startSection($name, $content = null): void {}
            public function stopSection($overwrite = false): string { return ''; }
            public function hasSection($name): bool { return isset($this->sections[$name]); }
            public function yieldContent($name, $default = '') { return $this->sections[$name] ?? $default; }
            public function exists($view): bool { return in_array($view, $this->existing, true); }
            public function make($view, $data = []) {
                $guard = in_array($view, $this->existing, true);
                return new class($view, $guard) {
                    public function __construct(private string $view, private bool $guard) {}
                    public function render(): string {
                        if ($this->guard && $this->view === 'client.partials.form-spam-guard') {
                            return '<input type="hidden" name="form_opened" value="stamp"><input type="text" name="website_url" value="">';
                        }
                        return '';
                    }
                };
            }
        };
        $errors = new class {
            public function any(): bool { return false; }
            public function all(): array { return []; }
        };
        $widget = $row['widget'];
        $czEdit = (bool) ($row['czEdit'] ?? false);
        $products = collect(array_map(function ($kind) {
            return $kind === 'option' ? new CzFakeOptionProduct() : new CzFakeLegacyProduct();
        }, $row['products'] ?? []));
        $currency = (object) ['id' => 1];
        ob_start();
        try {
            eval('?>'.$compiled);
        } finally {
            $results[] = ob_get_clean();
        }
    }
    echo json_encode($results, JSON_THROW_ON_ERROR);
}
`;

function renderWidget(rows) {
    const result = spawnSync(php, ['-r', widgetScript, '--', root, join(__dirname, '../views/page/widget.blade.php')], {
        input: JSON.stringify(rows), encoding: 'utf8',
    });
    if (result.error) throw result.error;
    assert.equal(result.status, 0, result.stderr || result.stdout);
    return JSON.parse(result.stdout);
}

const contactWidget = { type: 'contact-form', props: { title: 'Contact us', button_label: 'Send' } };

test('contact widget renders the 1.40 FormSpamGuard stamp and keeps the 1.39 honeypot fallback', rendered, () => {
    const [withGuard, withoutGuard] = renderWidget([
        { widget: contactWidget, czEdit: true, hasGuard: true },
        { widget: contactWidget, czEdit: true, hasGuard: false },
    ]);
    assert.match(withGuard, /name="form_opened" value="stamp"/);
    assert.doesNotMatch(withGuard, /czw-form-honeypot/);
    assert.match(withGuard, /action="https:\/\/example\.test\/client\.contact\.submit"/);

    assert.doesNotMatch(withoutGuard, /form_opened/);
    assert.match(withoutGuard, /czw-form-honeypot/);
    assert.match(withoutGuard, /name="website_url"/);
});

test('hosting-plans widget shows the starting price for priced-by-options products', rendered, () => {
    const widget = { type: 'hosting-plans', props: { title: 'Plans', limit: 6, product_type: 'all' } };
    const [optionHtml, legacyHtml] = renderWidget([
        { widget, products: ['option'] },
        { widget, products: ['legacy'] },
    ]);
    const price = html => {
        const match = html.match(/<div class="czw-page-plan__price">([\s\S]*?)<\/div>/);
        assert.ok(match, 'price element missing');
        return match[1].replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();
    };
    assert.equal(price(optionHtml), 'from $57.50 /mo');
    assert.doesNotMatch(optionHtml, /\$0\.00/);
    assert.equal(price(legacyHtml), '$12.00 /mo');
    assert.doesNotMatch(legacyHtml, /from /);
});
