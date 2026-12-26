<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtpCode extends Model
{
    protected $fillable = [
        'user_id',
        'code_hash',
        'attempts',
        'max_attempts',
        'expires_at',
        'consumed_at',
    ];

    protected function casts(): array
    {
        return [
            'attempts'     => 'integer',
            'max_attempts' => 'integer',
            'expires_at'   => 'datetime',
            'consumed_at'  => 'datetime',
        ];
    }

    protected $hidden = [
        'code_hash',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Check if the OTP code is expired from (isPast()) function, consumed, or has exceeded the maximum allowed attempts
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    // Check if the OTP code has been consumed
    public function isConsumed(): bool
    {
        return $this->consumed_at !== null;
    }

    // Check if the OTP code has exceeded the maximum allowed attempts
    public function hasExceededAttempts(): bool
    {
        return $this->attempts >= $this->max_attempts;
    }
}
