@extends('cloudzy-preview.layout')

@section('preview')
{{-- Demo data on purpose. --}}
<div class="pn-card">
    <div class="pn-card-header"><h2 class="pn-card-title">My services</h2><a href="#" class="btn btn-outline">Order new service</a></div>
    <table class="pn-table">
        <thead><tr><th>Service</th><th>Product</th><th>Status</th><th>Bandwidth</th><th>Renews</th></tr></thead>
        <tbody>
            <tr><td>cloud-01.example.com</td><td>Cloud VPS — 2 GB</td><td><span class="badge badge-active">Active</span></td><td>120 / 1000 GB</td><td>Feb 14, 2027</td></tr>
            <tr><td>staging.example.com</td><td>Starter hosting</td><td><span class="badge badge-active">Active</span></td><td>8 / 20 GB</td><td>Mar 02, 2027</td></tr>
            <tr><td>legacy.example.org</td><td>Starter hosting</td><td><span class="badge badge-suspended">Suspended</span></td><td>—</td><td>—</td></tr>
        </tbody>
    </table>
    <div style="display:flex;gap:10px;margin-top:18px;flex-wrap:wrap;">
        <button type="button" class="btn">Manage</button>
        <button type="button" class="btn btn-outline">Reboot</button>
        <button type="button" class="btn btn-outline">Console</button>
    </div>
</div>

<div class="pn-card">
    <div class="pn-card-header"><h2 class="pn-card-title">Usage this month</h2></div>
    <table class="pn-table">
        <thead><tr><th>Metric</th><th style="text-align:right;">Used</th><th style="text-align:right;">Allowance</th></tr></thead>
        <tbody>
            <tr><td>Disk</td><td style="text-align:right;">18.2 GB</td><td style="text-align:right;">40 GB</td></tr>
            <tr><td>Network transfer</td><td style="text-align:right;">120 GB</td><td style="text-align:right;">1000 GB</td></tr>
            <tr><td>Memory</td><td style="text-align:right;">0.9 GB</td><td style="text-align:right;">2 GB</td></tr>
        </tbody>
    </table>
</div>
@endsection
