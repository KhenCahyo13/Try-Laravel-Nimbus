<?php

namespace Modules\Catalog\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Catalog\Models\Category;
use Modules\Core\Repositories\Repository as BaseRepository;

class CategoryRepository extends BaseRepository
{
    public function __construct(private readonly Category $categoryModel) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<Category>
     */
    public function findAll(array $filters): LengthAwarePaginator
    {
        $query = $this->categoryModel->newQuery()->latest('id');

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        $perPage = (int) ($filters['per_page'] ?? 10);

        return $query->paginate($perPage);
    }

    public function findById(int $id): Category
    {
        return $this->categoryModel->newQuery()->findOrFail($id);
    }

    /**
     * @@param array<string, mixed> $payload
     */
    public function create(array $payload): Category
    {
        return $this->categoryModel->newQuery()->create($payload);
    }

    /**
     * @@param array<string, mixed> $payload
     */
    public function update(Category $category, array $payload): Category
    {
        $category->update($payload);

        return $category->refresh();
    }

    public function delete(Category $category): bool
    {
        return (bool) $category->delete();
    }
}
