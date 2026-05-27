<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Setting extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $fillable = [
        'site_name',
        'logo',
        'favicon',
        'country',
        'state',
        'city',
        'address',
        'latitude',
        'longitude',
        'phone',
        'email',
        'facebook',
        'twitter',
        'instagram',
        'youtube',
        'whatsapp',
    ];

    protected $casts = [
        'email' => 'array',
    ];
}
