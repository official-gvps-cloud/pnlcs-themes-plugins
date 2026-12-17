<?php

namespace Modules\Addons\CloudzyStudio\Tests;

use Modules\Addons\CloudzyStudio\Support\Decoration;
use PHPUnit\Framework\TestCase;

/**
 * The theme-wide decoration vocabulary — fixed values only, so nothing an
 * admin posts can become an arbitrary class or attribute value.
 */
final class DecorationTest extends TestCase
{
    public function test_values_are_the_nine_planned_choices(): void
    {
        $this->assertSame(
            ['default', 'none', 'contour', 'swirl', 'aurora', 'mesh', 'orbs', 'grid', 'glow', 'noise'],
            Decoration::VALUES
        );
        $this->assertSame(array_keys(Decoration::LABELS), Decoration::VALUES);
    }

    public function test_sanitize_keeps_known_values_and_defaults_the_rest(): void
    {
        foreach (Decoration::VALUES as $value) {
            $this->assertSame($value, Decoration::sanitize($value));
        }
        $this->assertSame('default', Decoration::sanitize('evil<script>'));
        $this->assertSame('default', Decoration::sanitize(''));
        $this->assertSame('default', Decoration::sanitize(null));
        $this->assertSame('default', Decoration::sanitize(42));
        $this->assertSame('default', Decoration::sanitize(['aurora']));
        $this->assertSame('default', Decoration::sanitize('AURORA')); // case-sensitive on purpose
    }

    public function test_resolve_stores_the_schema_with_the_choice(): void
    {
        $this->assertSame(
            ['schema' => 2, 'decoration' => 'aurora'],
            Decoration::resolve(['decoration' => 'aurora'])
        );
        $this->assertSame(
            ['schema' => 2, 'decoration' => 'default'],
            Decoration::resolve(['decoration' => 'nope', 'extra' => 'x'])
        );
    }
}
