<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use App\Models\Currency;
use App\Models\DomainPricing;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Modules\Addons\CloudzyStudio\Support\Branding;
use Modules\Addons\CloudzyStudio\Support\Draft;
use Modules\Addons\CloudzyStudio\Support\Media;
use Modules\Addons\CloudzyStudio\Support\Page;
use Modules\Addons\CloudzyStudio\Support\PageTemplates;
use Modules\Addons\CloudzyStudio\Support\SectionPresets;
use Modules\Addons\CloudzyStudio\Support\Settings;
use Modules\Addons\CloudzyStudio\Support\Takeover;
use Modules\Addons\CloudzyStudio\Support\Widgets;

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
            'widgets' => Page::widgets(),
            'layouts' => Page::LAYOUTS,
            'paddings' => Page::PADDING,
            'sectionPresets' => SectionPresets::all(),
            'pageTemplates' => PageTemplates::all(),
            'widgetRegistry' => Widgets::forBuilder(),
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
        // Keep the previous page as a revision before it is replaced, so the
        // builder's History popover can restore it.
        $previous = Settings::page();
        if (Page::isActive($previous)) {
            Settings::pushPageRevision($previous, 'Before save');
        }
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
     * Store the builder's working document and return a preview token.
     * The canvas iframe loads preview/{token} to render exactly what the
     * document looks like right now, before Save publishes it.
     */
    public function draft(Request $request)
    {
        $data = $request->validate([
            'document' => ['required', 'array'],
            'document.sections' => ['nullable', 'array', 'max:40'],
            'token' => ['nullable', 'string', 'size:24'],
        ]);

        $token = Draft::save(
            is_string($data['token'] ?? null) ? $data['token'] : null,
            is_array($data['document'] ?? null) ? $data['document'] : []
        );

        return response()->json([
            'success' => true,
            'token' => $token,
            'url' => route('cloudzy.admin.website.preview', ['token' => $token]),
        ]);
    }

    /**
     * Render the theme's real page document in edit mode for the canvas.
     * Only the admin who created the draft can read it (session-bound).
     */
    public function preview(string $token)
    {
        if (! Takeover::active()) {
            abort(404);
        }
        $document = Draft::get($token);
        if ($document === null) {
            abort(404, 'This draft has expired.');
        }

        $products = collect();
        $domainPricing = collect();
        try {
            $products = Product::with('pricing', 'group', 'translations')
                ->where('hidden', false)
                ->where('retired', false)
                ->orderBy('sort_order')
                ->get();
            $domainPricing = DomainPricing::where('enabled', true)
                ->orderByDesc('is_popular')
                ->orderBy('sort_order')
                ->take(8)
                ->get();
        } catch (\Throwable) {
        }

        return view('cloudzy-preview.website', [
            'czPage' => $document,
            'czEdit' => true,
            'czProducts' => $products,
            'czDomainPricing' => $domainPricing,
            'czCurrency' => Currency::getDefault(),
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

    /**
     * The media library: images already stored in the upload folder.
     */
    public function media()
    {
        return response()->json([
            'success' => true,
            'items' => Media::all(),
        ]);
    }

    /**
     * Saved-page snapshots for the History popover.
     */
    public function revisions()
    {
        return response()->json([
            'success' => true,
            'items' => array_map(static fn (array $row): array => [
                'id' => $row['id'],
                'at' => $row['at'],
                'label' => $row['label'],
            ], Settings::pageRevisions()),
        ]);
    }

    /**
     * Restore one saved snapshot as the current page.
     */
    public function restoreRevision(Request $request, string $id)
    {
        $row = Settings::pageRevision($id);
        if ($row === null) {
            return response()->json(['success' => false, 'message' => 'That revision no longer exists.'], 404);
        }
        $current = Settings::page();
        if (Page::isActive($current)) {
            Settings::pushPageRevision($current, 'Saved before restore');
        }
        Settings::savePage($row['document']);

        return response()->json([
            'success' => true,
            'document' => Settings::page(),
            'message' => 'Revision restored.',
        ]);
    }

    public function deleteRevision(string $id)
    {
        Settings::deletePageRevision($id);

        return response()->json(['success' => true, 'items' => Settings::pageRevisions()]);
    }
}
