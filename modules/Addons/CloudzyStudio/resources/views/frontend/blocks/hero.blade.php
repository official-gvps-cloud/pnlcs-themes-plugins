@php $s = $settings; @endphp
<section class="czb czb-hero czb-hero--{{ $s['tone'] ?? 'gradient' }} czb-hero--{{ $s['align'] ?? 'left' }}">
    <div class="czb__inner czb-hero__inner">
        <div class="czb-hero__copy">
            @if(!empty($s['eyebrow']))
                <span class="czb-eyebrow">{{ $s['eyebrow'] }}</span>
            @endif
            @if(!empty($s['title']))
                <h2 class="czb-hero__title">{{ $s['title'] }}</h2>
            @endif
            @if(!empty($s['body']))
                <p class="czb-hero__body">{!! nl2br(e($s['body'])) !!}</p>
            @endif
            @if(!empty($s['primary_label']) || !empty($s['secondary_label']))
                <div class="czb-actions">
                    @if(!empty($s['primary_label']) && !empty($s['primary_url']))
                        <a class="czb-btn czb-btn--primary" href="{{ $s['primary_url'] }}">{{ $s['primary_label'] }}</a>
                    @endif
                    @if(!empty($s['secondary_label']) && !empty($s['secondary_url']))
                        <a class="czb-btn czb-btn--ghost" href="{{ $s['secondary_url'] }}">{{ $s['secondary_label'] }}</a>
                    @endif
                </div>
            @endif
        </div>
        @if(!empty($s['image']))
            <div class="czb-hero__media">
                <img src="{{ $s['image'] }}" alt="" loading="lazy">
            </div>
        @endif
    </div>
</section>
