@extends('cloudzy::admin.layout', ['heading' => $entry['label'], 'subheading' => $entry['description']])

@section('cloudzy')
@php
    $sections = is_array($setting?->sections) ? $setting->sections : [];
    $pageLayout = is_array($setting?->layout) ? $setting->layout : [];
    $pageSeo = is_array($setting?->seo) ? $setting->seo : [];
    $allowedTypes = $entry['blocks'] === 'full'
        ? array_keys($blocks)
        : ($entry['blocks'] === 'promo' ? $promoTypes : []);
@endphp

<form method="POST" action="{{ route('cloudzy.admin.pages.update', $entry['key']) }}" id="cza-page-form">
    @csrf
    <div class="cz-grid" style="grid-template-columns:minmax(0,1fr) 340px;align-items:start;">
        <div style="min-width:0;">
            <section class="cz-card" style="margin-bottom:16px;">
                <div class="cz-card__head">
                    <div>
                        <h2>Sections</h2>
                        <p>
                            @if($entry['blocks'] === 'full')
                                Structured blocks with plain-text fields. Nothing you type here is executed as HTML.
                            @elseif($entry['blocks'] === 'promo')
                                This is a transactional page: only promo, text and CTA blocks are kept. Forms, tables and ticket flows stay PNLCS's.
                            @else
                                This page is design and layout only. PNLCS owns its forms and content.
                            @endif
                        </p>
                    </div>
                    <span class="cza-pill">{{ count($sections) }} block{{ count($sections) === 1 ? '' : 's' }}</span>
                </div>
                <div class="cz-card__body">
                    @if($allowedTypes !== [])
                        <div id="cza-blocks" class="cz-grid" style="gap:10px;">
                            @forelse($sections as $index => $section)
                                @php
                                    $type = $section['type'] ?? '';
                                    if (! isset($blocks[$type])) { continue; }
                                @endphp
                                <fieldset class="cza-block" data-enabled="{{ !empty($section['enabled']) ? 1 : 0 }}">
                                    <div class="cza-block__head">
                                        <div class="cza-block__type">{{ $blocks[$type]['label'] }} <span>{{ $type }}</span></div>
                                        <label class="cza-row" style="font-size:11.5px;font-weight:600;margin:0;">
                                            <input type="hidden" name="sections[{{ $index }}][enabled]" value="0">
                                            <input type="checkbox" name="sections[{{ $index }}][enabled]" value="1" @checked(!empty($section['enabled']))> Enabled
                                        </label>
                                        <div class="cza-block__tools">
                                            <button type="button" data-move="up" title="Move up" aria-label="Move up">↑</button>
                                            <button type="button" data-move="down" title="Move down" aria-label="Move down">↓</button>
                                            <button type="button" class="danger" data-remove title="Remove" aria-label="Remove">×</button>
                                        </div>
                                    </div>
                                    <input type="hidden" name="sections[{{ $index }}][id]" value="{{ $section['id'] ?? '' }}">
                                    <input type="hidden" name="sections[{{ $index }}][type]" value="{{ $type }}">
                                    <div class="cza-block__body">
                                        @foreach($blocks[$type]['fields'] as $name => $field)
                                            @include('cloudzy::admin.partials.block-field', [
                                                'index' => $index,
                                                'name' => $name,
                                                'field' => $field,
                                                'value' => $section['settings'][$name] ?? ($field['default'] ?? ''),
                                            ])
                                        @endforeach
                                    </div>
                                </fieldset>
                            @empty
                                <div class="cza-empty">
                                    <strong>No sections yet</strong>
                                    Add one below, or leave the page to the theme's own design.
                                </div>
                            @endforelse
                        </div>

                        <div class="cza-add-block" style="margin-top:13px;">
                            <select id="cza-add-type" aria-label="Section type">
                                @foreach($allowedTypes as $type)
                                    <option value="{{ $type }}">{{ $blocks[$type]['label'] }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-default btn-sm" id="cza-add">Add section</button>
                        </div>

                        @foreach($allowedTypes as $type)
                            <template data-block-template="{{ $type }}">
                                <fieldset class="cza-block" data-enabled="1">
                                    <div class="cza-block__head">
                                        <div class="cza-block__type">{{ $blocks[$type]['label'] }} <span>{{ $type }}</span></div>
                                        <label class="cza-row" style="font-size:11.5px;font-weight:600;margin:0;">
                                            <input type="hidden" name="sections[__INDEX__][enabled]" value="0">
                                            <input type="checkbox" name="sections[__INDEX__][enabled]" value="1" checked> Enabled
                                        </label>
                                        <div class="cza-block__tools">
                                            <button type="button" data-move="up" title="Move up" aria-label="Move up">↑</button>
                                            <button type="button" data-move="down" title="Move down" aria-label="Move down">↓</button>
                                            <button type="button" class="danger" data-remove title="Remove" aria-label="Remove">×</button>
                                        </div>
                                    </div>
                                    <input type="hidden" name="sections[__INDEX__][id]" value="">
                                    <input type="hidden" name="sections[__INDEX__][type]" value="{{ $type }}">
                                    <div class="cza-block__body">
                                        @foreach($blocks[$type]['fields'] as $name => $field)
                                            @include('cloudzy::admin.partials.block-field', [
                                                'index' => '__INDEX__',
                                                'name' => $name,
                                                'field' => $field,
                                                'value' => $field['default'] ?? '',
                                            ])
                                        @endforeach
                                    </div>
                                </fieldset>
                            </template>
                        @endforeach
                    @else
                        <div class="cza-note">
                            <strong>Design-only page.</strong> Choose a Look, palette and layout on the right. The page itself is rendered by PNLCS, so its forms and content are left alone.
                        </div>
                    @endif
                </div>
            </section>

            <div class="cza-sticky-actions">
                <button class="btn btn-primary btn-sm" type="submit" name="status" value="published">Publish</button>
                <button class="btn btn-default btn-sm" type="submit" name="status" value="draft">Save draft</button>
                <span class="cza-spacer"></span>
                <a class="btn btn-default btn-sm" href="{{ route('cloudzy.admin.pages.preview', $entry['key']) }}">Preview</a>
                <a class="btn btn-default btn-sm" href="{{ route('cloudzy.admin.pages.revisions', $entry['key']) }}">Revisions</a>
                <button class="btn btn-default btn-sm" type="submit" form="cza-page-reset">Reset</button>
            </div>
        </div>

        <aside class="cz-grid" style="gap:14px;">
            <section class="cz-card">
                <div class="cz-card__head"><h2>Design</h2></div>
                <div class="cz-card__body cz-grid" style="gap:12px;">
                    <div class="cza-field">
                        <label for="page-design">Look</label>
                        <select id="page-design" name="design">
                            <option value="">Inherit the global look</option>
                            @foreach($presets as $key => $preset)
                                <option value="{{ $key }}" @selected(($setting?->design ?? '') === $key)>{{ $preset['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="cza-field">
                        <label for="page-palette">Palette override</label>
                        <select id="page-palette" name="palette">
                            <option value="">No override</option>
                            @foreach($presets as $key => $preset)
                                <option value="{{ $key }}" @selected(($setting?->palette ?? '') === $key)>{{ $preset['name'] }}</option>
                            @endforeach
                        </select>
                        <div class="cza-hint">Applied after the Look, so you can keep a layout and change its colors.</div>
                    </div>
                </div>
            </section>

            <section class="cz-card">
                <div class="cz-card__head"><h2>Layout override</h2></div>
                <div class="cz-card__body cz-grid" style="gap:12px;">
                    <div class="cza-field">
                        <label for="page-sidebar">Sidebar</label>
                        <select id="page-sidebar" name="layout[sidebar_mode]">
                            <option value="">Inherit</option>
                            <option value="single" @selected(($pageLayout['sidebar_mode'] ?? '') === 'single')>Single</option>
                            <option value="dual" @selected(($pageLayout['sidebar_mode'] ?? '') === 'dual')>Dual</option>
                            <option value="collapsed" @selected(($pageLayout['sidebar_mode'] ?? '') === 'collapsed')>Rail</option>
                        </select>
                    </div>
                    <div class="cza-field">
                        <label for="page-density">Density</label>
                        <select id="page-density" name="layout[density]">
                            <option value="">Inherit</option>
                            <option value="comfortable" @selected(($pageLayout['density'] ?? '') === 'comfortable')>Comfortable</option>
                            <option value="compact" @selected(($pageLayout['density'] ?? '') === 'compact')>Compact</option>
                        </select>
                    </div>
                    <div class="cza-field">
                        <label for="page-content-width">Content width</label>
                        <select id="page-content-width" name="layout[content_width]">
                            <option value="">Inherit</option>
                            <option value="fluid" @selected(($pageLayout['content_width'] ?? '') === 'fluid')>Fluid</option>
                            <option value="boxed" @selected(($pageLayout['content_width'] ?? '') === 'boxed')>Boxed</option>
                        </select>
                    </div>
                </div>
            </section>

            <section class="cz-card">
                <div class="cz-card__head"><h2>SEO</h2></div>
                <div class="cz-card__body cz-grid" style="gap:12px;">
                    <div class="cza-field">
                        <label for="page-seo-title">Title</label>
                        <input id="page-seo-title" type="text" name="seo[title]" maxlength="160" value="{{ $pageSeo['title'] ?? '' }}">
                    </div>
                    <div class="cza-field">
                        <label for="page-seo-description">Description</label>
                        <textarea id="page-seo-description" name="seo[description]" maxlength="300" rows="3">{{ $pageSeo['description'] ?? '' }}</textarea>
                    </div>
                    <div class="cza-field">
                        <label for="page-seo-image">Social image URL</label>
                        <input id="page-seo-image" type="text" name="seo[image]" maxlength="500" value="{{ $pageSeo['image'] ?? '' }}">
                    </div>
                </div>
            </section>

            <section class="cz-card">
                <div class="cz-card__body">
                    <div class="cza-row" style="justify-content:space-between;">
                        <span class="cza-hint">Status</span>
                        <span class="cza-pill {{ ($setting?->status ?? '') === 'published' ? 'cza-pill--on' : 'cza-pill--warn' }}">{{ $setting?->status ?? 'not saved' }}</span>
                    </div>
                    <div class="cza-hint" style="margin-top:8px;">Route patterns: <code>{{ implode(', ', $entry['match']) }}</code></div>
                </div>
            </section>
        </aside>
    </div>
</form>

<form id="cza-page-reset" method="POST" action="{{ route('cloudzy.admin.pages.reset', $entry['key']) }}" onsubmit="return confirm('Reset this page to the theme default?');">
    @csrf
</form>

<script src="{{ url('cloudzy-studio/assets/admin.js') }}" defer></script>
@endsection
