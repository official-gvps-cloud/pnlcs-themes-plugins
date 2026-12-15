{{-- Cloudzy section: rich text.
     Content keys: title, body (html/markdown) --}}
@php
    $c = $content ?? collect();
@endphp
<section class="czw-section">
    <div class="czw-container">
        <div class="czw-rich">
            @if(($c->get('title')->content_value ?? '') !== '')
            <h2>{{ $c->get('title')->content_value }}</h2>
            @endif
            {!! \Illuminate\Support\Str::markdown((string) ($c->get('body')->content_value ?? '')) !!}
        </div>
    </div>
</section>
