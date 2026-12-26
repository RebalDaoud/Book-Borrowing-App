<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LibraryMoneyAccount;

class MoneyAccountController extends Controller
{
    public function deposit(Request $request, int $user_id) {
        $user = $request->user();
        if($user->isAdmin() || $user->isSuperAdmin()) {

            $request->validate([
                'amount' => 'required|numeric|min:0.01',
            ]);

            $moneyAccount = LibraryMoneyAccount::where('user_id', $user_id)->first();

            if (!$moneyAccount) {
                return response()->json(['message' => 'Money account not found'], 404);
            }

            $moneyAccount->balance += $request->input('amount');
            $moneyAccount->save();

            return response()->json(['message' => 'Deposit successful', 'new_balance' => $moneyAccount->balance], 200);
        }
        else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }

    public function getBalance(Request $request, int $user_id) {
        $user = $request->user();
        if(($user->isAdmin() || $user->isSuperAdmin()) || $user->id === $user_id) {
            $moneyAccount = LibraryMoneyAccount::where('user_id', $user_id)->first();
            if(!$moneyAccount) {
                return response()->json(["message" => "account does not exist"], 404);
            }
            return response()->json([
                "balance" => $moneyAccount->balance
            ], 200);
        }
        else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }
}
