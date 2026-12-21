{{-- Native disclosures expose their expanded state even without scripts. --}}
@php
    $c = $content ?? collect();
    $faqTitle = $c->has('title') ? $c->get('title')->content_value : __('sections.faq.title');
    $faqSubtitle = $c->has('subtitle') ? $c->get('subtitle')->content_value : __('sections.faq.subtitle');
    $itemsJson = $c->has('items') ? $c->get('items')->content_value : null;
    $items = $itemsJson ? json_decode($itemsJson, true) : [];
    $items = is_array($items) ? $items : [];
    $faqGroup = 'cz-faq-'.\Illuminate\Support\Str::uuid();
@endphp
@if(count($items))
<section class="faq">
    <div class="container">
        <h2 class="section-title">{{ $faqTitle }}</h2>
        <p class="section-subtitle">{{ $faqSubtitle }}</p>
        <div class="faq__list">
            @foreach($items as $item)
                @if(is_array($item))
                    <details class="faq__item" @if(!empty($czEdit)) open @else name="{{ $faqGroup }}" @endif>
                        <summary class="faq__question">
                            <span>{{ $item['question'] ?? '' }}</span>
                        </summary>
                        <div class="faq__answer">
                            {{ $item['answer'] ?? '' }}
                        </div>
                    </details>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif
