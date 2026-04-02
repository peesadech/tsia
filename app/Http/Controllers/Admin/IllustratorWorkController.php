<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IllustratorWorkRequest;
use App\Models\Illustrator;
use App\Models\IllustratorWork;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class IllustratorWorkController extends Controller
{
    public function index(Request $request): View
    {
        $works = IllustratorWork::query()
            ->with('illustrator')
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->when($request->illustrator_id, function ($query, $illustratorId) {
                $query->where('illustrator_id', $illustratorId);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $illustrators = Illustrator::orderBy('name')->get();

        return view('admin.works.index', compact('works', 'illustrators'));
    }

    public function create(): View
    {
        $illustrators = Illustrator::orderBy('name')->get();

        return view('admin.works.create', compact('illustrators'));
    }

    public function store(IllustratorWorkRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = Storage::disk('public')->put('illustrator-works', $request->file('cover_image'));
        }

        if ($request->hasFile('thumbnail_image')) {
            $data['thumbnail_image'] = Storage::disk('public')->put('illustrator-works', $request->file('thumbnail_image'));
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        IllustratorWork::create($data);

        return redirect()
            ->route('admin.works.index')
            ->with('success', 'Illustrator work created successfully.');
    }

    public function edit(IllustratorWork $work): View
    {
        $illustrators = Illustrator::orderBy('name')->get();

        return view('admin.works.edit', compact('work', 'illustrators'));
    }

    public function update(IllustratorWorkRequest $request, IllustratorWork $work): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            if ($work->cover_image) {
                Storage::disk('public')->delete($work->cover_image);
            }
            $data['cover_image'] = Storage::disk('public')->put('illustrator-works', $request->file('cover_image'));
        }

        if ($request->hasFile('thumbnail_image')) {
            if ($work->thumbnail_image) {
                Storage::disk('public')->delete($work->thumbnail_image);
            }
            $data['thumbnail_image'] = Storage::disk('public')->put('illustrator-works', $request->file('thumbnail_image'));
        }

        if ($data['status'] === 'published' && $work->status !== 'published') {
            $data['published_at'] = now();
        }

        $work->update($data);

        return redirect()
            ->route('admin.works.index')
            ->with('success', 'Illustrator work updated successfully.');
    }

    public function destroy(IllustratorWork $work): RedirectResponse
    {
        if ($work->cover_image) {
            Storage::disk('public')->delete($work->cover_image);
        }

        if ($work->thumbnail_image) {
            Storage::disk('public')->delete($work->thumbnail_image);
        }

        $work->delete();

        return redirect()
            ->route('admin.works.index')
            ->with('success', 'Illustrator work deleted successfully.');
    }
}
