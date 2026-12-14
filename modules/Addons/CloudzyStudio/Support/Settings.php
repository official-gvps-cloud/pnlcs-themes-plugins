<?php

namespace Modules\Addons\CloudzyStudio\Support;

use App\Models\AddonSetting;
use App\Services\ThemeService;
use Illuminate\Support\Facades\Schema;
use Modules\Addons\CloudzyStudio\Models\CloudzyLook;
use Modules\Addons\CloudzyStudio\Models\CloudzyPageRevision;
use Modules\Addons\CloudzyStudio\Models\CloudzyPageSetting;

/**
 * Reads and writes everything Cloudzy Studio owns. Global appearance and
 * layout live in the platform's encrypted addon settings; page overrides,
 * revisions and saved Looks live in the addon's own tables.
 *
 * Every read is defensive: the theme and the addon are separate packages, and
 * a page must never break because the addon is inactive or a migration has not
 * run yet.
 */
class Settings
{
    public const ADDON = 'cloudzy_studio';
    public const APPEARANCE = 'appearance';
    public const LAYOUT = 'layout';
    public const BRANDING = 'branding';
    public const SCHEMA = 1;

    /**
     * @return array{preset: string, overrides: array<string, string>, tokens: array<string, string>, dark_preset: string, dark_overrides: array<string, string>, dark_tokens: array<string, string>}
     */
    public static function appearance(): array
    {
        $raw = self::readJson(self::APPEARANCE);
        $presets = Tokens::presets();
        $preset = isset($presets[$raw['preset'] ?? '']) ? (string) $raw['preset'] : 'cumulus';
        $overrides = Tokens::sanitize(is_array($raw['overrides'] ?? null) ? $raw['overrides'] : []);

        // Stratos is the shipped night palette. Existing installs that saved
        // an appearance before dark mode existed get it without a migration.
        $darkPreset = isset($presets[$raw['dark_preset'] ?? '']) ? (string) $raw['dark_preset'] : 'stratos';
        if (! isset($presets[$darkPreset])) {
            $darkPreset = 'stratos';
        }
        $darkOverrides = Tokens::sanitize(is_array($raw['dark_overrides'] ?? null) ? $raw['dark_overrides'] : []);

        return [
            'preset' => $preset,
            'overrides' => $overrides,
            'tokens' => array_replace($presets[$preset]['tokens'], $overrides),
            'dark_preset' => $darkPreset,
            'dark_overrides' => $darkOverrides,
            'dark_tokens' => array_replace($presets[$darkPreset]['tokens'], $darkOverrides),
        ];
    }

    /**
     * Save the light look and, when supplied, its dark counterpart. Called with
     * two arguments by older code, it keeps the existing dark choice.
     *
     * @param array<string, mixed> $overrides
     * @param array<string, mixed>|null $darkOverrides
     */
    public static function saveAppearance(string $preset, array $overrides = [], ?string $darkPreset = null, ?array $darkOverrides = null): void
    {
        $presets = Tokens::presets();
        if (! isset($presets[$preset])) {
            $preset = 'cumulus';
        }

        $current = self::appearance();
        $darkPreset = $darkPreset ?? $current['dark_preset'];
        if (! isset($presets[$darkPreset])) {
            $darkPreset = 'stratos';
        }
        $darkOverrides = $darkOverrides === null
            ? $current['dark_overrides']
            : Tokens::sanitize($darkOverrides);

        self::writeJson(self::APPEARANCE, [
            'schema' => self::SCHEMA,
            'preset' => $preset,
            'overrides' => Tokens::sanitize($overrides),
            'dark_preset' => $darkPreset,
            'dark_overrides' => $darkOverrides,
        ]);
    }

    /**
     * Editable brand text and images. Every field is optional; the theme falls
     * back to PNLCS's company name and custom logo when it is empty.
     *
     * @return array{name: string, mark: string, tagline: string, logo: string, context_image: string, context_note: string}
     */
    public static function branding(): array
    {
        return Branding::sanitize(self::readJson(self::BRANDING));
    }

    /**
     * @param array<string, mixed> $branding
     */
    public static function saveBranding(array $branding): void
    {
        self::writeJson(self::BRANDING, ['schema' => self::SCHEMA] + Branding::sanitize($branding));
    }

    /**
     * @return array{sidebar_mode: string, density: string, position: string, sidebar_width: int, sticky: bool, header: string, footer: string, content_width: string}
     */
    public static function layout(): array
    {
        $defaults = [
            'sidebar_mode' => 'single',
            'density' => 'comfortable',
            'position' => 'left',
            'sidebar_width' => 272,
            'sticky' => true,
            'header' => 'standard',
            'footer' => 'standard',
            'content_width' => 'fluid',
        ];

        $raw = self::readJson(self::LAYOUT);

        return [
            'sidebar_mode' => in_array($raw['sidebar_mode'] ?? '', ['single', 'dual', 'collapsed'], true) ? $raw['sidebar_mode'] : $defaults['sidebar_mode'],
            'density' => in_array($raw['density'] ?? '', ['compact', 'comfortable'], true) ? $raw['density'] : $defaults['density'],
            'position' => in_array($raw['position'] ?? '', ['left', 'right'], true) ? $raw['position'] : $defaults['position'],
            'sidebar_width' => max(220, min(360, (int) ($raw['sidebar_width'] ?? $defaults['sidebar_width']))),
            'sticky' => array_key_exists('sticky', $raw) ? (bool) $raw['sticky'] : $defaults['sticky'],
            'header' => in_array($raw['header'] ?? '', ['standard', 'minimal'], true) ? $raw['header'] : $defaults['header'],
            'footer' => in_array($raw['footer'] ?? '', ['standard', 'minimal'], true) ? $raw['footer'] : $defaults['footer'],
            'content_width' => in_array($raw['content_width'] ?? '', ['fluid', 'boxed'], true) ? $raw['content_width'] : $defaults['content_width'],
        ];
    }

    /**
     * @param array<string, mixed> $layout
     */
    public static function saveLayout(array $layout): void
    {
        self::writeJson(self::LAYOUT, ['schema' => self::SCHEMA] + self::layoutFrom($layout));
    }

    /**
     * @param array<string, mixed> $layout
     * @return array<string, mixed>
     */
    private static function layoutFrom(array $layout): array
    {
        // Saving goes through the same whitelist as reading by writing first
        // and reading back is not possible before the write, so normalise here.
        $defaults = [
            'sidebar_mode' => 'single', 'density' => 'comfortable', 'position' => 'left',
            'sidebar_width' => 272, 'sticky' => true, 'header' => 'standard',
            'footer' => 'standard', 'content_width' => 'fluid',
        ];
        $clean = [];
        $clean['sidebar_mode'] = in_array($layout['sidebar_mode'] ?? '', ['single', 'dual', 'collapsed'], true) ? $layout['sidebar_mode'] : $defaults['sidebar_mode'];
        $clean['density'] = in_array($layout['density'] ?? '', ['compact', 'comfortable'], true) ? $layout['density'] : $defaults['density'];
        $clean['position'] = in_array($layout['position'] ?? '', ['left', 'right'], true) ? $layout['position'] : $defaults['position'];
        $clean['sidebar_width'] = max(220, min(360, (int) ($layout['sidebar_width'] ?? $defaults['sidebar_width'])));
        $clean['sticky'] = ! empty($layout['sticky']);
        $clean['header'] = in_array($layout['header'] ?? '', ['standard', 'minimal'], true) ? $layout['header'] : $defaults['header'];
        $clean['footer'] = in_array($layout['footer'] ?? '', ['standard', 'minimal'], true) ? $layout['footer'] : $defaults['footer'];
        $clean['content_width'] = in_array($layout['content_width'] ?? '', ['fluid', 'boxed'], true) ? $layout['content_width'] : $defaults['content_width'];

        return $clean;
    }

    /**
     * @return array{page: array<string, mixed>, setting: ?CloudzyPageSetting}|null
     */
    public static function pageForRoute(?string $routeName, bool $publishedOnly = true): ?array
    {
        $entry = Pages::forRoute($routeName);
        if (! $entry) {
            return null;
        }

        return ['page' => $entry, 'setting' => self::pageSetting($entry['key'], $publishedOnly)];
    }

    public static function pageSetting(string $key, bool $publishedOnly = true): ?CloudzyPageSetting
    {
        try {
            $query = CloudzyPageSetting::where('page_key', $key);
            if ($publishedOnly) {
                $query->where('status', 'published');
            }

            return $query->first();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Save a page, keep the previous payload as a revision, and prune old
     * revisions. Anything invalid falls back to a safe value instead of being
     * stored.
     *
     * @param array<string, mixed> $data
     */
    public static function savePage(string $key, array $data): CloudzyPageSetting
    {
        $entry = Pages::find($key);
        if (! $entry) {
            throw new \InvalidArgumentException('Unknown page key.');
        }

        $presets = Tokens::presets();
        $designKey = is_string($data['design'] ?? null) ? $data['design'] : '';
        $paletteKey = is_string($data['palette'] ?? null) ? $data['palette'] : '';
        $design = isset($presets[$designKey]) ? $designKey : '';
        $palette = isset($presets[$paletteKey]) ? $paletteKey : '';

        $layout = [];
        if (is_array($data['layout'] ?? null)) {
            $allowed = [
                'sidebar_mode' => ['single', 'dual', 'collapsed'],
                'density' => ['compact', 'comfortable'],
                'content_width' => ['fluid', 'boxed'],
            ];
            foreach ($allowed as $field => $values) {
                $value = $data['layout'][$field] ?? null;
                if (is_scalar($value) && in_array((string) $value, $values, true)) {
                    $layout[$field] = (string) $value;
                }
            }
        }

        $sections = Blocks::normalize(is_array($data['sections'] ?? null) ? $data['sections'] : [], $entry['blocks']);

        $seo = [];
        foreach (['title' => 160, 'description' => 300, 'image' => 500] as $field => $max) {
            $raw = $data['seo'][$field] ?? '';
            $value = is_scalar($raw) ? trim((string) $raw) : '';
            if ($value !== '') {
                $seo[$field] = mb_substr($value, 0, $max);
            }
        }

        $status = ($data['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
        $existing = self::pageSetting($key, false);

        $payload = [
            'page_key' => $key,
            'area' => $entry['area'],
            'design' => $design,
            'palette' => $palette,
            'layout' => $layout,
            'sections' => $sections,
            'seo' => $seo,
            'status' => $status,
            'updated_by' => auth('admin')->id(),
        ];

        if ($existing) {
            CloudzyPageRevision::create([
                'page_key' => $key,
                'revision' => $existing->revision,
                'payload' => [
                    'design' => $existing->design,
                    'palette' => $existing->palette,
                    'layout' => $existing->layout,
                    'sections' => $existing->sections,
                    'seo' => $existing->seo,
                    'status' => $existing->status,
                ],
                'created_by' => $existing->updated_by,
                'created_at' => now(),
            ]);
            $payload['revision'] = $existing->revision + 1;
            $existing->update($payload);
            $setting = $existing;
            CloudzyPageRevision::where('page_key', $key)
                ->orderByDesc('revision')
                ->skip(20)
                ->take(1000)
                ->pluck('id')
                ->each(fn ($id) => CloudzyPageRevision::whereKey($id)->delete());
        } else {
            $payload['revision'] = 1;
            $setting = CloudzyPageSetting::create($payload);
        }

        return $setting;
    }

    public static function resetPage(string $key): void
    {
        CloudzyPageSetting::where('page_key', $key)->delete();
        CloudzyPageRevision::where('page_key', $key)->delete();
    }

    public static function restoreRevision(string $key, int $revisionId): bool
    {
        $revision = CloudzyPageRevision::where('page_key', $key)->whereKey($revisionId)->first();
        if (! $revision) {
            return false;
        }

        $payload = is_array($revision->payload) ? $revision->payload : [];
        $payload['status'] = 'draft';
        self::savePage($key, $payload);

        return true;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, CloudzyLook>
     */
    public static function looks()
    {
        try {
            return CloudzyLook::orderBy('name')->get();
        } catch (\Throwable) {
            return CloudzyLook::make()->newCollection();
        }
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function saveLook(string $name, array $payload): CloudzyLook
    {
        return CloudzyLook::updateOrCreate(
            ['name' => mb_substr(trim($name), 0, 80)],
            ['payload' => $payload, 'created_by' => auth('admin')->id()]
        );
    }

    /**
     * @return array<string, mixed>
     */
    public static function currentPayload(): array
    {
        return [
            'appearance' => self::appearance(),
            'layout' => self::layout(),
            'branding' => self::branding(),
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function applyPayload(array $payload): void
    {
        if (is_array($payload['appearance'] ?? null)) {
            $appearance = $payload['appearance'];
            $preset = $appearance['preset'] ?? 'cumulus';
            $darkPreset = array_key_exists('dark_preset', $appearance) && is_scalar($appearance['dark_preset'])
                ? (string) $appearance['dark_preset']
                : null;
            $darkOverrides = array_key_exists('dark_overrides', $appearance) && is_array($appearance['dark_overrides'])
                ? $appearance['dark_overrides']
                : null;
            self::saveAppearance(
                is_scalar($preset) ? (string) $preset : 'cumulus',
                is_array($appearance['overrides'] ?? null) ? $appearance['overrides'] : [],
                $darkPreset,
                $darkOverrides
            );
        }
        if (is_array($payload['layout'] ?? null)) {
            self::saveLayout($payload['layout']);
        }
        if (is_array($payload['branding'] ?? null)) {
            self::saveBranding($payload['branding']);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public static function exportAll(): array
    {
        return [
            'schema' => self::SCHEMA,
            'addon' => self::ADDON,
            'exported_at' => now()->toIso8601String(),
            'appearance' => self::appearance(),
            'layout' => self::layout(),
            'branding' => self::branding(),
            'pages' => self::safe(fn () => CloudzyPageSetting::orderBy('page_key')->get()->map(fn (CloudzyPageSetting $page) => $page->only(['page_key', 'area', 'design', 'palette', 'layout', 'sections', 'seo', 'status', 'revision']))->all()),
            'looks' => self::safe(fn () => CloudzyLook::orderBy('name')->get()->map(fn (CloudzyLook $look) => ['name' => $look->name, 'payload' => $look->payload])->all()),
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array{pages: int, looks: int}
     */
    public static function importAll(array $data): array
    {
        if (($data['addon'] ?? self::ADDON) !== self::ADDON || ! is_array($data['appearance'] ?? null)) {
            throw new \InvalidArgumentException('This is not a Cloudzy Studio export.');
        }

        self::applyPayload([
            'appearance' => $data['appearance'],
            'layout' => is_array($data['layout'] ?? null) ? $data['layout'] : [],
            'branding' => is_array($data['branding'] ?? null) ? $data['branding'] : [],
        ]);

        $pages = 0;
        foreach (is_array($data['pages'] ?? null) ? $data['pages'] : [] as $page) {
            if (! is_array($page) || ! isset($page['page_key']) || ! Pages::find((string) $page['page_key'])) {
                continue;
            }
            self::savePage((string) $page['page_key'], $page);
            $pages++;
        }

        $looks = 0;
        foreach (is_array($data['looks'] ?? null) ? $data['looks'] : [] as $look) {
            if (! is_array($look) || empty($look['name']) || ! is_array($look['payload'] ?? null)) {
                continue;
            }
            self::saveLook((string) $look['name'], $look['payload']);
            $looks++;
        }

        return ['pages' => $pages, 'looks' => $looks];
    }

    public static function resetAll(): void
    {
        AddonSetting::where('addon', self::ADDON)->delete();
        self::safe(fn () => CloudzyPageSetting::query()->delete(), 0);
        self::safe(fn () => CloudzyPageRevision::query()->delete(), 0);
        self::safe(fn () => CloudzyLook::query()->delete(), 0);
        ThemeService::clearCache();
    }

    /**
     * @return array<int, array{label: string, ok: bool, detail: string}>
     */
    public static function diagnostics(): array
    {
        $theme = [];
        try {
            $theme = ThemeService::getActiveTheme();
        } catch (\Throwable) {
        }

        return [
            ['label' => 'Cloudzy theme active', 'ok' => ($theme['preset'] ?? '') === 'cloudzy', 'detail' => ($theme['preset'] ?? 'unknown')],
            ['label' => 'Addon tables migrated', 'ok' => self::safe(fn () => Schema::hasTable('cloudzy_page_settings') && Schema::hasTable('cloudzy_page_revisions') && Schema::hasTable('cloudzy_looks'), false), 'detail' => 'cloudzy_page_settings, cloudzy_page_revisions, cloudzy_looks'],
            ['label' => 'Global settings readable', 'ok' => self::safe(fn () => is_array(AddonSetting::getForAddon(self::ADDON)), false), 'detail' => 'addon_settings'],
            ['label' => 'Target PNLCS release', 'ok' => true, 'detail' => '1.37.0 (theme declares >=1.37 <2)'],
        ];
    }

    /**
     * Resolve the tokens for the current request: global look first, then a
     * page's design, then its palette override.
     *
     * @param array{page: array<string, mixed>, setting: ?CloudzyPageSetting}|null $page
     * @return array<string, string>
     */
    public static function tokensFor(?array $page, string $mode = 'light'): array
    {
        $appearance = self::appearance();
        $tokens = $mode === 'dark' ? $appearance['dark_tokens'] : $appearance['tokens'];
        $setting = is_array($page) ? ($page['setting'] ?? null) : null;
        // Page designs and palettes are light-mode decisions. Reusing them in
        // the dark would replace the night palette with a daylight one.
        if ($mode === 'light' && $setting instanceof CloudzyPageSetting) {
            if ($setting->design && ($preset = Tokens::preset($setting->design))) {
                $tokens = $preset['tokens'];
            }
            if ($setting->palette && ($preset = Tokens::preset($setting->palette))) {
                $tokens = array_replace($tokens, $preset['tokens']);
            }
        }

        return $tokens;
    }

    /**
     * @return array<string, mixed>
     */
    private static function readJson(string $key): array
    {
        try {
            // getForAddon() goes through the model, so the encrypted-value
            // cast runs. Query-level value() would return ciphertext.
            $raw = AddonSetting::getForAddon(self::ADDON)[$key] ?? null;
        } catch (\Throwable) {
            return [];
        }
        if (! is_string($raw) || $raw === '') {
            return [];
        }
        $decoded = json_decode($raw, true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @param array<string, mixed> $value
     */
    private static function writeJson(string $key, array $value): void
    {
        AddonSetting::setSetting(self::ADDON, $key, json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        ThemeService::clearCache();
    }

    public static function pageCount(): int
    {
        return self::safe(fn () => CloudzyPageSetting::count(), 0);
    }

    private static function safe(callable $callback, mixed $fallback = []): mixed
    {
        try {
            return $callback();
        } catch (\Throwable) {
            return $fallback;
        }
    }
}
