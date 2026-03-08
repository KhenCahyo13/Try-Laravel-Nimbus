<?php

namespace Modules\Catalog\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Modules\Catalog\Http\Requests\Category\CreateCategoryRequest;
use Modules\Catalog\Http\Requests\Category\ListCategoryRequest;
use Modules\Catalog\Http\Requests\Category\UpdateCategoryRequest;
use Modules\Catalog\Services\CategoryService;
use Modules\Core\Http\Controllers\Controller as BaseController;

class CategoryController extends BaseController
{
    public function __construct(private readonly CategoryService $categoryService) {}

    public function index(ListCategoryRequest $request): JsonResponse
    {
        $result = $this->categoryService->findAll($request->validated())->toArray($request);

        return $this->respondSuccess($result['data'] ?? [], $result['meta'] ?? null);
    }

    public function show(int $id): JsonResponse
    {
        return $this->respondSuccess($this->categoryService->findById($id));
    }

    public function store(CreateCategoryRequest $request): JsonResponse
    {
        $category = $this->categoryService->create($request->validated());

        return $this->respondSuccess($category, null, 'Category created successfully', 201);
    }

    public function update(UpdateCategoryRequest $request, int $id): JsonResponse
    {
        $category = $this->categoryService->update($id, $request->validated());

        return $this->respondSuccess($category, null, 'Category updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $this->categoryService->delete($id);

        return $this->respondSuccess(null, null, 'Category deleted successfully');
    }
}
