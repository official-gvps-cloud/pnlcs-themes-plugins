@php
    $s = $settings;
    $rows = \Modules\Addons\CloudzyStudio\Support\Blocks::rows($s['items'] ?? '', 1);
@endphp
@if($rows !== [])
<section class="czb czb-logos">
    <div class="czb__inner">
        @if(!empty($s['title']))
            <p class="czb-logos__title">{{ $s['title'] }}</p>
        @endif
        <div class="czb-logos__row">
            @foreach($rows as $row)
                <span>{{ $row[0] }}</span>
            @endforeach
        </div>
    </div>
</section>
@endif
