<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Addons\CloudzyStudio\Models\CloudzyLook;
use Modules\Addons\CloudzyStudio\Support\Settings;

class LooksController
{
    public function index()
    {
        return view('cloudzy::admin.looks', [
            'looks' => Settings::looks(),
            'appearance' => Settings::appearance(),
            'layout' => Settings::layout(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
        ]);

        Settings::saveLook($data['name'], Settings::currentPayload());

        return back()->with('success', 'Look saved.');
    }

    public function apply(CloudzyLook $look)
    {
        Settings::applyPayload(is_array($look->payload) ? $look->payload : []);

        return back()->with('success', 'The “'.$look->name.'” look is applied.');
    }

    public function destroy(CloudzyLook $look)
    {
        $name = $look->name;
        $look->delete();

        return back()->with('success', 'The “'.$name.'” look was deleted.');
    }

    public function export(CloudzyLook $look)
    {
        return response()->json($look->payload ?? [], 200, [
            'Content-Disposition' => 'attachment; filename="cloudzy-look-'.$look->id.'.json"',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    public function import(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:80'],
            'payload' => ['nullable', 'string'],
            'look_file' => ['nullable', 'file', 'max:512', 'mimes:json,txt'],
        ]);

        $raw = (string) ($data['payload'] ?? '');
        if ($request->hasFile('look_file')) {
            $raw = (string) file_get_contents($request->file('look_file')->getRealPath());
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return back()->with('error', 'That is not a valid Cloudzy look JSON file.');
        }

        $name = trim((string) ($data['name'] ?? '')) ?: 'Imported look '.now()->format('Y-m-d H:i');
        Settings::saveLook($name, $decoded);

        return back()->with('success', 'Look imported.');
    }
}
