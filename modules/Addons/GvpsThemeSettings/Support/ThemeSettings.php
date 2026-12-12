<?php

namespace Modules\Addons\GvpsThemeSettings\Support;

use App\Models\AddonSetting;

/**
 * Reads the GVPS theme settings and builds the head HTML that carries them
 * to the client area.
 *
 * The GVPS theme owns the look; this addon owns the admin's choices and
 * publishes them through one small contract (documented in the README):
 *
 *   nav_layout          -> html[data-gvps-nav]
 *   appearance_default  -> html[data-gvps-appearance-default]
 *   allow_client_toggle -> html[data-gvps-allow-toggle]
 *   accent              -> CSS variable --gvps-accent
 *   density             -> html[data-gvps-density]
 *   font_preset         -> CSS variable --gvps-font-family
 *   logo_url            -> CSS variable --gvps-logo-url
 *   favicon_url         -> <link rel="icon">
 *
 * The theme consumes these in CSS/Blade only, and falls back to the same
 * defaults when this addon is absent. Every read is guarded: this code runs
 * in the head of every client page, and a missing table (install, migration)
 * must never break the page.
 */
final class ThemeSettings
{
    public const ADDON = 'gvps_theme_settings';

    public const NAV_LAYOUTS = ['topbar', 'sidebar'];

    public const APPEARANCES = ['light', 'dark', 'system'];

    /** The accent presets the theme's CSS is tuned for. */
    public const ACCENTS = [
        'blue' => '#2878E5',
        'teal' => '#0F8B8D',
        'violet' => '#6D5CE8',
        'amber' => '#C87918',
    ];

    public const DENSITIES = ['comfortable', 'compact'];

    /** Font stacks are fixed: no free-form values reach the page. */
    public const FONTS = [
        'system' => 'system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
        'inter' => '"Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
    ];

    public static function navLayout(): string
    {
        return self::choice('nav_layout', self::NAV_LAYOUTS, 'topbar');
    }

    public static function appearanceDefault(): string
    {
        return self::choice('appearance_default', self::APPEARANCES, 'system');
    }

    public static function allowClientToggle(): bool
    {
        try {
            return filter_var(AddonSetting::getSetting(self::ADDON, 'allow_client_toggle', '1'), FILTER_VALIDATE_BOOLEAN);
        } catch (\Throwable) {
            return true;
        }
    }

    public static function accentHex(): string
    {
        $accent = self::choice('accent', array_keys(self::ACCENTS), 'blue');

        return self::ACCENTS[$accent];
    }

    public static function density(): string
    {
        return self::choice('density', self::DENSITIES, 'comfortable');
    }

    public static function fontPreset(): string
    {
        return self::choice('font_preset', array_keys(self::FONTS), 'system');
    }

    public static function fontFamily(): string
    {
        return self::FONTS[self::fontPreset()];
    }

    public static function logoUrl(): string
    {
        return self::safeUrl(self::text('logo_url'));
    }

    public static function faviconUrl(): string
    {
        return self::safeUrl(self::text('favicon_url'));
    }

    /**
     * Every effective value, for the admin page.
     *
     * @return array<string, string>
     */
    public static function values(): array
    {
        return [
            'nav_layout' => self::navLayout(),
            'appearance_default' => self::appearanceDefault(),
            'allow_client_toggle' => self::allowClientToggle() ? '1' : '0',
            'accent' => self::accentHex(),
            'density' => self::density(),
            'font_preset' => self::fontPreset(),
            'logo_url' => self::logoUrl(),
            'favicon_url' => self::faviconUrl(),
        ];
    }

    /**
     * The <style>, the data-attribute <script> and the favicon <link> the
     * client-area head prints. The style declares the CSS variables, the
     * script tags the <html> element - ClientAreaHeadOutput is echoed at the
     * end of the head, where the html tag is already open, so attributes
     * cannot be printed there directly.
     */
    public static function headHtml(): string
    {
        $vars = '--gvps-accent:'.self::accentHex()
            .';--gvps-font-family:'.self::fontFamily();

        if (($logo = self::logoUrl()) !== '') {
            // Quotes and backslashes are already stripped by safeUrl(), so
            // the value cannot leave this string.
            $vars .= ';--gvps-logo-url:url("'.$logo.'")';
        }

        $html = '<style id="gvps-theme-settings">/* GVPS theme settings (GvpsThemeSettings addon) */:root{'.$vars.'}</style>'
            .'<script data-gvps-theme-settings>(function(){var d=document.documentElement;'
            ."d.setAttribute('data-gvps-nav','".self::attr(self::navLayout())."');"
            ."d.setAttribute('data-gvps-appearance-default','".self::attr(self::appearanceDefault())."');"
            ."d.setAttribute('data-gvps-allow-toggle','".self::attr(self::allowClientToggle() ? '1' : '0')."');"
            ."d.setAttribute('data-gvps-density','".self::attr(self::density())."');"
            .'})();</script>';

        if (($favicon = self::faviconUrl()) !== '') {
            $html .= '<link rel="icon" href="'.e($favicon).'">';
        }

        return $html;
    }

    private static function choice(string $key, array $allowed, string $default): string
    {
        try {
            $value = strtolower(trim((string) AddonSetting::getSetting(self::ADDON, $key, $default)));
        } catch (\Throwable) {
            return $default;
        }

        return in_array($value, $allowed, true) ? $value : $default;
    }

    private static function text(string $key): string
    {
        try {
            return trim((string) AddonSetting::getSetting(self::ADDON, $key, ''));
        } catch (\Throwable) {
            return '';
        }
    }

    /** Whitelisted values only reach the inline script; this is belt and braces. */
    private static function attr(string $value): string
    {
        return preg_replace('/[^a-z0-9_-]/', '', $value) ?? '';
    }

    /**
     * A URL safe to print both inside a CSS url("...") and an HTML attribute,
     * or '' when the stored value is not one. Only http(s), relative paths
     * and inline image data URIs pass: quotes, backslashes, angle brackets
     * and control characters are stripped so the value cannot leave its
     * string, and any other scheme (javascript:, ftp:, non-image data:) is
     * rejected outright.
     */
    public static function safeUrl(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }

        $url = preg_replace("/[\x00-\x1F\x7F\"'\\\\<>]/", '', $url) ?? '';
        if ($url === '') {
            return '';
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if ($scheme !== '' && ! in_array($scheme, ['http', 'https', 'data'], true)) {
            return '';
        }

        if ($scheme === 'data' && preg_match('/^data:image\/(?:png|jpe?g|gif|webp|svg\+xml)[;,]/i', $url) !== 1) {
            return '';
        }

        return $url;
    }
}
