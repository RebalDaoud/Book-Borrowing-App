<?php

namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class OrderController extends Controller implements HasMiddleware
{

    public static function middleware()
    {
        return new Middleware('auth:sanctum');
    }

    public function getOrders(Request $request)
    {
        $user = $request->user();
        $query = Order::query();
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            if ($request->filled('status')) {
                $query->where('status', $request->query('status'));
            }
            $orders = $query
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->cursorPaginate(15);
            return response()->json($orders);
        }
        else {
            $orders = $user->orders()
                ->orderByDesc('id')
                ->cursorPaginate(15);
            return response()->json($orders);
        }
    }

    public function placeOrder(Request $request)
    {
        $user = $request->user();
        $order = new Order();
        $order->user_id = $user->id;
        // Set other order properties as needed, do math, and set due date
        // + check for balance before placing the order, if not enough balance, return error
        // check for the availability of the books by comparing the order_details table copies, with the available copies in the books table, if not enough copies, return error
        // decrement the user's balance, and increment the library's balance accordingly
        // decrement the copies of the loaned books by the quantity of the order_details table, and update the order_details table to reflect the loaned state

        return response()->json($order, 201);
    }

}
