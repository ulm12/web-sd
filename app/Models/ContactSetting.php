<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    protected $fillable = [
        'address',
        'phone',
        'email',
        'whatsapp',
        'operating_hours',
        'map_embed_url',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'footer_description',
    ];

    public static function current(): self
    {
        return static::firstOrCreate([]);
    }
}
