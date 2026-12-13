<?php

use Modules\Addons\CloudzyStudio\Support\Head;

add_hook('ClientAreaHeadOutput', 10, function (array $params): ?string {
    $html = Head::client();

    return $html !== '' ? $html : null;
});
