@php $s = $settings; @endphp
<section class="czb czb-media czb-media--{{ $s['media_side'] ?? 'right' }}">
    <div class="czb__inner czb-media__inner">
        <div class="czb-media__copy">
            @if(!empty($s['title']))
                <h2 class="czb-title">{{ $s['title'] }}</h2>
            @endif
            @if(!empty($s['body']))
                <div class="czb-prose">{!! nl2br(e($s['body'])) !!}</div>
            @endif
            @if(!empty($s['cta_label']) && !empty($s['cta_url']))
                <a class="czb-btn czb-btn--primary" href="{{ $s['cta_url'] }}">{{ $s['cta_label'] }}</a>
            @endif
        </div>
        @if(!empty($s['image']))
            <figure class="czb-media__figure">
                <img src="{{ $s['image'] }}" alt="" loading="lazy">
            </figure>
        @else
            <div class="czb-media__figure czb-media__figure--abstract" aria-hidden="true">
                <span></span><span></span><span></span>
            </div>
        @endif
    </div>
</section>
