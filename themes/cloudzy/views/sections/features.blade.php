{{-- Cloudzy section: features grid.
     Content keys (managed in Studio → Website): title, subtitle,
     items (JSON: [{"icon","title","desc"}, …]) --}}
@php
    $c = $content ?? collect();
    $items = json_decode($c->get('items')->content_value ?? '[]', true);
    if (! is_array($items)) { $items = []; }
@endphp
<section class="czw-section {{ $loop->even ?? false ? 'czw-section--tinted' : '' }}">
    <div class="czw-container">
        <h2 class="section-title">{{ $c->get('title')->content_value ?? 'Everything included' }}</h2>
        <p class="section-subtitle">{{ $c->get('subtitle')->content_value ?? '' }}</p>
        <div class="czw-features__grid">
            @foreach($items as $item)
            <div class="czw-feature">
                <i class="{{ $item['icon'] ?? 'ri-check-line' }}" aria-hidden="true"></i>
                <h3>{{ $item['title'] ?? '' }}</h3>
                <p>{{ $item['desc'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
