<?php

namespace App\Http\Controllers;

use App\Actions\Auth\Admin\AdminLoginAction;
use App\Actions\Auth\Admin\AdminLogoutAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Admin\AdminLoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function login(
        AdminLoginRequest $request,
        AdminLoginAction $adminLoginAction
    ): JsonResponse {
        $result = $adminLoginAction->execute($request->validated());

        return response()->json([
            'status'  => true,
            'message' => 'The admin has logged in successfully',
            'data'    => [
                'admin' => $result['admin'],
                'token' => $result['token'],
            ],
        ], 200);
    }

    public function logout(
        Request $request,
        AdminLogoutAction $adminLogoutAction
    ): JsonResponse {
        $admin = $request->user();

        if (!$admin || $admin->role !=='admin') {
            return response()->json([
                'status'  => false,
                'message' => 'You are not authorized to access the admin panel.',
            ], 403);
        }

        $adminLogoutAction->execute($admin);

        return response()->json([
            'status'  => true,
            'message' => 'The admin has logged out successfully',
        ], 200);
    }
}
