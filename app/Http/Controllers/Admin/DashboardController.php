<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Media;
use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $publishedCount = Post::published()->count();
        $draftCount = Post::draft()->count();
        $scheduledCount = Post::scheduled()->count();
        $pendingCount = Post::where('status', 'draft')
            ->where('created_by', '!=', auth('admin')->id())
            ->count();

        $recentActivities = Activity::with('admin')
            ->latest()
            ->take(10)
            ->get();

        $recentPosts = Post::with('category', 'author')
            ->latest()
            ->take(5)
            ->get();

        $categoriesCount = PostCategory::count();
        $mediaCount = Media::count();

        return view('admin.dashboard', compact(
            'publishedCount',
            'draftCount',
            'scheduledCount',
            'pendingCount',
            'recentActivities',
            'recentPosts',
            'categoriesCount',
            'mediaCount'
        ));
    }
}
