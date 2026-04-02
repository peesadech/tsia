<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'title' => ['nullable', 'array'],
            'title.en' => ['nullable', 'string', 'max:255'],
            'title.th' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'array'],
            'subtitle.en' => ['nullable', 'string', 'max:255'],
            'subtitle.th' => ['nullable', 'string', 'max:255'],
            'desktop_image' => [$isUpdate ? 'nullable' : 'required', 'image', 'max:4096'],
            'mobile_image' => ['nullable', 'image', 'max:4096'],
            'button_text' => ['nullable', 'array'],
            'button_text.en' => ['nullable', 'string', 'max:100'],
            'button_text.th' => ['nullable', 'string', 'max:100'],
            'button_link' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'boolean'],
        ];
    }
}
