<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'firstname' => 'Amira',
                'lastname' => 'Haddad',
                'phone' => '0912345001',
                'email' => 'amira.haddad@example.com',
            ],
            [
                'firstname' => 'Karim',
                'lastname' => 'Mansour',
                'phone' => '0912345002',
                'email' => 'karim.mansour@example.com',
            ],
            [
                'firstname' => 'Lina',
                'lastname' => 'Khoury',
                'phone' => '0912345003',
                'email' => 'lina.khoury@example.com',
            ],
        ];

        foreach ($users as $userData) {
            $user = User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    ...$userData,
                    'password' => Hash::make('Password123!'),
                    'role' => User::ROLE_USER,
                    'fcm_token' => '',
                ]
            );

            $user->libraryMoneyAccount()->firstOrCreate([], ['balance' => 1000]);
        }
    }
}
