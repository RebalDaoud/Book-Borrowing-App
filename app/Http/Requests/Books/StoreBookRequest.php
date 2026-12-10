<?php

namespace App\Http\Requests\Books;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id'               => ['required', 'string', 'max:50', Rule::unique('books', 'id')],
            'title'            => ['required', 'string', 'max:50'],
            'author'           => ['nullable', 'string', 'max:50'],
            'genre'            => ['required', 'string', Rule::in(['encyclopedia', 'comedy', 'adventure', 'history', 'other'])],
            'price'            => ['required', 'numeric', 'min:0'],
            'number_of_copies' => ['required', 'integer', 'min:0'],
            'number_of_pages'  => ['nullable', 'integer', 'min:1'],
            'description'      => ['nullable', 'string'],
            'cover_photo'      => ['nullable', 'string', 'max:2048'],
        ];
    }
}
