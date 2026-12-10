<?php

namespace App\Actions\Auth\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminStoreAction
{
    public function execute(array $data): User
    {
        return User::create([
            'firstname' => $data['firstname'],
            'lastname'  => $data['lastname'],
            'phone'      => $data['phone'],
            'email'      => $data['email'],
            'password'   => Hash::make($data['password']),
            'role'       => $data['role'] ?? User::ROLE_ADMIN,
            'fcm_token' => $data['fcm_token'] ?? '',
        ]);
    }
}