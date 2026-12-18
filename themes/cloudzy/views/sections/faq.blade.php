{{-- Cloudzy FAQ accordion. PNLCS's core view combines Alpine's expanded
     chevron with the theme's own plus/minus marker, so the theme owns the
     small interaction here and keeps one indicator/state source. --}}
@php
    $c = $content ?? collect();
    $faqTitle = $c->has('title') ? $c->get('title')->content_value : __('sections.faq.title');
    $faqSubtitle = $c->has('subtitle') ? $c->get('subtitle')->content_value : __('sections.faq.subtitle');
    $itemsJson = $c->has('items') ? $c->get('items')->content_value : null;
    $items = $itemsJson ? json_decode($itemsJson, true) : [];
    $items = is_array($items) ? $items : [];
@endphp
@if(count($items))
<section class="faq">
    <div class="container">
        <h2 class="section-title">{{ $faqTitle }}</h2>
        <p class="section-subtitle">{{ $faqSubtitle }}</p>
        <div class="faq__list">
            @foreach($items as $idx => $item)
                @if(is_array($item))
                    @php
                        $questionId = 'cloudzy-faq-question-'.$idx;
                        $answerId = 'cloudzy-faq-answer-'.$idx;
                    @endphp
                    <div class="faq__item">
                        <button type="button" id="{{ $questionId }}" class="faq__question"
                                aria-expanded="false" aria-controls="{{ $answerId }}">
                            <span>{{ $item['question'] ?? '' }}</span>
                        </button>
                        <div id="{{ $answerId }}" class="faq__answer" role="region" aria-labelledby="{{ $questionId }}">
                            {{ $item['answer'] ?? '' }}
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif
