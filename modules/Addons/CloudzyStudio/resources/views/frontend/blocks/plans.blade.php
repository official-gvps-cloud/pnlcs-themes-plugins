@php
    $s = $settings;
    try {
        $query = \App\Models\Product::with('pricing', 'group', 'translations')
            ->where('hidden', false)
            ->where('retired', false);
        if (! empty($s['group'])) {
            $query->whereHas('group', fn ($group) => $group->where('slug', $s['group']));
        }
        $products = $query->orderBy('sort_order')
            ->limit(max(1, min(12, (int) ($s['limit'] ?? 6))))
            ->get();
        $currency = \App\Models\Currency::getDefault();
    } catch (\Throwable) {
        $products = collect();
        $currency = null;
    }
@endphp
@if($products->isNotEmpty())
<section class="czb czb-plans">
    <div class="czb__inner">
        @if(!empty($s['title']))
            <h2 class="czb-title czb-title--center">{{ $s['title'] }}</h2>
        @endif
        @if(!empty($s['subtitle']))
            <p class="czb-sub czb-sub--center">{{ $s['subtitle'] }}</p>
        @endif
        <div class="czb-grid czb-grid--3">
            @foreach($products as $product)
                @php
                    $cycles = $product->pricedCycles($currency?->id);
                    $cycle = array_key_first($cycles);
                    $price = $cycle !== null ? $cycles[$cycle] : null;
                @endphp
                <article class="czb-plan">
                    <div class="czb-plan__top">
                        <span class="czb-plan__group">{{ $product->group?->name ?? 'Plan' }}</span>
                        @if($product->outOfStock())
                            <span class="czb-plan__badge">Waitlist</span>
                        @endif
                    </div>
                    <h3 class="czb-plan__name">{{ $product->name }}</h3>
                    @if($price !== null)
                        <div class="czb-plan__price">
                            {{ $currency?->formatAmount((float) $price) ?? number_format((float) $price, 2) }}
                            <span>/ {{ $cycle }}</span>
                        </div>
                    @endif
                    @if($product->hasDescription())
                        <p class="czb-plan__desc">{{ \Illuminate\Support\Str::limit($product->descriptionText(), 130) }}</p>
                    @endif
                    <a class="czb-btn czb-btn--primary czb-btn--block" href="{{ route('client.store.configure', $product->slug) }}">Choose plan</a>
                </article>
            @endforeach
        </div>
        <div class="czb-center">
            <a class="czb-link" href="{{ route('client.store') }}">See every plan and option</a>
        </div>
    </div>
</section>
@endif
