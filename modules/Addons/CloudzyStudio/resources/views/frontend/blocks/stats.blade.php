@php
    $s = $settings;
    $rows = \Modules\Addons\CloudzyStudio\Support\Blocks::rows($s['items'] ?? '', 2);
@endphp
@if($rows !== [])
<section class="czb czb-stats">
    <div class="czb__inner">
        @if(!empty($s['title']))
            <h2 class="czb-title czb-title--center">{{ $s['title'] }}</h2>
        @endif
        <div class="czb-stats__grid">
            @foreach($rows as $row)
                <div class="czb-stat">
                    <strong>{{ $row[0] }}</strong>
                    <span>{{ $row[1] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
