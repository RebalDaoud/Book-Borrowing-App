<?php

namespace App\Http\Resources\Books;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookCardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'genre' => $this->genre,
            'author' => $this->author,
            'cover_photo' => $this->cover_photo,
            'price' => $this->price,
            'number_of_copies' => $this->number_of_copies,
        ];
    }
}
