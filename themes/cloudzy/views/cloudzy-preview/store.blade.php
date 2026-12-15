@extends('cloudzy-preview.layout')

@section('preview')
{{-- Demo data on purpose. --}}
<h2 class="pn-page-title" style="margin-bottom:6px;">Order a new service</h2>
<p class="pn-page-subtitle" style="margin-bottom:22px;">Product cards, prices and badges from your tokens.</p>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px;">
    <div class="pn-card" style="margin:0;">
        <span class="badge">Starter</span>
        <div style="font-size:26px;font-weight:800;margin:12px 0 2px;">$3.99 <span style="font-size:13px;font-weight:500;color:var(--cz-muted);">/mo</span></div>
        <ul style="list-style:none;padding:0;margin:14px 0 18px;display:flex;flex-direction:column;gap:7px;font-size:13px;">
            <li>1 GB RAM · 0.5 vCPU</li><li>5 GB NVMe storage</li><li>20 GB bandwidth</li><li>2 apps</li>
        </ul>
        <button type="button" class="btn" style="width:100%;justify-content:center;">Order now</button>
    </div>
    <div class="pn-card" style="margin:0;border-color:var(--cz-primary);box-shadow:var(--cz-shadow);">
        <span class="badge badge-active">Most popular</span>
        <div style="font-size:26px;font-weight:800;margin:12px 0 2px;">$6.99 <span style="font-size:13px;font-weight:500;color:var(--cz-muted);">/mo</span></div>
        <ul style="list-style:none;padding:0;margin:14px 0 18px;display:flex;flex-direction:column;gap:7px;font-size:13px;">
            <li>2 GB RAM · 1 vCPU</li><li>50 GB NVMe storage</li><li>50 GB bandwidth</li><li>4 apps · 5 sites</li>
        </ul>
        <button type="button" class="btn" style="width:100%;justify-content:center;">Order now</button>
    </div>
    <div class="pn-card" style="margin:0;">
        <span class="badge">Pro</span>
        <div style="font-size:26px;font-weight:800;margin:12px 0 2px;">$12.99 <span style="font-size:13px;font-weight:500;color:var(--cz-muted);">/mo</span></div>
        <ul style="list-style:none;padding:0;margin:14px 0 18px;display:flex;flex-direction:column;gap:7px;font-size:13px;">
            <li>4 GB RAM · 2 vCPU</li><li>150 GB NVMe storage</li><li>Unmetered bandwidth</li><li>10 apps · 10 sites</li>
        </ul>
        <button type="button" class="btn btn-outline" style="width:100%;justify-content:center;">Order now</button>
    </div>
</div>

<div class="pn-card" style="margin-top:22px;">
    <div class="pn-card-header"><h2 class="pn-card-title">Configurable options</h2></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div><label class="form-label" style="display:block;margin-bottom:6px;">Operating system</label>
        <select class="form-control"><option>Ubuntu 24.04 LTS</option><option>Debian 12</option><option>AlmaLinux 9</option></select></div>
        <div><label class="form-label" style="display:block;margin-bottom:6px;">Location</label>
        <select class="form-control"><option>Falkenstein, DE</option><option>Ashburn, US</option></select></div>
        <div><label class="form-label" style="display:block;margin-bottom:6px;">Daily backups</label>
        <input type="text" class="form-control" value="+$2.00 /month" readonly></div>
        <div><label class="form-label" style="display:block;margin-bottom:6px;">Quantity</label>
        <input type="number" class="form-control" value="1"></div>
    </div>
    <div style="display:flex;justify-content:flex-end;margin-top:18px;"><button type="button" class="btn">Continue to checkout</button></div>
</div>
@endsection
