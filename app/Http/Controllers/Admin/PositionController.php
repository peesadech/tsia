<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PositionRequest;
use App\Models\Position;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PositionController extends Controller
{
    public function index(): View
    {
        $positions = Position::withCount('personnel')->ordered()->get();

        return view('admin.personnel.positions.index', compact('positions'));
    }

    public function store(PositionRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = Position::max('sort_order') + 1;

        Position::create($data);

        return redirect()
            ->route('admin.positions.index')
            ->with('success', 'Position created successfully.');
    }

    public function update(PositionRequest $request, Position $position): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $position->update($data);

        return redirect()
            ->route('admin.positions.index')
            ->with('success', 'Position updated successfully.');
    }

    public function destroy(Position $position): RedirectResponse
    {
        if ($position->personnel()->count() > 0) {
            return redirect()
                ->route('admin.positions.index')
                ->with('error', 'Cannot delete position that has members assigned. Reassign members first.');
        }

        $position->delete();

        return redirect()
            ->route('admin.positions.index')
            ->with('success', 'Position deleted successfully.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'items' => ['required', 'array'],
            'items.*' => ['integer', 'exists:positions,id'],
        ]);

        foreach ($request->items as $index => $id) {
            Position::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
