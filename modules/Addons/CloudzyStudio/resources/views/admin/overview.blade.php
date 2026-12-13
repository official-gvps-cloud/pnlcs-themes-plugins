@extends('cloudzy::admin.layout')

@section('cloudzy')
<div class="cz-grid cz-grid--4" style="margin-bottom:16px;">
    <div class="cz-card">
        <div class="cz-card__body">
            <div class="cza-hint">Active look</div>
            <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:22px;letter-spacing:-.04em;color:var(--cza-heading);">{{ $presets[$appearance['preset']]['name'] ?? $appearance['preset'] }}</div>
            <div class="cza-hint">{{ count($appearance['overrides']) }} custom token{{ count($appearance['overrides']) === 1 ? '' : 's' }}</div>
        </div>
    </div>
    <div class="cz-card">
        <div class="cz-card__body">
            <div class="cza-hint">Client sidebar</div>
            <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:22px;letter-spacing:-.04em;color:var(--cza-heading);">{{ ucfirst($layout['sidebar_mode']) }}</div>
            <div class="cza-hint">{{ ucfirst($layout['density']) }} density</div>
        </div>
    </div>
    <div class="cz-card">
        <div class="cz-card__body">
            <div class="cza-hint">Customized pages</div>
            <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:22px;letter-spacing:-.04em;color:var(--cza-heading);">{{ $pageCount }}</div>
            <div class="cza-hint">of {{ count($groups['public']) + count($groups['auth']) + count($groups['client']) }} registered</div>
        </div>
    </div>
    <div class="cz-card">
        <div class="cz-card__body">
            <div class="cza-hint">Saved Looks</div>
            <div style="font-family:'Bricolage Grotesque',sans-serif;font-size:22px;letter-spacing:-.04em;color:var(--cza-heading);">{{ $looks->count() }}</div>
            <div class="cza-hint">Reusable combinations</div>
        </div>
    </div>
</div>

<div class="cz-grid cz-grid--2">
    <section class="cz-card">
        <div class="cz-card__head">
            <div>
                <h2>First-run setup</h2>
                <p>Three choices get a Cloudzy site looking like itself.</p>
            </div>
        </div>
        <form class="cz-card__body" method="POST" action="{{ route('cloudzy.admin.setup') }}">
            @csrf
            <div class="cza-field" style="margin-bottom:12px;">
                <label for="setup-preset">Look</label>
                <select id="setup-preset" name="preset">
                    @foreach($presets as $key => $preset)
                        <option value="{{ $key }}" @selected($appearance['preset'] === $key)>{{ $preset['name'] }} — {{ $preset['description'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="cza-field" style="margin-bottom:12px;">
                <label for="setup-sidebar">Client sidebar</label>
                <select id="setup-sidebar" name="sidebar_mode">
                    <option value="single" @selected($layout['sidebar_mode'] === 'single')>Single sidebar</option>
                    <option value="dual" @selected($layout['sidebar_mode'] === 'dual')>Dual sidebar (primary + contextual)</option>
                    <option value="collapsed" @selected($layout['sidebar_mode'] === 'collapsed')>Collapsible rail</option>
                </select>
            </div>
            <div class="cza-field" style="margin-bottom:14px;">
                <label for="setup-brand">Brand color <span style="font-weight:400;color:var(--cza-muted);">(optional)</span></label>
                <div class="cza-row">
                    <input type="color" id="setup-brand-picker" value="{{ $appearance['tokens']['primary'] ?? '#0F3D5E' }}" style="width:42px;height:36px;padding:2px;">
                    <input type="text" id="setup-brand" name="brand_color" placeholder="#0F3D5E" style="max-width:170px;">
                </div>
                <div class="cza-hint">Sets the primary and accent token. Leave empty to keep the look’s own palette.</div>
            </div>
            <button class="btn btn-primary btn-sm" type="submit">Apply setup</button>
        </form>
    </section>

    <section class="cz-card">
        <div class="cz-card__head"><h2>Where to go next</h2></div>
        <div class="cz-card__body">
            <div class="cz-grid cz-grid--2">
                <a class="cza-note" href="{{ route('cloudzy.admin.appearance') }}" style="text-decoration:none;"><strong>Appearance</strong><br>Six Looks, 56 tokens, a picker for every color.</a>
                <a class="cza-note" href="{{ route('cloudzy.admin.layouts') }}" style="text-decoration:none;"><strong>Layouts</strong><br>Single, dual or collapsible client sidebar.</a>
                <a class="cza-note" href="{{ route('cloudzy.admin.pages') }}" style="text-decoration:none;"><strong>Pages</strong><br>Per-page design, sections and SEO.</a>
                <a class="cza-note" href="{{ route('cloudzy.admin.looks') }}" style="text-decoration:none;"><strong>Looks</strong><br>Save, apply, export and import a whole look.</a>
            </div>
        </div>
    </section>
</div>

<section class="cz-card" style="margin-top:16px;">
    <div class="cz-card__head">
        <div><h2>Compatibility</h2><p>What the Studio checked on this installation.</p></div>
        <a class="btn btn-default btn-sm" href="{{ route('cloudzy.admin.tools') }}">Tools</a>
    </div>
    <div class="cz-card__body">
        <div class="cza-diag">
            @foreach($diagnostics as $check)
                <div class="cza-diag__row">
                    <span class="cza-pill {{ $check['ok'] ? 'cza-pill--on' : 'cza-pill--warn' }}">{{ $check['ok'] ? 'OK' : 'Check' }}</span>
                    <strong>{{ $check['label'] }}</strong>
                    <code>{{ $check['detail'] }}</code>
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
(function () {
    var picker = document.getElementById('setup-brand-picker');
    var text = document.getElementById('setup-brand');
    if (picker && text) {
        picker.addEventListener('input', function () { text.value = this.value; });
        text.addEventListener('input', function () {
            if (/^#[0-9a-f]{6}$/i.test(this.value)) picker.value = this.value;
        });
    }
})();
</script>
@endsection
