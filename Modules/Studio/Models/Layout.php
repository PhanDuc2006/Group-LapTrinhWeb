<?php

namespace Modules\Studio\Models;

use Illuminate\Database\Eloquent\Model;

class Layout extends Model
{
    protected $table = 'studio_form_layouts';

    protected $fillable = [
        'name',
        'object_type',
        'layout_data',
    ];

    protected $casts = [
        'layout_data' => 'array',
    ];
}
