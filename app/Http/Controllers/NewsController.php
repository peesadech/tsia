<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::published()->with('category', 'author', 'tags');

        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%");
            });
        }

        if ($catSlug = $request->get('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $catSlug));
        }

        if ($tagSlug = $request->get('tag')) {
            $query->whereHas('tags', fn ($q) => $q->where('slug', $tagSlug));
        }

        $posts = $query->latest('published_at')->paginate(9)->withQueryString();
        $categories = PostCategory::withCount(['posts' => fn ($q) => $q->published()])->ordered()->get();
        $featuredPost = Post::published()->featured()->with('category', 'author')->latest('published_at')->first();

        return view('public.news.index', compact('posts', 'categories', 'featuredPost'));
    }

    public function show(string $locale, Post $post): View
    {
        if ($post->status !== 'published') {
            abort(404);
        }

        $post->load('category', 'author', 'tags');

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.news.show', compact('post', 'relatedPosts'));
    }
}
