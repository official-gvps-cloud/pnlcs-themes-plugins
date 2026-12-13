<?php

namespace Modules\Addons\CloudzyStudio\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Per-page override written by the Cloudzy Studio editor. One row per page
 * family; `status` decides whether the front end sees it.
 */
class CloudzyPageSetting extends Model
{
    protected $table = 'cloudzy_page_settings';

    protected $fillable = [
        'page_key', 'area', 'design', 'palette', 'layout', 'sections',
        'seo', 'status', 'revision', 'updated_by',
    ];

    protected $casts = [
        'layout' => 'array',
        'sections' => 'array',
        'seo' => 'array',
        'revision' => 'integer',
    ];
}
