<?php

namespace Modules\Addons\CloudzyStudio\Support;

use App\Services\ThemeManager;

/**
 * Prints the studio's resolved style into the head of every client page:
 * the generated + overridden tokens for the light scheme on :root and for
 * the dark scheme on html[data-theme="dark"], plus a webfont link when the
 * admin picked a non-default font.
 *
 * The theme layout owns every data-cloudzy-* attribute and the pre-paint
 * scripts; this hook only supplies values.
 */
final class Head
{
    /**
     * Pages that use PNLCS's own standalone views instead of the Cloudzy
     * client layout (sign-in, sign-up, password reset, two-factor,
     * invitation, verification, one-time sign-in). Their views print the
     * theme's CSS variables but not the theme stylesheet, so this hook is
     * what gives them Cloudzy's styling.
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
        // Only speak when the Cloudzy theme is the active theme; other
        // themes keep their own styling untouched.
        try {
            if (app(ThemeManager::class)->getActiveSlug() !== 'cloudzy') {
                return '';
            }
        } catch (\Throwable) {
            return '';
        }

        $routeName = request()->route()?->getName();
        $view = Theme::viewModel($routeName);
        if ($view === null) {
            return '';
        }

        $version = '1.0.1';
        $navIsland = self::navIslandCss($view['tokens']['dark'] ?? []);

        $html = '<style id="cloudzy-vars">'
            .':root{'.Style::css($view['tokens']['light']).$navIsland.'}'
            .'html[data-theme="dark"]{'.Style::css($view['tokens']['dark']).'}'
            .'</style>'."\n";

        // Core-rendered public/auth pages (welcome, login, legal) print the
        // theme stylesheet themselves without a version query and without
        // data-cz-styled on <html>. This runs pre-paint: mark the page as
        // Studio-driven so the theme's dark fallback block does not override
        // these tokens, and add the cache-busting version to any unversioned
        // same-origin theme asset URL core printed. The hook can fire before
        // those <link>/<script> tags are parsed, so we also rescan on
        // DOMContentLoaded and observe added nodes.
        $tagger = <<<'JS'
<script>(function(){
  try{
    var d=document.documentElement;
    if(d){d.setAttribute('data-cz-styled','1');}
    var v=__CZ_ASSET_VERSION__;
    var bust=function(u){
      if(!u||u.indexOf('/themes/cloudzy/assets/')===-1||/[?&]v=/.test(u)){return u;}
      return u+(u.indexOf('?')===-1?'?v=':'&v=')+v;
    };
    var fixEl=function(el){
      try{
        if(!el||el.nodeType!==1){return;}
        if(el.tagName==='LINK'){
          var h=el.getAttribute('href'), nh=bust(h);
          if(nh&&nh!==h){el.setAttribute('href',nh);}
        }else if(el.tagName==='SCRIPT'){
          var s=el.getAttribute('src'), ns=bust(s);
          if(ns&&ns!==s){el.setAttribute('src',ns);}
        }
      }catch(e){}
    };
    var scan=function(root){
      try{
        var scope=(root&&root.querySelectorAll)?root:document;
        scope.querySelectorAll('link[href*="/themes/cloudzy/assets/"],script[src*="/themes/cloudzy/assets/"]').forEach(fixEl);
      }catch(e){}
    };
    scan(document);
    if(document.readyState==='loading'){
      document.addEventListener('DOMContentLoaded',function(){scan(document);});
    }
    try{
      var mo=new MutationObserver(function(muts){
        muts.forEach(function(m){
          m.addedNodes.forEach(function(n){
            if(n.nodeType!==1){return;}
            if(n.matches&&(n.matches('link[href*="/themes/cloudzy/assets/"]')||n.matches('script[src*="/themes/cloudzy/assets/"]'))){fixEl(n);}
            scan(n);
          });
        });
      });
      mo.observe(document.documentElement,{childList:true,subtree:true});
    }catch(e){}
  }catch(e){}
})();</script>
JS;
        $html .= str_replace('__CZ_ASSET_VERSION__', json_encode($version), $tagger)."\n";

        if ($view['fonts_link'] !== '') {
            $html .= '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'."\n";
            $html .= '<link rel="stylesheet" href="'.e($view['fonts_link']).'">'."\n";
        }

        // Standalone auth pages don't use the theme layout, so this is where
        // they get the theme stylesheet and its behaviour script.
        if (self::isStandalone($routeName)) {
            try {
                $assets = app(ThemeManager::class)->getAssetUrl();
            } catch (\Throwable) {
                $assets = null;
            }
            if (is_string($assets) && $assets !== '') {
                $html .= '<link rel="stylesheet" href="'.e($assets.'/css/theme.css?v='.$version).'">'."\n";
                $html .= '<script src="'.e($assets.'/js/theme.js?v='.$version).'" defer></script>'."\n";
            }
        }

        return $html;
    }

    /**
     * The always-dark navigation island, derived from the generated DARK
     * palette and printed on :root so the sidebar/topbar stay a coherent
     * dark brand surface in BOTH light and dark mode. Values are already
     * validated token strings; the neutral fallbacks match theme.css.
     *
     * Also called by the Style Builder preview shell, which renders on an
     * admin route where the ClientAreaHeadOutput hook does not fire.
     *
     * @param  array<string, string>  $dark
     */
    public static function navIslandCss(array $dark): string
    {
        $get = static function (string $key, string $fallback) use ($dark): string {
            $value = $dark[$key] ?? '';

            return is_string($value) && $value !== '' ? $value : $fallback;
        };

        // primary-deep on a dark surface must be the bright brand accent, not
        // the darker primary_dark used for hover text on light backgrounds.
        $primary = $get('primary', '#4785e1');

        $map = [
            '--cz-nav-surface' => $get('sidebar_bg', '#14181f'),
            '--cz-nav-surface-2' => $get('card_bg', '#1a2028'),
            '--cz-nav-ink' => $get('sidebar_text', '#bdc5d1'),
            '--cz-nav-heading' => $get('heading_color', '#f0f2f4'),
            '--cz-nav-muted' => $get('muted_color', '#929caa'),
            '--cz-nav-border' => $get('border_color', '#2b313b'),
            '--cz-nav-primary' => $primary,
            '--cz-nav-primary-deep' => $primary,
            '--cz-nav-active' => $get('primary_light', '#1e2938'),
            '--cz-nav-accent' => $get('accent', '#f0af42'),
        ];

        $css = '';
        foreach ($map as $property => $value) {
            $css .= $property.': '.$value.';';
        }

        return $css;
    }

    private static function isStandalone(?string $routeName): bool
    {
        return is_string($routeName) && in_array($routeName, self::STANDALONE_ROUTES, true);
    }
}
