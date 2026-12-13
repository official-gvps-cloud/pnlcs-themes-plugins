<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Addons\CloudzyStudio\Support\Settings;

class ToolsController
{
    public function index()
    {
        return view('cloudzy::admin.tools', [
            'diagnostics' => Settings::diagnostics(),
            'export' => Settings::exportAll(),
        ]);
    }

    public function export()
    {
        return response()->json(Settings::exportAll(), 200, [
            'Content-Disposition' => 'attachment; filename="cloudzy-studio-export-'.now()->format('Ymd-His').'.json"',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    public function import(Request $request)
    {
        $request->validate([
            'payload' => ['nullable', 'string'],
            'export_file' => ['nullable', 'file', 'max:2048', 'mimes:json,txt'],
        ]);

        $raw = (string) $request->input('payload', '');
        if ($request->hasFile('export_file')) {
            $raw = (string) file_get_contents($request->file('export_file')->getRealPath());
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return back()->with('error', 'That is not a valid Cloudzy Studio export.');
        }

        try {
            $counts = Settings::importAll($decoded);
        } catch (\Throwable $e) {
            return back()->with('error', 'Import refused: '.$e->getMessage());
        }

        return back()->with('success', 'Imported '.$counts['pages'].' page(s) and '.$counts['looks'].' look(s).');
    }

    public function reset(Request $request)
    {
        $request->validate(['confirm' => ['required', 'in:RESET']]);
        Settings::resetAll();

        return redirect()->route('cloudzy.admin.overview')->with('success', 'Cloudzy Studio is back to its shipped defaults.');
    }
}
