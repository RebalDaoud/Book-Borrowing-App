<?php

namespace App\Http\Controllers;

use App\Actions\Auth\Admin\AdminDeleteAction;
use App\Actions\Auth\Admin\AdminStoreAction;
use App\Actions\Auth\Admin\AdminLoginAction;
use App\Actions\Auth\Admin\AdminLogoutAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Admin\AdminStoreRequest;
use App\Http\Requests\Auth\Admin\AdminLoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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

        if (! $admin || ! in_array($admin->role, [User::ROLE_ADMIN, User::ROLE_SUPERADMIN], true)) {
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

    public function addAdmin(
        AdminStoreRequest $request,
        AdminStoreAction $addAdminAction
    ): JsonResponse {
        Gate::authorize('createAdmin', User::class);

        $newAdmin = $addAdminAction->execute($request->validated());

        return response()->json([
            'status'  => true,
            'message' => 'The admin account has been successfully added.',
            'data'    => [
                'admin' => $newAdmin,
            ],
        ], 201);
    }

    public function deleteAdmin(
        User $admin,
        AdminDeleteAction $deleteAdminAction
    ): JsonResponse {
        Gate::authorize('deleteAdmin', $admin);

        $deleteAdminAction->execute($admin);

        return response()->json([
            'status'  => true,
            'message' => 'The admin account has been successfully deleted.',
        ], 200);
    }
}
