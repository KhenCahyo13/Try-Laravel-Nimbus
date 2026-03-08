<?php

namespace Modules\Catalog\Services;

use Modules\Catalog\Repositories\CategoryRepository;
use Modules\Core\Transformers\PaginatedResource;

class CategoryService
{
    public function __construct(private readonly CategoryRepository $categoryRepository) {}

    public function findAll(array $filters)
    {
        return new PaginatedResource($this->categoryRepository->findAll($filters));
    }

    public function findById(int $id)
    {
        return $this->categoryRepository->findById($id);
    }

    public function create(array $payload)
    {
        return $this->categoryRepository->create($payload);
    }

    public function update(int $id, array $payload)
    {
        $category = $this->categoryRepository->findById($id);

        return $this->categoryRepository->update($category, $payload);
    }

    public function delete(int $id): bool
    {
        $category = $this->categoryRepository->findById($id);

        return $this->categoryRepository->delete($category);
    }
}
