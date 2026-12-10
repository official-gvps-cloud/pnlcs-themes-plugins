{{-- GVPS Linode product settings: what the customer is sold and where it runs. --}}
<div class="card" data-module-card="linode" style="margin-bottom:15px;display:none;">
    <div class="card-header">
        <strong>Linode</strong>
        <span style="font-size:11px;color:#888;">&mdash; instance, region and image for this product</span>
    </div>
    <div class="card-body">
        <input type="hidden" name="linode_section" value="1">

        @if($catalogError)
            <p style="font-size:12px;color:#9a6700;background:#fff8c5;border:1px solid #eac54f;border-radius:6px;padding:8px 10px;margin:0 0 12px;">
                {{ $catalogError }}
            </p>
        @endif

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px;">
            <div class="form-group" style="margin:0;">
                <label class="form-label" style="font-size:11px;">Region</label>
                @if(!empty($regions))
                    @php($saved = (string) ($cfg['linode_region'] ?? ''))
                    <select name="linode_region" class="form-control" style="font-size:12px;">
                        <option value="">&mdash; default from server &mdash;</option>
                        @if($saved !== '' && ! array_key_exists($saved, $regions))
                            <option value="{{ $saved }}" selected>{{ $saved }} (not in the current catalog)</option>
                        @endif
                        @foreach($regions as $id => $label)
                            <option value="{{ $id }}" @selected($saved === $id)>{{ $label }}</option>
                        @endforeach
                    </select>
                @else
                    <input type="text" name="linode_region" value="{{ $cfg['linode_region'] ?? '' }}" class="form-control" style="font-size:12px;" placeholder="us-east">
                @endif
            </div>

            <div class="form-group" style="margin:0;">
                <label class="form-label" style="font-size:11px;">Instance type</label>
                @if(!empty($types))
                    @php($saved = (string) ($cfg['linode_type'] ?? ''))
                    <select name="linode_type" class="form-control" style="font-size:12px;">
                        <option value="">&mdash; default from server &mdash;</option>
                        @if($saved !== '' && ! array_key_exists($saved, $types))
                            <option value="{{ $saved }}" selected>{{ $saved }} (not in the current catalog)</option>
                        @endif
                        @foreach($types as $id => $label)
                            <option value="{{ $id }}" @selected($saved === $id)>{{ $label }}</option>
                        @endforeach
                    </select>
                @else
                    <input type="text" name="linode_type" value="{{ $cfg['linode_type'] ?? '' }}" class="form-control" style="font-size:12px;" placeholder="g6-standard-2">
                @endif
            </div>

            <div class="form-group" style="margin:0;">
                <label class="form-label" style="font-size:11px;">Image (OS)</label>
                @if(!empty($images))
                    @php($saved = (string) ($cfg['linode_image'] ?? ''))
                    <select name="linode_image" class="form-control" style="font-size:12px;">
                        <option value="">&mdash; default from server &mdash;</option>
                        @if($saved !== '' && ! array_key_exists($saved, $images))
                            <option value="{{ $saved }}" selected>{{ $saved }} (not in the current catalog)</option>
                        @endif
                        @foreach($images as $id => $label)
                            <option value="{{ $id }}" @selected($saved === $id)>{{ $label }}</option>
                        @endforeach
                    </select>
                @else
                    <input type="text" name="linode_image" value="{{ $cfg['linode_image'] ?? '' }}" class="form-control" style="font-size:12px;" placeholder="linode/ubuntu24-04">
                @endif
            </div>

            <div class="form-group" style="margin:0;">
                <label class="form-label" style="font-size:11px;">Firewall ID <span style="color:#888;font-weight:400;">(optional)</span></label>
                <input type="text" name="linode_firewall_id" value="{{ $cfg['linode_firewall_id'] ?? '' }}" class="form-control" style="font-size:12px;" placeholder="12345">
            </div>

            <div class="form-group" style="margin:0;">
                <label class="form-label" style="font-size:11px;">Swap size MB <span style="color:#888;font-weight:400;">(optional)</span></label>
                <input type="number" name="linode_swap_size" value="{{ $cfg['linode_swap_size'] ?? '' }}" class="form-control" style="font-size:12px;" placeholder="512" min="0">
            </div>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:18px;margin:12px 0;">
            <label style="display:flex;align-items:center;gap:6px;font-size:13px;font-weight:400;cursor:pointer;">
                <input type="checkbox" name="linode_backups" value="1" @checked(!empty($cfg['linode_backups']))>
                Enable Linode backups
            </label>
            <label style="display:flex;align-items:center;gap:6px;font-size:13px;font-weight:400;cursor:pointer;">
                <input type="checkbox" name="linode_private_ip" value="1" @checked(!empty($cfg['linode_private_ip']))>
                Assign a private IPv4
            </label>
        </div>

        <div class="form-group" style="margin-bottom:12px;">
            <label class="form-label" style="font-size:11px;">SSH public keys <span style="color:#888;font-weight:400;">(one per line, optional)</span></label>
            <textarea name="linode_ssh_keys" rows="3" class="form-control" style="font-size:12px;font-family:monospace;" placeholder="ssh-ed25519 AAAA... you@example.com">{{ $cfg['linode_ssh_keys'] ?? '' }}</textarea>
            <div style="font-size:11px;color:#888;margin-top:4px;">When keys are given, they are installed on the instance alongside the generated root password.</div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
            <label class="form-label" style="font-size:11px;">Cloud-init user data <span style="color:#888;font-weight:400;">(optional)</span></label>
            <textarea name="linode_user_data" rows="3" class="form-control" style="font-size:12px;font-family:monospace;" placeholder="#cloud-config&#10;packages:&#10;  - nginx">{{ $cfg['linode_user_data'] ?? '' }}</textarea>
        </div>
    </div>
</div>

<script>
(function () {
    function ready() {
        var moduleSelect = document.querySelector('select[name="server_type"]');
        var card = document.querySelector('[data-module-card="linode"]');
        if (! moduleSelect || ! card) { return; }
        function apply() {
            var on = moduleSelect.value === 'linode';
            card.style.display = on ? '' : 'none';
            card.querySelectorAll('input,select,textarea').forEach(function (field) { field.disabled = ! on; });
        }
        moduleSelect.addEventListener('change', apply);
        apply();
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', ready);
    } else {
        ready();
    }
})();
</script>
