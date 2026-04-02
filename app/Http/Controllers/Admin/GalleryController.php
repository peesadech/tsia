<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\IllustratorWork;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(IllustratorWork $work): View
    {
        $galleries = $work->galleries()->ordered()->get();

        return view('admin.galleries.index', compact('work', 'galleries'));
    }

    public function store(Request $request, IllustratorWork $work): RedirectResponse
    {
        $request->validate([
            'images' => ['required', 'array'],
            'images.*' => ['image', 'max:4096'],
        ]);

        foreach ($request->file('images') as $image) {
            $path = Storage::disk('public')->put('galleries', $image);

            $work->galleries()->create([
                'image_path' => $path,
                'sort_order' => $work->galleries()->max('sort_order') + 1,
            ]);
        }

        return redirect()
            ->route('admin.galleries.index', $work)
            ->with('success', 'Images uploaded successfully.');
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $request->validate([
            'image_alt' => ['nullable', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $gallery->update($request->only(['image_alt', 'caption', 'sort_order']));

        return redirect()
            ->route('admin.galleries.index', $gallery->work_id)
            ->with('success', 'Gallery image updated successfully.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $workId = $gallery->work_id;

        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index', $workId)
            ->with('success', 'Gallery image deleted successfully.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'exists:galleries,id'],
            'items.*.sort_order' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($request->items as $item) {
            Gallery::where('id', $item['id'])->update(['sort_order' => $item['sort_order']]);
        }

        return response()->json(['success' => true]);
    }
}
