<?php

namespace App\Actions\Category;

use App\Data\CategoryData;
use App\Models\Category;

class UpdateCategoryAction
{
    /**
     * Update the category's name, slug and icon. The primary flag only changes when it is given.
     */
    public function handle(Category $category, CategoryData $data): Category
    {
        $category->update([
            'name' => $data->name,
            'slug' => Category::makeSlug($data->name, $category->user_id),
            'icon' => $data->icon ?: null,
            'primary' => $data->primary ?? $category->primary,
        ]);

        return $category;
    }
}
