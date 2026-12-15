<?php

namespace Modules\Addons\CloudzyStudio;

use App\Contracts\AddonModuleInterface;
use App\Contracts\AdminMenuProvider;
use Illuminate\Http\Request;
use Modules\Addons\CloudzyStudio\Support\Settings;
use Modules\Addons\CloudzyStudio\Support\Style;

/**
 * Cloudzy Studio.
 *
 * The admin half of the Cloudzy theme: a Style Builder that generates the
 * whole design from a handful of brand inputs, a Website tab for the public
 * homepage, brand identity fields and a style library. The theme renders;
 * this addon decides what to render — and both ship separately, so a PNLCS
 * install can run the theme without the addon.
 *
 * Everything is stored in PNLCS's own addon_settings table; the addon owns
 * no database tables.
 */
class CloudzyStudioModule implements AddonModuleInterface, AdminMenuProvider
{
    /** Cache-busting version for the asset route. Keep in step with getVersion(). */
    public const VERSION = '1.0.2';

    public function getName(): string
    {
        return 'cloudzy_studio';
    }

    public function getDisplayName(): string
    {
        return 'Cloudzy Studio';
    }

    public function getDescription(): string
    {
        return 'Style Builder, layout and homepage builder for the Cloudzy theme.';
    }

    public function getVersion(): string
    {
        return '1.0.2';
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
                'version' => '1.0.2',
                'date' => '2026-12-15',
                'changes' => [
                    'When the Cloudzy theme is active, hide PNLCS Appearance Colors, Homepage Builder and Dark Mode tabs and route those hashes into Cloudzy Studio.',
                    'Fix Style Builder colour pickers and surface validation errors so style edits actually save.',
                    'Replace the Website tab with a freeform section/column/widget homepage builder stored in addon_settings; empty document falls back to PNLCS sections.',
                ],
            ],
            [
                'version' => '1.0.1',
                'date' => '2026-12-15',
                'changes' => [
                    'Make the asset-controller test portable on the official Alpine/musl runtime image, where PHP does not define the GLOB_BRACE constant; application routes and behaviour are unchanged.',
                    'Align the asset cache-busting version and module version with the 1.0.1 release. Pairs with the Cloudzy theme 1.0.1 client-area fixes.',
                ],
            ],
            [
                'version' => '1.0.0',
                'date' => '2026-12-14',
                'changes' => [
                    'Initial 1.0.0 release. The Style Builder generates all 56 PNLCS tokens — light and dark — from a handful of brand inputs (colours, fonts, radius, shadows), with manual per-token overrides on top.',
                    'Live preview panel: representative client pages rendered with the theme\'s own classes, desktop/mobile and light/dark toggles.',
                    'One client layout setting: Sidebar or Topbar, left or right, collapsible rail, comfortable/compact density, condensed rhythm.',
                    'Website tab: build the public homepage from PNLCS\'s own homepage sections, with four new Cloudzy section types.',
                    'Brand screen (name, mark, tagline, logo) and Library (saved styles, export/import, diagnostics, reset).',
                    'All settings live in PNLCS\'s addon_settings table; no addon-owned database tables. An install from an earlier build keeps its brand and saved Looks through the bundled migration.',
                ],
            ],
        ];
    }

    public function activate(): array
    {
        return ['success' => true, 'message' => 'Cloudzy Studio activated.'];
    }

    public function deactivate(): array
    {
        return ['success' => true, 'message' => 'Cloudzy Studio deactivated. The theme keeps its shipped defaults.'];
    }

    public function upgrade(string $fromVersion): array
    {
        return ['success' => true, 'message' => 'Cloudzy Studio upgraded from '.$fromVersion.'.'];
    }

    /**
     * The small card on the generic addon page: a status line and the way
     * into the studio.
     */
    public function output(Request $request): string
    {
        $style = Settings::style();
        $presets = Style::presets();
        $presetName = $presets[$style['preset']]['name'] ?? $style['preset'];
        $modified = count($style['overrides']['light']) + count($style['overrides']['dark']);

        return '<div style="display:flex;flex-direction:column;gap:10px;">'
            .'<div style="font-size:13.5px;">Active style: <strong>'.e($presetName).'</strong>'
            .($modified > 0 ? ' · '.$modified.' token override'.($modified === 1 ? '' : 's') : '')
            .'</div>'
            .'<div><a href="'.e(route('cloudzy.admin.overview')).'" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:8px;background:var(--primary,#2062c4);color:#fff;text-decoration:none;font-size:13px;font-weight:600;">Open Cloudzy Studio</a></div>'
            .'</div>';
    }

    /**
     * Legacy Extensions-screen entry. Required by the contract even though
     * adminMenu() supersedes it for navigation: PNLCS 1.37 declares
     * sidebar() abstract on AddonModuleInterface, so omitting it is a
     * fatal class-compile error.
     *
     * @return array<int, array<string, mixed>>
     */
    public function sidebar(): array
    {
        return [[
            'label' => 'Cloudzy Studio',
            'icon' => 'palette',
            'url' => '/admin/cloudzy',
        ]];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function adminMenu(): array
    {
        return [[
            'location' => 'extensions',
            'label' => 'Cloudzy Studio',
            'route' => 'cloudzy.admin.overview',
            'permission' => 'manage_settings',
            'order' => 40,
        ]];
    }

    /**
     * Settings are edited in the Studio screens, not in the addon's generic
     * settings form.
     *
     * @return array<int, array<string, mixed>>
     */
    public function config(): array
    {
        return [];
    }
}
