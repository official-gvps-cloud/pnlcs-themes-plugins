<?php

namespace Modules\Addons\CloudzyStudio\Support;

/**
 * Sanitises the editable brand text and image paths. It has no framework
 * dependency, so the values can be validated in a unit test and in a request.
 */
class Branding
{
    public const DIR = 'branding/cloudzy';

    /**
     * @return array{name: string, mark: string, tagline: string, logo: string, context_image: string, context_note: string}
     */
    public static function defaults(): array
    {
        return [
            'name' => '',
            'mark' => '',
            'tagline' => 'Stratosphere',
            'logo' => '',
            'context_image' => '',
            'context_note' => '',
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array{name: string, mark: string, tagline: string, logo: string, context_image: string, context_note: string}
     */
    public static function sanitize(array $data): array
    {
        $defaults = self::defaults();

        return [
            'name' => self::text($data['name'] ?? '', 80),
            'mark' => self::text($data['mark'] ?? '', 2),
            'tagline' => array_key_exists('tagline', $data)
                ? self::text($data['tagline'], 120)
                : $defaults['tagline'],
            'logo' => self::assetPath($data['logo'] ?? ''),
            'context_image' => self::assetPath($data['context_image'] ?? ''),
            'context_note' => self::text($data['context_note'] ?? '', 200),
        ];
    }

    public static function text(mixed $value, int $max): string
    {
        if (! is_scalar($value)) {
            return '';
        }
        $value = trim((string) $value);
        $value = preg_replace('/\s+/u', ' ', $value) ?? '';

        return mb_substr($value, 0, $max);
    }

    /**
     * Only a URL or a file under the addon's own upload directory. Refuses
     * traversal, other public paths and protocol-relative hosts.
     */
    public static function assetPath(mixed $value): string
    {
        if (! is_scalar($value)) {
            return '';
        }
        $value = trim((string) $value);
        if ($value === '' || mb_strlen($value) > 500) {
            return '';
        }
        if (preg_match('#^https?://#i', $value)) {
            return $value;
        }

        $value = ltrim(str_replace('\\', '/', $value), '/');
        if (str_contains($value, '..') || ! preg_match('#^branding/cloudzy/[A-Za-z0-9._-]+$#', $value)) {
            return '';
        }

        return $value;
    }
}
