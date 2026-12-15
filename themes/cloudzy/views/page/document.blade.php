{{-- Renders a Cloudzy Studio freeform page document.
     Expects $czPage (sanitised document), plus the usual welcome vars. --}}
@foreach($czPage['sections'] as $section)
    @php
        $layout = $section['layout'] ?? 'full';
        $padding = $section['padding'] ?? 'lg';
        $background = $section['background'] ?? 'default';
        $bgClass = match ($background) {
            'tinted' => 'czw-section--tinted',
            'dark' => 'czw-section--dark',
            'primary' => 'czw-section--primary',
            default => '',
        };
        $padClass = 'czw-page-pad--'.$padding;
        $gridClass = match ($layout) {
            'half' => 'czw-page-grid--2',
            'thirds' => 'czw-page-grid--3',
            'quarters' => 'czw-page-grid--4',
            default => 'czw-page-grid--1',
        };
        $bgStyle = '';
        if (is_string($background) && str_starts_with($background, '#')) {
            $bgStyle = 'background:'.$background.';';
            $bgClass = '';
        }
    @endphp
    <section class="czw-section czw-page-section {{ $bgClass }} {{ $padClass }}" style="{{ $bgStyle }}" data-cz-section="{{ $section['id'] ?? '' }}">
        <div class="czw-container">
            <div class="czw-page-grid {{ $gridClass }}">
                @foreach(($section['columns'] ?? []) as $column)
                    <div class="czw-page-col">
                        @foreach(($column['widgets'] ?? []) as $widget)
                            @include('page.widget', ['widget' => $widget])
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endforeach
