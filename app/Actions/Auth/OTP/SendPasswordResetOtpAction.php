<?php

namespace App\Actions\Auth\OTP;

use App\Mail\OtpCodeMail;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class SendPasswordResetOtpAction
{
    public const EXPIRES_IN_MINUTES = 2;

    public function execute(string $email): void
    {
        $normalizedEmail = strtolower(trim($email));
        $user = User::where('email', $normalizedEmail)->first();

        if (!$user) {
            return;
        }

        $code = (string) random_int(100000, 999999);
        $now = now();

        //Security (no more than one active code) and integrity of the database (consistency).
        //We write it like that reather than use (try/catch) and it's called 
        //an (Closer function) beacuse the DB::transaction executes a single block.
        DB::transaction(
            function () use ($user, $code, $now): OtpCode {
                OtpCode::where('user_id', $user->id)
                    ->whereNull('consumed_at')
                    ->update(['consumed_at' => $now]);

                return OtpCode::create([
                    'user_id'      => $user->id,
                    'code_hash'    => Hash::make($code),
                    'attempts'     => 0,
                    'max_attempts' => 5,
                    'expires_at'   => $now->copy()->addMinutes(self::EXPIRES_IN_MINUTES),
                    'consumed_at'  => null,
                ]);
            }
        );

        Mail::to($user->email)->send(
            new OtpCodeMail($code, self::EXPIRES_IN_MINUTES)
        );
    }
}
