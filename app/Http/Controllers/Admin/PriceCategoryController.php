<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PriceCategoryRequest;
use App\Models\PriceCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PriceCategoryController extends Controller
{
    public function index(): View
    {
        $categories = PriceCategory::withCount('items')->ordered()->get();

        return view('admin.prices.categories.index', compact('categories'));
    }

    public function store(PriceCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = PriceCategory::max('sort_order') + 1;

        PriceCategory::create($data);

        return redirect()
            ->route('admin.price-categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function update(PriceCategoryRequest $request, PriceCategory $priceCategory): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $priceCategory->update($data);

        return redirect()
            ->route('admin.price-categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(PriceCategory $priceCategory): RedirectResponse
    {
        if ($priceCategory->items()->count() > 0) {
            return redirect()
                ->route('admin.price-categories.index')
                ->with('error', 'Cannot delete category that has items. Move or delete items first.');
        }

        $priceCategory->delete();

        return redirect()
            ->route('admin.price-categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'items' => ['required', 'array'],
            'items.*' => ['integer', 'exists:price_categories,id'],
        ]);

        foreach ($request->items as $index => $id) {
            PriceCategory::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
