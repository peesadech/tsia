<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class SiteSetting extends Model
{
    use HasFactory, HasTranslations;

    public array $translatable = ['site_name', 'site_description', 'meta_title', 'meta_description'];

    protected $fillable = [
        'site_name',
        'site_description',
        'logo',
        'favicon',
        'primary_color',
        'show_member_directory',
        'show_member_login',
        'show_member_register',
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
