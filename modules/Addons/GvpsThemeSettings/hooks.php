<?php

use Modules\Addons\GvpsThemeSettings\Support\ThemeSettings;

/**
 * Publish the GVPS theme settings to the client area.
 *
 * ClientAreaHeadOutput is echoed raw at the end of the page head (client
 * area, sign-in and sign-up pages, home page and legal pages). The addon
 * prints one <style> block with the CSS variables, a tiny inline script that
 * tags the <html> element with the layout/appearance/density attributes, and
 * the favicon link when one is configured - nothing else on the page is
 * touched. The admin area is never affected (that is AdminAreaHeadOutput).
 */
add_hook('ClientAreaHeadOutput', 10, function (array $params): ?string {
    $html = ThemeSettings::headHtml();

    return $html !== '' ? $html : null;
});
