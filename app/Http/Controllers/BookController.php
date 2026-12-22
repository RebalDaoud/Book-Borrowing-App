<?php

namespace App\Http\Controllers;

use App\Actions\Books\ListBooksAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\Books\BookCardResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function categories(): JsonResponse
    {
        $categories = [
            'encyclopedia',
            'comedy',
            'adventure',
            'history',
            'other',
        ];

        return response()->json([
            'status' => true,
            'data' => $categories,
        ], 200);
    }

    public function search(Request $request, ListBooksAction $listBooksAction): JsonResponse
    {
        $filters = $request->only(['search', 'genre', 'available', 'per_page']);
        $books = $listBooksAction->execute($filters);

        return response()->json([
            'status' => true,
            'total' => $books->total(),
            'data' => BookCardResource::collection($books->items()),
        ], 200);
    }

    public function getBookDetail(string $book_id): JsonResponse
    {
        $book = Book::query()->find($book_id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'The book is not available.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $book,
        ], 200);
    }
}
