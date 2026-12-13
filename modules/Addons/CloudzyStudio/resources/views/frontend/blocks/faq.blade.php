@php
    $s = $settings;
    $rows = \Modules\Addons\CloudzyStudio\Support\Blocks::rows($s['items'] ?? '', 2);
@endphp
@if($rows !== [])
<section class="czb czb-faq">
    <div class="czb__inner">
        @if(!empty($s['title']))
            <h2 class="czb-title czb-title--center">{{ $s['title'] }}</h2>
        @endif
        <div class="czb-faq__list">
            @foreach($rows as $row)
                <details class="czb-faq__item">
                    <summary>{{ $row[0] }}</summary>
                    @if($row[1] !== '')
                        <p>{{ $row[1] }}</p>
                    @endif
                </details>
            @endforeach
        </div>
    </div>
</section>
@endif
