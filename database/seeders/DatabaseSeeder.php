<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $admins = [
            [
                'firstname' => 'Rebal',
                'lastname' => 'Daoud',
                'phone' => '+998994291',
                'email' => 'dawoodrebal@gmail.com',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_ADMIN,
            ],

            [
                'firstname' => 'Pierre',
                'lastname' => 'Battikh',
                'phone' => '+991114108',
                'email' => 'battikhpierre@gmail.com',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_ADMIN,
            ]
        ];

        foreach ($admins as $admin) {
            User::updateOrCreate(
                ['email' => $admin['email']],
                $admin
            );
        }

        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
