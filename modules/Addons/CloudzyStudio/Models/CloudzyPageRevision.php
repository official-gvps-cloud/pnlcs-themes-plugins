<?php

namespace Modules\Addons\CloudzyStudio\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * The previous payload of a page, kept so an admin can undo an edit.
 */
class CloudzyPageRevision extends Model
{
    protected $table = 'cloudzy_page_revisions';

    public $timestamps = false;

    protected $fillable = ['page_key', 'revision', 'payload', 'created_by', 'created_at'];

    protected $casts = [
        'payload' => 'array',
        'revision' => 'integer',
        'created_at' => 'datetime',
    ];
}
