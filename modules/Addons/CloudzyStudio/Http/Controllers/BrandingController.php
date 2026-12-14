<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Modules\Addons\CloudzyStudio\Support\Branding;
use Modules\Addons\CloudzyStudio\Support\Settings;

class BrandingController
{
    public function index()
    {
        $branding = Settings::branding();

        return view('cloudzy::admin.branding', [
            'branding' => $branding,
            'defaultName' => company_name(),
            'logoUrl' => $this->url($branding['logo']),
            'contextImageUrl' => $this->url($branding['context_image']),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => ['nullable', 'string', 'max:80'],
            'mark' => ['nullable', 'string', 'max:2'],
            'tagline' => ['nullable', 'string', 'max:120'],
            'context_note' => ['nullable', 'string', 'max:200'],
            'logo' => ['nullable', 'file', 'max:2048', 'mimes:png,jpg,jpeg,webp'],
            'context_image' => ['nullable', 'file', 'max:2048', 'mimes:png,jpg,jpeg,webp'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_context_image' => ['nullable', 'boolean'],
        ]);

        $current = Settings::branding();
        $logo = $current['logo'];
        $contextImage = $current['context_image'];

        if ($request->boolean('remove_logo')) {
            $this->delete($logo);
            $logo = '';
        }
        if ($request->hasFile('logo')) {
            $logo = $this->store($request->file('logo'), $logo);
        }

        if ($request->boolean('remove_context_image')) {
            $this->delete($contextImage);
            $contextImage = '';
        }
        if ($request->hasFile('context_image')) {
            $contextImage = $this->store($request->file('context_image'), $contextImage);
        }

        Settings::saveBranding([
            'name' => (string) $request->input('name', ''),
            'mark' => (string) $request->input('mark', ''),
            'tagline' => (string) $request->input('tagline', ''),
            'logo' => $logo,
            'context_image' => $contextImage,
            'context_note' => (string) $request->input('context_note', ''),
        ]);

        return back()->with('success', 'Branding saved. The client portal picks it up on the next page load.');
    }

    private function store(\Illuminate\Http\UploadedFile $file, string $old): string
    {
        $directory = public_path(Branding::DIR);
        File::ensureDirectoryExists($directory, 0755, true);

        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        if (! in_array($extension, ['png', 'jpg', 'jpeg', 'webp'], true)) {
            $extension = 'png';
        }

        $name = 'brand-'.now()->format('YmdHis').'-'.bin2hex(random_bytes(4)).'.'.$extension;
        $file->move($directory, $name);
        $this->delete($old);

        return Branding::DIR.'/'.$name;
    }

    private function delete(string $path): void
    {
        if ($path === '' || preg_match('#^https?://#i', $path) || ! str_starts_with($path, Branding::DIR.'/')) {
            return;
        }
        $full = public_path($path);
        if (is_file($full)) {
            @unlink($full);
        }
    }

    private function url(string $path): string
    {
        if ($path === '') {
            return '';
        }

        return preg_match('#^https?://#i', $path) ? $path : asset($path);
    }
}
