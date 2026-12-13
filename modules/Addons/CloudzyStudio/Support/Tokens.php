<?php

namespace Modules\Addons\CloudzyStudio\Support;

/**
 * The 56 PNLCS theme tokens, the Cloudzy presets built on them, and the one
 * validator every stored value passes through before it is printed as CSS.
 */
class Tokens
{
    /**
     * @return array<string, array<int, string>>
     */
    public static function groups(): array
    {
        return [
            'Colors' => [
                'primary', 'primary_light', 'primary_dark', 'accent', 'accent_dark',
                'nav_bg', 'sidebar_bg', 'sidebar_text', 'body_bg', 'card_bg',
                'border_color', 'text_color', 'muted_color', 'footer_bg',
                'hero_bg_start', 'hero_bg_mid', 'hero_bg_end',
                'welcome_accent', 'welcome_primary', 'welcome_secondary',
                'table_header_bg', 'success', 'danger', 'warning', 'info',
                'link_color', 'link_hover_color', 'heading_color', 'card_shadow',
                'input_bg', 'input_border', 'input_focus_border', 'badge_bg', 'overlay_bg',
            ],
            'Typography' => [
                'font_family', 'font_size_base', 'font_size_sm', 'font_size_lg',
                'font_weight_normal', 'font_weight_bold', 'heading_font_family', 'line_height_base',
            ],
            'Spacing' => [
                'spacing_xs', 'spacing_sm', 'spacing_md', 'spacing_lg', 'spacing_xl', 'spacing_2xl',
            ],
            'Layout' => [
                'radius_sm', 'radius_md', 'radius_lg', 'radius_full',
                'shadow_sm', 'shadow_md', 'shadow_lg', 'container_max_width',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            'primary' => 'Primary', 'primary_light' => 'Primary Light', 'primary_dark' => 'Primary Dark',
            'accent' => 'Accent', 'accent_dark' => 'Accent Dark',
            'nav_bg' => 'Navigation BG', 'sidebar_bg' => 'Sidebar BG', 'sidebar_text' => 'Sidebar Text',
            'body_bg' => 'Body BG', 'card_bg' => 'Card BG', 'border_color' => 'Border',
            'text_color' => 'Text', 'muted_color' => 'Muted Text', 'footer_bg' => 'Footer BG',
            'hero_bg_start' => 'Hero Gradient Start', 'hero_bg_mid' => 'Hero Gradient Mid', 'hero_bg_end' => 'Hero Gradient End',
            'welcome_accent' => 'Welcome Accent', 'welcome_primary' => 'Welcome Primary', 'welcome_secondary' => 'Welcome Secondary',
            'table_header_bg' => 'Table Header BG', 'success' => 'Success', 'danger' => 'Danger',
            'warning' => 'Warning', 'info' => 'Info', 'link_color' => 'Link Color',
            'link_hover_color' => 'Link Hover', 'heading_color' => 'Heading Color',
            'card_shadow' => 'Card Shadow Color', 'input_bg' => 'Input BG', 'input_border' => 'Input Border',
            'input_focus_border' => 'Input Focus Border', 'badge_bg' => 'Badge BG', 'overlay_bg' => 'Overlay BG',
            'font_family' => 'Font Family', 'font_size_base' => 'Font Size Base', 'font_size_sm' => 'Font Size SM',
            'font_size_lg' => 'Font Size LG', 'font_weight_normal' => 'Font Weight Normal',
            'font_weight_bold' => 'Font Weight Bold', 'heading_font_family' => 'Heading Font',
            'line_height_base' => 'Line Height',
            'spacing_xs' => 'Spacing XS', 'spacing_sm' => 'Spacing SM', 'spacing_md' => 'Spacing MD',
            'spacing_lg' => 'Spacing LG', 'spacing_xl' => 'Spacing XL', 'spacing_2xl' => 'Spacing 2XL',
            'radius_sm' => 'Radius SM', 'radius_md' => 'Radius MD', 'radius_lg' => 'Radius LG',
            'radius_full' => 'Radius Full', 'shadow_sm' => 'Shadow SM', 'shadow_md' => 'Shadow MD',
            'shadow_lg' => 'Shadow LG', 'container_max_width' => 'Container Max Width',
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function colorKeys(): array
    {
        return self::groups()['Colors'];
    }

    /**
     * @return array<int, string>
     */
    public static function allKeys(): array
    {
        return array_merge(...array_values(self::groups()));
    }

    public static function isColor(string $key): bool
    {
        return in_array($key, self::colorKeys(), true);
    }

    /**
     * The shipped Cumulus look: every one of the 56 tokens.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        return [
            'primary' => '#0F3D5E', 'primary_light' => '#E6F4F9', 'primary_dark' => '#082A42',
            'accent' => '#22D3EE', 'accent_dark' => '#0891B2', 'nav_bg' => '#071C2C',
            'sidebar_bg' => '#F4F9FC', 'sidebar_text' => '#476072', 'body_bg' => '#F3F8FB',
            'card_bg' => '#FFFFFF', 'border_color' => '#DCE8EF', 'text_color' => '#16303F',
            'muted_color' => '#5F7787', 'footer_bg' => '#071C2C',
            'hero_bg_start' => '#04121D', 'hero_bg_mid' => '#0A2A40', 'hero_bg_end' => '#123F5A',
            'welcome_accent' => '#FF7A59', 'welcome_primary' => '#22D3EE', 'welcome_secondary' => '#8B5CF6',
            'table_header_bg' => '#0F3D5E', 'success' => '#10B981', 'danger' => '#EF4444',
            'warning' => '#F59E0B', 'info' => '#38BDF8', 'link_color' => '#0E7490',
            'link_hover_color' => '#155E75', 'heading_color' => '#0B2534',
            'card_shadow' => 'rgba(7,28,44,0.08)', 'input_bg' => '#FFFFFF', 'input_border' => '#CFE0E8',
            'input_focus_border' => '#0891B2', 'badge_bg' => '#E6F4F9', 'overlay_bg' => 'rgba(4,18,29,0.6)',
            'font_family' => "'Schibsted Grotesk', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
            'font_size_base' => '16px', 'font_size_sm' => '14px', 'font_size_lg' => '18px',
            'font_weight_normal' => '400', 'font_weight_bold' => '700',
            'heading_font_family' => "'Bricolage Grotesque', 'Schibsted Grotesk', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif",
            'line_height_base' => '1.6',
            'spacing_xs' => '4px', 'spacing_sm' => '8px', 'spacing_md' => '16px',
            'spacing_lg' => '24px', 'spacing_xl' => '32px', 'spacing_2xl' => '48px',
            'radius_sm' => '6px', 'radius_md' => '12px', 'radius_lg' => '20px', 'radius_full' => '9999px',
            'shadow_sm' => '0 1px 2px rgba(7,28,44,0.06)',
            'shadow_md' => '0 8px 24px rgba(7,28,44,0.08)',
            'shadow_lg' => '0 24px 64px rgba(7,28,44,0.14)',
            'container_max_width' => '1280px',
        ];
    }

    /**
     * Six complete looks. Each is merged over Cumulus, so every preset
     * resolves to all 56 tokens even though it only names what it changes.
     *
     * @return array<string, array{name: string, description: string, tokens: array<string, string>}>
     */
    public static function presets(): array
    {
        $base = self::defaults();

        return [
            'cumulus' => [
                'name' => 'Cumulus',
                'description' => 'Light, airy cloud strata: ink navy, sky cyan and sunrise coral.',
                'tokens' => $base,
            ],
            'stratos' => [
                'name' => 'Stratos',
                'description' => 'Deep space navy with ion violet, electric cyan and aurora green.',
                'tokens' => array_replace($base, [
                    'primary' => '#7DD3FC', 'primary_light' => '#0C2B3D', 'primary_dark' => '#38BDF8',
                    'accent' => '#22D3EE', 'accent_dark' => '#06B6D4', 'nav_bg' => '#050B14',
                    'sidebar_bg' => '#08131F', 'sidebar_text' => '#B6CAD7', 'body_bg' => '#050B14',
                    'card_bg' => '#0B1624', 'border_color' => '#1E3345', 'text_color' => '#E6F1F7',
                    'muted_color' => '#8FA6B6', 'footer_bg' => '#050B14',
                    'hero_bg_start' => '#02060C', 'hero_bg_mid' => '#071A2B', 'hero_bg_end' => '#0B2A40',
                    'welcome_accent' => '#FF8A65', 'welcome_primary' => '#5EEAD4', 'welcome_secondary' => '#A78BFA',
                    'table_header_bg' => '#0B2233', 'heading_color' => '#F4FAFD',
                    'card_shadow' => 'rgba(0,0,0,0.4)', 'input_bg' => '#0D1A2A', 'input_border' => '#274257',
                    'input_focus_border' => '#22D3EE', 'badge_bg' => '#0C2B3D', 'overlay_bg' => 'rgba(0,0,0,0.7)',
                    'shadow_sm' => '0 1px 2px rgba(0,0,0,0.4)',
                    'shadow_md' => '0 12px 34px rgba(0,0,0,0.42)',
                    'shadow_lg' => '0 30px 80px rgba(0,0,0,0.55)',
                ]),
            ],
            'aurora' => [
                'name' => 'Aurora',
                'description' => 'Expressive night sky: magenta, cyan and amber over a violet field.',
                'tokens' => array_replace($base, [
                    'primary' => '#C4B5FD', 'primary_light' => '#241341', 'primary_dark' => '#8B5CF6',
                    'accent' => '#22D3EE', 'accent_dark' => '#0E7490', 'nav_bg' => '#0B0618',
                    'sidebar_bg' => '#150B2A', 'sidebar_text' => '#D8C9F3', 'body_bg' => '#0B0618',
                    'card_bg' => '#170D2B', 'border_color' => '#34204F', 'text_color' => '#F3EBFF',
                    'muted_color' => '#B39BCB', 'footer_bg' => '#0B0618',
                    'hero_bg_start' => '#080312', 'hero_bg_mid' => '#1B0B36', 'hero_bg_end' => '#35134F',
                    'welcome_accent' => '#FDE68A', 'welcome_primary' => '#E879F9', 'welcome_secondary' => '#22D3EE',
                    'table_header_bg' => '#2A1446', 'heading_color' => '#FCF7FF',
                    'card_shadow' => 'rgba(0,0,0,0.45)', 'input_bg' => '#1C1033', 'input_border' => '#3F2A60',
                    'input_focus_border' => '#E879F9', 'badge_bg' => '#2A1446', 'overlay_bg' => 'rgba(5,2,12,0.72)',
                    'radius_md' => '16px', 'radius_lg' => '26px',
                ]),
            ],
            'solar' => [
                'name' => 'Solar',
                'description' => 'Warm daylight: porcelain, ember orange, marigold and deep plum.',
                'tokens' => array_replace($base, [
                    'primary' => '#7C2D12', 'primary_light' => '#FFF1E7', 'primary_dark' => '#4C1D09',
                    'accent' => '#F97316', 'accent_dark' => '#C2410C', 'nav_bg' => '#2A1206',
                    'sidebar_bg' => '#FFF8F1', 'sidebar_text' => '#7C4A2D', 'body_bg' => '#FFF8F1',
                    'card_bg' => '#FFFFFF', 'border_color' => '#F3D9C4', 'text_color' => '#2A1608',
                    'muted_color' => '#8A5A3B', 'footer_bg' => '#2A1206',
                    'hero_bg_start' => '#2A1206', 'hero_bg_mid' => '#6B2D0D', 'hero_bg_end' => '#B45309',
                    'welcome_accent' => '#FFB703', 'welcome_primary' => '#FB923C', 'welcome_secondary' => '#8338EC',
                    'table_header_bg' => '#7C2D12', 'heading_color' => '#2A1608',
                    'card_shadow' => 'rgba(68,30,10,0.10)', 'input_bg' => '#FFFFFF', 'input_border' => '#EBCBB2',
                    'input_focus_border' => '#F97316', 'badge_bg' => '#FFF1E7', 'overlay_bg' => 'rgba(42,18,6,0.55)',
                ]),
            ],
            'mint' => [
                'name' => 'Mint Circuit',
                'description' => 'Fresh technical light: pale mint, forest ink, emerald and teal.',
                'tokens' => array_replace($base, [
                    'primary' => '#065F46', 'primary_light' => '#ECFDF5', 'primary_dark' => '#043D2F',
                    'accent' => '#14B8A6', 'accent_dark' => '#0F766E', 'nav_bg' => '#052E24',
                    'sidebar_bg' => '#F3FFF9', 'sidebar_text' => '#3F6258', 'body_bg' => '#F3FFF9',
                    'card_bg' => '#FFFFFF', 'border_color' => '#CDEBE0', 'text_color' => '#0F2E25',
                    'muted_color' => '#55766C', 'footer_bg' => '#052E24',
                    'hero_bg_start' => '#021A13', 'hero_bg_mid' => '#064E3B', 'hero_bg_end' => '#0F766E',
                    'welcome_accent' => '#FBBF24', 'welcome_primary' => '#2DD4BF', 'welcome_secondary' => '#38BDF8',
                    'table_header_bg' => '#065F46', 'heading_color' => '#0F2E25',
                    'card_shadow' => 'rgba(6,60,44,0.08)', 'input_bg' => '#FFFFFF', 'input_border' => '#BFE3D6',
                    'input_focus_border' => '#14B8A6', 'badge_bg' => '#ECFDF5', 'overlay_bg' => 'rgba(3,30,22,0.55)',
                ]),
            ],
            'editorial' => [
                'name' => 'Editorial',
                'description' => 'Restrained monochrome with one signal red, for layout-led brands.',
                'tokens' => array_replace($base, [
                    'primary' => '#111111', 'primary_light' => '#F4F4F2', 'primary_dark' => '#000000',
                    'accent' => '#E11D48', 'accent_dark' => '#BE123C', 'nav_bg' => '#111111',
                    'sidebar_bg' => '#FAFAF8', 'sidebar_text' => '#4A4A48', 'body_bg' => '#FAFAF8',
                    'card_bg' => '#FFFFFF', 'border_color' => '#E5E5E1', 'text_color' => '#1A1A1A',
                    'muted_color' => '#6B6B66', 'footer_bg' => '#111111',
                    'hero_bg_start' => '#0A0A0A', 'hero_bg_mid' => '#1C1C1C', 'hero_bg_end' => '#2E2E2E',
                    'welcome_accent' => '#E11D48', 'welcome_primary' => '#F4F4F2', 'welcome_secondary' => '#A3A39E',
                    'table_header_bg' => '#111111', 'heading_color' => '#0A0A0A',
                    'card_shadow' => 'rgba(0,0,0,0.06)', 'input_bg' => '#FFFFFF', 'input_border' => '#D8D8D3',
                    'input_focus_border' => '#111111', 'badge_bg' => '#F4F4F2', 'overlay_bg' => 'rgba(0,0,0,0.55)',
                    'radius_sm' => '2px', 'radius_md' => '4px', 'radius_lg' => '8px',
                    'shadow_sm' => '0 1px 0 rgba(0,0,0,0.04)',
                    'shadow_md' => '0 6px 18px rgba(0,0,0,0.06)',
                    'shadow_lg' => '0 20px 50px rgba(0,0,0,0.10)',
                ]),
            ],
        ];
    }

    /**
     * @return array{name: string, description: string, tokens: array<string, string>}|null
     */
    public static function preset(string $key): ?array
    {
        $presets = self::presets();

        return $presets[$key] ?? null;
    }

    /**
     * Keep only known, valid tokens. Anything refused is simply absent, so the
     * caller can fall back to the preset or the current value.
     *
     * @param array<string, mixed> $tokens
     * @return array<string, string>
     */
    public static function sanitize(array $tokens): array
    {
        $clean = [];
        foreach (self::allKeys() as $key) {
            if (array_key_exists($key, $tokens) && self::isValid($key, $tokens[$key])) {
                $clean[$key] = trim((string) $tokens[$key]);
            }
        }

        return $clean;
    }

    /**
     * The same shape PNLCS enforces on a theme token: one CSS value, at most
     * 200 characters, no statement separators, markup, comments, url() or
     * expression(), and no quote or bracket left open.
     */
    public static function isValid(string $key, mixed $value): bool
    {
        if (! in_array($key, self::allKeys(), true) || ! is_scalar($value)) {
            return false;
        }

        $value = trim((string) $value);
        if ($value === '' || mb_strlen($value) > 200) {
            return false;
        }

        if (preg_match('/[;{}<>\\\\]/', $value)) {
            return false;
        }
        if (str_contains($value, '/*') || str_contains($value, '*/')) {
            return false;
        }
        if (preg_match('/url\s*\(/i', $value) || preg_match('/expression\s*\(/i', $value)) {
            return false;
        }
        if (self::hasOpenQuoteOrBracket($value)) {
            return false;
        }

        if (self::isColor($key)) {
            return (bool) preg_match('/^(#[0-9a-fA-F]{3,8}|[a-zA-Z]+|(rgb|rgba|hsl|hsla|oklch|oklab|lab|lch|color|color-mix|var)\(.+\))$/s', $value);
        }

        return true;
    }

    private static function hasOpenQuoteOrBracket(string $value): bool
    {
        $depth = 0;
        $quote = null;
        $length = strlen($value);

        for ($i = 0; $i < $length; $i++) {
            $char = $value[$i];
            if ($quote !== null) {
                if ($char === $quote && ($i === 0 || $value[$i - 1] !== '\\')) {
                    $quote = null;
                }
                continue;
            }
            if ($char === '"' || $char === "'") {
                $quote = $char;
            } elseif ($char === '(' || $char === '[') {
                $depth++;
            } elseif ($char === ')' || $char === ']') {
                $depth--;
                if ($depth < 0) {
                    return true;
                }
            }
        }

        return $depth !== 0 || $quote !== null;
    }

    /**
     * CSS custom properties for the valid tokens, with PNLCS's naming rule
     * (`primary_light` becomes `--theme-primary-light`).
     *
     * @param array<string, mixed> $tokens
     */
    public static function css(array $tokens): string
    {
        $css = '';
        foreach (self::sanitize($tokens) as $key => $value) {
            $css .= '--theme-'.str_replace('_', '-', $key).':'.$value.';';
        }

        return $css;
    }

    /**
     * WCAG contrast ratio for two hex colours; null when either cannot be read
     * as hex (the editor then shows no verdict rather than a wrong one).
     */
    public static function contrast(?string $foreground, ?string $background): ?float
    {
        $a = self::luminance($foreground);
        $b = self::luminance($background);
        if ($a === null || $b === null) {
            return null;
        }
        $light = max($a, $b);
        $dark = min($a, $b);

        return round(($light + 0.05) / ($dark + 0.05), 2);
    }

    private static function luminance(?string $hex): ?float
    {
        if (! is_string($hex)) {
            return null;
        }
        $hex = ltrim(trim($hex), '#');
        if (! in_array(strlen($hex), [3, 6], true) || ! ctype_xdigit($hex)) {
            return null;
        }
        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }
        $channels = [];
        foreach ([0, 2, 4] as $offset) {
            $channel = hexdec(substr($hex, $offset, 2)) / 255;
            $channels[] = $channel <= 0.03928 ? $channel / 12.92 : (($channel + 0.055) / 1.055) ** 2.4;
        }

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }
}
