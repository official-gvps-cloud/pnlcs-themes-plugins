@php
    $type = $widget['type'] ?? '';
    $p = $widget['props'] ?? [];
    $align = $p['align'] ?? 'left';
    $alignStyle = 'text-align:'.$align.';';
@endphp

@if($type === 'heading')
    @php $level = in_array((string) ($p['level'] ?? '2'), ['1', '2', '3'], true) ? (string) $p['level'] : '2'; @endphp
    @if($level === '1')
        <h1 class="czw-page-heading" style="{{ $alignStyle }}">{{ $p['text'] ?? '' }}</h1>
    @elseif($level === '3')
        <h3 class="czw-page-heading" style="{{ $alignStyle }}">{{ $p['text'] ?? '' }}</h3>
    @else
        <h2 class="czw-page-heading" style="{{ $alignStyle }}">{{ $p['text'] ?? '' }}</h2>
    @endif

@elseif($type === 'text')
    <p class="czw-page-text" style="{{ $alignStyle }}">{{ $p['text'] ?? '' }}</p>

@elseif($type === 'button')
    @php
        $style = $p['style'] ?? 'primary';
        $btnClass = match ($style) {
            'secondary' => 'czw-btn czw-btn--secondary',
            'ghost' => 'czw-btn czw-btn--ghost',
            default => 'czw-btn',
        };
    @endphp
    <div class="czw-page-btn-wrap" style="{{ $alignStyle }}">
        <a class="{{ $btnClass }}" href="{{ $p['url'] ?? '#' }}">{{ $p['label'] ?? 'Learn more' }}</a>
    </div>

@elseif($type === 'image')
    @php
        $src = (string) ($p['src'] ?? '');
        $url = '';
        if ($src !== '') {
            if (preg_match('#^https?://#i', $src) === 1) {
                $url = $src;
            } elseif (class_exists(\Modules\Addons\CloudzyStudio\Support\Branding::class)) {
                $url = \Modules\Addons\CloudzyStudio\Support\Branding::assetUrl($src);
            }
        }
    @endphp
    @if($url !== '')
        <figure class="czw-page-image">
            <img src="{{ $url }}" alt="{{ $p['alt'] ?? '' }}" loading="lazy">
        </figure>
    @endif

@elseif($type === 'spacer')
    <div class="czw-page-spacer czw-page-spacer--{{ $p['size'] ?? 'md' }}" aria-hidden="true"></div>

@elseif($type === 'hero')
    <div class="czw-page-hero" style="{{ $alignStyle }}">
        @if(($p['title'] ?? '') !== '')
            <h1 class="czw-page-hero__title">{{ $p['title'] }}</h1>
        @endif
        @if(($p['subtitle'] ?? '') !== '')
            <p class="czw-page-hero__sub">{{ $p['subtitle'] }}</p>
        @endif
        @if(($p['button_label'] ?? '') !== '')
            <a class="czw-btn" href="{{ $p['button_url'] ?? '#' }}">{{ $p['button_label'] }}</a>
        @endif
    </div>

@elseif($type === 'features')
    @if(($p['title'] ?? '') !== '')
        <h2 class="section-title">{{ $p['title'] }}</h2>
    @endif
    @if(($p['subtitle'] ?? '') !== '')
        <p class="section-subtitle">{{ $p['subtitle'] }}</p>
    @endif
    <div class="czw-features__grid">
        @foreach(($p['items'] ?? []) as $item)
            <div class="czw-feature">
                <i class="{{ $item['icon'] ?? 'ri-check-line' }}" aria-hidden="true"></i>
                <h3>{{ $item['title'] ?? '' }}</h3>
                <p>{{ $item['desc'] ?? '' }}</p>
            </div>
        @endforeach
    </div>

@elseif($type === 'steps')
    @if(($p['title'] ?? '') !== '')
        <h2 class="section-title">{{ $p['title'] }}</h2>
    @endif
    <div class="czw-steps__grid" style="margin-top:34px;">
        @foreach(($p['items'] ?? []) as $index => $item)
            <div class="czw-step">
                <span class="czw-step__num">{{ $index + 1 }}</span>
                <h3>{{ $item['title'] ?? '' }}</h3>
                <p>{{ $item['desc'] ?? '' }}</p>
            </div>
        @endforeach
    </div>

@elseif($type === 'faq')
    @if(($p['title'] ?? '') !== '')
        <h2 class="section-title">{{ $p['title'] }}</h2>
    @endif
    <div class="faq" style="max-width:760px;margin:24px auto 0;">
        @foreach(($p['items'] ?? []) as $item)
            <div class="faq__item">
                <button type="button" class="faq__question">{{ $item['question'] ?? '' }}</button>
                <div class="faq__answer">{{ $item['answer'] ?? '' }}</div>
            </div>
        @endforeach
    </div>

@elseif($type === 'cta')
    <div class="czw-page-cta" style="text-align:center;">
        @if(($p['title'] ?? '') !== '')
            <h2 class="czw-page-cta__title">{{ $p['title'] }}</h2>
        @endif
        @if(($p['subtitle'] ?? '') !== '')
            <p class="czw-page-cta__sub">{{ $p['subtitle'] }}</p>
        @endif
        @if(($p['button_label'] ?? '') !== '')
            <a class="czw-btn" href="{{ $p['button_url'] ?? '#' }}">{{ $p['button_label'] }}</a>
        @endif
    </div>

@elseif($type === 'domain-search')
    <div class="czw-page-embed">
        @if(($p['title'] ?? '') !== '')<h2 class="section-title">{{ $p['title'] }}</h2>@endif
        @if(($p['subtitle'] ?? '') !== '')<p class="section-subtitle">{{ $p['subtitle'] }}</p>@endif
        <form class="czw-page-domain" action="{{ url('/client/domain/search') }}" method="get">
            <input type="text" name="domain" placeholder="example.com" aria-label="Domain">
            <button type="submit" class="czw-btn">Search</button>
        </form>
        @if(($domainPricing ?? collect())->isNotEmpty())
            <div class="czw-page-tlds">
                @foreach($domainPricing as $tld)
                    <span class="czw-page-tld">.{{ ltrim((string) ($tld->extension ?? ''), '.') }}</span>
                @endforeach
            </div>
        @endif
    </div>

@elseif($type === 'hosting-plans')
    <div class="czw-page-embed">
        @if(($p['title'] ?? '') !== '')<h2 class="section-title">{{ $p['title'] }}</h2>@endif
        @if(($p['subtitle'] ?? '') !== '')<p class="section-subtitle">{{ $p['subtitle'] }}</p>@endif
        <div class="czw-page-plans">
            @forelse(($products ?? collect())->take(6) as $product)
                <div class="czw-page-plan">
                    <h3>{{ $product->name ?? '' }}</h3>
                    @if(!empty($product->description))
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $product->description), 100) }}</p>
                    @endif
                    <a class="czw-btn czw-btn--ghost" href="{{ url('/client/store') }}">View plans</a>
                </div>
            @empty
                <p class="czw-page-text" style="text-align:center;">No plans available.</p>
            @endforelse
        </div>
    </div>

@elseif($type === 'html')
    <div class="czw-page-html">{!! $p['html'] ?? '' !!}</div>
@endif
