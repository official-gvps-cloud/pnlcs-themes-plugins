{{-- Cloudzy section: media and text.
     Content keys: title, body (html), image (URL), media_side (left|right),
     cta_text, cta_url --}}
@php
    $c = $content ?? collect();
    $image = trim((string) ($c->get('image')->content_value ?? ''));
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
                <p>{!! \Illuminate\Support\Str::markdown((string) ($c->get('body')->content_value ?? '')) !!}</p>
                @if(($c->get('cta_text')->content_value ?? '') !== '')
                <a class="czw-btn" href="{{ $c->get('cta_url')->content_value ?? '#' }}">{{ $c->get('cta_text')->content_value }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
