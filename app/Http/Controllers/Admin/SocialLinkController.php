<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SocialLink;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SocialLinkController extends Controller
{
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'url' => 'required|url|max:500',
            'icon' => 'nullable|image|max:1024',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = SocialLink::max('sort_order') + 1;

        if ($request->hasFile('icon')) {
            $data['icon'] = Storage::disk('public')->put('social-icons', $request->file('icon'));
        }

        $link = SocialLink::create($data);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'link' => [
                    'id' => $link->id,
                    'name' => $link->name,
                    'url' => $link->url,
                    'icon' => $link->icon ? asset('storage/' . $link->icon) : null,
                    'is_active' => $link->is_active,
                ],
            ]);
        }

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Social link added.')
            ->withFragment('social');
    }

    public function update(Request $request, SocialLink $socialLink): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'url' => 'required|url|max:500',
            'icon' => 'nullable|image|max:1024',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('icon')) {
            if ($socialLink->icon) {
                Storage::disk('public')->delete($socialLink->icon);
            }
            $data['icon'] = Storage::disk('public')->put('social-icons', $request->file('icon'));
        }

        $socialLink->update($data);

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Social link updated.')
            ->withFragment('social');
    }

    public function destroy(SocialLink $socialLink): RedirectResponse
    {
        if ($socialLink->icon) {
            Storage::disk('public')->delete($socialLink->icon);
        }

        $socialLink->delete();

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Social link deleted.')
            ->withFragment('social');
    }

    public function toggle(SocialLink $socialLink): JsonResponse
    {
        $socialLink->update(['is_active' => !$socialLink->is_active]);

        return response()->json(['success' => true, 'is_active' => $socialLink->is_active]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $request->validate(['items' => 'required|array', 'items.*' => 'integer|exists:social_links,id']);

        foreach ($request->items as $i => $id) {
            SocialLink::where('id', $id)->update(['sort_order' => $i]);
        }

        return response()->json(['success' => true]);
    }
}
