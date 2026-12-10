<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class OrderDetailController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        new Middleware('auth:sanctum');
    }

    public function getOrder(Request $request, int|string $order_id) {
        $user = $request->user();
        if($user->isAdmin() || $user->isSuperAdmin()) {
            return response()->json(Order::findOrFail($order_id));
        }
        else {
            $order = $user->orders()->where('id', $order_id)->firstOrFail();
            return response()->json($order);
        }
    }

    public function updateOrder(Request $request, int|string $order_id) {
        // due date starts from the moment the order is placed, and it is set to 7 days by default
        // the idea is to change the state, + I need a background job to notify users about deadlines, add penalties for overdued books(which is checked by the join of orders and order_details tables)) and take it from the users account, adding to the library account
    }

    public function cancelOrder(Request $request, int|string $order_id) {
        $user = $request->user();
        $order = Order::findOrFail($order_id);
        if($order->status !== 'delivered' && ($user->isAdmin() || $user->isSuperAdmin())) {
            $order->update(['status' => 'cancelled']);
            return response()->json(['message' => 'Order cancelled successfully'], 204);
        }
        else if ($user->id === $order->user_id) {
            // soft deletions, only if ( <=24) hours have been passed on the placement of the order, otherwhise user can't cancel
            if ($order->status !== 'delivered' && $order->created_at->diffInHours(now()) <= 24) {
                $order->update(['status' => 'cancelled']);
                // return user's balance, and update the library's balance accordingly, + in the books table, increment the copies of the loaned books by the quantity of the order_details table, and update the order_details table to reflect the cancellation(book set to returned)
                return response()->json(['message' => 'Order cancelled successfully'], 204);
            }
            else {
                return response()->json(['error' => 'Cannot cancel order after 24 hours'], 400);
            }
        }
        else {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
    }
}
