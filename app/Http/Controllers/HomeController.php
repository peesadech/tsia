<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Member;
use App\Models\Page;
use App\Models\Personnel;
use App\Models\Post;
use App\Models\PriceCategory;
use App\Models\PriceItem;
use App\Models\SiteSetting;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->ordered()->get();
        $about = Page::where('type', 'about')->published()->first();

        // Latest news
        $latestPosts = Post::published()
            ->with('category', 'author')
            ->latest('published_at')
            ->take(3)
            ->get();

        // Featured price items
        $priceCategories = PriceCategory::active()->ordered()
            ->with(['activeItems'])
            ->get()
            ->filter(fn ($c) => $c->activeItems->isNotEmpty());

        // Featured personnel
        $featuredPersonnel = Personnel::active()->featured()
            ->with('positionRelation', 'department')
            ->ordered()
            ->take(4)
            ->get();

        // Stats
        $stats = [
            'members' => Member::where('status', 'approved')->count(),
            'articles' => Post::published()->count(),
        ];

        return view('public.home', compact(
            'banners', 'about', 'latestPosts', 'priceCategories',
            'featuredPersonnel', 'stats'
        ));
    }
}
