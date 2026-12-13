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
        ]);

        $presets = Tokens::presets();
        $preset = isset($presets[$data['preset']]) ? $data['preset'] : 'cumulus';
        $submitted = Tokens::sanitize(is_array($data['tokens'] ?? null) ? $data['tokens'] : []);
        $base = $presets[$preset]['tokens'];

        // Only what differs from the preset is stored as an override, so
        // "Custom" means something and switching preset is a clean start.
        $overrides = [];
        foreach ($submitted as $key => $value) {
            if (($base[$key] ?? null) !== $value) {
                $overrides[$key] = $value;
            }
        }

        Settings::saveAppearance($preset, $overrides);

        return back()->with('success', count($overrides) === 0
            ? 'The '.$presets[$preset]['name'].' look is applied.'
            : 'Saved with '.count($overrides).' custom token'.(count($overrides) === 1 ? '' : 's').'.');
    }

    public function reset()
    {
        Settings::saveAppearance('cumulus');

        return back()->with('success', 'Appearance reset to Cumulus.');
    }
}
