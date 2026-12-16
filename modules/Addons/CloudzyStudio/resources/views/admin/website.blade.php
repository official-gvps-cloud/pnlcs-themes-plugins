@extends('cloudzy-studio::admin.layout')

@section('studio')
@php
    $activeTab = 'website';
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
     data-draft-url="{{ route('cloudzy.admin.website.draft') }}"
     data-upload-url="{{ route('cloudzy.admin.website.upload') }}"
     data-seeded="{{ $seeded ? '1' : '0' }}">
    <script type="application/json" id="cza-page-document">{!! $pageJson !!}</script>

    <div class="cza-toolbar">
        <button type="button" class="cza-btn cza-btn--sm" data-cz-add-section>Add section</button>
        <button type="button" class="cza-btn cza-btn--ghost cza-btn--sm" data-cz-undo title="Undo (Ctrl+Z)">Undo</button>
        <button type="button" class="cza-btn cza-btn--ghost cza-btn--sm" data-cz-redo title="Redo (Ctrl+Shift+Z)">Redo</button>
        <span class="cza-toolbar__sep" aria-hidden="true"></span>
        <div class="cza-seg" data-cz-device-toggle role="group" aria-label="Canvas width">
            <button type="button" data-cz-device="desktop" class="is-active">Desktop</button>
            <button type="button" data-cz-device="tablet">Tablet</button>
            <button type="button" data-cz-device="mobile">Mobile</button>
        </div>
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
        <button type="button" class="cza-btn cza-btn--ghost cza-btn--sm" data-cz-seed>Re-seed from PNLCS</button>
        <button type="button" class="cza-btn cza-btn--ghost cza-btn--sm" data-cz-reset data-cz-confirm="Clear the freeform page and return to PNLCS homepage sections?">Reset</button>
        <button type="button" class="cza-btn cza-btn--sm" data-cz-save>Save homepage</button>
    </div>

    @if($seeded)
        <div class="cza-flash" data-cz-seed-banner>This is a draft taken from your enabled homepage sections. Save to switch the public homepage onto it; Reset discards the draft.</div>
    @endif
    <div class="cza-flash cza-flash--error" data-cz-page-error hidden></div>

    <div class="cza-builder">
        {{-- Left: palette + structure tree --}}
        <aside class="cza-builder__side">
            <div class="cza-card cza-card--flush">
                <div class="cza-card__head">
                    <div>
                        <h2 class="cza-card__title">Widgets</h2>
                        <p class="cza-card__hint">Drag onto the canvas, or click to add into the selected column.</p>
                    </div>
                </div>
                <div class="cza-card__body">
                    <div class="cza-widget-palette">
                        @foreach($widgetLabels as $type => $label)
                            <button type="button" class="cza-btn cza-btn--ghost cza-btn--sm" draggable="true" data-cz-palette="{{ $type }}" data-cz-add-widget="{{ $type }}">{{ $label }}</button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="cza-card cza-card--flush" style="margin-top:14px;">
                <div class="cza-card__head">
                    <div>
                        <h2 class="cza-card__title">Structure</h2>
                        <p class="cza-card__hint">Click any row to select it on the canvas.</p>
                    </div>
                </div>
                <div data-cz-outline class="cza-outline"></div>
            </div>
        </aside>

        {{-- Center: live canvas (iframe of the real page document, edit mode) --}}
        <div class="cza-builder__canvas">
            <div class="cza-canvas-frame" data-cz-canvas-wrap data-device="desktop">
                <iframe src="about:blank" title="Website canvas" data-cz-canvas-frame
                        referrerpolicy="same-origin"></iframe>
            </div>
            <p class="cza-note" style="margin-top:8px;">
                The canvas renders the real page document. Drag widgets or sections on the canvas, edit text in place, then Save to publish.
            </p>
        </div>

        {{-- Right: inspector for the selection --}}
        <aside class="cza-builder__inspector">
            <div class="cza-card" data-cz-inspector>
                <div class="cza-card__head">
                    <div>
                        <h2 class="cza-card__title" data-cz-inspector-title>Select something</h2>
                        <p class="cza-card__hint" data-cz-inspector-hint>Click a section, column or widget on the canvas or in the structure tree.</p>
                    </div>
                </div>
                <div class="cza-card__body" data-cz-inspector-fields></div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ route('cloudzy.asset', ['asset' => 'page-builder.js']) }}?v={{ \Modules\Addons\CloudzyStudio\CloudzyStudioModule::VERSION }}" defer></script>
@endpush
