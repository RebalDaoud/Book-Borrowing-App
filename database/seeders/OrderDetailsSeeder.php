<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use RuntimeException;

class OrderDetailsSeeder extends Seeder
{
    private const USER_EMAILS = [
        'amira.haddad@example.com',
        'karim.mansour@example.com',
        'lina.khoury@example.com',
    ];

    public function run(): void
    {
        $userIds = User::whereIn('email', self::USER_EMAILS)->pluck('id');
        $books = Book::where('number_of_copies', '>', 0)->orderBy('id')->get();

        if ($userIds->count() !== count(self::USER_EMAILS)) {
            throw new RuntimeException('Run UserSeeder before OrderDetailsSeeder.');
        }
        if ($books->isEmpty()) {
            throw new RuntimeException('Run BookSeeder before OrderDetailsSeeder.');
        }

        $placedOnDates = collect(range(0, 19))
            ->map(fn (int $index) => $this->placedOn($index))
            ->all();

        $orders = Order::whereIn('user_id', $userIds)
            ->whereIn('placed_on', $placedOnDates)
            ->orderBy('id')
            ->get();

        if ($orders->count() !== 20) {
            throw new RuntimeException('Run OrderSeeder before OrderDetailsSeeder.');
        }

        foreach ($orders as $index => $order) {
            $selectedBooks = collect([
                $books[$index % $books->count()],
                $books[($index + 1) % $books->count()],
            ])->unique('id');

            foreach ($selectedBooks as $book) {
                $detail = OrderDetails::firstOrNew([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                ]);
                $detail->copies = 1;
                $detail->book_state = in_array($order->status, ['closed', 'cancelled'], true)
                    ? 'returned'
                    : 'loaned';
                $detail->save();
            }

            $order->total = $selectedBooks->sum(fn (Book $book) => (float) $book->price);
            $order->save();
        }
    }

    private function placedOn(int $index): Carbon
    {
        return Carbon::today()->subDays(19 - $index)->setTime(10, 0);
    }
}
