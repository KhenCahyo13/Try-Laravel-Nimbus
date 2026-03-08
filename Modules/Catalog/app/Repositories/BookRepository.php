<?php

namespace Modules\Catalog\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Catalog\Models\Book;
use Modules\Core\Repositories\Repository as BaseRepository;

class BookRepository extends BaseRepository
{
    public function __construct(private readonly Book $bookModel) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<Book>
     */
    public function findAll(array $filters): LengthAwarePaginator
    {
        $query = $this->bookModel->newQuery()->with('category')->latest('id');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['book_category_id'])) {
            $query->where('book_category_id', $filters['book_category_id']);
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage);
    }

    public function findById(int $id): Book
    {
        return $this->bookModel->newQuery()->with('category')->findOrFail($id);
    }

    /**
     * @@param array<string, mixed> $payload
     */
    public function create(array $payload): Book
    {
        return $this->bookModel->newQuery()->create($payload);
    }

    /**
     * @@param array<string, mixed> $payload
     */
    public function update(Book $book, array $payload): Book
    {
        $book->update($payload);

        return $book->refresh()->load('category');
    }

    public function delete(Book $book): bool
    {
        return (bool) $book->delete();
    }
}
