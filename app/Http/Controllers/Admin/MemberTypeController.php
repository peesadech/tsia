<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MemberTypeRequest;
use App\Models\MemberType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberTypeController extends Controller
{
    public function index(): View
    {
        $memberTypes = MemberType::withCount('members')->ordered()->get();
        return view('admin.members.types.index', compact('memberTypes'));
    }

    public function store(MemberTypeRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = MemberType::max('sort_order') + 1;
        MemberType::create($data);
        return redirect()->route('admin.member-types.index')->with('success', 'Member type created.');
    }

    public function update(MemberTypeRequest $request, MemberType $memberType): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $memberType->update($data);
        return redirect()->route('admin.member-types.index')->with('success', 'Member type updated.');
    }

    public function destroy(MemberType $memberType): RedirectResponse
    {
        if ($memberType->members()->count() > 0) {
            return redirect()->route('admin.member-types.index')
                ->with('error', 'Cannot delete type that has members.');
        }
        $memberType->delete();
        return redirect()->route('admin.member-types.index')->with('success', 'Member type deleted.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate(['items' => 'required|array', 'items.*' => 'integer|exists:member_types,id']);
        foreach ($request->items as $i => $id) {
            MemberType::where('id', $id)->update(['sort_order' => $i]);
        }
        return response()->json(['success' => true]);
    }
}
