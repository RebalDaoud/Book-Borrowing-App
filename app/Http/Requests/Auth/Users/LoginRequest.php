<?php

namespace App\Http\Requests\Auth\Users;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone'    => ['required', 'string', 'max:10'],
            'password' => ['required', 'string'],
        ];
    }
}
