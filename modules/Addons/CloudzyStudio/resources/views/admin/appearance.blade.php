@extends('cloudzy::admin.layout', ['heading' => 'Appearance', 'subheading' => 'Six complete Looks, then any token you want to change.'])

@section('cloudzy')
<form method="POST" action="{{ route('cloudzy.admin.appearance.update') }}" id="cza-appearance">
    @csrf
    <div class="cz-grid cz-grid--2" style="align-items:start;">
        <div>
            <section class="cz-card" style="margin-bottom:16px;">
                <div class="cz-card__head">
                    <div><h2>Light look</h2><p>A preset fills all 56 tokens. Your edits become the custom layer on top.</p></div>
                </div>
                <div class="cz-card__body">
                    <div class="cza-presets">
                        @foreach($presets as $key => $preset)
                            <label class="cza-preset">
                                <input type="radio" name="preset" value="{{ $key }}" @checked($appearance['preset'] === $key)>
                                <span class="cza-preset__name">
                                    {{ $preset['name'] }}
                                    @if($key === $appearance['preset'])
                                        <span class="cza-pill cza-pill--on">Active</span>
                                    @endif
                                </span>
                                <p class="cza-preset__desc">{{ $preset['description'] }}</p>
                                <span class="cza-preset__chips" aria-hidden="true">
                                    @foreach(['primary', 'accent', 'welcome_accent', 'welcome_secondary', 'card_bg', 'body_bg'] as $chip)
                                        <span style="background:{{ $preset['tokens'][$chip] }}"></span>
                                    @endforeach
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="cz-card" style="margin-bottom:16px;">
                <div class="cz-card__head">
                    <div><h2>Dark look</h2><p>The palette used when a visitor turns on dark mode. It is independent of the light look.</p></div>
                </div>
                <div class="cz-card__body">
                    <div class="cza-field">
                        <label for="cza-dark-preset">Night palette</label>
                        <select id="cza-dark-preset" name="dark_preset">
                            @foreach($presets as $key => $preset)
                                <option value="{{ $key }}" @selected($appearance['dark_preset'] === $key)>{{ $preset['name'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <p class="cza-hint" style="margin:10px 0 0;">
                        The dark toggle only changes the page when this palette differs from the light one. Pick a light look and a dark look for a visible switch.
                    </p>
                </div>
            </section>

            @foreach($groups as $group => $keys)
                <details class="cza-token-group" style="margin-bottom:10px;" {{ $group === 'Colors' ? 'open' : '' }}>
                    <summary>{{ $group }} <span style="font-family:ui-monospace,monospace;font-size:10px;font-weight:400;color:var(--cza-muted);">{{ count($keys) }} tokens</span></summary>
                    <div class="cza-token-grid">
                        @foreach($keys as $key)
                            @php
                                $value = old('tokens.'.$key, $appearance['tokens'][$key] ?? '');
                                $isColor = in_array($key, $colorKeys, true);
                            @endphp
                            <div class="cza-token" @unless($isColor) style="grid-template-columns:minmax(0,1fr);" @endunless>
                                <div>
                                    <label for="token-{{ $key }}">{{ $labels[$key] ?? $key }}</label>
                                    <input type="text" id="token-{{ $key }}" name="tokens[{{ $key }}]" value="{{ $value }}" data-token="{{ $key }}" autocomplete="off" spellcheck="false">
                                    <code>--theme-{{ str_replace('_', '-', $key) }}</code>
                                </div>
                                @if($isColor)
                                    <input type="color" value="{{ preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? $value : '#000000' }}" data-color-for="{{ $key }}" aria-label="{{ $labels[$key] }} color picker">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </details>
            @endforeach
        </div>

        <div style="position:sticky;top:16px;">
            <section class="cz-card">
                <div class="cz-card__head"><h2>Live preview</h2></div>
                <div class="cz-card__body" style="padding:0;">
                    <div class="cza-preview-frame" id="cza-preview" style="border:0;border-radius:0;">
                        <div class="cza-preview-bar"><i></i><i></i><i></i> cloudzy / preview</div>
                        <div class="cza-preview-body" id="cza-preview-body" style="background:var(--p-body-bg,#F3F8FB);color:var(--p-text-color,#16303F);font-family:var(--p-font-family,'Segoe UI',sans-serif);">
                            <div style="border-radius:var(--p-radius-md,12px);background:var(--p-card-bg,#fff);border:1px solid var(--p-border-color,#DCE8EF);padding:18px;box-shadow:0 12px 30px rgba(7,28,44,.08);">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px;">
                                    <span style="font-family:ui-monospace,monospace;font-size:9px;letter-spacing:.16em;text-transform:uppercase;color:var(--p-muted-color,#5F7787);">Stratosphere</span>
                                    <span id="cza-preview-contrast" style="font-family:ui-monospace,monospace;font-size:9px;color:var(--p-muted-color,#5F7787);"></span>
                                </div>
                                <div style="font-family:var(--p-heading-font-family,var(--p-font-family,sans-serif));font-size:26px;line-height:1;letter-spacing:-.05em;color:var(--p-heading-color,#0B2534);margin-bottom:8px;">Infrastructure that feels effortless.</div>
                                <p style="margin:0 0 16px;font-size:12.5px;line-height:1.6;color:var(--p-muted-color,#5F7787);">Hosting, domains and support in one clear place.</p>
                                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                    <span style="display:inline-flex;padding:8px 13px;border-radius:var(--p-radius-sm,6px);background:var(--p-accent,#22D3EE);color:#04121D;font-size:11.5px;font-weight:800;">Explore plans</span>
                                    <span style="display:inline-flex;padding:8px 13px;border-radius:var(--p-radius-sm,6px);border:1px solid var(--p-border-color,#DCE8EF);color:var(--p-primary,#0F3D5E);font-size:11.5px;font-weight:700;">Talk to us</span>
                                </div>
                            </div>
                            <div style="display:flex;gap:6px;margin-top:12px;">
                                <span style="flex:1;height:8px;border-radius:99px;background:var(--p-primary,#0F3D5E);"></span>
                                <span style="flex:1;height:8px;border-radius:99px;background:var(--p-accent,#22D3EE);"></span>
                                <span style="flex:1;height:8px;border-radius:99px;background:var(--p-welcome-accent,#FF7A59);"></span>
                                <span style="flex:1;height:8px;border-radius:99px;background:var(--p-welcome-secondary,#8B5CF6);"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="cz-card__foot">
                    <span class="cza-hint" id="cza-override-count">{{ count($appearance['overrides']) }} custom token{{ count($appearance['overrides']) === 1 ? '' : 's' }}</span>
                    <button class="btn btn-primary btn-sm" type="submit">Save appearance</button>
                </div>
            </section>

            <section class="cz-card" style="margin-top:14px;">
                <div class="cz-card__body">
                    <p class="cza-hint" style="margin:0 0 10px;">The same 56 tokens PNLCS already prints as <code>--theme-*</code> variables. Every value is validated with the platform’s rules; a refused value is simply not printed.</p>
                    <button class="btn btn-default btn-sm" type="submit" form="cza-reset">Reset to Cumulus</button>
                </div>
            </section>
        </div>
    </div>
</form>

<form id="cza-reset" method="POST" action="{{ route('cloudzy.admin.appearance.reset') }}">
    @csrf
</form>

<script>
(function () {
    var presets = @json($presets);
    var form = document.getElementById('cza-appearance');
    if (!form) return;
    var inputs = form.querySelectorAll('[data-token]');
    var colors = form.querySelectorAll('[data-color-for]');

    function setToken(key, value) {
        var input = form.querySelector('[data-token="' + key + '"]');
        if (input) input.value = value;
        var picker = form.querySelector('[data-color-for="' + key + '"]');
        if (picker && /^#[0-9a-f]{6}$/i.test(value)) picker.value = value;
    }

    function updatePreview() {
        var preview = document.getElementById('cza-preview-body');
        if (!preview) return;
        var map = {
            primary: '--p-primary', accent: '--p-accent', body_bg: '--p-body-bg', card_bg: '--p-card-bg',
            text_color: '--p-text-color', heading_color: '--p-heading-color', muted_color: '--p-muted-color',
            border_color: '--p-border-color', welcome_accent: '--p-welcome-accent', welcome_secondary: '--p-welcome-secondary',
            radius_md: '--p-radius-md', radius_sm: '--p-radius-sm', font_family: '--p-font-family',
            heading_font_family: '--p-heading-font-family'
        };
        Object.keys(map).forEach(function (key) {
            var input = form.querySelector('[data-token="' + key + '"]');
            if (input) preview.style.setProperty(map[key], input.value);
        });
        var text = form.querySelector('[data-token="text_color"]');
        var bg = form.querySelector('[data-token="body_bg"]');
        var badge = document.getElementById('cza-preview-contrast');
        if (badge) {
            badge.textContent = '';
            if (text && bg) {
                var lum = function (hex) {
                    var h = (hex || '').replace('#', '');
                    if (!/^[0-9a-f]{6}$/i.test(h)) return null;
                    var c = [0, 2, 4].map(function (i) {
                        var v = parseInt(h.substr(i, 2), 16) / 255;
                        return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
                    });
                    return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
                };
                var a = lum(text.value), b = lum(bg.value);
                if (a !== null && b !== null) {
                    var ratio = (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
                    badge.textContent = ratio.toFixed(1) + ':1 text / canvas';
                }
            }
        }
    }

    form.querySelectorAll('input[name="preset"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var preset = presets[this.value];
            if (!preset) return;
            Object.keys(preset.tokens).forEach(function (key) { setToken(key, preset.tokens[key]); });
            updatePreview();
        });
    });

    colors.forEach(function (picker) {
        picker.addEventListener('input', function () {
            var input = form.querySelector('[data-token="' + this.getAttribute('data-color-for') + '"]');
            if (input) { input.value = this.value; updatePreview(); }
        });
    });

    inputs.forEach(function (input) {
        input.addEventListener('input', function () {
            var picker = form.querySelector('[data-color-for="' + this.getAttribute('data-token') + '"]');
            if (picker && /^#[0-9a-f]{6}$/i.test(this.value)) picker.value = this.value;
            updatePreview();
        });
    });

    updatePreview();
})();
</script>
@endsection
