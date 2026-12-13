@php $s = $settings; @endphp
<section class="czb czb-domain">
    <div class="czb__inner">
        <div class="czb-domain__panel">
            <div>
                @if(!empty($s['title']))
                    <h2 class="czb-title">{{ $s['title'] }}</h2>
                @endif
                @if(!empty($s['subtitle']))
                    <p class="czb-sub">{{ $s['subtitle'] }}</p>
                @endif
            </div>
            <form method="GET" action="{{ route('client.domain.search') }}" class="czb-domain__form" role="search">
                <label class="czb-visually-hidden" for="czb-domain-{{ $block['id'] ?? 'x' }}">Domain</label>
                <input id="czb-domain-{{ $block['id'] ?? 'x' }}" type="text" name="domain" placeholder="yourcompany.com" autocomplete="off" required>
                <button type="submit" class="czb-btn czb-btn--primary">Search</button>
            </form>
            @if(!empty($s['show_pricing']))
                <a class="czb-domain__pricing" href="{{ route('client.domain.pricing') }}">See all domain prices</a>
            @endif
        </div>
    </div>
</section>
