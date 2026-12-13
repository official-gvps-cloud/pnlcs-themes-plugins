@php
    $s = $settings;
    $rows = \Modules\Addons\CloudzyStudio\Support\Blocks::rows($s['items'] ?? '', 2);
@endphp
@if($rows !== [])
<section class="czb czb-infra">
    <div class="czb__inner">
        @if(!empty($s['title']))
            <h2 class="czb-title czb-title--center">{{ $s['title'] }}</h2>
        @endif
        @if(!empty($s['subtitle']))
            <p class="czb-sub czb-sub--center">{{ $s['subtitle'] }}</p>
        @endif
        <div class="czb-grid czb-grid--2">
            @foreach($rows as $row)
                <article class="czb-infra__card">
                    <span class="czb-infra__dot" aria-hidden="true"></span>
                    <h3>{{ $row[0] }}</h3>
                    @if($row[1] !== '')<p>{{ $row[1] }}</p>@endif
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
