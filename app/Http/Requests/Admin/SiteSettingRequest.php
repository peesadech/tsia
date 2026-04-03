<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'site_name' => ['required', 'array'],
            'site_name.en' => ['required', 'string', 'max:255'],
            'site_name.th' => ['nullable', 'string', 'max:255'],
            'site_description' => ['nullable', 'array'],
            'site_description.en' => ['nullable', 'string', 'max:1000'],
            'site_description.th' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'favicon' => ['nullable', 'image', 'max:1024'],
            'primary_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'show_member_directory' => ['nullable', 'boolean'],
            'show_member_login' => ['nullable', 'boolean'],
            'show_member_register' => ['nullable', 'boolean'],
            'contact_email' => ['nullable', 'email'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'meta_title' => ['nullable', 'array'],
            'meta_title.en' => ['nullable', 'string', 'max:255'],
            'meta_title.th' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'array'],
            'meta_description.en' => ['nullable', 'string', 'max:500'],
            'meta_description.th' => ['nullable', 'string', 'max:500'],
        ];
    }
}
