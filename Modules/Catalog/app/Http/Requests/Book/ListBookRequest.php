<?php

namespace Modules\Catalog\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class ListBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|in:available,unavailable',
            'book_category_id' => 'nullable|integer|exists:book_categories,id',
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }
}
