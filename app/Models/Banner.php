<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'image',
        'title',
        'text',
        'link',
        'is_active',
        'sort_order',
    ];

    //
}
