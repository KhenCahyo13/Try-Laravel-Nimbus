<?php

namespace Modules\Catalog\Services;

use Modules\Catalog\Models\Book;
use Modules\Catalog\Repositories\BookRepository;
use Modules\Core\Transformers\PaginatedResource;

class BookService
{
    public function __construct(private readonly BookRepository $bookRepository) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return PaginatedResource
     */
    public function findAll(array $filters)
    {
        return new PaginatedResource($this->bookRepository->findAll($filters));
    }

    public function findById(int $id): Book
    {
        return $this->bookRepository->findById($id);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return Book
     */
    public function create(array $payload)
    {
        return $this->bookRepository->create($payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return Book
     */
    public function update(int $id, array $payload)
    {
        $book = $this->bookRepository->findById($id);

        return $this->bookRepository->update($book, $payload);
    }

    public function delete(int $id): bool
    {
        $book = $this->bookRepository->findById($id);

        return $this->bookRepository->delete($book);
    }
}
