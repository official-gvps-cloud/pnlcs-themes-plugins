<?php

use App\Services\ThemeManager;
use Modules\Addons\CloudzyStudio\Support\Head;

add_hook('ClientAreaHeadOutput', 10, function (array $params): ?string {
    $html = Head::client();

    return $html !== '' ? $html : null;
});

/*
 * When Cloudzy is the active theme and this addon is loaded (hooks.php only
 * loads for active addons), hand Colors, Homepage Builder and Dark Mode to
 * Cloudzy Studio. Themes and White-label stay on Setup → Appearance.
 */
add_hook('AdminAreaFooterOutput', 10, function (array $params): ?string {
    try {
        if (app(ThemeManager::class)->getActiveSlug() !== 'cloudzy') {
            return null;
        }
    } catch (\Throwable) {
        return null;
    }

    $route = request()->route()?->getName();
    if ($route !== 'admin.settings.appearance') {
        return null;
    }

    $styleUrl = e(route('cloudzy.admin.overview'));
    $websiteUrl = e(route('cloudzy.admin.website'));

    return <<<HTML
<script>
(function () {
  'use strict';
  var styleUrl = '{$styleUrl}';
  var websiteUrl = '{$websiteUrl}';
  var hash = (window.location.hash || '').replace(/^#/, '');
  if (hash === 'colors' || hash === 'darkmode') {
    window.location.replace(styleUrl);
    return;
  }
  if (hash === 'builder') {
    window.location.replace(websiteUrl);
    return;
  }

  var hide = ['colors', 'builder', 'darkmode'];
  hide.forEach(function (tab) {
    var btn = document.querySelector('.appearance-tab[data-tab="' + tab + '"]');
    if (btn) { btn.style.display = 'none'; }
    var pane = document.getElementById('tab-' + tab);
    if (pane) { pane.style.display = 'none'; pane.classList.remove('active'); }
  });

  var themesBtn = document.querySelector('.appearance-tab[data-tab="themes"]');
  if (themesBtn && !document.querySelector('[data-cz-appearance-note]')) {
    var note = document.createElement('div');
    note.setAttribute('data-cz-appearance-note', '1');
    note.style.cssText = 'margin:0 0 16px;padding:12px 14px;border-radius:8px;border:1px solid #bae6fd;background:#f0f9ff;color:#0369a1;font-size:13px;';
    note.innerHTML = 'Cloudzy Studio owns style, dark scheme and the homepage while the Cloudzy theme is active. '
      + '<a href="' + styleUrl + '" style="font-weight:700;color:#0369a1;">Open Style Builder</a>'
      + ' · '
      + '<a href="' + websiteUrl + '" style="font-weight:700;color:#0369a1;">Open Website builder</a>';
    var header = document.querySelector('.page-header');
    if (header && header.parentNode) {
      header.parentNode.insertBefore(note, header.nextSibling);
    }
  }
})();
</script>
HTML;
});
