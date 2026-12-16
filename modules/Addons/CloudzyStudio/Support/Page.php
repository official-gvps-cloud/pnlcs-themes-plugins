<?php

namespace Modules\Addons\CloudzyStudio\Support;

use App\Models\HomepageContent;
use App\Models\HomepageSection;

/**
 * Freeform homepage document: ordered sections → columns → widgets.
 *
 * Stored as one JSON row (cloudzy_studio.page). No addon-owned tables.
 * When the document is empty / absent the theme falls back to PNLCS's
 * HomepageSection loop so an existing site does not go blank.
 */
final class Page
{
    public const SCHEMA = 1;

    /** @var array<int, string> */
    public const LAYOUTS = ['full', 'half', 'thirds', 'quarters'];

    /** @var array<string, int> */
    public const LAYOUT_COLUMNS = [
        'full' => 1,
        'half' => 2,
        'thirds' => 3,
        'quarters' => 4,
    ];

    /**
     * Default column spans on the 12-column grid for each fixed layout. A
     * saved document may carry explicit per-column widths (1-12) on top;
     * documents written before widths existed resolve from this map.
     *
     * @var array<string, array<int, int>>
     */
    public const LAYOUT_SPANS = [
        'full' => [12],
        'half' => [6, 6],
        'thirds' => [4, 4, 4],
        'quarters' => [3, 3, 3, 3],
    ];

    /** Grid width of a section's columns. */
    public const GRID_COLUMNS = 12;

    /** @var array<int, string> */
    public const WIDGETS = [
        'heading',
        'text',
        'button',
        'image',
        'spacer',
        'hero',
        'features',
        'steps',
        'faq',
        'cta',
        'domain-search',
        'hosting-plans',
        'html',
    ];

    /** @var array<int, string> */
    public const PADDING = ['none', 'sm', 'md', 'lg', 'xl'];

    /** Tags allowed inside an html widget (everything else is stripped). */
    private const HTML_ALLOWED = '<p><br><strong><em><b><i><u><a><ul><ol><li><h2><h3><h4><span>';

    /**
     * Empty document — means "use the PNLCS section loop".
     *
     * @return array{schema: int, sections: array<int, array<string, mixed>>}
     */
    public static function empty(): array
    {
        return ['schema' => self::SCHEMA, 'sections' => []];
    }

    /**
     * True when a saved page should drive the homepage.
     *
     * @param  array<string, mixed>|null  $document
     */
    public static function isActive(?array $document): bool
    {
        if ($document === null) {
            return false;
        }
        $sections = $document['sections'] ?? null;

        return is_array($sections) && $sections !== [];
    }

    /**
     * Validate and normalise a posted document. Unknown widgets / layouts
     * are dropped; HTML is stripped to the allowlist; image paths must sit
     * under the branding upload folder (or be an https URL).
     *
     * @param  array<string, mixed>  $raw
     * @return array{schema: int, sections: array<int, array<string, mixed>>}
     */
    public static function sanitize(array $raw): array
    {
        $sectionsIn = is_array($raw['sections'] ?? null) ? $raw['sections'] : [];
        $sections = [];
        foreach (array_values($sectionsIn) as $index => $section) {
            if (! is_array($section) || count($sections) >= 40) {
                continue;
            }
            $clean = self::sanitizeSection($section, $index);
            if ($clean !== null) {
                $sections[] = $clean;
            }
        }

        return ['schema' => self::SCHEMA, 'sections' => $sections];
    }

    /**
     * Seed a starting document from the enabled PNLCS homepage sections so
     * the first open of the builder is not a blank page.
     *
     * @return array{schema: int, sections: array<int, array<string, mixed>>}
     */
    public static function seedFromHomepage(): array
    {
        try {
            $rows = HomepageSection::query()
                ->where('is_enabled', true)
                ->orderBy('sort_order')
                ->get();
        } catch (\Throwable) {
            return self::empty();
        }

        $sections = [];
        foreach ($rows as $row) {
            $slug = (string) $row->slug;
            if (in_array($slug, ['navigation', 'topbar', 'footer'], true)) {
                continue;
            }
            $content = [];
            try {
                $content = HomepageContent::query()
                    ->where('section_slug', $slug)
                    ->get()
                    ->keyBy('content_key');
            } catch (\Throwable) {
            }
            $mapped = self::mapSectionToWidgets($slug, $content);
            if ($mapped !== null) {
                $sections[] = $mapped;
            }
        }

        return self::sanitize(['sections' => $sections]);
    }

    /**
     * @param  array<string, mixed>  $section
     * @return array<string, mixed>|null
     */
    private static function sanitizeSection(array $section, int $index): ?array
    {
        $layout = in_array($section['layout'] ?? '', self::LAYOUTS, true)
            ? (string) $section['layout']
            : 'full';
        $columnCount = self::LAYOUT_COLUMNS[$layout];
        $padding = in_array($section['padding'] ?? '', self::PADDING, true)
            ? (string) $section['padding']
            : 'lg';
        $background = self::sanitizeBackground((string) ($section['background'] ?? 'default'));
        $id = self::sanitizeId((string) ($section['id'] ?? ''), 'sec-'.$index);

        $columnsIn = is_array($section['columns'] ?? null) ? $section['columns'] : [];
        $defaultSpans = self::LAYOUT_SPANS[$layout] ?? [self::GRID_COLUMNS];
        $columns = [];
        for ($i = 0; $i < $columnCount; $i++) {
            $col = is_array($columnsIn[$i] ?? null) ? $columnsIn[$i] : [];
            $widgetsIn = is_array($col['widgets'] ?? null) ? $col['widgets'] : [];
            $widgets = [];
            foreach (array_values($widgetsIn) as $wIndex => $widget) {
                if (! is_array($widget) || count($widgets) >= 20) {
                    continue;
                }
                $clean = self::sanitizeWidget($widget, $id.'-c'.$i.'-w'.$wIndex);
                if ($clean !== null) {
                    $widgets[] = $clean;
                }
            }
            $span = self::sanitizeSpan($col['width'] ?? null, $defaultSpans[$i] ?? 1);
            $columns[] = ['width' => $span, 'widgets' => $widgets];
        }

        return [
            'id' => $id,
            'layout' => $layout,
            'padding' => $padding,
            'background' => $background,
            'anchor' => self::sanitizeId((string) ($section['anchor'] ?? ''), ''),
            'class' => self::sanitizeClass((string) ($section['class'] ?? '')),
            'columns' => $columns,
        ];
    }

    /**
     * Column span on the 12-column grid, clamped to 1..12.
     */
    private static function sanitizeSpan(mixed $value, int $fallback): int
    {
        if (! is_numeric($value)) {
            return max(1, min(self::GRID_COLUMNS, $fallback));
        }
        $span = (int) $value;

        return $span >= 1 && $span <= self::GRID_COLUMNS ? $span : max(1, min(self::GRID_COLUMNS, $fallback));
    }

    /**
     * A section's optional CSS class list: space-separated tokens of
     * [A-Za-z0-9_-], each at most 40 chars, capped at 6 tokens.
     */
    private static function sanitizeClass(string $value): string
    {
        $tokens = preg_split('/\s+/', trim($value)) ?: [];
        $out = [];
        foreach ($tokens as $token) {
            if ($token === '' || ! preg_match('/^[A-Za-z0-9_-]{1,40}$/', $token)) {
                continue;
            }
            $out[] = $token;
            if (count($out) >= 6) {
                break;
            }
        }

        return implode(' ', $out);
    }

    /**
     * @param  array<string, mixed>  $widget
     * @return array<string, mixed>|null
     */
    private static function sanitizeWidget(array $widget, string $fallbackId): ?array
    {
        $type = (string) ($widget['type'] ?? '');
        if (! in_array($type, self::WIDGETS, true)) {
            return null;
        }
        $propsIn = is_array($widget['props'] ?? null) ? $widget['props'] : [];
        $props = self::sanitizeProps($type, $propsIn);

        return [
            'id' => self::sanitizeId((string) ($widget['id'] ?? ''), $fallbackId),
            'type' => $type,
            'props' => $props,
        ];
    }

    /**
     * @param  array<string, mixed>  $props
     * @return array<string, mixed>
     */
    private static function sanitizeProps(string $type, array $props): array
    {
        return match ($type) {
            'heading' => [
                'text' => self::text($props['text'] ?? '', 200),
                'level' => in_array((string) ($props['level'] ?? '2'), ['1', '2', '3'], true) ? (string) $props['level'] : '2',
                'align' => self::align($props['align'] ?? 'left'),
            ],
            'text' => [
                'text' => self::text($props['text'] ?? '', 4000),
                'align' => self::align($props['align'] ?? 'left'),
            ],
            'button' => [
                'label' => self::text($props['label'] ?? 'Learn more', 80),
                'url' => self::url($props['url'] ?? '#'),
                'style' => in_array($props['style'] ?? '', ['primary', 'secondary', 'ghost'], true) ? (string) $props['style'] : 'primary',
                'align' => self::align($props['align'] ?? 'left'),
            ],
            'image' => [
                'src' => self::imageSrc((string) ($props['src'] ?? '')),
                'alt' => self::text($props['alt'] ?? '', 160),
            ],
            'spacer' => [
                'size' => in_array($props['size'] ?? '', self::PADDING, true) ? (string) $props['size'] : 'md',
            ],
            'hero' => [
                'title' => self::text($props['title'] ?? '', 160),
                'subtitle' => self::text($props['subtitle'] ?? '', 400),
                'button_label' => self::text($props['button_label'] ?? '', 80),
                'button_url' => self::url($props['button_url'] ?? '#'),
                'align' => self::align($props['align'] ?? 'left'),
            ],
            'features' => [
                'title' => self::text($props['title'] ?? '', 160),
                'subtitle' => self::text($props['subtitle'] ?? '', 400),
                'items' => self::sanitizeItems($props['items'] ?? [], ['icon', 'title', 'desc'], 12),
            ],
            'steps' => [
                'title' => self::text($props['title'] ?? '', 160),
                'items' => self::sanitizeItems($props['items'] ?? [], ['title', 'desc'], 8),
            ],
            'faq' => [
                'title' => self::text($props['title'] ?? '', 160),
                'items' => self::sanitizeItems($props['items'] ?? [], ['question', 'answer'], 20),
            ],
            'cta' => [
                'title' => self::text($props['title'] ?? '', 160),
                'subtitle' => self::text($props['subtitle'] ?? '', 400),
                'button_label' => self::text($props['button_label'] ?? '', 80),
                'button_url' => self::url($props['button_url'] ?? '#'),
            ],
            'domain-search' => [
                'title' => self::text($props['title'] ?? '', 160),
                'subtitle' => self::text($props['subtitle'] ?? '', 400),
            ],
            'hosting-plans' => [
                'title' => self::text($props['title'] ?? '', 160),
                'subtitle' => self::text($props['subtitle'] ?? '', 400),
            ],
            'html' => [
                'html' => self::sanitizeHtml((string) ($props['html'] ?? '')),
            ],
            default => [],
        };
    }

    /**
     * @param  mixed  $items
     * @param  array<int, string>  $keys
     * @return array<int, array<string, string>>
     */
    private static function sanitizeItems(mixed $items, array $keys, int $max): array
    {
        if (! is_array($items)) {
            return [];
        }
        $out = [];
        foreach (array_values($items) as $item) {
            if (! is_array($item) || count($out) >= $max) {
                continue;
            }
            $row = [];
            foreach ($keys as $key) {
                $limit = $key === 'answer' || $key === 'desc' ? 800 : 160;
                if ($key === 'icon') {
                    $limit = 60;
                }
                $row[$key] = self::text($item[$key] ?? '', $limit);
            }
            $out[] = $row;
        }

        return $out;
    }

    private static function text(mixed $value, int $max): string
    {
        if (! is_scalar($value)) {
            return '';
        }
        $value = (string) $value;
        // Plain-text props are rendered escaped by Blade. Seeded PNLCS
        // content can carry inline HTML (<span>, <strong>) and entities;
        // normalise to visible plain text so tags never render literally and
        // entities are not double-encoded. Rich markup belongs to the html
        // widget, which goes through sanitizeHtml() instead.
        $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $value = strip_tags($value);
        $value = trim(preg_replace('/\s+/u', ' ', $value) ?? '');

        return mb_substr($value, 0, $max);
    }

    private static function align(mixed $value): string
    {
        return in_array($value, ['left', 'center', 'right'], true) ? (string) $value : 'left';
    }

    private static function url(mixed $value): string
    {
        $url = trim((string) $value);
        if ($url === '') {
            return '#';
        }
        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return mb_substr($url, 0, 500);
        }
        if (preg_match('#^https?://#i', $url) === 1) {
            return mb_substr($url, 0, 500);
        }

        return '#';
    }

    private static function imageSrc(string $src): string
    {
        $src = trim($src);
        if ($src === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $src) === 1) {
            return mb_substr($src, 0, 500);
        }
        $path = Branding::safeStoredPath(ltrim($src, '/'));

        return $path;
    }

    private static function sanitizeHtml(string $html): string
    {
        $html = strip_tags($html, self::HTML_ALLOWED);
        // Drop event handlers and javascript: URLs from remaining tags.
        $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/iu', '', $html) ?? '';
        $html = preg_replace('/\shref\s*=\s*([\'"])\s*javascript:[^\'"]*\1/iu', ' href="#"', $html) ?? '';

        return mb_substr($html, 0, 8000);
    }

    private static function sanitizeBackground(string $value): string
    {
        if (in_array($value, ['default', 'tinted', 'dark', 'primary'], true)) {
            return $value;
        }
        $hex = Palette::normalize($value);

        return $hex ?? 'default';
    }

    private static function sanitizeId(string $id, string $fallback): string
    {
        $id = preg_replace('/[^a-zA-Z0-9_-]/', '', $id) ?? '';
        if ($id === '' || strlen($id) > 40) {
            return $fallback;
        }

        return $id;
    }

    /**
     * Map one PNLCS / Cloudzy section slug onto a page section.
     *
     * @param  \Illuminate\Support\Collection<string, mixed>|array<string, mixed>  $content
     * @return array<string, mixed>|null
     */
    private static function mapSectionToWidgets(string $slug, $content): ?array
    {
        $get = function (string $key) use ($content): string {
            if (is_array($content)) {
                $item = $content[$key] ?? null;
            } else {
                $item = $content->get($key);
            }
            if (is_object($item) && isset($item->content_value)) {
                return (string) $item->content_value;
            }

            return is_string($item) ? $item : '';
        };

        return match ($slug) {
            'hero' => [
                'id' => 'seed-hero',
                'layout' => 'full',
                'padding' => 'xl',
                'background' => 'primary',
                'columns' => [[
                    'widgets' => [[
                        'id' => 'seed-hero-w',
                        'type' => 'hero',
                        'props' => [
                            'title' => $get('title') !== '' ? $get('title') : $get('headline'),
                            'subtitle' => $get('subtitle') !== '' ? $get('subtitle') : $get('description'),
                            'button_label' => $get('button_text') !== '' ? $get('button_text') : $get('cta_text'),
                            'button_url' => $get('button_url') !== '' ? $get('button_url') : $get('cta_url'),
                            'align' => 'center',
                        ],
                    ]],
                ]],
            ],
            'domain-search' => [
                'id' => 'seed-domain-search',
                'layout' => 'full',
                'padding' => 'lg',
                'background' => 'default',
                'columns' => [[
                    'widgets' => [[
                        'id' => 'seed-domain-search-w',
                        'type' => 'domain-search',
                        'props' => [
                            'title' => $get('title'),
                            'subtitle' => $get('subtitle'),
                        ],
                    ]],
                ]],
            ],
            'hosting-plans', 'vps-plans' => [
                'id' => 'seed-'.$slug,
                'layout' => 'full',
                'padding' => 'lg',
                'background' => 'tinted',
                'columns' => [[
                    'widgets' => [[
                        'id' => 'seed-'.$slug.'-w',
                        'type' => 'hosting-plans',
                        'props' => [
                            'title' => $get('title'),
                            'subtitle' => $get('subtitle'),
                        ],
                    ]],
                ]],
            ],
            'faq' => [
                'id' => 'seed-faq',
                'layout' => 'full',
                'padding' => 'lg',
                'background' => 'default',
                'columns' => [[
                    'widgets' => [[
                        'id' => 'seed-faq-w',
                        'type' => 'faq',
                        'props' => [
                            'title' => $get('title'),
                            'items' => self::decodeItems($get('items'), ['question', 'answer']),
                        ],
                    ]],
                ]],
            ],
            'cta-banner' => [
                'id' => 'seed-cta',
                'layout' => 'full',
                'padding' => 'lg',
                'background' => 'primary',
                'columns' => [[
                    'widgets' => [[
                        'id' => 'seed-cta-w',
                        'type' => 'cta',
                        'props' => [
                            'title' => $get('title'),
                            'subtitle' => $get('subtitle'),
                            'button_label' => $get('button_text'),
                            'button_url' => $get('button_url'),
                        ],
                    ]],
                ]],
            ],
            'features' => [
                'id' => 'seed-features',
                'layout' => 'full',
                'padding' => 'lg',
                'background' => 'default',
                'columns' => [[
                    'widgets' => [[
                        'id' => 'seed-features-w',
                        'type' => 'features',
                        'props' => [
                            'title' => $get('title'),
                            'subtitle' => $get('subtitle'),
                            'items' => self::decodeItems($get('items'), ['icon', 'title', 'desc']),
                        ],
                    ]],
                ]],
            ],
            'steps' => [
                'id' => 'seed-steps',
                'layout' => 'full',
                'padding' => 'lg',
                'background' => 'tinted',
                'columns' => [[
                    'widgets' => [[
                        'id' => 'seed-steps-w',
                        'type' => 'steps',
                        'props' => [
                            'title' => $get('title'),
                            'items' => self::decodeItems($get('items'), ['title', 'desc']),
                        ],
                    ]],
                ]],
            ],
            'media-text' => [
                'id' => 'seed-media-text',
                'layout' => 'half',
                'padding' => 'lg',
                'background' => 'default',
                'columns' => [
                    ['widgets' => [[
                        'id' => 'seed-media-text-img',
                        'type' => 'image',
                        'props' => ['src' => $get('image'), 'alt' => $get('title')],
                    ]]],
                    ['widgets' => [
                        [
                            'id' => 'seed-media-text-h',
                            'type' => 'heading',
                            'props' => ['text' => $get('title'), 'level' => '2', 'align' => 'left'],
                        ],
                        [
                            'id' => 'seed-media-text-t',
                            'type' => 'text',
                            'props' => ['text' => $get('body') !== '' ? $get('body') : $get('text'), 'align' => 'left'],
                        ],
                    ]],
                ],
            ],
            'rich-text' => [
                'id' => 'seed-rich-text',
                'layout' => 'full',
                'padding' => 'lg',
                'background' => 'default',
                'columns' => [[
                    'widgets' => [[
                        'id' => 'seed-rich-text-w',
                        'type' => 'html',
                        'props' => ['html' => $get('body') !== '' ? $get('body') : $get('html')],
                    ]],
                ]],
            ],
            default => [
                'id' => 'seed-'.$slug,
                'layout' => 'full',
                'padding' => 'lg',
                'background' => 'default',
                'columns' => [[
                    'widgets' => [[
                        'id' => 'seed-'.$slug.'-h',
                        'type' => 'heading',
                        'props' => [
                            'text' => $get('title') !== '' ? $get('title') : ucwords(str_replace('-', ' ', $slug)),
                            'level' => '2',
                            'align' => 'center',
                        ],
                    ]],
                ]],
            ],
        };
    }

    /**
     * @param  array<int, string>  $keys
     * @return array<int, array<string, string>>
     */
    private static function decodeItems(string $json, array $keys): array
    {
        $decoded = json_decode($json, true);
        if (! is_array($decoded)) {
            return [];
        }

        return self::sanitizeItems($decoded, $keys, 20);
    }
}
