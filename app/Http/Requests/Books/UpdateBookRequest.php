<?php

namespace App\Http\Requests\Books;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $bookId = $this->route('book_id') ?? $this->route('book');

        return [
            'id'               => ['sometimes', 'required', 'string', 'max:50', Rule::unique('books', 'id')->ignore($bookId, 'id')],
            'title'            => ['sometimes', 'required', 'string', 'max:50'],
            'author'           => ['sometimes', 'nullable', 'string', 'max:50'],
            'genre'            => ['sometimes', 'required', 'string', Rule::in(['encyclopedia', 'comedy', 'adventure', 'history', 'other'])],
            'price'            => ['sometimes', 'required', 'numeric', 'min:0'],
            'number_of_copies' => ['sometimes', 'required', 'integer', 'min:0'],
            'number_of_pages'  => ['sometimes', 'nullable', 'integer', 'min:1'],
            'description'      => ['sometimes', 'nullable', 'string'],
            'cover_photo'      => ['sometimes', 'nullable', 'string', 'max:2048'],
        ];
    }
}
