<?php

namespace App\Actions\Auth\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminLoginAction
{
    public function execute(array $data): array
    {
        $admin = User::where('email', $data['email'])->first();

        if (! $admin || ! Hash::check($data['password'], $admin->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (! in_array($admin->role, [User::ROLE_ADMIN, User::ROLE_SUPERADMIN], true)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $admin->createToken('admin_dashboard')->plainTextToken;

        return [
            'admin' => $admin,
            'token' => $token,
        ];
    }
}
