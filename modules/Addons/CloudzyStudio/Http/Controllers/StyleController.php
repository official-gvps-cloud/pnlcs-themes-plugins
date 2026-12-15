<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Modules\Addons\CloudzyStudio\Support\Settings;
use Modules\Addons\CloudzyStudio\Support\Style;

/**
 * The Style Builder: one screen with the brand inputs, the full variable
 * editor, the layout toolbar and a live preview of the real client-area
 * styling.
 */
class StyleController
{
    public function index()
    {
        $style = Settings::style();

        return view('cloudzy-studio::admin.style', [
            'style' => $style,
            'generated' => [
                'light' => Style::generate($style['inputs'], 'light'),
                'dark' => Style::generate($style['inputs'], 'dark'),
            ],
            'presets' => Style::presets(),
            'groups' => Style::TOKEN_GROUPS,
            'labels' => Style::LABELS,
            'colorKeys' => Style::COLOR_KEYS,
            'fonts' => array_keys(Style::FONTS),
            'layout' => Settings::layout(),
            'themeActive' => $this->themeActive(),
        ]);
    }

    /**
     * Save the style and the layout toolbar in one submit.
     */
    public function save(Request $request)
    {
        $data = $request->validate([
            'preset' => ['required', 'string'],
            'inputs' => ['required', 'array'],
            'overrides' => ['nullable', 'array'],
            'layout' => ['required', 'array'],
        ]);

        Settings::saveStyle(
            (string) $data['preset'],
            is_array($data['inputs'] ?? null) ? $data['inputs'] : [],
            is_array($data['overrides']['light'] ?? null) ? $data['overrides']['light'] : [],
            is_array($data['overrides']['dark'] ?? null) ? $data['overrides']['dark'] : []
        );
        Settings::saveLayout(is_array($data['layout'] ?? null) ? $data['layout'] : []);

        return back()->with('success', 'Style saved.');
    }

    public function reset()
    {
        Settings::saveStyle('clearwater', [], [], []);

        return back()->with('success', 'Style reset to the shipped Clearwater look.');
    }

    /**
     * Derive tokens from posted inputs — the live preview's round trip. The
     * PHP engine stays the single generator; the browser only applies what
     * this returns.
     */
    public function tokens(Request $request)
    {
        $data = $request->validate([
            'preset' => ['nullable', 'string'],
            'inputs' => ['required', 'array'],
        ]);
        $preset = (string) ($data['preset'] ?? 'clearwater');

        return response()->json([
            'light' => Style::resolve(
                array_replace(Style::presetInputs($preset), is_array($data['inputs'] ?? null) ? $data['inputs'] : []),
                'light',
                []
            ),
            'dark' => Style::resolve(
                array_replace(Style::presetInputs($preset), is_array($data['inputs'] ?? null) ? $data['inputs'] : []),
                'dark',
                []
            ),
        ]);
    }

    /**
     * A representative client page rendered with the SAVED style, shown in
     * the builder's iframe. The views come from the theme itself, so the
     * preview uses exactly the classes the real portal uses.
     */
    public function preview(Request $request, string $page)
    {
        if (! $this->themeActive()) {
            abort(404, 'The Cloudzy theme is not active.');
        }
        $allowed = ['dashboard', 'services', 'invoice', 'store', 'login'];
        if (! in_array($page, $allowed, true)) {
            abort(404);
        }
        // A draft style may arrive as the style query parameter (JSON) from
        // the builder; otherwise the saved style is shown.
        $tokens = null;
        $draft = $request->query('draft');
        if (is_string($draft) && $draft !== '') {
            $decoded = json_decode(base64_decode($draft, true), true);
            if (is_array($decoded['light'] ?? null) && is_array($decoded['dark'] ?? null)) {
                $tokens = ['light' => $decoded['light'], 'dark' => $decoded['dark']];
            }
        }
        $style = Settings::style();

        return view('cloudzy-preview.'.$page, [
            'czTokens' => $tokens ?? $style['tokens'],
            'czLayoutData' => Settings::layout(),
            'czBrand' => Settings::branding(),
        ]);
    }

    private function themeActive(): bool
    {
        try {
            return app(ThemeManager::class)->getActiveSlug() === 'cloudzy';
        } catch (\Throwable) {
            return false;
        }
    }
}
