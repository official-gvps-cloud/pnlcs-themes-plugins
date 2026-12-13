<?php

namespace Modules\Addons\CloudzyStudio;

use App\Contracts\AddonModuleInterface;
use App\Contracts\AdminMenuProvider;
use Illuminate\Http\Request;
use Modules\Addons\CloudzyStudio\Support\Settings;

/**
 * Cloudzy Studio.
 *
 * The admin half of the Cloudzy theme: saved Looks, per-token palette editing,
 * client layout modes, per-page design overrides and a structured page editor.
 * The theme renders; this addon decides what to render, and both ship
 * separately so a PNLCS install can run the theme without the addon.
 */
class CloudzyStudioModule implements AddonModuleInterface, AdminMenuProvider
{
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
        return 'Palette, layout and page customization for the Cloudzy theme.';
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
                    'Six complete Cloudzy Looks with per-token color editing.',
                    'Single, dual and collapsible client sidebar modes.',
                    'Per-page design, palette, layout and structured section overrides.',
                    'Structured page editor with draft/publish, revisions and SEO fields.',
                    'Export/import, diagnostics and a one-step reset.',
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

    public function output(Request $request): string
    {
        $appearance = Settings::appearance();
        $layout = Settings::layout();

        return view('cloudzy::admin.embed', [
            'appearance' => $appearance,
            'layout' => $layout,
            'pages' => Settings::pageCount(),
        ])->render();
    }

    /**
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
