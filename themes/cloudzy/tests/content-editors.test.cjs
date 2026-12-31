const test = require('node:test');
const assert = require('node:assert/strict');
const { readFileSync, existsSync } = require('node:fs');
const { join } = require('node:path');

const read = file => readFileSync(join(__dirname, '..', file), 'utf8');
const addon = (file) => readFileSync(join(__dirname, '..', '..', '..', 'modules', 'Addons', 'CloudzyStudio', file), 'utf8');

test('managed public pages keep PNLCS defaults and render Studio overrides', () => {
    const cases = [
        ['about', 'about.blade.php', ['$about', '$company']],
        ['ssl', 'ssl.blade.php', null],
        ['mail-setup', 'mail-setup.blade.php', ['$mail']],
    ];
    for (const [key, file, vars] of cases) {
        const view = read(`views/pages/${file}`);
        assert.match(view, new RegExp(`SitePages::published\\('${key.replace('-', '\\-')}'\\)`));
        assert.match(view, new RegExp(`base_path\\('resources/views/pages/${file.replace('.', '\\.')}'\\)`));
        assert.match(view, /return;\s*\n.*@extends\('legal\.layout'\)/s);
        assert.match(view, /@include\('page\.document', \['czPage' => \$czSitePage\['document'\], 'czEdit' => false\]\)/);
        if (vars) {
            for (const variable of vars) {
                assert.ok(view.includes(`'${variable.slice(1)}' => ${variable}`), `${file} must forward core page data ${variable}`);
            }
        }
    }
    assert.match(read('views/pages/about.blade.php'), /company_name\(\)/);
    assert.match(read('views/pages/mail-setup.blade.php'), /client\.pages\.mail_setup\.title/);
    assert.match(read('views/pages/ssl.blade.php'), /client\.pages\.ssl\.description/);
});

test('legal documents render Studio overrides and fall back to the untouched core view', () => {
    const view = read('views/legal/document.blade.php');

    // Same contract as the managed pages: published override renders the
    // page document; otherwise the core legal view renders untouched with
    // the exact dataset the core controller passes.
    assert.match(view, /SitePages::published\('legal\/'\s*\.\s*\$document\)/);
    assert.match(view, /base_path\('resources\/views\/legal\/document\.blade\.php'\)/);
    assert.match(view, /return;\s*\n.*@extends\('legal\.layout'\)/s);
    assert.match(view, /@include\('page\.document', \['czPage' => \$czSitePage\['document'\], 'czEdit' => false\]\)/);
    for (const variable of ['legalLocale', 'documents', 'revised', 'company', 'vatRate', 'money', 'document', 'body', 'meta']) {
        assert.ok(view.includes(`'${variable}' => $${variable} ??`), `fallback must forward core data ${variable}`);
    }
    // Unknown keys and disabled addons degrade before anything renders.
    assert.match(view, /class_exists\(\\Modules\\Addons\\CloudzyStudio\\Support\\SitePages::class\)/);
    assert.match(view, /catch \(\\Throwable\)/);
    // The class_exists guard must not throw on missing core classes either.
    assert.match(view, /isset\(\$document\) && is_string\(\$document\)/);
});

test('the live preview accepts every theme-wide decoration value', () => {
    const layout = read('views/cloudzy-preview/layout.blade.php');
    const decoration = addon('Support/Decoration.php');

    const choicesMatch = decoration.match(/public const CHOICES = \[([^\]]*)\];/);
    assert.ok(choicesMatch, 'Decoration::CHOICES found');
    const choices = [...choicesMatch[1].matchAll(/'([^']+)'/g)].map(m => m[1]);
    const previewMatch = layout.match(/var choices = \[([^\]]*)\];/);
    assert.ok(previewMatch, 'preview decoration choices found');
    const preview = [...previewMatch[1].matchAll(/'([^']+)'/g)].map(m => m[1]);

    for (const value of choices) {
        assert.ok(preview.includes(value), `preview allowlist is missing ${value}`);
    }
    assert.ok(preview.includes('waves'));
    assert.ok(preview.includes('blobs'));
});

test('outgoing custom emails use the Cloudzy brand frame and escape template text', () => {
    assert.ok(existsSync(join(__dirname, '..', 'views', 'emails', 'custom.blade.php')));
    const view = read('views/emails/custom.blade.php');

    assert.match(view, /Theme::viewModel\(null\)/);
    assert.match(view, /\$czPrimary = \$czColor\('primary', '#2062c4'\)/);
    assert.match(view, /\$czColor\('heading_color'/);
    assert.match(view, /branding'\]\['logo_url'\]/);
    assert.match(view, /custom_logo_path/);
    assert.match(view, /\{\{ \$czCompany \}\}/);
    assert.match(view, /\{\{ \$czLogo \}\}/);

    // The merged body is never parsed as EmailBlocks markup: EmailRenderContext
    // only renders the operator's UNMERGED template captured at MessageSending,
    // and only when the body core passed is exactly its merge. Otherwise the
    // fallback keeps core's exact escape + nl2br paragraph loop.
    assert.match(view, /class_exists\(\\Modules\\Addons\\CloudzyStudio\\Support\\EmailRenderContext::class\)/);
    assert.ok(view.includes("\\Modules\\Addons\\CloudzyStudio\\Support\\EmailRenderContext::render($czBody, $czBlockStyle)"));
    assert.match(view, /\$czBlockStyle = \['primary' => \$czPrimary, 'heading' => \$czHeading, 'text' => \$czText, 'line' => \$czLine, 'font' => \$czFont\];/);
    assert.doesNotMatch(view, /EmailBlocks::render/);
    assert.match(view, /@if\(\$czBodyHtml !== null\)/);
    assert.match(view, /@foreach\(preg_split\('\/\\n\{2,\}\/', trim\(\$czBody\)\) \?: \[\] as \$czParagraph\)/);
    assert.match(view, /\{!! nl2br\(e\(\$czParagraph\), false\) !!\}/);
    // No raw body interpolation anywhere in the template.
    assert.doesNotMatch(view, /\{!!\s*\$czBody\s*!!\}/);
    assert.doesNotMatch(view, /\{!!\s*\$body\s*!!\}/);
    assert.doesNotMatch(view, /\{!!\s*\$companyName/);

    const preview = addon('resources/views/admin/emails-preview.blade.php');
    assert.match(preview, /--czp-primary: \{\{ \$frame\['primary'\] \}\}/);
    assert.match(preview, /--czp-font: \{\{ \$frame\['font'\] \}\}/);
    assert.match(preview, /border-top:3px solid \{\{ \$frame\['primary'\] \}\}/);
    assert.match(preview, /\{!! \$doc\['body_html'\] !!\}/);
});

test('illustration widget renders original layered SVG artwork with both schemes and reduced motion', () => {
    const widget = read('views/page/widget.blade.php');
    const partial = read('views/page/illustration.blade.php');
    const css = read('assets/css/website.css');

    assert.match(widget, /@elseif\(\$type === 'illustration'\)/);
    assert.match(widget, /@include\('page\.illustration', \['variant' => \$czIllusVariant\]\)/);
    for (const field of ['eyebrow', 'title', 'text', 'button_label', 'note']) {
        assert.match(widget, new RegExp(`data-cz-edit="${field}"`));
    }

    for (const variant of ['banner', 'panel', 'wordpress', 'migration', 'support', 'studio']) {
        assert.ok(partial.includes(`$czIllusVariant === '${variant}'`), `missing ${variant} artwork`);
    }
    assert.match(css, /\.czw-art-bg/);
    assert.match(css, /\.czw-art-panel/);
    assert.match(partial, /viewBox="0 0 560 400"/);
    assert.match(partial, /class="czw-art-float/);
    assert.match(partial, /class="czw-art-drift"/);
    assert.match(partial, /czw-art-dash/);
    assert.doesNotMatch(partial, /<script|onload=|onclick=/i);
    assert.doesNotMatch(partial, /<image|<text|xlink:href/i);

    // Both schemes: dark staff theme/section and the explicit `czw-section--dark`.
    assert.match(css, /html\[data-theme="dark"\] \.czw-illus__svg/);
    assert.match(css, /\.czw-section--dark \.czw-illus__svg/);
    assert.match(css, /\.czw-section--dark \.czw-illus__title/);
    assert.match(css, /@keyframes czw-art-float/);
    assert.match(css, /@keyframes czw-art-dash/);
    assert.match(css, /@media \(prefers-reduced-motion: reduce\)\s*\{[\s\S]*?\.czw-illus__svg,\s*\.czw-illus__svg \* \{ animation: none !important;/);

    // Section presets and templates are wired to the same illustration widget.
    const library = readFileSync(join(__dirname, '..', '..', '..', 'modules', 'Addons', 'CloudzyStudio', 'Support', 'BuilderLibrary.php'), 'utf8');
    for (const variant of ['banner', 'panel', 'wordpress', 'migration', 'support', 'studio']) {
        assert.ok(library.includes(`('${variant}'`), `builder library missing ${variant}`);
    }
    const controller = addon('Http/Controllers/WebsiteController.php');
    assert.match(controller, /BuilderLibrary::presets\(\)/);
    assert.match(controller, /BuilderLibrary::templates\(\)/);
    assert.match(controller, /previewSection\(\$preset\['section'\]\)/);
    assert.match(controller, /previewDocument\(\$template\['document'\]\)/);
});
