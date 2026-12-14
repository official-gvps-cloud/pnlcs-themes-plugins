@extends('cloudzy::admin.layout', ['heading' => 'Brand', 'subheading' => 'Name, mark, logo and the image or note in the context column.'])

@section('cloudzy')
@if(session('success'))
    <div class="cza-note" style="margin-bottom:14px;">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('cloudzy.admin.branding.update') }}" enctype="multipart/form-data">
    @csrf
    <div class="cz-grid cz-grid--2" style="align-items:start;">
        <section class="cz-card">
            <div class="cz-card__head">
                <div><h2>Identity</h2><p>Shown at the top of the client sidebar. Leave a field empty to use PNLCS's own value.</p></div>
            </div>
            <div class="cz-card__body">
                <div class="cza-field" style="margin-bottom:14px;">
                    <label for="brand-name">Brand name</label>
                    <input id="brand-name" type="text" name="name" maxlength="80" value="{{ old('name', $branding['name']) }}" placeholder="{{ $defaultName ?: 'Your company' }}" autocomplete="organization">
                    @error('name') <span class="cza-hint" style="color:var(--cza-danger);">{{ $message }}</span> @enderror
                </div>

                <div class="cza-field" style="margin-bottom:14px;">
                    <label for="brand-tagline">Tagline</label>
                    <input id="brand-tagline" type="text" name="tagline" maxlength="120" value="{{ old('tagline', $branding['tagline']) }}" placeholder="Stratosphere">
                    <span class="cza-hint">The small line under the brand name. Clear it to hide the line.</span>
                    @error('tagline') <span class="cza-hint" style="color:var(--cza-danger);">{{ $message }}</span> @enderror
                </div>

                <div class="cza-field" style="margin-bottom:14px;">
                    <label for="brand-mark">Mark <span style="font-weight:400;color:var(--cza-muted);">(1–2 characters, used when no logo is uploaded)</span></label>
                    <input id="brand-mark" type="text" name="mark" maxlength="2" value="{{ old('mark', $branding['mark']) }}" placeholder="{{ mb_substr($defaultName ?: 'C', 0, 1) }}" autocomplete="off">
                    @error('mark') <span class="cza-hint" style="color:var(--cza-danger);">{{ $message }}</span> @enderror
                </div>

                <div class="cza-field">
                    <label for="brand-logo">Logo</label>
                    @if($logoUrl !== '')
                        <div style="display:flex;align-items:center;gap:14px;padding:10px;border:1px solid var(--cza-line);border-radius:8px;background:var(--cza-surface);margin-bottom:8px;">
                            <img src="{{ $logoUrl }}" alt="Current logo" style="max-height:40px;max-width:180px;">
                            <label class="cza-row" style="font-weight:600;text-transform:none;">
                                <input type="checkbox" name="remove_logo" value="1">
                                Remove logo
                            </label>
                        </div>
                    @endif
                    <input id="brand-logo" type="file" name="logo" accept="image/png,image/jpeg,image/webp">
                    <span class="cza-hint">PNG, JPG or WebP, up to 2 MB. Replaces the current logo.</span>
                    @error('logo') <span class="cza-hint" style="color:var(--cza-danger);">{{ $message }}</span> @enderror
                </div>
            </div>
        </section>

        <section class="cz-card">
            <div class="cz-card__head">
                <div><h2>Context column</h2><p>The secondary column in dual mode: an optional image and a short note.</p></div>
            </div>
            <div class="cz-card__body">
                <div class="cza-field" style="margin-bottom:14px;">
                    <label for="brand-context-image">Context image</label>
                    @if($contextImageUrl !== '')
                        <div style="display:flex;align-items:center;gap:14px;padding:10px;border:1px solid var(--cza-line);border-radius:8px;background:var(--cza-surface);margin-bottom:8px;">
                            <img src="{{ $contextImageUrl }}" alt="Current context image" style="max-height:90px;max-width:220px;border-radius:6px;">
                            <label class="cza-row" style="font-weight:600;text-transform:none;">
                                <input type="checkbox" name="remove_context_image" value="1">
                                Remove image
                            </label>
                        </div>
                    @endif
                    <input id="brand-context-image" type="file" name="context_image" accept="image/png,image/jpeg,image/webp">
                    <span class="cza-hint">PNG, JPG or WebP, up to 2 MB. Shown above the context note.</span>
                    @error('context_image') <span class="cza-hint" style="color:var(--cza-danger);">{{ $message }}</span> @enderror
                </div>

                <div class="cza-field">
                    <label for="brand-context-note">Context note</label>
                    <textarea id="brand-context-note" name="context_note" rows="4" maxlength="200" placeholder="A short line about support or this section.">{{ old('context_note', $branding['context_note']) }}</textarea>
                    <span class="cza-hint">Up to 200 characters. Leave empty to show the usual support and contact line.</span>
                    @error('context_note') <span class="cza-hint" style="color:var(--cza-danger);">{{ $message }}</span> @enderror
                </div>
            </div>
        </section>
    </div>

    <div class="cza-sticky-actions" style="margin-top:16px;">
        <button class="btn btn-primary btn-sm" type="submit">Save branding</button>
        <span class="cza-hint">Used by the Cloudzy client sidebar and context column. The public site keeps its own header.</span>
    </div>
</form>
@endsection
