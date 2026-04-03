<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ContentVersion;
use App\Models\PageSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PageSectionController extends Controller
{
    public function index(Request $request): View
    {
        $sections = PageSection::query()
            ->when($request->search, fn($q, $search) =>
                $q->where('section_key', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
            )
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.sections.index', compact('sections'));
    }

    public function create(): View
    {
        return view('admin.sections.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'section_key' => 'required|string|max:255|unique:page_sections,section_key',
            'title.en' => 'nullable|string|max:255',
            'title.th' => 'nullable|string|max:255',
            'headline.en' => 'nullable|string|max:500',
            'headline.th' => 'nullable|string|max:500',
            'subheadline.en' => 'nullable|string|max:500',
            'subheadline.th' => 'nullable|string|max:500',
            'badge_text.en' => 'nullable|string|max:255',
            'badge_text.th' => 'nullable|string|max:255',
            'cta_button_1_text.en' => 'nullable|string|max:255',
            'cta_button_1_text.th' => 'nullable|string|max:255',
            'cta_button_2_text.en' => 'nullable|string|max:255',
            'cta_button_2_text.th' => 'nullable|string|max:255',
            'content.en' => 'nullable|string',
            'content.th' => 'nullable|string',
            'cta_button_1_link' => 'nullable|string|max:500',
            'cta_button_2_link' => 'nullable|string|max:500',
            'link' => 'nullable|string|max:500',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp,svg|max:10240',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data = [
            'section_key' => $request->input('section_key'),
            'title' => $request->input('title'),
            'headline' => $request->input('headline'),
            'subheadline' => $request->input('subheadline'),
            'badge_text' => $request->input('badge_text'),
            'cta_button_1_text' => $request->input('cta_button_1_text'),
            'cta_button_1_link' => $request->input('cta_button_1_link'),
            'cta_button_2_text' => $request->input('cta_button_2_text'),
            'cta_button_2_link' => $request->input('cta_button_2_link'),
            'link' => $request->input('link'),
            'content' => $request->input('content'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $request->input('sort_order', 0),
            'updated_by' => auth('admin')->id(),
        ];

        if ($request->hasFile('background_image')) {
            $file = $request->file('background_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $data['background_image'] = $file->storeAs('sections', $filename, 'public');
        }

        $section = PageSection::create($data);

        Activity::log('created', $section, "Created section: {$section->section_key}");

        return redirect()->route('admin.sections.index')
            ->with('success', 'Section created successfully.');
    }

    public function show(PageSection $section): View
    {
        $section->load('versions.admin', 'updater');

        return view('admin.sections.show', compact('section'));
    }

    public function edit(PageSection $section): View
    {
        return view('admin.sections.edit', compact('section'));
    }

    public function update(Request $request, PageSection $section): RedirectResponse
    {
        $validated = $request->validate([
            'section_key' => 'required|string|max:255|unique:page_sections,section_key,' . $section->id,
            'title.en' => 'nullable|string|max:255',
            'title.th' => 'nullable|string|max:255',
            'headline.en' => 'nullable|string|max:500',
            'headline.th' => 'nullable|string|max:500',
            'subheadline.en' => 'nullable|string|max:500',
            'subheadline.th' => 'nullable|string|max:500',
            'badge_text.en' => 'nullable|string|max:255',
            'badge_text.th' => 'nullable|string|max:255',
            'cta_button_1_text.en' => 'nullable|string|max:255',
            'cta_button_1_text.th' => 'nullable|string|max:255',
            'cta_button_2_text.en' => 'nullable|string|max:255',
            'cta_button_2_text.th' => 'nullable|string|max:255',
            'content.en' => 'nullable|string',
            'content.th' => 'nullable|string',
            'cta_button_1_link' => 'nullable|string|max:500',
            'cta_button_2_link' => 'nullable|string|max:500',
            'link' => 'nullable|string|max:500',
            'background_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp,svg|max:10240',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Track version history for translatable fields
        $translatableFields = ['title', 'headline', 'subheadline', 'badge_text', 'cta_button_1_text', 'cta_button_2_text', 'content'];
        foreach ($translatableFields as $field) {
            $oldValue = json_encode($section->getTranslations($field));
            $newValue = json_encode($request->input($field));
            if ($oldValue !== $newValue) {
                ContentVersion::create([
                    'versionable_type' => PageSection::class,
                    'versionable_id' => $section->id,
                    'admin_id' => auth('admin')->id(),
                    'field_name' => $field,
                    'old_value' => $oldValue,
                    'new_value' => $newValue,
                ]);
            }
        }

        // Track non-translatable fields
        $otherFields = ['section_key', 'cta_button_1_link', 'cta_button_2_link', 'link'];
        foreach ($otherFields as $field) {
            $oldValue = $section->{$field};
            $newValue = $request->input($field);
            if ($oldValue !== $newValue) {
                ContentVersion::create([
                    'versionable_type' => PageSection::class,
                    'versionable_id' => $section->id,
                    'admin_id' => auth('admin')->id(),
                    'field_name' => $field,
                    'old_value' => $oldValue,
                    'new_value' => $newValue,
                ]);
            }
        }

        $data = [
            'section_key' => $request->input('section_key'),
            'title' => $request->input('title'),
            'headline' => $request->input('headline'),
            'subheadline' => $request->input('subheadline'),
            'badge_text' => $request->input('badge_text'),
            'cta_button_1_text' => $request->input('cta_button_1_text'),
            'cta_button_1_link' => $request->input('cta_button_1_link'),
            'cta_button_2_text' => $request->input('cta_button_2_text'),
            'cta_button_2_link' => $request->input('cta_button_2_link'),
            'link' => $request->input('link'),
            'content' => $request->input('content'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $request->input('sort_order', 0),
            'updated_by' => auth('admin')->id(),
        ];

        if ($request->hasFile('background_image')) {
            // Delete old image
            if ($section->background_image) {
                Storage::disk('public')->delete($section->background_image);
            }
            $file = $request->file('background_image');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $data['background_image'] = $file->storeAs('sections', $filename, 'public');
        }

        $section->update($data);

        Activity::log('updated', $section, "Updated section: {$section->section_key}");

        return redirect()->route('admin.sections.index')
            ->with('success', 'Section updated successfully.');
    }

    public function destroy(PageSection $section): RedirectResponse
    {
        if ($section->background_image) {
            Storage::disk('public')->delete($section->background_image);
        }

        Activity::log('deleted', $section, "Deleted section: {$section->section_key}");

        $section->versions()->delete();
        $section->delete();

        return redirect()->route('admin.sections.index')
            ->with('success', 'Section deleted successfully.');
    }
}
