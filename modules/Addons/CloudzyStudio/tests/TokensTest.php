<?php

namespace Modules\Addons\CloudzyStudio\Tests;

use Modules\Addons\CloudzyStudio\Support\Tokens;
use PHPUnit\Framework\TestCase;

class TokensTest extends TestCase
{
    public function test_the_default_look_covers_all_56_tokens(): void
    {
        $keys = Tokens::allKeys();
        $defaults = Tokens::defaults();

        $this->assertCount(56, $keys);
        $this->assertSame([], array_values(array_diff($keys, array_keys($defaults))));
        $this->assertSame([], array_values(array_diff(array_keys($defaults), $keys)));
    }

    public function test_every_preset_resolves_to_a_complete_look(): void
    {
        $keys = Tokens::allKeys();

        foreach (Tokens::presets() as $name => $preset) {
            $this->assertCount(56, $preset['tokens'], 'Preset '.$name.' is incomplete.');
            $this->assertSame([], array_values(array_diff($keys, array_keys($preset['tokens']))), 'Preset '.$name.' misses a token.');
        }
    }

    public function test_the_validator_refuses_css_injection(): void
    {
        $this->assertFalse(Tokens::isValid('primary', 'red;}body{display:none'));
        $this->assertFalse(Tokens::isValid('primary', 'url(https://example.com/x.png)'));
        $this->assertFalse(Tokens::isValid('primary', 'expression(alert(1))'));
        $this->assertFalse(Tokens::isValid('primary', '<script>alert(1)</script>'));
        $this->assertFalse(Tokens::isValid('primary', '#fff /* comment */'));
        $this->assertFalse(Tokens::isValid('font_family', "'Open Sans"));
        $this->assertFalse(Tokens::isValid('font_family', 'var(--x'));
    }

    public function test_the_validator_accepts_platform_token_forms(): void
    {
        $this->assertTrue(Tokens::isValid('primary', '#0F3D5E'));
        $this->assertTrue(Tokens::isValid('primary', 'rgba(7,28,44,0.08)'));
        $this->assertTrue(Tokens::isValid('primary', 'color-mix(in srgb, #fff 20%, transparent)'));
        $this->assertTrue(Tokens::isValid('card_shadow', 'rgba(7,28,44,0.08)'));
        $this->assertTrue(Tokens::isValid('shadow_md', '0 8px 24px rgba(7,28,44,0.08)'));
        $this->assertTrue(Tokens::isValid('font_family', "'Schibsted Grotesk', sans-serif"));
        $this->assertTrue(Tokens::isValid('container_max_width', '1280px'));
    }

    public function test_css_uses_the_platform_naming_and_drops_invalid_values(): void
    {
        $css = Tokens::css([
            'primary_light' => '#fff',
            'primary' => 'red;}',
            'not_a_token' => 'x',
        ]);

        $this->assertStringContainsString('--theme-primary-light:#fff;', $css);
        $this->assertStringNotContainsString('--theme-primary:', $css);
        $this->assertStringNotContainsString('not-a-token', $css);
    }

    public function test_contrast_only_answers_for_hex_colours(): void
    {
        $this->assertEqualsWithDelta(21.0, Tokens::contrast('#000', '#fff'), 0.01);
        $this->assertNull(Tokens::contrast('rgba(0,0,0,.5)', '#fff'));
    }
}
