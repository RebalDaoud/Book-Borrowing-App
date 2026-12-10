<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Book extends Model
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;
    
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'title',
        'author',
        'genre',
        'price',
        'number_of_copies',
        'number_of_pages',
        'description',
        'cover_photo'
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'number_of_copies' => 'integer',
            'number_of_pages' => 'integer',
        ];
    }
    public function favouredByUsers()
    {
        return $this->belongsToMany(User::class, 'book_user')->withTimestamps();
    }
}
