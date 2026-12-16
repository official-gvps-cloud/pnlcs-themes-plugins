<?php

namespace Modules\Addons\CloudzyStudio\Support;

use Illuminate\Support\Facades\File;

/**
 * Media library for the Website builder.
 *
 * Images uploaded from the builder (and the brand logo) already live in
 * public/branding/cloudzy, so the library is just a safe, read-only listing
 * of that folder - no addon-owned table, no arbitrary path access. The
 * public URL is the same /branding/cloudzy/... static path Branding uses.
 */
final class Media
{
    /** Extensions the builder may reference (matches the upload validator). */
    public const EXTENSIONS = ['png', 'jpg', 'jpeg', 'webp', 'svg', 'gif'];

    /**
     * @return array<int, array{src: string, url: string, name: string, size: int, modified: int}>
     */
    public static function all(): array
    {
        $dir = public_path(Branding::UPLOAD_DIR);
        if (! File::isDirectory($dir)) {
            return [];
        }

        $out = [];
        foreach (File::files($dir) as $file) {
            $extension = strtolower($file->getExtension());
            if (! in_array($extension, self::EXTENSIONS, true)) {
                continue;
            }
            $src = Branding::UPLOAD_DIR.'/'.$file->getFilename();
            $safe = Branding::safeStoredPath($src);
            if ($safe === '') {
                continue;
            }
            $out[] = [
                'src' => $safe,
                'url' => Branding::assetUrl($safe),
                'name' => $file->getFilename(),
                'size' => $file->getSize(),
                'modified' => $file->getMTime(),
            ];
        }

        usort($out, static fn (array $a, array $b): int => $b['modified'] <=> $a['modified']);

        return $out;
    }
}
