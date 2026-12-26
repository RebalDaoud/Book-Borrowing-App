<?php

namespace App\Actions\Auth\OTP;

use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class VerifyResetOtpAction
{
    public const RESET_TOKEN_TTL_MINUTES = 10;

    /**
     * @return array{reset_token: string, expires_at: string}
     *
     * @throws ValidationException
     */
    public function execute(string $email, string $code): array
    {
        $normalizedEmail = strtolower(trim($email));
        $user = User::where('email', $normalizedEmail)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                //The message look like that to avoid revealing whether the account exists or not. 
                'code' => ['The verification code is invalid or has expired.'],
            ]);
        }

        $otp = OtpCode::where('user_id', $user->id)
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if (! $otp) {
            throw ValidationException::withMessages([
                'code' => ['The verification code is invalid or has expired.'],
            ]);
        }

        if ($otp->isExpired()) {
            $otp->update(['consumed_at' => now()]);

            throw ValidationException::withMessages([
                'code' => ['The verification code has expired. Please request a new code.'],
            ]);
        }

        if ($otp->hasExceededAttempts()) {
            $otp->update(['consumed_at' => now()]);

            throw ValidationException::withMessages([
                'code' => ['Maximum verification attempts exceeded. Please request a new code.'],
            ]);
        }

        if (! Hash::check($code, $otp->code_hash)) {
            $otp->increment('attempts');

            if ($otp->fresh()->hasExceededAttempts()) {
                $otp->update(['consumed_at' => now()]);
            }

            throw ValidationException::withMessages([
                'code' => ['The verification code is invalid.'],
            ]);
        }

        $expiresAt = now()->addMinutes(self::RESET_TOKEN_TTL_MINUTES);

        $plainResetToken = DB::transaction(function () use ($user, $otp, $expiresAt): string {
            $otp->update(['consumed_at' => now()]);

            $user->tokens()->where('name', 'password-reset')->delete();

            return $user->createToken(
                //The card is given a clear name to distinguish it in the database
                //(for example, so that we can delete any previous card with the 
                //same name before issuing the new one).
                name: 'password-reset',
                //The permitted permissions for this card are defined so it's just for password-reset.
                abilities: ['password-reset'],
                //In (personal_access_tokens) table
                expiresAt: $expiresAt,
            )->plainTextToken;
        });

        return [
            'reset_token' => $plainResetToken,
            'expires_at'  => $expiresAt->toIso8601String(),
        ];
    }
}
