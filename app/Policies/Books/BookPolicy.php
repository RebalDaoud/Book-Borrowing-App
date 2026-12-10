<?php

namespace App\Policies\Books;

use App\Models\User;

class BookPolicy
{
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isSuperAdmin();
    }

    public function update(User $user): bool
    {
        return $user->isAdmin() || $user->isSuperAdmin();
    }

    public function delete(User $user): bool
    {
        return $user->isAdmin() || $user->isSuperAdmin();
    }
}