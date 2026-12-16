{{-- Renders a Cloudzy Studio freeform page document.
     Expects $czPage (sanitised document), plus the usual welcome vars.
     In edit mode ($czEdit) it also prints the data-cz-* hooks the Website
     builder's canvas script uses for selection, drag-and-drop and inline
     editing; the published page carries none of them. --}}
@php
    $czEdit = !empty($czEdit);
    // Style overrides arrive sanitized (Page::sanitizeStyle); these helpers
    // only map them onto fixed custom-property names / feature classes.
    $czStyleVars = function (array $style): string {
        return class_exists(\Modules\Addons\CloudzyStudio\Support\Page::class)
            ? \Modules\Addons\CloudzyStudio\Support\Page::styleVars($style)
            : '';
    };
    $czStyleClasses = function (array $style): string {
        return class_exists(\Modules\Addons\CloudzyStudio\Support\Page::class)
            ? \Modules\Addons\CloudzyStudio\Support\Page::styleClasses($style)
            : '';
    };
@endphp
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
        $sectionId = (string) ($section['id'] ?? '');
        $sectionClass = trim((string) ($section['class'] ?? ''));
        $sectionStyle = is_array($section['style'] ?? null) ? $section['style'] : [];
        $sectionMotion = (string) ($section['motion'] ?? 'none');
        $sectionDecor = (string) ($section['decor'] ?? 'none');
        $sectionOverlap = ! empty($section['overlap']);
        $columns = $section['columns'] ?? [];
        $columnCount = max(1, count($columns));
        $defaultSpan = (int) floor(12 / $columnCount);
        $bgStyle = '';
        if (is_string($background) && str_starts_with($background, '#')) {
            $bgStyle = 'background:'.$background.';';
            $bgClass = '';
        }
    @endphp
    <section class="czw-section czw-page-section {{ $bgClass }} {{ $padClass }} {{ $sectionClass }} {{ $czStyleClasses($sectionStyle) }} @if($sectionDecor !== 'none') czw-decor czw-decor--{{ $sectionDecor }} @endif @if($sectionOverlap) czw-section--overlap @endif @if($czEdit) czw-edit-section @endif"
             style="{{ $bgStyle }}{{ $czStyleVars($sectionStyle) }}"
             data-cz-section="{{ $sectionId }}"
             @if($sectionMotion !== 'none') data-czw-motion="{{ $sectionMotion }}" @endif
             @if(!empty($section['anchor'])) id="{{ $section['anchor'] }}" @endif
             @if($czEdit) data-cz-section-id="{{ $sectionId }}" @endif>
        <div class="czw-container">
            <div class="czw-page-grid" data-cz-grid>
                @foreach($columns as $cIndex => $column)
                    @php
                        $span = (int) ($column['width'] ?? $defaultSpan);
                        $span = max(1, min(12, $span));
                    @endphp
                    <div class="czw-page-col" style="--cz-span: {{ $span }};"
                         data-cz-col-index="{{ $cIndex }}"
                         data-cz-col-span="{{ $span }}"
                         @if($czEdit) data-cz-col-id="{{ $sectionId }}-c{{ $cIndex }}" @endif>
                        @foreach(($column['widgets'] ?? []) as $wIndex => $widget)
                            @php
                                $widgetStyle = is_array($widget['style'] ?? null) ? $widget['style'] : [];
                                $widgetType = (string) ($widget['type'] ?? '');
                                $widgetMotion = (string) ($widget['motion'] ?? 'none');
                            @endphp
                            <div class="czw-widget czw-widget--{{ $widgetType }} {{ $czStyleClasses($widgetStyle) }} @if($czEdit) czw-edit-widget @endif"
                                 style="{{ $czStyleVars($widgetStyle) }}"
                                 @if($widgetMotion !== 'none') data-czw-motion="{{ $widgetMotion }}" @endif
                                 @if($czEdit) data-cz-widget-id="{{ $widget['id'] ?? '' }}" data-cz-widget-type="{{ $widgetType }}" data-cz-widget-index="{{ $wIndex }}" @endif>
                                @if($czEdit)
                                    <div class="czw-edit-widget-bar">
                                        <span class="czw-edit-widget-bar__label">{{ ucfirst(str_replace('-', ' ', $widgetType)) }}</span>
                                        <button type="button" data-cz-widget-dup title="Duplicate widget">⧉</button>
                                        <button type="button" data-cz-widget-del title="Delete widget">✕</button>
                                    </div>
                                @endif
                                @include('page.widget', ['widget' => $widget, 'czEdit' => $czEdit])
                            </div>
                        @endforeach
                        @if($czEdit)
                            <div class="czw-edit-drop" data-cz-dropzone>
                                <span>Drop a widget here</span>
                            </div>
                            @if($cIndex < $columnCount - 1)
                                <div class="czw-edit-resizer" data-cz-resize="{{ $cIndex }}" title="Drag to resize columns" aria-hidden="true"></div>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        @if($czEdit)
            <div class="czw-edit-section-bar">
                <span class="czw-edit-section-bar__label">Section {{ $loop->iteration }}</span>
                <button type="button" data-cz-section-move="up" title="Move section up">↑</button>
                <button type="button" data-cz-section-move="down" title="Move section down">↓</button>
                <button type="button" data-cz-section-dup title="Duplicate section">⧉</button>
                <button type="button" data-cz-section-del title="Delete section">✕</button>
            </div>
        @endif
    </section>
@endforeach
@if($czEdit)
    <div class="czw-edit-add-section" data-cz-add-section>
        <button type="button" data-cz-add-section-btn>+ Add section</button>
    </div>
@endif
