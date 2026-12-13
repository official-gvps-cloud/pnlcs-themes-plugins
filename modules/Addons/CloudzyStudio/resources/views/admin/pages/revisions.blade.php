@extends('cloudzy::admin.layout', ['heading' => 'Revisions · '.$entry['label'], 'subheading' => 'The last 20 payloads are kept. Restoring one saves it as a new draft.'])

@section('cloudzy')
<div class="cza-actions" style="margin-bottom:14px;">
    <a class="btn btn-default btn-sm" href="{{ route('cloudzy.admin.pages.edit', $entry['key']) }}">Back to editor</a>
</div>

<section class="cz-card">
    <div class="cz-card__head"><h2>Saved revisions</h2></div>
    <div style="overflow-x:auto;">
        <table class="cza-table">
            <thead><tr><th>Revision</th><th>Status at save</th><th>Saved</th><th style="text-align:right;">Action</th></tr></thead>
            <tbody>
            @forelse($revisions as $revision)
                <tr>
                    <td><strong>#{{ $revision->revision }}</strong></td>
                    <td>{{ $revision->payload['status'] ?? '—' }}</td>
                    <td>{{ $revision->created_at?->format('Y-m-d H:i') ?? '—' }}</td>
                    <td style="text-align:right;">
                        <form method="POST" action="{{ route('cloudzy.admin.pages.restore', [$entry['key'], $revision->id]) }}">
                            @csrf
                            <button class="btn btn-default btn-sm" type="submit">Restore as draft</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4"><div class="cza-empty">No revisions yet. The first one is written when a page is saved a second time.</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if(is_object($revisions) && method_exists($revisions, 'links'))
        <div class="cz-card__foot">{{ $revisions->links() }}</div>
    @endif
</section>
@endsection
