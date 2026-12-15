@extends('cloudzy-studio::admin.layout')

@section('studio')
@php($activeTab = 'library')

<div class="cza-grid cza-grid--2" style="align-items:start;">
    <div>
        <div class="cza-card">
            <div class="cza-card__head">
                <div>
                    <h2 class="cza-card__title">Saved styles</h2>
                    <p class="cza-card__hint">A saved style is the brand inputs plus your variable exceptions — applying it re-derives everything from the engine.</p>
                </div>
            </div>
            <div class="cza-card__body">
                <form method="POST" action="{{ route('cloudzy.admin.library.styles.save') }}" class="cza-row">
                    @csrf
                    <input type="text" name="name" placeholder="Name the current style…" maxlength="60" required style="flex:1 1 auto;">
                    <button type="submit" class="cza-btn">Save current</button>
                </form>
            </div>
            @if(count($styles) > 0)
            <table class="cza-table">
                <thead>
                <tr>
                    <th>Style</th>
                    <th>Saved</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($styles as $name => $saved)
                <tr>
                    <td><strong>{{ $name }}</strong></td>
                    <td class="cza-note">{{ \Illuminate\Support\Str::limit($saved['saved_at'] ?? '', 24) }}</td>
                    <td>
                        <div class="cza-row" style="justify-content:flex-end; flex-wrap:wrap;">
                            <form method="POST" action="{{ route('cloudzy.admin.library.styles.apply') }}">
                                @csrf
                                <input type="hidden" name="name" value="{{ $name }}">
                                <button type="submit" class="cza-btn cza-btn--sm">Apply</button>
                            </form>
                            <a class="cza-btn cza-btn--ghost cza-btn--sm" href="{{ route('cloudzy.admin.library.styles.export', ['name' => $name]) }}">Export</a>
                            <form method="POST" action="{{ route('cloudzy.admin.library.styles.delete') }}" data-cz-confirm="Delete the saved style “{{ $name }}”?">
                                @csrf
                                <input type="hidden" name="name" value="{{ $name }}">
                                <button type="submit" class="cza-btn cza-btn--danger cza-btn--sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
            @else
            <div class="cza-card__body"><p class="cza-note">Nothing saved yet. Configure a style on the Style tab and save it here.</p></div>
            @endif
        </div>

        <div class="cza-card" style="margin-top:16px;">
            <div class="cza-card__head">
                <div>
                    <h2 class="cza-card__title">Import a style</h2>
                    <p class="cza-card__hint">A single-style export from any Cloudzy install.</p>
                </div>
            </div>
            <div class="cza-card__body">
                <form method="POST" action="{{ route('cloudzy.admin.library.styles.import') }}" enctype="multipart/form-data" class="cza-row">
                    @csrf
                    <input type="file" name="file" accept=".json,application/json" style="flex:1 1 auto;">
                    <button type="submit" class="cza-btn cza-btn--ghost">Import style</button>
                </form>
            </div>
        </div>
    </div>

    <div>
        <div class="cza-card">
            <div class="cza-card__head">
                <div>
                    <h2 class="cza-card__title">Full configuration</h2>
                    <p class="cza-card__hint">Style, saved styles, layout, brand and page SEO in one document.</p>
                </div>
                <a href="{{ route('cloudzy.admin.library.export') }}" class="cza-btn cza-btn--ghost cza-btn--sm">Download export</a>
            </div>
            <div class="cza-card__body">
                <form method="POST" action="{{ route('cloudzy.admin.library.import') }}" enctype="multipart/form-data" class="cza-row">
                    @csrf
                    <input type="file" name="file" accept=".json,application/json" style="flex:1 1 auto;">
                    <button type="submit" class="cza-btn cza-btn--ghost">Import configuration</button>
                </form>
                <details>
                    <summary class="cza-note" style="cursor:pointer;">Preview the current export</summary>
                    <pre style="max-height:280px;overflow:auto;font-size:11px;border:1px solid var(--cza-line);border-radius:6px;padding:10px;background:var(--cza-surface);">{{ $exportPreview }}</pre>
                </details>
            </div>
        </div>

        <div class="cza-card" style="margin-top:16px;">
            <div class="cza-card__head">
                <div>
                    <h2 class="cza-card__title">Installation checks</h2>
                </div>
            </div>
            @foreach($diagnostics as $check)
            <div class="cza-diag">
                <span>{{ $check['label'] }}</span>
                <span class="cza-pill {{ $check['ok'] ? 'cza-pill--ok' : 'cza-pill--warn' }}">{{ $check['ok'] ? 'OK' : 'Check' }}</span>
            </div>
            @endforeach
        </div>

        <div class="cza-card" style="margin-top:16px;">
            <div class="cza-card__head">
                <div>
                    <h2 class="cza-card__title">Reset</h2>
                    <p class="cza-card__hint">Deletes every Cloudzy Studio setting: style, saved styles, layout, brand and page SEO. The theme falls back to its shipped defaults.</p>
                </div>
            </div>
            <div class="cza-card__body">
                <form method="POST" action="{{ route('cloudzy.admin.library.reset') }}" data-cz-confirm="Type RESET into the field to confirm. This deletes ALL Cloudzy Studio settings.">
                    @csrf
                    <div class="cza-row">
                        <input type="text" name="confirm" placeholder="Type RESET" required style="width:160px;">
                        <button type="submit" class="cza-btn cza-btn--danger">Reset everything</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ route('cloudzy.asset', ['asset' => 'builder.js']) }}?v={{ \Modules\Addons\CloudzyStudio\CloudzyStudioModule::VERSION }}" defer></script>
@endpush
