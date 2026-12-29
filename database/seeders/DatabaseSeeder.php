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

        $superAdmins = [
            [
                'firstname' => 'Rebal',
                'lastname' => 'Daoud',
                'phone' => '0998994291',
                'email' => 'dawoodrebal@gmail.com',
                'password' => Hash::make('Password123!'),
                'role' => User::ROLE_SUPERADMIN,
                'fcm_token' => '',
            ],

            // [
            //     'firstname' => 'Pierre',
            //     'lastname' => 'Battikh',
            //     'phone' => '0991114108',
            //     'email' => 'battikhpierre@gmail.com',
            //     'password' => Hash::make('Password123!'),
            //     'role' => User::ROLE_SUPERADMIN,
            //     'fcm_token' => '',
            // ]
        ];

        foreach ($superAdmins as $superAdmin) {
            $user = User::updateOrCreate(
                ['email' => $superAdmin['email']],
                $superAdmin
            );

            $user->libraryMoneyAccount()->create([
                'balance' => 0,
            ]);

        }

        $this->call(BookSeeder::class);
        $this->call([
            UserSeeder::class,
            OrderSeeder::class,
            OrderDetailsSeeder::class,
        ]);

        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
