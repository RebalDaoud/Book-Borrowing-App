<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function getUserReport(Request $request) {
        $user = $request->user();
        if($user->isAdmin() || $user->isSuperAdmin()) {
            return redirect("/api/reports/admins");
        }
        // reports are generated but not saved/demanded on custom metrics like custom date ranges etc...
        $balance = $user->moneyAccount->balance;
        $torders_this_month = $user->orders()->whereMonth('placed_on', now()->month)->where('status', '!=', 'cancelled')->count();
        $closed_orders_this_month = $user->orders()->whereMonth('placed_on', now()->month)->where('status', 'closed')->count();
        $in_loan_orders = $torders_this_month - $closed_orders_this_month ;
        $favourite_author = Book::query()
        ->join('order_details', 'books.id', '=', 'order_details.book_id')
        ->join('orders', 'orders.id', '=', 'order_details.order_id')
        ->where('orders.user_id', $user->id)
        ->where('orders.status', '!=', 'cancelled')
        ->select('books.author', DB::raw('COUNT(books.author) as total'))
        ->groupBy('books.author')
        ->orderByDesc('total')
        ->first();
        $favourite_genre = Book::query()
        ->join('book_user', 'books.id', '=', 'book_user.book_id')
        ->where('book_user.user_id', $user->id)
        ->select('books.genre', DB::raw('COUNT(books.genre) as fav'))
        ->groupBy('books.genre')
        ->orderByDesc('fav')
        ->first();
        $favourite_borrowed_genre = Book::query()
        ->join('order_details', 'books.id', '=', 'order_details.book_id')
        ->join('orders', 'orders.id', '=', 'order_details.order_id')
        ->where('orders.user_id', $user->id)
        ->where('orders.status', 'closed')
        ->select('books.genre', DB::raw('COUNT(books.genre) as top'))
        ->groupBy('books.genre')
        ->orderByDesc('top')
        ->first();
        $end = now();
        $sums = $user->orders() ->where('status', 'closed')
        ->whereBetween('placed_on', [$end->copy()->subDays(30), $end])
        ->selectRaw('SUM(total) AS total_sum, SUM(penalty) AS penalty_sum')
        ->first();
        $tmoney_spent_closed = $sums->total_sum ?? 0;
        $tmoney_spent_penalty = $sums->penalty_sum ?? 0;
        $tmoney_spent_total = $tmoney_spent_closed + $tmoney_spent_penalty;
        $sums = $user->orders()->where('status', 'closed')
        ->whereBetween('placed_on', [$end->copy()->subDays(365), $end])
        ->selectRaw('SUM(total) AS total_sum, SUM(penalty) AS penalty_sum')
        ->first();
        $ymoney_spent_closed = $sums->total_sum ?? 0;
        $ymoney_spent_penalty = $sums->penalty_sum ?? 0;
        $ymoney_spent_total = $ymoney_spent_closed + $ymoney_spent_penalty;
        return response()->json([
            'balance' => $balance,
            'total_orders_this_month' => $torders_this_month,
            'closed_orders_this_month' => $closed_orders_this_month,
            'in_loan_orders' => $in_loan_orders,
            'favourite_author' => $favourite_author,
            'favourite_genre' => $favourite_genre,
            'favourite_borrowed_genre' => $favourite_borrowed_genre,
            'money_spent_last_30_days' => [
                'total' => $tmoney_spent_total,
                'closed' => $tmoney_spent_closed,
                'penalty' => $tmoney_spent_penalty
            ],
            'money_spent_last_365_days' => [
                'total' => $ymoney_spent_total,
                'closed' => $ymoney_spent_closed,
                'penalty' => $ymoney_spent_penalty
            ]
        ]);
    }
}
