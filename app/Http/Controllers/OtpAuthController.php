<?php

namespace App\Http\Controllers;

use App\Actions\Auth\OTP\ResetPasswordAction;
use App\Actions\Auth\OTP\SendPasswordResetOtpAction;
use App\Actions\Auth\OTP\VerifyResetOtpAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\OTP\ForgotPasswordRequest;
use App\Http\Requests\Auth\OTP\ResetPasswordRequest;
use App\Http\Requests\Auth\OTP\VerifyResetOtpRequest;
use Illuminate\Http\JsonResponse;

class OtpAuthController extends Controller
{
    public function forgotPassword(
        ForgotPasswordRequest $request,
        SendPasswordResetOtpAction $sendOtpAction
    ): JsonResponse {
        $sendOtpAction->execute($request->validated('email'));

        return response()->json([
            'status'  => true,
            'message' => 'If the email is registered, a verification code has been sent.',
        ], 200);
    }

    public function verifyResetOtp(
        VerifyResetOtpRequest $request,
        VerifyResetOtpAction $verifyOtpAction
    ): JsonResponse {
        $result = $verifyOtpAction->execute(
            email: $request->validated('email'),
            code: $request->validated('code'),
        );

        return response()->json([
            'status'  => true,
            'message' => 'OTP verified successfully.',
            'data'    => $result,
        ], 200);
    }

    public function resetPassword(
        ResetPasswordRequest $request,
        ResetPasswordAction $resetPasswordAction
    ): JsonResponse {
        $resetPasswordAction->execute(
            user: $request->user(),
            newPassword: $request->validated('password'),
        );

        return response()->json([
            'status'  => true,
            'message' => 'Password has been reset successfully. Please log in again.',
        ], 200);
    }
}
