@extends('cloudzy::admin.layout', ['heading' => 'Tools', 'subheading' => 'Move settings between installs, check compatibility, or start over.'])

@section('cloudzy')
<div class="cz-grid cz-grid--2" style="align-items:start;">
    <section class="cz-card">
        <div class="cz-card__head"><div><h2>Export</h2><p>Appearance, layout, page overrides and saved looks in one JSON file.</p></div></div>
        <div class="cz-card__body">
            <a class="btn btn-primary btn-sm" href="{{ route('cloudzy.admin.tools.export') }}">Download export</a>
            <details style="margin-top:14px;">
                <summary style="cursor:pointer;font-size:12.5px;font-weight:700;">Preview the export</summary>
                <pre style="margin-top:8px;max-height:320px;overflow:auto;font-size:10.5px;line-height:1.5;background:var(--cza-canvas);border:1px solid var(--cza-line);border-radius:8px;padding:11px;">{{ json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) }}</pre>
            </details>
        </div>
    </section>

    <section class="cz-card">
        <div class="cz-card__head"><div><h2>Import</h2><p>Pages are replaced by key; looks by name. Anything unknown is skipped.</p></div></div>
        <form class="cz-card__body" method="POST" action="{{ route('cloudzy.admin.tools.import') }}" enctype="multipart/form-data">
            @csrf
            <div class="cza-field" style="margin-bottom:10px;">
                <label for="tools-import-file">Export file</label>
                <input id="tools-import-file" type="file" name="export_file" accept=".json,application/json,text/plain">
            </div>
            <div class="cza-field" style="margin-bottom:12px;">
                <label for="tools-import-payload">…or paste the JSON</label>
                <textarea id="tools-import-payload" name="payload" rows="6"></textarea>
            </div>
            <button class="btn btn-default btn-sm" type="submit">Import</button>
        </form>
    </section>
</div>

<section class="cz-card" style="margin-top:16px;">
    <div class="cz-card__head"><h2>Compatibility</h2></div>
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

<section class="cz-card" style="margin-top:16px;border-color:color-mix(in srgb, var(--cza-danger) 30%, var(--cza-line));">
    <div class="cz-card__head"><div><h2>Reset everything</h2><p>Deletes global settings, page overrides, revisions and saved looks. The theme keeps working with its shipped defaults.</p></div></div>
    <form class="cz-card__body" method="POST" action="{{ route('cloudzy.admin.tools.reset') }}">
        @csrf
        <div class="cza-row">
            <div class="cza-field" style="max-width:220px;">
                <label for="tools-reset">Type RESET to confirm</label>
                <input id="tools-reset" type="text" name="confirm" required pattern="RESET" autocomplete="off">
            </div>
            <button class="btn btn-danger btn-sm" type="submit" style="align-self:flex-end;">Reset Cloudzy Studio</button>
        </div>
    </form>
</section>
@endsection
