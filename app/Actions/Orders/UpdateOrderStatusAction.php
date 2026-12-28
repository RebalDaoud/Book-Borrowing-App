<?php

namespace App\Actions\Orders;

use App\Models\Order;
use InvalidArgumentException;

class UpdateOrderStatusAction
{
    public function execute(Order $order, string $status): Order
    {
        if ($status === 'waiting-delivery') {
            $this->moveToWaitingDelivery($order);
        } else if ($status === 'delivered') {
            $this->moveToDelivered($order);
        } else if ($status === 'closed') {
            $this->closeOrder($order);
        } else {
            throw new InvalidArgumentException("Invalid order status: {$status}");
        }

        return $order->fresh();
    }

    private function moveToWaitingDelivery(Order $order): void
    {
        if ($order->status !== 'pending') {
            throw new InvalidArgumentException("Cannot change order status from {$order->status} to waiting-delivery");
        }

        $order->status = 'waiting-delivery';
        $order->save();
    }

    private function moveToDelivered(Order $order): void
    {
        if ($order->status !== 'waiting-delivery') {
            throw new InvalidArgumentException("Cannot change order status from {$order->status} to delivered");
        }

        $order->status = 'delivered';
        // $order->due_date = now()->addDays(7);
        $order->save();
    }

    private function closeOrder(Order $order): void
    {
        if ($order->status !== 'delivered') {
            throw new InvalidArgumentException("Cannot change order status from {$order->status} to closed");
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
        // background task that runs daily???
        
        $dueDate = $order->due_date;
        $overdueSeconds = now()->getTimestamp() - $dueDate->getTimestamp();
        $overdueDays = max(0, (int) floor($overdueSeconds / 86400));
        $order->penalty = 0.05 * $order->total * $overdueDays;
        $order->status = 'closed';
        $order->save();
    }
}
