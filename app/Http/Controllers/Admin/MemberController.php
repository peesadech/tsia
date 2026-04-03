<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AdminMemberRequest;
use App\Models\Activity;
use App\Models\Member;
use App\Models\MemberType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $query = Member::with('memberType');

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('member_code', 'like', "%{$search}%")
                  ->orWhere('organization_name', 'like', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($typeId = $request->get('member_type')) {
            $query->where('member_type_id', $typeId);
        }

        $sort = $request->get('sort', 'newest');
        $query = match ($sort) {
            'oldest' => $query->oldest(),
            'name' => $query->orderBy('first_name')->orderBy('last_name'),
            default => $query->latest(),
        };

        $members = $query->paginate(20)->withQueryString();
        $memberTypes = MemberType::ordered()->get();

        $stats = [
            'total' => Member::count(),
            'pending' => Member::where('status', 'pending')->count(),
            'approved' => Member::where('status', 'approved')->count(),
            'suspended' => Member::where('status', 'suspended')->count(),
        ];

        return view('admin.members.index', compact('members', 'memberTypes', 'stats'));
    }

    public function create(): View
    {
        $memberTypes = MemberType::active()->ordered()->get();

        return view('admin.members.create', compact('memberTypes'));
    }

    public function store(AdminMemberRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['show_in_directory'] = $request->boolean('show_in_directory');
        $data['registration_source'] = 'admin';
        $data['status'] = $request->get('status', 'approved');
        $data['created_by'] = auth('admin')->id();
        $data['updated_by'] = auth('admin')->id();

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = Storage::disk('public')->put('members', $request->file('profile_image'));
        }

        // Auto-generate member code if approved and not provided
        if ($data['status'] === 'approved' && empty($data['member_code'])) {
            $data['member_code'] = Member::generateMemberCode();
            $data['approved_at'] = now();
            $data['approved_by'] = auth('admin')->id();
        }

        $member = Member::create($data);

        $member->logStatusChange($data['status'], 'Created by admin');

        Activity::log('created', $member, "Created member: {$member->full_name}");

        return redirect()->route('admin.members.show', $member)
            ->with('success', "Member \"{$member->full_name}\" created successfully.");
    }

    public function show(Member $member): View
    {
        $member->load('memberType', 'documents', 'statusLogs.admin', 'approver', 'rejecter');

        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        $memberTypes = MemberType::active()->ordered()->get();

        return view('admin.members.edit', compact('member', 'memberTypes'));
    }

    public function update(AdminMemberRequest $request, Member $member): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['show_in_directory'] = $request->boolean('show_in_directory');
        $data['updated_by'] = auth('admin')->id();

        if ($request->hasFile('profile_image')) {
            if ($member->profile_image) {
                Storage::disk('public')->delete($member->profile_image);
            }
            $data['profile_image'] = Storage::disk('public')->put('members', $request->file('profile_image'));
        }

        $member->update($data);

        Activity::log('updated', $member, "Updated member: {$member->full_name}");

        return redirect()->route('admin.members.show', $member)
            ->with('success', "Member \"{$member->full_name}\" updated successfully.");
    }

    public function approve(Member $member): RedirectResponse
    {
        $member->logStatusChange('approved');
        $member->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth('admin')->id(),
            'member_code' => $member->member_code ?? Member::generateMemberCode(),
        ]);

        Activity::log('published', $member, "Approved member: {$member->full_name}");

        return redirect()->route('admin.members.show', $member)
            ->with('success', "Member \"{$member->full_name}\" has been approved. Code: {$member->member_code}");
    }

    public function reject(Request $request, Member $member): RedirectResponse
    {
        $request->validate(['rejection_reason' => 'required|string|max:1000']);

        $member->logStatusChange('rejected', $request->rejection_reason);
        $member->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => auth('admin')->id(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        Activity::log('archived', $member, "Rejected member: {$member->full_name}");

        return redirect()->route('admin.members.show', $member)
            ->with('success', "Member \"{$member->full_name}\" has been rejected.");
    }

    public function suspend(Member $member): RedirectResponse
    {
        $member->logStatusChange('suspended');
        $member->update(['status' => 'suspended']);

        Activity::log('archived', $member, "Suspended member: {$member->full_name}");

        return redirect()->route('admin.members.show', $member)
            ->with('success', "Member \"{$member->full_name}\" has been suspended.");
    }

    public function destroy(Member $member): RedirectResponse
    {
        $name = $member->full_name;

        if ($member->profile_image) {
            Storage::disk('public')->delete($member->profile_image);
        }
        foreach ($member->documents as $doc) {
            Storage::disk('public')->delete($doc->file_path);
        }

        Activity::log('deleted', $member, "Deleted member: {$name}");
        $member->delete();

        return redirect()->route('admin.members.index')
            ->with('success', "Member \"{$name}\" has been deleted.");
    }

    public function export(Request $request): StreamedResponse
    {
        $members = Member::with('memberType')->approved()->ordered()->get();

        return response()->streamDownload(function () use ($members) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Member Code', 'Name', 'Email', 'Phone', 'Organization', 'Type', 'Status', 'Registered']);

            foreach ($members as $m) {
                fputcsv($out, [
                    $m->member_code,
                    $m->full_name,
                    $m->email,
                    $m->phone,
                    $m->organization_name,
                    $m->memberType?->name,
                    $m->status,
                    $m->created_at->format('Y-m-d'),
                ]);
            }
            fclose($out);
        }, 'members-' . date('Y-m-d') . '.csv');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $request->validate([
            'action' => ['required', 'in:approve,suspend,delete'],
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:members,id'],
        ]);

        $count = count($request->ids);

        switch ($request->action) {
            case 'approve':
                foreach (Member::whereIn('id', $request->ids)->get() as $m) {
                    $m->logStatusChange('approved');
                    $m->update([
                        'status' => 'approved',
                        'approved_at' => now(),
                        'approved_by' => auth('admin')->id(),
                        'member_code' => $m->member_code ?? Member::generateMemberCode(),
                    ]);
                }
                $msg = "{$count} members approved.";
                break;
            case 'suspend':
                Member::whereIn('id', $request->ids)->update(['status' => 'suspended']);
                $msg = "{$count} members suspended.";
                break;
            case 'delete':
                Member::whereIn('id', $request->ids)->each(fn ($m) => $m->delete());
                $msg = "{$count} members deleted.";
                break;
        }

        return redirect()->route('admin.members.index')->with('success', $msg);
    }
}
