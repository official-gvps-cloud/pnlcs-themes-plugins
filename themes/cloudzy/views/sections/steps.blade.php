{{-- Cloudzy section: numbered steps.
     Content keys: title, items (JSON: [{"title","desc"}, …]) --}}
@php
    $c = $content ?? collect();
    $items = json_decode($c->get('items')->content_value ?? '[]', true);
    if (! is_array($items)) { $items = []; }
@endphp
<section class="czw-section czw-section--tinted">
    <div class="czw-container">
        <h2 class="section-title">{{ $c->get('title')->content_value ?? 'Get started in three steps' }}</h2>
        <div class="czw-steps__grid" style="margin-top:34px;">
            @foreach($items as $index => $item)
            <div class="czw-step">
                <span class="czw-step__num">{{ $index + 1 }}</span>
                <h3>{{ $item['title'] ?? '' }}</h3>
                <p>{{ $item['desc'] ?? '' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
