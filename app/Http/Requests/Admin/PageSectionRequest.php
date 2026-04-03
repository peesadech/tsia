<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'section_key' => [
                'required',
                'string',
                'max:100',
                Rule::unique('page_sections', 'section_key')->ignore($this->route('page_section')),
            ],
            'headline.en'          => 'nullable|string|max:500',
            'headline.th'          => 'nullable|string|max:500',
            'subheadline.en'       => 'nullable|string|max:500',
            'subheadline.th'       => 'nullable|string|max:500',
            'badge_text.en'        => 'nullable|string|max:100',
            'badge_text.th'        => 'nullable|string|max:100',
            'background_image'     => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:10240',
            'cta_button_1_text.en' => 'nullable|string|max:100',
            'cta_button_1_link'    => 'nullable|string|max:500',
            'cta_button_2_text.en' => 'nullable|string|max:100',
            'cta_button_2_link'    => 'nullable|string|max:500',
            'link'                 => 'nullable|string|max:500',
            'is_active'            => 'nullable|boolean',
            'sort_order'           => 'nullable|integer|min:0',
        ];
    }
}
