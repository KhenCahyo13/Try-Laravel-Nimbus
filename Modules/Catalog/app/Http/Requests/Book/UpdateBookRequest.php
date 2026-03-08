<?php

namespace Modules\Catalog\Http\Requests\Book;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @@return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        $bookId = $this->route('id');

        return [
            'book_category_id' => 'nullable|integer|exists:book_categories,id',
            'title' => 'sometimes|required|string|max:255',
            'author' => 'sometimes|required|string|max:255',
            'isbn' => 'nullable|string|max:50|unique:books,isbn,'.$bookId,
            'publish_year' => 'nullable|integer|min:1000|max:9999',
            'stock_total' => 'nullable|integer|min:0',
            'stock_available' => 'nullable|integer|min:0',
            'status' => 'nullable|in:available,unavailable',
        ];
    }
}
