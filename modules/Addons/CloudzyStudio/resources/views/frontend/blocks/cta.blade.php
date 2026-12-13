@php $s = $settings; @endphp
<section class="czb czb-cta czb-cta--{{ $s['tone'] ?? 'gradient' }}">
    <div class="czb__inner czb-cta__inner">
        <div>
            @if(!empty($s['title']))
                <h2 class="czb-title">{{ $s['title'] }}</h2>
            @endif
            @if(!empty($s['body']))
                <p class="czb-sub">{{ $s['body'] }}</p>
            @endif
            @if(!empty($s['note']))
                <p class="czb-cta__note">{{ $s['note'] }}</p>
            @endif
        </div>
        @if(!empty($s['primary_label']) && !empty($s['primary_url']))
            <a class="czb-btn czb-btn--primary" href="{{ $s['primary_url'] }}">{{ $s['primary_label'] }}</a>
        @endif
    </div>
</section>
