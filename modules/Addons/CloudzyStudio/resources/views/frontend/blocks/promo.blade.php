@php $s = $settings; @endphp
<section class="czb czb-promo czb-promo--{{ $s['tone'] ?? 'soft' }}">
    <div class="czb__inner czb-promo__inner">
        <div>
            @if(!empty($s['title']))
                <h2 class="czb-title">{{ $s['title'] }}</h2>
            @endif
            @if(!empty($s['body']))
                <p class="czb-sub">{{ $s['body'] }}</p>
            @endif
        </div>
        @if(!empty($s['cta_label']) && !empty($s['cta_url']))
            <a class="czb-btn czb-btn--primary" href="{{ $s['cta_url'] }}">{{ $s['cta_label'] }}</a>
        @endif
    </div>
</section>
