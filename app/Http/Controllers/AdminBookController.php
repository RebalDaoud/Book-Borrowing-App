<?php

namespace App\Http\Controllers;

use App\Actions\Books\DeleteBookAction;
use App\Actions\Books\StoreBookAction;
use App\Actions\Books\UpdateBookAction;
use App\Http\Requests\Books\StoreBookRequest;
use App\Http\Requests\Books\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class AdminBookController extends Controller
{
    public function store(StoreBookRequest $request, StoreBookAction $action): JsonResponse
    {
        Gate::authorize('create', Book::class);

        $book = $action->execute($request->validated());

        return response()->json([
            'message' => 'Book created successfully.',
            'data'    => $book,
        ], 201);
    }

    public function update(UpdateBookRequest $request, string $bookId, UpdateBookAction $action): JsonResponse
    {
        Gate::authorize('update', Book::class);

        $book = Book::query()->find($bookId);
        if (!$book) {
            return response()->json([
                'message' => 'Book not found.',
            ], 404);
        }

        $updatedBook = $action->execute($book, $request->validated());

        return response()->json([
            'message' => 'Book updated successfully.',
            'data'    => $updatedBook,
        ], 200);
    }

    public function destroy(string $bookId, DeleteBookAction $action): JsonResponse
    {
        Gate::authorize('delete', Book::class);

        $book = Book::query()->find($bookId);
        if (!$book) {
            return response()->json([
                'message' => 'Book not found.',
            ], 404);
        }

        $action->execute($book);

        return response()->json([
            'message' => 'Book deleted successfully.',
        ], 200);
    }
}
