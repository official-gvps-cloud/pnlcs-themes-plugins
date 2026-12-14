<?php

namespace Modules\Addons\CloudzyStudio\Support;

use App\Services\ThemeService;

/**
 * Prints the addon's overrides into the head of the Cloudzy theme. The theme
 * already ships complete defaults, so this output is additive: when the addon
 * is inactive, or another theme is active, nothing is printed.
 */
class Head
{
    /**
     * Pages that use PNLCS's own standalone views instead of the Cloudzy
     * client layout: sign-in, sign-up, password reset, two-factor, invitation
     * and one-time sign-in links. Their views print the theme's CSS variables
     * but not the theme stylesheet, so the hook is the only thing that can
     * give them Cloudzy's styling.
     *
     * Every other page the hook fires on - the client portal, the home page,
     * the legal documents - prints `$activeThemeAssets` itself, so emitting
     * the stylesheet there only downloads it twice.
     */
    private const STANDALONE_ROUTES = [
        'client.login',
        'client.register',
        'client.password.request',
        'client.password.reset',
        'client.2fa.verify',
        'client.invite.show',
        'client.sso',
        'client.verification.verify',
    ];

    public static function client(): string
    {
        try {
            $theme = ThemeService::getActiveTheme();
        } catch (\Throwable) {
            return '';
        }

        if (($theme['preset'] ?? '') !== 'cloudzy') {
            return '';
        }

        $page = Settings::pageForRoute(request()->route()?->getName(), true);
        $setting = is_array($page) ? ($page['setting'] ?? null) : null;
        $appearance = Settings::appearance();
        $tokens = Settings::tokensFor($page, 'light');
        $darkTokens = Settings::tokensFor($page, 'dark');
        $layout = Settings::layout();
        $pageLayout = $setting instanceof \Modules\Addons\CloudzyStudio\Models\CloudzyPageSetting && is_array($setting->layout) ? $setting->layout : [];

        $sidebar = in_array($pageLayout['sidebar_mode'] ?? '', ['single', 'dual', 'collapsed'], true)
            ? $pageLayout['sidebar_mode']
            : $layout['sidebar_mode'];
        $visitorSidebar = request()->cookie('cloudzy_sidebar');
        $initialSidebar = in_array($visitorSidebar, ['single', 'dual', 'collapsed'], true)
            ? $visitorSidebar
            : $sidebar;
        $density = in_array($pageLayout['density'] ?? '', ['compact', 'comfortable'], true)
            ? $pageLayout['density']
            : $layout['density'];
        $contentWidth = in_array($pageLayout['content_width'] ?? '', ['fluid', 'boxed'], true)
            ? $pageLayout['content_width']
            : $layout['content_width'];
        $look = $setting?->design ?: $appearance['preset'];

        // Light tokens stay on :root; the night palette lives behind the same
        // data-theme attribute the toggle flips. Without this second block the
        // attribute changed but every --theme-* value stayed at its daylight
        // colour, so dark mode looked like nothing happened.
        $html = '<style id="cloudzy-vars">:root{'.Tokens::css($tokens).'}'
            .'html[data-theme="dark"]{'.Tokens::css($darkTokens).'}</style>'."\n";

        // Standalone pages (sign-in, register, password reset, invite) do not
        // use the theme's client layout, so this is where they get the theme
        // stylesheet. On pages that already loaded it, the browser reuses the
        // cached file.
        $themeAssets = null;
        if (self::isStandalone()) {
            try {
                $themeAssets = app(\App\Services\ThemeManager::class)->getAssetUrl();
            } catch (\Throwable) {
            }
        }
        if (is_string($themeAssets) && $themeAssets !== '') {
            $html .= '<link rel="stylesheet" href="'.e($themeAssets.'/css/theme.css').'">'."\n";
            $html .= '<script src="'.e($themeAssets.'/js/theme.js').'" defer></script>'."\n";
        }

        $html .= '<link rel="stylesheet" href="'.e(url('cloudzy-studio/assets/frontend.css')).'">'."\n";
        $html .= '<script>(function(){var r=document.documentElement;'
            .'r.setAttribute("data-cloudzy-look",'.json_encode($look, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT).');'
            .'r.setAttribute("data-cloudzy-page-sidebar",'.json_encode($sidebar).');'
            .'r.setAttribute("data-cloudzy-sidebar",'.json_encode($initialSidebar).');'
            .'r.setAttribute("data-cloudzy-density",'.json_encode($density).');'
            .'r.setAttribute("data-cloudzy-content-width",'.json_encode($contentWidth).');'
            .'})();</script>'."\n";

        return $html;
    }

    /**
     * Whether this request is one of PNLCS's own standalone client pages,
     * which never use the theme's client layout.
     */
    private static function isStandalone(): bool
    {
        $route = request()->route()?->getName();

        return is_string($route) && in_array($route, self::STANDALONE_ROUTES, true);
    }

    /**
     * The admin area keeps its own PNLCS design. Cloudzy Studio only brands its
     * own screens, which load their stylesheet themselves.
     */
    public static function admin(): string
    {
        return '';
    }
}
