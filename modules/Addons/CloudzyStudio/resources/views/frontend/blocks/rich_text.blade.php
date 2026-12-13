@php $s = $settings; @endphp
@if(!empty($s['title']) || !empty($s['body']))
<section class="czb czb-text czb-text--{{ $s['align'] ?? 'left' }}">
    <div class="czb__inner czb-text__inner">
        @if(!empty($s['title']))
            <h2 class="czb-title">{{ $s['title'] }}</h2>
        @endif
        @if(!empty($s['body']))
            <div class="czb-prose">{!! nl2br(e($s['body'])) !!}</div>
        @endif
    </div>
</section>
@endif
