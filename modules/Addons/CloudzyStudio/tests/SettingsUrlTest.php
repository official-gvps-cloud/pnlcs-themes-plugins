<?php

namespace Modules\Addons\CloudzyStudio\Tests;

use Modules\Addons\CloudzyStudio\Support\Settings;
use PHPUnit\Framework\TestCase;

/**
 * Shared promo/footer URL policy, without booting PNLCS or storage.
 */
final class SettingsUrlTest extends TestCase
{
    private function sanitize(string $url): ?string
    {
        $method = new \ReflectionMethod(Settings::class, 'sanitizeLinkUrl');
        $method->setAccessible(true);

        return $method->invoke(null, $url);
    }

    private function invoke(string $method, array $arguments): mixed
    {
        $reflection = new \ReflectionMethod(Settings::class, $method);
        $reflection->setAccessible(true);

        return $reflection->invoke(null, ...$arguments);
    }

    public function test_promo_and_footer_urls_keep_unicode_idn_and_space_paths(): void
    {
        $safe = [
            '/path', '/über uns', '#anchor', '#über uns',
            'http://example.test', 'https://example.test/über uns?q=hello world#a b',
            'https://例え.テスト/パス', 'https://bücher.example/über uns',
            'https://xn--r8jz45g.xn--zckzah/path',
        ];
        foreach ($safe as $url) {
            $this->assertSame($url, $this->sanitize($url));
        }
    }

    public function test_promo_and_footer_urls_reject_ambiguous_or_unsafe_values(): void
    {
        $unsafe = [
            '', '//host', '/\\host', "/\n/host", "\n/path", 'javascript:alert(1)',
            'data:text/html,bad', 'ftp://example.test/file', 'mailto:hello@example.test',
            'https://', 'https://bad host/path', 'https://example.test/\\path',
        ];
        foreach ($unsafe as $url) {
            $this->assertNull($this->sanitize($url), $url);
        }
    }

    public function test_no_intl_hostname_fallback_is_conservative_with_lengths(): void
    {
        $method = new \ReflectionMethod(Settings::class, 'isSafeUnicodeHostname');
        $method->setAccessible(true);
        foreach (['例え.テスト', 'bücher.example', 'xn--r8jz45g.xn--zckzah', 'example.test.', 'localhost'] as $host) {
            $this->assertTrue($method->invoke(null, $host), $host);
        }

        $maxHost = str_repeat('a', 63).'.'.str_repeat('b', 63).'.'.str_repeat('c', 63).'.'.str_repeat('d', 61);
        $unsafe = [
            '', '.', '..', 'example..', '.example', 'bad host', '-bad.example',
            'bad-.example', 'a_b.example', str_repeat('a', 64).'.example', $maxHost.'.xx',
        ];
        foreach ($unsafe as $host) {
            $this->assertFalse($method->invoke(null, $host), $host);
        }
        $this->assertTrue($method->invoke(null, $maxHost));
    }

    public function test_saved_footer_and_promo_urls_use_the_same_policy(): void
    {
        $footer = $this->invoke('sanitizeFooter', [['url' => 'https://例え.テスト/パス']]);
        $this->assertSame('https://例え.テスト/パス', $footer['url']);

        $footer = $this->invoke('sanitizeFooter', [['url' => "\n/path"]]);
        $this->assertSame('', $footer['url']);

        $promo = $this->invoke('sanitizeNavPromo', [[
            'enabled' => true,
            'text' => 'Hosting',
            'button_label' => 'Open',
            'button_url' => 'https://例え.テスト/パス',
        ]]);
        $this->assertSame('https://例え.テスト/パス', $promo['button_url']);

        $promo = $this->invoke('sanitizeNavPromo', [[
            'enabled' => true,
            'text' => 'Hosting',
            'button_label' => 'Open',
            'button_url' => "\t//untrusted.example",
        ]]);
        $this->assertSame(Settings::NAV_PROMO_DEFAULTS['button_url'], $promo['button_url']);
    }
}
