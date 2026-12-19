<?php

namespace App\Actions\Orders;

use App\Models\LibraryMoneyAccount;
use App\Models\Order;
use App\Models\User;

class CancelOrderAction
{
    public function execute(Order $order): ?string
    {
        $userAccount = $order->user?->librayMoneyAccount;
        if (!$userAccount) {
            return 'User balance account not found';
        }

        $libraryAccount = LibraryMoneyAccount::whereHas('user', function ($query) {
            $query->where('role', User::ROLE_SUPERADMIN);
        })->first();
        if (!$libraryAccount) {
            return 'Library balance account is not configured';
        }

        foreach ($order->details as $detail) {
            if ($detail->book_state === 'loaned') {
                $detail->book_state = 'returned';
                $detail->save();

                if ($detail->book) {
                    $detail->book->number_of_copies += $detail->copies;
                    $detail->book->save();
                }
            }
        }

        $userAccount->balance += (float) $order->total;
        $userAccount->save();

        $libraryAccount->balance -= (float) $order->total;
        $libraryAccount->save();

        $order->status = 'cancelled';
        $order->save();

        return null;
    }
}
