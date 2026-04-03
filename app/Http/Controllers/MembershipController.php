<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberRegistrationRequest;
use App\Models\Member;
use App\Models\MemberDocument;
use App\Models\MemberType;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MembershipController extends Controller
{
    public function register(): View
    {
        if (!(SiteSetting::get()->show_member_register ?? true)) {
            abort(404);
        }

        $memberTypes = MemberType::active()->ordered()->get();
        return view('public.membership.register', compact('memberTypes'));
    }

    public function store(MemberRegistrationRequest $request): RedirectResponse
    {
        if (!(SiteSetting::get()->show_member_register ?? true)) {
            abort(404);
        }
        $data = $request->validated();
        unset($data['accept_terms'], $data['documents'], $data['profile_image']);

        $data['registration_source'] = 'frontend';
        $data['status'] = 'pending';

        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = Storage::disk('public')->put('members', $request->file('profile_image'));
        }

        $member = Member::create($data);

        // Upload documents
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = Storage::disk('public')->put('members/documents', $file);
                MemberDocument::create([
                    'member_id' => $member->id,
                    'document_type' => 'attachment',
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'file_size' => $file->getSize(),
                    'mime_type' => $file->getMimeType(),
                    'uploaded_by_type' => 'member',
                ]);
            }
        }

        return redirect()->route('membership.success', ['locale' => app()->getLocale()])
            ->with('member_name', $member->full_name);
    }

    public function success(): View
    {
        return view('public.membership.success');
    }

    public function directory(): View
    {
        if (!(SiteSetting::get()->show_member_directory ?? true)) {
            abort(404);
        }

        $members = Member::directory()
            ->with('memberType')
            ->ordered()
            ->latest()
            ->get();

        return view('public.membership.directory', compact('members'));
    }
}
