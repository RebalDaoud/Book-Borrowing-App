<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model {
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id', 'title', 'author', 'genre', 'price', 'number_of_copies', 'number_of_pages', 'description'];

     protected function casts(): array {
        return [
            'price' => 'decimal:2',
            'number_of_copies' => 'integer',
            'number_of_pages' => 'integer',
        ];
    }
    public function favouredByUsers() {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

}
