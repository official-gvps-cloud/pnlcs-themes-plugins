<?php

namespace Modules\Addons\CloudzyStudio\Tests;

use Modules\Addons\CloudzyStudio\Support\Blocks;
use PHPUnit\Framework\TestCase;

class BlocksTest extends TestCase
{
    public function test_every_block_declares_fields(): void
    {
        foreach (Blocks::all() as $type => $definition) {
            $this->assertNotEmpty($definition['fields'], $type);
            foreach ($definition['fields'] as $name => $field) {
                $this->assertContains($field['type'], ['text', 'textarea', 'lines', 'url', 'image', 'select', 'toggle', 'number'], $type.'.'.$name);
            }
        }
    }

    public function test_normalize_rejects_unknown_types_and_respects_the_page_mode(): void
    {
        $input = [
            ['type' => 'hero', 'enabled' => 1, 'settings' => ['title' => 'Hello']],
            ['type' => 'promo', 'enabled' => 1, 'settings' => ['title' => 'Offer']],
            ['type' => 'not_a_block', 'enabled' => 1],
        ];

        $this->assertCount(2, Blocks::normalize($input, 'full'));

        $promo = Blocks::normalize($input, 'promo');
        $this->assertCount(1, $promo);
        $this->assertSame('promo', $promo[0]['type']);

        $this->assertSame([], Blocks::normalize($input, 'none'));
    }

    public function test_urls_are_restricted_to_safe_targets(): void
    {
        $blocks = Blocks::normalize([[
            'type' => 'hero',
            'enabled' => 1,
            'settings' => [
                'primary_url' => 'https://example.com/x',
                'secondary_url' => 'javascript:alert(1)',
            ],
        ]], 'full');

        $this->assertSame('https://example.com/x', $blocks[0]['settings']['primary_url']);
        $this->assertSame('', $blocks[0]['settings']['secondary_url']);
    }

    public function test_lines_split_into_padded_rows(): void
    {
        $rows = Blocks::rows("One | First\nTwo\n\nThree | Third | ignored", 2);

        $this->assertSame([
            ['One', 'First'],
            ['Two', ''],
            ['Three', 'Third | ignored'],
        ], $rows);
    }
}
