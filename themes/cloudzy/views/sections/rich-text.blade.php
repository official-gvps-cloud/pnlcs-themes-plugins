{{-- Cloudzy section: rich text.
     Content keys: title, body (Markdown) --}}
@php
    $c = $content ?? collect();
    $body = (string) ($c->get('body')->content_value ?? '');
    $bodyHtml = class_exists(\App\Support\SafeMarkdown::class)
        ? \App\Support\SafeMarkdown::toHtml($body)
        : \Illuminate\Support\Str::markdown($body, [
            'html_input' => 'escape',
            'allow_unsafe_links' => false,
        ]);
@endphp
<section class="czw-section">
    <div class="czw-container">
        <div class="czw-rich">
            @if(($c->get('title')->content_value ?? '') !== '')
            <h2>{{ $c->get('title')->content_value }}</h2>
            @endif
            {!! $bodyHtml !!}
        </div>
    </div>
</section>
