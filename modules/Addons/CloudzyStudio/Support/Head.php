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
        $tokens = Settings::tokensFor($page);
        $layout = Settings::layout();
        $pageLayout = $setting instanceof \Modules\Addons\CloudzyStudio\Models\CloudzyPageSetting && is_array($setting->layout) ? $setting->layout : [];

        $sidebar = in_array($pageLayout['sidebar_mode'] ?? '', ['single', 'dual', 'collapsed'], true)
            ? $pageLayout['sidebar_mode']
            : $layout['sidebar_mode'];
        $density = in_array($pageLayout['density'] ?? '', ['compact', 'comfortable'], true)
            ? $pageLayout['density']
            : $layout['density'];
        $contentWidth = in_array($pageLayout['content_width'] ?? '', ['fluid', 'boxed'], true)
            ? $pageLayout['content_width']
            : $layout['content_width'];
        $look = $setting?->design ?: Settings::appearance()['preset'];

        $html = '<style id="cloudzy-vars">:root{'.Tokens::css($tokens).'}</style>'."\n";

        // Standalone pages (sign-in, register, password reset, invite) do not
        // use the theme's client layout, so this is where they get the theme
        // stylesheet. On pages that already loaded it, the browser reuses the
        // cached file.
        $themeAssets = null;
        try {
            $themeAssets = app(\App\Services\ThemeManager::class)->getAssetUrl();
        } catch (\Throwable) {
        }
        if (is_string($themeAssets) && $themeAssets !== '') {
            $html .= '<link rel="stylesheet" href="'.e($themeAssets.'/css/theme.css').'">'."\n";
            $html .= '<script src="'.e($themeAssets.'/js/theme.js').'" defer></script>'."\n";
        }

        $html .= '<link rel="stylesheet" href="'.e(url('cloudzy-studio/assets/frontend.css')).'">'."\n";
        $html .= '<script>(function(){var r=document.documentElement;'
            .'r.setAttribute("data-cloudzy-look",'.json_encode($look, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT).');'
            .'r.setAttribute("data-cloudzy-page-sidebar",'.json_encode($sidebar).');'
            .'r.setAttribute("data-cloudzy-density",'.json_encode($density).');'
            .'r.setAttribute("data-cloudzy-content-width",'.json_encode($contentWidth).');'
            .'})();</script>'."\n";

        return $html;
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
