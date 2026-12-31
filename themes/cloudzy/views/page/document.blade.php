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
        $sectionVisibility = in_array(($section['visibility'] ?? 'all'), ['all', 'desktop', 'tablet', 'mobile'], true) ? (string) $section['visibility'] : 'all';
        $innerWidth = in_array((string) ($section['inner_width'] ?? 'theme'), ['theme', '720', '960', '1120', '1280', 'full'], true) ? (string) $section['inner_width'] : 'theme';
        $bgImage = (string) ($section['bg_image'] ?? '');
        $bgImageUrl = '';
        if ($bgImage !== '') {
            if (preg_match('#^https?://#i', $bgImage) === 1) {
                $bgImageUrl = $bgImage;
            } elseif (class_exists(\Modules\Addons\CloudzyStudio\Support\Branding::class)) {
                $bgImageUrl = \Modules\Addons\CloudzyStudio\Support\Branding::assetUrl($bgImage);
            }
        }
        $bgFit = in_array(($section['bg_fit'] ?? 'cover'), ['cover', 'contain'], true) ? $section['bg_fit'] : 'cover';
        $bgOverlay = in_array(($section['overlay'] ?? 'none'), ['none', 'light', 'medium', 'dark'], true) ? $section['overlay'] : 'none';
        $columns = $section['columns'] ?? [];
        $columnCount = max(1, count($columns));
        $defaultSpan = (int) floor(12 / $columnCount);
        $bgStyle = '';
        // The sanitizer normalises background colours through Palette, but the
        // view must not trust that alone: only a palette-valid hex paints.
        $bgHex = null;
        if (is_string($background) && $background !== '') {
            if (class_exists(\Modules\Addons\CloudzyStudio\Support\Palette::class)) {
                $bgHex = \Modules\Addons\CloudzyStudio\Support\Palette::normalize($background);
            } elseif (preg_match('/^#[0-9a-fA-F]{3,8}$/', $background) === 1) {
                $bgHex = $background;
            }
        }
        if ($bgHex !== null) {
            $bgStyle = 'background:'.$bgHex.';';
            $bgClass = '';
        }
    @endphp
    <section class="czw-section czw-page-section {{ $bgClass }} {{ $padClass }} {{ $sectionClass }} {{ $sectionVisibility !== 'all' ? 'czw-visibility--'.$sectionVisibility : '' }} {{ $bgImageUrl !== '' ? 'czw-section--has-background-image' : '' }} {{ $czStyleClasses($sectionStyle) }} @if($sectionDecor !== 'none') czw-decor czw-decor--{{ $sectionDecor }} @endif @if($sectionOverlap) czw-section--overlap @endif @if($czEdit) czw-edit-section @endif"
             style="{{ $bgStyle }}{{ $czStyleVars($sectionStyle) }}"
             data-cz-section="{{ $sectionId }}"
             data-czw-visibility="{{ $sectionVisibility }}"
             @if($sectionMotion !== 'none') data-czw-motion="{{ $sectionMotion }}" @endif
             @if(!empty($section['anchor'])) id="{{ $section['anchor'] }}" @endif
             @if($czEdit) data-cz-section-id="{{ $sectionId }}" @endif>
        @if($bgImageUrl !== '')
            <div class="czw-section__background" aria-hidden="true">
                <img src="{{ $bgImageUrl }}" alt="" loading="lazy" style="object-fit:{{ $bgFit }};">
                @if($bgOverlay !== 'none')<span class="czw-section__overlay czw-section__overlay--{{ $bgOverlay }}"></span>@endif
            </div>
        @endif
        <div class="czw-container {{ $innerWidth !== 'theme' ? 'czw-container--width-'.$innerWidth : '' }}">
            <div class="czw-page-grid" data-cz-grid>
                @foreach($columns as $cIndex => $column)
                    @php
                        $span = (int) ($column['width'] ?? $defaultSpan);
                        $span = max(1, min(12, $span));
                        $columnStyle = is_array($column['style'] ?? null) ? $column['style'] : [];
                    @endphp
                    <div class="czw-page-col {{ $czStyleClasses($columnStyle) }}" style="--cz-span: {{ $span }};{{ $czStyleVars($columnStyle) }}"
                         data-cz-col-index="{{ $cIndex }}"
                         data-cz-col-span="{{ $span }}"
                         @if($czEdit) data-cz-col-id="{{ $sectionId }}-c{{ $cIndex }}" @endif>
                        @foreach(($column['widgets'] ?? []) as $wIndex => $widget)
                            @php
                                $widgetStyle = is_array($widget['style'] ?? null) ? $widget['style'] : [];
                                $widgetType = (string) ($widget['type'] ?? '');
                                $widgetMotion = (string) ($widget['motion'] ?? 'none');
                                $widgetVisibility = in_array(($widget['visibility'] ?? 'all'), ['all', 'desktop', 'tablet', 'mobile'], true) ? (string) $widget['visibility'] : 'all';
                                $widgetClass = trim((string) ($widget['class'] ?? ''));
                            @endphp
                            <div class="czw-widget czw-widget--{{ $widgetType }} {{ $widgetClass }} {{ $widgetVisibility !== 'all' ? 'czw-visibility--'.$widgetVisibility : '' }} {{ $czStyleClasses($widgetStyle) }} @if($czEdit) czw-edit-widget @endif"
                                 style="{{ $czStyleVars($widgetStyle) }}"
                                 data-czw-visibility="{{ $widgetVisibility }}"
                                 @if($widget['anchor'] ?? '') id="{{ $widget['anchor'] }}" @endif
                                 @if($widgetMotion !== 'none') data-czw-motion="{{ $widgetMotion }}" @endif
                                 @if($czEdit) data-cz-widget-id="{{ $widget['id'] ?? '' }}" data-cz-widget-type="{{ $widgetType }}" data-cz-widget-index="{{ $wIndex }}" @endif>
                                @if($czEdit)
                                    <div class="czw-edit-widget-bar czw-edit-chrome">
                                        <span class="czw-edit-widget-bar__label">{{ ucfirst(str_replace('-', ' ', $widgetType)) }}</span>
                                        <button type="button" data-cz-widget-dup title="Duplicate widget">⧉</button>
                                        <button type="button" data-cz-widget-del title="Delete widget">✕</button>
                                    </div>
                                @endif
                                @include('page.widget', ['widget' => $widget, 'czEdit' => $czEdit])
                            </div>
                        @endforeach
                        @if($czEdit)
                            <div class="czw-edit-drop czw-edit-chrome" data-cz-dropzone>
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
            <div class="czw-edit-section-bar czw-edit-chrome">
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
    <div class="czw-edit-add-section czw-edit-chrome" data-cz-add-section>
        <button type="button" data-cz-add-section-btn>+ Add section</button>
    </div>
@endif
