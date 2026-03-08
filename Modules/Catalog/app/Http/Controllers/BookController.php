<?php

namespace Modules\Catalog\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Catalog\Http\Requests\Book\CreateBookRequest;
use Modules\Catalog\Http\Requests\Book\ListBookRequest;
use Modules\Catalog\Http\Requests\Book\UpdateBookRequest;
use Modules\Catalog\Services\BookService;
use Modules\Core\Http\Controllers\Controller as BaseController;

class BookController extends BaseController
{
    public function __construct(private readonly BookService $bookService) {}

    public function index(ListBookRequest $request): JsonResponse
    {
        $result = $this->bookService->findAll($request->validated())->toArray($request);

        return $this->respondSuccess($result['data'] ?? [], $result['meta'] ?? null);
    }

    public function show(int $id): JsonResponse
    {
        $book = $this->bookService->findById($id);

        return $this->respondSuccess($book);
    }

    public function store(CreateBookRequest $request): JsonResponse
    {
        $book = $this->bookService->create($request->validated());

        return $this->respondSuccess($book, null, 'Book created successfully', 201);
    }

    public function update(UpdateBookRequest $request, int $id): JsonResponse
    {
        $book = $this->bookService->update($id, $request->validated());

        return $this->respondSuccess($book, null, 'Book updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->bookService->delete($id);

        return $this->respondSuccess(null, null, 'Book deleted successfully');
    }
}
