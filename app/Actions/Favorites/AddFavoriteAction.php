<?php

namespace App\Actions\Favorites;

use App\Models\Book;
use App\Models\User;

class AddFavoriteAction
{
    public function execute(User $user, string $bookId): Book
    {
        $book = Book::query()->findOrFail($bookId);

        /*syncWithoutDetaching:It ensured that the record would not be duplicated
        If the user accidentally sends the add request for the same book twice*/
        $user->favouriteBooks()->syncWithoutDetaching([$book->id]);

        return $book;
    }
}
