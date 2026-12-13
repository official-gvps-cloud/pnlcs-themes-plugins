@extends('cloudzy::admin.layout', ['heading' => 'Layouts', 'subheading' => 'Choose how the customer portal carries its navigation.'])

@section('cloudzy')
<form method="POST" action="{{ route('cloudzy.admin.layouts.update') }}">
    @csrf
    <div class="cz-grid cz-grid--2" style="align-items:start;">
        <section class="cz-card">
            <div class="cz-card__head">
                <div><h2>Client sidebar</h2><p>Applies to the customer portal only. Public pages keep their own layout.</p></div>
            </div>
            <div class="cz-card__body">
                <div class="cza-modes" style="margin-bottom:16px;">
                    <label class="cza-mode">
                        <input type="radio" name="sidebar_mode" value="single" @checked($layout['sidebar_mode'] === 'single')>
                        <span class="cza-mode__name">Single</span>
                        <span class="cza-mode__diagram" aria-hidden="true"><i style="width:24%"></i><i class="main"></i></span>
                        <span class="cza-mode__desc">One navigation column. The familiar portal shape.</span>
                    </label>
                    <label class="cza-mode">
                        <input type="radio" name="sidebar_mode" value="dual" @checked($layout['sidebar_mode'] === 'dual')>
                        <span class="cza-mode__name">Dual</span>
                        <span class="cza-mode__diagram" aria-hidden="true"><i style="width:20%"></i><i class="ctx" style="width:18%"></i><i class="main"></i></span>
                        <span class="cza-mode__desc">Global navigation plus a contextual column for the section you are in.</span>
                    </label>
                    <label class="cza-mode">
                        <input type="radio" name="sidebar_mode" value="collapsed" @checked($layout['sidebar_mode'] === 'collapsed')>
                        <span class="cza-mode__name">Rail</span>
                        <span class="cza-mode__diagram" aria-hidden="true"><i class="rail"></i><i class="main"></i></span>
                        <span class="cza-mode__desc">A slim rail that expands when you need it. State is remembered per visitor.</span>
                    </label>
                </div>

                <div class="cz-grid cz-grid--2">
                    <div class="cza-field">
                        <label for="layout-density">Density</label>
                        <select id="layout-density" name="density">
                            <option value="comfortable" @selected($layout['density'] === 'comfortable')>Comfortable</option>
                            <option value="compact" @selected($layout['density'] === 'compact')>Compact</option>
                        </select>
                    </div>
                    <div class="cza-field">
                        <label for="layout-position">Sidebar side</label>
                        <select id="layout-position" name="position">
                            <option value="left" @selected($layout['position'] === 'left')>Left</option>
                            <option value="right" @selected($layout['position'] === 'right')>Right</option>
                        </select>
                    </div>
                    <div class="cza-field">
                        <label for="layout-width">Sidebar width <span style="font-weight:400;color:var(--cza-muted);">(220–360px)</span></label>
                        <input id="layout-width" type="number" name="sidebar_width" min="220" max="360" value="{{ old('sidebar_width', $layout['sidebar_width']) }}">
                    </div>
                    <div class="cza-field" style="justify-content:flex-end;">
                        <label class="cza-row" style="font-weight:600;text-transform:none;">
                            <input type="hidden" name="sticky" value="0">
                            <input type="checkbox" name="sticky" value="1" @checked($layout['sticky'])>
                            Keep the sidebar in view while scrolling
                        </label>
                    </div>
                </div>
            </div>
        </section>

        <section class="cz-card">
            <div class="cz-card__head">
                <div><h2>Portal chrome</h2><p>Header, footer and the width of the working area.</p></div>
            </div>
            <div class="cz-card__body">
                <div class="cz-grid cz-grid--2">
                    <div class="cza-field">
                        <label for="layout-header">Header</label>
                        <select id="layout-header" name="header">
                            <option value="standard" @selected($layout['header'] === 'standard')>Standard (title + actions)</option>
                            <option value="minimal" @selected($layout['header'] === 'minimal')>Minimal (title only)</option>
                        </select>
                    </div>
                    <div class="cza-field">
                        <label for="layout-footer">Footer</label>
                        <select id="layout-footer" name="footer">
                            <option value="standard" @selected($layout['footer'] === 'standard')>Standard links</option>
                            <option value="minimal" @selected($layout['footer'] === 'minimal')>Minimal</option>
                        </select>
                    </div>
                    <div class="cza-field">
                        <label for="layout-content">Content width</label>
                        <select id="layout-content" name="content_width">
                            <option value="fluid" @selected($layout['content_width'] === 'fluid')>Fluid (fills the window)</option>
                            <option value="boxed" @selected($layout['content_width'] === 'boxed')>Boxed (centered maximum)</option>
                        </select>
                    </div>
                </div>

                <div class="cza-note" style="margin-top:16px;">
                    <strong>Dual sidebar</strong> is a primary navigation rail plus a second column that follows the section you are in, for example Services → My services, Order a service. On screens under 1180px the contextual column folds away; under 1024px the whole sidebar becomes a drawer.
                </div>
            </div>
        </section>
    </div>

    <div class="cza-sticky-actions" style="margin-top:16px;">
        <button class="btn btn-primary btn-sm" type="submit">Save layout</button>
        <span class="cza-hint">Saved globally. A page can override density, sidebar mode and content width in the page editor.</span>
    </div>
</form>
@endsection
