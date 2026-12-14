@extends('admin.layouts.app')

@section('title', $title ?? 'Cloudzy Studio')

@section('content')
<link rel="stylesheet" href="{{ url('cloudzy-studio/assets/admin.css') }}">
<div class="cz-admin">
    <header class="cz-admin__head">
        <div class="cz-admin__brand">
            <span class="cz-admin__mark" aria-hidden="true">C</span>
            <div>
                <h1>{{ $heading ?? 'Cloudzy Studio' }}</h1>
                <p>{{ $subheading ?? 'Palette, layout and page control for the Cloudzy theme.' }}</p>
            </div>
        </div>
        <div class="cz-admin__meta">
            <span class="cza-chip"><i></i> PNLCS 1.37</span>
            <span class="cza-chip">v1.0.2</span>
        </div>
    </header>

    <nav class="cz-admin__tabs" aria-label="Cloudzy Studio">
        <a class="cz-admin__tab {{ request()->routeIs('cloudzy.admin.overview') ? 'is-active' : '' }}" href="{{ route('cloudzy.admin.overview') }}">Overview</a>
        <a class="cz-admin__tab {{ request()->routeIs('cloudzy.admin.appearance*') ? 'is-active' : '' }}" href="{{ route('cloudzy.admin.appearance') }}">Appearance</a>
        <a class="cz-admin__tab {{ request()->routeIs('cloudzy.admin.layouts*') ? 'is-active' : '' }}" href="{{ route('cloudzy.admin.layouts') }}">Layouts</a>
        <a class="cz-admin__tab {{ request()->routeIs('cloudzy.admin.branding*') ? 'is-active' : '' }}" href="{{ route('cloudzy.admin.branding') }}">Brand</a>
        <a class="cz-admin__tab {{ request()->routeIs('cloudzy.admin.pages*') ? 'is-active' : '' }}" href="{{ route('cloudzy.admin.pages') }}">Pages</a>
        <a class="cz-admin__tab {{ request()->routeIs('cloudzy.admin.looks*') ? 'is-active' : '' }}" href="{{ route('cloudzy.admin.looks') }}">Looks</a>
        <a class="cz-admin__tab {{ request()->routeIs('cloudzy.admin.tools*') ? 'is-active' : '' }}" href="{{ route('cloudzy.admin.tools') }}">Tools</a>
    </nav>

    @yield('cloudzy')
</div>
@endsection
