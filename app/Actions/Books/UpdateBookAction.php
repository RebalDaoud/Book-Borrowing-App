<?php

namespace App\Actions\Books;

use App\Models\Book;

class UpdateBookAction
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(Book $book, array $data): Book
    {
        if (!empty($data)) {
            $book->update($data);
        }

        return $book->fresh();
    }
}
