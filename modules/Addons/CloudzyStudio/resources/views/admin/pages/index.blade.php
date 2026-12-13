@extends('cloudzy::admin.layout', ['heading' => 'Pages', 'subheading' => 'One design, layout and section set per page family.'])

@section('cloudzy')
@foreach($groups as $area => $entries)
    <section class="cz-card" style="margin-bottom:16px;">
        <div class="cz-card__head">
            <div>
                <h2>{{ \Modules\Addons\CloudzyStudio\Support\Pages::areaLabel($area) }}</h2>
                <p>{{ count($entries) }} page famil{{ count($entries) === 1 ? 'y' : 'ies' }} · {{ $area === 'client' ? 'transactional pages allow promo/help sections only' : ($area === 'auth' ? 'design and layout only' : 'full section editor where the page supports it') }}</p>
            </div>
        </div>
        <div style="overflow-x:auto;">
            <table class="cza-table">
                <thead>
                    <tr><th>Page</th><th>Matched routes</th><th>Status</th><th>Design</th><th>Sections</th><th>Updated</th><th style="text-align:right;">Actions</th></tr>
                </thead>
                <tbody>
                @foreach($entries as $entry)
                    @php
                        $setting = $settings[$entry['key']] ?? null;
                        $presets = \Modules\Addons\CloudzyStudio\Support\Tokens::presets();
                    @endphp
                    <tr>
                        <td>
                            <a href="{{ route('cloudzy.admin.pages.edit', $entry['key']) }}">{{ $entry['label'] }}</a>
                            <div class="cza-hint">{{ $entry['description'] }}</div>
                        </td>
                        <td><code style="font-size:10.5px;color:var(--cza-muted);">{{ implode(', ', $entry['match']) }}</code></td>
                        <td>
                            @if($setting)
                                <span class="cza-pill {{ $setting->status === 'published' ? 'cza-pill--on' : 'cza-pill--warn' }}">{{ $setting->status }}</span>
                            @else
                                <span class="cza-pill">default</span>
                            @endif
                        </td>
                        <td>{{ $setting && $setting->design ? ($presets[$setting->design]['name'] ?? $setting->design) : 'Inherit' }}</td>
                        <td>{{ is_array($setting?->sections) ? count($setting->sections) : 0 }}</td>
                        <td>{{ $setting?->updated_at?->diffForHumans() ?? '—' }}</td>
                        <td style="text-align:right;white-space:nowrap;">
                            <a class="btn btn-default btn-sm" href="{{ route('cloudzy.admin.pages.edit', $entry['key']) }}">Edit</a>
                            <a class="btn btn-default btn-sm" href="{{ route('cloudzy.admin.pages.preview', $entry['key']) }}">Preview</a>
                            @if($setting)
                                <form method="POST" action="{{ route('cloudzy.admin.pages.reset', $entry['key']) }}" style="display:inline;" onsubmit="return confirm('Reset this page to the theme default?');">
                                    @csrf
                                    <button class="btn btn-default btn-sm" type="submit">Reset</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endforeach

<div class="cza-note">
    <strong>Page families.</strong> A setting on Services covers the list and every service screen; Domains covers the list and each domain. Route patterns are matched by name, never by URL, so a custom domain or language prefix cannot move a setting to the wrong page.
</div>
@endsection
