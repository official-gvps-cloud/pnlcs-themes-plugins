<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Modules\Addons\CloudzyStudio\Support\Branding;
use Modules\Addons\CloudzyStudio\Support\Page;
use Modules\Addons\CloudzyStudio\Support\Settings;

/**
 * The Website tab: freeform homepage builder (sections → columns → widgets).
 * The document lives in addon_settings; when it is empty the theme falls
 * back to PNLCS's own HomepageSection loop.
 */
class WebsiteController
{
    public function index()
    {
        $page = Settings::page();
        $seeded = false;
        if (! Page::isActive($page)) {
            $page = Page::seedFromHomepage();
            $seeded = Page::isActive($page);
        }

        return view('cloudzy-studio::admin.website', [
            'page' => $page,
            'seeded' => $seeded,
            'widgets' => Page::WIDGETS,
            'layouts' => Page::LAYOUTS,
            'paddings' => Page::PADDING,
        ]);
    }

    /**
     * Persist the whole page document in one POST.
     */
    public function save(Request $request)
    {
        $data = $request->validate([
            'document' => ['required', 'array'],
            'document.sections' => ['nullable', 'array', 'max:40'],
        ]);

        $document = Page::sanitize(is_array($data['document'] ?? null) ? $data['document'] : []);
        Settings::savePage($document);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'document' => $document,
                'message' => 'Homepage saved.',
            ]);
        }

        return back()->with('success', 'Homepage saved.');
    }

    /**
     * Drop the freeform page so the theme uses PNLCS sections again.
     */
    public function reset(Request $request)
    {
        Settings::resetPage();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'document' => Page::empty(),
                'message' => 'Homepage reset to PNLCS sections.',
            ]);
        }

        return back()->with('success', 'Homepage reset to PNLCS sections.');
    }

    /**
     * Seed a draft from the current PNLCS homepage without saving it.
     */
    public function seed(Request $request)
    {
        $document = Page::seedFromHomepage();

        return response()->json([
            'success' => true,
            'document' => $document,
        ]);
    }

    /**
     * Upload an image for an image widget (same rules as Brand logo).
     */
    public function upload(Request $request)
    {
        $request->validate([
            'image' => ['required', 'file', 'max:2048', 'mimes:png,jpg,jpeg,webp'],
        ]);

        $file = $request->file('image');
        $directory = public_path(Branding::UPLOAD_DIR);
        File::ensureDirectoryExists($directory, 0755, true);

        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        if (! in_array($extension, ['png', 'jpg', 'jpeg', 'webp'], true)) {
            $extension = 'png';
        }

        $name = 'page-'.now()->format('YmdHis').'-'.bin2hex(random_bytes(4)).'.'.$extension;
        $file->move($directory, $name);
        $path = Branding::UPLOAD_DIR.'/'.$name;

        return response()->json([
            'success' => true,
            'src' => $path,
            'url' => Branding::assetUrl($path),
        ]);
    }
}
