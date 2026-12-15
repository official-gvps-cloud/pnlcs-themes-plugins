<?php

namespace Modules\Addons\CloudzyStudio\Tests;

use Modules\Addons\CloudzyStudio\Support\Page;
use PHPUnit\Framework\TestCase;

/**
 * Page document sanitiser — no PNLCS boot required.
 */
class PageTest extends TestCase
{
    public function test_empty_document_is_inactive(): void
    {
        $this->assertFalse(Page::isActive(null));
        $this->assertFalse(Page::isActive(Page::empty()));
        $this->assertFalse(Page::isActive(['schema' => 1, 'sections' => []]));
    }

    public function test_sanitize_keeps_known_widgets_and_layouts(): void
    {
        $clean = Page::sanitize([
            'sections' => [[
                'id' => 'sec-1!',
                'layout' => 'half',
                'padding' => 'lg',
                'background' => 'tinted',
                'columns' => [
                    ['widgets' => [[
                        'id' => 'w1',
                        'type' => 'heading',
                        'props' => ['text' => 'Hello', 'level' => '2', 'align' => 'center'],
                    ]]],
                    ['widgets' => [[
                        'id' => 'w2',
                        'type' => 'button',
                        'props' => ['label' => 'Go', 'url' => '/client/register', 'style' => 'primary', 'align' => 'left'],
                    ]]],
                ],
            ]],
        ]);

        $this->assertTrue(Page::isActive($clean));
        $this->assertSame('half', $clean['sections'][0]['layout']);
        $this->assertCount(2, $clean['sections'][0]['columns']);
        $this->assertSame('heading', $clean['sections'][0]['columns'][0]['widgets'][0]['type']);
        $this->assertSame('Hello', $clean['sections'][0]['columns'][0]['widgets'][0]['props']['text']);
        $this->assertSame('/client/register', $clean['sections'][0]['columns'][1]['widgets'][0]['props']['url']);
    }

    public function test_sanitize_drops_unknown_widgets_and_layouts(): void
    {
        $clean = Page::sanitize([
            'sections' => [[
                'layout' => 'nine-cols',
                'columns' => [[
                    'widgets' => [
                        ['type' => 'malware', 'props' => []],
                        ['type' => 'text', 'props' => ['text' => 'Safe', 'align' => 'left']],
                    ],
                ]],
            ]],
        ]);

        $this->assertSame('full', $clean['sections'][0]['layout']);
        $this->assertCount(1, $clean['sections'][0]['columns'][0]['widgets']);
        $this->assertSame('text', $clean['sections'][0]['columns'][0]['widgets'][0]['type']);
    }

    public function test_html_widget_strips_scripts_and_handlers(): void
    {
        $clean = Page::sanitize([
            'sections' => [[
                'layout' => 'full',
                'columns' => [[
                    'widgets' => [[
                        'type' => 'html',
                        'props' => [
                            'html' => '<p onclick="alert(1)">Hi</p><script>evil()</script><a href="javascript:alert(1)">x</a>',
                        ],
                    ]],
                ]],
            ]],
        ]);

        $html = $clean['sections'][0]['columns'][0]['widgets'][0]['props']['html'];
        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('onclick', $html);
        $this->assertStringNotContainsString('javascript:', strtolower($html));
        $this->assertStringContainsString('<p>', $html);
    }

    public function test_image_src_rejects_path_traversal(): void
    {
        $clean = Page::sanitize([
            'sections' => [[
                'layout' => 'full',
                'columns' => [[
                    'widgets' => [[
                        'type' => 'image',
                        'props' => ['src' => '../../etc/passwd', 'alt' => 'x'],
                    ]],
                ]],
            ]],
        ]);

        $this->assertSame('', $clean['sections'][0]['columns'][0]['widgets'][0]['props']['src']);
    }

    public function test_image_src_keeps_branding_path_and_https(): void
    {
        $clean = Page::sanitize([
            'sections' => [[
                'layout' => 'full',
                'columns' => [[
                    'widgets' => [
                        ['type' => 'image', 'props' => ['src' => 'branding/cloudzy/page-1.png', 'alt' => 'a']],
                        ['type' => 'image', 'props' => ['src' => 'https://cdn.example/a.png', 'alt' => 'b']],
                    ],
                ]],
            ]],
        ]);

        $widgets = $clean['sections'][0]['columns'][0]['widgets'];
        $this->assertSame('branding/cloudzy/page-1.png', $widgets[0]['props']['src']);
        $this->assertSame('https://cdn.example/a.png', $widgets[1]['props']['src']);
    }

    public function test_layout_column_count_is_enforced(): void
    {
        $clean = Page::sanitize([
            'sections' => [[
                'layout' => 'thirds',
                'columns' => [
                    ['widgets' => []],
                ],
            ]],
        ]);

        $this->assertCount(3, $clean['sections'][0]['columns']);
    }
}
