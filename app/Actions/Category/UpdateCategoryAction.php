<?php

namespace App\Actions\Category;

use App\Data\CategoryData;
use App\Models\Category;

class UpdateCategoryAction
{
    /**
     * Update the category's name, slug and icon.
     */
    public function handle(Category $category, CategoryData $data): Category
    {
        $category->update([
            'name' => $data->name,
            'slug' => Category::makeSlug($data->name, $category->user_id),
            'icon' => $data->icon ?: null,
        ]);

        return $category;
    }
}
