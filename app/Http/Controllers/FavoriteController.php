<?php

namespace App\Http\Controllers;

use App\Actions\Favorites\AddFavoriteAction;
use App\Actions\Favorites\ListFavoritesAction;
use App\Actions\Favorites\RemoveFavoriteAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\Books\BookCardResource;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function index(Request $request, ListFavoritesAction $action): JsonResponse
    {
        $perPage = (int) $request->input('per_page', 15);
        $favorites = $action->execute($request->user(), $perPage);

        if ($favorites->isEmpty()) {
            return response()->json([
                'status' => true,
                'message' => 'There are no favorite books.',
                'data' => [],
            ], 200);
        }

        return response()->json([
            'status' => true,
            'message' => 'The list of favorite books was successfully retrieved.',
            'data' =>  BookCardResource::collection($favorites->items()),
        ], 200);
    }

    public function store(Request $request, string $book_id, AddFavoriteAction $action): JsonResponse
    {
        try {
            $book = $action->execute($request->user(), $book_id);

            return response()->json([
                'status' => true,
                'message' => 'The book has been added to the favorites list.',
                'data' => [
                    'book_id' => $book->id,
                    'is_favorited' => true,
                ],
            ], 200);
        } catch (ModelNotFoundException) {
            return response()->json([
                'status' => false,
                'message' => 'The book is not available.',
            ], 404);
        }
    }

    public function destroy(Request $request, string $book_id, RemoveFavoriteAction $action): JsonResponse
    {
        try {
            $book = $action->execute($request->user(), $book_id);

            return response()->json([
                'status' => true,
                'message' => 'The book has been removed from the favorites list.',
                'data' => [
                    'book_id' => $book->id,
                    'is_favorited' => false,
                ],
            ], 200);
        } catch (ModelNotFoundException) {
            return response()->json([
                'status' => false,
                'message' => 'The book is not available.',
            ], 404);
        }
    }
}
