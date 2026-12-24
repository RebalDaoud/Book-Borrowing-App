<?php

namespace App\Actions\Books;

use App\Models\Book;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class ListBooksAction
{
    private const ALLOWED_GENRES = [
        'encyclopedia',
        'comedy',
        'adventure',
        'history',
        'other',
    ];

    /**
     * @param  array<string, mixed>  $filters
     */

    /*LengthAwarePaginator: It retrieves the required information for the current 
    page and provides the interface with easy pagination data and total results.*/
    public function execute(array $filters = []): LengthAwarePaginator
    {
        /* 
        $query: Start building a new query (Eloquent Builder) on the Book model 
        without executing any query in the database at that moment.
        and Adding Conditions Gradually!
        */
        $query = Book::query()->select([
            'id',
            'title',
            'genre',
            'author',
            'cover_photo',
            'price',
            'number_of_copies',
        ]);

        if (!empty($filters['search']) && is_string($filters['search'])) {
            $term = mb_strtolower(trim($filters['search'], 'UTF-8'));
            if ($term !== '') {
                $query->where(function (Builder $q) use ($term): void {
                    $q->whereRaw('LOWER(title) LIKE ?', ["%{$term}%"])
                        ->orWhereRaw('LOWER(author) LIKE ?', ["%{$term}%"])
                        ->orWhereRaw('LOWER(id) LIKE ?', ["%{$term}%"]);
                });
            }
        }

        if (!empty($filters['genre']) && is_string($filters['genre'])) {
            $genre = strtolower(trim($filters['genre']));
            if ($genre !== 'all' && in_array($genre, self::ALLOWED_GENRES, true)) {
                $query->where('genre', $genre);
            }
        }

        if (!empty($filters['available'])) {
            //It converts text or numeric input into a logical value: true / false
            $isAvailable = filter_var($filters['available'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            if ($isAvailable === true) {
                $query->where('number_of_copies', '>', 0);
            }
        }

        $perPage = isset($filters['per_page']) && (int) $filters['per_page'] > 0
            ? min((int) $filters['per_page'], 50)
            : 15;

        return $query->latest()->paginate($perPage);
    }
}
