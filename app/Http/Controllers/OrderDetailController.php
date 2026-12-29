<?php

namespace App\Http\Controllers;

use App\Actions\Orders\CancelOrderAction;
use App\Actions\Orders\UpdateOrderStatusAction;
use App\Models\Order;
use App\Models\OrderDetails;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use InvalidArgumentException;

class OrderDetailController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return[ new Middleware('auth:sanctum'),];
    }

    public function getOrder(Request $request, int|string $order_id)
    {
        $user = $request->user();
        if ($user->isAdmin() || $user->isSuperAdmin()) {
            $order = Order::with([
                'user:id,firstname,lastname,phone',
                'details:id,order_id,book_id,copies',
                'details.book:id,title',
            ])->findOrFail($order_id);

            $orderUser = $order->user;
            $order->setRelation('user', $orderUser ? collect([
                'username' => trim("{$orderUser->firstname} {$orderUser->lastname}"),
                'phone' => $orderUser->phone,
            ]) : null);
            $order->setRelation('details', $order->details->map(fn (OrderDetails $detail): array => [
                'title' => $detail->book?->title,
                'copies' => (int) $detail->copies,
            ]));

            return response()->json($order);
        } else {
            $order = $user->orders()->where('id', $order_id)->firstOrFail();
            return response()->json($order);
        }
    }

    public function updateOrder(Request $request, int|string $order_id, UpdateOrderStatusAction $updateOrderStatus)
    {
        // the update is on the status column, from pending to waiting delivery, and from waiting delivery to delivered, and from delivered to closed(closed means all books have been returned, the simulation is as if the user returns books physically, so the admin himself set the status to closed)
        // due date starts from the moment the order status is set to delivered, and it is set to 7 days by default, probably you need to check the logic of order placing in the OrderController

        // the idea is to change the state, dpeending on what state changes to what, there should be a different logic
        // from p to wd just update, from wd to d sets the due date to 7 days from that moment, from d to closed should do a lot of work
        // separate each logic in a different function in its own service layer, make sure the namespaces do not collide
        // IGNORE THIS FOR THE MOMENT: I need a background job to notify users about deadlines, add penalties for overdued books(which is checked by the join of orders and order_details tables)) and set it in the orders table, to be taken on return in case user's account goes empty

        $user = $request->user();
        if (!$user->isAdmin() && !$user->isSuperAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:waiting-delivery,delivered,closed'],
        ]);

        $order = Order::findOrFail($order_id);

        try {
            $order = $updateOrderStatus->execute($order, $validated['status']);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['error' => $exception->getMessage()], 400);
        }

        return response()->json([
            'message' => 'Order updated successfully',
            'order' => $order,
        ], 200);
    }

    public function cancelOrder(Request $request, int|string $order_id, CancelOrderAction $cancelOrder)
    {
        $user = $request->user();
        $order = Order::findOrFail($order_id);
        if ($order->status === 'cancelled') {
            return response()->json(['error' => 'Order is already cancelled'], 400);
        }
        // this should have gone in a job queue and returned the response immediately, extra admin priveleges, probably won't need it
        if ($order->status !== 'delivered' && ($user->isAdmin() || $user->isSuperAdmin())) {
            $error = $cancelOrder->execute($order);
            if ($error) {
                return response()->json(['error' => $error], 422);
            }
            return response()->json(['message' => 'Order cancelled successfully'], 204);
        }
        // this should have gone in a job queue and returned the response immediately
        else if ($user->id === $order->user_id) {
            // soft deletions, only if ( <=24) hours have been passed on the placement of the order, otherwhise user can't cancel
            if ($order->status !== 'delivered' && $order->placed_on->diffInHours(now()) <= 24) {
                // return user's balance, and update the library's balance accordingly, + in the books table, increment the copies of the loaned books by the quantity of the order_details table, and update the order_details table to reflect the cancellation(book set to returned)
                $error = $cancelOrder->execute($order);
                if ($error) {
                    return response()->json(['error' => $error], 422);
                }
                return response()->json(['message' => 'Order cancelled successfully'], 204);
            } else {
                return response()->json(['error' => 'Cannot cancel order after 24 hours'], 400);
            }
        } else {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
    }
}
