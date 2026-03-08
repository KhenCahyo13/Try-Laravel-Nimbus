<?php

namespace Modules\Catalog\Http\Controllers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Modules\Catalog\Http\Requests\Book\CreateBookRequest;
use Modules\Catalog\Http\Requests\Book\ListBookRequest;
use Modules\Catalog\Http\Requests\Book\UpdateBookRequest;
use Modules\Catalog\Services\BookService;
use Modules\Core\Http\Controllers\Controller as BaseController;
use Throwable;

class BookController extends BaseController
{
    public function __construct(private readonly BookService $bookService) {}

    public function index(ListBookRequest $request): JsonResponse
    {
        try {
            $result = $this->bookService->findAll($request->validated())->toArray($request);

            return $this->respondSuccess($result['data'] ?? [], $result['meta'] ?? null);
        } catch (Throwable $e) {
            return $this->respondError('Failed to fetch books', 500, $e->getMessage());
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $book = $this->bookService->findById($id);

            return $this->respondSuccess($book);
        } catch (ModelNotFoundException) {
            return $this->respondError('Book not found', 404);
        } catch (Throwable $e) {
            return $this->respondError('Failed to fetch book', 500, $e->getMessage());
        }
    }

    public function store(CreateBookRequest $request): JsonResponse
    {
        try {
            $book = $this->bookService->create($request->validated());

            return $this->respondSuccess($book, null, 'Book created successfully', 201);
        } catch (Throwable $e) {
            return $this->respondError('Failed to create book', 500, $e->getMessage());
        }
    }

    public function update(UpdateBookRequest $request, int $id): JsonResponse
    {
        try {
            $book = $this->bookService->update($id, $request->validated());

            return $this->respondSuccess($book, null, 'Book updated successfully');
        } catch (ModelNotFoundException) {
            return $this->respondError('Book not found', 404);
        } catch (Throwable $e) {
            return $this->respondError('Failed to update book', 500, $e->getMessage());
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->bookService->delete($id);

            return $this->respondSuccess(null, null, 'Book deleted successfully');
        } catch (ModelNotFoundException) {
            return $this->respondError('Book not found', 404);
        } catch (Throwable $e) {
            return $this->respondError('Failed to delete book', 500, $e->getMessage());
        }
    }
}
