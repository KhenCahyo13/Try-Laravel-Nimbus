<?php

namespace Modules\Catalog\Http\Controllers;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Modules\Catalog\Http\Requests\Category\CreateCategoryRequest;
use Modules\Catalog\Http\Requests\Category\ListCategoryRequest;
use Modules\Catalog\Http\Requests\Category\UpdateCategoryRequest;
use Modules\Catalog\Services\CategoryService;
use Modules\Core\Http\Controllers\Controller as BaseController;
use Throwable;

class CategoryController extends BaseController
{
    public function __construct(private readonly CategoryService $categoryService) {}

    public function index(ListCategoryRequest $request): JsonResponse
    {
        try {
            $result = $this->categoryService->findAll($request->validated())->toArray($request);

            return $this->respondSuccess($result['data'] ?? [], $result['meta'] ?? null);
        } catch (Throwable $e) {
            return $this->respondError('Failed to fetch categories', 500, $e->getMessage());
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            return $this->respondSuccess($this->categoryService->findById($id));
        } catch (ModelNotFoundException) {
            return $this->respondError('Category not found', 404);
        } catch (Throwable $e) {
            return $this->respondError('Failed to fetch category', 500, $e->getMessage());
        }
    }

    public function store(CreateCategoryRequest $request): JsonResponse
    {
        try {
            $category = $this->categoryService->create($request->validated());

            return $this->respondSuccess($category, null, 'Category created successfully', 201);
        } catch (Throwable $e) {
            return $this->respondError('Failed to create category', 500, $e->getMessage());
        }
    }

    public function update(UpdateCategoryRequest $request, int $id): JsonResponse
    {
        try {
            $category = $this->categoryService->update($id, $request->validated());

            return $this->respondSuccess($category, null, 'Category updated successfully');
        } catch (ModelNotFoundException) {
            return $this->respondError('Category not found', 404);
        } catch (Throwable $e) {
            return $this->respondError('Failed to update category', 500, $e->getMessage());
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->categoryService->delete($id);

            return $this->respondSuccess(null, null, 'Category deleted successfully');
        } catch (ModelNotFoundException) {
            return $this->respondError('Category not found', 404);
        } catch (Throwable $e) {
            return $this->respondError('Failed to delete category', 500, $e->getMessage());
        }
    }
}
