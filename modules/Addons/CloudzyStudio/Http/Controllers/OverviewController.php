<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Addons\CloudzyStudio\Support\Pages;
use Modules\Addons\CloudzyStudio\Support\Settings;
use Modules\Addons\CloudzyStudio\Support\Tokens;

class OverviewController
{
    public function index()
    {
        return view('cloudzy::admin.overview', [
            'appearance' => Settings::appearance(),
            'layout' => Settings::layout(),
            'presets' => Tokens::presets(),
            'pageCount' => Settings::pageCount(),
            'looks' => Settings::looks(),
            'diagnostics' => Settings::diagnostics(),
            'groups' => Pages::grouped(),
        ]);
    }

    public function setup(Request $request)
    {
        $data = $request->validate([
            'preset' => ['required', 'string', 'max:40'],
            'sidebar_mode' => ['required', 'in:single,dual,collapsed'],
            'brand_color' => ['nullable', 'string', 'max:200'],
        ]);

        $presets = Tokens::presets();
        if (! isset($presets[$data['preset']])) {
            return back()->with('error', 'That look does not exist.');
        }

        $overrides = [];
        $brand = trim((string) ($data['brand_color'] ?? ''));
        if ($brand !== '') {
            if (! Tokens::isValid('primary', $brand)) {
                return back()->withInput()->with('error', 'The brand color is not a valid CSS color.');
            }
            $overrides['primary'] = $brand;
            $overrides['accent'] = $brand;
            $overrides['input_focus_border'] = $brand;
        }

        Settings::saveAppearance($data['preset'], $overrides);
        Settings::saveLayout(array_replace(Settings::layout(), ['sidebar_mode' => $data['sidebar_mode']]));

        return redirect()->route('cloudzy.admin.overview')->with('success', 'Your Cloudzy look is ready.');
    }
}
