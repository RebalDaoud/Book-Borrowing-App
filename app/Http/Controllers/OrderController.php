<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\LibraryMoneyAccount;
use App\Models\Order;
use App\Models\OrderDetails;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Carbon;


class OrderController extends Controller implements HasMiddleware
{

    public static function middleware()
    {
        return[ new Middleware('auth:sanctum'),];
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
                ->with([
                    'user:id,firstname,lastname,phone',
                    'details:id,order_id,book_id,copies',
                    'details.book:id,title',
                ])
                ->orderBy('created_at', 'asc')
                ->orderByDesc('id')
                ->cursorPaginate(15); // it's not rational to get them all at once

            $orders->through(function (Order $order): Order {
                $user = $order->user;
                $order->setRelation('user', $user ? collect([
                    'username' => trim("{$user->firstname} {$user->lastname}"),
                    'phone' => $user->phone,
                ]) : null);
                $order->setRelation('details', $order->details->map(fn (OrderDetails $detail): array => [
                    'title' => $detail->book?->title,
                    'copies' => (int) $detail->copies,
                ]));

                return $order;
            });

            return response()->json($orders);
        } else {
            $orders = $user->orders()
                ->orderByDesc('id')
                ->cursorPaginate(15);
            return response()->json($orders);
        }
    }

    public function placeOrder(Request $request) // ask the Professor if we can change this to a transaction since it's more secure and consistent
    {
        // check for json body request to document for frontend
        $validated = $request->validate([
            'books' => ['required', 'array', 'min:1'],
            'books.*.book_id' => ['required', 'string', 'distinct', 'exists:books,id'],
            'books.*.copies' => ['required', 'integer', 'min:1'],
            'delivery_location' => ['required', 'string'],
            'due_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:+2 months'],
        ]);

        $user = $request->user();
        $userAccount = $user->libraryMoneyAccount;
        if (!$userAccount) {
            return response()->json(['error' => 'User balance account not found'], 422);
        }

        $libraryAccount = LibraryMoneyAccount::whereHas('user', function ($query) {
            $query->where('role', User::ROLE_SUPERADMIN);
        })->first();
        if (!$libraryAccount) {
            return response()->json(['error' => 'Library balance account is not configured'], 500);
        }

        $books = Book::whereIn('id', array_column($validated['books'], 'book_id'))
            ->get()
            ->keyBy('id');
        $total = 0;

        foreach ($validated['books'] as $item) {
            $book = $books->get($item['book_id']);
            if ($book->number_of_copies < $item['copies']) {
                return response()->json([
                    'error' => "Not enough copies available for book {$book->id}",
                ], 422);
            }

            $total += (float) $book->price * $item['copies'];
        }

        if ($userAccount->balance < $total) {
            return response()->json(['error' => 'Insufficient balance'], 422);
        }

        $order = new Order();
        $order->user_id = $user->id;
        $order->status = 'pending';
        $order->due_date = Carbon::parse($validated['due_date'])->endOfDay(); // ->addDays(1);
        $order->total = $total;
        $order->delivery_location = $validated['delivery_location'];
        $order->penalty = 0;
        $order->save();
        // this should have been a call to a service class, but for the sake of time, I will leave it here
        foreach ($validated['books'] as $item) {
            $book = $books->get($item['book_id']);

            $detail = new OrderDetails();
            $detail->book_id = $book->id;
            $detail->copies = $item['copies'];
            $detail->book_state = 'loaned';
            $order->details()->save($detail);

            $book->number_of_copies -= $item['copies'];
            $book->save();
        }

        $userAccount->balance -= $total;
        $userAccount->save();

        $libraryAccount->balance += $total;
        $libraryAccount->save();

        return response()->json($order->load('details'), 201); // check for the response body to document it for frontend
    }
}
