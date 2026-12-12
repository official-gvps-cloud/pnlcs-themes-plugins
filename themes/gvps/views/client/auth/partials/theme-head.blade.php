{{--
    GVPS auth head partial (2.0.0): favicon, core theme tokens and the shared
    theme stylesheet. All auth styling lives in assets/css/theme.css under
    `body.gvps-auth`; this partial carries no inline design system any more.
    Core's smaller auth pages (forgot/reset/two-factor/invite) include this
    partial and define --card/--border/--text inline, which theme.css maps
    onto the theme tokens for them.
--}}
@if(!empty($customFavicon))
<link rel="icon" href="{{ $customFavicon }}">
@endif
@if(!empty($themeCssVars))
<style id="theme-vars">{!! $themeCssVars !!}</style>
@endif
@if(!empty($activeThemeAssets))
<link rel="stylesheet" href="{{ $activeThemeAssets }}/css/theme.css">
@endif
<style>:root{--card:var(--theme-card-bg,#ffffff);--border:var(--theme-border-color,#e1e8f0);--text:var(--theme-text-color,#172033);--bg:var(--theme-body-bg,#f4f7fb);--muted:var(--theme-muted-color,#66758a)}</style>
