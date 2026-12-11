<?php

namespace App\Actions\Favorites;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListFavoritesAction
{
    public function execute(User $user, int $perPage = 15): LengthAwarePaginator
    {
        $perPage = max(1, min($perPage, 50));

        return $user->favouriteBooks()
            ->select([
                'books.id',
                'books.title',
                'books.author',
                'books.genre',
                'books.cover_photo',
                'books.price',
                'books.number_of_copies',
            ])
            ->latest('book_user.created_at')
            ->paginate($perPage);
    }
}
