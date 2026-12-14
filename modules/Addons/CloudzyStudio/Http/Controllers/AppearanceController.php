<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Addons\CloudzyStudio\Support\Settings;
use Modules\Addons\CloudzyStudio\Support\Tokens;

class AppearanceController
{
    public function index()
    {
        return view('cloudzy::admin.appearance', [
            'appearance' => Settings::appearance(),
            'presets' => Tokens::presets(),
            'groups' => Tokens::groups(),
            'labels' => Tokens::labels(),
            'colorKeys' => Tokens::colorKeys(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'preset' => ['required', 'string', 'max:40'],
            'tokens' => ['nullable', 'array'],
            'tokens.*' => ['nullable', 'string', 'max:200'],
            'dark_preset' => ['required', 'string', 'max:40'],
            'dark_tokens' => ['nullable', 'array'],
            'dark_tokens.*' => ['nullable', 'string', 'max:200'],
        ]);

        $presets = Tokens::presets();
        $preset = isset($presets[$data['preset']]) ? $data['preset'] : 'cumulus';
        $darkPreset = isset($presets[$data['dark_preset']]) ? $data['dark_preset'] : 'stratos';
        $submitted = Tokens::sanitize(is_array($data['tokens'] ?? null) ? $data['tokens'] : []);
        // The screen only edits the light tokens today. A missing dark block
        // must preserve imported dark overrides instead of clearing them.
        $submittedDark = array_key_exists('dark_tokens', $data) && is_array($data['dark_tokens'])
            ? Tokens::sanitize($data['dark_tokens'])
            : null;
        $base = $presets[$preset]['tokens'];
        $darkBase = $presets[$darkPreset]['tokens'];

        // Only what differs from the preset is stored as an override, so
        // "Custom" means something and switching preset is a clean start.
        $overrides = [];
        foreach ($submitted as $key => $value) {
            if (($base[$key] ?? null) !== $value) {
                $overrides[$key] = $value;
            }
        }
        $darkOverrides = null;
        if ($submittedDark !== null) {
            $darkOverrides = [];
            foreach ($submittedDark as $key => $value) {
                if (($darkBase[$key] ?? null) !== $value) {
                    $darkOverrides[$key] = $value;
                }
            }
        }

        Settings::saveAppearance($preset, $overrides, $darkPreset, $darkOverrides);

        $customCount = count($overrides) + count($darkOverrides ?? []);

        return back()->with('success', $customCount === 0
            ? 'The '.$presets[$preset]['name'].' light look and '.$presets[$darkPreset]['name'].' dark look are applied.'
            : 'Saved with '.$customCount.' custom token'.($customCount === 1 ? '' : 's').'.');
    }

    public function reset()
    {
        Settings::saveAppearance('cumulus', [], 'stratos', []);

        return back()->with('success', 'Appearance reset to Cumulus by day and Stratos by night.');
    }
}
