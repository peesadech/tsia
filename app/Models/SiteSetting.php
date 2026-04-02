<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'site_description',
        'logo',
        'favicon',
        'contact_email',
        'contact_phone',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'meta_title',
        'meta_description',
    ];

    public static function get(): static
    {
        return static::firstOrCreate([], [
            'site_name' => config('app.name', 'TSIA'),
        ]);
    }
}
