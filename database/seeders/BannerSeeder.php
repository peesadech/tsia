<?php

namespace Database\Seeders;

use App\Models\Banner;
use Illuminate\Database\Seeder;

class BannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Banner::create([
            'title' => ['en' => 'Welcome to TSIA Showcase', 'th' => 'ยินดีต้อนรับสู่ TSIA โชว์เคส'],
            'subtitle' => ['en' => 'Celebrating the finest illustration art from around the world', 'th' => 'เฉลิมฉลองศิลปะภาพประกอบชั้นเยี่ยมจากทั่วโลก'],
            'desktop_image' => 'banners/banner1.jpg',
            'mobile_image' => 'banners/banner1-mobile.jpg',
            'button_text' => ['en' => 'Explore Artists', 'th' => 'สำรวจศิลปิน'],
            'button_link' => '/illustrators',
            'sort_order' => 1,
            'status' => true,
        ]);

        Banner::create([
            'title' => ['en' => 'Discover Amazing Artists', 'th' => 'ค้นพบศิลปินที่น่าทึ่ง'],
            'subtitle' => ['en' => 'Meet the creative minds shaping the future of visual storytelling', 'th' => 'พบกับนักสร้างสรรค์ผู้กำหนดอนาคตของการเล่าเรื่องผ่านภาพ'],
            'desktop_image' => 'banners/banner2.jpg',
            'mobile_image' => 'banners/banner2-mobile.jpg',
            'button_text' => ['en' => 'View Gallery', 'th' => 'ชมแกลเลอรี'],
            'button_link' => '/illustrators',
            'sort_order' => 2,
            'status' => true,
        ]);

        Banner::create([
            'title' => ['en' => 'Art That Inspires', 'th' => 'ศิลปะที่สร้างแรงบันดาลใจ'],
            'subtitle' => ['en' => 'Explore curated collections of breathtaking illustrations and concept art', 'th' => 'สำรวจคอลเลกชันคัดสรรของภาพประกอบและคอนเซ็ปต์อาร์ตที่น่าตื่นตาตื่นใจ'],
            'desktop_image' => 'banners/banner3.jpg',
            'mobile_image' => 'banners/banner3-mobile.jpg',
            'button_text' => ['en' => 'Learn More', 'th' => 'เรียนรู้เพิ่มเติม'],
            'button_link' => '/about',
            'sort_order' => 3,
            'status' => true,
        ]);
    }
}
