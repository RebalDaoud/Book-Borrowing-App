<?php

namespace App\Actions\Books;

use App\Models\Book;

class StoreBookAction
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Book
    {
        return Book::query()->create($data);
    }
}
