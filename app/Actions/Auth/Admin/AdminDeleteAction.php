<?php

namespace App\Actions\Auth\Admin;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminDeleteAction
{
    public function execute(User $targetAdmin): void
    {
        DB::transaction(function () use ($targetAdmin) {
            $targetAdmin->tokens()->delete();

            $targetAdmin->delete();
        });
    }
}