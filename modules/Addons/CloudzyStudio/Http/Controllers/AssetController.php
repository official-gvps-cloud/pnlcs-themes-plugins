<?php

namespace Modules\Addons\CloudzyStudio\Http\Controllers;

use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Serves the addon's own CSS/JS. Whitelisted files only, and the response is a
 * plain static asset - no data is read from the database.
 */
class AssetController
{
    public function __invoke(string $asset): BinaryFileResponse
    {
        $types = [
            'frontend.css' => 'text/css',
            'frontend.js' => 'application/javascript',
            'admin.css' => 'text/css',
            'admin.js' => 'application/javascript',
        ];
        abort_unless(isset($types[$asset]), 404);

        $path = dirname(__DIR__, 2).'/assets/'.$asset;
        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => $types[$asset].'; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
