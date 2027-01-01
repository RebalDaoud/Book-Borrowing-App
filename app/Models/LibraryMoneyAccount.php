<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryMoneyAccount extends Model
{
    protected $fillable = [
        "user_id",
        "balance",
    ];
    protected $hidden = [
        "id",
        "user_id",
        "created_at",
        "updated_at",
    ];

    protected function casts()
    {
        return [
            'balance' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
