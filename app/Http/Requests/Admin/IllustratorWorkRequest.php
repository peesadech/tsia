<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class IllustratorWorkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'illustrator_id' => ['required', 'exists:illustrators,id'],
            'title' => ['required', 'array'],
            'title.en' => ['required', 'string', 'max:255'],
            'title.th' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'array'],
            'short_description.en' => ['nullable', 'string', 'max:500'],
            'short_description.th' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'array'],
            'description.en' => ['nullable', 'string'],
            'description.th' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'thumbnail_image' => ['nullable', 'image', 'max:2048'],
            'year' => ['nullable', 'string', 'max:4'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:draft,published'],
        ];
    }
}
