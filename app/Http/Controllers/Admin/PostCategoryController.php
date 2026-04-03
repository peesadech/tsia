<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\PostCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = PostCategory::query()
            ->when($request->search, fn($q, $search) =>
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
            )
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name.en' => 'required|string|max:255',
            'name.th' => 'nullable|string|max:255',
            'description.en' => 'nullable|string',
            'description.th' => 'nullable|string',
            'status' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $category = PostCategory::create([
            'name' => $request->input('name'),
            'slug' => Str::slug($request->input('name.en')),
            'description' => $request->input('description'),
            'status' => $request->boolean('status', true),
            'sort_order' => $request->input('sort_order', 0),
        ]);

        Activity::log('created', $category, "Created category: {$category->getTranslation('name', 'en')}");

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(PostCategory $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, PostCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name.en' => 'required|string|max:255',
            'name.th' => 'nullable|string|max:255',
            'description.en' => 'nullable|string',
            'description.th' => 'nullable|string',
            'status' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $category->update([
            'name' => $request->input('name'),
            'slug' => Str::slug($request->input('name.en')),
            'description' => $request->input('description'),
            'status' => $request->boolean('status', true),
            'sort_order' => $request->input('sort_order', 0),
        ]);

        Activity::log('updated', $category, "Updated category: {$category->getTranslation('name', 'en')}");

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(PostCategory $category): RedirectResponse
    {
        if ($category->posts()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Cannot delete category that has posts. Please reassign or remove posts first.');
        }

        Activity::log('deleted', $category, "Deleted category: {$category->getTranslation('name', 'en')}");

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
