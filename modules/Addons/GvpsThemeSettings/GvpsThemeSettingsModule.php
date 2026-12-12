<?php

namespace Modules\Addons\GvpsThemeSettings;

use App\Contracts\AddonModuleInterface;
use Illuminate\Http\Request;
use Modules\Addons\GvpsThemeSettings\Support\ThemeSettings;

/**
 * GVPS Theme Settings.
 *
 * The admin side of the GVPS client-area theme: it stores the operator's
 * choices (navigation layout, appearance, accent, density, fonts, logo and
 * favicon) and publishes them to the client area through the
 * ClientAreaHeadOutput hook (see hooks.php and Support/ThemeSettings). The
 * theme reads only the published data attributes and CSS variables, so it
 * keeps working with its own defaults when this addon is absent.
 */
class GvpsThemeSettingsModule implements AddonModuleInterface
{
    public function getName(): string
    {
        return ThemeSettings::ADDON;
    }

    public function getDisplayName(): string
    {
        return 'GVPS Theme Settings';
    }

    public function getDescription(): string
    {
        return 'Admin settings for the GVPS client-area theme: navigation layout, appearance, accent color, density, fonts, logo and favicon.';
    }

    public function getVersion(): string
    {
        return '1.0.0';
    }

    public function getAuthor(): string
    {
        return 'GVPS';
    }

    /**
     * @return array<int, array{version: string, date: string, changes: array<int, string>}>
     */
    public function changelog(): array
    {
        return [
            [
                'version' => '1.0.0',
                'date' => '2026-12-12',
                'changes' => [
                    'Initial release: the shared theme-settings contract (navigation layout, appearance policy, accent preset, density, font preset, logo, favicon).',
                    'Client-area head injection: data attributes on <html>, CSS variables and the favicon link.',
                ],
            ],
        ];
    }

    public function activate(): array
    {
        return ['success' => true, 'message' => 'GVPS Theme Settings activated.'];
    }

    public function deactivate(): array
    {
        return ['success' => true, 'message' => 'GVPS Theme Settings deactivated.'];
    }

    public function upgrade(string $fromVersion): array
    {
        return ['success' => true, 'message' => 'GVPS Theme Settings upgraded from '.e($fromVersion).'.'];
    }

    /**
     * The settings model. Bounded on purpose: only presets the theme's CSS
     * is tuned for, no arbitrary CSS and no free-form font values.
     *
     * @return array<int, array<string, mixed>>
     */
    public function config(): array
    {
        return [
            [
                'name' => 'nav_layout',
                'label' => 'Navigation layout',
                'type' => 'select',
                'options' => [
                    'topbar' => 'Topbar (horizontal navigation)',
                    'sidebar' => 'Sidebar (vertical navigation, mobile drawer)',
                ],
                'default' => 'topbar',
                'hint' => 'The theme renders the client navigation as a topbar or as a collapsible sidebar.',
            ],
            [
                'name' => 'appearance_default',
                'label' => 'Default appearance',
                'type' => 'select',
                'options' => [
                    'system' => 'Follow the visitor\'s system setting',
                    'light' => 'Light',
                    'dark' => 'Dark',
                ],
                'default' => 'system',
                'hint' => 'What a visitor sees before choosing anything themselves.',
            ],
            [
                'name' => 'allow_client_toggle',
                'label' => 'Let visitors switch light/dark',
                'type' => 'checkbox',
                'default' => '1',
                'hint' => 'Off forces the default appearance on everyone.',
            ],
            [
                'name' => 'accent',
                'label' => 'Accent color',
                'type' => 'select',
                'options' => [
                    'blue' => 'Blue #2878E5 (default)',
                    'teal' => 'Teal #0F8B8D',
                    'violet' => 'Violet #6D5CE8',
                    'amber' => 'Amber #C87918',
                ],
                'default' => 'blue',
                'hint' => 'Primary buttons, links and highlights. Presets only - custom hex values are not offered.',
            ],
            [
                'name' => 'density',
                'label' => 'Density',
                'type' => 'select',
                'options' => [
                    'comfortable' => 'Comfortable (default)',
                    'compact' => 'Compact (tighter spacing, more per screen)',
                ],
                'default' => 'comfortable',
                'hint' => 'Scales the theme\'s spacing and paddings.',
            ],
            [
                'name' => 'font_preset',
                'label' => 'Font preset',
                'type' => 'select',
                'options' => [
                    'system' => 'System UI font stack',
                    'inter' => 'Inter (bundled by the theme)',
                ],
                'default' => 'system',
                'hint' => 'Bundled fonts only - custom font families are not offered.',
            ],
            [
                'name' => 'logo_url',
                'label' => 'Logo URL',
                'type' => 'text',
                'default' => '',
                'hint' => 'https://... , a path like /themes/gvps/assets/logo.svg, or an image data URI. Empty keeps the theme\'s own logo.',
            ],
            [
                'name' => 'favicon_url',
                'label' => 'Favicon URL',
                'type' => 'text',
                'default' => '',
                'hint' => 'https://... , a path like /favicon.ico, or an image data URI. Empty keeps the platform favicon.',
            ],
        ];
    }

    /**
     * @return array<int, array{label: string, icon: string, url: string}>
     */
    public function sidebar(): array
    {
        return [
            [
                'label' => 'GVPS Theme Settings',
                'icon' => 'palette',
                'url' => '/admin/config/addons/modules/'.ThemeSettings::ADDON,
            ],
        ];
    }

    public function output(Request $request): string
    {
        $values = ThemeSettings::values();

        $rows = [
            ['Navigation layout', $values['nav_layout'] === 'sidebar' ? 'Sidebar' : 'Topbar', $values['nav_layout']],
            ['Default appearance', ucfirst($values['appearance_default']), $values['appearance_default']],
            ['Client light/dark toggle', $values['allow_client_toggle'] === '1' ? 'Allowed' : 'Disabled', $values['allow_client_toggle']],
            ['Accent color', $values['accent'], $values['accent']],
            ['Density', ucfirst($values['density']), $values['density']],
            ['Font preset', $values['font_preset'] === 'inter' ? 'Inter (bundled)' : 'System UI stack', $values['font_preset']],
            ['Logo URL', $values['logo_url'] !== '' ? $values['logo_url'] : 'Theme default', $values['logo_url']],
            ['Favicon URL', $values['favicon_url'] !== '' ? $values['favicon_url'] : 'Platform default', $values['favicon_url']],
        ];

        $table = '<table style="width:100%;border-collapse:collapse;font-size:13px;">';
        foreach ($rows as [$label, $display, $raw]) {
            $table .= '<tr>'
                .'<td style="padding:8px 10px;border-bottom:1px solid var(--border);color:var(--pn-muted);width:38%;">'.e($label).'</td>'
                .'<td style="padding:8px 10px;border-bottom:1px solid var(--border);font-weight:600;">'.e($display)
                .($raw !== $display && $raw !== '' ? ' <span style="color:var(--pn-muted);font-weight:400;">('.e($raw).')</span>' : '')
                .'</td>'
                .'</tr>';
        }
        $table .= '</table>';

        return '<p style="font-size:13px;color:var(--pn-muted);margin:0 0 14px;">'
            .'These settings are published to the client area on every page: data attributes on the '
            .'<code>&lt;html&gt;</code> element (navigation layout, appearance policy, density), CSS variables '
            .'(<code>--gvps-accent</code>, <code>--gvps-font-family</code>, <code>--gvps-logo-url</code>) and the favicon link. '
            .'The GVPS theme reads them in CSS/Blade only; with the addon inactive it falls back to the same defaults.'
            .'</p>'
            .$table
            .'<p style="font-size:12px;color:var(--pn-muted);margin:14px 0 0;">'
            .'Values are preset-bound and URL-safe: a logo or favicon that is not http(s), a relative path or an '
            .'image data URI is ignored and the default stays.'
            .'</p>';
    }
}
