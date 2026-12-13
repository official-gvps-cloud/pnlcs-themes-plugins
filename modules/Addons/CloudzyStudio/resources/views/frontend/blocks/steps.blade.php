@php
    $s = $settings;
    $rows = \Modules\Addons\CloudzyStudio\Support\Blocks::rows($s['items'] ?? '', 2);
@endphp
@if($rows !== [])
<section class="czb czb-steps">
    <div class="czb__inner">
        @if(!empty($s['title']))
            <h2 class="czb-title czb-title--center">{{ $s['title'] }}</h2>
        @endif
        <ol class="czb-steps__list">
            @foreach($rows as $index => $row)
                <li class="czb-step">
                    <span class="czb-step__num">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <div>
                        <h3>{{ $row[0] }}</h3>
                        @if($row[1] !== '')<p>{{ $row[1] }}</p>@endif
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endif
