const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');

const repoRoot = path.resolve(__dirname, '..', '..', '..', '..');
const themeRoot = path.join(repoRoot, 'themes', 'cloudzy');
const welcomeSource = fs.readFileSync(path.join(themeRoot, 'views', 'welcome.blade.php'), 'utf8');
const heroGlobeSource = fs.readFileSync(path.join(themeRoot, 'assets', 'js', 'hero-globe.js'), 'utf8');
const websiteCssSource = fs.readFileSync(path.join(themeRoot, 'assets', 'css', 'website.css'), 'utf8');
const faqViewSource = fs.readFileSync(path.join(themeRoot, 'views', 'sections', 'faq.blade.php'), 'utf8');
const sectionScriptsSource = fs.readFileSync(path.join(themeRoot, 'views', 'sections', 'styles.blade.php'), 'utf8');

test('theme welcome restores the homepage hero globe for PNLCS sections', () => {
    assert.match(
        welcomeSource,
        /@if\(\$czPage === null\)[\s\S]*?cdn\.jsdelivr\.net\/npm\/three@0\.160\.0\/build\/three\.min\.js[\s\S]*?\/js\/hero-globe\.js\?v=1\.2\.6/
    );
});

test('hero globe boots from heroCanvas and animates with Three.js', () => {
    assert.match(heroGlobeSource, /getElementById\('heroCanvas'\)/);
    assert.match(heroGlobeSource, /typeof window\.THREE === 'undefined'/);
    assert.match(heroGlobeSource, /new window\.THREE\.WebGLRenderer\(\{ canvas: canvas, alpha: true, antialias: true \}\)/);
    assert.match(heroGlobeSource, /requestAnimationFrame\(animate\)/);
    assert.match(heroGlobeSource, /renderer\.render\(scene, camera\)/);
});

test('Cloudzy FAQ keeps its plus/minus toggle and hides the core chevron', () => {
    assert.match(faqViewSource, /aria-expanded="false" aria-controls=/);
    assert.doesNotMatch(faqViewSource, /ri-arrow-down-s-line|x-data=|x-show=/);
    assert.match(websiteCssSource, /\.faq__question\s*>\s*i\s*\{\s*display:\s*none\s*!important;\s*\}/);
    assert.match(websiteCssSource, /\.faq__question::after\s*\{\s*content:\s*"\+";/);
    assert.match(websiteCssSource, /\.faq__item\.open \.faq__question::after\s*\{\s*content:\s*"−";/);
    assert.match(sectionScriptsSource, /question\.setAttribute\('aria-expanded', isOpen \? 'true' : 'false'\)/);
});
