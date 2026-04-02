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
            'site_name' => ['en' => 'TSIA Showcase', 'th' => 'TSIA โชว์เคส'],
            'site_description' => ['en' => 'Celebrating Creative Excellence', 'th' => 'เฉลิมฉลองความเป็นเลิศด้านความคิดสร้างสรรค์'],
            'logo' => 'settings/logo.png',
            'favicon' => 'settings/favicon.ico',
            'contact_email' => 'info@tsia.com',
            'contact_phone' => '+1 (555) 234-5678',
            'facebook_url' => 'https://facebook.com/tsiashowcase',
            'instagram_url' => 'https://instagram.com/tsiashowcase',
            'youtube_url' => 'https://youtube.com/@tsiashowcase',
            'meta_title' => ['en' => 'TSIA Showcase - Celebrating the Art of Illustration', 'th' => 'TSIA โชว์เคส - เฉลิมฉลองศิลปะแห่งภาพประกอบ'],
            'meta_description' => ['en' => 'TSIA Showcase brings together the world\'s most talented illustrators, celebrating visual storytelling through curated exhibitions and artist profiles.', 'th' => 'TSIA โชว์เคส รวบรวมนักวาดภาพประกอบที่มีพรสวรรค์ที่สุดในโลก เฉลิมฉลองการเล่าเรื่องผ่านภาพด้วยนิทรรศการคัดสรรและโปรไฟล์ศิลปิน'],
        ]);
    }
}
