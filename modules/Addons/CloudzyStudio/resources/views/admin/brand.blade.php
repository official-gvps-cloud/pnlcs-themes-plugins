@extends('cloudzy-studio::admin.layout')

@section('studio')
@php($activeTab = 'brand')

<form method="POST" action="{{ route('cloudzy.admin.brand.update') }}" enctype="multipart/form-data" style="max-width:640px;">
    @csrf
    <div class="cza-card">
        <div class="cza-card__head">
            <div>
                <h2 class="cza-card__title">Brand identity</h2>
                <p class="cza-card__hint">Every field is optional — empty fields fall back to PNLCS's own company name and logo.</p>
            </div>
        </div>
        <div class="cza-card__body">
            <div class="cza-field">
                <label for="cz-brand-name">Brand name</label>
                <input type="text" name="name" id="cz-brand-name" value="{{ old('name', $branding['name']) }}" maxlength="80" placeholder="{{ $defaultName }}">
                <span class="cza-hint">Shown in the sidebar, the topbar navbar and the browser title.</span>
            </div>
            <div class="cza-grid cza-grid--2">
                <div class="cza-field">
                    <label for="cz-brand-mark">Brand mark</label>
                    <input type="text" name="mark" id="cz-brand-mark" value="{{ old('mark', $branding['mark']) }}" maxlength="2" placeholder="{{ mb_substr($defaultName, 0, 1) }}">
                    <span class="cza-hint">One or two letters. Empty = first letter of the brand name.</span>
                </div>
                <div class="cza-field">
                    <label for="cz-brand-tagline">Tagline</label>
                    <input type="text" name="tagline" id="cz-brand-tagline" value="{{ old('tagline', $branding['tagline']) }}" maxlength="120" placeholder="Optional">
                    <span class="cza-hint">Small text beside the brand name.</span>
                </div>
            </div>
            <div class="cza-field">
                <label for="cz-brand-logo">Logo</label>
                <div class="cza-upload">
                    <span class="cza-upload__preview">
                        @if($branding['logo_url'] !== '')
                        <img src="{{ $branding['logo_url'] }}" alt="Current logo">
                        @else
                        <span class="cza-note">none</span>
                        @endif
                    </span>
                    <div style="flex:1 1 auto;">
                        <input type="file" name="logo" id="cz-brand-logo" accept=".png,.jpg,.jpeg,.webp">
                        <span class="cza-hint">PNG, JPG or WebP up to 2 MB. Replaces the brand mark when set.</span>
                    </div>
                </div>
            </div>
            @if($branding['logo_url'] !== '')
            <label class="cza-check">
                <input type="hidden" name="remove_logo" value="0">
                <input type="checkbox" name="remove_logo" value="1">
                Remove the current logo
            </label>
            @endif
        </div>
        <div class="cza-card__head" style="border-top:1px solid var(--cza-line); border-bottom:0;">
            <span class="cza-note">Applied to the client area on the next page load.</span>
            <button type="submit" class="cza-btn">Save branding</button>
        </div>
    </div>
</form>
@endsection
