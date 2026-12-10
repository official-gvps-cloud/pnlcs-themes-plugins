{{-- The customer's Linode instance, as recorded by the provisioning module. --}}
@php
    $status = (string) ($data['linode_status'] ?? 'unknown');
    $badge = match (true) {
        $status === 'running' => 'badge-active',
        in_array($status, ['offline', 'stopped', 'shutting_down', 'billing_suspension'], true) => 'badge-suspended',
        in_array($status, ['provisioning', 'booting', 'rebooting', 'migrating', 'rebuilding', 'cloning', 'restoring', 'busy'], true) => 'badge-pending',
        default => 'badge-closed',
    };
    $statusLabel = ucfirst(str_replace('_', ' ', $status));
    $specs = (array) ($data['linode_specs'] ?? []);
    $memory = (int) ($specs['memory'] ?? 0);
    $disk = (int) ($specs['disk'] ?? 0);
    $vcpus = (int) ($specs['vcpus'] ?? 0);
    $id = (int) ($data['linode_id'] ?? 0);
@endphp

<div class="pn-card" style="margin-bottom:20px;">
    <div class="pn-card-header">
        <span class="pn-card-title" style="display:flex;align-items:center;gap:8px;">
            Linode instance
            <span class="badge {{ $badge }}">{{ $statusLabel }}</span>
        </span>
        @if($id > 0)
        <a href="https://cloud.linode.com/linodes/{{ $id }}" target="_blank" rel="noopener" class="btn btn-default btn-sm">
            Open in Linode &nearr;
        </a>
        @endif
    </div>
    <div class="pn-card-body">
        <ul class="pn-detail-list" style="margin:0;">
            <li><span class="key">Instance</span><span class="val">{{ $data['linode_label'] ?? ('#'.$id) }}</span></li>
            <li><span class="key">Instance ID</span><span class="val"><span class="pn-code">{{ $id }}</span></span></li>
            <li><span class="key">Region</span><span class="val">{{ $data['linode_region'] ?? '—' }}</span></li>
            <li><span class="key">Plan</span><span class="val">{{ $data['linode_type'] ?? '—' }}</span></li>
            <li><span class="key">Image</span><span class="val">{{ $data['linode_image'] ?? '—' }}</span></li>
            <li><span class="key">Primary IPv4</span><span class="val"><span class="pn-code">{{ $data['linode_ipv4'] ?? 'pending' }}</span></span></li>
            @if(!empty($data['linode_ipv6']))
            <li><span class="key">IPv6</span><span class="val"><span class="pn-code">{{ $data['linode_ipv6'] }}</span></span></li>
            @endif
            @if($memory > 0 || $vcpus > 0 || $disk > 0)
            <li><span class="key">Resources</span><span class="val">{{ $vcpus }} vCPU · {{ $memory >= 1024 ? rtrim(rtrim(number_format($memory / 1024, 1, '.', ''), '0'), '.') . ' GB' : $memory . ' MB' }} RAM · {{ $disk >= 1024 ? round($disk / 1024) . ' GB' : $disk . ' MB' }} disk</span></li>
            @endif
        </ul>
        <p class="text-muted text-sm" style="margin:12px 0 0;">This server is managed for you by {{ company_name() }}. Rebooting, reinstalling and password changes are handled from this page or by opening a ticket.</p>
    </div>
</div>
