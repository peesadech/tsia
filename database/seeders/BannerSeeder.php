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
            'title' => 'Welcome to TSIA Showcase',
            'subtitle' => 'Celebrating the finest illustration art from around the world',
            'desktop_image' => 'banners/banner1.jpg',
            'mobile_image' => 'banners/banner1-mobile.jpg',
            'button_text' => 'Explore Artists',
            'button_link' => '/illustrators',
            'sort_order' => 1,
            'status' => true,
        ]);

        Banner::create([
            'title' => 'Discover Amazing Artists',
            'subtitle' => 'Meet the creative minds shaping the future of visual storytelling',
            'desktop_image' => 'banners/banner2.jpg',
            'mobile_image' => 'banners/banner2-mobile.jpg',
            'button_text' => 'View Gallery',
            'button_link' => '/illustrators',
            'sort_order' => 2,
            'status' => true,
        ]);

        Banner::create([
            'title' => 'Art That Inspires',
            'subtitle' => 'Explore curated collections of breathtaking illustrations and concept art',
            'desktop_image' => 'banners/banner3.jpg',
            'mobile_image' => 'banners/banner3-mobile.jpg',
            'button_text' => 'Learn More',
            'button_link' => '/about',
            'sort_order' => 3,
            'status' => true,
        ]);
    }
}
