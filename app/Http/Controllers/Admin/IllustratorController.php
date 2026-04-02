<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\IllustratorRequest;
use App\Models\Illustrator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class IllustratorController extends Controller
{
    public function index(Request $request): View
    {
        $illustrators = Illustrator::query()
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.illustrators.index', compact('illustrators'));
    }

    public function create(): View
    {
        return view('admin.illustrators.create');
    }

    public function store(IllustratorRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = Storage::disk('public')->put('illustrators', $request->file('profile_image'));
        }

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = Storage::disk('public')->put('illustrators', $request->file('cover_image'));
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        Illustrator::create($data);

        return redirect()
            ->route('admin.illustrators.index')
            ->with('success', 'Illustrator created successfully.');
    }

    public function edit(Illustrator $illustrator): View
    {
        return view('admin.illustrators.edit', compact('illustrator'));
    }

    public function update(IllustratorRequest $request, Illustrator $illustrator): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('profile_image')) {
            if ($illustrator->profile_image) {
                Storage::disk('public')->delete($illustrator->profile_image);
            }
            $data['profile_image'] = Storage::disk('public')->put('illustrators', $request->file('profile_image'));
        }

        if ($request->hasFile('cover_image')) {
            if ($illustrator->cover_image) {
                Storage::disk('public')->delete($illustrator->cover_image);
            }
            $data['cover_image'] = Storage::disk('public')->put('illustrators', $request->file('cover_image'));
        }

        if ($data['status'] === 'published' && $illustrator->status !== 'published') {
            $data['published_at'] = now();
        }

        $illustrator->update($data);

        return redirect()
            ->route('admin.illustrators.index')
            ->with('success', 'Illustrator updated successfully.');
    }

    public function destroy(Illustrator $illustrator): RedirectResponse
    {
        if ($illustrator->profile_image) {
            Storage::disk('public')->delete($illustrator->profile_image);
        }

        if ($illustrator->cover_image) {
            Storage::disk('public')->delete($illustrator->cover_image);
        }

        $illustrator->delete();

        return redirect()
            ->route('admin.illustrators.index')
            ->with('success', 'Illustrator deleted successfully.');
    }
}
