@extends('cloudzy::admin.layout', ['heading' => 'Preview · '.$entry['label'], 'subheading' => 'Blocks and palette as a visitor would see them. The live page also carries the PNLCS chrome around this.'])

@section('cloudzy')
<style>
    .cza-preview-frame {!! \Modules\Addons\CloudzyStudio\Support\Tokens::css($tokens) !!}
</style>

<div class="cza-actions" style="margin-bottom:14px;">
    <a class="btn btn-default btn-sm" href="{{ route('cloudzy.admin.pages.edit', $entry['key']) }}">Back to editor</a>
    <span class="cza-pill {{ ($setting?->status ?? '') === 'published' ? 'cza-pill--on' : 'cza-pill--warn' }}">{{ $setting?->status ?? 'not saved' }}</span>
    @if($setting && $setting->design)
        <span class="cza-pill">Look: {{ $setting->design }}</span>
    @endif
</div>

<div class="cza-preview-frame">
    <div class="cza-preview-bar"><i></i><i></i><i></i> {{ implode(', ', $entry['match']) }}</div>
    <div class="cza-preview-body">
        @if($sections === [])
            <div class="cza-empty">
                <strong>Nothing to preview yet</strong>
                Add sections in the editor, or save a design-only page and open it on the site.
            </div>
        @else
            @foreach($sections as $section)
                @if(!empty($section['enabled']) && view()->exists('cloudzy::frontend.blocks.'.$section['type']))
                    @include('cloudzy::frontend.blocks.'.$section['type'], [
                        'settings' => is_array($section['settings'] ?? null) ? $section['settings'] : [],
                        'block' => $section,
                    ])
                @endif
            @endforeach
        @endif
    </div>
</div>

<section class="cz-card" style="margin-top:16px;">
    <div class="cz-card__head"><h2>Palette</h2></div>
    <div class="cz-card__body">
        <div class="cza-swatches">
            @foreach(['primary', 'primary_light', 'accent', 'welcome_accent', 'welcome_secondary', 'success', 'warning', 'danger', 'body_bg', 'card_bg', 'text_color', 'heading_color', 'muted_color', 'border_color', 'nav_bg', 'footer_bg'] as $token)
                <span title="{{ $token }}" style="background:{{ $tokens[$token] ?? '#fff' }}"></span>
            @endforeach
        </div>
    </div>
</section>

<link rel="stylesheet" href="{{ url('cloudzy-studio/assets/frontend.css') }}">
@endsection
