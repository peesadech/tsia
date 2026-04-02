<?php

namespace App\Http\Controllers;

use App\Models\Illustrator;
use Illuminate\Http\Request;

class IllustratorController extends Controller
{
    public function index(Request $request)
    {
        $query = Illustrator::published()->ordered();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('short_bio', 'like', "%{$search}%");
            });
        }

        $illustrators = $query->get();

        return view('public.illustrators.index', compact('illustrators'));
    }

    public function show(Illustrator $illustrator)
    {
        if ($illustrator->status !== 'published') {
            abort(404);
        }

        $works = $illustrator->works()->published()->ordered()->get();

        return view('public.illustrators.show', compact('illustrator', 'works'));
    }

    public function work(Illustrator $illustrator, string $workSlug)
    {
        if ($illustrator->status !== 'published') {
            abort(404);
        }

        $work = $illustrator->works()->where('slug', $workSlug)->firstOrFail();

        if ($work->status !== 'published') {
            abort(404);
        }

        $galleries = $work->galleries()->ordered()->get();
        $otherWorks = $illustrator->works()
            ->published()
            ->where('id', '!=', $work->id)
            ->ordered()
            ->get();

        return view('public.illustrators.work', compact('illustrator', 'work', 'galleries', 'otherWorks'));
    }
}
