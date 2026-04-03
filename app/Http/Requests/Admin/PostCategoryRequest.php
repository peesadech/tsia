<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PostCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name.en'        => 'required|string|max:255',
            'name.th'        => 'nullable|string|max:255',
            'description.en' => 'nullable|string|max:500',
            'description.th' => 'nullable|string|max:500',
            'status'         => 'required|boolean',
            'sort_order'     => 'nullable|integer|min:0',
        ];
    }
}
