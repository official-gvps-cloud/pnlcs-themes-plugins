<?php

namespace Modules\Addons\CloudzyStudio\Support;

use Illuminate\Http\UploadedFile;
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
    /** Extensions the builder may reference (matches the raster upload validator). */
    public const EXTENSIONS = ['png', 'jpg', 'jpeg', 'webp'];

    private const MAX_DIMENSION = 4096;

    private const GD_QUALITY = ['png' => 6, 'jpg' => 90, 'webp' => 90];

    /**
     * Validate an upload by its CONTENT, return the canonical extension and
     * re-encode it in place so trailing/polyglot bytes never reach the public
     * folder. Throws for non-raster bytes or when no safe image processor is
     * available (fail closed rather than store unverified content).
     *
     * JPEG EXIF orientation is applied through GD when ext-exif is loaded, or
     * through a capable Imagick when it is not. Without either, ordinary JPEGs
     * are still accepted, but an orientation tag is dropped without rotating
     * the pixels. A known orientation that cannot be applied fails the upload.
     */
    public static function prepareUpload(UploadedFile $file): string
    {
        $path = $file->getPathname();
        $info = is_file($path) ? @getimagesize($path) : false;
        $type = is_array($info) ? (int) ($info[2] ?? 0) : 0;
        $extension = match ($type) {
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_WEBP => 'webp',
            default => throw new \RuntimeException('Only PNG, JPEG and WebP images are supported.'),
        };
        $width = is_array($info) ? (int) ($info[0] ?? 0) : 0;
        $height = is_array($info) ? (int) ($info[1] ?? 0) : 0;
        if ($width < 1 || $height < 1 || $width > self::MAX_DIMENSION || $height > self::MAX_DIMENSION) {
            throw new \RuntimeException('Image dimensions exceed the allowed 4096 pixel limit.');
        }

        self::reencode($path, $type, $extension);

        return $extension;
    }

    private static function reencode(string $path, int $type, string $extension): void
    {
        $preferImagick = $type === IMAGETYPE_JPEG
            && ! function_exists('exif_read_data')
            && self::imagickCanOrient();

        if ($preferImagick) {
            if (self::reencodeWithImagick($path, $extension)) {
                return;
            }
            if (self::reencodeWithGd($path, $type, $extension)) {
                return;
            }
        } else {
            if (self::reencodeWithGd($path, $type, $extension)) {
                return;
            }
            if (self::reencodeWithImagick($path, $extension)) {
                return;
            }
        }

        throw new \RuntimeException('No safe image processor is available for this upload.');
    }

    private static function imagickCanOrient(): bool
    {
        return class_exists(\Imagick::class) && method_exists(\Imagick::class, 'autoOrientImage');
    }

    private static function reencodeWithGd(string $path, int $type, string $extension): bool
    {
        $read = [
            IMAGETYPE_PNG => 'imagecreatefrompng',
            IMAGETYPE_JPEG => 'imagecreatefromjpeg',
            IMAGETYPE_WEBP => 'imagecreatefromwebp',
        ][$type] ?? null;
        $write = ['png' => 'imagepng', 'jpg' => 'imagejpeg', 'webp' => 'imagewebp'][$extension] ?? null;
        if ($read === null || $write === null || ! function_exists($read) || ! function_exists($write)
            || ! function_exists('imagecreatetruecolor') || ! function_exists('imagesx')
            || ($extension === 'jpg' && (! function_exists('imageflip') || ! function_exists('imagerotate')))) {
            return false;
        }

        $image = @$read($path);
        if (! $image instanceof \GdImage) {
            return false;
        }
        $ok = false;
        $bytes = '';
        ob_start();
        try {
            if ($extension === 'jpg') {
                $image = self::orientJpeg($image, self::jpegOrientation($path));
                if ($image === null) {
                    return false;
                }
                $canvas = imagecreatetruecolor(imagesx($image), imagesy($image));
                if ($canvas === false) {
                    return false;
                }
                imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
                imagecopy($canvas, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                imagedestroy($image);
                $image = $canvas;
            } else {
                imagealphablending($image, false);
                imagesavealpha($image, true);
            }
            $ok = $write($image, null, self::GD_QUALITY[$extension]);
        } finally {
            if ($image instanceof \GdImage) {
                imagedestroy($image);
            }
            $bytes = (string) ob_get_clean();
        }

        return $ok && $bytes !== '' && file_put_contents($path, $bytes) !== false;
    }

    private static function jpegOrientation(string $path): int
    {
        if (! function_exists('exif_read_data')) {
            return 1;
        }
        try {
            $exif = @exif_read_data($path, 'IFD0');
        } catch (\Throwable) {
            return 1;
        }
        $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;

        return $orientation >= 1 && $orientation <= 8 ? $orientation : 1;
    }

    private static function orientJpeg(\GdImage $image, int $orientation): ?\GdImage
    {
        $flip = match ($orientation) {
            2, 5, 7 => IMG_FLIP_HORIZONTAL,
            4 => IMG_FLIP_VERTICAL,
            default => null,
        };
        if ($flip !== null && ! imageflip($image, $flip)) {
            return null;
        }

        $angle = match ($orientation) {
            3 => 180,
            5, 8 => 90,
            6, 7 => -90,
            default => 0,
        };
        if ($angle === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);
        if ($rotated === false) {
            return null;
        }
        imagedestroy($image);

        return $rotated;
    }

    private static function reencodeWithImagick(string $path, string $extension): bool
    {
        if (! class_exists(\Imagick::class)) {
            return false;
        }

        try {
            $image = new \Imagick($path);
        } catch (\Throwable) {
            return false;
        }

        try {
            if ($extension === 'jpg') {
                self::orientImagickJpeg($image);
            }
            $image->stripImage();
            $format = ['png' => 'png', 'jpg' => 'jpeg', 'webp' => 'webp'][$extension];
            if ($format === 'jpeg') {
                $image->setImageBackgroundColor('white');
                $image->setImageAlphaChannel(\Imagick::ALPHACHANNEL_REMOVE);
            }
            $image->setImageFormat($format);
            $image->writeImage($path);
            $image->clear();

            return true;
        } catch (\RuntimeException $exception) {
            throw $exception;
        } catch (\Throwable) {
            return false;
        }
    }

    private static function orientImagickJpeg(\Imagick $image): void
    {
        $orientation = 0;
        if (method_exists($image, 'getImageOrientation')) {
            try {
                $reported = $image->getImageOrientation();
                $orientation = is_numeric($reported) ? (int) $reported : 0;
            } catch (\Throwable) {
            }
        }
        $known = $orientation > 1;

        if (! method_exists($image, 'autoOrientImage')) {
            if ($known) {
                throw new \RuntimeException('JPEG orientation cannot be applied by this Imagick build.');
            }

            return;
        }

        try {
            $oriented = $image->autoOrientImage();
        } catch (\Throwable $exception) {
            if ($known) {
                throw new \RuntimeException('JPEG orientation could not be applied safely.', 0, $exception);
            }

            return;
        }

        if (! $oriented && $known) {
            throw new \RuntimeException('JPEG orientation could not be applied safely.');
        }
    }

    /**
     * Known in-product references only; third-party/external references cannot be discovered.
     *
     * @param  array<mixed>  $documents
     */
    public static function containsKnownReference(array $documents, string $path): bool
    {
        $target = self::normalizeReferencePath($path);
        if ($target === '') {
            return false;
        }

        return self::findReference($documents, $target);
    }

    /**
     * Check the active homepage, saved pages/sections, revisions, and optionally Studio branding.
     */
    public static function isReferenced(string $path, bool $includeStudioBranding = true): bool
    {
        $safe = Branding::safeStoredPath($path);
        if ($safe === '') {
            return true;
        }

        $documents = [
            Settings::page(),
            Settings::pageLibrary(),
            Settings::sectionLibrary(),
            Settings::pageRevisions(),
        ];
        if (self::containsKnownReference($documents, $safe)) {
            return true;
        }

        // The builder's unsaved drafts live only in this admin's session; a
        // draft-only image must not disappear before it can be published.
        try {
            if (self::containsKnownReference(Draft::documents(), $safe)) {
                return true;
            }
        } catch (\Throwable) {
        }

        return $includeStudioBranding && self::containsKnownReference([Settings::branding()], $safe);
    }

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

    private static function findReference(mixed $value, string $target, ?string $key = null): bool
    {
        if (is_string($value) && in_array($key, ['src', 'image', 'logo', 'bg_image', 'background_image'], true)) {
            return self::normalizeReferencePath($value) === $target;
        }
        if (! is_array($value)) {
            return false;
        }
        foreach ($value as $childKey => $child) {
            if (self::findReference($child, $target, is_string($childKey) ? $childKey : null)) {
                return true;
            }
        }

        return false;
    }

    private static function normalizeReferencePath(string $value): string
    {
        $value = trim($value);
        if (preg_match('#^https?://#i', $value) === 1) {
            $value = (string) parse_url($value, PHP_URL_PATH);
        }

        return Branding::safeStoredPath(ltrim(str_replace('\\', '/', $value), '/'));
    }
}
