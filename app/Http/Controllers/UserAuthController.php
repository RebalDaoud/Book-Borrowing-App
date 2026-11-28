<?php

namespace App\Http\Controllers;

use App\Actions\Auth\Users\LoginUserAction;
use App\Actions\Auth\Users\LogoutUserAction;
use App\Actions\Auth\Users\RegisterUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Users\LoginRequest;
use App\Http\Requests\Auth\Users\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserAuthController extends Controller
{
    public function register(
        RegisterRequest $request,
        RegisterUserAction $registerUserAction
    ): JsonResponse {
        $result = $registerUserAction->execute($request->validated());

        return response()->json([
            'status'  => true,
            'message' => 'User registered successfully',
            'data'    => [
                'user'  => $result['user'],
                'token' => $result['token'],
            ],
        ], 201);
    }

    public function login(
        LoginRequest $request,
        LoginUserAction $loginAction
    ): JsonResponse {
        $result = $loginAction->execute($request->validated());

        return response()->json([
            'status'  => true,
            'message' => 'User logged in successfully',
            'data'    => [
                'user'  => $result['user'],
                'token' => $result['token'],
            ],
        ], 200);
    }

    public function logout(
        Request $request,
        LogoutUserAction $logoutAction
    ): JsonResponse {
        $logoutAction->execute($request->user());

        return response()->json([
            'status'  => true,
            'message' => 'User logged out successfully',
        ], 200);
    }
}
