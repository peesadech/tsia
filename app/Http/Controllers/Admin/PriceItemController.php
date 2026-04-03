<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PriceItemRequest;
use App\Models\Activity;
use App\Models\PriceCategory;
use App\Models\PriceItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PriceItemController extends Controller
{
    public function index(Request $request): View
    {
        $query = PriceItem::with('category', 'updater');

        // Search
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($categoryId = $request->get('category')) {
            $query->where('price_category_id', $categoryId);
        }

        // Filter by status
        if ($request->has('status') && $request->get('status') !== '') {
            $query->where('is_active', $request->get('status') === 'active');
        }

        $items = $query->ordered()->get();
        $categories = PriceCategory::ordered()->get();

        // Summary stats
        $totalActive = PriceItem::where('is_active', true)->count();
        $totalCategories = PriceCategory::count();
        $lastUpdated = PriceItem::latest('updated_at')->first();

        // Recent activity logs for price items
        $recentLogs = Activity::with('admin')
            ->where('subject_type', PriceItem::class)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.prices.index', compact(
            'items',
            'categories',
            'totalActive',
            'totalCategories',
            'lastUpdated',
            'recentLogs'
        ));
    }

    public function create(): View
    {
        $categories = PriceCategory::active()->ordered()->get();

        return view('admin.prices.create', compact('categories'));
    }

    public function store(PriceItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = PriceItem::max('sort_order') + 1;

        if ($request->hasFile('image')) {
            $data['image'] = Storage::disk('public')->put('prices', $request->file('image'));
        }

        $item = PriceItem::create($data);

        Activity::log('created', $item, "Created price item: {$item->name}");

        return redirect()
            ->route('admin.prices.index')
            ->with('success', "Price item \"{$item->name}\" created successfully.");
    }

    public function edit(PriceItem $price): View
    {
        $categories = PriceCategory::active()->ordered()->get();

        return view('admin.prices.edit', compact('price', 'categories'));
    }

    public function update(PriceItemRequest $request, PriceItem $price): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            if ($price->image) {
                Storage::disk('public')->delete($price->image);
            }
            $data['image'] = Storage::disk('public')->put('prices', $request->file('image'));
        }

        $price->update($data);

        Activity::log('updated', $price, "Updated price item: {$price->name}");

        return redirect()
            ->route('admin.prices.index')
            ->with('success', "Price item \"{$price->name}\" updated successfully.");
    }

    public function destroy(PriceItem $price): RedirectResponse
    {
        $name = $price->name;

        if ($price->image) {
            Storage::disk('public')->delete($price->image);
        }

        Activity::log('deleted', $price, "Deleted price item: {$name}");

        $price->delete();

        return redirect()
            ->route('admin.prices.index')
            ->with('success', "Price item \"{$name}\" deleted successfully.");
    }

    /**
     * Toggle active status via AJAX
     */
    public function toggle(PriceItem $price): JsonResponse
    {
        $price->update(['is_active' => !$price->is_active]);

        Activity::log('updated', $price, ($price->is_active ? 'Enabled' : 'Disabled') . " price item: {$price->name}");

        return response()->json([
            'success' => true,
            'is_active' => $price->is_active,
        ]);
    }

    /**
     * Reorder items via AJAX
     */
    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'items' => ['required', 'array'],
            'items.*' => ['integer', 'exists:price_items,id'],
        ]);

        foreach ($request->items as $index => $id) {
            PriceItem::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Bulk actions
     */
    public function bulkAction(Request $request): RedirectResponse
    {
        $request->validate([
            'action' => ['required', 'in:enable,disable,delete'],
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:price_items,id'],
        ]);

        $items = PriceItem::whereIn('id', $request->ids)->get();
        $count = $items->count();

        switch ($request->action) {
            case 'enable':
                PriceItem::whereIn('id', $request->ids)->update(['is_active' => true]);
                $msg = "{$count} items enabled.";
                break;
            case 'disable':
                PriceItem::whereIn('id', $request->ids)->update(['is_active' => false]);
                $msg = "{$count} items disabled.";
                break;
            case 'delete':
                foreach ($items as $item) {
                    if ($item->image) {
                        Storage::disk('public')->delete($item->image);
                    }
                    $item->delete();
                }
                $msg = "{$count} items deleted.";
                break;
        }

        return redirect()->route('admin.prices.index')->with('success', $msg);
    }
}
