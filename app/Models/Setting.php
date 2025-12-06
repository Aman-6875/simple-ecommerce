<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'site_name',
        'site_logo',
        'site_favicon',
        'contact_email',
        'contact_phone',
        'address',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'currency_symbol',
        'currency_code',
    ];
}
