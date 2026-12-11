{{-- The customer's instance, as recorded by the provisioning module. --}}
@php
    $status = (string) ($data['linode_status'] ?? 'unknown');
    $badge = match (true) {
        $status === 'running' => 'badge-active',
        in_array($status, ['offline', 'stopped', 'shutting_down', 'billing_suspension'], true) => 'badge-suspended',
        in_array($status, ['provisioning', 'booting', 'rebooting', 'migrating', 'rebuilding', 'cloning', 'restoring', 'busy', 'deleting'], true) => 'badge-pending',
        default => 'badge-closed',
    };
    $statusLabel = ucfirst(str_replace('_', ' ', $status));
    $specs = (array) ($data['linode_specs'] ?? []);
    $memory = (int) ($specs['memory'] ?? 0);
    $disk = (int) ($specs['disk'] ?? 0);
    $vcpus = (int) ($specs['vcpus'] ?? 0);
    $id = (int) ($data['linode_id'] ?? 0);
    $actions = (array) ($actions ?? []);
    $hostname = (string) ($data['linode_label'] ?? '');
    if ($hostname === '') {
        $hostname = (string) ($service->domain ?? '');
    }
    $ipv4 = (string) ($data['linode_ipv4'] ?? '');
    $canManage = strtolower((string) $service->status) === 'active';

    $brand = trim((string) ($brand ?? '')) ?: 'Cloud VPS';
    $regions = (array) ($regions ?? []);
    $images = (array) ($images ?? []);

    $currentImage = (string) ($data['linode_image'] ?? '');
    $currentImageToken = (string) ($currentImageToken ?? '');
    $imageLabel = (string) ($images[$currentImageToken] ?? '');

    $regionLabel = (string) ($regions[$data['linode_region'] ?? ''] ?? ($data['linode_region'] ?? ''));

    // The specs only: the plan's name and price are the provider's, not
    // something the customer bought from us.
    $specLine = [];
    if ($vcpus > 0) { $specLine[] = $vcpus.' vCPU'; }
    if ($memory > 0) { $specLine[] = ($memory >= 1024 ? rtrim(rtrim(number_format($memory / 1024, 1, '.', ''), '0'), '.') . ' GB' : $memory . ' MB').' RAM'; }
    if ($disk > 0) { $specLine[] = ($disk >= 1024 ? round($disk / 1024) . ' GB' : $disk . ' MB').' disk'; }
    $specLine = implode(' · ', $specLine);

    $sshCommand = $ipv4 !== '' ? 'ssh root@'.$ipv4 : ($hostname !== '' ? 'ssh root@'.$hostname : '');

    // Transfer against the plan's allowance, from the last poll.
    $bwUsedMb = (int) ($service->bw_usage ?? 0);
    $bwLimitMb = (int) ($service->bw_limit ?? 0);
    $bwPercent = $bwLimitMb > 0 ? (int) round($bwUsedMb / $bwLimitMb * 100) : null;
    $bwBar = $bwPercent === null ? 0 : min(100, $bwPercent);
    $formatMb = function (int $mb): string {
        return $mb >= 1024
            ? rtrim(rtrim(number_format($mb / 1024, 2, '.', ''), '0'), '.').' GB'
            : $mb.' MB';
    };
    $billableGb = (int) ($data['linode_transfer_billable'] ?? 0);

    // Addresses the rDNS forms can act on: the last synced list, else the
    // primary addresses the module recorded.
    $ipRows = [];
    foreach ((array) ($data['linode_ips'] ?? []) as $ip) {
        if (is_array($ip) && !empty($ip['address']) && ($ip['public'] ?? true)) {
            $ipRows[] = $ip;
        }
    }
    if ($ipRows === []) {
        if ($ipv4 !== '') {
            $ipRows[] = ['address' => $ipv4, 'type' => 'ipv4', 'public' => true, 'rdns' => ''];
        }
        $ipv6 = trim(explode('/', (string) ($data['linode_ipv6'] ?? ''))[0]);
        if ($ipv6 !== '') {
            $ipRows[] = ['address' => $ipv6, 'type' => 'ipv6', 'public' => true, 'rdns' => ''];
        }
    }
    $ipRows = array_slice($ipRows, 0, 8);

    // The provider's default reverse DNS names the upstream network; show it
    // as "default" rather than printing it.
    $isDefaultRdns = function (string $rdns): bool {
        $rdns = strtolower(trim($rdns));

        return $rdns !== '' && (str_ends_with($rdns, 'linodeusercontent.com') || str_ends_with($rdns, 'members.linode.com'));
    };
@endphp

<style>
    .vps-cards{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px;margin-bottom:20px;align-items:stretch}
    .vps-cards > .pn-card{margin-bottom:0;min-width:0}
    .vps-cards > .pn-card:last-child:nth-child(odd){grid-column:1 / -1}
    .vps-rdns{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
    .vps-rdns .pn-code{flex:0 1 auto;min-width:0;max-width:100%;overflow-wrap:anywhere}
    .vps-rdns .form-control{flex:1 1 140px;min-width:120px;max-width:none}
    @media (max-width: 900px){.vps-cards{grid-template-columns:minmax(0,1fr)}}
</style>

<div class="vps-cards">

    {{-- What the server is. --}}
    <div class="pn-card" style="margin-bottom:0;">
        <div class="pn-card-header">
            <span class="pn-card-title">{{ $brand }} server</span>
            <span class="badge {{ $badge }}">{{ $statusLabel }}</span>
        </div>
        <div class="pn-card-body">
            <ul class="pn-detail-list" style="margin:0;">
                <li><span class="key">Hostname</span><span class="val">{{ $hostname !== '' ? $hostname : '#'.$id }}</span></li>
                <li><span class="key">Instance ID</span><span class="val"><span class="pn-code">{{ $id }}</span></span></li>
                <li><span class="key">Username</span><span class="val"><span class="pn-code">{{ $service->username ?: 'root' }}</span></span></li>
                <li><span class="key">Region</span><span class="val">{{ $regionLabel !== '' ? $regionLabel : '—' }}</span></li>
                <li><span class="key">Image</span><span class="val">{{ $imageLabel !== '' ? $imageLabel : '—' }}</span></li>
                @if($specLine !== '')
                <li><span class="key">Specs</span><span class="val">{{ $specLine }}</span></li>
                @endif
                @if(!empty($data['linode_created_at']))
                <li><span class="key">Created</span><span class="val">{{ \Illuminate\Support\Carbon::parse($data['linode_created_at'])->format(config('app.date_format', 'Y-m-d') ?: 'Y-m-d') }}</span></li>
                @endif
            </ul>
        </div>
    </div>

    {{-- What it is using, and what the plan allows. --}}
    <div class="pn-card" style="margin-bottom:0;">
        <div class="pn-card-header"><span class="pn-card-title">Usage &amp; billing</span></div>
        <div class="pn-card-body">
            <ul class="pn-detail-list" style="margin:0;">
                <li><span class="key">Transfer used</span><span class="val">{{ $bwUsedMb > 0 || $bwLimitMb > 0 ? $formatMb($bwUsedMb) : '—' }}@if($bwLimitMb > 0) of {{ $formatMb($bwLimitMb) }}@endif</span></li>
                @if($billableGb > 0)
                <li><span class="key">Over the included transfer</span><span class="val">{{ $billableGb }} GB</span></li>
                @endif
                <li><span class="key">Plan allows</span><span class="val">{{ $specLine !== '' ? $specLine : '—' }}@if((int) ($specs['transfer'] ?? 0) > 0) · {{ (int) $specs['transfer'] }} GB transfer @endif</span></li>
            </ul>

            @if($bwPercent !== null)
            <div style="margin-top:12px;">
                <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--muted);margin-bottom:4px;"><span>Transfer this month</span><span>{{ $bwPercent }}%</span></div>
                <div style="height:8px;border-radius:99px;background:var(--border);overflow:hidden;">
                    <div style="height:100%;width:{{ $bwBar }}%;background:{{ $bwPercent >= 90 ? '#dc2626' : ($bwPercent >= 75 ? '#d97706' : '#2563eb') }};"></div>
                </div>
            </div>
            @endif

            <p class="text-muted text-sm" style="margin:12px 0 0;">Figures come from the last hourly poll - use Refresh status for the current ones. CPU is live in the tiles above. The API does not report RAM or disk in use, so the plan's allowance is shown.</p>
        </div>
    </div>

    {{-- How to reach it. --}}
    <div class="pn-card" style="margin-bottom:0;">
        <div class="pn-card-header"><span class="pn-card-title">Access &amp; DNS</span></div>
        <div class="pn-card-body">
            <ul class="pn-detail-list" style="margin:0;">
                <li><span class="key">Primary IPv4</span><span class="val"><span class="pn-code">{{ $ipv4 !== '' ? $ipv4 : 'pending' }}</span></span></li>
                @if(!empty($data['linode_ipv6']))
                <li><span class="key">IPv6</span><span class="val"><span class="pn-code">{{ $data['linode_ipv6'] }}</span></span></li>
                @endif
                @if($sshCommand !== '')
                <li>
                    <span class="key">SSH</span>
                    <span class="val" style="display:flex;align-items:center;gap:8px;justify-content:flex-end;">
                        <span class="pn-code">{{ $sshCommand }}</span>
                        <button type="button" class="btn btn-default btn-sm" data-copy="{{ $sshCommand }}" onclick="pnlcsCopy(this)">Copy</button>
                    </span>
                </li>
                @endif
            </ul>

            @if(isset($actions['serverRdns']) && $ipRows !== [])
            <div style="margin-top:16px;">
                <div class="text-muted text-sm" style="font-weight:600;margin-bottom:6px;">Reverse DNS</div>
                @foreach($ipRows as $ip)
                @php($currentRdns = (string) ($ip['rdns'] ?? ''))
                <form method="POST" action="{{ route('client.services.module-function', [$service, 'serverRdns']) }}" class="vps-rdns" style="margin-bottom:8px;">
                    @csrf
                    <input type="hidden" name="address" value="{{ $ip['address'] }}">
                    <span class="pn-code">{{ $ip['address'] }}</span>
                    <input type="text" name="rdns" value="{{ $isDefaultRdns($currentRdns) ? '' : $currentRdns }}" placeholder="hostname.example.com" class="form-control" aria-label="Reverse DNS for {{ $ip['address'] }}">
                    <button type="submit" class="btn btn-default btn-sm">Save rDNS</button>
                    @if($isDefaultRdns($currentRdns))
                    <span class="text-muted text-sm">default</span>
                    @endif
                </form>
                @endforeach
                <p class="text-muted text-sm" style="margin:0;">Forward DNS must already point at the address. Leave the field empty to reset to the default.</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Power and identity. --}}
    <div class="pn-card" style="margin-bottom:0;">
        <div class="pn-card-header"><span class="pn-card-title">Controls</span></div>
        <div class="pn-card-body">
            @if($canManage && $actions !== [])
            <div style="display:flex;flex-wrap:wrap;gap:8px;">
                @if(isset($actions['serverBoot']))
                <form method="POST" action="{{ route('client.services.module-function', [$service, 'serverBoot']) }}" onsubmit="return pnConfirm(event, @js($actions['serverBoot']['confirm']))">
                    @csrf
                    <button type="submit" class="btn btn-default btn-sm">Boot instance</button>
                </form>
                @endif
                @if(isset($actions['serverReboot']))
                <form method="POST" action="{{ route('client.services.module-function', [$service, 'serverReboot']) }}" onsubmit="return pnConfirm(event, @js($actions['serverReboot']['confirm']))">
                    @csrf
                    <button type="submit" class="btn btn-default btn-sm">Reboot</button>
                </form>
                @endif
                @if(isset($actions['serverShutdown']))
                <form method="POST" action="{{ route('client.services.module-function', [$service, 'serverShutdown']) }}" onsubmit="return pnConfirm(event, @js($actions['serverShutdown']['confirm']))">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Shut down</button>
                </form>
                @endif
                @if(isset($actions['serverRefresh']))
                <form method="POST" action="{{ route('client.services.module-function', [$service, 'serverRefresh']) }}">
                    @csrf
                    <button type="submit" class="btn btn-default btn-sm">Refresh status</button>
                </form>
                @endif
            </div>

            @if(isset($actions['serverRename']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'serverRename']) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-top:16px;">
                @csrf
                <label for="server-hostname" class="text-muted text-sm" style="margin:0;">Hostname</label>
                <input id="server-hostname" type="text" name="new_hostname" value="{{ $hostname }}" maxlength="64" class="form-control" style="max-width:260px;" required>
                <button type="submit" class="btn btn-default btn-sm">Save hostname</button>
            </form>
            @endif

            @if(isset($actions['serverPassword']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'serverPassword']) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-top:12px;">
                @csrf
                <input type="password" name="new_password" minlength="10" autocomplete="new-password" placeholder="New root password" class="form-control" style="max-width:220px;" required>
                <input type="password" name="new_password_confirmation" minlength="10" autocomplete="new-password" placeholder="Repeat password" class="form-control" style="max-width:220px;" required>
                <button type="submit" class="btn btn-default btn-sm">Reset root password</button>
            </form>
            @endif
            @elseif(! $canManage)
            <p class="text-muted text-sm" style="margin:0;">Management actions are available while the service is active.</p>
            @endif

            <p class="text-muted text-sm" style="margin:12px 0 0;">The instance keeps billing while it is powered off.</p>
        </div>
    </div>

    {{-- Snapshots. --}}
    <div class="pn-card" style="margin-bottom:0;">
        <div class="pn-card-header"><span class="pn-card-title">Snapshots</span></div>
        <div class="pn-card-body">
            @if($canManage && $actions !== [])
            @if(isset($actions['serverSnapshot']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'serverSnapshot']) }}" onsubmit="return pnConfirm(event, @js($actions['serverSnapshot']['confirm']))">
                @csrf
                <button type="submit" class="btn btn-default btn-sm">Take snapshot</button>
            </form>
            @endif

            @if(isset($actions['serverRestore']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'serverRestore']) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-top:16px;">
                @csrf
                <span class="text-muted text-sm" style="flex-basis:100%;">Restore the latest snapshot over the disk. Everything written since it was taken is lost.</span>
                <input type="text" name="confirm" placeholder="Type {{ $confirmWord }} to confirm" class="form-control" style="max-width:260px;" required>
                <button type="submit" class="btn btn-danger btn-sm">Restore latest snapshot</button>
            </form>
            @endif
            @endif

            <p class="text-muted text-sm" style="margin:12px 0 0;">One manual snapshot is kept per instance; a new one replaces the previous.</p>
        </div>
    </div>

    {{-- Reinstall. --}}
    <div class="pn-card" style="margin-bottom:0;">
        <div class="pn-card-header"><span class="pn-card-title">Reinstall</span></div>
        <div class="pn-card-body">
            @if($canManage && isset($actions['serverRebuild']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'serverRebuild']) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                @csrf
                <span class="text-muted text-sm" style="flex-basis:100%;">Erase the disk and install the image again. This cannot be undone.</span>
                @if($images !== [])
                <select name="image" class="form-control" style="max-width:280px;" aria-label="Operating system">
                    @foreach($images as $imageToken => $imageOptionLabel)
                    <option value="{{ $imageToken }}" @selected($currentImageToken === (string) $imageToken)>{{ $imageOptionLabel }}</option>
                    @endforeach
                </select>
                @endif
                <input type="password" name="new_password" minlength="10" autocomplete="new-password" placeholder="New root password (blank = generated + emailed)" class="form-control" style="max-width:320px;">
                <input type="text" name="confirm" placeholder="Type {{ $confirmWord }} to confirm" class="form-control" style="max-width:260px;" required>
                <button type="submit" class="btn btn-danger btn-sm">Reinstall server</button>
            </form>
            @elseif(! $canManage)
            <p class="text-muted text-sm" style="margin:0;">Actions are available while the service is active.</p>
            @endif
        </div>
    </div>
</div>

<script>
function pnlcsCopy(button) {
    var text = button.getAttribute('data-copy') || '';
    function done(ok) {
        button.textContent = ok ? 'Copied' : 'Copy failed';
        setTimeout(function () { button.textContent = 'Copy'; }, 1500);
    }
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(function () { done(true); }, function () { done(false); });
        return;
    }
    var field = document.createElement('textarea');
    field.value = text;
    document.body.appendChild(field);
    field.select();
    var ok = false;
    try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
    document.body.removeChild(field);
    done(ok);
}
</script>
