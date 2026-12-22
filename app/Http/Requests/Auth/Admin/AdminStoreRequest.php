<?php

namespace App\Http\Requests\Auth\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'firstname' => ['required', 'string', 'max:15'],
            'lastname'  => ['required', 'string', 'max:15'],
            'phone'      => ['required', 'string', 'regex:/^[0-9]{10}$/', 'unique:users,phone'],
            'email'      => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password'   => ['required', 'string', 'min:8', 'confirmed'],
            'role'       => ['nullable', 'string', Rule::in([User::ROLE_ADMIN])],
        ];
    }
}