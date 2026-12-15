@extends('cloudzy-studio::admin.layout')

@section('studio')
@php($activeTab = 'website')

@php
    $pageJson = json_encode($page, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP);
    $widgetLabels = [
        'heading' => 'Heading',
        'text' => 'Text',
        'button' => 'Button',
        'image' => 'Image',
        'spacer' => 'Spacer',
        'hero' => 'Hero',
        'features' => 'Features',
        'steps' => 'Steps',
        'faq' => 'FAQ',
        'cta' => 'Call to action',
        'domain-search' => 'Domain search',
        'hosting-plans' => 'Hosting plans',
        'html' => 'HTML',
    ];
@endphp

<div class="cza-page-builder"
     id="cza-page-builder"
     data-save-url="{{ route('cloudzy.admin.website.save') }}"
     data-reset-url="{{ route('cloudzy.admin.website.reset') }}"
     data-seed-url="{{ route('cloudzy.admin.website.seed') }}"
     data-upload-url="{{ route('cloudzy.admin.website.upload') }}"
     data-preview-url="{{ url('/') }}"
     data-seeded="{{ $seeded ? '1' : '0' }}">
    <script type="application/json" id="cza-page-document">{!! $pageJson !!}</script>

    <div class="cza-toolbar">
        <button type="button" class="cza-btn cza-btn--sm" data-cz-add-section>Add section</button>
        <button type="button" class="cza-btn cza-btn--ghost cza-btn--sm" data-cz-seed>Re-seed from PNLCS</button>
        <span class="cza-toolbar__spacer"></span>
        <span class="cza-note" data-cz-page-status>
            @if($seeded)
                Draft seeded from the current homepage — Save to publish.
            @elseif(!empty($page['sections']))
                Editing the freeform homepage.
            @else
                No freeform page yet — add a section or seed from PNLCS.
            @endif
        </span>
        <button type="button" class="cza-btn cza-btn--ghost cza-btn--sm" data-cz-reset data-cz-confirm="Clear the freeform page and return to PNLCS homepage sections?">Reset</button>
        <button type="button" class="cza-btn cza-btn--sm" data-cz-save>Save homepage</button>
    </div>

    @if($seeded)
        <div class="cza-flash" data-cz-seed-banner>This is a draft taken from your enabled homepage sections. Save to switch the public homepage onto it; Reset discards the draft.</div>
    @endif
    <div class="cza-flash cza-flash--error" data-cz-page-error hidden></div>

    <div class="cza-grid" style="grid-template-columns: minmax(340px, 440px) minmax(0, 1fr); align-items: start;">
        <div>
            <div class="cza-card cza-card--flush">
                <div class="cza-card__head">
                    <div>
                        <h2 class="cza-card__title">Page outline</h2>
                        <p class="cza-card__hint">Sections, columns and widgets. Drag rows to reorder.</p>
                    </div>
                </div>
                <div data-cz-outline class="cza-outline"></div>
            </div>

            <div class="cza-card" style="margin-top:16px;" data-cz-inspector hidden>
                <div class="cza-card__head">
                    <div>
                        <h2 class="cza-card__title" data-cz-inspector-title>Edit</h2>
                        <p class="cza-card__hint" data-cz-inspector-hint></p>
                    </div>
                </div>
                <div class="cza-card__body" data-cz-inspector-fields></div>
            </div>

            <div class="cza-card" style="margin-top:16px;">
                <div class="cza-card__head">
                    <div>
                        <h2 class="cza-card__title">Add widget</h2>
                        <p class="cza-card__hint">Adds into the selected column (or the first column of the selected section).</p>
                    </div>
                </div>
                <div class="cza-card__body">
                    <div class="cza-widget-palette">
                        @foreach($widgetLabels as $type => $label)
                            <button type="button" class="cza-btn cza-btn--ghost cza-btn--sm" data-cz-add-widget="{{ $type }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="cza-preview" data-cz-website-preview>
                <div class="cza-preview__bar">
                    <span class="cza-preview__url">{{ url('/') }}</span>
                    <span class="cza-pill">Live homepage</span>
                    <span class="cza-toolbar__spacer"></span>
                    <a href="{{ url('/') }}" target="_blank" rel="noopener" class="cza-btn cza-btn--ghost cza-btn--sm">Open in a tab</a>
                </div>
                <div class="cza-preview__frame">
                    <iframe src="{{ url('/') }}" title="Homepage preview" loading="lazy" referrerpolicy="same-origin" style="height:720px;"></iframe>
                </div>
            </div>
            <p class="cza-note" style="margin-top:10px;">The preview shows the published homepage. Save to refresh it with your latest edits.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ route('cloudzy.asset', ['asset' => 'page-builder.js']) }}?v={{ \Modules\Addons\CloudzyStudio\CloudzyStudioModule::VERSION }}" defer></script>
@endpush
