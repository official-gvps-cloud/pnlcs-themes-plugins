@php
    $s = $settings;
    $rows = \Modules\Addons\CloudzyStudio\Support\Blocks::rows($s['items'] ?? '', 2);
@endphp
<section class="czb czb-features">
    <div class="czb__inner">
        @if(!empty($s['title']))
            <h2 class="czb-title czb-title--center">{{ $s['title'] }}</h2>
        @endif
        @if(!empty($s['subtitle']))
            <p class="czb-sub czb-sub--center">{{ $s['subtitle'] }}</p>
        @endif
        @if($rows !== [])
            <div class="czb-grid czb-grid--2">
                @foreach($rows as $row)
                    <article class="czb-feature">
                        <span class="czb-feature__mark" aria-hidden="true"></span>
                        <h3>{{ $row[0] }}</h3>
                        @if($row[1] !== '')
                            <p>{{ $row[1] }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
