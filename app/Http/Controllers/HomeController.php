<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Illustrator;
use App\Models\Page;
use App\Models\SiteSetting;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->ordered()->get();
        $illustrators = Illustrator::published()->ordered()->take(8)->get();
        $about = Page::where('type', 'about')->published()->first();
        $settings = SiteSetting::get();

        return view('public.home', compact('banners', 'illustrators', 'about', 'settings'));
    }
}
