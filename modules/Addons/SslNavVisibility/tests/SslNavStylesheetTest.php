<?php

namespace Modules\Addons\SslNavVisibility\Tests;

use Modules\Addons\SslNavVisibility\Support\SslNav;
use PHPUnit\Framework\TestCase;

class SslNavStylesheetTest extends TestCase
{
    public function test_cloudzy_sidebar_ssl_link_is_hidden(): void
    {
        $css = SslNav::stylesheet('/client/ssl', SslNav::MODE_AUTO);

        $this->assertStringContainsString('#cz-sidebar .cz-nav a[href$="/client/ssl"]', $css);
        $this->assertStringContainsString('#cz-sidebar .cz-nav__group:has(> a[href$="/client/ssl"])', $css);
        $this->assertStringContainsString('display:none !important', $css);
    }

    public function test_cloudzy_topbar_layout_ssl_link_is_hidden(): void
    {
        $css = SslNav::stylesheet('/client/ssl', SslNav::MODE_AUTO);

        $this->assertStringContainsString('.cz-navbar a[href$="/client/ssl"]', $css);
        $this->assertStringContainsString('.cz-navbar__item:has(> a[href$="/client/ssl"])', $css);
    }

    public function test_core_navigation_selectors_are_preserved(): void
    {
        $css = SslNav::stylesheet('/client/ssl', SslNav::MODE_AUTO);

        foreach (['.pn-nav ', '.pn-navbar ', '.pn-mobile-menu ', '.pn-dropdown ', '.main-nav__menu '] as $selector) {
            $this->assertStringContainsString($selector.'a[href$="/client/ssl"]', $css);
        }
    }

    public function test_path_is_normalized_and_cannot_close_the_css_string(): void
    {
        $css = SslNav::stylesheet('client/ssl"', SslNav::MODE_AUTO);

        $this->assertStringContainsString('a[href$="/client/ssl"]', $css);
        $this->assertStringNotContainsString('""', $css);
    }
}
