@extends('cloudzy-preview.layout')

@section('preview')
{{-- Demo data on purpose. --}}
<div class="pn-card">
    <div class="pn-card-header">
        <h2 class="pn-card-title">Invoice #2027-0214</h2>
        <span class="badge badge-unpaid">Unpaid</span>
    </div>
    <table class="pn-table">
        <thead><tr><th>Description</th><th>Qty</th><th style="text-align:right;">Unit</th><th style="text-align:right;">Amount</th></tr></thead>
        <tbody>
            <tr><td>Cloud VPS — 2 GB</td><td>1</td><td style="text-align:right;">$12.00</td><td style="text-align:right;">$12.00</td></tr>
            <tr><td>Daily backup add-on</td><td>1</td><td style="text-align:right;">$2.00</td><td style="text-align:right;">$2.00</td></tr>
            <tr><td>Domain renewal example.com</td><td>1</td><td style="text-align:right;">$18.00</td><td style="text-align:right;">$18.00</td></tr>
        </tbody>
    </table>
    <div style="display:flex;justify-content:flex-end;gap:32px;margin-top:18px;font-size:14px;">
        <div>Subtotal<br><strong>$32.00</strong></div>
        <div>Tax (20%)<br><strong>$6.40</strong></div>
        <div>Total due<br><strong>$38.40</strong></div>
    </div>
    <div style="display:flex;gap:10px;margin-top:20px;flex-wrap:wrap;">
        <button type="button" class="btn">Pay with card</button>
        <button type="button" class="btn btn-outline">Pay from credit</button>
        <button type="button" class="btn btn-outline">Download PDF</button>
    </div>
</div>

<div class="pn-alert pn-alert-warning"><span>Due date: Feb 21, 2027 — services suspend three days after an unpaid due date.</span></div>
@endsection
