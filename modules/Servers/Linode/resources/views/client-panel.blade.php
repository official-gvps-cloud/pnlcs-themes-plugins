{{-- The customer's Linode instance, as recorded by the provisioning module. --}}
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
    $images = (array) ($images ?? []);
    $currentImage = (string) ($data['linode_image'] ?? '');
@endphp

<div class="pn-card" style="margin-bottom:20px;">
    <div class="pn-card-header">
        <span class="pn-card-title" style="display:flex;align-items:center;gap:8px;">
            Linode instance
            <span class="badge {{ $badge }}">{{ $statusLabel }}</span>
        </span>
    </div>
    <div class="pn-card-body">
        <ul class="pn-detail-list" style="margin:0;">
            <li><span class="key">Hostname</span><span class="val">{{ $hostname !== '' ? $hostname : '#'.$id }}</span></li>
            <li><span class="key">Instance ID</span><span class="val"><span class="pn-code">{{ $id }}</span></span></li>
            <li><span class="key">Username</span><span class="val"><span class="pn-code">{{ $service->username ?: 'root' }}</span></span></li>
            <li><span class="key">Primary IPv4</span><span class="val"><span class="pn-code">{{ $ipv4 !== '' ? $ipv4 : 'pending' }}</span></span></li>
            @if(!empty($data['linode_ipv6']))
            <li><span class="key">IPv6</span><span class="val"><span class="pn-code">{{ $data['linode_ipv6'] }}</span></span></li>
            @endif
            <li><span class="key">Region</span><span class="val">{{ $data['linode_region'] ?? '—' }}</span></li>
            <li><span class="key">Plan</span><span class="val">{{ $data['linode_type'] ?? '—' }}</span></li>
            <li><span class="key">Image</span><span class="val">{{ $data['linode_image'] ?? '—' }}</span></li>
            @if($memory > 0 || $vcpus > 0 || $disk > 0)
            <li><span class="key">Resources</span><span class="val">{{ $vcpus }} vCPU · {{ $memory >= 1024 ? rtrim(rtrim(number_format($memory / 1024, 1, '.', ''), '0'), '.') . ' GB' : $memory . ' MB' }} RAM · {{ $disk >= 1024 ? round($disk / 1024) . ' GB' : $disk . ' MB' }} disk</span></li>
            @endif
        </ul>

        @if($canManage && $actions !== [])
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:16px;">
            @if(isset($actions['linodeBoot']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'linodeBoot']) }}" onsubmit="return pnConfirm(event, @js($actions['linodeBoot']['confirm']))">
                @csrf
                <button type="submit" class="btn btn-default btn-sm">Boot instance</button>
            </form>
            @endif
            @if(isset($actions['linodeReboot']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'linodeReboot']) }}" onsubmit="return pnConfirm(event, @js($actions['linodeReboot']['confirm']))">
                @csrf
                <button type="submit" class="btn btn-default btn-sm">Reboot</button>
            </form>
            @endif
            @if(isset($actions['linodeShutdown']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'linodeShutdown']) }}" onsubmit="return pnConfirm(event, @js($actions['linodeShutdown']['confirm']))">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Shut down</button>
            </form>
            @endif
            @if(isset($actions['linodeRescue']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'linodeRescue']) }}" onsubmit="return pnConfirm(event, @js($actions['linodeRescue']['confirm']))">
                @csrf
                <button type="submit" class="btn btn-default btn-sm">Rescue mode</button>
            </form>
            @endif
            @if(isset($actions['linodeSnapshot']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'linodeSnapshot']) }}" onsubmit="return pnConfirm(event, @js($actions['linodeSnapshot']['confirm']))">
                @csrf
                <button type="submit" class="btn btn-default btn-sm">Take snapshot</button>
            </form>
            @endif
            @if(isset($actions['linodeRefresh']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'linodeRefresh']) }}">
                @csrf
                <button type="submit" class="btn btn-default btn-sm">Refresh status</button>
            </form>
            @endif
        </div>

        @if(isset($actions['linodeRename']))
        <form method="POST" action="{{ route('client.services.module-function', [$service, 'linodeRename']) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-top:16px;">
            @csrf
            <label for="linode-hostname" class="text-muted text-sm" style="margin:0;">Hostname</label>
            <input id="linode-hostname" type="text" name="new_hostname" value="{{ $hostname }}" maxlength="64" class="form-control" style="max-width:260px;" required>
            <button type="submit" class="btn btn-default btn-sm">Save hostname</button>
        </form>
        @endif

        @if(isset($actions['linodePassword']))
        <form method="POST" action="{{ route('client.services.module-function', [$service, 'linodePassword']) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-top:12px;">
            @csrf
            <input type="password" name="new_password" minlength="10" autocomplete="new-password" placeholder="New root password" class="form-control" style="max-width:220px;" required>
            <input type="password" name="new_password_confirmation" minlength="10" autocomplete="new-password" placeholder="Repeat password" class="form-control" style="max-width:220px;" required>
            <button type="submit" class="btn btn-default btn-sm">Reset root password</button>
        </form>
        @endif

        @if(isset($actions['linodeRestore']) || isset($actions['linodeRebuild']))
        <details style="margin-top:16px;">
            <summary class="text-muted text-sm" style="cursor:pointer;">Advanced / destructive actions</summary>
            @if(isset($actions['linodeRestore']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'linodeRestore']) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-top:12px;">
                @csrf
                <span class="text-muted text-sm" style="flex-basis:100%;">Restore the latest snapshot over the disk. Everything written since it was taken is lost.</span>
                <input type="text" name="confirm" placeholder="Type {{ $confirmWord }} to confirm" class="form-control" style="max-width:260px;" required>
                <button type="submit" class="btn btn-danger btn-sm">Restore latest snapshot</button>
            </form>
            @endif
            @if(isset($actions['linodeRebuild']))
            <form method="POST" action="{{ route('client.services.module-function', [$service, 'linodeRebuild']) }}" style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-top:12px;">
                @csrf
                <span class="text-muted text-sm" style="flex-basis:100%;">Erase the disk and install the image again. This cannot be undone.</span>
                @if($images !== [])
                <select name="image" class="form-control" style="max-width:280px;" aria-label="Operating system">
                    @if($currentImage !== '' && ! array_key_exists($currentImage, $images))
                    <option value="{{ $currentImage }}" selected>{{ $currentImage }} (current)</option>
                    @endif
                    @foreach($images as $imageId => $imageLabel)
                    <option value="{{ $imageId }}" @selected($currentImage === (string) $imageId)>{{ $imageLabel }}</option>
                    @endforeach
                </select>
                @else
                <input type="text" name="image" value="{{ $currentImage }}" placeholder="linode/ubuntu24.04" class="form-control" style="max-width:220px;">
                @endif
                <input type="password" name="new_password" minlength="10" autocomplete="new-password" placeholder="New root password (blank = generated + emailed)" class="form-control" style="max-width:320px;">
                <input type="text" name="confirm" placeholder="Type {{ $confirmWord }} to confirm" class="form-control" style="max-width:260px;" required>
                <button type="submit" class="btn btn-danger btn-sm">Reinstall server</button>
            </form>
            @endif
        </details>
        @endif

        <p class="text-muted text-sm" style="margin:12px 0 0;">Linode keeps one manual snapshot per instance; a new one replaces the previous. The instance keeps billing while it is powered off.</p>
        @elseif(! $canManage)
        <p class="text-muted text-sm" style="margin:12px 0 0;">Management actions are available while the service is active.</p>
        @endif

    </div>
</div>
