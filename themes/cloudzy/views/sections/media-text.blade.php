{{-- Cloudzy section: media and text.
     Content keys: title, body (Markdown), image (URL), media_side (left|right),
     cta_text, cta_url --}}
@php
    $c = $content ?? collect();
    $body = (string) ($c->get('body')->content_value ?? '');
    $bodyHtml = class_exists(\App\Support\SafeMarkdown::class)
        ? \App\Support\SafeMarkdown::toHtml($body)
        : \Illuminate\Support\Str::markdown($body, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]);
    $safeHttpUrl = static function (string $url): bool {
        if (preg_match('~^https?://~i', $url) !== 1) { return false; }
        try { $parts = parse_url($url); } catch (\Throwable) { return false; }
        if (! is_array($parts) || empty($parts['host']) || ! is_string($parts['host'])) { return false; }
        $host = $parts['host'];
        if (str_contains($host, '\\') || preg_match('~[\s\p{Cc}/]~u', $host) !== 0) { return false; }
        if (str_starts_with($host, '[') && str_ends_with($host, ']')) {
            return filter_var(substr($host, 1, -1), FILTER_VALIDATE_IP, FILTER_FLAG_IPV6) !== false;
        }
        if (function_exists('idn_to_ascii')) {
            try {
                $ascii = idn_to_ascii(
                    $host,
                    defined('IDNA_DEFAULT') ? IDNA_DEFAULT : 0,
                    defined('INTL_IDNA_VARIANT_UTS46') ? INTL_IDNA_VARIANT_UTS46 : 1
                );
            } catch (\Throwable) {
                $ascii = false;
            }
            if (! is_string($ascii) || $ascii === '') { return false; }

            return filter_var($ascii, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) !== false;
        }
        if (str_ends_with($host, '.')) { $host = substr($host, 0, -1); }
        if ($host === '' || strlen($host) > 253) { return false; }
        foreach (explode('.', $host) as $label) {
            if ($label === '' || strlen($label) > 63
                || preg_match('/^[\p{L}\p{N}](?:[\p{L}\p{N}-]{0,61}[\p{L}\p{N}])?$/u', $label) !== 1) {
                return false;
            }
        }

        return true;
    };
    $safeUrl = static function (string $value, bool $contact = false) use ($safeHttpUrl): string {
        if (preg_match('/\p{Cc}/u', $value) !== 0 || str_contains($value, '\\')) {
            return '';
        }
        $url = trim($value, ' ');
        if ($url === '' || str_starts_with($url, '//')) {
            return '';
        }
        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return $url;
        }
        if ($safeHttpUrl($url)) {
            return $url;
        }
        if (! $contact) {
            return '';
        }
        if (preg_match('~^mailto:(.+)$~i', $url, $match) === 1) {
            $addresses = array_filter(array_map('trim', explode(',', explode('?', $match[1], 2)[0])));
            if ($addresses === []) { return ''; }
            foreach ($addresses as $address) {
                if (filter_var($address, FILTER_VALIDATE_EMAIL) === false) { return ''; }
            }
            return $url;
        }
        if (preg_match('/^tel:\+?[0-9a-z().\- ]{3,}(?:;[a-z0-9=._-]+)*$/i', $url) === 1) {
            return $url;
        }
        return '';
    };
    $imageInput = (string) ($c->get('image')->content_value ?? '');
    $image = $safeUrl($imageInput);
    if ($image === '' && preg_match('/\p{Cc}/u', $imageInput) === 0 && ! str_contains($imageInput, '\\')) {
        $path = trim($imageInput, ' ');
        $segments = explode('/', $path);
        if (($segments[0] ?? '') === 'branding' && ($segments[1] ?? '') === 'cloudzy'
            && count($segments) > 2 && ! in_array('', $segments, true)
            && ! in_array('.', $segments, true) && ! in_array('..', $segments, true)) {
            $image = $path;
        }
    }
    $ctaUrl = $safeUrl((string) ($c->get('cta_url')->content_value ?? ''), true) ?: '#';
    $side = ($c->get('media_side')->content_value ?? 'left') === 'right' ? 'right' : 'left';
@endphp
<section class="czw-section">
    <div class="czw-container">
        <div class="czw-media {{ $side === 'right' ? 'czw-media--reverse' : '' }}">
            @if($image !== '')
            <div class="czw-media__media">
                <img class="czw-media__image" src="{{ $image }}" alt="" loading="lazy">
            </div>
            @endif
            <div class="czw-media__text">
                <h2>{{ $c->get('title')->content_value ?? '' }}</h2>
                {!! $bodyHtml !!}
                @if(($c->get('cta_text')->content_value ?? '') !== '')
                <a class="czw-btn" href="{{ $ctaUrl }}">{{ $c->get('cta_text')->content_value }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
