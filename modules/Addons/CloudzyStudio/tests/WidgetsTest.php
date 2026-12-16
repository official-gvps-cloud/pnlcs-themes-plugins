<?php

namespace Modules\Addons\CloudzyStudio\Tests;

use Modules\Addons\CloudzyStudio\Support\Page;
use Modules\Addons\CloudzyStudio\Support\PageTemplates;
use Modules\Addons\CloudzyStudio\Support\SectionPresets;
use Modules\Addons\CloudzyStudio\Support\Widgets;
use PHPUnit\Framework\TestCase;

/**
 * Widget registry, motion/decor fields, section presets and page templates.
 * Pure PHP - no PNLCS boot required.
 */
class WidgetsTest extends TestCase
{
    public function test_registry_defines_every_widget_with_a_field_list(): void
    {
        $registry = Widgets::all();
        $this->assertNotEmpty($registry);
        foreach ($registry as $type => $def) {
            $this->assertArrayHasKey('label', $def, $type);
            $this->assertArrayHasKey('icon', $def, $type);
            $this->assertContains($def['category'], Widgets::CATEGORIES, $type);
            $this->assertIsArray($def['fields'], $type);
            $this->assertNotEmpty($def['fields'], $type);
            $keys = array_column($def['fields'], 'key');
            $this->assertSame($keys, array_unique($keys), $type.' has duplicate field keys');
        }
        $this->assertSame(array_keys($registry), Widgets::types());
    }

    public function test_defaults_fill_every_declared_field(): void
    {
        foreach (Widgets::types() as $type) {
            $props = Widgets::defaults($type);
            foreach (Widgets::all()[$type]['fields'] as $field) {
                $this->assertArrayHasKey($field['key'], $props, $type.'.'.$field['key']);
            }
            if (! empty(Widgets::all()[$type]['items'])) {
                $this->assertArrayHasKey('items', $props, $type);
            }
        }
    }

    public function test_new_widgets_survive_sanitize(): void
    {
        $types = ['gallery', 'testimonials', 'stats', 'logos', 'tabs', 'video', 'pricing-compare', 'contact-form', 'newsletter'];
        foreach ($types as $type) {
            $clean = Page::sanitize([
                'sections' => [[
                    'layout' => 'full',
                    'columns' => [['widgets' => [[
                        'type' => $type,
                        'props' => [
                            'title' => $type.' title',
                            'items' => [['src' => '/x.png', 'alt' => 'a', 'quote' => 'q', 'name' => 'n', 'role' => 'r', 'value' => 'v', 'label' => 'l', 'title' => 't', 'body' => 'b', 'plan' => 'p', 'price' => '$1', 'features' => 'a|b']],
                        ],
                    ]]]],
                ]],
            ]);
            $widget = $clean['sections'][0]['columns'][0]['widgets'][0] ?? null;
            $this->assertNotNull($widget, $type.' was dropped');
            $this->assertSame($type, $widget['type']);
        }
    }

    public function test_video_url_accepts_only_http_urls(): void
    {
        $clean = Page::sanitize([
            'sections' => [[
                'layout' => 'full',
                'columns' => [['widgets' => [[
                    'type' => 'video',
                    'props' => ['url' => 'javascript:alert(1)', 'title' => 'x'],
                ]]]],
            ]],
        ]);
        $this->assertSame('#', $clean['sections'][0]['columns'][0]['widgets'][0]['props']['url']);
    }

    public function test_motion_and_decor_are_whitelisted(): void
    {
        $clean = Page::sanitize([
            'sections' => [[
                'layout' => 'full',
                'motion' => 'rise',
                'decor' => 'contour',
                'overlap' => 1,
                'columns' => [['widgets' => [[
                    'type' => 'heading',
                    'props' => ['text' => 'Hi'],
                    'motion' => 'stagger',
                ]]]],
            ]],
        ]);
        $section = $clean['sections'][0];
        $this->assertSame('rise', $section['motion']);
        $this->assertSame('contour', $section['decor']);
        $this->assertTrue($section['overlap']);
        $this->assertSame('stagger', $section['columns'][0]['widgets'][0]['motion']);
    }

    public function test_motion_and_decor_reject_unknown_values(): void
    {
        $clean = Page::sanitize([
            'sections' => [[
                'layout' => 'full',
                'motion' => 'explode; background:url(x)',
                'decor' => '"><script>',
                'columns' => [['widgets' => [[
                    'type' => 'heading',
                    'props' => ['text' => 'Hi'],
                    'motion' => 'onerror=alert(1)',
                ]]]],
            ]],
        ]);
        $this->assertSame('none', $clean['sections'][0]['motion']);
        $this->assertSame('none', $clean['sections'][0]['decor']);
        $this->assertSame('none', $clean['sections'][0]['columns'][0]['widgets'][0]['motion']);
    }

    public function test_section_presets_are_valid_documents(): void
    {
        $presets = SectionPresets::all();
        $this->assertNotEmpty($presets);
        foreach ($presets as $key => $preset) {
            $clean = Page::sanitize(['sections' => [$preset['section']]]);
            $this->assertNotEmpty($clean['sections'], $key.' preset sanitized to nothing');
            $widgets = $clean['sections'][0]['columns'][0]['widgets'];
            $this->assertNotEmpty($widgets, $key.' preset has no widgets');
        }
    }

    public function test_page_templates_are_valid_documents(): void
    {
        $templates = PageTemplates::all();
        $this->assertGreaterThanOrEqual(5, count($templates));
        foreach ($templates as $key => $template) {
            $clean = Page::sanitize($template['document']);
            $this->assertTrue(Page::isActive($clean), $key.' template is empty');
            foreach ($clean['sections'] as $section) {
                foreach ($section['columns'] as $column) {
                    $this->assertNotEmpty($column['widgets'], $key.' has an empty column');
                }
            }
        }
    }
}
