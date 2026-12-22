<?php

namespace App\Actions\Auth\Users;

use App\Models\User;
use Laravel\Sanctum\PersonalAccessToken;

class LogoutUserAction
{
    public function execute(User $user): void
    {
        // commented out this:
        // $token = $user->currentAccessToken();

        // if ($token instanceof PersonalAccessToken) {
        //     $token->delete();
        // }

        // $user->delete();
        //added this:
        $user->tokens()->delete();
    }
}
