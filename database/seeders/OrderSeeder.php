<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

class OrderSeeder extends Seeder
{
    private const USER_EMAILS = [
        'amira.haddad@example.com',
        'karim.mansour@example.com',
        'lina.khoury@example.com',
    ];

    private const STATUSES = [
        'pending',
        'waiting-delivery',
        'delivered',
        'closed',
        'cancelled',
    ];

    public function run(): void
    {
        $users = User::whereIn('email', self::USER_EMAILS)->get()->keyBy('email');
        if ($users->count() !== count(self::USER_EMAILS)) {
            throw new RuntimeException('Run UserSeeder before OrderSeeder.');
        }

        foreach (range(0, 19) as $index) {
            $user = $users->get(self::USER_EMAILS[$index % count(self::USER_EMAILS)]);
            $placedOn = $this->placedOn($index);
            $status = self::STATUSES[$index % count(self::STATUSES)];

            $order = Order::firstOrNew([
                'user_id' => $user->id,
                'placed_on' => $placedOn,
            ]);
            $order->created_at = $placedOn;
            $order->status = $status;
            $order->due_date = $placedOn->copy()->addDays(7)->endOfDay();
            $order->delivery_location = "{$user->firstname} {$user->lastname}, Sample Address ".($index + 1);
            $order->total = 0;
            $order->penalty = 0;
            $order->save();
        }
    }

    private function placedOn(int $index): Carbon
    {
        return Carbon::today()->subDays(19 - $index)->setTime(10, 0);
    }
}
