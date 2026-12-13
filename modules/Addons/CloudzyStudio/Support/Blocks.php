<?php

namespace Modules\Addons\CloudzyStudio\Support;

use Illuminate\Support\Str;

/**
 * The structured section library. Every block is a named schema: the editor
 * renders its fields, the controller validates against them, and the renderer
 * only ever prints escaped plain text - never markup supplied by an admin.
 */
class Blocks
{
    /**
     * @return array<string, array{label: string, icon: string, description: string, fields: array<string, array<string, mixed>>}>
     */
    public static function all(): array
    {
        return [
            'hero' => [
                'label' => 'Hero',
                'icon' => 'M4 18V6h16v12',
                'description' => 'Oversized headline with one or two actions.',
                'fields' => [
                    'eyebrow' => self::field('text', 'Eyebrow', ['max' => 120, 'default' => 'CLOUD INFRASTRUCTURE']),
                    'title' => self::field('text', 'Headline', ['max' => 180, 'default' => 'Infrastructure that feels effortless.']),
                    'body' => self::field('textarea', 'Supporting text', ['max' => 600, 'default' => 'Hosting, domains and support in one clear place.']),
                    'primary_label' => self::field('text', 'Primary action label', ['max' => 60, 'default' => 'Explore plans']),
                    'primary_url' => self::field('url', 'Primary action URL', ['default' => '/client/store']),
                    'secondary_label' => self::field('text', 'Secondary action label', ['max' => 60, 'default' => 'Talk to us']),
                    'secondary_url' => self::field('url', 'Secondary action URL', ['default' => '/client/contact']),
                    'align' => self::field('select', 'Alignment', ['options' => ['left' => 'Left', 'center' => 'Center'], 'default' => 'left']),
                    'tone' => self::field('select', 'Tone', ['options' => ['default' => 'Default', 'soft' => 'Soft', 'dark' => 'Dark', 'gradient' => 'Gradient'], 'default' => 'gradient']),
                ],
            ],
            'domain_search' => [
                'label' => 'Domain search',
                'icon' => 'M3 12h18M12 3a15 15 0 0 1 0 18',
                'description' => 'A domain lookup band that links into PNLCS.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 140, 'default' => 'Find your next domain.']),
                    'subtitle' => self::field('text', 'Subtitle', ['max' => 240, 'default' => 'Search and register in a few clicks.']),
                    'show_pricing' => self::field('toggle', 'Link to the price table', ['default' => true]),
                ],
            ],
            'plans' => [
                'label' => 'Plan grid',
                'icon' => 'M4 4h16v16H4z M4 10h16',
                'description' => 'Live PNLCS products, optionally from one group.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 140, 'default' => 'Plans that grow with you.']),
                    'subtitle' => self::field('text', 'Subtitle', ['max' => 240, 'default' => 'Every plan includes our support team.']),
                    'group' => self::field('text', 'Product group slug (optional)', ['max' => 80]),
                    'limit' => self::field('number', 'Maximum products', ['min' => 1, 'max' => 12, 'default' => 6]),
                ],
            ],
            'features' => [
                'label' => 'Feature grid',
                'icon' => 'M4 4h7v7H4z M13 4h7v7h-7z M4 13h7v7H4z M13 13h7v7h-7z',
                'description' => 'A grid of short feature statements.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 140, 'default' => 'Built for the whole stack.']),
                    'subtitle' => self::field('text', 'Subtitle', ['max' => 240]),
                    'items' => self::field('lines', 'Items (one per line: Title | Description)', ['max' => 2000, 'default' => "Instant setup | Accounts are created the moment you pay.\nReal support | Humans answer, around the clock.\nClear billing | One place for invoices and credit.\nNo lock-in | Move or leave whenever you want."]),
                ],
            ],
            'media_text' => [
                'label' => 'Media + text',
                'icon' => 'M3 4h18v16H3z M3 15l5-5 4 4 3-3 6 6',
                'description' => 'An image or graphic beside a short argument.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 140, 'default' => 'A control room, not a maze.']),
                    'body' => self::field('textarea', 'Body', ['max' => 800, 'default' => 'Every service, invoice and ticket is where you expect it.']),
                    'image' => self::field('image', 'Image', ['default' => '']),
                    'media_side' => self::field('select', 'Media side', ['options' => ['left' => 'Left', 'right' => 'Right'], 'default' => 'right']),
                    'cta_label' => self::field('text', 'Action label', ['max' => 60]),
                    'cta_url' => self::field('url', 'Action URL'),
                ],
            ],
            'stats' => [
                'label' => 'Stats band',
                'icon' => 'M5 21V9 M12 21V3 M19 21v-8',
                'description' => 'A few measured facts in large numerals.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 140]),
                    'items' => self::field('lines', 'Items (one per line: Value | Label)', ['max' => 1200, 'default' => "99.99% | Uptime target\n24/7 | Support\n30+ | Countries served"]),
                ],
            ],
            'logos' => [
                'label' => 'Trust strip',
                'icon' => 'M4 7h16 M4 12h16 M4 17h16',
                'description' => 'A quiet strip of names or certifications.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 140]),
                    'items' => self::field('lines', 'Names (one per line)', ['max' => 800]),
                ],
            ],
            'testimonials' => [
                'label' => 'Testimonials',
                'icon' => 'M4 5h16v10H9l-5 4z',
                'description' => 'Quotes with an author and role.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 140, 'default' => 'What customers say.']),
                    'items' => self::field('lines', 'Items (one per line: Quote | Name | Role)', ['max' => 3000]),
                ],
            ],
            'faq' => [
                'label' => 'FAQ',
                'icon' => 'M12 18h.01 M9 9a3 3 0 1 1 4 2.8c-.6.3-1 .9-1 1.6',
                'description' => 'Expandable questions and answers.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 140, 'default' => 'Questions, answered.']),
                    'items' => self::field('lines', 'Items (one per line: Question | Answer)', ['max' => 4000]),
                ],
            ],
            'steps' => [
                'label' => 'Process steps',
                'icon' => 'M5 5h4v4H5z M15 15h4v4h-4z M9 7h6v10',
                'description' => 'A numbered path from first step to last.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 140, 'default' => 'From idea to live.']),
                    'items' => self::field('lines', 'Items (one per line: Title | Description)', ['max' => 2500]),
                ],
            ],
            'infrastructure' => [
                'label' => 'Infrastructure',
                'icon' => 'M4 6h16v5H4z M4 13h16v5H4z',
                'description' => 'Locations, networks or platform capabilities.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 140, 'default' => 'Every layer, ours to run.']),
                    'subtitle' => self::field('text', 'Subtitle', ['max' => 240]),
                    'items' => self::field('lines', 'Items (one per line: Title | Description)', ['max' => 2500]),
                ],
            ],
            'promo' => [
                'label' => 'Promo banner',
                'icon' => 'M4 10v4h3l5 4V6l-5 4z M16 9a4 4 0 0 1 0 6',
                'description' => 'One message and one action.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 140, 'default' => 'A better deal this month.']),
                    'body' => self::field('textarea', 'Body', ['max' => 500]),
                    'cta_label' => self::field('text', 'Action label', ['max' => 60, 'default' => 'See offers']),
                    'cta_url' => self::field('url', 'Action URL', ['default' => '/client/store']),
                    'tone' => self::field('select', 'Tone', ['options' => ['soft' => 'Soft', 'accent' => 'Accent', 'dark' => 'Dark'], 'default' => 'soft']),
                ],
            ],
            'rich_text' => [
                'label' => 'Text',
                'icon' => 'M4 6h16 M4 12h16 M4 18h10',
                'description' => 'A heading and a paragraph.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 160]),
                    'body' => self::field('textarea', 'Body', ['max' => 5000]),
                    'align' => self::field('select', 'Alignment', ['options' => ['left' => 'Left', 'center' => 'Center'], 'default' => 'left']),
                ],
            ],
            'cta' => [
                'label' => 'Call to action',
                'icon' => 'M5 12h14 M13 6l6 6-6 6',
                'description' => 'The closing invitation.',
                'fields' => [
                    'title' => self::field('text', 'Title', ['max' => 160, 'default' => 'Ready when you are.']),
                    'body' => self::field('textarea', 'Body', ['max' => 500]),
                    'primary_label' => self::field('text', 'Action label', ['max' => 60, 'default' => 'Get started']),
                    'primary_url' => self::field('url', 'Action URL', ['default' => '/client/register']),
                    'note' => self::field('text', 'Small note', ['max' => 120]),
                    'tone' => self::field('select', 'Tone', ['options' => ['gradient' => 'Gradient', 'dark' => 'Dark', 'soft' => 'Soft'], 'default' => 'gradient']),
                ],
            ],
        ];
    }

    /**
     * @param array<string, mixed> $extra
     * @return array<string, mixed>
     */
    private static function field(string $type, string $label, array $extra = []): array
    {
        return ['type' => $type, 'label' => $label] + $extra;
    }

    /**
     * @return array<int, string>
     */
    public static function types(): array
    {
        return array_keys(self::all());
    }

    public static function label(string $type): string
    {
        return self::all()[$type]['label'] ?? ucfirst(str_replace('_', ' ', $type));
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(string $type): array
    {
        $settings = [];
        foreach (self::all()[$type]['fields'] ?? [] as $name => $field) {
            $settings[$name] = $field['default'] ?? match ($field['type']) {
                'toggle' => false,
                'number' => 0,
                'select' => array_key_first($field['options'] ?? []) ?? '',
                default => '',
            };
        }

        return $settings;
    }

    /**
     * Types a transactional client page may carry: nothing that changes the
     * page's form, table or flow.
     *
     * @return array<int, string>
     */
    public static function promoTypes(): array
    {
        return ['promo', 'rich_text', 'cta'];
    }

    /**
     * Validate a posted section list and return the canonical structure.
     *
     * @param array<int|string, mixed> $input
     * @param string $mode full|promo|none
     * @return array<int, array{id: string, type: string, enabled: bool, settings: array<string, mixed>}>
     */
    public static function normalize(array $input, string $mode = 'full'): array
    {
        if ($mode === 'none') {
            return [];
        }

        $definitions = self::all();
        $allowed = $mode === 'promo' ? self::promoTypes() : self::types();
        $out = [];

        foreach ($input as $raw) {
            if (! is_array($raw)) {
                continue;
            }
            $type = (string) ($raw['type'] ?? '');
            if (! isset($definitions[$type]) || ! in_array($type, $allowed, true)) {
                continue;
            }

            $settings = [];
            $rawSettings = is_array($raw['settings'] ?? null) ? $raw['settings'] : [];
            foreach ($definitions[$type]['fields'] as $name => $field) {
                $value = $rawSettings[$name] ?? null;
                $normalized = self::normalizeField($field, $value);
                if ($normalized !== null) {
                    $settings[$name] = $normalized;
                }
            }

            $id = (string) ($raw['id'] ?? '');
            if (! preg_match('/^[a-z0-9_-]{4,40}$/i', $id)) {
                $id = 'blk_'.Str::lower(Str::random(10));
            }

            $out[] = [
                'id' => $id,
                'type' => $type,
                'enabled' => ! empty($raw['enabled']),
                'settings' => $settings,
            ];
        }

        return $out;
    }

    /**
     * @param array<string, mixed> $field
     */
    private static function normalizeField(array $field, mixed $value): mixed
    {
        $type = $field['type'] ?? 'text';

        if ($type === 'toggle') {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN);
        }

        if ($type === 'number') {
            if (! is_numeric($value)) {
                return (int) ($field['default'] ?? 0);
            }
            $number = (int) $value;

            return max((int) ($field['min'] ?? 0), min((int) ($field['max'] ?? 1000), $number));
        }

        if ($type === 'select') {
            if (! is_scalar($value)) {
                return (string) ($field['default'] ?? '');
            }
            $value = (string) $value;

            return isset($field['options'][$value]) ? $value : (string) ($field['default'] ?? '');
        }

        if (! is_scalar($value)) {
            return null;
        }

        $value = trim((string) $value);
        $max = (int) ($field['max'] ?? 500);
        if (mb_strlen($value) > $max) {
            $value = mb_substr($value, 0, $max);
        }

        if ($type === 'url' && $value !== '') {
            if (! preg_match('~^(https?://|/|#)[^\s<>"\'\\\\]*$~i', $value)) {
                return '';
            }
        }

        if ($type === 'image' && $value !== '') {
            if (! preg_match('~^(https?://|/)[^\s<>"\'\\\\]+$~i', $value)) {
                return '';
            }
        }

        return $value;
    }

    /**
     * Split a "lines" field into rows of cells. Blank lines are dropped; each
     * row is padded to the number of cells the template asks for.
     *
     * @return array<int, array<int, string>>
     */
    public static function rows(string $value, int $cells = 2): array
    {
        $rows = [];
        foreach (preg_split('/\r\n|\r|\n/', $value) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = array_map('trim', explode('|', $line, $cells));
            while (count($parts) < $cells) {
                $parts[] = '';
            }
            $rows[] = $parts;
        }

        return $rows;
    }
}
