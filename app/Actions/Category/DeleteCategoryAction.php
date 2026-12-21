<?php

namespace App\Actions\Category;

use App\Models\Category;

class DeleteCategoryAction
{
    /**
     * Delete the category.
     */
    public function handle(Category $category): void
    {
        $category->delete();
    }
}
