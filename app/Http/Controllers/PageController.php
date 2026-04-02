<?php

namespace App\Http\Controllers;

use App\Models\Page;

class PageController extends Controller
{
    public function about()
    {
        $page = Page::where('type', 'about')->published()->firstOrFail();
        return view('public.page', compact('page'));
    }

    public function concept()
    {
        $page = Page::where('type', 'concept')->published()->firstOrFail();
        return view('public.page', compact('page'));
    }

    public function show(Page $page)
    {
        if ($page->status !== 'published') {
            abort(404);
        }
        return view('public.page', compact('page'));
    }
}
