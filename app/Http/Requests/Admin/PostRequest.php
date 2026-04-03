<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title.en'           => 'required|string|max:255',
            'title.th'           => 'nullable|string|max:255',
            'summary.en'         => 'nullable|string|max:500',
            'summary.th'         => 'nullable|string|max:500',
            'content.en'         => 'nullable|string',
            'content.th'         => 'nullable|string',
            'featured_image'     => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'category_id'        => 'nullable|exists:post_categories,id',
            'tags'               => 'nullable|array',
            'tags.*'             => 'exists:tags,id',
            'status'             => 'required|in:draft,scheduled,published,archived',
            'published_at'       => 'nullable|date|required_if:status,scheduled',
            'seo_title.en'       => 'nullable|string|max:255',
            'seo_title.th'       => 'nullable|string|max:255',
            'seo_description.en' => 'nullable|string|max:500',
            'seo_description.th' => 'nullable|string|max:500',
            'meta_keywords'      => 'nullable|string|max:255',
            'sort_order'         => 'nullable|integer|min:0',
            'is_featured'        => 'nullable|boolean',
        ];
    }
}
