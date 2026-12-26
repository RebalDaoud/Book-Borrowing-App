<?php

namespace App\Actions\Auth\OTP;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class ResetPasswordAction
{
    /**
     * @throws ValidationException
     */
    public function execute(User $user, string $newPassword): void
    {
        $currentToken = $user->currentAccessToken();

        if (! $currentToken || ! $user->tokenCan('password-reset')) {
            throw ValidationException::withMessages([
                'token' => ['Invalid or unauthorized password reset token.'],
            ]);
        }

        /*
        $currentToken instanceof PersonalAccessToken: At runtime, PHP asks: 
        “Is the object in $currentToken really a Sanctum PersonalAccessToken and
        not some other interface or unexpected value?”
        */
        if ($currentToken instanceof PersonalAccessToken && $currentToken->expires_at->isPast()) {
            $currentToken->delete();

            throw ValidationException::withMessages([
                'token' => ['The password reset token has expired.'],
            ]);
        }

        DB::transaction(function () use ($user, $newPassword): void {
            $user->update([
                'password' => Hash::make($newPassword),
            ]);

            $user->tokens()->delete();
        });
    }
}
