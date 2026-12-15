@extends('cloudzy-studio::admin.layout')

@section('studio')
@php($activeTab = 'website')

<div class="cza-grid" style="grid-template-columns: minmax(320px, 460px) minmax(0, 1fr); align-items: start;">
    <div>
        <div class="cza-card cza-card--flush">
            <div class="cza-card__head">
                <div>
                    <h2 class="cza-card__title">Homepage sections</h2>
                    <p class="cza-card__hint">Order and visibility for the public homepage. This is the same data PNLCS's own Homepage Builder edits.</p>
                </div>
            </div>
            <div data-cz-sections-list>
                @forelse($sections as $section)
                <div class="cza-section-row {{ $section->is_enabled ? '' : 'is-disabled' }}" data-cz-section-row data-slug="{{ $section->slug }}">
                    <button type="button" class="cza-section-row__drag" data-cz-drag title="Drag to reorder" aria-label="Reorder {{ $section->title }}">⋮⋮</button>
                    <span class="cza-section-row__name">{{ $section->title }}</span>
                    <span class="cza-section-row__slug">{{ $section->slug }}</span>
                    <span class="cza-section-row__spacer"></span>
                    @if(isset($extraSections[$section->slug]))
                    <form method="POST" action="{{ route('cloudzy.admin.website.sections.destroy', ['slug' => $section->slug]) }}" data-cz-confirm="Remove this section from the homepage?">
                        @csrf
                        <button type="submit" class="cza-btn cza-btn--danger cza-btn--sm" title="Remove section">Remove</button>
                    </form>
                    @endif
                    <label class="cza-toggle" title="Show on the homepage">
                        <input type="checkbox" data-cz-section-enable @checked($section->is_enabled) aria-label="Enable {{ $section->title }}">
                        <i></i>
                    </label>
                    <button type="button" class="cza-btn cza-btn--ghost cza-btn--sm" data-cz-section-edit data-slug="{{ $section->slug }}" data-title="{{ $section->title }}">Edit</button>
                </div>
                @empty
                <div class="cza-section-row"><span class="cza-note">No sections found. PNLCS seeds them on install.</span></div>
                @endforelse
            </div>
        </div>

        <div class="cza-card" style="margin-top:16px;">
            <div class="cza-card__head">
                <div>
                    <h2 class="cza-card__title">Add a Cloudzy section</h2>
                    <p class="cza-card__hint">Extra section types this theme provides beyond PNLCS's own.</p>
                </div>
            </div>
            <div class="cza-card__body">
                <form method="POST" action="{{ route('cloudzy.admin.website.sections.store') }}" class="cza-row">
                    @csrf
                    <select name="slug" aria-label="Section type" style="flex:1 1 auto;">
                        @foreach($extraSections as $slug => $label)
                        <option value="{{ $slug }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="cza-btn">Add</button>
                </form>
                <p class="cza-note">Core sections (hero, plans, testimonials, …) come seeded from PNLCS and can be hidden but not removed here.</p>
            </div>
        </div>

        <div class="cza-card" style="margin-top:16px;">
            <div class="cza-card__head">
                <div>
                    <h2 class="cza-card__title">New in Cloudzy 1.0</h2>
                </div>
            </div>
            <div class="cza-card__body">
                <p class="cza-note">Every section view is rebuilt in the theme, reading the same content keys PNLCS's own Homepage Builder writes — your existing texts, prices and TLDs keep working, now on the new clean design.</p>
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
    </div>
</div>

{{-- Section content editor: fields arrive from the content endpoint. --}}
<template id="cza-content-template">
    <div class="cza-card" data-cz-content-card style="margin-top:16px;">
        <div class="cza-card__head">
            <div>
                <h2 class="cza-card__title" data-cz-content-title>Section</h2>
                <p class="cza-card__hint">Content keys are the ones the section view reads. Type "html" values may carry light inline markup.</p>
            </div>
            <div class="cza-row">
                <button type="button" class="cza-btn cza-btn--ghost cza-btn--sm" data-cz-content-add>Add field</button>
                <button type="button" class="cza-btn cza-btn--sm" data-cz-content-save>Save content</button>
                <button type="button" class="cza-btn cza-btn--ghost cza-btn--sm" data-cz-content-close>Close</button>
            </div>
        </div>
        <div class="cza-card__body" data-cz-content-fields>
            <div class="cza-content-row" data-cz-content-row>
                <input type="text" placeholder="key" data-cz-content-key>
                <textarea rows="2" placeholder="value" data-cz-content-value></textarea>
                <select data-cz-content-type aria-label="Value type">
                    <option value="text">text</option>
                    <option value="html">html</option>
                    <option value="json">json</option>
                </select>
            </div>
        </div>
    </div>
</template>

<div data-cz-content-mount></div>
@endsection

@push('scripts')
    <script src="{{ route('cloudzy.asset', ['asset' => 'builder.js']) }}?v={{ \Modules\Addons\CloudzyStudio\CloudzyStudioModule::VERSION }}" defer></script>
@endpush
