<?php

namespace App\Policies\Admin;

use App\Models\User;

class UserPolicy
{
    public function createAdmin(User $user): bool
    {
        return $user->isSuperAdmin();
    }
    
    public function deleteAdmin(User $user, User $targetAdmin): bool
    {
        return $user->isSuperAdmin()
            && $targetAdmin->isAdmin()
            && $user->id !== $targetAdmin->id;
    }
}