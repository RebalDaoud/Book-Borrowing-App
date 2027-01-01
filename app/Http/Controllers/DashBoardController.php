<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class DashBoardController extends Controller
{
    public function getUsers(Request $request)
    {
        $admin = $request->user();
        if(!$admin || (!$admin->isAdmin() && !$admin->isSuperAdmin())) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        // how to search with pagination
        $users = User::where('role', User::ROLE_USER)->with('libraryMoneyAccount')->get();

        return response()->json($users);
    }

    public function getAdmins(Request $request)
    {
        $admin = $request->user();
        if(!$admin || (!$admin->isAdmin() && !$admin->isSuperAdmin())) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $admins = User::where('role', User::ROLE_ADMIN)->get();

        return response()->json($admins);
    }
}
