<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Modules\Addons\CloudzyStudio\Support\Branding;
use Modules\Addons\CloudzyStudio\Support\Settings;

/**
 * The Brand tab: the four identity fields plus the logo upload. Everything
 * empty falls back to PNLCS's company name and logo in the theme.
 */
class BrandingController
{
    public function index()
    {
        $branding = Settings::branding();

        return view('cloudzy-studio::admin.brand', [
            'branding' => $branding,
            'defaultName' => company_name(),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => ['nullable', 'string', 'max:80'],
            'mark' => ['nullable', 'string', 'max:2'],
            'tagline' => ['nullable', 'string', 'max:120'],
            'logo' => ['nullable', 'file', 'max:2048', 'mimes:png,jpg,jpeg,webp'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $current = Settings::branding();
        $logo = $current['logo'];

        if ($request->boolean('remove_logo')) {
            $this->deleteUpload($logo);
            $logo = '';
        }
        if ($request->hasFile('logo')) {
            $logo = $this->store($request->file('logo'), $logo);
        }

        Settings::saveBranding([
            'name' => (string) $request->input('name', ''),
            'mark' => (string) $request->input('mark', ''),
            'tagline' => (string) $request->input('tagline', ''),
            'logo' => $logo,
        ]);

        return back()->with('success', 'Branding saved. The client portal picks it up on the next page load.');
    }

    private function store(\Illuminate\Http\UploadedFile $file, string $old): string
    {
        $directory = public_path(Branding::UPLOAD_DIR);
        File::ensureDirectoryExists($directory, 0755, true);

        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        if (! in_array($extension, ['png', 'jpg', 'jpeg', 'webp'], true)) {
            $extension = 'png';
        }

        $name = 'brand-'.now()->format('YmdHis').'-'.bin2hex(random_bytes(4)).'.'.$extension;
        $file->move($directory, $name);
        $this->deleteUpload($old);

        return Branding::UPLOAD_DIR.'/'.$name;
    }

    private function deleteUpload(string $path): void
    {
        if ($path === '' || preg_match('#^https?://#i', $path) === 1) {
            return;
        }
        $path = Branding::safeStoredPath($path);
        if ($path === '') {
            return;
        }
        $full = public_path($path);
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
