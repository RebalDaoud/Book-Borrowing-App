<?php

namespace App\Actions\Auth\Admin;

use App\Models\User;
use Laravel\Sanctum\PersonalAccessToken;

class AdminLogoutAction
{
    public function execute(User $admin): void
    {
        // commentedd out this:
        // $token = $admin->currentAccessToken();

        // if ($token instanceof PersonalAccessToken) {
        //     $token->delete();
        // }

        // $admin->delete();
        // added this:
        $admin->tokens()->delete();
    }
}
