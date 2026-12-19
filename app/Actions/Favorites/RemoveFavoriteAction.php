<?php

namespace App\Actions\Favorites;

use App\Models\Book;
use App\Models\User;

class RemoveFavoriteAction
{
    public function execute(User $user, string $bookId): Book
    {
        $book = Book::query()->findOrFail($bookId);

        $user->favouriteBooks()->detach($book->id);

        return $book;
    }
}
