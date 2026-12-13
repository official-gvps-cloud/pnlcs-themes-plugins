@php
    $s = $settings;
    $rows = \Modules\Addons\CloudzyStudio\Support\Blocks::rows($s['items'] ?? '', 3);
@endphp
@if($rows !== [])
<section class="czb czb-testimonials">
    <div class="czb__inner">
        @if(!empty($s['title']))
            <h2 class="czb-title czb-title--center">{{ $s['title'] }}</h2>
        @endif
        <div class="czb-grid czb-grid--3">
            @foreach($rows as $row)
                <figure class="czb-quote">
                    <blockquote>{{ $row[0] }}</blockquote>
                    <figcaption>
                        @if($row[1] !== '')<strong>{{ $row[1] }}</strong>@endif
                        @if($row[2] !== '')<span>{{ $row[2] }}</span>@endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif
