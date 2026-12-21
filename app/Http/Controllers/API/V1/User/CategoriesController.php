<?php

namespace App\Http\Controllers\API\V1\User;

use App\Actions\Category\CreateCategoryAction;
use App\Actions\Category\DeleteCategoryAction;
use App\Actions\Category\UpdateCategoryAction;
use App\Data\CategoryData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class CategoriesController extends Controller
{
    /**
     * Display the primary categories and the user's own categories.
     */
    public function index(Request $request): JsonResponse
    {
        $categories = Category::query()
            ->where(fn (Builder $query) => $query->where('primary', true)->orWhere('user_id', $request->user()->id))
            ->orderByDesc('primary')
            ->orderBy('id')
            ->get();

        return response()->json($categories, 200);
    }

    /**
     * Store a newly created category for the user.
     */
    public function store(StoreCategoryRequest $request, CreateCategoryAction $action): JsonResponse
    {
        try {
            $category = $action->handle($request->user(), CategoryData::from($request->validated()));
        } catch (Exception $e) {
            Log::error('Failed to create category', ['exception' => $e]);

            return response()->json([
                'message' => 'Failed to create category',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred',
            ], 500);
        }

        return response()->json($category, 201);
    }

    /**
     * Update the specified category.
     */
    public function update(UpdateCategoryRequest $request, Category $category, UpdateCategoryAction $action): JsonResponse
    {
        Gate::authorize('update', $category);

        try {
            $category = $action->handle($category, CategoryData::from($request->validated()));
        } catch (Exception $e) {
            Log::error('Failed to update category', ['exception' => $e]);

            return response()->json([
                'message' => 'Failed to update category',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred',
            ], 500);
        }

        return response()->json($category, 200);
    }

    /**
     * Remove the specified category.
     */
    public function destroy(Category $category, DeleteCategoryAction $action): JsonResponse
    {
        Gate::authorize('delete', $category);

        try {
            $action->handle($category);
        } catch (Exception $e) {
            Log::error('Failed to delete category', ['exception' => $e]);

            return response()->json([
                'message' => 'Category not deleted',
                'error' => config('app.debug') ? $e->getMessage() : 'An error occurred',
            ], 500);
        }

        return response()->json(['message' => 'Category deleted'], 200);
    }
}
