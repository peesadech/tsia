<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                $isUpdate
                    ? Rule::unique('admins', 'email')->ignore($this->route('admin'))
                    : Rule::unique('admins', 'email'),
            ],
            'password' => [$isUpdate ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', 'in:super_admin,admin,editor'],
            'status' => ['required', 'boolean'],
        ];

        return $rules;
    }
}
