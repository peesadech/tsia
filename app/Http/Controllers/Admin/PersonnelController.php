<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PersonnelRequest;
use App\Models\Activity;
use App\Models\Department;
use App\Models\Personnel;
use App\Models\Position;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PersonnelController extends Controller
{
    public function index(Request $request): View
    {
        $query = Personnel::with('department', 'positionRelation', 'updater');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($deptId = $request->get('department')) {
            $query->where('department_id', $deptId);
        }

        if ($request->has('status') && $request->get('status') !== '') {
            $query->where('is_active', $request->get('status') === 'active');
        }

        $personnel = $query->ordered()->get();
        $departments = Department::ordered()->get();

        $totalActive = Personnel::where('is_active', true)->count();
        $totalFeatured = Personnel::where('is_featured', true)->count();
        $totalDepartments = Department::count();

        return view('admin.personnel.index', compact(
            'personnel',
            'departments',
            'totalActive',
            'totalFeatured',
            'totalDepartments'
        ));
    }

    public function create(): View
    {
        $departments = Department::active()->ordered()->get();
        $positions = Position::active()->ordered()->get();

        return view('admin.personnel.create', compact('departments', 'positions'));
    }

    public function store(PersonnelRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = Personnel::max('sort_order') + 1;

        if ($request->hasFile('image')) {
            $data['image'] = Storage::disk('public')->put('personnel', $request->file('image'));
        }

        $person = Personnel::create($data);

        Activity::log('created', $person, "Added personnel: {$person->name}");

        return redirect()
            ->route('admin.personnel.index')
            ->with('success', "\"{$person->name}\" has been added successfully.");
    }

    public function edit(Personnel $personnel): View
    {
        $departments = Department::active()->ordered()->get();
        $positions = Position::active()->ordered()->get();

        return view('admin.personnel.edit', compact('personnel', 'departments', 'positions'));
    }

    public function update(PersonnelRequest $request, Personnel $personnel): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            if ($personnel->image) {
                Storage::disk('public')->delete($personnel->image);
            }
            $data['image'] = Storage::disk('public')->put('personnel', $request->file('image'));
        }

        $personnel->update($data);

        Activity::log('updated', $personnel, "Updated personnel: {$personnel->name}");

        return redirect()
            ->route('admin.personnel.index')
            ->with('success', "\"{$personnel->name}\" has been updated successfully.");
    }

    public function destroy(Personnel $personnel): RedirectResponse
    {
        $name = $personnel->name;

        if ($personnel->image) {
            Storage::disk('public')->delete($personnel->image);
        }

        Activity::log('deleted', $personnel, "Deleted personnel: {$name}");

        $personnel->delete();

        return redirect()
            ->route('admin.personnel.index')
            ->with('success', "\"{$name}\" has been deleted.");
    }

    public function toggle(Personnel $personnel): JsonResponse
    {
        $personnel->update(['is_active' => !$personnel->is_active]);

        Activity::log('updated', $personnel, ($personnel->is_active ? 'Enabled' : 'Disabled') . " personnel: {$personnel->name}");

        return response()->json([
            'success' => true,
            'is_active' => $personnel->is_active,
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate([
            'items' => ['required', 'array'],
            'items.*' => ['integer', 'exists:personnel,id'],
        ]);

        foreach ($request->items as $index => $id) {
            Personnel::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $request->validate([
            'action' => ['required', 'in:enable,disable,delete'],
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:personnel,id'],
        ]);

        $items = Personnel::whereIn('id', $request->ids)->get();
        $count = $items->count();

        switch ($request->action) {
            case 'enable':
                Personnel::whereIn('id', $request->ids)->update(['is_active' => true]);
                $msg = "{$count} members enabled.";
                break;
            case 'disable':
                Personnel::whereIn('id', $request->ids)->update(['is_active' => false]);
                $msg = "{$count} members disabled.";
                break;
            case 'delete':
                foreach ($items as $item) {
                    if ($item->image) {
                        Storage::disk('public')->delete($item->image);
                    }
                    $item->delete();
                }
                $msg = "{$count} members deleted.";
                break;
        }

        return redirect()->route('admin.personnel.index')->with('success', $msg);
    }
}
