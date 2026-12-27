<?php

namespace App\Http\Controllers\Dashboard;

use App\Actions\Category\CreateCategoryAction;
use App\Actions\Category\DeleteCategoryAction;
use App\Actions\Category\UpdateCategoryAction;
use App\Data\CategoryData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreCategoryRequest;
use App\Http\Requests\Dashboard\UpdateCategoryRequest;
use App\Models\Category;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

class CategoriesController extends Controller
{
    /**
     * Display the primary categories. Users' own categories are not listed here.
     */
    public function index(Request $request): Response
    {
        $search = $request->string('query')->trim()->value();
        $pageSize = min(max($request->integer('page_size', 15), 1), 100);

        $categories = Category::query()
            ->where('primary', true)
            ->when($search !== '', fn (Builder $query) => $query->whereLike('name', "%{$search}%"))
            ->ordered()
            ->paginate($pageSize)
            ->withQueryString();

        return Inertia::render('categories/index', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created primary category that belongs to no user.
     */
    public function store(StoreCategoryRequest $request, CreateCategoryAction $action): RedirectResponse
    {
        try {
            $action->handle(null, CategoryData::from([...$request->validated(), 'primary' => true]));

            return inertiaRedirectWithSuccess('Category created successfully.')
                ->route('dashboard.categories.index');
        } catch (Exception $e) {
            Log::error('Failed to create category', ['exception' => $e]);

            return inertiaErrorRedirectBack('Something went wrong. Please try again later.');
        }
    }

    /**
     * Update the specified category.
     */
    public function update(UpdateCategoryRequest $request, Category $category, UpdateCategoryAction $action): RedirectResponse
    {
        try {
            $action->handle($category, CategoryData::from($request->validated()));

            return inertiaSuccessRedirectBack('Category updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update category', ['exception' => $e]);

            return inertiaErrorRedirectBack('Something went wrong. Please try again later.');
        }
    }

    /**
     * Remove the specified category. Categories that still have payments can't be deleted.
     */
    public function destroy(Category $category, DeleteCategoryAction $action): RedirectResponse
    {
        if ($category->payments()->exists()) {
            return inertiaErrorRedirectBack('This category has payments and cannot be deleted.');
        }

        try {
            $action->handle($category);

            return inertiaSuccessRedirectBack('Category deleted successfully.');
        } catch (Exception $e) {
            Log::error('Failed to delete category', ['exception' => $e]);

            return inertiaErrorRedirectBack('Something went wrong. Please try again later.');
        }
    }
}
