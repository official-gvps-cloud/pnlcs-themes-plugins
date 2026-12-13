@extends('cloudzy::admin.layout', ['heading' => 'Looks', 'subheading' => 'Save a whole combination and move it between installations.'])

@section('cloudzy')
<div class="cz-grid cz-grid--2" style="align-items:start;">
    <section class="cz-card">
        <div class="cz-card__head">
            <div><h2>Save the current look</h2><p>{{ ucfirst($appearance['preset']) }} · {{ count($appearance['overrides']) }} override(s) · {{ ucfirst($layout['sidebar_mode']) }} sidebar</p></div>
        </div>
        <form class="cz-card__body" method="POST" action="{{ route('cloudzy.admin.looks.store') }}">
            @csrf
            <div class="cza-field" style="margin-bottom:12px;">
                <label for="look-name">Name</label>
                <input id="look-name" type="text" name="name" maxlength="80" required placeholder="Cloudzy · Launch">
            </div>
            <button class="btn btn-primary btn-sm" type="submit">Save current look</button>
        </form>
    </section>

    <section class="cz-card">
        <div class="cz-card__head"><div><h2>Import a look</h2><p>Paste a JSON export or choose a file.</p></div></div>
        <form class="cz-card__body" method="POST" action="{{ route('cloudzy.admin.looks.import') }}" enctype="multipart/form-data">
            @csrf
            <div class="cza-field" style="margin-bottom:10px;">
                <label for="look-import-name">Name (optional)</label>
                <input id="look-import-name" type="text" name="name" maxlength="80">
            </div>
            <div class="cza-field" style="margin-bottom:10px;">
                <label for="look-import-file">JSON file</label>
                <input id="look-import-file" type="file" name="look_file" accept=".json,application/json,text/plain">
            </div>
            <div class="cza-field" style="margin-bottom:12px;">
                <label for="look-import-payload">…or paste it</label>
                <textarea id="look-import-payload" name="payload" rows="5" placeholder='{"appearance": { … }, "layout": { … }}'></textarea>
            </div>
            <button class="btn btn-default btn-sm" type="submit">Import look</button>
        </form>
    </section>
</div>

<section class="cz-card" style="margin-top:16px;">
    <div class="cz-card__head"><h2>Saved looks</h2><span class="cza-pill">{{ $looks->count() }}</span></div>
    <div style="overflow-x:auto;">
        <table class="cza-table">
            <thead><tr><th>Name</th><th>Preset</th><th>Sidebar</th><th>Saved</th><th style="text-align:right;">Actions</th></tr></thead>
            <tbody>
            @forelse($looks as $look)
                @php $payload = is_array($look->payload) ? $look->payload : []; @endphp
                <tr>
                    <td><strong>{{ $look->name }}</strong></td>
                    <td>{{ $payload['appearance']['preset'] ?? '—' }}</td>
                    <td>{{ $payload['layout']['sidebar_mode'] ?? '—' }}</td>
                    <td>{{ $look->created_at?->diffForHumans() ?? '—' }}</td>
                    <td style="text-align:right;white-space:nowrap;">
                        <form method="POST" action="{{ route('cloudzy.admin.looks.apply', $look) }}" style="display:inline;">
                            @csrf
                            <button class="btn btn-primary btn-sm" type="submit">Apply</button>
                        </form>
                        <a class="btn btn-default btn-sm" href="{{ route('cloudzy.admin.looks.export', $look) }}">Export</a>
                        <form method="POST" action="{{ route('cloudzy.admin.looks.destroy', $look) }}" style="display:inline;" onsubmit="return confirm('Delete this look?');">
                            @csrf
                            <button class="btn btn-default btn-sm" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="cza-empty"><strong>No saved looks</strong>Save the current combination above and it appears here.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
