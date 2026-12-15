<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use App\Models\HomepageContent;
use App\Models\HomepageSection;
use Illuminate\Http\Request;

/**
 * The Website tab: the public homepage builder. It drives PNLCS's own
 * HomepageSection / HomepageContent models — the same rows and the same
 * content keys as Setup → Appearance → Homepage Builder — so there is one
 * source of truth and the content survives switching themes.
 *
 * Cloudzy contributes additional section types on top of core's set; their
 * views live in the theme and their rows are created on demand.
 */
class WebsiteController
{
    /** Sections Cloudzy adds beyond PNLCS's seeded set. */
    public const EXTRA_SECTIONS = [
        'features' => 'Features grid',
        'media-text' => 'Media and text',
        'steps' => 'Steps',
        'rich-text' => 'Rich text',
    ];

    public function index()
    {
        $sections = HomepageSection::query()->orderBy('sort_order')->get();
        $coreSlugs = ['hero', 'domain-search', 'promo-cards', 'hosting-plans', 'infrastructure', 'stats', 'vps-plans', 'testimonials', 'faq', 'cta-banner', 'docker-apps', 'navigation', 'topbar', 'footer'];

        return view('cloudzy-studio::admin.website', [
            'sections' => $sections,
            'coreSlugs' => $coreSlugs,
            'extraSections' => self::EXTRA_SECTIONS,
        ]);
    }

    public function storeSection(Request $request)
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'in:'.implode(',', array_keys(self::EXTRA_SECTIONS))],
            'title' => ['nullable', 'string', 'max:120'],
        ]);
        if (HomepageSection::query()->where('slug', $data['slug'])->exists()) {
            return back()->with('error', 'That section already exists.');
        }
        HomepageSection::create([
            'slug' => $data['slug'],
            'title' => $data['title'] ?? self::EXTRA_SECTIONS[$data['slug']],
            'sort_order' => ((int) HomepageSection::max('sort_order')) + 1,
            'is_enabled' => true,
            'config' => null,
        ]);

        return back()->with('success', 'Section added to the homepage.');
    }

    public function updateSection(Request $request, string $slug)
    {
        $section = HomepageSection::query()->where('slug', $slug)->firstOrFail();
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:120'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);
        if (array_key_exists('title', $data) && $data['title'] !== null) {
            $section->title = $data['title'];
        }
        if (array_key_exists('is_enabled', $data)) {
            $section->is_enabled = (bool) $data['is_enabled'];
        }
        $section->save();

        return response()->json(['success' => true, 'section' => $section]);
    }

    /**
     * Reorder by slug list. Core sections keep their stored order; any slug
     * that does not exist is ignored.
     */
    public function reorder(Request $request)
    {
        $data = $request->validate(['order' => ['required', 'array', 'max:40']]);
        foreach (array_values($data['order']) as $index => $slug) {
            HomepageSection::query()->where('slug', (string) $slug)->update(['sort_order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }

    public function destroy(Request $request, string $slug)
    {
        if (! isset(self::EXTRA_SECTIONS[$slug])) {
            return back()->with('error', 'Core sections are managed by PNLCS; only Cloudzy sections can be removed here.');
        }
        HomepageSection::query()->where('slug', $slug)->delete();
        HomepageContent::query()->where('section_slug', $slug)->delete();

        return back()->with('success', 'Section removed.');
    }

    /**
     * The content fields of one section — consumed by the Website editor.
     */
    public function content(string $slug)
    {
        $section = HomepageSection::query()->where('slug', $slug)->firstOrFail();

        return response()->json([
            'section' => $section,
            'content' => HomepageContent::query()->where('section_slug', $slug)->get(),
        ]);
    }

    public function contentSave(Request $request, string $slug)
    {
        $section = HomepageSection::query()->where('slug', $slug)->firstOrFail();
        $data = $request->validate([
            'content' => ['required', 'array'],
            'content.*.key' => ['required', 'string', 'max:100'],
            'content.*.value' => ['nullable', 'string', 'max:2000'],
            'content.*.type' => ['nullable', 'string', 'in:text,html,json'],
        ]);
        foreach ($data['content'] as $item) {
            HomepageContent::query()->updateOrCreate(
                ['section_slug' => $slug, 'content_key' => (string) $item['key']],
                ['content_value' => (string) ($item['value'] ?? ''), 'content_type' => (string) ($item['type'] ?? 'text')]
            );
        }

        return response()->json(['success' => true]);
    }
}
