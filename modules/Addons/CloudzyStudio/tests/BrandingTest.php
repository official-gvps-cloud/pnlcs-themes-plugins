<?php

namespace Modules\Addons\CloudzyStudio\Tests;

use Modules\Addons\CloudzyStudio\Support\Branding;
use PHPUnit\Framework\TestCase;

class BrandingTest extends TestCase
{
    public function test_defaults_keep_the_shipped_tagline(): void
    {
        $branding = Branding::sanitize([]);

        $this->assertSame('', $branding['name']);
        $this->assertSame('', $branding['mark']);
        $this->assertSame('Stratosphere', $branding['tagline']);
        $this->assertSame('', $branding['logo']);
    }

    public function test_text_is_trimmed_limited_and_whitespace_is_collapsed(): void
    {
        $branding = Branding::sanitize([
            'name' => '  North   Star  Hosting  ',
            'mark' => 'NST',
            'tagline' => "  Built\nfor   speed  ",
            'context_note' => str_repeat('x', 250),
        ]);

        $this->assertSame('North Star Hosting', $branding['name']);
        $this->assertSame('NS', $branding['mark']);
        $this->assertSame('Built for speed', $branding['tagline']);
        $this->assertSame(200, mb_strlen($branding['context_note']));
    }

    public function test_an_explicitly_empty_tagline_stays_empty(): void
    {
        $this->assertSame('', Branding::sanitize(['tagline' => ''])['tagline']);
    }

    public function test_only_own_upload_paths_or_http_urls_are_kept(): void
    {
        $this->assertSame('branding/cloudzy/logo.png', Branding::assetPath('branding/cloudzy/logo.png'));
        $this->assertSame('https://cdn.example.com/logo.png', Branding::assetPath('https://cdn.example.com/logo.png'));
        $this->assertSame('', Branding::assetPath('../../.env'));
        $this->assertSame('', Branding::assetPath('branding/other/logo.png'));
        $this->assertSame('branding/cloudzy/logo.png', Branding::assetPath('/branding/cloudzy/logo.png'));
        $this->assertSame('', Branding::assetPath('javascript:alert(1)'));
    }
}
