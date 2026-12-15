<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use App\Services\ThemeManager;
use Illuminate\Http\Request;
use Modules\Addons\CloudzyStudio\Support\Settings;

/**
 * The Library: saved styles (apply / duplicate / export / import), the full
 * config export and import, and the reset switch. Replaces the 1.0 Looks
 * and Tools screens.
 */
class LibraryController
{
    public function index()
    {
        $slug = '';
        try {
            $slug = app(ThemeManager::class)->getActiveSlug();
        } catch (\Throwable) {
        }

        return view('cloudzy-studio::admin.library', [
            'styles' => Settings::styles(),
            'diagnostics' => Settings::diagnostics(),
            'exportPreview' => json_encode(Settings::exportAll(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
            'themeActive' => $slug === 'cloudzy',
        ]);
    }

    public function save(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:60']]);
        Settings::saveStyleToLibrary($data['name']);

        return back()->with('success', 'Style "'.$data['name'].'" saved to the library.');
    }

    public function apply(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string']]);
        if (! Settings::applyStyleFromLibrary($data['name'])) {
            return back()->with('error', 'That style no longer exists.');
        }

        return redirect()->route('cloudzy.admin.overview')->with('success', 'Style "'.$data['name'].'" applied.');
    }

    public function delete(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string']]);
        Settings::deleteStyleFromLibrary($data['name']);

        return back()->with('success', 'Style deleted.');
    }

    public function exportStyle(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string']]);
        $payload = Settings::exportStyle($data['name']);
        if ($payload === null) {
            return back()->with('error', 'That style no longer exists.');
        }

        return response()->json($payload, 200, [
            'Content-Disposition' => 'attachment; filename=cloudzy-style-'.str_replace(' ', '-', strtolower($data['name'])).'.json',
        ]);
    }

    public function importStyle(Request $request)
    {
        $payload = $this->decodeImport($request);
        if ($payload === null) {
            return back()->with('error', 'No readable JSON was provided.');
        }
        if (! Settings::importStyle((string) ($payload['name'] ?? ''), $payload)) {
            return back()->with('error', 'That file is not a Cloudzy style export.');
        }

        return back()->with('success', 'Style imported into the library.');
    }

    public function exportAll()
    {
        $payload = Settings::exportAll();

        return response()->json($payload, 200, [
            'Content-Disposition' => 'attachment; filename=cloudzy-studio-export-'.date('Y-m-d').'.json',
        ]);
    }

    public function importAll(Request $request)
    {
        $payload = $this->decodeImport($request);
        if ($payload === null) {
            return back()->with('error', 'No readable JSON was provided.');
        }
        if (! Settings::importAll($payload)) {
            return back()->with('error', 'That file is not a Cloudzy Studio export.');
        }

        return back()->with('success', 'Configuration imported.');
    }

    public function reset(Request $request)
    {
        $data = $request->validate(['confirm' => ['required', 'string', 'in:RESET']]);
        Settings::resetAll();

        return redirect()->route('cloudzy.admin.overview')->with('success', 'All Cloudzy Studio settings were reset.');
    }

    /**
     * Accept an uploaded file or a pasted JSON string.
     */
    private function decodeImport(Request $request): ?array
    {
        if ($request->hasFile('file')) {
            $content = $request->file('file')->getContent();
        } else {
            $content = (string) $request->input('json', '');
        }
        if (trim($content) === '') {
            return null;
        }
        $decoded = json_decode($content, true);

        return is_array($decoded) ? $decoded : null;
    }
}
