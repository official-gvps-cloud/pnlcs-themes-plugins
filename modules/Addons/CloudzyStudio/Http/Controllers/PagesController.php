<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use Illuminate\Http\Request;
use Modules\Addons\CloudzyStudio\Models\CloudzyPageRevision;
use Modules\Addons\CloudzyStudio\Models\CloudzyPageSetting;
use Modules\Addons\CloudzyStudio\Support\Blocks;
use Modules\Addons\CloudzyStudio\Support\Pages;
use Modules\Addons\CloudzyStudio\Support\Settings;
use Modules\Addons\CloudzyStudio\Support\Tokens;

class PagesController
{
    public function index()
    {
        $settings = [];
        try {
            $settings = CloudzyPageSetting::orderBy('page_key')->get()->keyBy('page_key')->all();
        } catch (\Throwable) {
        }

        return view('cloudzy::admin.pages.index', [
            'groups' => Pages::grouped(),
            'settings' => $settings,
        ]);
    }

    public function edit(string $page)
    {
        $entry = Pages::find($page);
        abort_unless($entry !== null, 404);

        $setting = Settings::pageSetting($page, false);
        $revisions = [];
        try {
            $revisions = CloudzyPageRevision::where('page_key', $page)->orderByDesc('revision')->limit(8)->get();
        } catch (\Throwable) {
        }

        return view('cloudzy::admin.pages.edit', [
            'entry' => $entry,
            'setting' => $setting,
            'revisions' => $revisions,
            'presets' => Tokens::presets(),
            'blocks' => Blocks::all(),
            'promoTypes' => Blocks::promoTypes(),
        ]);
    }

    public function update(Request $request, string $page)
    {
        $entry = Pages::find($page);
        abort_unless($entry !== null, 404);

        $data = $request->validate([
            'design' => ['nullable', 'string', 'max:40'],
            'palette' => ['nullable', 'string', 'max:40'],
            'layout' => ['nullable', 'array'],
            'layout.sidebar_mode' => ['nullable', 'in:single,dual,collapsed'],
            'layout.density' => ['nullable', 'in:compact,comfortable'],
            'layout.content_width' => ['nullable', 'in:fluid,boxed'],
            'sections' => ['nullable', 'array'],
            'seo' => ['nullable', 'array'],
            'seo.title' => ['nullable', 'string', 'max:160'],
            'seo.description' => ['nullable', 'string', 'max:300'],
            'seo.image' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:draft,published'],
        ]);

        Settings::savePage($page, $data);

        return redirect()->route('cloudzy.admin.pages.edit', $page)
            ->with('success', $data['status'] === 'published' ? 'Page published.' : 'Draft saved.');
    }

    public function reset(string $page)
    {
        abort_unless(Pages::find($page) !== null, 404);
        Settings::resetPage($page);

        return redirect()->route('cloudzy.admin.pages')->with('success', 'That page is back to the theme default.');
    }

    public function preview(string $page)
    {
        $entry = Pages::find($page);
        abort_unless($entry !== null, 404);

        $setting = Settings::pageSetting($page, false);
        $tokens = Settings::tokensFor(['page' => $entry, 'setting' => $setting]);

        return view('cloudzy::admin.pages.preview', [
            'entry' => $entry,
            'setting' => $setting,
            'tokens' => $tokens,
            'blocks' => Blocks::all(),
            'sections' => is_array($setting?->sections) ? $setting->sections : [],
        ]);
    }

    public function revisions(string $page)
    {
        $entry = Pages::find($page);
        abort_unless($entry !== null, 404);

        $revisions = [];
        try {
            $revisions = CloudzyPageRevision::where('page_key', $page)->orderByDesc('revision')->paginate(20);
        } catch (\Throwable) {
        }

        return view('cloudzy::admin.pages.revisions', [
            'entry' => $entry,
            'revisions' => $revisions,
        ]);
    }

    public function restore(Request $request, string $page, int $revision)
    {
        abort_unless(Pages::find($page) !== null, 404);
        $restored = Settings::restoreRevision($page, $revision);

        return redirect()->route('cloudzy.admin.pages.edit', $page)
            ->with($restored ? 'success' : 'error', $restored ? 'Revision restored as a draft.' : 'That revision could not be found.');
    }
}
