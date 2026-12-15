@extends('cloudzy-preview.layout')

@section('preview')
{{-- Demo sign-in card: the standalone auth pages get the same tokens via
     the studio's head hook, so this previews what customers see there. --}}
<div style="max-width:420px;margin:40px auto 0;">
    <div class="pn-card">
        <h2 class="pn-card-title" style="margin-bottom:4px;">Welcome back</h2>
        <p class="pn-page-subtitle" style="margin-bottom:18px;">Sign in to your account.</p>
        <div style="display:flex;flex-direction:column;gap:12px;">
            <input type="text" class="form-control" value="you@example.com" aria-label="Email">
            <input type="password" class="form-control" value="••••••••" aria-label="Password">
            <button type="button" class="btn" style="justify-content:center;">Sign in</button>
        </div>
        <div style="display:flex;justify-content:space-between;margin-top:14px;font-size:12.5px;">
            <a href="#">Forgot password?</a>
            <a href="#">Create an account</a>
        </div>
    </div>
    <div class="pn-alert pn-alert-success"><span>Demo form — nothing here submits.</span></div>
</div>
@endsection
