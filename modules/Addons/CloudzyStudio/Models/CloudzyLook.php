<?php

namespace Modules\Addons\CloudzyStudio\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A named combination of style, palette, typography, shape and layout.
 */
class CloudzyLook extends Model
{
    protected $table = 'cloudzy_looks';

    protected $fillable = ['name', 'payload', 'created_by'];

    protected $casts = [
        'payload' => 'array',
    ];
}
