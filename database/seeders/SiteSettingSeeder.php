<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SiteSetting::create([
            'site_name' => 'TSIA Showcase',
            'site_description' => 'Celebrating Creative Excellence',
            'logo' => 'settings/logo.png',
            'favicon' => 'settings/favicon.ico',
            'contact_email' => 'info@tsia.com',
            'contact_phone' => '+1 (555) 234-5678',
            'facebook_url' => 'https://facebook.com/tsiashowcase',
            'instagram_url' => 'https://instagram.com/tsiashowcase',
            'youtube_url' => 'https://youtube.com/@tsiashowcase',
            'meta_title' => 'TSIA Showcase - Celebrating the Art of Illustration',
            'meta_description' => 'TSIA Showcase brings together the world\'s most talented illustrators, celebrating visual storytelling through curated exhibitions and artist profiles.',
        ]);
    }
}
