@extends('cloudzy-preview.layout')

@section('preview')
{{-- Demo data on purpose: the builder previews the design, not the account. --}}
<p class="pn-page-subtitle" style="margin-bottom:18px;">Everything looks right? Save the style.</p>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:22px;">
    <div class="pn-stat"><div class="pn-stat-icon"><i class="ri-server-line"></i></div><strong>4</strong><div class="cza-note">Active services</div></div>
    <div class="pn-stat"><div class="pn-stat-icon"><i class="ri-global-line"></i></div><strong>7</strong><div class="cza-note">Domains</div></div>
    <div class="pn-stat"><div class="pn-stat-icon"><i class="ri-receipt-line"></i></div><strong>1</strong><div class="cza-note">Unpaid invoice</div></div>
    <div class="pn-stat"><div class="pn-stat-icon"><i class="ri-lifebuoy-line"></i></div><strong>2</strong><div class="cza-note">Open tickets</div></div>
</div>

<div class="pn-card">
    <div class="pn-card-header"><h2 class="pn-card-title">Your services</h2><span class="badge badge-active">Active</span></div>
    <table class="pn-table">
        <thead><tr><th>Service</th><th>Plan</th><th>Status</th><th>Next due</th></tr></thead>
        <tbody>
            <tr><td>cloud-01.example.com</td><td>Cloud VPS — 2 GB</td><td><span class="badge badge-active">Active</span></td><td>Feb 14, 2027</td></tr>
            <tr><td>staging.example.com</td><td>Starter hosting</td><td><span class="badge badge-active">Active</span></td><td>Mar 02, 2027</td></tr>
            <tr><td>mail.example.com</td><td>Email forward</td><td><span class="badge badge-pending">Pending</span></td><td>—</td></tr>
        </tbody>
    </table>
</div>

<div class="pn-card">
    <div class="pn-card-header"><h2 class="pn-card-title">Latest invoice</h2><span class="badge badge-unpaid">Unpaid</span></div>
    <table class="pn-table">
        <thead><tr><th>Description</th><th style="text-align:right;">Amount</th></tr></thead>
        <tbody>
            <tr><td>Cloud VPS — 2 GB · Feb 2027</td><td style="text-align:right;">$12.00</td></tr>
            <tr><td>Daily backup add-on</td><td style="text-align:right;">$2.00</td></tr>
        </tbody>
    </table>
    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;">
        <strong>Total: $14.00</strong>
        <button type="button" class="btn">Pay now</button>
    </div>
</div>

<div class="pn-alert pn-alert-info"><span>A demo info banner — colours come straight from your tokens.</span></div>
@endsection
