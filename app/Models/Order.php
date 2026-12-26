<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'status',];
    protected $hidden = ['created_at', 'updated_at', 'closed'];
    const CREATED_AT = "placed_on";

    protected function casts()
    {
        return [
            'total' => 'decimal:2',
            'placed_on' => 'datetime',
            'due_date' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function details()
    {
        return $this->hasMany(OrderDetails::class);
    }
}
